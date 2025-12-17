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
        // Product Category
        Schema::create('saleslt_product_category', function (Blueprint $table) {
            $table->id('ProductCategoryID');
            $table->foreignId('ParentProductCategoryID')->nullable()->constrained('saleslt_product_category', 'ProductCategoryID');
            $table->string('Name');
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();
        });

        // Product Model
        Schema::create('saleslt_product_model', function (Blueprint $table) {
            $table->id('ProductModelID');
            $table->string('Name');
            $table->string('CatalogDescription')->nullable();
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();
        });

        // Product Description
        Schema::create('saleslt_product_description', function (Blueprint $table) {
            $table->id('ProductDescriptionID');
            $table->text('Description');
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();
        });

        // Product
        Schema::create('saleslt_product', function (Blueprint $table) {
            $table->id('ProductID');
            $table->string('Name');
            $table->string('ProductNumber');
            $table->string('Color')->nullable();
            $table->decimal('StandardCost', 8, 2);
            $table->decimal('ListPrice', 8, 2);
            $table->string('Size')->nullable();
            $table->decimal('Weight', 8, 2)->nullable();
            $table->foreignId('ProductCategoryID')->nullable()->constrained('saleslt_product_category', 'ProductCategoryID');
            $table->foreignId('ProductModelID')->nullable()->constrained('saleslt_product_model', 'ProductModelID');
            $table->dateTime('SellStartDate');
            $table->dateTime('SellEndDate')->nullable();
            $table->dateTime('DiscontinuedDate')->nullable();
            $table->binary('ThumbNailPhoto')->nullable();
            $table->string('ThumbnailPhotoFileName')->nullable();
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();
        });

        // Product Model Product Description
        Schema::create('saleslt_product_model_product_description', function (Blueprint $table) {
            $table->foreignId('ProductModelID')->constrained('saleslt_product_model', 'ProductModelID');
            $table->foreignId('ProductDescriptionID')->constrained('saleslt_product_description', 'ProductDescriptionID');
            $table->string('Culture');
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();

            $table->primary(['ProductModelID', 'ProductDescriptionID', 'Culture'], 'pm_pd_culture_primary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saleslt_product_tables');
    }
};
