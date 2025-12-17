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
        // Address
        Schema::create('saleslt_address', function (Blueprint $table) {
            $table->id('AddressID');
            $table->string('AddressLine1');
            $table->string('AddressLine2')->nullable();
            $table->string('City');
            $table->string('StateProvince');
            $table->string('CountryRegion');
            $table->string('PostalCode');
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();
        });

        // Customer
        Schema::create('saleslt_customer', function (Blueprint $table) {
            $table->id('CustomerID');
            $table->boolean('NameStyle')->default(false);
            $table->string('Title')->nullable();
            $table->string('FirstName');
            $table->string('MiddleName')->nullable();
            $table->string('LastName');
            $table->string('Suffix')->nullable();
            $table->string('CompanyName')->nullable();
            $table->string('SalesPerson')->nullable();
            $table->string('EmailAddress')->nullable();
            $table->string('Phone')->nullable();
            $table->string('PasswordHash');
            $table->string('PasswordSalt');
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();
        });

        // CustomerAddress
        Schema::create('saleslt_customer_address', function (Blueprint $table) {
            $table->foreignId('CustomerID')->constrained('saleslt_customer', 'CustomerID');
            $table->foreignId('AddressID')->constrained('saleslt_address', 'AddressID');
            $table->string('AddressType');
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();

            $table->primary(['CustomerID', 'AddressID']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saleslt_customer_tables');
    }
};
