<?php

namespace App\Services;

use App\Models\orders;
use App\Models\orderslist;
use App\Models\products;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Creates a "Store Purchase" order for a walk-in customer at a manager's store.
 *
 * - The customer is found by phone number (customer accounts only). If there is none,
 *   a customer account is created on the spot from the name + phone (+ optional email),
 *   so walk-in buyers become regular users. No duplicates: the same phone always maps
 *   to the same account.
 * - Prices come from the products table (never from the form), using the same
 *   sale-price rule as the online cart.
 * - The coupon number the store person typed is saved on the order with the discount.
 */
class WalkInOrderService
{
    /** Price a customer pays for one unit (sale price when one is set) — same rule as the online cart */
    public static function unitPrice(products $p): float
    {
        $price = (float) $p->price;
        $sale  = (float) $p->disprice;
        return ($sale > 0 && $sale < $price) ? $sale : $price;
    }

    /** Find a customer account by phone; null if none */
    public static function findCustomerByPhone(?string $phone): ?User
    {
        $digits = User::normalizePhone($phone);
        if (!$digits) {
            return null;
        }
        return User::where('type', 0)->where('phone_digits', $digits)->orderBy('id')->first();
    }

    /**
     * @param array $data validated input: customer_name, customer_phone, customer_email?, items[[product_id, quantity]],
     *                    coupon_code?, discount_type (amount|percent), discount_value?, status (completed|pending), note?
     * @return array{order: orders, customer: User, customer_created: bool}
     */
    public function create(User $manager, Store $store, array $data): array
    {
        // ---- Lines, priced from the database ----
        $qtyByProduct = [];
        foreach ($data['items'] as $item) {
            $pid = (int) $item['product_id'];
            $qtyByProduct[$pid] = round(($qtyByProduct[$pid] ?? 0) + (float) $item['quantity'], 2);
        }
        $products = products::whereIn('id', array_keys($qtyByProduct))->where('status', 1)->get()->keyBy('id');

        $lines = [];
        $subtotal = 0.0;
        foreach ($qtyByProduct as $pid => $qty) {
            $p = $products->get($pid);
            if (!$p) {
                throw ValidationException::withMessages(['items' => 'One of the products is no longer available. Please remove it and try again.']);
            }
            $unit  = round(self::unitPrice($p), 2);
            $total = round($unit * $qty, 2);
            $lines[] = ['pid' => $pid, 'qty' => $qty, 'unit' => $unit, 'total' => $total];
            $subtotal += $total;
        }
        $subtotal = round($subtotal, 2);

        // ---- Coupon / discount ----
        $coupon = isset($data['coupon_code']) ? strtoupper(trim((string) $data['coupon_code'])) : '';
        $value  = (float) ($data['discount_value'] ?? 0);
        $discount = ($data['discount_type'] ?? 'amount') === 'percent'
            ? round($subtotal * min($value, 100) / 100, 2)
            : round($value, 2);
        if ($discount > $subtotal) {
            throw ValidationException::withMessages(['discount_value' => 'The discount ($' . number_format($discount, 2) . ') is more than the order subtotal ($' . number_format($subtotal, 2) . ').']);
        }
        if ($discount > 0 && $coupon === '') {
            throw ValidationException::withMessages(['coupon_code' => 'Enter the coupon number for this discount.']);
        }
        $amount = round($subtotal - $discount, 2);

        $digits = User::normalizePhone($data['customer_phone']);
        if (!$digits) {
            throw ValidationException::withMessages(['customer_phone' => 'Please enter a valid phone number.']);
        }

        // One walk-in account per phone, even if two tills submit at the same moment
        return Cache::lock('walkin-customer-' . $digits, 15)->block(10, function () use ($manager, $store, $data, $digits, $lines, $subtotal, $discount, $coupon, $amount) {
            return DB::transaction(function () use ($manager, $store, $data, $digits, $lines, $subtotal, $discount, $coupon, $amount) {
                [$customer, $created] = $this->resolveCustomer($data, $digits);

                $now = date('Y-m-d H:i:s');
                $completed = ($data['status'] ?? 'completed') === 'completed';

                $order = new orders;
                $order->uid             = $customer->id;
                $order->vid             = null;
                $order->store_id        = $store->id;
                $order->store_name      = $store->name;
                $order->store_phone     = $store->phone;
                $order->store_address   = $store->full_address;
                $order->order_source    = orders::SOURCE_STORE;
                $order->created_by      = $manager->id;
                $order->created_by_name = $manager->name;
                $order->name            = $customer->name;
                $order->email           = $customer->email;
                $order->phone           = trim($data['customer_phone']);
                $order->country         = 'US';
                $order->pids            = json_encode(array_map(fn ($l) => (string) $l['pid'], $lines));
                $order->timing          = 'In store';
                $order->orderpicdate    = $now;
                $order->subtotal        = $subtotal;
                $order->shippingcharge  = 0;
                $order->discount        = $discount;
                $order->coupon_code     = $coupon !== '' ? $coupon : null;
                $order->tax             = 0;
                $order->amount          = $amount;
                $order->bookingtime     = $now;
                $order->note            = $data['note'] ?? null;
                $order->status          = $completed ? 3 : 1;
                $order->complatedtime   = $completed ? $now : null;
                $order->save();

                foreach ($lines as $l) {
                    $line = new orderslist;
                    $line->uid         = $customer->id;
                    $line->vid         = $store->id;
                    $line->oid         = $order->id;
                    $line->pid         = $l['pid'];
                    $line->count       = $l['qty'];
                    $line->amount      = $l['unit'];
                    $line->totalamount = $l['total'];
                    $line->save();
                }

                Log::info('Store order created', [
                    'order_id' => $order->id, 'store_id' => $store->id, 'manager_id' => $manager->id,
                    'customer_id' => $customer->id, 'customer_created' => $created, 'coupon' => $order->coupon_code,
                ]);

                return ['order' => $order, 'customer' => $customer, 'customer_created' => $created];
            });
        });
    }

    /** Existing customer with this phone, or a new customer account. Returns [User, bool created]. */
    private function resolveCustomer(array $data, string $digits): array
    {
        $name  = trim($data['customer_name']);
        $email = isset($data['customer_email']) && trim($data['customer_email']) !== '' ? strtolower(trim($data['customer_email'])) : null;

        $customer = User::where('type', 0)->where('phone_digits', $digits)->orderBy('id')->lockForUpdate()->first();

        if ($customer) {
            // Fill gaps only; never overwrite details the customer set themselves
            if ($email && empty($customer->email)) {
                if (User::where('email', $email)->where('id', '!=', $customer->id)->exists()) {
                    throw ValidationException::withMessages(['customer_email' => 'This email already belongs to another account.']);
                }
                $customer->email = $email;
                $customer->save();
            }
            return [$customer, false];
        }

        if ($email) {
            $byEmail = User::where('email', $email)->first();
            if ($byEmail) {
                // A registered online customer without a phone on file: link the phone to that account
                if ($byEmail->type === 'user' && empty($byEmail->phone_digits)) {
                    $byEmail->phone = trim($data['customer_phone']);
                    $byEmail->save();
                    return [$byEmail, false];
                }
                throw ValidationException::withMessages(['customer_email' => 'This email already belongs to another account with a different phone number.']);
            }
        }

        $customer = new User;
        $customer->forceFill([
            'name'          => $name,
            'email'         => $email,
            'phone'         => trim($data['customer_phone']),
            // Unusable random password: the customer can set their own with "Forgot password" (needs an email)
            'password'      => Hash::make(Str::random(48)),
            'type'          => 0,
            'signup_source' => 'store',
        ])->save();

        return [$customer, true];
    }
}
