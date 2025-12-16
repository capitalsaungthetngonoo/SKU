<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('m_skus', function (Blueprint $table) {
            // Item_AdminCode (auto generate)
            $table->id('Item_AdminCode');

            // FK → Item
            $table->foreignId('Item_Code')
                ->constrained('m_items')
                ->cascadeOnDelete();

            $table->string('Size_Name', 32);
            $table->string('Color_Name', 32);

            $table->integer('Size_Code');
            $table->integer('Color_Code');

            // JAN code (13 digits, NOT bigint)
            $table->char('JanCode', 13);

            $table->integer('Quantity')->default(0);

            $table->dateTime('CreatedDate')->useCurrent()->nullable();
            $table->dateTime('UpdatedDate')->useCurrent()->useCurrentOnUpdate()->nullable();

            $table->unsignedInteger('Createdby')->nullable();
            $table->unsignedInteger('Updatedby')->nullable();

            // Optional: avoid duplicate SKU per item
            $table->unique(['Item_Code', 'Size_Code', 'Color_Code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m__s_k_u_s');
    }
};
