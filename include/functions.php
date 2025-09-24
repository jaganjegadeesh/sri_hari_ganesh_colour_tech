<?php
	include("basic_functions.php");
	include("creation_functions.php");
	include("billing_functions.php");
	include("payment_functions.php");
	include("report_functions.php");
	include("stock_functions.php");
	include("production_functions.php");

	class billing extends Basic_Functions {
		public function getProjectTitle() {
			$string = parent::getProjectTitle();
			return $string;
		}
		
		public function encode_decode($action, $string) {
			$string = parent::encode_decode($action, $string);
			return $string;
		}		
		public function InsertSQL($table, $columns, $values, $custom_id, $unique_number, $action) {
			$last_insert_id = "";		
			$last_insert_id = parent::InsertSQL($table, $columns, $values, $custom_id, $unique_number, $action);
			return $last_insert_id;
		}	
		public function UpdateSQL($table, $update_id, $columns, $values, $action) {
			$msg = "";		
			$msg = parent::UpdateSQL($table, $update_id, $columns, $values, $action);
			return $msg;
		}
		public function UpdateClient($main_client_id, $merge_client_id) {
			$msg = "";		
			$msg = parent::UpdateClient($main_client_id, $merge_client_id);
			return $msg;
		}
		public function getTableColumnValue($table, $column, $value, $return_value) {
			$result = "";
			$result = parent::getTableColumnValue($table, $column, $value, $return_value);
			return $result;
		}
		public function getTableColumnValue1($table, $column1, $value1, $column2, $value2, $return_value) {
			$result = "";
			$result = parent::getTableColumnValue1($table, $column1, $value1, $column2, $value2, $return_value);
			return $result;
		}
		public function getTableRecords($table, $column, $value) {
			$result = "";		
			$result = parent::getTableRecords($table, $column, $value);
			return $result;
		}
		public function daily_db_backup() {
			$result = "";		
			$result = parent::daily_db_backup();
			return $result;
		}
		public function image_directory() {
			$target_dir = "";		
			$target_dir = parent::image_directory();
			return $target_dir;
		}
		public function temp_image_directory() {
			$temp_dir = "";		
			$temp_dir = parent::temp_image_directory();
			return $temp_dir;
		}
		public function clear_temp_image_directory() {
			$res = "";		
			$res = parent::clear_temp_image_directory();
			return $res;
		}
		
		public function check_user_id_ip_address() {
			$check_login_id = "";			
			$check_login_id = parent::check_user_id_ip_address();			
			return $check_login_id;	
		}
		public function checkUser() {
			$login_user_id = "";			
			$login_user_id = parent::checkUser();			
			return $login_user_id;	
		}
		public function getDailyReport($from_date, $to_date) {
			$list = array();
			$list = parent::getDailyReport($from_date, $to_date);
			return $list;
		}
		
		public function send_mobile_details($phone_number, $msg) {
			$res = "";
			$res = parent::send_mobile_details($phone_number, $msg);
			return true;
		}		
		public function automate_number($table, $column) {
			$next_number = "";
			$next_number = parent::automate_number($table, $column);
			return $next_number;
		}
		public function CompanyCount() {
			$list = 0;
			$list = parent::CompanyCount();
			return $list;
		}
		public function getOtherCityList($district) {
			$list = array();
			$list = parent::getOtherCityList($district);
			return $list;
		}
		public function CheckRoleAccessPage($role_id,$permission_page) {
			$access = "";
			$access = parent::CheckRoleAccessPage($role_id,$permission_page);
			return $access;
		}
		public function getAllRecords($table, $column, $value) {
			$list = array();
			$list = parent::getAllRecords($table, $column,$value);
			return $list;
		}
		
		public function billing_function_object() {
			$billobj = "";		
			$billobj = new Billing_Functions();
			return $billobj;
		}
		
		public function creation_function_object() {
			$create_obj = "";		
			$create_obj = new Creation_functions();
			return $create_obj;
		}
		public function CheckUnitAlreadyExists($company_id, $unit_name) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->CheckUnitAlreadyExists($company_id, $unit_name);
			return $result;
		}	
		public function CheckbrandAlreadyExists($company_id, $brand_name) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->CheckbrandAlreadyExists($company_id, $brand_name);
			return $result;
		}
		public function CheckGSMAlreadyExists($company_id, $gsm) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->CheckGSMAlreadyExists($company_id, $gsm);
			return $result;
		}
		public function CheckReelSizeAlreadyExists($company_id, $reel) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->CheckReelSizeAlreadyExists($company_id, $reel);
			return $result;
		}
		public function CheckGodownAlreadyExists($company_id, $godown_name) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->CheckGodownAlreadyExists($company_id, $godown_name);
			return $result;
		}
		public function CheckPaymentModeAlreadyExists($company_id, $payment_mode_name) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->CheckPaymentModeAlreadyExists($company_id, $payment_mode_name);
			return $result;
		}
		public function GetPaymentmodeLinkedCount($payment_mode_id) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->GetPaymentmodeLinkedCount($payment_mode_id);
			return $result;
		}

		public function GetBankLinkedCount($bank_id) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->GetBankLinkedCount($bank_id);
			return $result;
		}

		public function CheckExpenseCategoryAlreadyExists($expense_category_name) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->CheckExpenseCategoryAlreadyExists($expense_category_name);
			return $result;
		}

		public function payment_function_object() {
			$payment_obj = "";		
			$payment_obj = new paymentFunctions();
			return $payment_obj;
		}

		public function getExpenseentryList($from_date, $to_date, $show_bill, $filter_expense_category_id) {
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->getExpenseentryList($from_date, $to_date, $show_bill, $filter_expense_category_id);
			return $list;
		}
		public function UpdateBalance($bill_id,$bill_number,$bill_date,$bill_type,$party_id,$party_name,$party_type,$payment_mode_id,$payment_mode_name,$bank_id,$bank_name,$credit,$debit,$open_balance_type){
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->UpdateBalance($bill_id,$bill_number,$bill_date,$bill_type,$party_id,$party_name,$party_type,$payment_mode_id,$payment_mode_name,$bank_id,$bank_name,$credit,$debit,$open_balance_type);
			return $list;
		}

    	public function DeletePayment($bill_id){
				$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->DeletePayment($bill_id);
			return $list;
		}
		public function basic_functions_object() {
			$basic_obj = "";		
			$basic_obj = new Basic_Functions();
			return $basic_obj;
		}
		public function numberFormat($number, $decimals) {
			$basic_obj = "";
			$basic_obj = $this->basic_functions_object();
			$msg = "";		
			$msg = $basic_obj->numberFormat($number, $decimals);
			return $msg;
		}
		public function getAllBags( $bill_company_id) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$list = array();
			$list = $create_obj->getAllBags( $bill_company_id);
			return $list;
		}
		public function getPurchaseList($from_date, $to_date,$search_text,$show_bill,$party_id,$material_type) {
			$billing_obj = "";
			$billing_obj = $this->billing_function_object();
			$list = array();
			$list = $billing_obj->getPurchaseList($from_date, $to_date,$search_text,$show_bill,$party_id,$material_type);
			return $list;
		}		
		public function CheckProductNameAlreadyExists($bill_company_id, $product_name,$product_id,$brand_id){
			$billing_obj = "";
			$billing_obj = $this->billing_function_object();
			$list = array();
			$list = $billing_obj->CheckProductNameAlreadyExists($bill_company_id, $product_name,$product_id,$brand_id);
			return $list;
		}
		public function updateCombo($bill_company_id,$product_id,$output_weight,$packing_material,$bag_count){
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$list = array();
			$list = $create_obj->updateCombo($bill_company_id,$product_id,$output_weight,$packing_material,$bag_count);
			return $list;
		}
		public function getComboUniqueID($bill_company_id,$product_id){
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$list = array();
			$list = $create_obj->getComboUniqueID($bill_company_id,$product_id);
			return $list;

		}
		public function getPartyOpeningBalanceInPaymentExist($party_id, $bill_type) {
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->getPartyOpeningBalanceInPaymentExist($party_id, $bill_type);
			return $list;
		}

		public function getSuspenseVoucherList($from_date, $to_date, $show_bill, $filter_party_id) {
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->getSuspenseVoucherList($from_date, $to_date, $show_bill, $filter_party_id);
			return $list;
		}

		public function getPendingList($party_id) {
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->getPendingList($party_id);
			return $list;
		}

		public function getSuspenseReceiptList($from_date, $to_date, $show_bill, $filter_party_id) {
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->getSuspenseReceiptList($from_date, $to_date, $show_bill, $filter_party_id);
			return $list;
		}

		public function report_function_object() {
			$report_obj = "";		
			$report_obj = new Report_functions();
			return $report_obj;
		}

		public function getSuspensePaymentReportList($from_date,$to_date,$filter_bill_type,$filter_party_id,$filter_payment_mode_id,$filter_bank_id) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getSuspensePaymentReportList($from_date,$to_date,$filter_bill_type,$filter_party_id,$filter_payment_mode_id,$filter_bank_id);
			return $list;
		}		
		public function BillCompanyDetails($bill_company_id, $table) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$bill_company_details = "";
			$bill_company_details = $create_obj->BillCompanyDetails($bill_company_id, $table);
			return $bill_company_details;
		}		
		public function stock_function_object() {
			$stock_obj = "";		
			$stock_obj = new Stock_functions();
			return $stock_obj;
		}		
		public function StockUpdate($page_table,$in_out_type,$bill_unique_id,$bill_unique_number,$product_id,$remarks, $stock_date, $godown_id, $unit_id, $quantity,$gsm,$reel,$reelno,$reelweight,$material_type,$product_type,$brand_id) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->StockUpdate($page_table,$in_out_type,$bill_unique_id,$bill_unique_number,$product_id,$remarks, $stock_date, $godown_id, $unit_id, $quantity,$gsm,$reel,$reelno,$reelweight,$material_type,$product_type,$brand_id);
			return $stock_update;
		}		
		public function getStockUniqueID($bill_unique_id,$godown_id, $product_id, $unit_id,$gsm,$reel,$reelno,$reelweight,$material_type,$product_type,$brand_id){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->getStockUniqueID($bill_unique_id,$godown_id, $product_id, $unit_id,$gsm,$reel,$reelno,$reelweight,$material_type,$product_type,$brand_id);
			return $stock_update;			
		}
		public function production_function_object() {
			$production_obj = "";		
			$production_obj = new Production_Function();
			return $production_obj;
		}
		public function checkReelNo($bill_id,$godown_id,$product_id,$gsm,$reel,$reelno,$edit_id){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->checkReelNo($bill_id,$godown_id,$product_id,$gsm,$reel,$reelno,$edit_id);
			return $stock_update;			

		}
        public function PrevStockList($bill_unique_id) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->PrevStockList($bill_unique_id);
			return $stock_update;
		}		
		public function DeletePurchaseInvoice($bill_unique_id){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->DeletePurchaseInvoice($bill_unique_id);
			return $list;
		}		
		public function getExpenseList($from_date, $to_date, $show_bill, $filter_expense_category_id) {
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->getExpenseList($from_date, $to_date, $show_bill, $filter_expense_category_id);
			return $list;
		}

		public function GetSuspensePendingBalanceList($from_date, $to_date, $suspense_party_id) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->GetSuspensePendingBalanceList($from_date, $to_date, $suspense_party_id);
			return $list;
		}

		public function getSuspensePartyOpeningBalance($from_date, $to_date, $suspense_party_id) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getSuspensePartyOpeningBalance($from_date, $to_date, $suspense_party_id);
			return $list;
		}		
		public function getSalesList($from_date, $to_date, $customer_id,$show_bill, $page) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$list = array();
			$list = $create_obj->getSalesList($from_date, $to_date, $customer_id,$show_bill, $page);
			return $list;
		}		
		public function getInwardQty($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->getInwardQty($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type);
			return $stock_update;
		}
		public function getOutwardQty($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->getOutwardQty($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type);
			return $stock_update;
		}		
		public function getStockAdjustmentList($from_date, $to_date,$show_bill,$product_id,$filter_number,$contains) {
            $production_obj = "";
            $production_obj = $this->stock_function_object();
            $result = "";
            $result = $production_obj->getStockAdjustmentList($from_date, $to_date,$show_bill,$product_id,$filter_number,$contains);
            return $result;
        }	
		public function DeleteStockAdjustment($bill_unique_id){
			$billing_obj = "";
			$billing_obj = $this->stock_function_object();
			$list = array();
			$list = $billing_obj->DeleteStockAdjustment($bill_unique_id);
			return $list;
		}			
		public function getGrindingList($search_text, $reel_number, $from_date, $to_date) {
			$production_obj = "";
			$production_obj = $this->production_function_object();
			$list = array();
			$list = $production_obj->getGrindingList($search_text, $reel_number, $from_date, $to_date);
			return $list;
		}		
	    public function getVoucherList($from_date, $to_date, $show_bill, $filter_party_id,$party_type) {
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->getVoucherList($from_date, $to_date, $show_bill, $filter_party_id,$party_type);
			return $list;
		}
		public function getreceiptList($from_date, $to_date, $show_bill, $filter_party_id,$party_type) {
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->getreceiptList($from_date, $to_date, $show_bill, $filter_party_id,$party_type);
			return $list;
		}
		public function getPartyList($party_type) {
			$payment_obj = "";
			$payment_obj = $this->payment_function_object();
			$list = array();
			$list = $payment_obj->getPartyList($party_type);
			return $list;
		}	
		public function getGodownBrands($product_type,$godown_id){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->getGodownBrands($product_type,$godown_id);
			return $list;

		}		
		public function getGodownBrandProducts($brand_id,$godown_id,$product_type){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->getGodownBrandProducts($brand_id,$godown_id,$product_type);
			return $list;
		}
		public function getRawMaterialProducts($raw_material_type,$godown_id,$product_type){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->getRawMaterialProducts($raw_material_type,$godown_id,$product_type);
			return $list;
		}
		public function getMaterialTransferList($from_date, $to_date, $from_godown,$to_godown,$show_bill) {
            $production_obj = "";
            $production_obj = $this->production_function_object();
            $result = "";
            $result = $production_obj->getMaterialTransferList($from_date, $to_date, $from_godown,$to_godown,$show_bill);
            return $result;
        }	
		public function DeleteMaterialTransfer($bill_unique_id) {
			$billing_obj = "";
			$billing_obj = $this->stock_function_object();
			$list = array();
			$list = $billing_obj->DeleteMaterialTransfer($bill_unique_id);
			return $list;
		}			
		public function getReelNoId($reelno){
			$billing_obj = "";
			$billing_obj = $this->stock_function_object();
			$result = '';
			$result = $billing_obj->getReelNoId($reelno);
			return $result;
		}
		public function getProductComboForWeight($product_id,$quantity){
			$billing_obj = "";
			$billing_obj = $this->stock_function_object();
			$result = array();
			$result = $billing_obj->getProductComboForWeight($product_id,$quantity);
			return $result;
		}
		public function getFinishedProductionList($from_date, $to_date,$show_bill,$product_id,$filter_number,$contains) {
            $production_obj = "";
            $production_obj = $this->production_function_object();
            $result = "";
            $result = $production_obj->getFinishedProductionList($from_date, $to_date,$show_bill,$product_id,$filter_number,$contains);
            return $result;
        }	
		public function getPurchaseReportList($from_date, $to_date, $party_id,$cancel_bill_btn) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$list = array();
			$list = $create_obj->getPurchaseReportList($from_date, $to_date, $party_id,$cancel_bill_btn);
			return $list;
		}

		public function getPaymentPartyList($filter_party_type,$filter_bill_type) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getPaymentPartyList($filter_party_type,$filter_bill_type);
			return $list;
		}

		public function getPaymentReportList($from_date,$to_date,$filter_bill_type,$filter_party_type,$filter_party_id,$filter_payment_mode_id,$filter_bank_id,$filter_category_id) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getPaymentReportList($from_date,$to_date,$filter_bill_type,$filter_party_type,$filter_party_id,$filter_payment_mode_id,$filter_bank_id,$filter_category_id);
			return $list;
		}
		public function getPurchaseTaxReport($filter_party_id,$from_date, $to_date) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getPurchaseTaxReport($filter_party_id,$from_date, $to_date);
			return $list;
		}
		public function getCurrentBrandList() {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->getCurrentBrandList();
			return $list;
		}
		public function getBrandForGodown($godown) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->getBrandForGodown($godown);
			return $list;
		}
		public function getProductForBrand($brand) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->getProductForBrand($brand);
			return $list;
		}
		public function getProductLimit($bill_id,$godown_id,$brand_id,$product_id,$unit_id, $action) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock = 0;
			$stock = $stock_obj->getProductLimit($bill_id, $godown_id,$brand_id,$product_id,$unit_id, $action);
			return $stock;
		}
		public function getGrindingReelList($reel_number) {
			$production_obj = "";
			$production_obj = $this->production_function_object();
			$list = array();
			$list = $production_obj->getGrindingReelList($reel_number);
			return $list;
		}	
		public function getProductionReelList($reel_number) {
			$production_obj = "";
			$production_obj = $this->production_function_object();
			$list = array();
			$list = $production_obj->getProductionReelList($reel_number);
			return $list;
		}		
		public function getRollingCuttingList($search_text, $reel_number, $from_date, $to_date) {
			$production_obj = "";
			$production_obj = $this->production_function_object();
			$list = array();
			$list = $production_obj->getRollingCuttingList($search_text, $reel_number, $from_date, $to_date);
			return $list;
		}		
		public function GetRollingStock($prod_reel_number) {
			$production_obj = "";
			$production_obj = $this->production_function_object();
			$list = array();
			$list = $production_obj->GetRollingStock($prod_reel_number);
			return $list;
		}
		
		public function GetReelProduct($reel_number) {
			$production_obj = "";
			$production_obj = $this->production_function_object();
			$product_id = '';
			$product_id = $production_obj->GetReelProduct($reel_number);
			return $product_id;
		}
		public function GetProdReelProduct($reel_number) {
            $production_obj = "";
            $production_obj = $this->production_function_object();
            $product_id = '';
            $product_id = $production_obj->GetProdReelProduct($reel_number);
            return $product_id;
        }


		public function DeleteStockGrinding($bill_unique_id){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->DeleteStockGrinding($bill_unique_id);
			return $list;
		}
		public function CheckProdReelWeightAlreadyExists($reel_number,$edit_id) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->CheckProdReelWeightAlreadyExists($reel_number,$edit_id);
			return $list;
		}
		public function getReelList() {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->getReelList();
			return $list;
		}
		public function ReelNoWeightCheck($reel_no,$weight,$edit_id) {
			$stock_obj = "";
			$stock_obj = $this->production_function_object();
			$list = array();
			$list = $stock_obj->ReelNoWeightCheck($reel_no,$weight,$edit_id);
			return $list;
		}
		public function DeleteStockRollingCutting($bill_unique_id){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->DeleteStockRollingCutting($bill_unique_id);
			return $list;
		}
		public function getProductionWasteList($from_date, $to_date) {
			$production_obj = "";
			$production_obj = $this->production_function_object();
			$list = array();
			$list = $production_obj->getProductionWasteList($from_date, $to_date);
			return $list;
		}	
		public function DeleteStockProductionWaste($bill_unique_id){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->DeleteStockProductionWaste($bill_unique_id);
			return $list;
		}

		public function ReelNoCurrentWeight($reel_no) {
			$stock_obj = "";
			$stock_obj = $this->production_function_object();
			$list = array();
			$list = $stock_obj->ReelNoCurrentWeight($reel_no);
			return $list;
		}

		//ganesh
		public function checkBagNo($bill_id,$bag_no){
            $production_obj = "";
            $production_obj = $this->production_function_object();
            $list = array();
            $list = $production_obj->checkBagNo($bill_id,$bag_no);
            return $list;
        }       
        public function DeleteFinishedProduct($bill_unique_id) {
            $stock_obj = "";
            $stock_obj = $this->stock_function_object();
            $result = array();
            $result = $stock_obj->DeleteFinishedProduct($bill_unique_id);
            return $result;
        }
        public function getProductBags($product_id,$godown_id,$brand_id,$quantity){
            $stock_obj = "";
            $stock_obj = $this->stock_function_object();
            $result = array();
            $result = $stock_obj->getProductBags($product_id,$godown_id,$brand_id,$quantity);
            return $result;
        }
		public function getReelDetails($godown_id,$product_type,$raw_material_type,$getreelnumber,$type){
            $stock_obj = "";
            $stock_obj = $this->stock_function_object();
            $list = array();
            $list = $stock_obj->getReelDetails($godown_id,$product_type,$raw_material_type,$getreelnumber,$type);
            return $list;
        }

		public function getStockProductList($product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getStockProductList($product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id);
			return $list;
		}

		public function getStockReportList($from_date,$to_date,$product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$parent_reel) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getStockReportList($from_date,$to_date,$product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$parent_reel);
			return $list;
		}
		public function getSalesProductList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getSalesProductList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date);
			return $list;
		}
		public function getProductwiseSalesStockReportList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getProductwiseSalesStockReportList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date);
			return $list;
		}
		public function getSalesProductOutwardQty($product_id,$category_id) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getSalesProductOutwardQty($product_id,$category_id);
			return $list;
		}
		public function getSalesBillReport($bill_company_id,$filter_party_id,$from_date, $to_date,$view_type,$cancel_bill_btn) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getSalesBillReport($bill_company_id,$filter_party_id,$from_date, $to_date,$view_type,$cancel_bill_btn);
			return $list;
		}

		public function PartyList($type) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->PartyList($type);
			return $list;
		}

		public function getSalesTaxReport($filter_party_id,$from_date, $to_date) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getSalesTaxReport($filter_party_id,$from_date, $to_date);
			return $list;
		}

		public function getSalesRecords($page, $sales_id) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$list = array();
			$list = $create_obj->getSalesRecords($page, $sales_id);
			return $list;
		}	

		public function balance_report($bill_company_id,$filter_party_id,$from_date,$to_date) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$result = "";
			$result = $report_obj->balance_report($bill_company_id,$filter_party_id,$from_date,$to_date);
			return $result;
		}
		public function getOpeningBalance($filter_party_id,$from_date,$to_date,$bill_company_id) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$result = "";
			$result = $report_obj->getOpeningBalance($filter_party_id,$from_date,$to_date,$bill_company_id);
			return $result;
		}
		public function getDayBookReportList($from_date,$to_date,$party_id,$payment_mode_id,$bill_type) {
			$reportobj = "";
			$reportobj = $this->report_function_object();
			$list = array();
			$list = $reportobj->getDayBookReportList($from_date,$to_date,$party_id,$payment_mode_id,$bill_type);
			return $list;
		}
		
		public function getProductionProductList($product, $from_date, $to_date) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getProductionProductList($product, $from_date, $to_date);
			return $list;
		}	
		public function getProductionProductReportList($from_date, $to_date, $product,$reel_no) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getProductionProductReportList($from_date, $to_date, $product,$reel_no);
			return $list;
		}	

		public function getFinishedProductReportList($product_type,$product_id, $from_date, $to_date) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getFinishedProductReportList($product_type,$product_id, $from_date, $to_date);
			return $list;
		}
		public function getProductionFinishedReportList($from_date,$to_date,$product_type,$product_id) {
			$report_obj = "";
			$report_obj = $this->report_function_object();
			$list = array();
			$list = $report_obj->getProductionFinishedReportList($from_date,$to_date,$product_type,$product_id);
			return $list;
		}

		public function GetLinkedCount($delete_id, $table, $column) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$count = 0;
			$count = $create_obj->GetLinkedCount($delete_id, $table, $column);
			return $count;
		}		
		public function GetPartyLinkedCount($party_id) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->GetPartyLinkedCount($party_id);
			return $result;
		}		
		public function GetPartyPayLinkedCount($party_id) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->GetPartyPayLinkedCount($party_id);
			return $result;
		}
		public function GetProductList($product_type, $material_type) {
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = "";
			$result = $create_obj->GetProductList($product_type, $material_type);
			return $result;
		}
		public function getPendingRolling($reel_no){
            $production_obj = "";
            $production_obj = $this->production_function_object();
            $result = "";
            $result = $production_obj->getPendingRolling($reel_no);
            return $result;
        }
		public function GetRoleLinkedCount($role_id) {
			$result = "";
			$create_obj = "";
			$create_obj = $this->creation_function_object();
			$result = $create_obj->GetRoleLinkedCount($role_id);
			return $result;
		}

		public function getParentReelNo($product_id, $reel_no) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->getParentReelNo($product_id, $reel_no);
			return $list;
		}
		public function getProductGodownBags($product_id,$godown_id,$brand_id){
            $stock_obj = "";
            $stock_obj = $this->stock_function_object();
            $list = array();
            $list = $stock_obj->getProductGodownBags($product_id,$godown_id,$brand_id);
            return $list;
			
		}
		public function GetUserLinkedCount($user_id){
			$creationobj = "";
			$creationobj = $this->creation_function_object();
			$result = "";
			$result = $creationobj->GetUserLinkedCount($user_id);
			return $result;
		}

		public function ParentReelNoCurrentWeight($reel_no,$edit_id) {
			$stock_obj = "";
			$stock_obj = $this->production_function_object();
			$list = array();
			$list = $stock_obj->ParentReelNoCurrentWeight($reel_no,$edit_id);
			return $list;
		}


		public function getRollingReelList() {
			$creationobj = "";
			$creationobj = $this->creation_function_object();
			$list = array();
			$list = $creationobj->getRollingReelList();
			return $list;
		}
		public function DeleteReelGrinding($bill_unique_id,$reel){
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$list = array();
			$list = $stock_obj->DeleteReelGrinding($bill_unique_id,$reel);
			return $list;
		}
		public function getInwardQtyStock($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->getInwardQtyStock($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type);
			return $stock_update;
		}
		public function getOutwardQtyStock($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->getOutwardQtyStock($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type);
			return $stock_update;
		}	
		
		public function getUnitTableRecords($table, $column, $value) {
			$result = "";		
			$result = parent::getUnitTableRecords($table, $column, $value);
			return $result;
		}
		public function getInwardQtyInvoice($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type,$bag_number) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->getInwardQtyInvoice($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type,$bag_number);
			return $stock_update;
		}
		public function getOutwardQtyInvoice($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type,$bag_number) {
			$stock_obj = "";
			$stock_obj = $this->stock_function_object();
			$stock_update = 0;
			$stock_update = $stock_obj->getOutwardQtyInvoice($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type,$bag_number);
			return $stock_update;
		}		

		public function CheckDeleteGrinding($unique_id) {
			$creationobj = "";
			$creationobj = $this->creation_function_object();
			$list = array();
			$list = $creationobj->CheckDeleteGrinding($unique_id);
			return $list;
		}
	}

?>