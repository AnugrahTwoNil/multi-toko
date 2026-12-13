<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function table(string $name, Closure $columns): void
    {
        Schema::create($name, function (Blueprint $t) use ($columns) {
            $t->id();
            $columns($t);
            $t->timestamps();
        });
    }

    public function up(): void
    {
        $this->table('posts', function ($t) {
            $t->string('title'); $t->string('slug')->unique(); $t->text('excerpt')->nullable();
            $t->longText('content'); $t->string('image_path')->nullable();
            $t->string('meta_description')->nullable(); $t->timestamp('published_at')->nullable();
        });
        $this->table('portfolios', function ($t) {
            $t->string('title'); $t->string('slug')->unique(); $t->text('description')->nullable();
            $t->string('image_path')->nullable(); $t->string('client_name')->nullable(); $t->string('link')->nullable();
        });
        $this->table('galleries', function ($t) {
            $t->string('title'); $t->string('slug')->unique(); $t->text('description')->nullable();
            $t->string('image_path')->nullable();
        });
        $this->table('gallery_images', function ($t) {
            $t->foreignId('gallery_id')->constrained()->cascadeOnDelete(); $t->string('image_path');
            $t->string('caption')->nullable(); $t->unsignedInteger('sort_order')->default(0);
        });
        $this->table('clients', function ($t) {
            $t->string('name'); $t->string('logo_path')->nullable(); $t->string('url')->nullable();
        });
        $this->table('products', function ($t) {
            $t->string('title'); $t->string('slug')->unique(); $t->text('description');
            $t->unsignedInteger('price'); $t->string('cover_image')->nullable(); $t->boolean('is_active')->default(true);
        });
        $this->table('product_files', function ($t) {
            $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->string('file_path');
            $t->string('file_name'); $t->unsignedBigInteger('file_size')->default(0);
        });
        $this->table('orders', function ($t) {
            $t->string('order_code')->unique(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('buyer_name'); $t->string('buyer_email'); $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('amount'); $t->string('status')->default('pending'); $t->string('payment_type')->nullable();
            $t->string('midtrans_transaction_id')->nullable(); $t->timestamp('paid_at')->nullable();
        });
        $this->table('download_tokens', function ($t) {
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_file_id')->constrained()->cascadeOnDelete();
            $t->string('token', 64)->unique(); $t->timestamp('expires_at');
        });
        $this->table('page_views', function ($t) {
            $t->string('path'); $t->string('ip', 45)->nullable(); $t->text('user_agent')->nullable();
            $t->text('referrer')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['page_views', 'download_tokens', 'orders', 'product_files', 'products', 'clients', 'gallery_images', 'galleries', 'portfolios', 'posts'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
