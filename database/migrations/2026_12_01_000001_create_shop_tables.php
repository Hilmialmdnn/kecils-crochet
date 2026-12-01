<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_admin')->default(false)->after('password');
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->unsignedInteger('price');
            $t->unsignedInteger('stock')->default(0);
            $t->boolean('is_preorder')->default(true);
            $t->string('image')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('customer_name');
            $t->string('phone', 20);
            $t->text('address');
            $t->text('note')->nullable();
            $t->unsignedInteger('total')->default(0);
            $t->string('status')->default('pending');
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->unsignedInteger('price');
            $t->unsignedInteger('qty');
            $t->timestamps();
        });

        Schema::create('custom_requests', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone', 20);
            $t->text('description');
            $t->unsignedInteger('budget')->nullable();
            $t->string('reference_image')->nullable();
            $t->string('status')->default('baru');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_requests');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
