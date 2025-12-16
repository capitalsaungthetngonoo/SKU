<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('m_items', function (Blueprint $table) {
            $table->id(); // Auto-increment ID (bigint in MSSQL)
            $table->string('Item_Code', 50)->unique();   // nvarchar(50)
            $table->string('Item_Name', 200);  // nvarchar(200)
            $table->string('JanCD', 32)->nullable();       // nvarchar(32)

            $table->string('MakerName', 100)->nullable(); // nvarchar(100)
            $table->string('Memo', 300)->nullable();

            $table->decimal('ListPrice', 19, 4);
            $table->decimal('SalePrice', 19, 4);
            $table->dateTime('CreatedDate')->useCurrent()->nullable(); // default to current date/time
            $table->dateTime('UpdatedDate')->useCurrent()->useCurrentOnUpdate()->nullable(); // default current on update

            $table->unsignedInteger('Createdby')->nullable(); // Int
            $table->unsignedInteger('Updatedby')->nullable(); // Int
        });
        // DB::statement("ALTER TABLE m_item ADD ListPrice MONEY");
        // DB::statement("ALTER TABLE m_item ADD SalePrice MONEY");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_items');
    }
};
