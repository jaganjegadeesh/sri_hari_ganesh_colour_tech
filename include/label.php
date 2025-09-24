<?php
	/*require 'mailin_sms/sms_api.php';
	$GLOBALS['mailin_sms_api_key'] = "zaG0R7cJBhkUbf54";*/

	date_default_timezone_set('Asia/Calcutta');
	$GLOBALS['create_date_time_label'] = date('Y-m-d H:i:s');
	$GLOBALS['site_name_user_prefix'] = "sri_hg_".date("d-m-Y"); $GLOBALS['user_id'] = ""; $GLOBALS['creator'] = "";
	$GLOBALS['creator_name'] = ""; $GLOBALS['bill_company_id'] = ""; $GLOBALS['null_value'] = "NULL";

	$GLOBALS['page_number'] = 1; $GLOBALS['page_limit'] = 10; $GLOBALS['page_limit_list'] = array("10", "25", "50", "100");

	$GLOBALS['backup_folder_name'] = 'backup';
	$GLOBALS['log_backup_file'] = $GLOBALS['backup_folder_name']."/logs/".date("Y").".csv"; 

	$GLOBALS['max_company_count'] = 1;
	$GLOBALS['max_user_count'] = 10; 
	$GLOBALS['max_role_count'] = 5;

	// Tables
	$GLOBALS['user_table'] = ""; $GLOBALS['company_table'] = "company";

	$GLOBALS['table_prefix'] = "hari_ganesh_";

	$GLOBALS['user_table'] = $GLOBALS['table_prefix'].'user';
	$GLOBALS['login_table'] = $GLOBALS['table_prefix'].'login';
	$GLOBALS['role_table'] = $GLOBALS['table_prefix'].'role';
	$GLOBALS['company_table'] = $GLOBALS['table_prefix'].'company';
	$GLOBALS['receipt_table'] = $GLOBALS['table_prefix'].'receipt';
	$GLOBALS['reel_table'] = $GLOBALS['table_prefix']."reel";
	$GLOBALS['gsm_table'] = $GLOBALS['table_prefix']."gsm";
	$GLOBALS['unit_table'] = $GLOBALS['table_prefix']."unit";
	$GLOBALS['brand_table'] = $GLOBALS['table_prefix']."brand";
	$GLOBALS['godown_table'] = $GLOBALS['table_prefix']."godown";
	$GLOBALS['payment_mode_table'] = $GLOBALS['table_prefix'].'payment_mode';
    $GLOBALS['party_table'] = $GLOBALS['table_prefix'].'party';
    $GLOBALS['bank_table'] = $GLOBALS['table_prefix'].'bank';
    $GLOBALS['expense_category_table'] = $GLOBALS['table_prefix'].'expense_category';
    $GLOBALS['expense_table'] = $GLOBALS['table_prefix'].'expense';
    $GLOBALS['payment_table'] = $GLOBALS['table_prefix'].'payment';
    $GLOBALS['product_table'] = $GLOBALS['table_prefix'].'products';
    $GLOBALS['product_combo_table'] = $GLOBALS['table_prefix'].'products_combo';	
	$GLOBALS['purchase_entry_table'] = $GLOBALS['table_prefix'].'purchase_entry';	
    $GLOBALS['suspense_party_table'] = $GLOBALS['table_prefix'].'suspense_party';
	$GLOBALS['suspense_voucher_table'] = $GLOBALS['table_prefix'].'suspense_voucher';
	$GLOBALS['suspense_receipt_table'] = $GLOBALS['table_prefix'].'suspense_receipt';
	$GLOBALS['stock_table'] = $GLOBALS['table_prefix'].'stock';
	$GLOBALS['grinding_table'] = $GLOBALS['table_prefix'].'grinding';
	$GLOBALS['estimate_table'] = $GLOBALS['table_prefix'].'estimate';
	$GLOBALS['quotation_table'] = $GLOBALS['table_prefix'].'quotation';
	$GLOBALS['stock_adjustment_table'] = $GLOBALS['table_prefix'].'stock_adjustment';	
	$GLOBALS['voucher_table'] = $GLOBALS['table_prefix'].'voucher';
    $GLOBALS['receipt_table'] = $GLOBALS['table_prefix'].'receipt';
	$GLOBALS['material_transfer_table'] = $GLOBALS['table_prefix'].'material_transfer';
	$GLOBALS['finished_production_table'] = $GLOBALS['table_prefix'].'finished_production';
    $GLOBALS['invoice_table'] = $GLOBALS['table_prefix'].'invoice';
	$GLOBALS['rolling_cutting_table'] = $GLOBALS['table_prefix'].'rolling_cutting';
	$GLOBALS['production_waste_table'] = $GLOBALS['table_prefix'].'production_waste';

	$GLOBALS['Reset_to_one'] = "Reset To 1"; $GLOBALS['continue_last_number'] = "Continue from last number"; $GLOBALS['custom_number'] = "Custom Number";
	
	$GLOBALS['admin_user_type'] = "Super Admin"; $GLOBALS['staff_user_type'] = "Staff";

	if(!empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
		$GLOBALS['creator'] = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
	}

	if(!empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_username']) && isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_username'])) {
		$GLOBALS['creator_name'] = $_SESSION[$GLOBALS['site_name_user_prefix'].'_username'];
	}

	if(!empty($_SESSION['bill_company_id']) && isset($_SESSION['bill_company_id'])) {
		$GLOBALS['bill_company_id'] = $_SESSION['bill_company_id'];
	}

	if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_type']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_type'])) {

		$GLOBALS['user_type'] = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_type'];

	}


	$GLOBALS['reel_module'] = "Reel Size";
	$GLOBALS['gsm_module'] = "GSM";
	$GLOBALS['unit_module'] = "Unit";
	$GLOBALS['brand_module'] = "Brand";
	$GLOBALS['bank_module'] = "Bank";
	$GLOBALS['godown_module'] = "Godown";
	$GLOBALS['expense_category_module'] = "Expense Category";
	$GLOBALS['expense_module'] = "Expense";
	$GLOBALS['party_module'] = "Party";
	$GLOBALS['product_module'] = "Product";
	$GLOBALS['paymentmode_module'] = "Payment Mode";
	$GLOBALS['purchase_entry_module'] = "Purchase Entry";
	$GLOBALS['grinding_module'] = "Grinding";
	$GLOBALS['rolling_cutting_module'] = "Rolling Cutting";
	$GLOBALS['finished_production_module'] = "Finished Producton";
	$GLOBALS['production_wastage_module'] = "Production Wastage";
	$GLOBALS['suspense_party_module'] = "Suspense Party";
	$GLOBALS['suspense_voucher_module'] = "Suspense Voucher";
	$GLOBALS['suspense_receipt_module'] = "Suspense Receipt";
	$GLOBALS['voucher_module'] = "Voucher";
	$GLOBALS['receipt_module'] = "Receipt";
	$GLOBALS['stock_adjustment_module'] = "Stock Adjustment";
	$GLOBALS['material_transfer_module'] = "MaterialTranfer";
	$GLOBALS['quotation_module'] = "Quotation";
	$GLOBALS['estimate_module'] = "Estimate";
	$GLOBALS['invoice_module'] = "Invoice";
	$GLOBALS['reports_module'] = "Reports";


	$access_pages_list = array();
	
	$access_pages_list[] = $GLOBALS['gsm_module'];
	$access_pages_list[] = $GLOBALS['reel_module'];
	$access_pages_list[] = $GLOBALS['unit_module'];
	$access_pages_list[] = $GLOBALS['brand_module'];
	$access_pages_list[] = $GLOBALS['godown_module'];
	$access_pages_list[] = $GLOBALS['paymentmode_module'];
	$access_pages_list[] = $GLOBALS['bank_module'];
	$access_pages_list[] = $GLOBALS['product_module'];
	$access_pages_list[] = $GLOBALS['party_module'];
	$access_pages_list[] = $GLOBALS['purchase_entry_module'];
	$access_pages_list[] = $GLOBALS['grinding_module'];
	$access_pages_list[] = $GLOBALS['rolling_cutting_module'];
	$access_pages_list[] = $GLOBALS['finished_production_module'];
	$access_pages_list[] = $GLOBALS['production_wastage_module'];
	$access_pages_list[] = $GLOBALS['stock_adjustment_module'];
	$access_pages_list[] = $GLOBALS['material_transfer_module'];
	$access_pages_list[] = $GLOBALS['quotation_module'];
	$access_pages_list[] = $GLOBALS['estimate_module'];
	$access_pages_list[] = $GLOBALS['invoice_module'];
	$access_pages_list[] = $GLOBALS['voucher_module'];
	$access_pages_list[] = $GLOBALS['receipt_module'];
	$access_pages_list[] = $GLOBALS['expense_category_module'];
	$access_pages_list[] = $GLOBALS['expense_module'];
	$access_pages_list[] = $GLOBALS['suspense_party_module'];
	$access_pages_list[] = $GLOBALS['suspense_voucher_module'];
	$access_pages_list[] = $GLOBALS['suspense_receipt_module'];
	$access_pages_list[] = $GLOBALS['reports_module'];
	

	$GLOBALS['access_pages_list'] = $access_pages_list;

	// Stock Actions
	$GLOBALS['stock_action_plus'] = "Plus"; $GLOBALS['stock_action_minus'] = "Minus";

?>