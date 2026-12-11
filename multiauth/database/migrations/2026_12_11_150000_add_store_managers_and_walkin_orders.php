<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Store managers + walk-in (in-store) orders.
 *
 * users:  store_id       – the store a manager account works at
 *         phone_digits   – phone with only digits (US leading 1 removed), used to find a customer by phone
 *         signup_source  – 'online' (registered on the site) or 'store' (created by a manager for a walk-in)
 *         email          – now optional: walk-in customers may give only a name and phone
 *
 * orders: order_source    – 'online' (checkout on the site) or 'store' (walk-in, created by a manager)
 *         created_by      – manager user id that created a store order
 *         created_by_name – copy of that manager's name (stays correct if the account changes)
 *         coupon_code     – coupon number typed in by the store person
 *
 * The same changes for phpMyAdmin are in E:\Projects\meatbasket-walkin-orders.sql.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'store_id')) {
                $table->unsignedBigInteger('store_id')->nullable()->after('type');
                $table->index('store_id');
            }
            if (!Schema::hasColumn('users', 'phone_digits')) {
                $table->string('phone_digits', 20)->nullable()->after('phone');
                $table->index('phone_digits');
            }
            if (!Schema::hasColumn('users', 'signup_source')) {
                $table->string('signup_source', 10)->default('online')->after('store_id');
            }
        });

        // email optional (UNIQUE still applies; MySQL allows many NULLs)
        DB::statement('ALTER TABLE `users` MODIFY `email` VARCHAR(191) NULL');

        // Fill phone_digits for existing accounts
        foreach (DB::table('users')->whereNotNull('phone')->get(['id', 'phone']) as $u) {
            $digits = \App\Models\User::normalizePhone($u->phone);
            DB::table('users')->where('id', $u->id)->update(['phone_digits' => $digits]);
        }

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'order_source')) {
                $table->string('order_source', 10)->default('online')->after('store_address');
                $table->unsignedBigInteger('created_by')->nullable()->after('order_source');
                $table->string('created_by_name', 120)->nullable()->after('created_by');
                $table->string('coupon_code', 50)->nullable()->after('discount');
                $table->index('order_source');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'order_source')) {
                $table->dropIndex(['order_source']);
                $table->dropColumn(['order_source', 'created_by', 'created_by_name', 'coupon_code']);
            }
        });
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'store_id')) {
                $table->dropIndex(['store_id']);
                $table->dropIndex(['phone_digits']);
                $table->dropColumn(['store_id', 'phone_digits', 'signup_source']);
            }
        });
        // email is left nullable: walk-in accounts may have no email
    }
};
