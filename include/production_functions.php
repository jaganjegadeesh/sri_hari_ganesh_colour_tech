<?php 
	class Production_Function extends Stock_functions {
		public function getGrindingReelList($reel_number) {
			$reel_list = array(); $select_query = ""; $where = "";

			if(!empty($reel_number)){
				$where = "reel_no = '".$reel_number."' AND ";
			}

            $select_query = "SELECT distinct reel_no as reel_number, reel_weight, gsm_id, reel_id, unit_id from ".$GLOBALS['stock_table']." where ".$where." stock_type='Purchase Entry' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' AND reel_no!='' ";

			// echo $select_query;
            $reel_list = $this->getQueryRecords("", $select_query);
			if(!empty($reel_list)){
				foreach($reel_list as $key => $value){
					$product_list = array(); $product_id = ""; $godown_id = ""; $unit_id = "";
					$product_list = $this->GetReelProduct($value['reel_number']);
					$product_list = explode("$$$", $product_list);

					$product_id = $product_list[0];
					$godown_id = $product_list[1];
					$unit_id = $product_list[2];
					$sub_unit_contains = $product_list[3];

					$outward = $this->getOutwardQty('',$godown_id,$product_id,$unit_id,$value['gsm_id'],$value['reel_id'],$value['reel_number'],'','','1');
					$inward = $this-> getInwardQty('',$godown_id,$product_id,$unit_id,$value['gsm_id'],$value['reel_id'],$value['reel_number'],'','','1');

					// echo $outward.'=='.$inward,'<br>';
					if(($inward - $outward) > 0) {
						$reel_list[$key]['case_contain'] = $sub_unit_contains;
					}
					else {
						unset($reel_list[$key]);
					}
				}
			}
            return $reel_list;
		}

		public function getGrindingList($search_text, $reel_number, $from_date, $to_date) {
			$grinding_list = array(); $select_query = ""; $where = "";

			if(!empty($reel_number)){
				$where = $where." reel_number='".$reel_number."' AND ";
			}
			if(!empty($entry_number)){
				$where = $where." entry_number='".$entry_number."' AND ";
			}

			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." entry_date >= '".$from_date."' AND ";
				}
				else {
					$where = "entry_date >= '".$from_date."' AND ";
				}
			}
			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." entry_date <= '".$to_date."' AND ";
				}
				else {
					$where = "entry_date <= '".$to_date."' AND ";
				}
			}

            $select_query = "SELECT * from ".$GLOBALS['grinding_table']." where ".$where." bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ORDER By id DESC";
			// echo $select_query;
            $grinding_list = $this->getQueryRecords("", $select_query);
            return $grinding_list;
		}

		public function getProductionReelList($reel_number) {
			$reel_list = array(); $select_query = ""; $where = "";

			if(!empty($reel_number)){
				$where = "reel_no = '".$reel_number."' AND ";
			}

            $select_query = "SELECT distinct product_id as reel_number, reel_weight, gsm_id, reel_id,reel_no, reel_weight, unit_id from ".$GLOBALS['stock_table']." where ".$where." stock_type='Grinding' AND stock_action='Plus' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
            $reel_list = $this->getQueryRecords("", $select_query);
			if(empty($reel_number)) {
				if(!empty($reel_list)) {
					foreach($reel_list as $key => $value){
						$weight_check = $this->ReelNoWeightCheck($value['reel_no'], '', '');

						if(empty($weight_check)) {
						}
						else {
							unset($reel_list[$key]);
						}
					}
				}
			}

            return $reel_list;
		}

		public function getRollingCuttingList($search_text, $reel_number, $from_date, $to_date) {
			$rolling_cutting_list = array(); $select_query = ""; $where = "";

			if(!empty($search_text)){
				$where = $where." reel_no like '%".$search_text."%' AND ";
			}
			if(!empty($reel_number)){
				$where = $where." reel_number='".$reel_number."' AND ";
			}
			if(!empty($entry_number)){
				$where = $where." entry_number='".$entry_number."' AND ";
			}
			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." entry_date >= '".$from_date."' AND ";
				}
				else {
					$where = "entry_date >= '".$from_date."' AND ";
				}
			}
			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." entry_date <= '".$to_date."' AND ";
				}
				else {
					$where = "entry_date <= '".$to_date."' AND ";
				}
			}

            $select_query = "SELECT * from ".$GLOBALS['rolling_cutting_table']." where ".$where." bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ORDER By id DESC";
            $rolling_cutting_list = $this->getQueryRecords("", $select_query);
			// echo $select_query;
            return $rolling_cutting_list;
		}

		public function GetRollingStock($prod_reel_number) {
			$rolling_stock_list = array(); $select_query = ""; $where = "";

			if(!empty($prod_reel_number)){
				$where = $where." product_id='".$prod_reel_number."' AND ";
			}
			$where = $where." stock_type='Rolling & Cutting' AND ";

            $select_query = "SELECT id from ".$GLOBALS['stock_table']." where ".$where." bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
            $rolling_stock_list = $this->getQueryRecords("", $select_query);

            return $rolling_stock_list;
		}
        public function getFinishedProductionList($from_date, $to_date,$show_bill,$product_id,$filter_number,$contains) {
			$list = array(); $select_query = ""; $where = "";

			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." AND finished_production_date >= '".$from_date."'";
				}
				else {
					$where = "finished_production_date >= '".$from_date."'";
				}
			}
			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." AND finished_production_date <= '".$to_date."'";
				}
				else {
					$where = "finished_production_date <= '".$to_date."'";
				}
			}
			if($show_bill == '0' || $show_bill == '1'){
				if(!empty($where)) {
					$where = $where." AND cancelled = '".$show_bill."' ";
				}
				else {
					$where = "cancelled = '".$show_bill."' ";
				}
			}
			if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." AND FIND_IN_SET('".$product_id."', product_id)";
                }
                else {
                    $where = " FIND_IN_SET('".$product_id."', product_id)";
                }
            }
			if(!empty($contains)) {
				if(!empty($where)) {
					$where = $where." AND godown_id = '".$contains."' ";
				}
				else {
					$where = "godown_id = '".$contains."' ";
				}
            }
			if(!empty($filter_number)) {
                if(!empty($where)) {
                    $where = $where." AND  finished_production_number = '".$filter_number."' ";
                }
                else {
                    $where = " finished_production_number = '".$filter_number."' ";
                }
            }

			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$GLOBALS['finished_production_table']." WHERE ".$where." AND deleted = '0' ORDER BY id DESC";	
			}
			else{
				$select_query = "SELECT * FROM ".$GLOBALS['finished_production_table']." WHERE cancelled = '0' AND deleted = '0' ORDER BY id DESC";
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['finished_production_table'], $select_query);
			}
			return $list;
		} 
		
		public function GetReelProduct($reel_number){
			$product_id = ''; $godown_id = ""; $unit_id = "";
			$select_query = "SELECT product_id, godown_id, unit_id from ".$GLOBALS['stock_table']." where (stock_type='Purchase Entry' OR stock_type='Grinding') AND reel_no='".$reel_number."' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
            $reel_list = $this->getQueryRecords("", $select_query);
			if(!empty($reel_list)){
				foreach($reel_list as $rlist){
					if(!empty($rlist['product_id'])){
						$product_id = $rlist['product_id'];
					}
					if(!empty($rlist['godown_id'])){
						$godown_id = $rlist['godown_id'];
					}
					if(!empty($rlist['unit_id'])){
						$unit_id = $rlist['unit_id'];
					}
				}
			}
			$case_contain = $this->getTableColumnValue($GLOBALS['product_table'], 'product_id',$product_id, 'sub_unit_contains');

            return $product_id.'$$$'.$godown_id.'$$$'.$unit_id."$$$".$case_contain;
		}

		public function GetProdReelProduct($reel_number){
            $product_id = ''; $godown_id = ""; $unit_id = "";
            $select_query = "SELECT product_id, godown_id, unit_id from ".$GLOBALS['stock_table']." where stock_type='Grinding' AND reel_no='".$reel_number."' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
            $reel_list = $this->getQueryRecords("", $select_query);
            if(!empty($reel_list)){
                foreach($reel_list as $rlist){
                    if(!empty($rlist['product_id'])){
                        $product_id = $rlist['product_id'];
                    }
                    if(!empty($rlist['godown_id'])){
                        $godown_id = $rlist['godown_id'];
                    }
                    if(!empty($rlist['unit_id'])){
                        $unit_id = $rlist['unit_id'];
                    }
                }
            }

            return $product_id.'$$$'.$godown_id.'$$$'.$unit_id;
        }

		public function getMaterialTransferList($from_date, $to_date, $from_godown,$to_godown,$show_bill) {
            $list = array(); $select_query = ""; $where = "";
            $bill_company_id = $GLOBALS['bill_company_id'];
            if(!empty($bill_company_id)) {
                $where = "bill_company_id = '".$bill_company_id."' ";
            }
            if(!empty($from_date)) {
                $from_date = date("Y-m-d", strtotime($from_date));
                if(!empty($where)) {
                    $where = $where." AND material_transfer_date >= '".$from_date."'";
                }
                else {
                    $where = "material_transfer_date >= '".$from_date."'";
                }
            }
            if(!empty($to_date)) {
                $to_date = date("Y-m-d", strtotime($to_date));
                if(!empty($where)) {
                    $where = $where." AND material_transfer_date <= '".$to_date."'";
                }
                else {
                    $where = "material_transfer_date <= '".$to_date."'";
                }
            }
            if(!empty($from_godown)){
                if(!empty($where)) {
                    $where = $where." AND from_location_id = '".$from_godown."'";
                }
                else {
                    $where = "from_location_id = '".$from_godown."'";
                }
            }
            if(!empty($to_godown)){
                if(!empty($where)) {
                    $where = $where." AND to_location_id = '".$to_godown."'";
                }
                else {
                    $where = "to_location_id = '".$to_godown."'";
                }
            }
            
            if($show_bill == '0' || $show_bill == '1'){
                if(!empty($where)) {
                    $where = $where." AND cancelled = '".$show_bill."' ";
                }
                else {
                    $where = "cancelled = '".$show_bill."' ";
                }
            }
            if(!empty($where)) {
                $select_query = "SELECT * FROM ".$GLOBALS['material_transfer_table']." WHERE ".$where." AND deleted = '0' ORDER BY id DESC";    
            }
            else{
                $select_query = "SELECT * FROM ".$GLOBALS['material_transfer_table']." WHERE cancelled = '0' AND deleted = '0' ORDER BY id DESC";
            }
            
            if(!empty($select_query)) {
                $list = $this->getQueryRecords($GLOBALS['material_transfer_table'], $select_query);
            }
            return $list;
        }


		public function ReelNoWeightCheck($reel_no,$weight,$edit_id) {
            $reel_numbers_list = $this->getProductionReelList($reel_no);
            $full_weight = 0; $current_roll_weight = 0; $current_waste_weight = 0; $current_weight = 0; $check = 0;
            if(!empty($reel_numbers_list)) {
                foreach($reel_numbers_list as $rist) {
                    if(!empty($rist['reel_weight'])) {
                        $full_weight = $rist['reel_weight'];
                    }
                }
            }

			$reel_list = array(); $select_query = ""; $where = "";
			if(!empty($reel_no)){
				$where = "reel_no = '".$reel_no."' AND ";
			}
			if(!empty($edit_id)) {
				$where = $where." bill_unique_id != '".$edit_id."' AND ";
			}

			$select_query = "SELECT SUM(outward_unit) as outward_unit from ".$GLOBALS['stock_table']." where ".$where." stock_type='Rolling & Cutting' AND stock_action='Minus' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
			// echo $select_query;
            $reel_list = $this->getQueryRecords("", $select_query);
			// print_r($reel_list);
			if(!empty($reel_list)) {
				foreach($reel_list as $rl) {
					if(!empty($rl['outward_unit'])) {
						$current_roll_weight = $rl['outward_unit'];
					}
				}
			}
			$select_query = "SELECT SUM(outward_unit) as outward_unit from ".$GLOBALS['stock_table']." where ".$where." stock_type = 'Production Wastage' AND stock_action='Minus' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
			// echo $select_query;
            $reel_list = $this->getQueryRecords("", $select_query);
			// print_r($reel_list);
			if(!empty($reel_list)) {
				foreach($reel_list as $rl) {
					if(!empty($rl['outward_unit'])) {
						$current_waste_weight = $rl['outward_unit'];
					}
				}
			}
			$current_weight = $current_roll_weight + $current_waste_weight;

			$total_weight = (float)$weight + (float)$current_weight;
			
			
			// ECHO "<br>==R>",$reel_no, "<br>==C>",$current_weight.'<br>==F>'.$full_weight.'<br>==W>'.$weight,'<br>==T>'.$total_weight,'<br>==WR>'.$current_roll_weight,'<br>==WW>'.$current_waste_weight,"<br><><><><br>";
			if(($total_weight > $full_weight) && !empty($weight)) {
				$check = 1;
			} else if(($total_weight >= $full_weight) && empty($weight)) {
				$check = 1;
			} else {
				$check = 0;
			}

			return $check;
        }

		public function getProductionWasteList($from_date, $to_date) {
			$production_waste_list = array(); $select_query = ""; $where = "";

			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." entry_date >= '".$from_date."' AND ";
				}
				else {
					$where = "entry_date >= '".$from_date."' AND ";
				}
			}
			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." entry_date <= '".$to_date."' AND ";
				}
				else {
					$where = "entry_date <= '".$to_date."' AND ";
				}
			}

            $select_query = "SELECT * from ".$GLOBALS['production_waste_table']." where ".$where." bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ORDER By id DESC ";
            $production_waste_list = $this->getQueryRecords("", $select_query);

            return $production_waste_list;
		}


		public function checkBagNo($bill_id,$bag_no){
            $list = array(); $select_query = ""; $where = "";

            // if(!empty($bag_no)) {
            //     if(!empty($where)) {
            //         $where = $where." AND FIND_IN_SET('".$bag_no."', bag_number)";
            //     }
            //     else {
            //         $where = " FIND_IN_SET('".$bag_no."', bag_number)";
            //     }
            // }
            // if(!empty($bill_id)) {
            //     if(!empty($where)) {
            //         $where = $where." AND  finished_production_id != '".$bill_id."' ";
            //     }
            //     else {
            //         $where = " finished_production_id != '".$bill_id."' ";
            //     }
            // }
            if(!empty($bag_no)) {
                if(!empty($where)) {
                    $where = $where." AND bag_number = '".$bag_no."'";
                }
                else {
                    $where = " bag_number = '".$bag_no."'";
                }
            }
            if(!empty($bill_id)) {
                if(!empty($where)) {
                    $where = $where." AND  bill_unique_id != '".$bill_id."' ";
                }
                else {
                    $where = " bill_unique_id != '".$bill_id."' ";
                }
            }			
            $select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE ".$where." AND deleted = '0' ORDER BY id DESC";  
            if(!empty($select_query)) {
                $list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
            }
            return $list;
        }

		public function ReelNoCurrentWeight($reel_no) {
            $current_weight = 0;

			$reel_list = array(); $select_query = ""; $where = "";
			if(!empty($reel_no)){
				$where = "reel_no = '".$reel_no."' AND ";
			}
			$select_query = "SELECT SUM(outward_unit) as outward_unit from ".$GLOBALS['stock_table']." where ".$where." (stock_type='Rolling & Cutting' OR stock_type = 'Production Wastage') AND stock_action='Minus' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
            $reel_list = $this->getQueryRecords("", $select_query);
			if(!empty($reel_list)) {
				foreach($reel_list as $rl) {
					if(!empty($rl['outward_unit'])) {
						$current_weight = $rl['outward_unit'];
					}
				}
			}
			

			return $current_weight;
        }
		public function getPendingRolling($reel_no){
            $list = array(); $select_query = ""; $where = ""; 
			
			$reel_numbers_list = $this->getProductionReelList($reel_no);
            $full_weight = 0; $current_roll_weight = 0; $current_waste_weight = 0; $current_weight = 0; $check = 0;
            if(!empty($reel_numbers_list)) {
                foreach($reel_numbers_list as $rist) {
                    if(!empty($rist['reel_weight'])) {
                        $full_weight = $rist['reel_weight'];
                    }
                }
            }

			$reel_list = array(); $select_query = ""; $where = "";
			if(!empty($reel_no)){
				$where = "reel_no = '".$reel_no."' AND ";
			}

			$select_query = "SELECT SUM(outward_unit) as outward_unit from ".$GLOBALS['stock_table']." where ".$where." stock_type='Rolling & Cutting' AND stock_action='Minus' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
			// echo $select_query;
            $reel_list = $this->getQueryRecords("", $select_query);
			// print_r($reel_list);
			if(!empty($reel_list)) {
				foreach($reel_list as $rl) {
					if(!empty($rl['outward_unit'])) {
						$current_roll_weight = $rl['outward_unit'];
					}
				}
			}
			$select_query = "SELECT SUM(outward_unit) as outward_unit from ".$GLOBALS['stock_table']." where ".$where." stock_type = 'Production Wastage' AND stock_action='Minus' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
			// echo $select_query;
            $reel_list = $this->getQueryRecords("", $select_query);
			// print_r($reel_list);
			if(!empty($reel_list)) {
				foreach($reel_list as $rl) {
					if(!empty($rl['outward_unit'])) {
						$current_waste_weight = $rl['outward_unit'];
					}
				}
			}
			$current_weight = $full_weight - ($current_roll_weight + $current_waste_weight);

           
            return $current_weight;

        }

		public function ParentReelNoCurrentWeight($reel_no, $edit_id) {
            $current_weight = 0;

			$reel_list = array(); $select_query = ""; $where = "";
			if(!empty($reel_no)){
				$where = "reel_no = '".$reel_no."' AND ";
			}
			if(!empty($edit_id)) {
				if(!empty($where)) {
					$where = $where." bill_unique_id != '".$edit_id."' AND ";
				}
				else {
					$where = " bill_unique_id != '".$edit_id."' AND ";
				}
			}
			$select_query = "SELECT SUM(outward_unit) as outward_unit, SUM(inward_unit) as inward_unit from ".$GLOBALS['stock_table']." where ".$where." bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
            $reel_list = $this->getQueryRecords("", $select_query);
			if(!empty($reel_list)) {
				foreach($reel_list as $rl) {
					$current_weight = $rl['inward_unit'] - $rl['outward_unit'];
				}
			}
			

			return $current_weight;
        }
	}
?>