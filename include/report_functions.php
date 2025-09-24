<?php
    class Report_functions extends Basic_Functions{

        public function getSuspensePaymentReportList($from_date,$to_date,$filter_bill_type,$filter_party_id,$payment_mode_id,$bank_id){
			$reports = array();
			$where ="";
			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where . " AND bill_date >= '" . $from_date . "'";
				} else {
					$where = "bill_date >= '" . $from_date . "'";
				}
			}
			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where . " AND bill_date <= '" . $to_date . "'";
				} else {
					$where = "bill_date <= '" . $to_date . "'";
				}
			}

			if(!empty($filter_party_id)){ 
				if(!empty($where)) {
					$where = $where . " AND party_id = '" . $filter_party_id . "' ";
				} else {
					$where = "party_id = '" . $filter_party_id . "'";
				}
			}

			if(!empty($bank_id)){ 
				if(!empty($where)) {
					$where = $where . " AND bank_id = '" . $bank_id . "' ";
				} else {
					$where = "bank_id = '" . $bank_id . "'";
				}
			}

			if(!empty($payment_mode_id)){ 
				if(!empty($where)) {
					$where = $where . " AND payment_mode_id = '" . $payment_mode_id . "' ";
				} else {
					$where = "payment_mode_id = '" . $payment_mode_id . "'";
				}
			}

			if($filter_bill_type == 1) {
				if(!empty($where)) {
					$select_query = "SELECT * FROM " . $GLOBALS['payment_table'] . " WHERE " . $where . " AND bill_type = 'Suspense Voucher' AND deleted = '0' ORDER BY bill_date ASC";
				} else {
					$select_query = "SELECT * FROM " . $GLOBALS['payment_table'] . " WHERE bill_type = 'Suspense Voucher' AND deleted = '0' ORDER BY bill_date ASC";
				}
			} else if($filter_bill_type == 2) {
				if(!empty($where)) {
					$select_query = "SELECT * FROM " . $GLOBALS['payment_table'] . " WHERE " . $where . " AND bill_type = 'Suspense Receipt' AND deleted = '0' ORDER BY bill_date ASC"; 	
				} else {
					$select_query = "SELECT * FROM " . $GLOBALS['payment_table'] . " WHERE bill_type = 'Suspense Receipt' AND deleted = '0' ORDER BY bill_date ASC"; 	
				}
			}  else {
				if(!empty($where)) {
					$select_query = "SELECT * FROM " . $GLOBALS['payment_table'] . " WHERE " . $where . " AND bill_number != '" . $GLOBALS['null_value'] . "' AND bill_type IN ('suspense voucher',  'suspense receipt')  AND deleted = '0' ORDER BY bill_date ASC";
				} else {
					$select_query = "SELECT * FROM " . $GLOBALS['payment_table'] . " WHERE bill_number != '" . $GLOBALS['null_value'] . "' AND bill_type IN ('suspense voucher',  'suspense receipt')  AND deleted = '0' ORDER BY bill_date ASC";
				}
			}

			$reports = $this->getQueryRecords('', $select_query);
			return $reports;
		}
		public function GetSuspensePendingBalanceList($from_date, $to_date, $suspense_party_id) {
			$select_query = ""; $list = array(); $where = ""; $agent_query = ""; $party_query = ""; $suspense_party_query = "";
			$party_type = "";
			
			if(!empty($suspense_party_id)) {
				$party_id = $suspense_party_id;
				$party_type = "Suspense Party";
			}
			if(!empty($party_id)) {
				if(!empty($where)) {
					$where = $where." party_id = '".$party_id."' AND ";
				}
				else {
					$where = " party_id = '".$party_id."' AND ";
				}
			}

			if(!empty($party_id)) {
				if(!empty($from_date) && $from_date != "0000-00-00") {
					$from_date = date('Y-m-d', strtotime($from_date));
					if(!empty($where)) {
						$where = $where." DATE(bill_date) >= '".$from_date."' AND ";
					}
					else {
						$where = " DATE(bill_date) >= '".$from_date."' AND ";
					}
				}
				if(!empty($to_date) && $to_date != "0000-00-00") {
					$to_date = date('Y-m-d', strtotime($to_date));
					if(!empty($where)) {
						$where = $where." DATE(bill_date) <= '".$to_date."' AND ";
					}
					else {
						$where = " DATE(bill_date) <= '".$to_date."' AND ";
					}
				}
				$select_query = "SELECT * FROM ".$GLOBALS['payment_table']." WHERE ".$where." bill_type != 'Opening Balance' AND deleted = '0' ORDER BY bill_date ASC";
			}
			else {
				
				$suspense_party_query = "SELECT party_id, party_type, SUM(credit) as credit, SUM(debit) as debit FROM ".$GLOBALS['payment_table']." WHERE party_type = 'Suspense Party' AND deleted = '0' GROUP BY party_id";
				
				$select_query = "SELECT party_id, party_type, credit, debit FROM ((".$suspense_party_query.")) as g";
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords('', $select_query);
			}
			return $list;
		}

		public function getSuspensePartyOpeningBalance($from_date, $to_date, $suspense_party_id) {
			$select_query = ""; $list = array(); $party_where = ""; $where = ""; $opening_query = ""; $balance_query = "";
			$party_type = "";
			if(!empty($suspense_party_id)) {
				$party_id = $suspense_party_id;
				$party_type = "Suspense Party";
			}
			if(!empty($party_id)) {
				if(!empty($party_where)) {
					$party_where = $party_where." party_id = '".$party_id."' AND ";
				}
				else {
					$party_where = " party_id = '".$party_id."' AND ";
				}
			}
			if(!empty($party_id)) {
				if(!empty($from_date) && $from_date != "0000-00-00") {
					$from_date = date('Y-m-d', strtotime($from_date));
					if(!empty($where)) {
						$where = $where." DATE(bill_date) < '".$from_date."' AND ";
					}
					else {
						$where = " DATE(bill_date) < '".$from_date."' AND ";
					}
				}
				if(!empty($to_date) && $to_date != "0000-00-00") {
					$to_date = date('Y-m-d', strtotime($to_date));
					if(!empty($where)) {
						$where = $where." DATE(bill_date) < '".$to_date."' AND ";
					}
					else {
						$where = " DATE(bill_date) < '".$to_date."' AND ";
					}
				}
				$opening_query = "SELECT SUM(credit) as opening_credit, SUM(debit) as opening_debit FROM ".$GLOBALS['payment_table']." WHERE ".$party_where." bill_type = 'Opening Balance' AND deleted = '0'";
				$balance_query = "SELECT SUM(credit) as opening_credit, SUM(debit) as opening_debit FROM ".$GLOBALS['payment_table']." WHERE ".$party_where." ".$where." bill_type != 'Opening Balance' AND deleted = '0' ORDER BY bill_date ASC";
				 $select_query = "SELECT SUM(opening_credit) as opening_credit, SUM(opening_debit) as opening_debit FROM ((".$opening_query.") UNION ALL (".$balance_query.")) as g";
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords('', $select_query);
			}
			return $list;
		}         

		public function getPaymentPartyList($party_type,$bill_type) {
			$list = array(); $select_query = ""; $where = ""; 
		
			if($bill_type == 1) {
				$bill_type = "Voucher";
			}
			if($bill_type == 2) {
				$bill_type = "Receipt";
			}
			if($bill_type == 3) {
				$bill_type = "Expense";
			}
			if($party_type == 1) {
				$party_type = "Purchase Party";
			}
			if($party_type == 2) {
				$party_type = "Sales Party";
			}
			if($party_type == 3) {
				$party_type = "Both Party";
			}
			if(!empty($bill_type)){
				if(!empty($where)) {
					$where .= " bill_type = '".$bill_type."' AND";
				} else {
					$where = " bill_type = '".$bill_type."' AND";
				}
			}
			if(!empty($party_type)){
				if(!empty($where)) {
					$where .= " party_type = '".$party_type."' AND";
				} else {
					$where = " party_type = '".$party_type."' AND";
				}
			}
	
			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$GLOBALS['payment_table']."  WHERE ".$where." deleted = '0' GROUP BY party_id ORDER BY created_date_time ASC ";
			} else {
				$select_query = "SELECT * FROM ".$GLOBALS['payment_table']."  WHERE deleted = '0' GROUP BY party_id ORDER BY created_date_time ASC";
			}

			if(!empty($select_query)) {
				$list = $this->getQueryRecords('', $select_query);
			}
			return $list;
		}

		public function getPaymentReportList($from_date,$to_date,$filter_bill_type,$filter_party_type,$filter_party_id,$payment_mode_id,$bank_id,$filter_category_id){
            $reports = array();
            $where ="";
            if(!empty($from_date)) {
                $from_date = date("Y-m-d", strtotime($from_date));
                if(!empty($where)) {
                    $where = $where." AND bill_date >= '".$from_date."'";
                } else {
                    $where = "bill_date >= '".$from_date."'";
                }
            }
            if(!empty($to_date)) {
                $to_date = date("Y-m-d", strtotime($to_date));
                if(!empty($where)) {
                    $where = $where." AND bill_date <= '".$to_date."'";
                } else {
                    $where = "bill_date <= '".$to_date."' AND";
                }
            }
            if(!empty($filter_party_type)){ 
                if($filter_party_type == 1) {
                    $filter_party_type = "Purchase Party";
                }
                if($filter_party_type == 2) {
                    $filter_party_type = "Sales Party";
                }
                if($filter_party_type == 3) {
                    $filter_party_type = "Both Party";
                }
                if(!empty($where)) {
                    $where = $where." AND party_type = '".$filter_party_type."' ";
                } else {
                    $where = "party_type = '".$filter_party_type."'";
                }
            }
            if(!empty($filter_party_id)){ 
                if(!empty($where)) {
                    $where = $where." AND party_id = '".$filter_party_id."' ";
                } else {
                    $where = "party_id = '".$filter_party_id."'";
                }
            }

            if(!empty($filter_category_id)){ 
                if(!empty($where)) {
                    $where = $where." AND party_id = '".$filter_category_id."' ";
                } else {
                    $where = "party_id = '".$filter_category_id."'";
                }
            }

            if(!empty($bank_id)){ 
                if(!empty($where)) {
                    $where = $where." AND bank_id = '".$bank_id."' ";
                } else {
                    $where = "bank_id = '".$bank_id."'";
                }
            }

            if(!empty($payment_mode_id)){ 
                if(!empty($where)) {
                    $where = $where." AND payment_mode_id = '".$payment_mode_id."' ";
                } else {
                    $where = "payment_mode_id = '".$payment_mode_id."'";
                }
            }

            if($filter_bill_type == 1){
                $select_query = "SELECT * FROM ".$GLOBALS['payment_table']." WHERE ".$where . (!empty($where) ? 'AND ' : '' )." bill_type = 'Voucher' AND deleted = '0' ORDER BY bill_date ASC";    
            } else if($filter_bill_type == 2){
                $select_query = "SELECT * FROM ".$GLOBALS['payment_table']." WHERE ".$where . (!empty($where) ? 'AND ' : '' )." bill_type = 'Receipt' AND deleted = '0' ORDER BY bill_date ASC";    
            } else if($filter_bill_type == 3){
                $select_query = "SELECT * FROM ".$GLOBALS['payment_table']." WHERE ".$where . (!empty($where) ? 'AND ' : '' )." bill_type = 'Expense' AND deleted = '0' ORDER BY bill_date ASC";    
            } else {
                $select_query = "SELECT * FROM ".$GLOBALS['payment_table']." WHERE ".$where . (!empty($where) ? 'AND ' : '' )." bill_number != '".$GLOBALS['null_value']."' AND bill_type IN ('voucher', 'expense', 'receipt')  AND deleted = '0' ORDER BY bill_date ASC";
            }
            // echo $select_query;
            $reports = $this->getQueryRecords('', $select_query);

            return $reports;
        }

		public function getPurchaseTaxReport($filter_party_id,$from_date, $to_date) {
			$list = array(); $select_query = ""; $where = "";
			if(!empty($filter_party_id)) {
				if(!empty($where)) {
					$where = $where." party_id = '".$filter_party_id."' AND ";
				} else {
					$where = "party_id = '".$filter_party_id."' AND ";
				}
			}

			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." purchase_entry_date >= '".$from_date."' AND"; 
				} else {
					$where = "purchase_entry_date >= '".$from_date."' AND ";
				}
			}

			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." purchase_entry_date <= '".$to_date."' AND "; 	
				} else {
					$where = "purchase_entry_date <= '".$to_date."' AND ";
				}
			}
			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$GLOBALS['purchase_entry_table']." WHERE ".$where."  deleted = '0'  AND gst_option = '1' ORDER BY id DESC";	
			} else {
				$select_query = "SELECT * FROM ".$GLOBALS['purchase_entry_table']." WHERE deleted = '0' AND gst_option ='1' ORDER BY id DESC";	
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['purchase_entry_table'], $select_query);
			}
			return $list;
		}		

		public function getStockProductList($product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id) {
			$select_query = ""; $list = array(); $where = "";
			// echo $product_type,"<=<br>",$material_type,"<=<br>",$product_id,"<=<br>",$gsm_id,"<=<br>",$brand_id,"<=<br>",$godown_id,"<=<br>",$reel_id;
			if(!empty($product_type))
			{
				if(!empty($where))
				{
					$where .="product_type = '".$product_type."' AND "; 
				}
				else
				{
					$where = "product_type = '".$product_type."' AND ";
				}
			}
			if(!empty($material_type))
			{
				if(!empty($where))
				{
					$where .="material_type = '".$material_type."' AND "; 
				}
				else
				{
					$where = "material_type = '".$material_type."' AND ";
				}
			}
			if(!empty($product_id))
			{
				if(!empty($where))
				{
					$where .="product_id = '".$product_id."' AND "; 
				}
				else
				{
					$where = "product_id = '".$product_id."' AND ";
				}
			}
			if(!empty($gsm_id))
			{
				if(!empty($where))
				{
					$where .="gsm_id = '".$gsm_id."' AND "; 
				}
				else
				{
					$where = "gsm_id = '".$gsm_id."' AND ";
				}
			}
			if(!empty($brand_id))
			{
				if(!empty($where))
				{
					$where .="brand_id = '".$brand_id."' AND "; 
				}
				else
				{
					$where = "brand_id = '".$brand_id."' AND ";
				}
			}

			if(!empty($godown_id))
			{
				if(!empty($where))
				{
					$where .="godown_id = '".$godown_id."' AND "; 
				}
				else
				{
					$where = "godown_id = '".$godown_id."' AND ";
				}
			}
			if(!empty($reel_id))
			{
				if(!empty($where))
				{
					$where .="reel_id = '".$reel_id."' AND "; 
				}
				else
				{
					$where = "reel_id = '".$reel_id."' AND ";
				}
			}

			if(!empty($where)) {
				$select_query = "SELECT DISTINCT product_id, brand_id, material_type, product_type FROM ".$GLOBALS['stock_table']." WHERE ".$where."  deleted = '0'  ORDER BY id ASC";    
			}
			else{
				$select_query = "SELECT DISTINCT product_id, brand_id, material_type, product_type FROM ".$GLOBALS['stock_table']." WHERE  deleted = '0' ORDER BY id ASC";
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
			}
			// echo $select_query;
			return $list;
		}
		public function getStockReportList($from_date,$to_date,$product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$parent_reel) {
			$select_query = ""; $list = array(); $where = "";$groupby="";

			
			if(!empty($product_type))
			{
				if(!empty($where))
				{
					$where .="product_type = '".$product_type."' AND "; 
				}
				else
				{
					$where = "product_type = '".$product_type."' AND ";
				}
			}
			if(!empty($material_type))
			{
				if(!empty($where))
				{
					$where .="material_type = '".$material_type."' AND "; 
				}
				else
				{
					$where = "material_type = '".$material_type."' AND ";
				}
			}
			
			if(!empty($gsm_id))
			{
				if(!empty($where))
				{
					$where .="gsm_id = '".$gsm_id."' AND "; 
				}
				else
				{
					$where = "gsm_id = '".$gsm_id."' AND ";
				}
			}
			if(!empty($brand_id))
			{
				if(!empty($where))
				{
					$where .="brand_id = '".$brand_id."' AND "; 
				}
				else
				{
					$where = "brand_id = '".$brand_id."' AND ";
				}
			}

			if(!empty($godown_id))
			{
				if(!empty($where))
				{
					$where .="godown_id = '".$godown_id."' AND "; 
				}
				else
				{
					$where = "godown_id = '".$godown_id."' AND ";
				}
			}
			if(!empty($reel_id))
			{
				if(!empty($where))
				{
					$where .="reel_id = '".$reel_id."' AND "; 
				}
				else
				{
					$where = "reel_id = '".$reel_id."' AND ";
				}
			}
			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." stock_date >= '".$from_date."'  AND";
				}
				else {
					$where = "stock_date >= '".$from_date."'  AND";
				}
			}

			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where."  stock_date <= '".$to_date."' AND";
				}
				else {
					$where = "stock_date <= '".$to_date."' AND";
				}
			}
			
			if(!empty($product_id)) {
				if(!empty($where)) {
					$where = $where." product_id = '".$product_id."' AND ";
				}
				else {
					$where = "product_id = '".$product_id."' AND ";
				}
			}
			if(!empty($party_id)) {
				if(!empty($where)) {
					$where = $where." party_id = '".$party_id."' AND ";
				}
				else {
					$where = "party_id = '".$party_id."' AND ";
				}
			}

			if(empty($parent_reel) && $product_type == '1') {
				$material_type = $this->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'material_type');
				if($material_type == '1') {
					if(!empty($groupby)) {
						$groupby = $groupby." group by reel_no ";
					}
					else {
						$groupby = "group by reel_no ";
					}
				}
			} else {
				if($product_type == '1') {
					if(!empty($where)) {
						$where = $where." (reel_no ='".$parent_reel."') AND";
					}
					else {
						$where = "(reel_no ='".$parent_reel."') AND";
					}
				}
			}
			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE ".$where."  deleted = '0' ".$groupby." ORDER BY id ASC";	
			}
			else{
				$select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE deleted = '0' ".$groupby." ORDER BY id ASC";
			}
			// echo $select_query;
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
			}
			return $list;
		}
		public function getSalesProductList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date) {
			$select_query = ""; $list = array(); $where = "";

			if(!empty($category_id)) {
				$where = "category_id = '".$category_id."'";
			}
            
			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where . " AND stock_date >= '" . $from_date . "'";
				} else {
					$where = "stock_date >= '" . $from_date . "'";
				}
			}
		    
			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where . " AND stock_date <= '" . $to_date . "'";
				} else {
					$where = "stock_date <= '" . $to_date . "'";
				}
			}
			if(!empty($product_id)) {
				if(!empty($where)) {
					$where = $where." AND product_id = '".$product_id."'";
				}
				else {
					$where = "product_id = '".$product_id."'";
				}
			}
			if(!empty($brand_id)) {
				if(!empty($where)) {
					$where = $where." AND brand_id = '".$brand_id."'";
				}
				else {
					$where = "brand_id = '".$brand_id."'";
				}
			}
			if(!empty($godown_id)) {
				if(!empty($where)) {
					$where = $where." AND godown_id = '".$godown_id."'";
				}
				else {
					$where = "godown_id = '".$godown_id."'";
				}
			}
			if(!empty($reel_id)) {
				if(!empty($where)) {
					$where = $where." AND reel_id = '".$reel_id."'";
				}
				else {
					$where = "reel_id = '".$reel_id."'";
				}
			}

			if(!empty($where)) {
				$select_query = "SELECT DISTINCT product_id FROM ".$GLOBALS['stock_table']." WHERE ".$where." AND product_type ='2' AND deleted = '0' ORDER BY id ASC";    
			}
			else{
				$select_query = "SELECT DISTINCT product_id FROM ".$GLOBALS['stock_table']." WHERE  product_type ='2' AND deleted = '0' ORDER BY id ASC";
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
			}
			return $list;
		}
		public function getProductwiseSalesStockReportList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date) {
			$select_query = ""; $list = array(); $where = "";

			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." AND stock_date >= '".$from_date."'";
				}
				else {
					$where = "stock_date >= '".$from_date."'";
				}
			}

			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." AND stock_date <= '".$to_date."'";
				}
				else {
					$where = "stock_date <= '".$to_date."'";
				}
			}
			if(!empty($product_id)) {
				if(!empty($where)) {
					$where = $where." AND product_id = '".$product_id."'";
				}
				else {
					$where = "product_id = '".$product_id."'";
				}
			}
			if(!empty($gsm_id)) {
				if(!empty($where)) {
					$where = $where." AND gsm_id = '".$gsm_id."'";
				}
				else {
					$where = "gsm_id = '".$gsm_id."'";
				}
			}
			
			if(!empty($brand_id)) {
				if(!empty($where)) {
					$where = $where." AND brand_id = '".$brand_id."'";
				}
				else {
					$where = "brand_id = '".$brand_id."'";
				}
			}
			if(!empty($godown_id)) {
				if(!empty($where)) {
					$where = $where." AND godown_id = '".$godown_id."'";
				}
				else {
					$where = "godown_id = '".$godown_id."'";
				}
			}
			if(!empty($reel_id)) {
				if(!empty($where)) {
					$where = $where." AND reel_id = '".$reel_id."'";
				}
				else {
					$where = "reel_id = '".$reel_id."'";
				}
			}
			
			if(!empty($party_id)) {
				if(!empty($where)) {
					$where = $where." AND party_id = '".$party_id."'";
				}
				else {
					$where = "party_id = '".$party_id."'";
				}
			}
			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE ".$where." AND  deleted = '0' ORDER BY id ASC";	
			}
			else{
				$select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE deleted = '0' ORDER BY id ASC";
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
			}
			return $list;
		}
		public function getSalesProductOutwardQty($product_id,$category_id) {
			$where = ""; $select_query = ""; $list = array(); $quantity = 0;

			
			if(!empty($product_id)) {
				$where = " product_id = '".$product_id."' AND ";
			}
			if(!empty($category_id)) {
				if(!empty($where)) {
					$where = $where." category_id = '".$category_id."' AND ";
				}
				else {
					$where = " category_id = '".$category_id."' AND ";
				}
			}
			if(!empty($where)) {
				$select_query = "SELECT SUM(outward_unit) as quantity FROM ".$GLOBALS['stock_table']." WHERE ".$where." product_type = '2' AND deleted = '0'";
				$list = $this->getQueryRecords('', $select_query);
			}
			else {
				$select_query = "SELECT SUM(outward_unit) as quantity FROM ".$GLOBALS['stock_table']." WHERE AND product_type = '2'  AND deleted = '0'";
				$list = $this->getQueryRecords('', $select_query);
			}
			// echo $select_query;
			if(!empty($list)) {
				foreach($list as $data) {
					if(!empty($data['quantity']) && $data['quantity'] != $GLOBALS['null_value']) {
						$quantity = $data['quantity'];
					}
				}
			}
			return $quantity;
		}

		public function getSalesBillReport($bill_company_id,$filter_party_id,$from_date, $to_date,$view_type,$cancel_bill_btn) {
			$list = array(); $select_query = ""; $where = "";

			if(!empty($bill_company_id)) {
				$where = "bill_company_id = '".$bill_company_id."'";
			}

			if(!empty($filter_party_id)) {
				if(!empty($where)) {
					$where = $where." AND party_id = '".$filter_party_id."'";
				}
				else {
					$where = "party_id = '".$filter_party_id."'";
				}
			}
			
			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." AND bill_date >= '".$from_date."'";
				}
				else {
					$where = "bill_date >= '".$from_date."'";
				}
			}
			
			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." AND bill_date <= '".$to_date."'";
				}
				else {
					$where = "bill_date <= '".$to_date."'";
				}
			}

			if(!empty($view_type)) {
				if(!empty($where)) {
					$where = $where." AND type = '".$view_type."'";
				}
				else {
					$where = "type = '".$view_type."'";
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
			
			$select_query = "";
			if(!empty($where)) {
				$select_query = "SELECT bill_id,bill_company_id, bill_number, bill_date, party_id,amount,party_details,cancelled,type
				FROM 
					(
						(
							SELECT 
								et.estimate_id AS bill_id,
								et.bill_company_id AS bill_company_id,
								et.estimate_number AS bill_number,
								et.estimate_date AS bill_date,
								et.party_id,
								et.grand_total AS amount,
								et.party_details,
								et.cancelled,
								'estimate' AS type
							FROM 
								".$GLOBALS['estimate_table']." as et
							WHERE 
							et.deleted = '0'
								
						) 
						UNION ALL 
						(
							SELECT 
								inv.invoice_id AS bill_id,
								inv.bill_company_id AS bill_company_id,
								inv.invoice_number AS bill_number,
								inv.invoice_date AS bill_date,
								inv.party_id,
								inv.grand_total AS amount,
								inv.party_details,
								inv.cancelled,
								'invoice' AS type
							FROM 
								".$GLOBALS['invoice_table']." as inv
							WHERE 
							inv.deleted = '0'

						)UNION ALL 
						(
							SELECT 
								quo.quotation_id AS bill_id,
								quo.bill_company_id AS bill_company_id,
								quo.quotation_number AS bill_number,
								quo.quotation_date AS bill_date,
								quo.party_id,
								quo.grand_total AS amount,
								quo.party_details,
								quo.cancelled,
								'quotation' AS type
							FROM 
								".$GLOBALS['quotation_table']." as quo
							WHERE 
							quo.deleted = '0'

						)
					) AS g WHERE ".$where."  ORDER BY bill_date DESC";

			}
			
			if(!empty($select_query)) {
				$list = $this->getQueryRecords('', $select_query);
			}
			return $list;
		}


		public function PartyList($type){
			$select_query = ""; $list = array();

			if($type == 'Purchase'){
				$select_query = "SELECT * FROM ".$GLOBALS['party_table']." WHERE (party_type ='1' OR party_type='3') AND deleted ='0' ORDER BY id DESC";
			} else if($type == 'Sales'){
				$select_query = "SELECT * FROM ".$GLOBALS['party_table']." WHERE (party_type ='2' OR party_type='3') AND deleted ='0' ORDER BY id DESC";
			} else {
				$select_query ="SELECT * FROM ".$GLOBALS['party_table']." WHERE deleted ='0' ORDER BY id DESC";
			}

			$list = $this->getQueryRecords($GLOBALS['party_table'],$select_query);

			return $list;

		}


		public function getSalesTaxReport($filter_party_id,$from_date, $to_date) {
			$list = array(); $select_query = ""; $where = "";
			if(!empty($filter_party_id)) {
				if(!empty($where)) {
					$where = $where." party_id = '".$filter_party_id."' AND ";
				} else {
					$where = "party_id = '".$filter_party_id."' AND ";
				}
			}

			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." invoice_date >= '".$from_date."' AND"; 
				} else {
					$where = "invoice_date >= '".$from_date."' AND ";
				}
			}

			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." invoice_date <= '".$to_date."' AND "; 	
				} else {
					$where = "invoice_date <= '".$to_date."' AND ";
				}
			}
			
			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$GLOBALS['invoice_table']." WHERE ".$where."  deleted = '0' ORDER BY id DESC";	
			} else {
				$select_query = "SELECT * FROM ".$GLOBALS['invoice_table']." WHERE deleted = '0' ORDER BY id DESC";	
			}

			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['invoice_table'], $select_query);
			}
			return $list;
		}

		public function balance_report($bill_company_id,$party_id,$from_date,$to_date) {
			$con = $this->connect();
			$select_query = ""; $list = array(); $reports = array(); $purchase_query = ""; $voucher_query = ""; $receipt_query = ""; $sales_query = ""; $receipt_where = "";
			$purchase_where = ""; $voucher_where = "";$sales_where = "";
			
			if(!empty($party_id)) {
				if(!empty($from_date))
				{
					$from_date = date("Y-m-d",strtotime($from_date));
					$bill_where = "bill_date >='".$from_date."' AND ";
					
				   
				}
				if(!empty($to_date))
				{
					$to_date = date("Y-m-d",strtotime($to_date));
				
					if(empty($bill_where))
					{
						$bill_where = "bill_date <= '".$to_date."' AND ";
					}
					else
					{
						$bill_where = $bill_where."bill_date <='".$to_date."' AND ";
					}
					
				}
				
					$select_query = "SELECT party_id, party_name, mobile_number, opening_balance, opening_balance_type 
						FROM ".$GLOBALS['party_table']." WHERE party_id = '".$party_id."' AND deleted = '0' AND bill_company_id = '".$bill_company_id."' ";
					$list = $this->getQueryRecords($GLOBALS['party_table'], $select_query);
					if(!empty($list)) {
						foreach($list as $data) {
							if(!empty($data['party_id'])) {
						
								$select_query = "SELECT * FROM ".$GLOBALS['payment_table']." WHERE ".$bill_where." party_id = '".$party_id."' AND deleted = '0' AND bill_company_id = '".$bill_company_id."' ";

								$reports = $this->getQueryRecords($GLOBALS['payment_table'], $select_query);
							}
						}
					}
				
			}
			else if(empty($party_id)) {
				
				if(!empty($from_date))
				{
					$from_date = date("Y-m-d",strtotime($from_date));
				
					$bill_where = "bill_date >='".$from_date."' AND ";
					
				}
				if(!empty($to_date))
				{
					$to_date = date("Y-m-d",strtotime($to_date));
				
					if(empty($bill_where))
					{
						$bill_where = "bill_date <= '".$to_date."' AND ";
					}
					else
					{
						$bill_where = $bill_where."bill_date <='".$to_date."' AND ";
					}
					
				}
	
				   $sales_query = "SELECT 'party' as party_type, sp.party_id as party_id, sp.party_name as party_name, 
					sp.mobile_number as party_mobile_number, sp.opening_balance, sp.opening_balance_type,
				   
					(SELECT SUM(p.credit) FROM ".$GLOBALS['payment_table']." as p 
					WHERE ".$bill_where." p.party_id = sp.party_id  AND p.deleted = '0' AND bill_type != 'Opening Balance' AND bill_company_id = '".$bill_company_id."' GROUP BY p.party_id) as credit,

					(SELECT SUM(p.debit) FROM ".$GLOBALS['payment_table']." as p 
					WHERE ".$bill_where." p.party_id = sp.party_id  AND p.deleted = '0' AND bill_type != 'Opening Balance' AND bill_company_id = '".$bill_company_id."' GROUP BY p.party_id) as debit

					FROM ".$GLOBALS['party_table']." as sp WHERE sp.deleted = '0' AND bill_company_id = '".$bill_company_id."' ";
					$select_query = "SELECT party_type, party_id, party_name, party_mobile_number, opening_balance, opening_balance_type, 
									credit, debit FROM ( (".$sales_query.") ) as g";
				
				if(!empty($select_query)) {
					$list = $this->getQueryRecords('',$select_query);
					if(!empty($list)) {
						foreach($list as $data) {
							if(!empty($data['party_type']) && !empty($data['party_id'])) {
								$total_credit = 0; $total_debit = 0; $balance = 0;
								if(!empty($data['opening_balance']) && (!empty($data['opening_balance_type']) && $data['opening_balance_type'] == 'Credit') ) {
									$total_credit = $total_credit + $data['opening_balance'];
								}
								if(!empty($data['opening_balance']) && (!empty($data['opening_balance_type']) && $data['opening_balance_type'] == 'Debit') ) {
									$total_debit = $total_debit + $data['opening_balance'];
								}
								if(!empty($data['credit'])) {
									$total_credit = $total_credit + $data['credit'];
								}
								if(!empty($data['debit'])) {
									$total_debit = $total_debit + $data['debit'];
								}
								
								if(!empty($total_credit)) {
									$balance = $balance + $total_credit;
								}
								if(!empty($total_debit)) {
									$balance = $balance - $total_debit;
								}
								if(!empty($balance)) {
									$reports[] = array('party_type' => $data['party_type'], 'party_id' => $data['party_id'], 'party_name' => $data['party_name'], 'party_mobile_number' => $data['party_mobile_number'], "balance" => $balance,"credit"=>$data['credit'], "debit"=>$data['debit'],"opening_balance"=>$data['opening_balance'], "opening_balance_type"=>$data['opening_balance_type']);
								}
							}
						}
					}
				}
			}
			else {
				if(!empty($from_date))
				{
					$from_date = date("Y-m-d",strtotime($from_date));
			
					$bill_where = "p.bill_date >='".$from_date."' AND ";
					
				}
				if(!empty($to_date))
				{
					$to_date = date("Y-m-d",strtotime($to_date));
				
				  
					if(empty($bill_where))
					{
						$bill_where = "p.bill_date <= '".$to_date."' AND ";
					}
					else
					{
						$bill_where = $bill_where."p.bill_date <='".$to_date."' AND ";
					}
					
				}
			   
			    $party_query = "SELECT 'party' as party_type, sp.party_id as party_id, sp.party_name as party_name, 
					sp.mobile_number as party_mobile_number, sp.opening_balance, sp.opening_balance_type,
	
					(SELECT SUM(p.credit) FROM ".$GLOBALS['payment_table']." as p 
					WHERE ".$bill_where." p.party_id = sp.party_id  AND p.deleted = '0' AND bill_company_id = '".$bill_company_id."' GROUP BY p.party_id) as credit,

					(SELECT SUM(p.debit) FROM ".$GLOBALS['payment_table']." as p 
					WHERE ".$bill_where." p.party_id = sp.party_id  AND p.deleted = '0' AND bill_company_id = '".$bill_company_id."' GROUP BY p.party_id) as debit
	
					FROM ".$GLOBALS['party_table']." as sp WHERE sp.deleted = '0' AND bill_company_id = '".$bill_company_id."' ";
	
				$select_query = "SELECT party_type, party_id, party_name, party_mobile_number, opening_balance, opening_balance_type, 
										 credit,debit FROM ((".$party_query.") ) as g";
	
				if(!empty($select_query)) {
					$list = $this->getQueryRecords('',$select_query);
					if(!empty($list)) {
						foreach($list as $data) {
							
							if(!empty($data['party_type']) && !empty($data['party_id'])) {
								$total_credit = 0; $total_debit = 0; $balance = 0;
								if(!empty($data['opening_balance']) && (!empty($data['opening_balance_type']) && $data['opening_balance_type'] == 'Credit') ) {
									$total_credit = $total_credit + $data['opening_balance'];
								}
								if(!empty($data['opening_balance']) && (!empty($data['opening_balance_type']) && $data['opening_balance_type'] == 'Debit') ) {
									$total_debit = $total_debit + $data['opening_balance'];
								}
	
								if(!empty($data['credit'])) {
									$total_credit = $total_credit + $data['credit'];
								}
								if(!empty($data['debit'])) {
									$total_debit = $total_debit + $data['debit'];
								}
								if(!empty($total_credit)) {
									$balance = $balance + $total_credit;
								}
								if(!empty($total_debit)) {
									$balance = $balance - $total_debit;
								}
								if(!empty($balance)) {
									$reports[] = array('party_type' => $data['party_type'], 'party_id' => $data['party_id'], 'party_name' => $data['party_name'], 'party_mobile_number' => $data['party_mobile_number'], "balance" => $balance,"credit"=>$data['credit'],"debit"=>$data['debit'],"opening_balance"=>$data['opening_balance'], "opening_balance_type"=>$data['opening_balance_type']);
								}
							}
						}
					}
				}
			}
			return $reports;
		}
		public function getOpeningBalance($party_id,$from_date,$to_date,$bill_company_id){
			$bill_where = "";
			if(!empty($to_date))
			{
				$bill_where = "bill_date < '".date("Y-m-d",strtotime($from_date))."' AND";
				
			}
			
			if(!empty($party_id))
			{
				$party_where = "sp.party_id = '".$party_id."' AND";
			}
			
			$party_query = "SELECT 'party' as party_type, sp.party_id as party_id, sp.party_name as party_name, 
					sp.mobile_number as party_mobile_number, sp.opening_balance, sp.opening_balance_type,
					(SELECT SUM(p.credit) FROM ".$GLOBALS['payment_table']." as p 
					WHERE ".$bill_where." p.party_id = sp.party_id  AND p.deleted = '0' AND p.bill_company_id = '".$bill_company_id."'  GROUP BY p.party_id) as credit,

					(SELECT SUM(p.debit) FROM ".$GLOBALS['payment_table']." as p 
					WHERE ".$bill_where." p.party_id = sp.party_id  AND p.deleted = '0' AND p.bill_company_id = '".$bill_company_id."'  GROUP BY p.party_id) as debit

					FROM ".$GLOBALS['party_table']." as sp WHERE ".$party_where." sp.deleted = '0' AND bill_company_id = '".$bill_company_id."'  ";
	
				$select_query = "SELECT party_type, party_id, party_name, party_mobile_number, opening_balance, opening_balance_type, 
										 credit, debit FROM (  (".$party_query.") ) as g";
	
				if(!empty($select_query)) {
					$list = $this->getQueryRecords('',$select_query);
					if(!empty($list)) {
						foreach($list as $data) {
							if(!empty($data['party_type']) && !empty($data['party_id'])) {
								$total_credit = 0; $total_debit = 0; $balance = 0;
								if(!empty($data['opening_balance']) && (!empty($data['opening_balance_type']) && $data['opening_balance_type'] == 1) ) {
									$total_credit = $total_credit + $data['opening_balance'];
								}
								if(!empty($data['opening_balance']) && (!empty($data['opening_balance_type']) && $data['opening_balance_type'] == 2) ) {
									$total_debit = $total_debit + $data['opening_balance'];
								}
	
								if(!empty($data['credit'])) {
									$total_credit = $total_credit + $data['credit'];
								}
								if(!empty($data['debit'])) {
									$total_debit = $total_debit + $data['debit'];
								}

								if(!empty($total_credit)) {
									$balance = $balance + $total_credit;
								}
								if(!empty($total_debit)) {
									$balance = $balance - $total_debit;
								}
								if(!empty($balance)) {
									$reports[] = array('party_type' => $data['party_type'], 'party_id' => $data['party_id'], 'party_name' => $data['party_name'], 'party_mobile_number' => $data['party_mobile_number'], "balance" => $balance,"credit"=>$data['credit'],"debit"=>$data['debit'],"opening_balance"=>$data['opening_balance'], "opening_balance_type"=>$data['opening_balance_type']);
								}
							}
						}
					}
				}
			return $list;
		}
		public function getDayBookReportList($from_date,$to_date,$party_id,$payment_mode_id,$bill_type) {
			$con = $this->connect();
				
				$stock_report_list = array(); $where = "";

				if(!empty($from_date)) {
					$from_date = date("Y-m-d", strtotime($from_date));
					if(!empty($where)) {
						$where = $where . " AND bill_date >= '" . $from_date . "'";
					} else {
						$where = "bill_date >= '" . $from_date . "'";
					}
				}

				if(!empty($to_date)) {
					$to_date = date("Y-m-d", strtotime($to_date));
					if(!empty($where)) {
						$where = $where . " AND bill_date <= '" . $to_date . "'";
					} else {
						$where = "bill_date <= '" . $to_date . "'";
					}
				}

				if(!empty($party_id)) {
					if(!empty($where)) {
						$where = $where . " AND party_id = '" . $party_id . "'";
					} else {
						$where = "party_id = '" . $party_id . "'";
					}
				}
				
				if(!empty($payment_mode_id)){
					if(!empty($where)){
						$where .= "AND FIND_IN_SET('" . $payment_mode_id . "' ,payment_mode_id) ";
					} else{
						$where = "FIND_IN_SET('" . $payment_mode_id . "' ,payment_mode_id) ";
					}
				}
				
				$select_query = "";
				if($bill_type == 'voucher'){
					$select_query = "SELECT bill_id,bill_number, bill_date,party_id, party_name,payment_amount,amount, payment_type, type,payment_mode_id,bank_id,category_id FROM (
					(SELECT vo.voucher_id as bill_id,vo.voucher_number as bill_number, vo.voucher_date as bill_date,vo.party_id as party_id, party_name as party_name,vo.amount as payment_amount, vo.total_amount as amount, payment_mode_name as payment_type, 'Voucher' as type,vo.payment_mode_id as payment_mode_id,vo.bank_id as bank_id,'' as category_id FROM " . $GLOBALS['voucher_table'] . " as vo WHERE vo.deleted = '0' ORDER BY vo.created_date_time ASC)
					) as g where " . $where . " ORDER BY bill_date DESC";
				} elseif($bill_type == 'receipt'){
					$select_query = "SELECT bill_id,bill_number, bill_date,party_id, party_name,payment_amount,amount, payment_type, type,payment_mode_id,bank_id,category_id FROM (

					(SELECT re.receipt_id as bill_id,re.receipt_number as bill_number, re.receipt_date as bill_date,re.party_id as party_id, party_name as party_name,re.amount as payment_amount, re.total_amount as amount, payment_mode_name as payment_type,  'Receipt' as type,re.payment_mode_id as payment_mode_id,re.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['receipt_table'] . " as re WHERE re.deleted = '0' ORDER BY re.created_date_time ASC)) 
					as g where ".$where." ORDER BY bill_date DESC";
				}
				elseif($bill_type == 'suspense_voucher'){
					$select_query = "SELECT bill_id,bill_number, bill_date,party_id, party_name,payment_amount,amount, payment_type, type,payment_mode_id,bank_id,category_id FROM (

					(SELECT sv.suspense_voucher_id as bill_id,sv.suspense_voucher_number as bill_number, sv.suspense_voucher_date as bill_date,sv.suspense_party_id as party_id, suspense_party_name as party_name,sv.amount as payment_amount, sv.total_amount as amount, payment_mode_name as payment_type,  'Suspense Voucher' as type,sv.payment_mode_id as payment_mode_id,sv.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['suspense_voucher_table'] . " as sv WHERE sv.deleted = '0' ORDER BY sv.created_date_time ASC)) 
					as g where ".$where." ORDER BY bill_date DESC";
				}
				elseif($bill_type == 'suspense_receipt'){
					$select_query = "SELECT bill_id,bill_number, bill_date,party_id, party_name,payment_amount,amount, payment_type, type,payment_mode_id,bank_id,category_id FROM (

					(SELECT sr.suspense_receipt_id as bill_id,sr.suspense_receipt_number as bill_number, sr.suspense_receipt_date as bill_date,sr.suspense_party_id as party_id, suspense_party_name as party_name,sr.amount as payment_amount, sr.total_amount as amount, payment_mode_name as payment_type,  'Suspense Receipt' as type,sr.payment_mode_id as payment_mode_id,sr.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['suspense_receipt_table'] . " as sr WHERE sr.deleted = '0' ORDER BY sr.created_date_time ASC)) 
					as g where ".$where." ORDER BY bill_date DESC";
				}  elseif($bill_type == 'expense'){
					$select_query = "SELECT bill_id,bill_number, bill_date,party_id, party_name,payment_amount,amount, payment_type, type,payment_mode_id,bank_id,category_id FROM (
				
					(SELECT py.expense_id as bill_id,py.expense_number as bill_number, (py.expense_date) as bill_date, '' as party_id, '' as party_name,py.amount as payment_amount, py.total_amount as amount,payment_mode_name as payment_type,  'Expense' as type,py.payment_mode_id as payment_mode_id,py.bank_id as bank_id,py.expense_category_id as category_id  FROM " . $GLOBALS['expense_table'] . " as py WHERE py.deleted = '0'  ORDER BY py.id ASC))
					as g where ".$where." ORDER BY bill_date DESC";
				} elseif($bill_type == 'purchase_entry'){
					$select_query = "SELECT bill_id,bill_number, bill_date,party_id, party_name,payment_amount,amount, payment_type, type,payment_mode_id,bank_id,category_id FROM (

					(SELECT pb.purchase_entry_id as bill_id,pb.purchase_entry_number as bill_number, (pb.purchase_entry_date) as bill_date,pb.party_id as party_id, pb.party_name_mobile_city as party_name,'' as payment_amount, pb.total_amount as amount,'' as payment_type,  'Purchase Entry' as type,'' as payment_mode_id,'' as bank_id,'' as category_id  FROM " . $GLOBALS['purchase_entry_table'] . " as pb WHERE pb.deleted = '0' AND pb.cancelled = '0' ORDER BY pb.id ASC))
					as g where ".$where." ORDER BY bill_date DESC";

				} elseif($bill_type == 'invoice'){
					$select_query = "SELECT bill_id,bill_number, bill_date,party_id, party_name,payment_amount,amount, payment_type, type,payment_mode_id,bank_id,category_id FROM (

					(SELECT sb.invoice_id as bill_id,sb.invoice_number as bill_number, (sb.invoice_date) as bill_date,sb.party_id as party_id, '' as party_name,'' as payment_amount, sb.grand_total as amount,'' as payment_type,  'Invoice' as type,'' as payment_mode_id,'' as bank_id,'' as category_id  FROM " . $GLOBALS['invoice_table'] . " as sb WHERE sb.deleted = '0' AND sb.cancelled = '0' ORDER BY sb.id ASC))
					as g where ".$where." ORDER BY bill_date DESC";

				} elseif(!empty($where)) {
					$select_query = "SELECT bill_id,bill_number, bill_date,party_id, party_name,payment_amount,amount, payment_type, type,payment_mode_id,bank_id,category_id FROM (
					(SELECT vo.voucher_id as bill_id,vo.voucher_number as bill_number, vo.voucher_date as bill_date,vo.party_id as party_id, party_name as party_name,vo.amount as payment_amount, vo.total_amount as amount, payment_mode_name as payment_type, 'Voucher' as type,vo.payment_mode_id as payment_mode_id,vo.bank_id as bank_id,'' as category_id FROM " . $GLOBALS['voucher_table'] . " as vo WHERE vo.deleted = '0' ORDER BY vo.created_date_time ASC) UNION ALL 

					(SELECT re.receipt_id as bill_id,re.receipt_number as bill_number, re.receipt_date as bill_date,re.party_id as party_id, party_name as party_name,re.amount as payment_amount, re.total_amount as amount, payment_mode_name as payment_type,  'Receipt' as type,re.payment_mode_id as payment_mode_id,re.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['receipt_table'] . " as re WHERE re.deleted = '0' ORDER BY re.created_date_time ASC) UNION ALL 

					
					(SELECT sv.suspense_voucher_id as bill_id,sv.suspense_voucher_number as bill_number, sv.suspense_voucher_date as bill_date,sv.suspense_party_id as party_id, suspense_party_name as party_name,sv.amount as payment_amount, sv.total_amount as amount, payment_mode_name as payment_type,  'Suspense Voucher' as type,sv.payment_mode_id as payment_mode_id,sv.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['suspense_voucher_table'] . " as sv WHERE sv.deleted = '0' ORDER BY sv.created_date_time ASC) UNION ALL 

					(SELECT sr.suspense_receipt_id as bill_id,sr.suspense_receipt_number as bill_number, sr.suspense_receipt_date as bill_date,sr.suspense_party_id as party_id, suspense_party_name as party_name,sr.amount as payment_amount, sr.total_amount as amount, payment_mode_name as payment_type,  'Suspense Receipt' as type,sr.payment_mode_id as payment_mode_id,sr.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['suspense_receipt_table'] . " as sr WHERE sr.deleted = '0' ORDER BY sr.created_date_time ASC) UNION ALL 
					
					(SELECT py.expense_id as bill_id,py.expense_number as bill_number, (py.expense_date) as bill_date, '' as party_id, '' as party_name,py.amount as payment_amount, py.total_amount as amount,payment_mode_name as payment_type,  'Expense' as type,py.payment_mode_id as payment_mode_id,py.bank_id as bank_id,py.expense_category_id as category_id  FROM " . $GLOBALS['expense_table'] . " as py WHERE py.deleted = '0'  ORDER BY py.id ASC) 
					UNION ALL 
					(SELECT pb.purchase_entry_id as bill_id,pb.purchase_entry_number as bill_number, (pb.purchase_entry_date) as bill_date,pb.party_id as party_id, pb.party_name_mobile_city as party_name,'' as payment_amount, pb.total_amount as amount,'' as payment_type,  'Purchase Entry' as type,'' as payment_mode_id,'' as bank_id,'' as category_id  FROM " . $GLOBALS['purchase_entry_table'] . " as pb WHERE pb.deleted = '0' AND pb.cancelled = '0' ORDER BY pb.id ASC)
					UNION ALL
					(SELECT sb.invoice_id as bill_id,sb.invoice_number as bill_number, (sb.invoice_date) as bill_date,sb.party_id as party_id, '' as party_name,'' as payment_amount, sb.grand_total as amount,'' as payment_type,  'Invoice' as type,'' as payment_mode_id,'' as bank_id,'' as category_id  FROM " . $GLOBALS['invoice_table'] . " as sb WHERE sb.deleted = '0' AND sb.cancelled = '0' ORDER BY sb.id ASC) 
					) as g where " . $where . " ORDER BY bill_date DESC";
				} else {
					$select_query = "SELECT bill_id,bill_number, bill_date,party_id, party_name,payment_amount, amount, payment_type, type,payment_mode_id,bank_id,category_id  FROM ((SELECT vo.voucher_id as bill_id,vo.voucher_number as bill_number, vo.voucher_date as bill_date,vo.party_id as party_id, party_name as party_name,vo.amount as payment_amount, vo.total_amount as amount, payment_mode_name as payment_type, 'Voucher' as type,vo.payment_mode_id as payment_mode_id,vo.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['voucher_table'] . " as vo WHERE vo.deleted = '0' ORDER BY vo.created_date_time ASC) UNION ALL
					 (SELECT re.receipt_id as bill_id,re.receipt_number as bill_number, re.receipt_date as bill_date,re.party_id as party_id, party_name as party_name,re.amount as payment_amount, re.total_amount as amount, payment_mode_name as payment_type,  'Receipt' as type,re.payment_mode_id as payment_mode_id,re.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['receipt_table'] . " as re WHERE re.deleted = '0' ORDER BY re.created_date_time ASC) UNION ALL

					(SELECT sv.suspense_voucher_id as bill_id,sv.suspense_voucher_number as bill_number, sv.suspense_voucher_date as bill_date,sv.suspense_party_id as party_id, suspense_party_name as party_name,sv.amount as payment_amount, sv.total_amount as amount, payment_mode_name as payment_type, 'Suspense Voucher' as type,sv.payment_mode_id as payment_mode_id,sv.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['suspense_voucher_table'] . " as sv WHERE sv.deleted = '0' ORDER BY sv.created_date_time ASC) UNION ALL

					(SELECT sr.suspense_receipt_id as bill_id,sr.suspense_receipt_number as bill_number, sr.suspense_receipt_date as bill_date,sr.suspense_party_id as party_id, suspense_party_name as party_name,sr.amount as payment_amount, sr.total_amount as amount, payment_mode_name as payment_type,  'SUspense Receipt' as type,sr.payment_mode_id as payment_mode_id,sr.bank_id as bank_id,'' as category_id  FROM " . $GLOBALS['suspense_receipt_table'] . " as sr WHERE sr.deleted = '0' ORDER BY sr.created_date_time ASC) UNION ALL

					  (SELECT py.expense_id as bill_id,py.expense_number as bill_number, (py.expense_date) as bill_date, '' as party_id, '' as party_name,py.amount as payment_amount, py.total_amount as amount,payment_mode_name as payment_type,  'Expense' as type,py.payment_mode_id as payment_mode_id,py.bank_id as bank_id,py.expense_category_id as category_id  FROM " . $GLOBALS['expense_table'] . " as py WHERE py.deleted = '0'  ORDER BY py.id ASC)
					UNION ALL (SELECT pb.purchase_entry_id as bill_id,pb.purchase_entry_number as bill_number, (pb.purchase_entry_date) as bill_date,pb.party_id as party_id, pb.party_name_mobile_city as party_name,'' as payment_amount, pb.total_amount as amount,'' as payment_type,  'Purchase Entry' as type,'' as payment_mode_id,'' as bank_id,'' as category_id  FROM " . $GLOBALS['purchase_entry_table'] . " as pb WHERE pb.deleted = '0' AND pb.cancelled = '0' ORDER BY pb.id ASC)
					UNION ALL (SELECT sb.invoice_id as bill_id,sb.invoice_number as bill_number, (sb.invoice_date) as bill_date,sb.party_id as party_id, '' as party_name,'' as payment_amount, sb.grand_total as amount,'' as payment_type,  'Invoice' as type,'' as payment_mode_id,'' as bank_id,'' as category_id  FROM " . $GLOBALS['invoice_table'] . " as sb WHERE sb.deleted = '0' AND sb.cancelled = '0' ORDER BY sb.id ASC)
					) as g ORDER BY bill_date DESC";
				}

				if(!empty($select_query)) {
					$list = $this->getQueryRecords('', $select_query);
				}
			return $list;
	   	}

		public function getProductionProductList($product, $from_date, $to_date) {
			$select_query = ""; $list = $product_ids = $quantitys = array();

			if(!empty($product)) {
				if(!empty($where)) {
					$where = $where." s.product_id = '".$product."' AND ";
				} else {
					$where = " s.product_id = '".$product."' AND ";
				}
			}
			if(!empty($from_date) && $from_date != "0000-00-00") {
				$from_date = date('Y-m-d', strtotime($from_date));
				if(!empty($where)) {
					$where = $where." DATE(s.stock_date) >= '".$from_date."' AND ";
				} else {
					$where = " DATE(s.stock_date) >= '".$from_date."' AND ";
				}
			}
			if(!empty($to_date) && $to_date != "0000-00-00") {
				$to_date = date('Y-m-d', strtotime($to_date));
				if(!empty($where)) {
					$where = $where." DATE(s.stock_date) <= '".$to_date."' AND ";
				} else {
					$where = " DATE(s.stock_date) <= '".$to_date."' AND ";
				}
			}

			if(!empty($where)) {
				$select_query = "SELECT s.*, p.product_name, SUM(s.outward_unit) as total_outward, SUM(s.inward_unit) as total_inward  FROM ".$GLOBALS['stock_table']." AS s LEFT JOIN ".$GLOBALS['product_table']." AS p ON s.product_id = p.product_id WHERE ".$where." (s.stock_type='Purchase Entry' ". /*OR s.stock_type = 'Grinding'*/ "".") AND s.product_type = '1' AND s.material_type = '1' AND s.deleted = '0' GROUP BY s.reel_no ORDER BY s.product_id ASC";
			}
			// echo $select_query;

			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
			}



			return $list;
		}

		public function getProductionProductReportList($from_date, $to_date, $product_id, $reel_no) {
			$select_query = ""; $list = array(); $where = ""; $grinding_list = array();
			$rolling_list = array(); $waste_list = array();
			if(!empty($product_id)) {
				if(!empty($where)) {
					$where = $where." product_id = '".$product_id."' AND ";
				} else {
					$where = " product_id = '".$product_id."' AND ";
				}
			}
			if(!empty($reel_no)) {
				if(!empty($where)) {
					$where = $where." parent_reel = '".$reel_no."' AND ";
				} else {
					$where = " parent_reel = '".$reel_no."' AND ";
				}
			}
			if(!empty($from_date) && $from_date != "0000-00-00") {
				$from_date = date('Y-m-d', strtotime($from_date));
				if(!empty($where)) {
					$where = $where." DATE(stock_date) >= '".$from_date."' AND ";
				} else {
					$where = " DATE(stock_date) >= '".$from_date."' AND ";
				}
			}
			if(!empty($to_date) && $to_date != "0000-00-00") {
				$to_date = date('Y-m-d', strtotime($to_date));
				if(!empty($where)) {
					$where = $where." DATE(stock_date) <= '".$to_date."' AND ";
				} else {
					$where = " DATE(stock_date) <= '".$to_date."' AND ";
				}
			}

			if(!empty($where)) {
				$select_query = "SELECT *, SUM(outward_unit) as total_outward, SUM(inward_unit) as total_inward FROM ".$GLOBALS['stock_table']." WHERE ".$where." stock_type != 'Purchase Entry' AND product_type = '1' AND material_type = '1' AND deleted = '0' GROUP BY reel_no,stock_type ORDER BY stock_date ASC";
			}
			// echo $select_query;

			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
				$select_query = "";
			}

			// print_r($list);

			return $list;
		}

		public function getFinishedProductReportList($product_type,$product_id, $from_date, $to_date) {
			$select_query = ""; $list = array(); $where = "";

			if(!empty($product_type))
			{
				if(!empty($where))
				{
					$where .="s.product_type = '".$product_type."' AND "; 
				}
				else
				{
					$where = "s.product_type = '".$product_type."' AND ";
				}
			}
			
			if(!empty($product_id))
			{
				if(!empty($where))
				{
					$where .="s.product_id = '".$product_id."' AND "; 
				}
				else
				{
					$where = "s.product_id = '".$product_id."' AND ";
				}
			}

			if(!empty($from_date) && $from_date != "0000-00-00") {
				$from_date = date('Y-m-d', strtotime($from_date));
				if(!empty($where)) {
					$where = $where." DATE(s.stock_date) >= '".$from_date."' AND ";
				} else {
					$where = " DATE(s.stock_date) >= '".$from_date."' AND ";
				}
			}
			if(!empty($to_date) && $to_date != "0000-00-00") {
				$to_date = date('Y-m-d', strtotime($to_date));
				if(!empty($where)) {
					$where = $where." DATE(s.stock_date) <= '".$to_date."' AND ";
				} else {
					$where = " DATE(s.stock_date) <= '".$to_date."' AND ";
				}
			}


			if(!empty($where)) {
				$select_query = "SELECT s.*,p.product_name, SUM(s.outward_unit) as total_outward, SUM(s.inward_unit) as total_inward FROM ".$GLOBALS['stock_table']." AS s LEFT JOIN ".$GLOBALS['product_table']." AS p ON s.product_id = p.product_id WHERE ".$where." s.stock_type = 'Fineshed Production' AND s.deleted = '0' GROUP BY s.product_id ORDER BY s.id ASC";    
			}
			else{
				$select_query = "SELECT s.*,p.product_name, SUM(s.outward_unit) as total_outward, SUM(s.inward_unit) as total_inward FROM ".$GLOBALS['stock_table']." AS s LEFT JOIN ".$GLOBALS['product_table']." AS p ON s.product_id = p.product_id WHERE s.stock_type = 'Fineshed Production' AND s.deleted = '0' GROUP BY s.product_id ORDER BY s.id ASC";
			}
			// echo $select_query;
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
			}
			return $list;
		}
		public function getProductionFinishedReportList($from_date,$to_date,$product_type,$product_id) {
			$select_query = ""; $list = array(); $where = "";

			
			if(!empty($product_type))
			{
				if(!empty($where))
				{
					$where .="product_type = '".$product_type."' AND "; 
				}
				else
				{
					$where = "product_type = '".$product_type."' AND ";
				}
			}
			if(!empty($product_id))
			{
				if(!empty($where))
				{
					$where .="product_id = '".$product_id."' AND "; 
				}
				else
				{
					$where = "product_id = '".$product_id."' AND ";
				}
			}

			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." stock_date >= '".$from_date."'  AND";
				}
				else {
					$where = "stock_date >= '".$from_date."'  AND";
				}
			}

			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where."  stock_date <= '".$to_date."' AND";
				}
				else {
					$where = "stock_date <= '".$to_date."' AND";
				}
			}

			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE stock_type = 'Fineshed Production' AND ".$where."  deleted = '0' ORDER BY id ASC";	
			}
			else{
				$select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE stock_type = 'Fineshed Production' AND deleted = '0' ORDER BY id ASC";
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
			}
			return $list;
		}
    }