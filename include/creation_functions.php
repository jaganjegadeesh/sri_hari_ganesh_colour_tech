<?php 
    class Creation_functions extends Basic_Functions {
        public function CheckUnitAlreadyExists($company_id, $unit_name) {
			$list = array(); $select_query = ""; $unit_id = ""; $where = "";
			// if(!empty($company_id)) {
			// 	$where = " bill_company_id = '".$company_id."' AND ";
			// }
			if(!empty($unit_name)) {
				$select_query = "SELECT unit_id FROM ".$GLOBALS['unit_table']." WHERE ".$where." lower_case_name = '".$unit_name."' AND deleted = '0'";	
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['unit_table'], $select_query);
				if(!empty($list)) {
					foreach($list as $data) {
						if(!empty($data['unit_id'])) {
							$unit_id = $data['unit_id'];
						}
					}
				}
			}
			return $unit_id;
		}    
        public function CheckBrandAlreadyExists($company_id, $brand_name) {
			$list = array(); $select_query = ""; $brand_id = ""; $where = "";
			// if(!empty($company_id)) {
			// 	$where = " bill_company_id = '".$company_id."' AND ";
			// }
			if(!empty($brand_name)) {
				$select_query = "SELECT brand_id FROM ".$GLOBALS['brand_table']." WHERE ".$where." lower_case_name = '".$brand_name."' AND deleted = '0'";	
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['brand_table'], $select_query);
				if(!empty($list)) {
					foreach($list as $data) {
						if(!empty($data['brand_id'])) {
							$brand_id = $data['brand_id'];
						}
					}
				}
			}
			return $brand_id;
		}  
         public function CheckGSMAlreadyExists($company_id, $gsm) {
			$list = array(); $select_query = ""; $gsm_id = ""; $where = "";
			// if(!empty($company_id)) {
			// 	$where = " bill_company_id = '".$company_id."' AND ";
			// }
			if(!empty($gsm)) {
				$select_query = "SELECT gsm_id FROM ".$GLOBALS['gsm_table']." WHERE ".$where." gsm_name = '".$gsm."' AND deleted = '0'";	
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['gsm_table'], $select_query);
				if(!empty($list)) {
					foreach($list as $data) {
						if(!empty($data['gsm_id'])) {
							$gsm_id = $data['gsm_id'];
						}
					}
				}
			}
			return $gsm_id;
		} 
        public function CheckReelSizeAlreadyExists($company_id, $reel) {
			$list = array(); $select_query = ""; $reel_id = ""; $where = "";
			// if(!empty($company_id)) {
			// 	$where = " bill_company_id = '".$company_id."' AND ";
			// }
			if(!empty($reel)) {
				$select_query = "SELECT reel_id FROM ".$GLOBALS['reel_table']." WHERE ".$where." reel_name = '".$reel."' AND deleted = '0'";	
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['reel_table'], $select_query);
				if(!empty($list)) {
					foreach($list as $data) {
						if(!empty($data['reel_id'])) {
							$reel_id = $data['reel_id'];
						}
					}
				}
			}
			return $reel_id;
		}
        public function CheckGodownAlreadyExists($company_id, $godown_name) {
			$list = array(); $select_query = ""; $godown_id = ""; $where = "";
			if(!empty($bill_company_id)) {
				$where = " bill_company_id = '".$company_id."' AND ";
			}
			if(!empty($godown_name)) {
				$select_query = "SELECT godown_id FROM ".$GLOBALS['godown_table']." WHERE ".$where." lower_case_name = '".$godown_name."' AND deleted = '0'";	
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['godown_table'], $select_query);
				if(!empty($list)) {
					foreach($list as $data) {
						if(!empty($data['godown_id'])) {
							$godown_id = $data['godown_id'];
						}
					}
				}
			}
			return $godown_id;
		} 
		public function CheckPaymentModeAlreadyExists($company_id, $payment_mode_name) {

			$list = array(); $select_query = ""; $payment_mode_id = ""; $where = "";
			if(!empty($payment_mode_name)) {

				$select_query = "SELECT payment_mode_id FROM ".$GLOBALS['payment_mode_table']." WHERE ".$where." lower_case_name = '".$payment_mode_name."' AND deleted = '0'";	

			}

			if(!empty($select_query)) {

				$list = $this->getQueryRecords($GLOBALS['payment_mode_table'], $select_query);

				if(!empty($list)) {

					foreach($list as $data) {

						if(!empty($data['payment_mode_id'])) {

							$payment_mode_id = $data['payment_mode_id'];

						}

					}

				}

			}

			return $payment_mode_id;

		}
	
		public function GetPaymentmodeLinkedCount($payment_mode_id) {
			$list = array(); $select_query = ""; $count = 0;
			if(!empty($payment_mode_id)) {
				// $select_query = "SELECT id_count FROM 
				// 					((SELECT count(id) as id_count FROM ".$GLOBALS['bank_table']." WHERE FIND_IN_SET('".$payment_mode_id."', payment_mode_id) AND deleted = '0')
				// 					UNION ALL
				// 					(SELECT count(id) as id_count FROM ".$GLOBALS['expense_table']." WHERE FIND_IN_SET('".$payment_mode_id."', payment_mode_id) AND deleted = '0')
				// 					UNION ALL
				// 					(SELECT count(id) as id_count FROM ".$GLOBALS['voucher_table']." WHERE FIND_IN_SET('".$payment_mode_id."', payment_mode_id) AND deleted = '0')
				// 					UNION ALL
				// 					(SELECT count(id) as id_count FROM ".$GLOBALS['receipt_table']." WHERE FIND_IN_SET('".$payment_mode_id."', payment_mode_id) AND deleted = '0'))
				// 				as g";
				$list = $this->getQueryRecords('', $select_query);
			}
			if(!empty($list)) {
				foreach($list as $data) {
					if(!empty($data['id_count']) && $data['id_count'] != $GLOBALS['null_value']) {
						$count = $data['id_count'];
					}
				}
			}
			return $count;
		}

		
		public function GetBankLinkedCount($bank_id) {
			$list = array(); $select_query = ""; $where = ""; $count = 0;
			if(!empty($bank_id)) {
				$where = " FIND_IN_SET('".$bank_id."', bank_id) AND ";

				// $select_query = "SELECT id_count FROM 
				// 					((SELECT count(id) as id_count FROM ".$GLOBALS['estimate_table']." WHERE FIND_IN_SET('".$bank_id."', bank_id) AND cancelled = '0')
				// 					UNION ALL
				// 					(SELECT count(id) as id_count FROM ".$GLOBALS['purchase_entry_table']." WHERE FIND_IN_SET('".$bank_id."', bank_id) AND cancelled = '0')
				// 					UNION ALL
				// 					(SELECT count(id) as id_count FROM ".$GLOBALS['quotation_table']." WHERE FIND_IN_SET('".$bank_id."', bank_id) AND cancelled = '0')
				// 					UNION ALL
				// 					(SELECT count(id) as id_count FROM ".$GLOBALS['invoice_table']." WHERE FIND_IN_SET('".$bank_id."', bank_id) AND cancelled = '0')
				// 					UNION ALL
				// 					(SELECT count(id) as id_count FROM ".$GLOBALS['expense_table']." WHERE ".$where." deleted = '0')
				// 					UNION ALL
				// 					(SELECT count(id) as id_count FROM ".$GLOBALS['receipt_table']." WHERE ".$where." deleted = '0')
				// 					UNION ALL
				// 					(SELECT count(id) as id_count FROM ".$GLOBALS['voucher_table']." WHERE ".$where." deleted = '0'))
				// 				as g";
				$list = $this->getQueryRecords('', $select_query);
			}
			if(!empty($list)) {
				foreach($list as $data) {
					if(!empty($data['id_count']) && $data['id_count'] != $GLOBALS['null_value']) {
						$count = $data['id_count'];
					}
				}
			}
			return $count;
		}

		public function CheckExpenseCategoryAlreadyExists($expense_category_name) {
			$list = array(); $select_query = ""; $expense_category_id = ""; $where = "";
		
			if(!empty($expense_category_name)) {
				$select_query = "SELECT expense_category_id FROM ".$GLOBALS['expense_category_table']." WHERE ".$where." lower_case_name = '".$expense_category_name."' AND deleted = '0'";	
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['expense_category_table'], $select_query);
				if(!empty($list)) {
					foreach($list as $data) {
						if(!empty($data['expense_category_id'])) {
							$expense_category_id = $data['expense_category_id'];
						}
					}
				}
			}
			return $expense_category_id;
		}

		public function getAllBags($bill_company_id) {
			$list = array();
			$select_query = "SELECT * FROM ".$GLOBALS['product_table']." WHERE bill_company_id = '".$bill_company_id."' AND product_type = '1' AND material_type = '3' AND deleted = '0'";
			$list = $this->getQueryRecords($GLOBALS['product_table'], $select_query);
			return $list;
		}
		public function updateCombo($bill_company_id,$product_id,$output_weight,$packing_material,$bag_count){
			$list = array();$unique_id = ""; $list_count = 0;
			$select_query = "SELECT * FROM ".$GLOBALS['product_combo_table']." WHERE bill_company_id = '".$bill_company_id."' AND product_id = '".$product_id."' AND packing_material = '".$packing_material."' AND output_weight = '".$output_weight."' AND packing_count = '".$bag_count."' AND deleted = '0'";
			$list = $this->getQueryRecords($GLOBALS['product_combo_table'], $select_query);
			$list_count = count($list);
			return $list_count;			
		}

		public function getComboUniqueID($bill_company_id,$product_id){
			$list = array();$unique_id = "";
			$select_query = "SELECT * FROM ".$GLOBALS['product_combo_table']." WHERE bill_company_id = '".$bill_company_id."' AND product_id = '".$product_id."' AND deleted = '0'";
			$list = $this->getQueryRecords($GLOBALS['product_combo_table'], $select_query);
			return $list;
		}

		public function BillCompanyDetails($bill_company_id, $table) {
			$bill_company_details = "";
			if(!empty($bill_company_id)) {
				$check_company = array();
				$check_company = $this->getTableRecords($GLOBALS['company_table'], 'company_id', $bill_company_id,'');
				if(!empty($check_company)) {
					foreach($check_company as $data) {
						
						if(!empty($data['name']) && $data['name'] != $GLOBALS['null_value']) {
							$bill_company_details = $this->encode_decode('decrypt', $data['name']);
						}
						if(!empty($data['address']) && $data['address'] != $GLOBALS['null_value']) {
							$bill_company_details = $bill_company_details."$$$".$this->encode_decode('decrypt', $data['address']);
						}
						if(!empty($data['state']) && $data['state'] != $GLOBALS['null_value']) {
							$bill_company_details = $bill_company_details."$$$".$this->encode_decode('decrypt', $data['state']);
						}
						if(!empty($data['district']) && $data['district'] != $GLOBALS['null_value']) {
							$bill_company_details = $bill_company_details."$$$".$this->encode_decode('decrypt', $data['district']);
						}
						if(!empty($data['city']) && $data['city'] != $GLOBALS['null_value']) {
							$bill_company_details = $bill_company_details."$$$".$this->encode_decode('decrypt', $data['city']);
						}
						if(!empty($data['mobile_number']) && $data['mobile_number'] != $GLOBALS['null_value']) {
							$bill_company_details = $bill_company_details."$$$".$this->encode_decode('decrypt', $data['mobile_number']);
						}
						else {
							$bill_company_details = $bill_company_details."$$$".$GLOBALS['null_value'];
						}
						if(!empty($data['email']) && $data['email'] != $GLOBALS['null_value']) {
							$bill_company_details = $bill_company_details."$$$".$data['email'];
						}
						else {
							$bill_company_details = $bill_company_details."$$$".$GLOBALS['null_value'];
						}
						if(!empty($data['gst_in']) && $data['gst_in'] != $GLOBALS['null_value']) {
							$bill_company_details = $bill_company_details."$$$"."GST IN : ".$this->encode_decode('decrypt', $data['gst_in']);
						}
						else {
							$bill_company_details = $bill_company_details."$$$".$GLOBALS['null_value'];
						}
						
					}
				}
				if(!empty($bill_company_details)) {
					$bill_company_details = $this->encode_decode('encrypt', $bill_company_details);
				}
			}
			return $bill_company_details;
		}		
	    public function getSalesList($from_date, $to_date, $party_id, $show_bill, $page) {
			$list = array(); $select_query = ""; $where = ""; $table = $GLOBALS['estimate_table'];
			if(!empty($page)) {

				if(!empty($from_date)) {
					$from_date = date("Y-m-d", strtotime($from_date));
					$where = $page."_date >= '".$from_date."'";
				}
				if(!empty($to_date)) {
					$to_date = date("Y-m-d", strtotime($to_date));
					if(!empty($where)) {
						$where = $where." AND ". $page. "_date <= '".$to_date."'";
					} else {
						$where = $page."_date <= '".$to_date."'";
					}
				}
				if($show_bill == '0' || $show_bill == '1'){
					if(!empty($where)) {
						$where = $where." AND deleted = '".$show_bill."' ";
					}
					else {
						$where = "deleted = '".$show_bill."' ";
					}
				}
			
				if(!empty($party_id)){
					if(!empty($where)) {
						$where = $where." AND party_id = '".$party_id."' ";
					} else {
						$where = "party_id = '".$party_id."' ";
					}
				}

				if($page == 'estimate') {
					$table = $GLOBALS['estimate_table'];
				} else if($page == 'quotation') {
					$table = $GLOBALS['quotation_table'];
				}else if($page == 'invoice') {
                    $table = $GLOBALS['invoice_table'];
                }
			}
			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$table." WHERE ".$where." ORDER BY id DESC";	
			}
			else{
				$select_query = "SELECT * FROM ".$table." WHERE deleted = '0' ORDER BY id DESC";
			}

			if(!empty($select_query)) {
				$list = $this->getQueryRecords($table, $select_query);
			}
			return $list;
		}		

		public function getPurchaseReportList($from_date, $to_date, $party_id,$cancel_bill_btn) {
			$select_query = ""; $where = "";
			
			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				$where = "purchase_entry_date >= '".$from_date."'";
			}
			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." AND purchase_entry_date <= '".$to_date."'";
				} else {
					$where = " purchase_entry_date <='".$to_date."'";
				}
			}
			if(!empty($party_id)) {
				if(!empty($where)) {
					$where = $where." AND party_id ='".$party_id."'";
				} else {
					$where = " party_id ='".$party_id."'";
				}
			}

			if(empty($cancel_bill_btn)) {
				$cancel_bill_btn = 0;
				if(!empty($where)) {
					$where = $where." AND cancelled = '0'";
				}
				else {
					$where = "cancelled = '0'";
				}
			}
			
			if(!empty($where)) {
				$select_query = " SELECT * FROM ".$GLOBALS['purchase_entry_table']." WHERE ".$where." AND deleted='0' ORDER BY id
				DESC"; 
			} 
			else { 
				$select_query="SELECT * FROM " .$GLOBALS['purchase_entry_table']." WHERE deleted='0' ORDER BY id
				DESC"; 
			} 
			if(!empty($select_query)) { 
				$list=$this->getQueryRecords($GLOBALS['purchase_entry_table'], $select_query);
			}
			
			return $list;
		}	
		
		public function getSalesRecords($page, $unique_id) {
			$list = array(); $select_query = ""; $where = ""; $table = "";
			if(!empty($unique_id)) {
				if($page == 'estimate') {
					$table = $GLOBALS['estimate_table'];
				} else if($page == 'quotation') {
					$table = $GLOBALS['quotation_table'];
				} else if($page == 'invoice') {
					$table = $GLOBALS['invoice_table'];
				}
				if(!empty($table)) {
					$where = " ".$page."_id = '".$unique_id."'";
					$select_query = "SELECT * FROM ".$table." WHERE ".$where;
				}
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($table, $select_query);
			}
			return $list;
		}

		public function GetLinkedCount($id, $table, $field_id) {
			$list = array(); $select_query = ""; $where = ""; $count = 0;
			if(!empty($id) && !empty($table) && !empty($field_id)) {
				$where = $field_id." = '".$id."' AND";
				$select_query = "SELECT id_count FROM 
									((SELECT COUNT(id) as id_count FROM ".$table." WHERE ".$where." deleted = '0')
									)
								as g";
				$list = $this->getQueryRecords('', $select_query);
			}
			if(!empty($list)) {
				foreach($list as $data) {
					if(!empty($data['id_count']) && $data['id_count'] != $GLOBALS['null_value']) {
						$count = $data['id_count'];
					}
				}
			}
			return $count;
		}		
		public function GetPartyLinkedCount($party_id) {
			$list = array(); $select_query = ""; $where = ""; $count = 0;$where1 = "";
			if(!empty($party_id)) {
				$where = " party_id = '".$party_id."' AND ";
                             
				$select_query = "SELECT id_count FROM (
									(SELECT count(id) as id_count FROM ".$GLOBALS['voucher_table']." WHERE ".$where." deleted = '0')
									UNION ALL 
									(SELECT count(id) as id_count FROM ".$GLOBALS['purchase_entry_table']." WHERE ".$where." deleted = '0' AND cancelled = '0')
									UNION ALL		
									(SELECT count(id) as id_count FROM ".$GLOBALS['quotation_table']." WHERE ".$where." deleted = '0' AND cancelled = '0')
									UNION ALL
									(SELECT count(id) as id_count FROM ".$GLOBALS['estimate_table']." WHERE ".$where." deleted = '0' AND cancelled = '0')
									UNION ALL
									(SELECT count(id) as id_count FROM ".$GLOBALS['invoice_table']." WHERE ".$where." deleted = '0' AND cancelled = '0')								
									UNION ALL
									(SELECT count(id) as id_count FROM ".$GLOBALS['receipt_table']." WHERE ".$where." deleted = '0')
								)	as g";

								
				$list = $this->getQueryRecords('', $select_query);
			}
			if(!empty($list)) {
				foreach($list as $data) {
					if(!empty($data['id_count']) && $data['id_count'] != $GLOBALS['null_value']) {
						$count = $data['id_count'];
					}
				}
			}
			return $count;
		}
		public function GetPartyPayLinkedCount($party_id) {
			$list = array(); $select_query = ""; $where = ""; $count = 0;
			if(!empty($party_id)) {

				$select_query = "SELECT id_count FROM 
						((SELECT count(id) as id_count FROM ".$GLOBALS['payment_table']." WHERE party_id = '$party_id' AND bill_type !='Opening Balance' AND deleted = '0')
							)
								as g";
				$list = $this->getQueryRecords('', $select_query);
			}
			if(!empty($list)) {
				foreach($list as $data) {
					if(!empty($data['id_count']) && $data['id_count'] != $GLOBALS['null_value']) {
						$count = $data['id_count'];
					}
				}
			}
			return $count;
		}

		public function GetProductList($product_type, $material_type) {
			$list = array(); $select_query = ""; $where = "";

			if(!empty($product_type)) {
				$where = "product_type = '".$product_type."'";
			}

			if(!empty($material_type)) {
				if(!empty($where)) {
					$where = $where." AND material_type ='".$material_type."'";
				} else {
					$where = " material_type ='".$material_type."'";
				}
			}

			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$GLOBALS['product_table']." WHERE ".$where." AND deleted = '0' ORDER BY id DESC";	
			} else {
				$select_query = "SELECT * FROM ".$GLOBALS['product_table']." WHERE deleted = '0' ORDER BY id DESC";	
			}


			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['product_table'], $select_query);
			}
			return $list;
		}
		
		public function GetRoleLinkedCount($role_id) {
			$list = array(); $select_query = ""; $count = 0;
			if(!empty($role_id)) {
				$select_query = "SELECT id_count FROM ((SELECT count(id) as id_count FROM ".$GLOBALS['user_table']." WHERE FIND_IN_SET('".$role_id."', role_id) AND deleted = '0')) as g";
				$list = $this->getQueryRecords('', $select_query);
			}
			if(!empty($list)) {
				foreach($list as $data) {
					if(!empty($data['id_count']) && $data['id_count'] != $GLOBALS['null_value']) {
						$count = $data['id_count'];
					}
				}
			}
			return $count;
		}
		public function GetUserLinkedCount($user_id) {
			$list = array(); $select_query = ""; $where = ""; $count = 0;
			if(!empty($user_id)) {
				$select_query = "SELECT id_count FROM 
						(
							(SELECT count(id) as id_count FROM ".$GLOBALS['purchase_entry_table']." WHERE creator = '$user_id' AND deleted = '0') UNION ALL
							(SELECT count(id) as id_count FROM ".$GLOBALS['quotation_table']." WHERE creator = '$user_id' AND deleted = '0') UNION ALL
							(SELECT count(id) as id_count FROM ".$GLOBALS['estimate_table']." WHERE creator = '$user_id' AND deleted = '0') UNION ALL
							(SELECT count(id) as id_count FROM ".$GLOBALS['invoice_table']." WHERE creator = '$user_id' AND deleted = '0') UNION ALL
							(SELECT count(id) as id_count FROM ".$GLOBALS['voucher_table']." WHERE creator = '$user_id' AND deleted = '0') UNION ALL
							(SELECT count(id) as id_count FROM ".$GLOBALS['receipt_table']." WHERE creator = '$user_id' AND deleted = '0') UNION ALL
							(SELECT count(id) as id_count FROM ".$GLOBALS['stock_adjustment_table']." WHERE creator = '$user_id' AND deleted = '0') UNION ALL
							(SELECT count(id) as id_count FROM ".$GLOBALS['material_transfer_table']." WHERE creator = '$user_id' AND deleted = '0') UNION ALL
							(SELECT count(id) as id_count FROM ".$GLOBALS['production_waste_table']." WHERE creator = '$user_id' AND deleted = '0')
						) as g";
				$list = $this->getQueryRecords('', $select_query);
			}
			if(!empty($list)) {
				foreach($list as $data) {
					if(!empty($data['id_count']) && $data['id_count'] != $GLOBALS['null_value']) {
						$count = $data['id_count'];
					}
				}
			}
			return $count;
		}
		public function getRollingReelList() {
			$list = array(); $select_query = "";

			$select_query = "SELECT DISTINCT reel_no FROM ".$GLOBALS['stock_table']." WHERE stock_type='Rolling & Cutting' AND deleted = '0' ORDER BY id ASC";

			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
			}

			return $list;
		}

		public function CheckDeleteGrinding($id){
			$select_query = ""; $list = array(); $check = 0;
			if(!empty($id)) {
				$reel_number = $this->getTableColumnValue($GLOBALS['grinding_table'], 'id', $id, 'reel_number');
				
				$select_query = "SELECT id FROM ".$GLOBALS['grinding_table']." WHERE reel_number = '".$reel_number."' AND deleted = '0' AND id != '".$id."'";
				$list = $this->getQueryRecords($GLOBALS['grinding_table'], $select_query);
				if(!empty($list)) {
					foreach($list as $data) {
						if($data['id'] > $id) {
							$check = 1;
							break;
						}
					}
				} 
			} 
			return $check;
		}
    }