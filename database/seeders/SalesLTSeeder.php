<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str; // Added for Str::uuid()

class SalesLTSeeder extends Seeder
{
    public function run(): void
    {
        // Disable Foreign Key Checks for SQLite/MySQL to allow partial disjointed data
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } else {
            Schema::disableForeignKeyConstraints();
        }

        // Address
        DB::table('saleslt_address')->insertOrIgnore([
            ['AddressID' => 9, 'AddressLine1' => '8713 Yosemite Ct.', 'AddressLine2' => NULL, 'City' => 'Bothell', 'StateProvince' => 'Washington', 'CountryRegion' => 'United States', 'PostalCode' => '98011', 'rowguid' => '268AF621-76D7-4C78-9441-144FD139821A', 'ModifiedDate' => '2006-07-01 00:00:00'],
            ['AddressID' => 11, 'AddressLine1' => '1318 Lasalle Street', 'AddressLine2' => NULL, 'City' => 'Bothell', 'StateProvince' => 'Washington', 'CountryRegion' => 'United States', 'PostalCode' => '98011', 'rowguid' => '981B3303-ACA2-49C7-9A96-FB670785B269', 'ModifiedDate' => '2007-04-01 00:00:00'],
            ['AddressID' => 25, 'AddressLine1' => '9178 Jumping St.', 'AddressLine2' => NULL, 'City' => 'Dallas', 'StateProvince' => 'Texas', 'CountryRegion' => 'United States', 'PostalCode' => '75201', 'rowguid' => 'C8DF3BD9-48F0-4654-A8DD-14A67A84D3C6', 'ModifiedDate' => '2006-09-01 00:00:00'],
            ['AddressID' => 28, 'AddressLine1' => '9228 Via Del Sol', 'AddressLine2' => NULL, 'City' => 'Phoenix', 'StateProvince' => 'Arizona', 'CountryRegion' => 'United States', 'PostalCode' => '85004', 'rowguid' => '12AE5EE1-FC3E-468B-9B92-3B970B169774', 'ModifiedDate' => '2005-09-01 00:00:00'],
            ['AddressID' => 32, 'AddressLine1' => '26910 Indela Road', 'AddressLine2' => NULL, 'City' => 'Montreal', 'StateProvince' => 'Quebec', 'CountryRegion' => 'Canada', 'PostalCode' => 'H1Y 2H5', 'rowguid' => '84A95F62-3AE8-4E7E-BBD5-5A6F00CD982D', 'ModifiedDate' => '2006-08-01 00:00:00'],
            ['AddressID' => 185, 'AddressLine1' => '2681 Eagle Peak', 'AddressLine2' => NULL, 'City' => 'Bellevue', 'StateProvince' => 'Washington', 'CountryRegion' => 'United States', 'PostalCode' => '98004', 'rowguid' => '7BCCF442-2268-46CC-8472-14C44C14E98C', 'ModifiedDate' => '2006-09-01 00:00:00'],
            ['AddressID' => 297, 'AddressLine1' => '7943 Walnut Ave', 'AddressLine2' => NULL, 'City' => 'Renton', 'StateProvince' => 'Washington', 'CountryRegion' => 'United States', 'PostalCode' => '98055', 'rowguid' => '52410DA4-2778-4B1D-A599-95746625CE6D', 'ModifiedDate' => '2006-08-01 00:00:00'],
        ]);

        // Customer
        DB::table('saleslt_customer')->insertOrIgnore([
            ['CustomerID' => 1, 'NameStyle' => 0, 'Title' => 'Mr.', 'FirstName' => 'Orlando', 'MiddleName' => 'N.', 'LastName' => 'Gee', 'Suffix' => NULL, 'CompanyName' => 'A Bike Store', 'SalesPerson' => 'adventure-works\pamela0', 'EmailAddress' => 'orlando0@adventure-works.com', 'Phone' => '245-555-0173', 'PasswordHash' => 'L/Rlwxzp4w7RWmEgXX+/A7cXaePEPcp+KwQhl2fJL7w=', 'PasswordSalt' => '1KjXYs4=', 'rowguid' => '3F5AE95E-B87D-4AED-95B4-C3797AFCB74F', 'ModifiedDate' => '2005-08-01 00:00:00'],
            ['CustomerID' => 2, 'NameStyle' => 0, 'Title' => 'Mr.', 'FirstName' => 'Keith', 'MiddleName' => NULL, 'LastName' => 'Harris', 'Suffix' => NULL, 'CompanyName' => 'Progressive Sports', 'SalesPerson' => 'adventure-works\david8', 'EmailAddress' => 'keith0@adventure-works.com', 'Phone' => '170-555-0127', 'PasswordHash' => 'YPdtRdvqeAhj6wyxEsFdshBDNXxkCXn+CRgbvJItknw=', 'PasswordSalt' => 'fs1ZGhY=', 'rowguid' => 'E552F657-A9AF-4A7D-A645-C429D6E02491', 'ModifiedDate' => '2006-08-01 00:00:00'],
            ['CustomerID' => 3, 'NameStyle' => 0, 'Title' => 'Ms.', 'FirstName' => 'Donna', 'MiddleName' => 'F.', 'LastName' => 'Carreras', 'Suffix' => NULL, 'CompanyName' => 'Advanced Bike Components', 'SalesPerson' => 'adventure-works\jillian0', 'EmailAddress' => 'donna0@adventure-works.com', 'Phone' => '279-555-0130', 'PasswordHash' => 'LNoK27abGQo48gGue3EBV/UrlYSToV0/s87dCRV7uJk=', 'PasswordSalt' => 'YTNH5Rw=', 'rowguid' => '130774B1-DB21-4EF3-98C8-C104BCD6ED6D', 'ModifiedDate' => '2005-09-01 00:00:00'],
            ['CustomerID' => 4, 'NameStyle' => 0, 'Title' => 'Ms.', 'FirstName' => 'Janet', 'MiddleName' => 'M.', 'LastName' => 'Gates', 'Suffix' => NULL, 'CompanyName' => 'Modular Cycle Systems', 'SalesPerson' => 'adventure-works\jillian0', 'EmailAddress' => 'janet1@adventure-works.com', 'Phone' => '710-555-0173', 'PasswordHash' => 'ElzTpSNbUW1Ut+L5cWlfR7MF6nBZia8WpmGaQPjLOJA=', 'PasswordSalt' => 'nm7D5e4=', 'rowguid' => 'FF862851-1DAA-4044-BE7C-3E85583C054D', 'ModifiedDate' => '2006-07-01 00:00:00'],
        ]);

        // Fix missing deps for CustomerAddress
        $this->ensureCustomerExists([29485, 29486, 29489, 29490, 29492]);
        $this->ensureAddressExists([1086, 621, 1069, 887, 618]);

        // CustomerAddress
        DB::table('saleslt_customer_address')->insertOrIgnore([
            ['CustomerID' => 29485, 'AddressID' => 1086, 'AddressType' => 'Main Office', 'rowguid' => '16765338-DBE4-4421-B5E9-3836B9278E63', 'ModifiedDate' => '2007-09-01 00:00:00'],
            ['CustomerID' => 29486, 'AddressID' => 621, 'AddressType' => 'Main Office', 'rowguid' => '22B3E910-14AF-4ED5-8B4D-23BBE757414D', 'ModifiedDate' => '2005-09-01 00:00:00'],
            ['CustomerID' => 29489, 'AddressID' => 1069, 'AddressType' => 'Main Office', 'rowguid' => 'A095C88B-D7E6-4178-A078-2ECA44214801', 'ModifiedDate' => '2005-07-01 00:00:00'],
            ['CustomerID' => 29490, 'AddressID' => 887, 'AddressType' => 'Main Office', 'rowguid' => 'F12E1702-D897-4035-B614-0FE2C72168A9', 'ModifiedDate' => '2006-09-01 00:00:00'],
            ['CustomerID' => 29492, 'AddressID' => 618, 'AddressType' => 'Main Office', 'rowguid' => '5B3B3EB2-3F43-47ED-A20C-23697DABF23B', 'ModifiedDate' => '2006-12-01 00:00:00'],
        ]);

        // Product Category
        DB::table('saleslt_product_category')->insertOrIgnore([
            ['ProductCategoryID' => 1, 'ParentProductCategoryID' => NULL, 'Name' => 'Bikes', 'rowguid' => 'CFBDA25C-DF71-47A7-B81B-64EE161AA37C', 'ModifiedDate' => '2002-06-01 00:00:00'],
            ['ProductCategoryID' => 2, 'ParentProductCategoryID' => NULL, 'Name' => 'Components', 'rowguid' => 'C657828D-D808-4ABA-91A3-AF2CE02300E9', 'ModifiedDate' => '2002-06-01 00:00:00'],
            ['ProductCategoryID' => 3, 'ParentProductCategoryID' => NULL, 'Name' => 'Clothing', 'rowguid' => '10A7C342-CA82-48D4-8A38-46A2EB089B74', 'ModifiedDate' => '2002-06-01 00:00:00'],
            ['ProductCategoryID' => 4, 'ParentProductCategoryID' => NULL, 'Name' => 'Accessories', 'rowguid' => '2BE3BE36-D9A2-4EEE-B593-ED895D97C2A6', 'ModifiedDate' => '2002-06-01 00:00:00'],
            ['ProductCategoryID' => 5, 'ParentProductCategoryID' => 1, 'Name' => 'Mountain Bikes', 'rowguid' => '2D364ADE-264A-433C-B092-4FCBF3804E01', 'ModifiedDate' => '2002-06-01 00:00:00'],
        ]);

        // Product Model
        DB::table('saleslt_product_model')->insertOrIgnore([
            ['ProductModelID' => 1, 'Name' => 'Classic Vest', 'CatalogDescription' => NULL, 'rowguid' => '29321D47-1E4C-4AAC-887C-19634328C25E', 'ModifiedDate' => '2007-06-01 00:00:00'],
            ['ProductModelID' => 2, 'Name' => 'Cycling Cap', 'CatalogDescription' => NULL, 'rowguid' => '474FB654-3C96-4CB9-82DF-2152EEFFBDB0', 'ModifiedDate' => '2005-06-01 00:00:00'],
            ['ProductModelID' => 3, 'Name' => 'Full-Finger Gloves', 'CatalogDescription' => NULL, 'rowguid' => 'A75483FE-3C47-4AA4-93CF-664B51192987', 'ModifiedDate' => '2006-06-01 00:00:00'],
            ['ProductModelID' => 4, 'Name' => 'Half-Finger Gloves', 'CatalogDescription' => NULL, 'rowguid' => '14B56F2A-D4AA-40A4-B9A2-984F165ED702', 'ModifiedDate' => '2006-06-01 00:00:00'],
            ['ProductModelID' => 5, 'Name' => 'HL Mountain Frame', 'CatalogDescription' => NULL, 'rowguid' => 'FDD5407B-C2DB-49D1-A86B-C13A2E3582A2', 'ModifiedDate' => '2005-06-01 00:00:00'],
        ]);

        // Product Description
        DB::table('saleslt_product_description')->insertOrIgnore([
            ['ProductDescriptionID' => 3, 'Description' => 'Chromoly steel.', 'rowguid' => '301EED3A-1A82-4855-99CB-2AFE8290D641', 'ModifiedDate' => '2007-06-01 00:00:00'],
            ['ProductDescriptionID' => 4, 'Description' => 'Aluminum alloy cups; large diameter spindle.', 'rowguid' => 'DFEBA528-DA11-4650-9D86-CAFDA7294EB0', 'ModifiedDate' => '2007-06-01 00:00:00'],
            ['ProductDescriptionID' => 5, 'Description' => 'Aluminum alloy cups and a hollow axle.', 'rowguid' => 'F7178DA7-1A7E-4997-8470-06737181305E', 'ModifiedDate' => '2007-06-01 00:00:00'],
            ['ProductDescriptionID' => 8, 'Description' => 'Suitable for any type of riding, on or off-road. Fits any budget. Smooth-shifting with a comfortable ride.', 'rowguid' => '8E6746E5-AD97-46E2-BD24-FCEA075C3B52', 'ModifiedDate' => '2007-06-01 00:00:00'],
            ['ProductDescriptionID' => 64, 'Description' => 'This bike delivers a high-level of performance on a budget. It is responsive and maneuverable, and offers peace-of-mind when you decide to go off-road.', 'rowguid' => '7B1C4E90-85E2-4792-B47B-E0C424E2EC94', 'ModifiedDate' => '2007-06-01 00:00:00'],
            ['ProductDescriptionID' => 88, 'Description' => 'For true trail addicts.  An extremely durable bike that will go anywhere and keep you in control on challenging terrain - without breaking your budget.', 'rowguid' => '4C1AD253-357E-4A98-B02E-02180AA406F6', 'ModifiedDate' => '2007-06-01 00:00:00'],
        ]);

        // Missing descriptions for ModelDesc
        $this->ensureDescriptionExists([1199, 1467, 1589, 1712]);

        // ProductModelProductDescription
        DB::table('saleslt_product_model_product_description')->insertOrIgnore([
            ['ProductModelID' => 1, 'ProductDescriptionID' => 1199, 'Culture' => 'en', 'rowguid' => '4D00B649-027A-4F99-A380-F22A46EC8638', 'ModifiedDate' => '2007-06-01 00:00:00'],
            ['ProductModelID' => 1, 'ProductDescriptionID' => 1467, 'Culture' => 'ar', 'rowguid' => '7DE7204E-4EFC-40F7-B9E6-0CEB4162399C', 'ModifiedDate' => '2007-06-01 00:00:00'],
            ['ProductModelID' => 1, 'ProductDescriptionID' => 1589, 'Culture' => 'fr', 'rowguid' => '20BFFCF4-BFA6-400B-BF34-9A689779EAE4', 'ModifiedDate' => '2007-06-01 00:00:00'],
            ['ProductModelID' => 1, 'ProductDescriptionID' => 1712, 'Culture' => 'th', 'rowguid' => 'AF18BC29-F378-4512-A59B-D55217F4F82B', 'ModifiedDate' => '2007-06-01 00:00:00'],
        ]);

        // Fix missing deps for Product
        $this->ensureCategoryExists([18, 35]);
        $this->ensureModelExists([6, 33]);

        // Product
        DB::table('saleslt_product')->insertOrIgnore([
            ['ProductID' => 680, 'Name' => 'HL Road Frame - Black, 58', 'ProductNumber' => 'FR-R92B-58', 'Color' => 'Black', 'StandardCost' => 1059.31, 'ListPrice' => 1431.5, 'Size' => '58', 'Weight' => 1016.04, 'ProductCategoryID' => 18, 'ProductModelID' => 6, 'SellStartDate' => '2002-06-01 00:00:00', 'SellEndDate' => NULL, 'DiscontinuedDate' => NULL, 'ThumbNailPhoto' => NULL, 'ThumbnailPhotoFileName' => 'no_image_available_small.gif', 'rowguid' => '43DD68D6-14A4-461F-9069-55309D90EA7E', 'ModifiedDate' => '2008-03-11 10:01:36'],
            ['ProductID' => 706, 'Name' => 'HL Road Frame - Red, 58', 'ProductNumber' => 'FR-R92R-58', 'Color' => 'Red', 'StandardCost' => 1059.31, 'ListPrice' => 1431.5, 'Size' => '58', 'Weight' => 1016.04, 'ProductCategoryID' => 18, 'ProductModelID' => 6, 'SellStartDate' => '2002-06-01 00:00:00', 'SellEndDate' => NULL, 'DiscontinuedDate' => NULL, 'ThumbNailPhoto' => NULL, 'ThumbnailPhotoFileName' => 'no_image_available_small.gif', 'rowguid' => '9540FF17-2712-4C90-A3D1-8CE5568B2462', 'ModifiedDate' => '2008-03-11 10:01:36'],
            ['ProductID' => 707, 'Name' => 'Sport-100 Helmet, Red', 'ProductNumber' => 'HL-U509-R', 'Color' => 'Red', 'StandardCost' => 13.09, 'ListPrice' => 34.99, 'Size' => NULL, 'Weight' => NULL, 'ProductCategoryID' => 35, 'ProductModelID' => 33, 'SellStartDate' => '2005-07-01 00:00:00', 'SellEndDate' => NULL, 'DiscontinuedDate' => NULL, 'ThumbNailPhoto' => NULL, 'ThumbnailPhotoFileName' => 'no_image_available_small.gif', 'rowguid' => '2E1EF41A-C08A-4FF6-8ADA-BDE58B64A712', 'ModifiedDate' => '2008-03-11 10:01:36'],
            ['ProductID' => 708, 'Name' => 'Sport-100 Helmet, Black', 'ProductNumber' => 'HL-U509', 'Color' => 'Black', 'StandardCost' => 13.09, 'ListPrice' => 34.99, 'Size' => NULL, 'Weight' => NULL, 'ProductCategoryID' => 35, 'ProductModelID' => 33, 'SellStartDate' => '2005-07-01 00:00:00', 'SellEndDate' => NULL, 'DiscontinuedDate' => NULL, 'ThumbNailPhoto' => NULL, 'ThumbnailPhotoFileName' => 'no_image_available_small.gif', 'rowguid' => 'A25A44FB-C2DE-4268-958F-110B8D7621E2', 'ModifiedDate' => '2008-03-11 10:01:36'],
        ]);

        // Fix missing deps for SalesOrderHeader
        $this->ensureCustomerExists([29847, 30072]);
        $this->ensureAddressExists([1092, 640]);

        // SalesOrderHeader
        DB::table('saleslt_sales_order_header')->insertOrIgnore([
            ['SalesOrderID' => 71774, 'RevisionNumber' => 2, 'OrderDate' => '2008-06-01 00:00:00', 'DueDate' => '2008-06-13 00:00:00', 'ShipDate' => '2008-06-08 00:00:00', 'Status' => 5, 'OnlineOrderFlag' => 0, 'SalesOrderNumber' => 'SO71774', 'PurchaseOrderNumber' => 'PO348186287', 'AccountNumber' => '10-4020-000609', 'CustomerID' => 29847, 'ShipToAddressID' => 1092, 'BillToAddressID' => 1092, 'ShipMethod' => 'CARGO TRANSPORT 5', 'CreditCardApprovalCode' => NULL, 'SubTotal' => 880.35, 'TaxAmt' => 70.43, 'Freight' => 22.01, 'TotalDue' => 972.78, 'Comment' => NULL, 'rowguid' => '89E42CDC-8506-48A2-B89B-EB3E64E3554E', 'ModifiedDate' => '2008-06-08 00:00:00'],
            ['SalesOrderID' => 71776, 'RevisionNumber' => 2, 'OrderDate' => '2008-06-01 00:00:00', 'DueDate' => '2008-06-13 00:00:00', 'ShipDate' => '2008-06-08 00:00:00', 'Status' => 5, 'OnlineOrderFlag' => 0, 'SalesOrderNumber' => 'SO71776', 'PurchaseOrderNumber' => 'PO19952192051', 'AccountNumber' => '10-4020-000106', 'CustomerID' => 30072, 'ShipToAddressID' => 640, 'BillToAddressID' => 640, 'ShipMethod' => 'CARGO TRANSPORT 5', 'CreditCardApprovalCode' => NULL, 'SubTotal' => 78.81, 'TaxAmt' => 6.31, 'Freight' => 1.97, 'TotalDue' => 87.09, 'Comment' => NULL, 'rowguid' => '22E42CDC-8506-48A2-B89B-EB3E64E3554E', 'ModifiedDate' => '2008-06-08 00:00:00']
        ]);

        // Fix missing deps for SalesOrderDetail
        $this->ensureSalesOrderHeaderExists([71780]);
        $this->ensureProductExists([836, 822, 907, 905]);

        // SalesOrderDetail
        DB::table('saleslt_sales_order_detail')->insertOrIgnore([
            ['SalesOrderID' => 71774, 'SalesOrderDetailID' => 110562, 'OrderQty' => 1, 'ProductID' => 836, 'UnitPrice' => 356.9, 'UnitPriceDiscount' => 0, 'LineTotal' => 356.9, 'rowguid' => 'E3A1994C-7A68-4CE8-96A3-77FDD3BBD730', 'ModifiedDate' => '2008-06-01 00:00:00'],
            ['SalesOrderID' => 71774, 'SalesOrderDetailID' => 110563, 'OrderQty' => 1, 'ProductID' => 822, 'UnitPrice' => 356.9, 'UnitPriceDiscount' => 0, 'LineTotal' => 356.9, 'rowguid' => '5C77F557-FDB6-43BA-90B9-9A7AEC55CA32', 'ModifiedDate' => '2008-06-01 00:00:00'],
            ['SalesOrderID' => 71776, 'SalesOrderDetailID' => 110567, 'OrderQty' => 1, 'ProductID' => 907, 'UnitPrice' => 63.9, 'UnitPriceDiscount' => 0, 'LineTotal' => 63.9, 'rowguid' => '6DBFE398-D15D-425E-AA58-88178FE360E5', 'ModifiedDate' => '2008-06-01 00:00:00'],
            ['SalesOrderID' => 71780, 'SalesOrderDetailID' => 110616, 'OrderQty' => 4, 'ProductID' => 905, 'UnitPrice' => 218.45, 'UnitPriceDiscount' => 0, 'LineTotal' => 873.82, 'rowguid' => '377246C9-4483-48ED-A5B9-E56F005364E0', 'ModifiedDate' => '2008-06-01 00:00:00'],
        ]);

        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            Schema::enableForeignKeyConstraints();
        }
    }

    private function ensureCustomerExists(array $ids)
    {
        foreach ($ids as $id) {
            DB::table('saleslt_customer')->insertOrIgnore(['CustomerID' => $id, 'FirstName' => 'Dummy', 'LastName' => 'User', 'PasswordHash' => 'x', 'PasswordSalt' => 'x', 'rowguid' => (string) Str::uuid(), 'ModifiedDate' => now()]);
        }
    }
    private function ensureAddressExists(array $ids)
    {
        foreach ($ids as $id) {
            DB::table('saleslt_address')->insertOrIgnore(['AddressID' => $id, 'AddressLine1' => 'Dummy', 'City' => 'Dummy', 'StateProvince' => 'Dummy', 'CountryRegion' => 'Dummy', 'PostalCode' => '00000', 'rowguid' => (string) Str::uuid(), 'ModifiedDate' => now()]);
        }
    }
    private function ensureCategoryExists(array $ids)
    {
        foreach ($ids as $id) {
            DB::table('saleslt_product_category')->insertOrIgnore(['ProductCategoryID' => $id, 'Name' => 'Dummy Cat', 'rowguid' => (string) Str::uuid(), 'ModifiedDate' => now()]);
        }
    }
    private function ensureModelExists(array $ids)
    {
        foreach ($ids as $id) {
            DB::table('saleslt_product_model')->insertOrIgnore(['ProductModelID' => $id, 'Name' => 'Dummy Model', 'rowguid' => (string) Str::uuid(), 'ModifiedDate' => now()]);
        }
    }
    private function ensureDescriptionExists(array $ids)
    {
        foreach ($ids as $id) {
            DB::table('saleslt_product_description')->insertOrIgnore(['ProductDescriptionID' => $id, 'Description' => 'Dummy Desc', 'rowguid' => (string) Str::uuid(), 'ModifiedDate' => now()]);
        }
    }
    private function ensureProductExists(array $ids)
    {
        foreach ($ids as $id) {
            DB::table('saleslt_product')->insertOrIgnore(['ProductID' => $id, 'Name' => 'Dummy Product', 'ProductNumber' => 'DUMMY-' . $id, 'StandardCost' => 0, 'ListPrice' => 0, 'SellStartDate' => now(), 'rowguid' => (string) Str::uuid(), 'ModifiedDate' => now()]);
        }
    }
    private function ensureSalesOrderHeaderExists(array $ids)
    {
        foreach ($ids as $id) {
            // Needs CustomerID 1 to exist at least
            DB::table('saleslt_sales_order_header')->insertOrIgnore(['SalesOrderID' => $id, 'RevisionNumber' => 1, 'OrderDate' => now(), 'DueDate' => now(), 'Status' => 1, 'SalesOrderNumber' => 'SO' . $id, 'CustomerID' => 1, 'SubTotal' => 0, 'TaxAmt' => 0, 'Freight' => 0, 'TotalDue' => 0, 'ShipMethod' => 'Standard', 'rowguid' => (string) Str::uuid(), 'ModifiedDate' => now()]);
        }
    }
}
