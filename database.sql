-- Cloud Capacity Dashboard & SalesLT MySQL Dump

SET FOREIGN_KEY_CHECKS=0;

-- --------------------------------------------------------

-- Table structure for table `cluster`
DROP TABLE IF EXISTS `cluster`;
CREATE TABLE `cluster` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cluster_name` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `cluster`
INSERT INTO `cluster` (`id`, `cluster_name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Cluster A', 1, NOW(), NOW()),
(2, 'Cluster B', 1, NOW(), NOW()),
(3, 'Cluster C', 1, NOW(), NOW());

-- --------------------------------------------------------

-- Table structure for table `cloud_capacity`
DROP TABLE IF EXISTS `cloud_capacity`;
CREATE TABLE `cloud_capacity` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cluster_id` bigint(20) unsigned NOT NULL,
  `cpu` int(11) NOT NULL,
  `mem` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cloud_capacity_cluster_id_foreign` (`cluster_id`),
  CONSTRAINT `cloud_capacity_cluster_id_foreign` FOREIGN KEY (`cluster_id`) REFERENCES `cluster` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `cloud_capacity`
INSERT INTO `cloud_capacity` (`cluster_id`, `cpu`, `mem`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 100, 256, 1, NOW(), NOW()),
(1, 50, 128, 1, NOW(), NOW()),
(2, 200, 512, 1, NOW(), NOW()),
(3, 80, 64, 1, NOW(), NOW());

-- --------------------------------------------------------

-- SalesLT Tables

-- Table structure for table `saleslt_address`
DROP TABLE IF EXISTS `saleslt_address`;
CREATE TABLE `saleslt_address` (
  `AddressID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `AddressLine1` varchar(255) NOT NULL,
  `AddressLine2` varchar(255) DEFAULT NULL,
  `City` varchar(255) NOT NULL,
  `StateProvince` varchar(255) NOT NULL,
  `CountryRegion` varchar(255) NOT NULL,
  `PostalCode` varchar(255) NOT NULL,
  `rowguid` char(36) NOT NULL,
  `ModifiedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`AddressID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `saleslt_address` (`AddressID`, `AddressLine1`, `City`, `StateProvince`, `CountryRegion`, `PostalCode`, `rowguid`, `ModifiedDate`) VALUES
(9, '8713 Yosemite Ct.', 'Bothell', 'Washington', 'United States', '98011', '268AF621-76D7-4C78-9441-144FD139821A', '2006-07-01 00:00:00'),
(11, '1318 Lasalle Street', 'Bothell', 'Washington', 'United States', '98011', '981B3303-ACA2-49C7-9A96-FB670785B269', '2007-04-01 00:00:00'),
(25, '9178 Jumping St.', 'Dallas', 'Texas', 'United States', '75201', 'C8DF3BD9-48F0-4654-A8DD-14A67A84D3C6', '2006-09-01 00:00:00');

-- --------------------------------------------------------

-- Table structure for table `saleslt_customer`
DROP TABLE IF EXISTS `saleslt_customer`;
CREATE TABLE `saleslt_customer` (
  `CustomerID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `NameStyle` tinyint(1) NOT NULL DEFAULT '0',
  `Title` varchar(255) DEFAULT NULL,
  `FirstName` varchar(255) NOT NULL,
  `MiddleName` varchar(255) DEFAULT NULL,
  `LastName` varchar(255) NOT NULL,
  `Suffix` varchar(255) DEFAULT NULL,
  `CompanyName` varchar(255) DEFAULT NULL,
  `SalesPerson` varchar(255) DEFAULT NULL,
  `EmailAddress` varchar(255) DEFAULT NULL,
  `Phone` varchar(255) DEFAULT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `PasswordSalt` varchar(255) NOT NULL,
  `rowguid` char(36) NOT NULL,
  `ModifiedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`CustomerID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `saleslt_customer` (`CustomerID`, `NameStyle`, `Title`, `FirstName`, `LastName`, `CompanyName`, `EmailAddress`, `PasswordHash`, `PasswordSalt`, `rowguid`, `ModifiedDate`) VALUES
(1, 0, 'Mr.', 'Orlando', 'Gee', 'A Bike Store', 'orlando0@adventure-works.com', 'L/Rlwxzp4w7RWmEgXX+/A7cXaePEPcp+KwQhl2fJL7w=', '1KjXYs4=', '3F5AE95E-B87D-4AED-95B4-C3797AFCB74F', '2005-08-01 00:00:00'),
(2, 0, 'Mr.', 'Keith', 'Harris', 'Progressive Sports', 'keith0@adventure-works.com', 'YPdtRdvqeAhj6wyxEsFdshBDNXxkCXn+CRgbvJItknw=', 'fs1ZGhY=', 'E552F657-A9AF-4A7D-A645-C429D6E02491', '2006-08-01 00:00:00');

-- --------------------------------------------------------

-- Table structure for table `saleslt_customer_address`
DROP TABLE IF EXISTS `saleslt_customer_address`;
CREATE TABLE `saleslt_customer_address` (
  `CustomerID` bigint(20) unsigned NOT NULL,
  `AddressID` bigint(20) unsigned NOT NULL,
  `AddressType` varchar(255) NOT NULL,
  `rowguid` char(36) NOT NULL,
  `ModifiedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`CustomerID`,`AddressID`),
  CONSTRAINT `saleslt_customer_address_customer_fk` FOREIGN KEY (`CustomerID`) REFERENCES `saleslt_customer` (`CustomerID`),
  CONSTRAINT `saleslt_customer_address_address_fk` FOREIGN KEY (`AddressID`) REFERENCES `saleslt_address` (`AddressID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

-- Table structure for table `saleslt_product_category`
DROP TABLE IF EXISTS `saleslt_product_category`;
CREATE TABLE `saleslt_product_category` (
  `ProductCategoryID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ParentProductCategoryID` bigint(20) unsigned DEFAULT NULL,
  `Name` varchar(255) NOT NULL,
  `rowguid` char(36) NOT NULL,
  `ModifiedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`ProductCategoryID`),
  CONSTRAINT `saleslt_product_category_parent_fk` FOREIGN KEY (`ParentProductCategoryID`) REFERENCES `saleslt_product_category` (`ProductCategoryID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `saleslt_product_category` (`ProductCategoryID`, `Name`, `rowguid`, `ModifiedDate`) VALUES
(1, 'Bikes', 'CFBDA25C-DF71-47A7-B81B-64EE161AA37C', '2002-06-01 00:00:00');

-- --------------------------------------------------------

-- Table structure for table `saleslt_product_model`
DROP TABLE IF EXISTS `saleslt_product_model`;
CREATE TABLE `saleslt_product_model` (
  `ProductModelID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `CatalogDescription` varchar(255) DEFAULT NULL,
  `rowguid` char(36) NOT NULL,
  `ModifiedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`ProductModelID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

-- Table structure for table `saleslt_product_description`
DROP TABLE IF EXISTS `saleslt_product_description`;
CREATE TABLE `saleslt_product_description` (
  `ProductDescriptionID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `Description` text NOT NULL,
  `rowguid` char(36) NOT NULL,
  `ModifiedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`ProductDescriptionID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

-- Table structure for table `saleslt_product`
DROP TABLE IF EXISTS `saleslt_product`;
CREATE TABLE `saleslt_product` (
  `ProductID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `ProductNumber` varchar(255) NOT NULL,
  `Color` varchar(255) DEFAULT NULL,
  `StandardCost` decimal(8,2) NOT NULL,
  `ListPrice` decimal(8,2) NOT NULL,
  `Size` varchar(255) DEFAULT NULL,
  `Weight` decimal(8,2) DEFAULT NULL,
  `ProductCategoryID` bigint(20) unsigned DEFAULT NULL,
  `ProductModelID` bigint(20) unsigned DEFAULT NULL,
  `SellStartDate` datetime NOT NULL,
  `SellEndDate` datetime DEFAULT NULL,
  `DiscontinuedDate` datetime DEFAULT NULL,
  `ThumbNailPhoto` blob DEFAULT NULL,
  `ThumbnailPhotoFileName` varchar(255) DEFAULT NULL,
  `rowguid` char(36) NOT NULL,
  `ModifiedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`ProductID`),
  CONSTRAINT `saleslt_product_category_fk` FOREIGN KEY (`ProductCategoryID`) REFERENCES `saleslt_product_category` (`ProductCategoryID`),
  CONSTRAINT `saleslt_product_model_fk` FOREIGN KEY (`ProductModelID`) REFERENCES `saleslt_product_model` (`ProductModelID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

-- Table structure for table `saleslt_sales_order_header`
DROP TABLE IF EXISTS `saleslt_sales_order_header`;
CREATE TABLE `saleslt_sales_order_header` (
  `SalesOrderID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `RevisionNumber` tinyint(4) NOT NULL,
  `OrderDate` datetime NOT NULL,
  `DueDate` datetime NOT NULL,
  `ShipDate` datetime DEFAULT NULL,
  `Status` tinyint(4) NOT NULL,
  `OnlineOrderFlag` tinyint(1) NOT NULL DEFAULT '1',
  `SalesOrderNumber` varchar(255) NOT NULL,
  `PurchaseOrderNumber` varchar(255) DEFAULT NULL,
  `AccountNumber` varchar(255) DEFAULT NULL,
  `CustomerID` bigint(20) unsigned NOT NULL,
  `ShipToAddressID` bigint(20) unsigned DEFAULT NULL,
  `BillToAddressID` bigint(20) unsigned DEFAULT NULL,
  `ShipMethod` varchar(255) NOT NULL,
  `CreditCardApprovalCode` varchar(255) DEFAULT NULL,
  `SubTotal` decimal(8,2) NOT NULL,
  `TaxAmt` decimal(8,2) NOT NULL,
  `Freight` decimal(8,2) NOT NULL,
  `TotalDue` decimal(8,2) NOT NULL,
  `Comment` text DEFAULT NULL,
  `rowguid` char(36) NOT NULL,
  `ModifiedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`SalesOrderID`),
  CONSTRAINT `saleslt_sales_order_header_customer_fk` FOREIGN KEY (`CustomerID`) REFERENCES `saleslt_customer` (`CustomerID`),
  CONSTRAINT `saleslt_sales_order_header_ship_addr_fk` FOREIGN KEY (`ShipToAddressID`) REFERENCES `saleslt_address` (`AddressID`),
  CONSTRAINT `saleslt_sales_order_header_bill_addr_fk` FOREIGN KEY (`BillToAddressID`) REFERENCES `saleslt_address` (`AddressID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

-- Table structure for table `saleslt_sales_order_detail`
DROP TABLE IF EXISTS `saleslt_sales_order_detail`;
CREATE TABLE `saleslt_sales_order_detail` (
  `SalesOrderDetailID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `SalesOrderID` bigint(20) unsigned NOT NULL,
  `OrderQty` int(11) NOT NULL,
  `ProductID` bigint(20) unsigned NOT NULL,
  `UnitPrice` decimal(8,2) NOT NULL,
  `UnitPriceDiscount` decimal(8,2) NOT NULL,
  `LineTotal` decimal(8,2) NOT NULL,
  `rowguid` char(36) NOT NULL,
  `ModifiedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`SalesOrderDetailID`),
  CONSTRAINT `saleslt_sales_order_detail_header_fk` FOREIGN KEY (`SalesOrderID`) REFERENCES `saleslt_sales_order_header` (`SalesOrderID`) ON DELETE CASCADE,
  CONSTRAINT `saleslt_sales_order_detail_product_fk` FOREIGN KEY (`ProductID`) REFERENCES `saleslt_product` (`ProductID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;
