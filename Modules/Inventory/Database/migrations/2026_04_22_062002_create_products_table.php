<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique(); // เหมือน default_code ใน Odoo
            $table->text('description')->nullable();
            $table->decimal('list_price', 15, 2)->default(0.00);
            $table->integer('qty_available')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps(); // เก็บ create_date, write_date อัตโนมัติ
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
