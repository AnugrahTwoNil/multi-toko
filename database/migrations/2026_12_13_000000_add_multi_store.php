<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('buyer'));
        Schema::create('stores', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('name'); $t->text('description')->nullable(); $t->string('status')->default('pending'); $t->timestamps();
        });
        Schema::table('products', fn (Blueprint $t) => $t->foreignId('store_id')->nullable()->constrained()->cascadeOnDelete());
        Schema::create('shop_orders', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('store_id')->constrained()->cascadeOnDelete();
            $t->text('address'); $t->unsignedBigInteger('total'); $t->string('status')->default('menunggu konfirmasi'); $t->timestamps();
        });
        Schema::create('shop_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('shop_order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title'); $t->unsignedInteger('price'); $t->unsignedInteger('qty'); $t->timestamps();
        });
        DB::table('users')->whereIn('email', ['admin@gmail.com', 'admin@sekelik.com'])->update(['role' => 'admin']);
    }
};
