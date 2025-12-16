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
        Schema::create('m_itemimages', function (Blueprint $table) {

            $table->id(); // auto generate ID

            $table->foreignId('Item_Code')
                ->constrained('m_items')
                ->cascadeOnDelete();

            $table->string('Image_Name', 255)->nullable(); // stored file name / path

            $table->integer('Serial_no')->nullable(); // 1–5

            $table->dateTime('CreatedDate')->useCurrent()->nullable();
            $table->dateTime('UpdatedDate')->useCurrent()->useCurrentOnUpdate()->nullable();

            $table->unsignedInteger('Createdby')->nullable();
            $table->unsignedInteger('Updatedby')->nullable();

            // Prevent duplicate serial numbers per item
            $table->unique(['Item_Code', 'Serial_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m__item_images');
    }
};
