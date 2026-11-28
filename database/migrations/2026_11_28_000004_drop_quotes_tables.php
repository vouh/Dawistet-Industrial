<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// The Quotes module was removed from the admin; orders are created directly.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('quote_id');
        });
        Schema::dropIfExists('quote_items');
        Schema::dropIfExists('quotes');
    }

    public function down(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->nullable()->unique();
            $table->foreignId('enquiry_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('company')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedTinyInteger('vat_rate')->default(0);
            $table->unsignedInteger('vat_amount')->default(0);
            $table->unsignedInteger('total')->default(0);
            $table->string('status', 16)->default('draft')->index();
            $table->date('valid_until')->nullable();
            $table->timestamps();
        });

        Schema::create('quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('description');
            $table->decimal('quantity', 10, 2);
            $table->string('unit', 20)->nullable();
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('line_total');
            $table->unsignedSmallInteger('position')->default(0);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('quote_id')->nullable()->after('reference')->constrained()->nullOnDelete();
        });
    }
};
