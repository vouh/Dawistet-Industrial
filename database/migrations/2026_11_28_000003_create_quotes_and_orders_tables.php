<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->nullable()->unique(); // Q-0001, set after insert
            $table->foreignId('enquiry_id')->nullable()->constrained()->nullOnDelete();
            $this->customerAndTotals($table);
            $table->string('status', 16)->default('draft')->index();
            $table->date('valid_until')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->nullable()->unique(); // O-0001, set after insert
            $table->foreignId('quote_id')->nullable()->constrained()->nullOnDelete();
            $this->customerAndTotals($table);
            $table->string('status', 16)->default('pending')->index();
            $table->unsignedInteger('amount_paid')->default(0); // KES
            $table->date('due_date')->nullable();
            $table->timestamps();
        });

        foreach (['quote', 'order'] as $parent) {
            Schema::create("{$parent}_items", function (Blueprint $table) use ($parent) {
                $table->id();
                $table->foreignId("{$parent}_id")->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
                $table->string('description');
                $table->decimal('quantity', 10, 2);
                $table->string('unit', 20)->nullable(); // roll, bag, pc, m², …
                $table->unsignedInteger('unit_price'); // KES
                $table->unsignedInteger('line_total'); // KES, quantity × unit_price rounded
                $table->unsignedSmallInteger('position')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('quote_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('quotes');
    }

    /** Customer snapshot and money columns shared by quotes and orders. */
    private function customerAndTotals(Blueprint $table): void
    {
        $table->string('customer_name');
        $table->string('company')->nullable();
        $table->string('phone', 40)->nullable();
        $table->string('email')->nullable();
        $table->text('notes')->nullable();
        $table->unsignedInteger('subtotal')->default(0);
        $table->unsignedInteger('discount')->default(0);
        $table->unsignedTinyInteger('vat_rate')->default(0); // percent, e.g. 16
        $table->unsignedInteger('vat_amount')->default(0);
        $table->unsignedInteger('total')->default(0);
    }
};
