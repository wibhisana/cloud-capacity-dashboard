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
        // Sales Order Header
        Schema::create('saleslt_sales_order_header', function (Blueprint $table) {
            $table->id('SalesOrderID');
            $table->tinyInteger('RevisionNumber');
            $table->dateTime('OrderDate');
            $table->dateTime('DueDate');
            $table->dateTime('ShipDate')->nullable();
            $table->tinyInteger('Status');
            $table->boolean('OnlineOrderFlag')->default(true);
            $table->string('SalesOrderNumber'); // Computed column usually, but plain string here
            $table->string('PurchaseOrderNumber')->nullable();
            $table->string('AccountNumber')->nullable();
            $table->foreignId('CustomerID')->constrained('saleslt_customer', 'CustomerID');
            $table->foreignId('ShipToAddressID')->nullable()->constrained('saleslt_address', 'AddressID');
            $table->foreignId('BillToAddressID')->nullable()->constrained('saleslt_address', 'AddressID');
            $table->string('ShipMethod');
            $table->string('CreditCardApprovalCode')->nullable();
            $table->decimal('SubTotal', 8, 2);
            $table->decimal('TaxAmt', 8, 2);
            $table->decimal('Freight', 8, 2);
            $table->decimal('TotalDue', 8, 2); // often computed
            $table->text('Comment')->nullable();
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();
        });

        // Sales Order Detail
        Schema::create('saleslt_sales_order_detail', function (Blueprint $table) {
            $table->integer('SalesOrderID'); // Relationship defined manually or via FK if order matches
            // Referencing saleslt_sales_order_header.SalesOrderID
            $table->foreign('SalesOrderID')->references('SalesOrderID')->on('saleslt_sales_order_header')->onDelete('cascade');

            $table->id('SalesOrderDetailID');
            $table->integer('OrderQty');
            $table->foreignId('ProductID')->constrained('saleslt_product', 'ProductID');
            $table->decimal('UnitPrice', 8, 2);
            $table->decimal('UnitPriceDiscount', 8, 2);
            $table->decimal('LineTotal', 8, 2); // computed
            $table->uuid('rowguid');
            $table->dateTime('ModifiedDate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saleslt_sales_tables');
    }
};
