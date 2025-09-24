

CREATE TABLE `hari_ganesh_bank` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `bank_id` mediumtext NOT NULL,
  `account_name` mediumtext NOT NULL,
  `account_number` mediumtext NOT NULL,
  `bank_name` mediumtext NOT NULL,
  `ifsc_code` mediumtext NOT NULL,
  `account_type` mediumtext NOT NULL,
  `bank_name_account_number` mediumtext NOT NULL,
  `branch` mediumtext NOT NULL,
  `payment_mode_id` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;



CREATE TABLE `hari_ganesh_brand` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `brand_id` mediumtext NOT NULL,
  `brand_name` mediumtext NOT NULL,
  `lower_case_name` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_company` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `company_id` mediumtext NOT NULL,
  `name` mediumtext NOT NULL,
  `lower_case_name` mediumtext NOT NULL,
  `email` mediumtext NOT NULL,
  `address` mediumtext NOT NULL,
  `state` mediumtext NOT NULL,
  `district` mediumtext NOT NULL,
  `city` mediumtext NOT NULL,
  `others_city` mediumtext NOT NULL,
  `pincode` mediumtext NOT NULL,
  `hsn_code` mediumtext NOT NULL,
  `tax` mediumtext NOT NULL,
  `gst_number` mediumtext NOT NULL,
  `mobile_number` mediumtext NOT NULL,
  `company_details` mediumtext NOT NULL,
  `logo` mediumtext NOT NULL,
  `watermark` mediumtext NOT NULL,
  `primary_company` int(100) NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO hari_ganesh_company (id, created_date_time, creator, creator_name, company_id, name, lower_case_name, email, address, state, district, city, others_city, pincode, hsn_code, tax, gst_number, mobile_number, company_details, logo, watermark, primary_company, deleted) VALUES ('1','2025-08-18 10:30:18','4d5467774f4449774d6a55784d4449354e4464664d44453d','','4d5467774f4449774d6a55784d444d774d5468664d44453d','55334a7049456868636d6c485957356c6332673d','63334a7049476868636d6c6e5957356c6332673d','59575274615735415a586868625842735a53356a6232303d','51554a445243425464484a6c5a58513d','5647467461577767546d466b64513d3d','NULL','NULL','NULL','NULL','','Select Tax','NULL','4f5467354f4459334f5459304e413d3d','55334a7049456868636d6c485957356c6332676b4a435242516b4e4549464e30636d566c6443516b4a46526862576c73494535685a48556b4a435167545739696157786c49446f354f446b344e6a63354e6a5130','NULL','NULL','1','0');


CREATE TABLE `hari_ganesh_estimate` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `estimate_id` mediumtext NOT NULL,
  `estimate_number` mediumtext NOT NULL,
  `estimate_date` mediumtext NOT NULL,
  `party_id` mediumtext NOT NULL,
  `party_name_mobile_city` mediumtext NOT NULL,
  `party_details` mediumtext NOT NULL,
  `party_state` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `product_name` mediumtext NOT NULL,
  `unit_id` mediumtext NOT NULL,
  `unit_name` mediumtext NOT NULL,
  `quantity` mediumtext NOT NULL,
  `rate` mediumtext NOT NULL,
  `final_rate` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `sub_total` mediumtext NOT NULL,
  `discount` mediumtext NOT NULL,
  `discount_amount` mediumtext NOT NULL,
  `charges` mediumtext NOT NULL,
  `charges_amount` mediumtext NOT NULL,
  `tax` mediumtext NOT NULL,
  `tax_option` mediumtext NOT NULL,
  `tax_type` mediumtext NOT NULL,
  `tax_value` mediumtext NOT NULL,
  `product_tax` mediumtext NOT NULL,
  `cgst` mediumtext NOT NULL,
  `sgst` mediumtext NOT NULL,
  `igst` mediumtext NOT NULL,
  `tax_amount` mediumtext NOT NULL,
  `round_off` mediumtext NOT NULL,
  `grand_total` mediumtext NOT NULL,
  `draft` int(100) NOT NULL,
  `cancelled` mediumtext NOT NULL DEFAULT '\'0\'',
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_expense` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `expense_id` mediumtext NOT NULL,
  `expense_number` mediumtext NOT NULL,
  `expense_date` date NOT NULL,
  `expense_category_id` mediumtext NOT NULL,
  `expense_category_name` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `narration` mediumtext NOT NULL,
  `payment_mode_id` mediumtext NOT NULL,
  `payment_mode_name` mediumtext NOT NULL,
  `bank_id` mediumtext NOT NULL,
  `bank_name` mediumtext NOT NULL,
  `total_amount` mediumtext NOT NULL,
  `deleted` int(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_expense_category` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `expense_category_id` mediumtext NOT NULL,
  `expense_category_name` mediumtext NOT NULL,
  `lower_case_name` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;



CREATE TABLE `hari_ganesh_finished_production` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `bill_company_details` mediumtext NOT NULL,
  `finished_production_id` mediumtext NOT NULL,
  `finished_production_number` mediumtext NOT NULL,
  `finished_production_date` date NOT NULL,
  `godown_id` mediumtext NOT NULL,
  `godown_name` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `product_name` mediumtext NOT NULL,
  `brand_id` mediumtext NOT NULL,
  `brand_name` mediumtext NOT NULL,
  `gsm_id` mediumtext NOT NULL,
  `gsm_name` mediumtext NOT NULL,
  `reel_id` mediumtext NOT NULL,
  `reel_name` mediumtext NOT NULL,
  `quantity` mediumtext NOT NULL,
  `bag_number` mediumtext NOT NULL,
  `packing_material` mediumtext NOT NULL,
  `packing_material_name` mediumtext NOT NULL,
  `bag_count` mediumtext NOT NULL,
  `bag_weight` mediumtext NOT NULL,
  `bag_type` mediumtext NOT NULL,
  `cancelled` int(100) NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_godown` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `godown_id` mediumtext NOT NULL,
  `godown_name` mediumtext NOT NULL,
  `godown_location` mediumtext NOT NULL,
  `lower_case_name` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;



CREATE TABLE `hari_ganesh_grinding` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `bill_company_details` mediumtext NOT NULL,
  `grinding_id` mediumtext NOT NULL,
  `entry_date` date NOT NULL,
  `entry_number` mediumtext NOT NULL,
  `reel_number` mediumtext NOT NULL,
  `gsm_id` mediumtext NOT NULL,
  `reel_size_id` mediumtext NOT NULL,
  `gsm_name` mediumtext NOT NULL,
  `reel_size_name` mediumtext NOT NULL,
  `reel_weight` mediumtext NOT NULL,
  `prod_reel_number` mediumtext NOT NULL,
  `prod_reel_weight` mediumtext NOT NULL,
  `paper_waste` mediumtext NOT NULL,
  `dust_waste` mediumtext NOT NULL,
  `cancelled` int(100) NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_gsm` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `gsm_id` mediumtext NOT NULL,
  `gsm_name` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_invoice` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `invoice_id` mediumtext NOT NULL,
  `invoice_number` mediumtext NOT NULL,
  `invoice_date` mediumtext NOT NULL,
  `party_id` mediumtext NOT NULL,
  `party_name_mobile_city` mediumtext NOT NULL,
  `party_details` mediumtext NOT NULL,
  `party_state` mediumtext NOT NULL,
  `address` mediumtext NOT NULL,
  `transport` mediumtext NOT NULL,
  `payment_mode_id` mediumtext NOT NULL,
  `bank_id` mediumtext NOT NULL,
  `same_address` mediumtext NOT NULL,
  `godown_type` mediumtext NOT NULL,
  `godown_id` mediumtext NOT NULL,
  `godown_name` mediumtext NOT NULL,
  `brand_id` mediumtext NOT NULL,
  `brand_name` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `product_name` mediumtext NOT NULL,
  `unit_id` mediumtext NOT NULL,
  `unit_name` mediumtext NOT NULL,
  `quantity` mediumtext NOT NULL,
  `rate` mediumtext NOT NULL,
  `final_rate` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `sub_total` mediumtext NOT NULL,
  `discount` mediumtext NOT NULL,
  `discount_amount` mediumtext NOT NULL,
  `charges` mediumtext NOT NULL,
  `charges_amount` mediumtext NOT NULL,
  `tax` mediumtext NOT NULL,
  `tax_option` mediumtext NOT NULL,
  `tax_type` mediumtext NOT NULL,
  `tax_value` mediumtext NOT NULL,
  `product_tax` mediumtext NOT NULL,
  `cgst` mediumtext NOT NULL,
  `sgst` mediumtext NOT NULL,
  `igst` mediumtext NOT NULL,
  `tax_amount` mediumtext NOT NULL,
  `round_off` mediumtext NOT NULL,
  `grand_total` mediumtext NOT NULL,
  `bag_number` mediumtext NOT NULL,
  `packing_material` mediumtext NOT NULL,
  `packing_material_name` mediumtext NOT NULL,
  `bag_count` mediumtext NOT NULL,
  `bag_weight` mediumtext NOT NULL,
  `draft` int(100) NOT NULL,
  `cancelled` mediumtext NOT NULL DEFAULT '0',
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_login` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `loginer_name` mediumtext NOT NULL,
  `login_date_time` datetime NOT NULL,
  `logout_date_time` datetime DEFAULT NULL,
  `ip_address` mediumtext NOT NULL,
  `browser` mediumtext NOT NULL,
  `os_detail` mediumtext NOT NULL,
  `type` mediumtext NOT NULL,
  `user_id` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO hari_ganesh_login (id, loginer_name, login_date_time, logout_date_time, ip_address, browser, os_detail, type, user_id, deleted) VALUES ('1','53474679615342485957356c633267674b446b344f5467324e7a6b324e445170','2025-08-20 15:55:40','0000-00-00 00:00:00','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','Windows NT JAGAN 10.0 build 26100 (Windows 11) AMD64','Super Admin','4d5467774f4449774d6a55784d4449354e4464664d44453d','0');

INSERT INTO hari_ganesh_login (id, loginer_name, login_date_time, logout_date_time, ip_address, browser, os_detail, type, user_id, deleted) VALUES ('2','53474679615342485957356c633267674b446b344f5467324e7a6b324e445170','2025-08-20 15:55:47','0000-00-00 00:00:00','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','Windows NT JAGAN 10.0 build 26100 (Windows 11) AMD64','Super Admin','4d5467774f4449774d6a55784d4449354e4464664d44453d','0');


CREATE TABLE `hari_ganesh_material_transfer` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `bill_company_details` mediumtext NOT NULL,
  `material_transfer_id` mediumtext NOT NULL,
  `material_transfer_number` mediumtext NOT NULL,
  `material_transfer_date` date NOT NULL,
  `from_location_id` mediumtext NOT NULL,
  `from_location_name` mediumtext NOT NULL,
  `to_location_id` mediumtext NOT NULL,
  `to_location_name` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `product_name` mediumtext NOT NULL,
  `brand_id` mediumtext NOT NULL,
  `brand_name` mediumtext NOT NULL,
  `gsm_id` mediumtext NOT NULL,
  `gsm_name` mediumtext NOT NULL,
  `reel_id` mediumtext NOT NULL,
  `reel_name` mediumtext NOT NULL,
  `unit_id` mediumtext NOT NULL,
  `unit_name` mediumtext NOT NULL,
  `quantity` mediumtext NOT NULL,
  `product_type` mediumtext NOT NULL,
  `material_type` mediumtext NOT NULL,
  `reel_no` mediumtext NOT NULL,
  `cancelled` int(100) NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_party` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `party_type` mediumtext NOT NULL,
  `party_id` mediumtext NOT NULL,
  `party_name` mediumtext NOT NULL,
  `lower_case_name` mediumtext NOT NULL,
  `address` mediumtext NOT NULL,
  `city` mediumtext NOT NULL,
  `district` mediumtext NOT NULL,
  `state` mediumtext NOT NULL,
  `pincode` mediumtext NOT NULL,
  `mobile_number` mediumtext NOT NULL,
  `others_city` mediumtext NOT NULL,
  `party_details` mediumtext NOT NULL,
  `opening_balance` mediumtext NOT NULL,
  `opening_balance_type` mediumtext NOT NULL,
  `name_mobile_city` mediumtext NOT NULL,
  `identification` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_payment` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL DEFAULT '',
  `bill_id` mediumtext NOT NULL,
  `bill_number` mediumtext NOT NULL,
  `bill_date` datetime NOT NULL,
  `bill_type` mediumtext NOT NULL,
  `party_id` mediumtext NOT NULL,
  `party_name` mediumtext NOT NULL,
  `party_type` mediumtext NOT NULL,
  `payment_mode_id` mediumtext NOT NULL,
  `payment_mode_name` mediumtext NOT NULL,
  `bank_id` mediumtext NOT NULL,
  `bank_name` mediumtext NOT NULL,
  `open_balance_type` mediumtext NOT NULL,
  `credit` mediumtext NOT NULL,
  `debit` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_payment_mode` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `payment_mode_id` mediumtext NOT NULL,
  `payment_mode_name` mediumtext NOT NULL,
  `lower_case_name` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;



CREATE TABLE `hari_ganesh_production_waste` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `bill_company_details` mediumtext NOT NULL,
  `production_waste_id` mediumtext NOT NULL,
  `entry_date` date NOT NULL,
  `entry_number` mediumtext NOT NULL,
  `remarks` mediumtext NOT NULL,
  `quantity` mediumtext NOT NULL,
  `unit_id` mediumtext NOT NULL,
  `unit_name` mediumtext NOT NULL,
  `reel_number` mediumtext NOT NULL,
  `reel_no` mediumtext NOT NULL,
  `gsm_id` mediumtext NOT NULL,
  `reel_size_id` mediumtext NOT NULL,
  `gsm_name` mediumtext NOT NULL,
  `reel_size_name` mediumtext NOT NULL,
  `reel_weight` mediumtext NOT NULL,
  `cancelled` int(100) NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_products` (
  `id` bigint(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `creator_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `bill_company_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `product_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `product_type` int(100) NOT NULL,
  `material_type` int(100) NOT NULL,
  `product_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `lower_case_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `hsn` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tax` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `unit_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `unit_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `sub_unit_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `sub_unit_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `sub_unit_contains` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `brand_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `brand_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `gsm_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `gsm_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `reel_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `reel_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tube_inner_diameter` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tube_length` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tube_outer_diameter` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_products_combo` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `creator_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `bill_company_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `product_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `product_combo_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `output_weight` mediumtext NOT NULL,
  `packing_material` mediumtext NOT NULL,
  `packing_count` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_purchase_entry` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `bill_company_details` mediumtext NOT NULL,
  `purchase_entry_id` mediumtext NOT NULL,
  `purchase_entry_date` date NOT NULL,
  `purchase_bill_date` date NOT NULL DEFAULT current_timestamp(),
  `purchase_entry_number` mediumtext NOT NULL,
  `godown_type` mediumtext NOT NULL,
  `godown_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `godown_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `party_id` mediumtext NOT NULL,
  `party_name_mobile_city` mediumtext NOT NULL,
  `party_details` mediumtext NOT NULL,
  `company_state` mediumtext NOT NULL,
  `party_state` mediumtext NOT NULL,
  `gst_option` mediumtext NOT NULL,
  `tax_type` mediumtext NOT NULL,
  `tax_option` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `product_name` mediumtext NOT NULL,
  `quantity` mediumtext NOT NULL,
  `total_qty` mediumtext NOT NULL,
  `overall_reels` mediumtext NOT NULL,
  `per` mediumtext NOT NULL,
  `rate` mediumtext NOT NULL,
  `final_rate` mediumtext NOT NULL,
  `overall_tax` mediumtext NOT NULL,
  `product_amount` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `sub_total` mediumtext NOT NULL,
  `discount_name` mediumtext NOT NULL,
  `discount` mediumtext NOT NULL,
  `discount_value` mediumtext NOT NULL,
  `discounted_total` mediumtext NOT NULL,
  `charges_id` mediumtext NOT NULL,
  `charges_value` mediumtext NOT NULL,
  `charges_total` mediumtext NOT NULL,
  `cgst_value` mediumtext NOT NULL,
  `sgst_value` mediumtext NOT NULL,
  `igst_value` mediumtext NOT NULL,
  `total_tax_value` mediumtext NOT NULL,
  `product_tax` mediumtext NOT NULL,
  `charges_tax` mediumtext NOT NULL,
  `round_off` mediumtext NOT NULL,
  `total_amount` mediumtext NOT NULL,
  `unit_id` mediumtext NOT NULL,
  `unit_name` mediumtext NOT NULL,
  `round_off_type` mediumtext NOT NULL,
  `round_off_value` mediumtext NOT NULL,
  `payment_updation` mediumtext NOT NULL,
  `material_type` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `gsm_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `gsm_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `reel_id` mediumtext CHARACTER SET utf32 COLLATE utf32_general_ci NOT NULL,
  `reel_name` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `reel_no` mediumtext NOT NULL,
  `reel_weight` mediumtext NOT NULL,
  `cancelled` int(100) NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_quotation` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `quotation_id` mediumtext NOT NULL,
  `quotation_number` mediumtext NOT NULL,
  `quotation_date` mediumtext NOT NULL,
  `party_id` mediumtext NOT NULL,
  `party_name_mobile_city` mediumtext NOT NULL,
  `party_details` mediumtext NOT NULL,
  `party_state` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `product_name` mediumtext NOT NULL,
  `unit_id` mediumtext NOT NULL,
  `unit_name` mediumtext NOT NULL,
  `quantity` mediumtext NOT NULL,
  `rate` mediumtext NOT NULL,
  `final_rate` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `sub_total` mediumtext NOT NULL,
  `discount` mediumtext NOT NULL,
  `discount_amount` mediumtext NOT NULL,
  `charges` mediumtext NOT NULL,
  `charges_amount` mediumtext NOT NULL,
  `tax` mediumtext NOT NULL,
  `tax_option` mediumtext NOT NULL,
  `tax_type` mediumtext NOT NULL,
  `tax_value` mediumtext NOT NULL,
  `product_tax` mediumtext NOT NULL,
  `cgst` mediumtext NOT NULL,
  `sgst` mediumtext NOT NULL,
  `igst` mediumtext NOT NULL,
  `tax_amount` mediumtext NOT NULL,
  `round_off` mediumtext NOT NULL,
  `grand_total` mediumtext NOT NULL,
  `draft` int(100) NOT NULL,
  `cancelled` mediumtext NOT NULL DEFAULT '\'\\\'0\\\'\'',
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_receipt` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `receipt_id` mediumtext NOT NULL,
  `receipt_number` mediumtext NOT NULL,
  `receipt_date` date NOT NULL,
  `party_id` mediumtext NOT NULL,
  `party_name` mediumtext NOT NULL,
  `name_mobile_city` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `narration` mediumtext NOT NULL,
  `payment_mode_id` mediumtext NOT NULL,
  `payment_mode_name` mediumtext NOT NULL,
  `bank_id` mediumtext NOT NULL,
  `bank_name` mediumtext NOT NULL,
  `total_amount` mediumtext NOT NULL,
  `deleted` int(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_reel` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `reel_id` mediumtext NOT NULL,
  `reel_name` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_role` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `role_id` mediumtext NOT NULL,
  `role_name` mediumtext NOT NULL,
  `lower_case_name` mediumtext NOT NULL,
  `access_pages` mediumtext NOT NULL,
  `access_page_actions` mediumtext NOT NULL,
  `incharger` int(11) NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO hari_ganesh_role (id, created_date_time, creator, creator_name, role_id, role_name, lower_case_name, access_pages, access_page_actions, incharger, deleted) VALUES ('1','2025-08-18 10:30:52','4d5467774f4449774d6a55784d4449354e4464664d44453d','','4d5467774f4449774d6a55784d444d774e544a664d44453d','545746755957646c63673d3d','625746755957646c63673d3d','5657357064413d3d,516e4a68626d513d,52314e4e,556d566c624342546158706c,5232396b62336475,55474635625756756443424e6232526c,516d467561773d3d,55484a765a48566a64413d3d,5547467964486b3d,55485679593268686332556752573530636e6b3d,52334a70626d5270626d633d,556d397362476c755a794244645852306157356e,526d6c7561584e6f5a57516755484a765a48566a64473975,55484a765a48566a64476c766269425859584e305957646c,55335276593273675157527164584e306257567564413d3d,545746305a584a7059577855636d46755a6d5679,555856766447463061573975,52584e30615731686447553d,5357353262326c6a5a513d3d,566d39315932686c63673d3d,556d566a5a576c7764413d3d,525868775a57357a5a5342445958526c5a32397965513d3d,525868775a57357a5a513d3d,5533567a63475675633255675547467964486b3d,5533567a6347567563325567566d39315932686c63673d3d,5533567a6347567563325567556d566a5a576c7764413d3d,556d567762334a3063773d3d','566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$5257527064413d3d$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$524756735a58526c,566d6c6c64773d3d$$$5157526b$$$524756735a58526c,566d6c6c64773d3d','0','0');


CREATE TABLE `hari_ganesh_rolling_cutting` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `bill_company_details` mediumtext NOT NULL,
  `rolling_cutting_id` mediumtext NOT NULL,
  `entry_date` date NOT NULL,
  `entry_number` mediumtext NOT NULL,
  `reel_number` mediumtext NOT NULL,
  `parent_reel` mediumtext NOT NULL,
  `reel_no` mediumtext NOT NULL,
  `gsm_id` mediumtext NOT NULL,
  `reel_size_id` mediumtext NOT NULL,
  `gsm_name` mediumtext NOT NULL,
  `reel_size_name` mediumtext NOT NULL,
  `reel_weight` mediumtext NOT NULL,
  `cancelled` int(100) NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_stock` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` mediumtext NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `stock_date` date NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `party_id` mediumtext NOT NULL,
  `godown_id` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `unit_id` mediumtext NOT NULL,
  `brand_id` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `gsm_id` mediumtext NOT NULL,
  `reel_id` mediumtext NOT NULL,
  `reel_no` mediumtext NOT NULL,
  `parent_reel` mediumtext NOT NULL,
  `reel_weight` mediumtext NOT NULL,
  `bag_number` mediumtext NOT NULL,
  `bag_parent_id` mediumtext NOT NULL,
  `bag_weight` mediumtext NOT NULL,
  `product_type` mediumtext NOT NULL,
  `material_type` mediumtext NOT NULL,
  `inward_unit` mediumtext NOT NULL,
  `outward_unit` mediumtext NOT NULL,
  `stock_type` mediumtext NOT NULL,
  `stock_action` mediumtext NOT NULL,
  `bill_unique_id` mediumtext NOT NULL,
  `bill_unique_number` mediumtext DEFAULT NULL,
  `remarks` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_stock_adjustment` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `stock_adjustment_id` mediumtext NOT NULL,
  `stock_adjustment_number` mediumtext NOT NULL,
  `stock_adjustment_date` date NOT NULL,
  `godown_id` mediumtext NOT NULL,
  `godown_name` mediumtext NOT NULL,
  `product_id` mediumtext NOT NULL,
  `product_name` mediumtext NOT NULL,
  `unit_id` mediumtext NOT NULL,
  `unit_name` mediumtext NOT NULL,
  `brand_id` mediumtext NOT NULL,
  `brand_name` mediumtext NOT NULL,
  `gsm_id` mediumtext NOT NULL,
  `gsm_name` mediumtext NOT NULL,
  `reel_id` mediumtext NOT NULL,
  `reel_name` mediumtext NOT NULL,
  `product_type` mediumtext NOT NULL,
  `material_type` mediumtext NOT NULL,
  `quantity` mediumtext NOT NULL,
  `stock_action` mediumtext NOT NULL,
  `reel_no` mediumtext NOT NULL,
  `remarks` mediumtext NOT NULL,
  `bill_company_details` mediumtext NOT NULL,
  `cancelled` int(100) NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_suspense_party` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `suspense_party_id` mediumtext NOT NULL,
  `suspense_party_name` mediumtext NOT NULL,
  `lower_case_name` mediumtext NOT NULL,
  `address` mediumtext NOT NULL,
  `city` mediumtext NOT NULL,
  `district` mediumtext NOT NULL,
  `state` mediumtext NOT NULL,
  `pincode` mediumtext NOT NULL,
  `mobile_number` mediumtext NOT NULL,
  `others_city` mediumtext NOT NULL,
  `party_details` mediumtext NOT NULL,
  `opening_balance` mediumtext NOT NULL,
  `opening_balance_type` mediumtext NOT NULL,
  `name_mobile_city` mediumtext NOT NULL,
  `identification` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_suspense_receipt` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `suspense_receipt_id` mediumtext NOT NULL,
  `suspense_receipt_number` mediumtext NOT NULL,
  `suspense_receipt_date` date NOT NULL,
  `suspense_party_id` mediumtext NOT NULL,
  `name_mobile_city` mediumtext NOT NULL,
  `suspense_party_name` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `narration` mediumtext NOT NULL,
  `payment_mode_id` mediumtext NOT NULL,
  `payment_mode_name` mediumtext NOT NULL,
  `bank_id` mediumtext NOT NULL,
  `bank_name` mediumtext NOT NULL,
  `total_amount` mediumtext NOT NULL,
  `deleted` int(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_suspense_voucher` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `suspense_voucher_id` mediumtext NOT NULL,
  `suspense_voucher_number` mediumtext NOT NULL,
  `suspense_voucher_date` date NOT NULL,
  `suspense_party_id` mediumtext NOT NULL,
  `name_mobile_city` mediumtext NOT NULL,
  `suspense_party_name` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `narration` mediumtext NOT NULL,
  `payment_mode_id` mediumtext NOT NULL,
  `payment_mode_name` mediumtext NOT NULL,
  `bank_id` mediumtext NOT NULL,
  `bank_name` mediumtext NOT NULL,
  `total_amount` mediumtext NOT NULL,
  `deleted` int(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `hari_ganesh_unit` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `bill_company_id` mediumtext NOT NULL,
  `unit_id` mediumtext NOT NULL,
  `unit_name` mediumtext NOT NULL,
  `lower_case_name` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;


INSERT INTO hari_ganesh_unit (id, created_date_time, creator, creator_name, bill_company_id, unit_id, unit_name, lower_case_name, deleted) VALUES ('1','2025-08-18 10:31:18','4d5467774f4449774d6a55784d4449354e4464664d44453d','','4d5467774f4449774d6a55784d444d774d5468664d44453d','4d5467774f4449774d6a55784d444d784d5468664d44453d','56473975','64473975','0');

INSERT INTO hari_ganesh_unit (id, created_date_time, creator, creator_name, bill_company_id, unit_id, unit_name, lower_case_name, deleted) VALUES ('2','2025-08-18 10:31:23','4d5467774f4449774d6a55784d4449354e4464664d44453d','','4d5467774f4449774d6a55784d444d774d5468664d44453d','4d5467774f4449774d6a55784d444d784d6a4e664d44493d','6132633d','6132633d','0');

INSERT INTO hari_ganesh_unit (id, created_date_time, creator, creator_name, bill_company_id, unit_id, unit_name, lower_case_name, deleted) VALUES ('3','2025-08-18 10:31:31','4d5467774f4449774d6a55784d4449354e4464664d44453d','','4d5467774f4449774d6a55784d444d774d5468664d44453d','4d5467774f4449774d6a55784d444d784d7a46664d444d3d','516d466e','596d466e','0');


CREATE TABLE `hari_ganesh_user` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `user_id` mediumtext NOT NULL,
  `role_id` mediumtext NOT NULL,
  `login_id` mediumtext NOT NULL,
  `lower_case_login_id` mediumtext NOT NULL,
  `name` mediumtext NOT NULL,
  `mobile_number` mediumtext NOT NULL,
  `name_mobile` mediumtext NOT NULL,
  `password` mediumtext NOT NULL,
  `admin` int(100) NOT NULL,
  `type` mediumtext NOT NULL,
  `godown_id` mediumtext NOT NULL,
  `deleted` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO hari_ganesh_user (id, created_date_time, creator, creator_name, user_id, role_id, login_id, lower_case_login_id, name, mobile_number, name_mobile, password, admin, type, godown_id, deleted) VALUES ('1','2025-08-18 10:29:47','4d544d774f4449774d6a55774e4455774d446c664d44453d','53474679615342485957356c6332673d','4d5467774f4449774d6a55784d4449354e4464664d44453d','NULL','55334a706332396d64486468636d5636','63334a706332396d64486468636d5636','53474679615342485957356c6332673d','4f5467354f4459334f5459304e413d3d','53474679615342485957356c633267674b446b344f5467324e7a6b324e445170','51575274615734784d6a4e41','1','Super Admin','NULL','0');

INSERT INTO hari_ganesh_user (id, created_date_time, creator, creator_name, user_id, role_id, login_id, lower_case_login_id, name, mobile_number, name_mobile, password, admin, type, godown_id, deleted) VALUES ('2','2025-08-18 10:31:01','4d5467774f4449774d6a55784d4449354e4464664d44453d','','4d5467774f4449774d6a55784d444d784d4446664d44493d','4d5467774f4449774d6a55784d444d774e544a664d44453d','55334a706332383d','63334a706332383d','59584a755957786b4a334d674a69426962336b3d','4e54497a4d7a4d7a4d7a4d7a4d773d3d','59584a755957786b4a334d674a69426962336b674b4455794d7a4d7a4d7a4d7a4d7a4d70','51575274615734784d6a4e41','0','Staff','NULL','0');


CREATE TABLE `hari_ganesh_voucher` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `created_date_time` datetime NOT NULL,
  `creator` mediumtext NOT NULL,
  `creator_name` mediumtext NOT NULL,
  `voucher_id` mediumtext NOT NULL,
  `voucher_number` mediumtext NOT NULL,
  `voucher_date` date NOT NULL,
  `party_id` mediumtext NOT NULL,
  `party_type` mediumtext NOT NULL,
  `party_name` mediumtext NOT NULL,
  `name_mobile_city` mediumtext NOT NULL,
  `amount` mediumtext NOT NULL,
  `narration` mediumtext NOT NULL,
  `payment_mode_id` mediumtext NOT NULL,
  `payment_mode_name` mediumtext NOT NULL,
  `bank_id` mediumtext NOT NULL,
  `bank_name` mediumtext NOT NULL,
  `total_amount` mediumtext NOT NULL,
  `deleted` int(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

