<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stores managed in Admin → Store Contact Details, chosen by the customer at checkout.
 * Orders keep a copy of the store's name/phone/address so old orders stay correct
 * even if a store is edited later.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('stores')) {
            Schema::create('stores', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('address_line1', 191);
                $table->string('address_line2', 191)->nullable();
                $table->string('city', 80);
                $table->string('state', 40)->default('TX');
                $table->string('zip', 12);
                $table->string('phone', 30);
                $table->string('email', 191)->nullable();
                $table->text('hours')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            $now = now();
            DB::table('stores')->insert([
                ['name' => 'Irving', 'address_line1' => '7979 N MacArthur Blvd', 'address_line2' => null, 'city' => 'Irving', 'state' => 'TX', 'zip' => '75063', 'phone' => '469-996-9396', 'email' => 'irving@meatbasket.com', 'hours' => "Mon–Thu 10:30 am – 9 pm\nFri 10:30 am – 10 pm\nSat 9:30 am – 10 pm\nSun 9:30 am – 9:30 pm", 'is_active' => 1, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Frisco', 'address_line1' => '13089 Main St #200', 'address_line2' => null, 'city' => 'Frisco', 'state' => 'TX', 'zip' => '75035', 'phone' => '469-347-7117', 'email' => null, 'hours' => "Mon–Thu 10:30 am – 9 pm\nFri 10:30 am – 10 pm\nSat 9:30 am – 10 pm\nSun 9:30 am – 9:30 pm", 'is_active' => 1, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'store_id')) {
                $table->unsignedBigInteger('store_id')->nullable()->after('vid');
                $table->string('store_name', 120)->nullable()->after('store_id');
                $table->string('store_phone', 30)->nullable()->after('store_name');
                $table->string('store_address', 255)->nullable()->after('store_phone');
                $table->index('store_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'store_id')) {
                $table->dropIndex(['store_id']);
                $table->dropColumn(['store_id', 'store_name', 'store_phone', 'store_address']);
            }
        });
        Schema::dropIfExists('stores');
    }
};
