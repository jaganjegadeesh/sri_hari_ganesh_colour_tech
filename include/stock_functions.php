<?php 
    class Stock_functions extends PaymentFunctions{

        public function StockUpdate($page_table,$in_out_type,$bill_unique_id,$bill_unique_number,$product_id,$remarks, $stock_date, $godown_id, $unit_id, $quantity,$gsm,$reel,$reelno,$reelweight,$material_type,$product_type,$brand_id) {
            $bill_company_id = $GLOBALS['bill_company_id'];

            $stock_unique_id = ""; 

            if(empty($godown_id) ) {
                $godown_id = $GLOBALS['null_value'];
            }
            if(empty($unit_id) || $unit_id == $GLOBALS['null_value']) {
                $unit_id = $this->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'unit_id');
            }
            $parent_reel = $GLOBALS['null_value'];
            $inward_unit = 0; $outward_unit = 0; 

            $bag_number = $GLOBALS['null_value'];
            $bag_parent = $GLOBALS['null_value'];
            $bag_weight = $GLOBALS['null_value'];

            if($in_out_type == "In") {
                // if($material_type == "1"){
                //     $inward_unit = $reelweight;
                // }else{
                    $inward_unit = $quantity;
                // }
            }
            else if($in_out_type == "Out") {
                // if($material_type == "1"){
                //     $outward_unit = $reelweight;
                // }else{
                    $outward_unit = $quantity;
                // }
            }
            
            $created_date_time = $GLOBALS['create_date_time_label']; 
            $creator = $GLOBALS['creator'];
            $creator_name = $this->encode_decode('encrypt', $GLOBALS['creator_name']);
        
            $stock_action = ""; 
            if($in_out_type == "In") {
                $stock_action = $GLOBALS['stock_action_plus'];
            }
            else if($in_out_type == "Out") {
                $stock_action = $GLOBALS['stock_action_minus'];
            }
            
            $party_id =""; 
            $stock_type = "";
            if($page_table == $GLOBALS['purchase_entry_table']) {
                $stock_type = "Purchase Entry";
                $party_id = $this->getTableColumnValue($GLOBALS['purchase_entry_table'],'purchase_entry_id', $bill_unique_id,'party_id');
            }
            else if($page_table == $GLOBALS['stock_adjustment_table']) {
                $stock_type = "Stock Adjustment";
            }
            else if($page_table == $GLOBALS['material_transfer_table']) {
                $stock_type = "Material Transfer";
            }
            else if($page_table == $GLOBALS['invoice_table']) {
                $stock_type = "Invoice";
                $party_id = $this->getTableColumnValue($GLOBALS['invoice_table'],'invoice_id', $bill_unique_id,'party_id');
            }else if($page_table == $GLOBALS['grinding_table']) {
                $stock_type = "Grinding";
            }
            else if($page_table == $GLOBALS['rolling_cutting_table']) {
                $stock_type = "Rolling & Cutting";
            }       
            else if($page_table == $GLOBALS['production_waste_table']) {
                $stock_type = "Production Wastage";
            }  
            else if($page_table == $GLOBALS['finished_production_table']) {
                $stock_type = "Finished Production";
            }  

            // else if($page_table == $GLOBALS['sales_invoice_table']) {
            //     $stock_type = "Sales Invoice";
            //     $party_id = $this->getTableColumnValue($GLOBALS['sales_invoice_table'],'sales_invoice_id', $bill_unique_id,'party_id');
            // }

            if($stock_type == "Grinding") {
                $parent_reel = $brand_id;
                $brand_id = '';
            }
            if($stock_type == "Rolling & Cutting" || $stock_type == "Production Wastage") {
                $parent_reel = $this->getParentReelNo($product_id,$reelno);
            }

            if($stock_type == "Finished Production") {
                $bag_parent = $reelno;
                $reelno = '';
            }
            if($stock_type == "Finished Production") {
                $bag_number = $reelweight;
                $bag_weight = $inward_unit;                
            }
            if($stock_type == "Material Transfer") {
                $bag_number = $reelweight;
                if($in_out_type == "In"){
                    $bag_weight = $inward_unit;                
                }else{
                    $bag_weight = $outward_unit;                
                }
            }          
            if($stock_type == "Invoice") {
                $bag_number = $reelweight;
                $bag_weight = $outward_unit;                
            }              
            if($stock_type == "Stock Adjustment") {
                $bag_number = $reelweight;
                if($in_out_type == "In"){
                    $bag_weight = $inward_unit;                
                }else{
                    $bag_weight = $outward_unit;                
                }
            }                        
            if($stock_type == "Finished Production") {
                if($material_type == "3"){
                    $bag_weight = $brand_id;
                    $brand_id = '';
                }
            }            
            // echo $party_id."hello";
            if(empty($bill_unique_number)) {
                $bill_unique_number = $GLOBALS['null_value'];
            }
            
            $stock_unique_id = $this->getStockUniqueID($bill_unique_id,$godown_id, $product_id, $unit_id,$gsm,$reel,$reelno,$reelweight,$material_type,$product_type,$brand_id);
            if($stock_type == "Finished Production") {            
                $reelweight = '';
            }
            if(preg_match("/^\d+$/", $stock_unique_id)) {
                $action = "Updated Successfully!";
                $columns = array(); $values = array();
                $columns = array( 'creator_name', 'stock_date', 'reel_no', 'reel_weight' ,'inward_unit',  'outward_unit',  'stock_action', 'bill_unique_number', 'remarks','party_id','bag_number','bag_parent_id','bag_weight');
                $values = array("'".$creator_name."'", "'".$stock_date."'", "'".$reelno."'", "'".$reelweight."'" ,"'".$inward_unit."'",  "'".$outward_unit."'",  "'".$stock_action."'", "'".$bill_unique_number."'", "'".$remarks."'","'".$party_id."'","'".$bag_number."'","'".$bag_parent."'","'".$bag_weight."'");
                $stock_update_id = $this->UpdateSQL($GLOBALS['stock_table'], $stock_unique_id, $columns, $values, $action);
            }
            else {
                $action = "Inserted Successfully!";
                $columns = array(); $values = array();
                $columns = array('created_date_time', 'creator', 'creator_name', 'bill_company_id' ,'stock_date', 'godown_id', 'product_id', 'unit_id', 'gsm_id','reel_id', 'reel_no', 'reel_weight', 'material_type'  ,'inward_unit','outward_unit', 'stock_type', 'stock_action', 'bill_unique_id', 'bill_unique_number', 'remarks', 'party_id','product_type','brand_id','parent_reel', 'bag_number', 'bag_parent_id', 'bag_weight' ,'deleted');
                $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'", "'".$bill_company_id."'" ,"'".$stock_date."'", "'".$godown_id."'",  "'".$product_id."'", "'".$unit_id."'", "'".$gsm."'", "'".$reel."'" ,"'".$reelno."'","'".$reelweight."'","'".$material_type."'","'".$inward_unit."'", "'".$outward_unit."'", "'".$stock_type."'", "'".$stock_action."'", "'".$bill_unique_id."'", "'".$bill_unique_number."'", "'".$remarks."'", "'".$party_id."'", "'".$product_type."'" ,"'".$brand_id."'" , "'".$parent_reel."'" ,"'".$bag_number."'","'".$bag_parent."'","'".$bag_weight."'","'0'");
                // echo "working";
                $stock_update_id = $this->InsertSQL($GLOBALS['stock_table'], $columns, $values,'', '', $action);
            }
    
        }
        public function getStockUniqueID($bill_unique_id,$godown_id, $product_id, $unit_id,$gsm,$reel,$reelno,$reelweight,$material_type,$product_type,$brand_id){
            $where = ""; $select_query = ""; $list = array(); $unique_id = "";
            if(!empty($bill_unique_id)) {
                if(!empty($where)) {
                    $where = $where." bill_unique_id = '".$bill_unique_id."' AND ";
                }
                else {
                    $where = " bill_unique_id = '".$bill_unique_id."' AND ";
                }
            }
            
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " godown_id = '".$godown_id."' AND ";
                }
            }
            if(!empty($gsm)) {
                if(!empty($where)) {
                    $where = $where." gsm_id = '".$gsm."' AND ";
                }
                else {
                    $where = " gsm_id = '".$gsm."' AND ";
                }
            }
            if(!empty($reelno)) {
                if(!empty($where)) {
                    $where = $where." reel_no = '".$reelno."' AND ";
                }
                else {
                    $where = " reel_no = '".$reelno."' AND ";
                }
            }            
            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " material_type = '".$material_type."' AND ";
                }
            }                        
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." product_id = '".$product_id."' AND ";
                }
                else {
                    $where = " product_id = '".$product_id."' AND ";
                }
            }
            if(!empty($unit_id)) {
                if(!empty($where)) {
                    $where = $where." unit_id = '".$unit_id."' AND ";
                }
                else {
                    $where = " unit_id = '".$unit_id."' AND ";
                }
            }
            if(!empty($brand_id)) {
                if(!empty($where)) {
                    $where = $where." brand_id = '".$brand_id."' AND ";
                }
                else {
                    $where = " brand_id = '".$brand_id."' AND ";
                }
            }            
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " product_type = '".$product_type."' AND ";
                }
            }                
            if($material_type == "3"){
                if(!empty($reelweight)) {
                    if(!empty($where)) {
                        $where = $where." bag_number = '".$reelweight."' AND ";
                    }
                    else {
                        $where = " bag_number = '".$reelweight."' AND ";
                    }
                }
            }        
            if(!empty($reel)) {
                if(!empty($where)) {
                    $where = $where." reel_id = '".$reel."' AND ";
                }
                else {
                    $where = " reel_id = '".$reel."' AND ";
                }
            }
            if(!empty($where)) {
                $select_query = "SELECT id FROM ".$GLOBALS['stock_table']." WHERE ".$where." deleted = '0'";
                $list = $this->getQueryRecords('',$select_query);
                // print_r($list);
            }
            // echo "<br>==",$select_query;
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                        $unique_id = $data['id'];
                    }
                }
            }
            return $unique_id;
        }
        
        public function checkReelNo($bill_id,$godown_id,$product_id,$gsm,$reel,$reelno,$edit_id){
            $where = ""; $select_query = ""; $list = array(); $unique_id = "";
            if(!empty($bill_id)) {
                if(!empty($where)) {
                    $where = $where." id != '".$bill_id."' AND ";
                }
                else {
                    $where = " id != '".$bill_id."' AND ";
                }
            }
            if(!empty($edit_id)) {
                if(!empty($where)) {
                    $where = $where." bill_unique_id != '".$edit_id."' AND ";
                }
                else {
                    $where = " bill_unique_id != '".$edit_id."' AND ";
                }
            }
            
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " godown_id = '".$godown_id."' AND ";
                }
            }
            if(!empty($gsm)) {
                if(!empty($where)) {
                    $where = $where." gsm_id = '".$gsm."' AND ";
                }
                else {
                    $where = " gsm_id = '".$gsm."' AND ";
                }
            }
            if(!empty($reelno)) {
                if(!empty($where)) {
                    $where = $where." reel_no = '".$reelno."' AND ";
                }
                else {
                    $where = " reel_no = '".$reelno."' AND ";
                }
            }            
            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " material_type = '".$material_type."' AND ";
                }
            }                        
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." product_id = '".$product_id."' AND ";
                }
                else {
                    $where = " product_id = '".$product_id."' AND ";
                }
            }
            if(!empty($unit_id)) {
                if(!empty($where)) {
                    $where = $where." unit_id = '".$unit_id."' AND ";
                }
                else {
                    $where = " unit_id = '".$unit_id."' AND ";
                }
            }
            if(!empty($reel)) {
                if(!empty($where)) {
                    $where = $where." reel_id = '".$reel."' AND ";
                }
                else {
                    $where = " reel_id = '".$reel."' AND ";
                }
            }
            if(!empty($where)) {
                if($bill_id == "checkingReelNo"){
                    $select_query = "SELECT id FROM ".$GLOBALS['stock_table']." WHERE ".$where." stock_type!='Purchase Entry' AND deleted = '0'";
                }else{
                    $select_query = "SELECT id FROM ".$GLOBALS['stock_table']." WHERE ".$where." stock_type='Purchase Entry' AND deleted = '0'";

                }
                $list = $this->getQueryRecords('',$select_query);
                // print_r($list);
            }
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                        $unique_id = $data['id'];
                    }
                }
            }
            return $unique_id;
        }
        public function PrevStockList($bill_unique_id) {
            $select_query = ""; $list = array();
            $select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE bill_unique_id = '".$bill_unique_id."' AND deleted = '0'";
            $list = $this->getQueryRecords('', $select_query);
            return $list;
        }
        public function DeletePurchaseInvoice($bill_unique_id) {
            $purchase_invoice_list = array(); $godown_id = array();  $product_id = array();$content = array(); $unit_id =array(); $unit_type =array();
            $material_type = "";$gsm = $reel = $reelno = $quantity = array();
            $purchase_invoice_list = $this->getTableRecords($GLOBALS['purchase_entry_table'], 'purchase_entry_id', $bill_unique_id, '');
            if(!empty($purchase_invoice_list)) {
                foreach($purchase_invoice_list as $data) {
                    if(!empty($data['godown_id'])) {
                        $godown_id = $data['godown_id'];
                        $godown_id = explode(",", $godown_id);
                    }
                   
                    if(!empty($data['product_id'])) {
                        $product_id = $data['product_id'];
                        $product_id = explode(",", $product_id);
                    }
                    if(!empty($data['material_type'])){
                        $material_type = $data['material_type'];
                    }
                    if(!empty($data['gsm_id'])) {
                        $gsm = $data['gsm_id'];
                        $gsm = explode(",", $gsm);
                    }
                    if(!empty($data['unit_id'])) {
                        $unit_id = $data['unit_id'];
                        $unit_id = explode(",", $unit_id);
                    }
                    if(!empty($data['reel_id'])) {
                        $reel = $data['reel_id'];
                        $reel = explode(",", $reel);
                    }
                    if(!empty($data['reel_no'])) {
                        $reelno = $data['reel_no'];
                        $reelno = explode(",", $reelno);
                    }                    
                    if(!empty($data['quantity'])) {
                        $quantity = $data['quantity'];
                        $quantity = explode(",", $quantity);
                    }                                        
                }
            }
            $can_delete = 1;
            if(!empty($product_id)){
                $index=0;
                for($i=0; $i < count($product_id); $i++) {
                    if(!empty($product_id[$i])) {
                        $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                        if($material_type == "1"){
                                for ($j = 0; $j < $quantity[$i]; $j++) {
                                    if (isset($reelno[$index])) {
                                        $checkreelno = $this->checkReelNo('checkingReelNo',$godown_id[$i],$product_id[$i],$gsm[$i],$reel[$i],$reelno[$index],$bill_unique_id);
                                        if(!empty($checkreelno)){
                                            $can_delete = 0;
                                        }
                                    }
                                    $index++;
                                }
                                $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_id[$i],$product_id[$i],'',$gsm[$i],$reel[$i],$reelno[$i],'',$material_type,'1');
                                $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_id[$i],$product_id[$i],'',$gsm[$i],$reel[$i],$reelno[$i],'',$material_type,'1');                                                                
                        }else{
                            $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_id[$i],$product_id[$i],$unit_id[$i],'','','','',$material_type,'1');
                            $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_id[$i],$product_id[$i],$unit_id[$i],'','','','',$material_type,'1');                                                                
                        }
                        if($current_inward_stock < $current_outward_stock) {
                            $can_delete = 0;
                        }
                    }
                }
            }
            $prev_list = array();
            if($can_delete == '1'){
                $prev_list = $this->PrevStockList($bill_unique_id);
                if(!empty($prev_list)) {
                    foreach($prev_list as $data) {
                        $stock_id = ""; $stock_godown_id = "";  $stock_product_id = "";$stock_case_contains = ""; $stock_unit_id ="";
                        $inward_unit = 0; $inward_subunit = 0;
                        if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                            $stock_id = $data['id'];
                        }
                        if(preg_match("/^\d+$/", $stock_id)) {
                            $columns = array(); $values = array();
                            $columns = array('deleted');
                            $values = array("'1'");
                            $stock_update_id = $this->UpdateSQL($GLOBALS['stock_table'], $stock_id, $columns, $values, '');

                            if(preg_match("/^\d+$/", $stock_update_id)) {
                            }
                        }
                    }
                }
            }
            return $can_delete;
        }
        public function getInwardQty($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type) {
            $where = ""; $select_query = ""; $list = array(); $inward_unit = 0;

            if(!empty($bill_unique_id)) {
                if(!empty($where)) {
                    $where = $where." bill_unique_id != '".$bill_unique_id."' AND ";
                }
                else {
                    $where = " bill_unique_id != '".$bill_unique_id."' AND ";
                }
            }
            
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " godown_id = '".$godown_id."' AND ";
                }
            }
            if(!empty($brand_id)) {
                if(!empty($where)) {
                    $where = $where." brand_id = '".$brand_id."' AND ";
                }
                else {
                    $where = " brand_id = '".$brand_id."' AND ";
                }
            }
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." product_id = '".$product_id."' AND ";
                }
                else {
                    $where = " product_id = '".$product_id."' AND ";
                }
            }
            if(!empty($gsm_id)) {
                if(!empty($where)) {
                    $where = $where." gsm_id = '".$gsm_id."' AND ";
                }
                else {
                    $where = " gsm_id = '".$gsm_id."' AND ";
                }
            }
            if(!empty($reel_id)) {
                if(!empty($where)) {
                    $where = $where." reel_id = '".$reel_id."' AND ";
                }
                else {
                    $where = " reel_id = '".$reel_id."' AND ";
                }
            }            
            if(!empty($reel_no)) {
                if(!empty($where)) {
                    $where = $where." reel_no = '".$reel_no."' AND ";
                }
                else {
                    $where = " reel_no = '".$reel_no."' AND ";
                }
            }            
            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " material_type = '".$material_type."' AND ";
                }
            }                                    
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " product_type = '".$product_type."' AND ";
                }
            }                                                
            if(!empty($unit_id)) {
                if(!empty($where)) {
                    $where = $where." unit_id = '".$unit_id."' AND ";
                }
                else {
                    $where = " unit_id = '".$unit_id."' AND ";
                }
            }
            if(!empty($where)) {
                $select_query = "SELECT SUM(inward_unit) as inward_unit FROM ".$GLOBALS['stock_table']." WHERE ".$where." deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            else
            {
                $select_query = "SELECT SUM(inward_unit) as inward_unit FROM ".$GLOBALS['stock_table']." WHERE  deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            // echo $select_query;
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['inward_unit']) && $data['inward_unit'] != $GLOBALS['null_value']) {
                        $inward_unit = $data['inward_unit'];
                    }
                }
            }
            return $inward_unit;
        }        
        public function getOutwardQty($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type) {
            $where = ""; $select_query = ""; $list = array(); $outward_unit = 0;

            if(!empty($bill_unique_id)) {
                if(!empty($where)) {
                    $where = $where." bill_unique_id != '".$bill_unique_id."' AND ";
                }
                else {
                    $where = " bill_unique_id != '".$bill_unique_id."' AND ";
                }
            }
            
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " godown_id = '".$godown_id."' AND ";
                }
            }
            if(!empty($brand_id)) {
                if(!empty($where)) {
                    $where = $where." brand_id = '".$brand_id."' AND ";
                }
                else {
                    $where = " brand_id = '".$brand_id."' AND ";
                }
            }
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." product_id = '".$product_id."' AND ";
                }
                else {
                    $where = " product_id = '".$product_id."' AND ";
                }
            }
            if(!empty($gsm_id)) {
                if(!empty($where)) {
                    $where = $where." gsm_id = '".$gsm_id."' AND ";
                }
                else {
                    $where = " gsm_id = '".$gsm_id."' AND ";
                }
            }
            if(!empty($reel_id)) {
                if(!empty($where)) {
                    $where = $where." reel_id = '".$reel_id."' AND ";
                }
                else {
                    $where = " reel_id = '".$reel_id."' AND ";
                }
            }            
            if(!empty($reel_no)) {
                if(!empty($where)) {
                    $where = $where." reel_no = '".$reel_no."' AND ";
                }
                else {
                    $where = " reel_no = '".$reel_no."' AND ";
                }
            }            
            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " material_type = '".$material_type."' AND ";
                }
            }                                    
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " product_type = '".$product_type."' AND ";
                }
            }                                                
            if(!empty($unit_id)) {
                if(!empty($where)) {
                    $where = $where." unit_id = '".$unit_id."' AND ";
                }
                else {
                    $where = " unit_id = '".$unit_id."' AND ";
                }
            }
            if(!empty($where)) {
                $select_query = "SELECT SUM(outward_unit) as outward_unit FROM ".$GLOBALS['stock_table']." WHERE ".$where." deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            else
            {
                $select_query = "SELECT SUM(outward_unit) as outward_unit FROM ".$GLOBALS['stock_table']." WHERE  deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            // echo $select_query;
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['outward_unit']) && $data['outward_unit'] != $GLOBALS['null_value']) {
                        $outward_unit = $data['outward_unit'];
                    }
                }
            }
            return $outward_unit;
        }  
        public function getStockAdjustmentList($from_date, $to_date,$show_bill,$product_id,$filter_number,$contains) {
			$list = array(); $select_query = ""; $where = "";

			if(!empty($from_date)) {
				$from_date = date("Y-m-d", strtotime($from_date));
				if(!empty($where)) {
					$where = $where." AND stock_adjustment_date >= '".$from_date."'";
				}
				else {
					$where = "stock_adjustment_date >= '".$from_date."'";
				}
			}
			if(!empty($to_date)) {
				$to_date = date("Y-m-d", strtotime($to_date));
				if(!empty($where)) {
					$where = $where." AND stock_adjustment_date <= '".$to_date."'";
				}
				else {
					$where = "stock_adjustment_date <= '".$to_date."'";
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
                    $where = $where." AND FIND_IN_SET('".$contains."', godown_id)";
                }
                else {
                    $where = " FIND_IN_SET('".$contains."', godown_id)";
                }
            }
			if(!empty($filter_number)) {
                if(!empty($where)) {
                    $where = $where." AND  stock_adjustment_number = '".$filter_number."' ";
                }
                else {
                    $where = " stock_adjustment_number = '".$filter_number."' ";
                }
            }

			if(!empty($where)) {
				$select_query = "SELECT * FROM ".$GLOBALS['stock_adjustment_table']." WHERE ".$where." AND deleted = '0' ORDER BY id DESC";	
			}
			else{
				$select_query = "SELECT * FROM ".$GLOBALS['stock_adjustment_table']." WHERE cancelled = '0' AND deleted = '0' ORDER BY id DESC";
			}
			if(!empty($select_query)) {
				$list = $this->getQueryRecords($GLOBALS['stock_adjustment_table'], $select_query);
			}
			return $list;
		}     
        public function DeleteFinishedProduct($bill_unique_id){
            $stock_adjustment_list = array(); $case_contains = array(); $product_id = array(); $stock_action = array(); $unit_ids = array(); $godown_ids = array();
            $brand_id = $gsm_id = $reel_id = $reel_no = $bag_count = $bag_number = array();
            $material_type = $product_type = "";
            $stock_adjustment_list = $this->getTableRecords($GLOBALS['finished_production_table'], 'finished_production_id', $bill_unique_id, '');
            if(!empty($stock_adjustment_list)) {
                foreach($stock_adjustment_list as $data) {
                    if(!empty($data['product_id'])) {
                        $product_id = $data['product_id'];
                        $product_id = explode(",", $product_id);
                    }
                    if(!empty($data['godown_id'])) {
                        $godown_ids = $data['godown_id'];
                    }
                    if(!empty($data['brand_id'])) {
                        $brand_id = $data['brand_id'];
                        $brand_id = explode(",", $brand_id);
                    }                    
                    if(!empty($data['gsm_id'])) {
                        $gsm_id = $data['gsm_id'];
                        $gsm_id = explode(",", $gsm_id);
                    }                                        
                    if(!empty($data['reel_id'])) {
                        $reel_id = $data['reel_id'];
                        $reel_id = explode(",", $reel_id);
                    }                                                            
                    if(!empty($data['bag_count'])) {
                        $bag_count = $data['bag_count'];
                        $bag_count = explode(",", $bag_count);
                    }                                                            
                    if(!empty($data['bag_number'])) {
                        $bag_number = $data['bag_number'];
                        $bag_number = explode(",", $bag_number);
                    }                                                                                                    
                }
            }
            $can_delete = 1;
            if(!empty($product_id)){
                $bag_index = 0;
                for($i=0; $i < count($product_id); $i++) {
                    if(!empty($product_id[$i])) {
                        $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                        $unit_id = $this->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id[$i], 'unit_id');
                        $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_ids,$product_id[$i],$unit_id,'','','',$brand_id[$i],'','2');
                        $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_ids,$product_id[$i],$unit_id,'','','',$brand_id[$i],'','2');                                                                                            
                        $current_unit_stock = $current_inward_stock - $current_outward_stock;
                        // echo $current_inward_stock;
                        // echo "|||";
                        // echo $current_outward_stock;
                        // echo "___";
                        // echo $current_unit_stock;
                        // echo "---";
                        if($current_unit_stock < 0) {
                            $can_delete = 0;
                        }
                        // for ($j = 0; $j < $bag_count[$i]; $j++) {
                        //     if (!empty($bag_number[$bag_index])) {
                        //         $bag_exists = $this->getTableColumnValue($GLOBALS['stock_table'], 'reel_weight', $bag_number[$bag_index], 'id');
                        //         if (!empty($bag_exists)) {
                        //             $can_delete = 0;
                        //             break 2;
                        //         }
                        //     }
                        //     $bag_index++;
                        // }                        
                    }
                }
            }
            $prev_list = array();
            if($can_delete == '1'){
                $prev_list = $this->PrevStockList($bill_unique_id);
                if(!empty($prev_list)) {
                    foreach($prev_list as $data) {
                        $stock_id = "";
                        if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                            $stock_id = $data['id'];
                        }
                        if(preg_match("/^\d+$/", $stock_id)) {
                            $columns = array(); $values = array();
                            $columns = array('deleted');
                            $values = array("'1'");
                            $stock_update_id = $this->UpdateSQL($GLOBALS['stock_table'], $stock_id, $columns, $values, '');
    
                            if(preg_match("/^\d+$/", $stock_update_id)) {
                            }
                        }
                    }
                }
            }
            return $can_delete;
        }                 
        public function DeleteStockAdjustment($bill_unique_id) {
            $stock_adjustment_list = array(); $case_contains = array(); $product_id = array(); $stock_action = array(); $unit_ids = array(); $godown_ids = array();
            $brand_id = $gsm_id = $reel_id = $reel_no = array();
            $material_type = $product_type = "";
            $stock_adjustment_list = $this->getTableRecords($GLOBALS['stock_adjustment_table'], 'stock_adjustment_id', $bill_unique_id, '');
            if(!empty($stock_adjustment_list)) {
                foreach($stock_adjustment_list as $data) {
                    if(!empty($data['product_id'])) {
                        $product_id = $data['product_id'];
                        $product_id = explode(",", $product_id);
                    }
                    if(!empty($data['stock_action'])) {
                        $stock_action = $data['stock_action'];
                        $stock_action = explode(",", $stock_action);
                    }                   
                    if(!empty($data['unit_id'])) {
                        $unit_ids = $data['unit_id'];
                        $unit_ids = explode(",", $unit_ids);
                    }
                    if(!empty($data['godown_id'])) {
                        $godown_ids = $data['godown_id'];
                        $godown_ids = explode(",", $godown_ids);
                    }
                    if(!empty($data['brand_id'])) {
                        $brand_id = $data['brand_id'];
                        $brand_id = explode(",", $brand_id);
                    }                    
                    if(!empty($data['gsm_id'])) {
                        $gsm_id = $data['gsm_id'];
                        $gsm_id = explode(",", $gsm_id);
                    }                                        
                    if(!empty($data['reel_id'])) {
                        $reel_id = $data['reel_id'];
                        $reel_id = explode(",", $reel_id);
                    }                                                            
                    if(!empty($data['reel_no'])) {
                        $reel_no = $data['reel_no'];
                        $reel_no = explode(",", $reel_no);
                    }         
                    if(!empty($data['product_type'])) {
                        $product_type = $data['product_type'];
                    }                                                                                                    
                    if(!empty($data['material_type'])) {
                        $material_type = $data['material_type'];
                    }                                                                                                                        
                }
            }
            $can_delete = 1;
            if(!empty($product_id)){
                for($i=0; $i < count($product_id); $i++) {
                    if(!empty($product_id[$i])) {
                        $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                        if($product_type == "1"){
                            if($material_type == "1"){
                                // if($stock_action[$i] == '1') {
                                    $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_ids[$i],$product_id[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);
                                    $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_ids[$i],$product_id[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);                                                                
                                // }
                            }else{
                                $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_ids[$i],$product_id[$i],$unit_ids[$i],'','','','',$material_type,$product_type);
                                $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_ids[$i],$product_id[$i],$unit_ids[$i],'','','','',$material_type,$product_type);                                                                
                            }
                        }else{
                            $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_ids[$i],$product_id[$i],$unit_ids[$i],'','','',$brand_id[$i],$material_type,$product_type);
                            $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_ids[$i],$product_id[$i],$unit_ids[$i],'','','',$brand_id[$i],$material_type,$product_type);                                                                                            
                        }
                        if($current_inward_stock < $current_outward_stock) {
                            $can_delete = 0;
                        }
                    }
                }
            }
            $prev_list = array();
            if($can_delete == '1'){
                $prev_list = $this->PrevStockList($bill_unique_id);
                if(!empty($prev_list)) {
                    foreach($prev_list as $data) {
                        $stock_id = ""; $stock_category_id = ""; $stock_magazine_id = ""; $stock_category_id = ""; $stock_group_id = ""; $stock_product_id = ""; $stock_table_action = ""; $stock_bill_company_id = ""; $stock_case_contains = "";$stock_brand_id = ""; $stock_godown_id = "";
                        $inward_unit = 0; $inward_subunit = 0; $outward_unit = 0; $outward_subunit = 0;
                        if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                            $stock_id = $data['id'];
                        }
                        if(preg_match("/^\d+$/", $stock_id)) {
                            $columns = array(); $values = array();
                            $columns = array('deleted');
                            $values = array("'1'");
                            $stock_update_id = $this->UpdateSQL($GLOBALS['stock_table'], $stock_id, $columns, $values, '');
    
                            if(preg_match("/^\d+$/", $stock_update_id)) {
                            }
                        }
                    }
                }
            }
            return $can_delete;
        }       
        public function getGodownBrands($product_type,$godown_id){
            $select_query = "SELECT Distinct(brand_id) as brand_id FROM ".$GLOBALS['stock_table']." WHERE product_type='".$product_type."' AND godown_id='".$godown_id."' AND deleted = '0'";
            $list = $this->getQueryRecords('', $select_query);            
            return $list;
        } 
        public function getGodownBrandProducts($brand_id,$godown_id,$product_type){
            $where = ""; $select_query = ""; $list = array();

            if(!empty($brand_id)) {
                if(!empty($where)) {
                    $where = $where." brand_id = '".$brand_id."' AND ";
                }
                else {
                    $where = " brand_id = '".$brand_id."' AND ";
                }
            }
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " godown_id= '".$godown_id."' AND ";
                }
            }
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " product_type= '".$product_type."' AND ";
                }
            }            
            if(!empty($where)) {
                $select_query = "SELECT Distinct product_id FROM ".$GLOBALS['stock_table']." WHERE ".$where." deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            return $list;
        }
        public function getRawMaterialProducts($material_type,$godown_id,$product_type){
            $where = ""; $select_query = ""; $list = array();

            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " material_type = '".$material_type."' AND ";
                }
            }
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " godown_id= '".$godown_id."' AND ";
                }
            }
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " product_type= '".$product_type."' AND ";
                }
            }            
            if(!empty($where)) {
                $select_query = "SELECT Distinct product_id FROM ".$GLOBALS['stock_table']." WHERE ".$where." deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            return $list;
        }
        public function getReelDetails($godown_id,$product_type,$material_type,$product_id,$type){
            $where = ""; $select_query = ""; $list = array();

            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " material_type = '".$material_type."' AND ";
                }
            }
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " godown_id= '".$godown_id."' AND ";
                }
            }
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " product_type= '".$product_type."' AND ";
                }
            }            
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." product_id = '".$product_id."' AND ";
                }
                else {
                    $where = " product_id= '".$product_id."' AND ";
                }
            }                        
            if(!empty($where)) {
                if($type == "stock_adjustment"){
                    $select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE ".$where." stock_type='Purchase Entry' AND deleted = '0'";
                }else{
                    $select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE ".$where." deleted = '0' group by reel_no";
                }
                $list = $this->getQueryRecords('', $select_query);
            }
            return $list;            
        }

        public function DeleteMaterialTransfer($bill_unique_id) {
            $material_transfer_list = array(); $stock_bill_type = ""; $from_godown_id = ""; $to_godown_id = "";$brand_id = array(); $product_id = array(); $stock_action = array();$case_contains =array();$unit_ids = array(); $subunit_need ="";
            $godown_ids = $material_type = $product_type ="";
            $brand_id = $gsm_id = $reel_id = $reel_no = array();            
            $material_transfer_list = $this->getTableRecords($GLOBALS['material_transfer_table'], 'material_transfer_id', $bill_unique_id, '');
            if(!empty($material_transfer_list)) {
                foreach($material_transfer_list as $data) {
                    if(!empty($data['product_id'])) {
                        $product_id = $data['product_id'];
                        $product_id = explode(",", $product_id);
                    }
                    if(!empty($data['unit_id'])) {
                        $unit_ids = $data['unit_id'];
                        $unit_ids = explode(",", $unit_ids);
                    }
                    if(!empty($data['to_location_id'])) {
                        $godown_ids = $data['to_location_id'];
                    }
                    if(!empty($data['brand_id'])) {
                        $brand_id = $data['brand_id'];
                        $brand_id = explode(",", $brand_id);
                    }                    
                    if(!empty($data['gsm_id'])) {
                        $gsm_id = $data['gsm_id'];
                        $gsm_id = explode(",", $gsm_id);
                    }                                        
                    if(!empty($data['reel_id'])) {
                        $reel_id = $data['reel_id'];
                        $reel_id = explode(",", $reel_id);
                    }                                                            
                    if(!empty($data['reel_no'])) {
                        $reel_no = $data['reel_no'];
                        $reel_no = explode(",", $reel_no);
                    }         
                    if(!empty($data['product_type'])) {
                        $product_type = $data['product_type'];
                    }                                                                                                    
                    if(!empty($data['material_type'])) {
                        $material_type = $data['material_type'];
                    }                                                                                                                        
                }

            }
            // print_r($case_contains);
            $can_delete = 1;
            if(!empty($product_id)){
                for($i=0; $i < count($product_id); $i++) {
                    if(!empty($product_id[$i])) {
                        $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                        if($product_type == "1"){
                            if($material_type == "1"){
                                    $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_ids,$product_id[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);
                                    $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_ids,$product_id[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);                                                                
                            }else{
                                $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_ids,$product_id[$i],$unit_ids[$i],'','','','',$material_type,$product_type);
                                $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_ids,$product_id[$i],$unit_ids[$i],'','','','',$material_type,$product_type);                                                                
                            }
                        }else{
                            $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_ids,$product_id[$i],$unit_ids[$i],'','','',$brand_id[$i],$material_type,$product_type);
                            $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_ids,$product_id[$i],$unit_ids[$i],'','','',$brand_id[$i],$material_type,$product_type);                                                                                            
                        }
                        if($current_inward_stock < $current_outward_stock) {
                            $can_delete = 0;
                        }
                    }
                }
            }
            $prev_list = array();
            if($can_delete == '1'){
                $prev_list = $this->PrevStockList($bill_unique_id);
                if(!empty($prev_list)) {
                    foreach($prev_list as $data) {
                        $stock_id = ""; 
                        if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                            $stock_id = $data['id'];
                        }                        
                        if(preg_match("/^\d+$/", $stock_id)) {
                            $columns = array(); $values = array();
                            $columns = array('deleted');
                            $values = array("'1'");
                            $stock_update_id = $this->UpdateSQL($GLOBALS['stock_table'], $stock_id, $columns, $values, '');
                            
                            if(preg_match("/^\d+$/", $stock_update_id)) {
                            }
                        }
                    }
                }
            }
            return $can_delete;
        }    
        public function getReelNoId($reel_no){
            $select_query = "";$list=array();$stock_id = "";
            $select_query = "SELECT id FROM ".$GLOBALS['stock_table']." WHERE reel_no='".$reel_no."' AND stock_type = 'Purchase Entry' AND  deleted = '0'";
            $list = $this->getQueryRecords('', $select_query);
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                        $stock_id = $data['id'];
                    }
                }
            }
            return $stock_id;
        }    
        public function getProductComboForWeight($product_id,$quantity){
            $select_query = "";$list=array();
            $select_query = "SELECT * FROM ".$GLOBALS['product_combo_table']." WHERE product_id='".$product_id."' AND CAST(output_weight AS DECIMAL(10,2)) >= '".$quantity."' AND deleted = '0' ORDER BY CAST(output_weight AS DECIMAL(10,2)) ASC LIMIT 1";
            $list = $this->getQueryRecords('', $select_query);
            return $list;
        }
        public function getCurrentBrandList() {
            $select_query = ""; $list = array();
            $select_query = "SELECT DISTINCT s.brand_id, b.brand_name FROM ".$GLOBALS['stock_table']." AS s LEFT JOIN ".$GLOBALS['brand_table']." AS b ON s.brand_id = b.brand_id WHERE s.deleted = '0' ORDER BY s.id ASC";
            $list = $this->getQueryRecords('', $select_query);
            // print_r($list);
            return $list;
        }
        public function getBrandForGodown($godown) {
            $select_query = ""; $list = array();
            if(!empty($godown)) {
                $select_query = "SELECT DISTINCT s.brand_id, p.brand_name FROM ".$GLOBALS['stock_table']." AS s LEFT JOIN ".$GLOBALS['brand_table']." AS p ON s.brand_id = p.brand_id WHERE s.godown_id = '".$godown."' AND s.deleted = '0' ORDER BY s.id ASC";
                $list = $this->getQueryRecords('', $select_query);
            } else {
                $list = $this->getCurrentBrandList();
            }
            
            // print_r($list);
            return $list;
        }
        public function getProductForBrand($brand) {
            $select_query = ""; $list = array();
            if(!empty($brand)) {
                $select_query = "SELECT DISTINCT s.product_id, p.product_name FROM ".$GLOBALS['stock_table']." AS s LEFT JOIN ".$GLOBALS['product_table']." AS p ON s.product_id = p.product_id WHERE s.brand_id = '".$brand."' AND s.deleted = '0' ORDER BY s.id ASC";
                $list = $this->getQueryRecords('', $select_query);
            }
            
            // print_r($list);
            return $list;
        }
        public function getProductLimit($bill_id,  $godown_id, $brand_id, $product_id, $unit_id, $action) {
            $return = 0; $select_query= ''; $where = ''; $bill = '';

            if($action == '2') {
                $bill = "bill_unique_id != '". $bill_id . "'";
            } else {
                $bill = "bill_unique_id = '". $bill_id . "'";
            }

            if(!empty($bill_id)) {
                if(!empty($where)) {
                    $where = $where . " AND " . $bill;
                } else {
                    $where = $bill;
                }
            }

            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where . " AND godown_id = '". $godown_id . "'";
                } else {
                    $where = " godown_id = '". $godown_id . "'";
                }
            }
            if(!empty($brand_id)) {
                if(!empty($where)) {
                    $where = $where . " AND brand_id = '". $brand_id . "'";
                } else {
                    $where = " brand_id = '". $brand_id . "'";
                }
            }
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where . " AND product_id = '". $product_id . "'";
                } else {
                    $where = " product_id = '". $product_id . "'";
                }
            }

            if(!empty($unit_id)) {
                if(!empty($where)) {
                    $where = $where . " AND unit_id = '". $unit_id . "'";
                } else {
                    $where = " unit_id = '". $unit_id . "'";
                }
            }
            $select_query = "SELECT SUM(CAST(inward_unit AS DECIMAL(10,2))) - SUM(CAST(outward_unit AS DECIMAL(10,2))) AS net_stock FROM " . $GLOBALS['stock_table'] . " WHERE ". $where . " AND deleted = '0'";
            // echo $select_query;

            if(!empty($select_query)) {
                $list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
            }

            if(!empty($list)) {
                foreach($list as $stock) {
                    if(!empty($stock['net_stock'])) {
                        $return = $stock['net_stock'];
                    }
                }
            }

            return $return;
        }       
        
        public function DeleteStockGrinding($bill_unique_id) {
            $grinding_list = array();  $product_id = array(); $unit_id =array();
            $gsm = $reel = $reelno = $quantity = array();
            $grinding_list = $this->getTableRecords($GLOBALS['grinding_table'], 'grinding_id', $bill_unique_id, '');
            if(!empty($grinding_list)) {
                foreach($grinding_list as $glist) {
                
                    if(!empty($glist['reel_number'])){
                        $reel_number = $glist['reel_number'];
                    }
                    if(!empty($glist['gsm_id'])){
                        $gsm_id = $glist['gsm_id'];
                    }
                    if(!empty($glist['reel_size_id'])){
                        $reel_size_id = $glist['reel_size_id'];
                    }
                    if(!empty($glist['prod_reel_number'])){
                        $prod_reel_number = explode(",", $glist['prod_reel_number']);
                        $prod_reel_number = array_reverse($prod_reel_number);
                        $product_count = count($prod_reel_number);
                    }
                    if(!empty($glist['prod_reel_weight'])){
                        $prod_reel_weight = explode(",", $glist['prod_reel_weight']);
                        $prod_reel_weight = array_reverse($prod_reel_weight);
                    }                                   
                }
            }
            $product_id = ''; $godown_id = ""; $unit_id = "";
			$select_query = "SELECT product_id, godown_id, unit_id from ".$GLOBALS['stock_table']." where stock_type='Purchase Entry' AND reel_no='".$reel_number."' AND bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ";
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
            $can_delete = 1;
            if(!empty($prod_reel_number)){
                for($i=0; $i < count($prod_reel_number); $i++) {
                    if(!empty($prod_reel_number[$i])) {
                        $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                        
                        $current_inward_stock = $this->getInwardQty($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_size_id,$prod_reel_number[$i],'','1','1');
                        $current_outward_stock = $this->getOutwardQty($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_size_id,$prod_reel_number[$i],'','1','1');                                                                
                       
                        if($current_inward_stock < $current_outward_stock) {
                            $can_delete = 0;
                        }
                    }
                }
            }
            $prev_list = array();
            if($can_delete == '1'){
                $prev_list = $this->PrevStockList($bill_unique_id);
                if(!empty($prev_list)) {
                    foreach($prev_list as $data) {
                        $stock_id = ""; $stock_godown_id = "";  $stock_product_id = "";$stock_case_contains = ""; $stock_unit_id ="";
                        $inward_unit = 0; $inward_subunit = 0;
                        if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                            $stock_id = $data['id'];
                        }
                        if(preg_match("/^\d+$/", $stock_id)) {
                            $columns = array(); $values = array();
                            $columns = array('deleted');
                            $values = array("'1'");
                            $stock_update_id = $this->UpdateSQL($GLOBALS['stock_table'], $stock_id, $columns, $values, '');

                            if(preg_match("/^\d+$/", $stock_update_id)) {
                            }
                        }
                    }
                }
            }
            return $can_delete;
        }

        public function CheckProdReelWeightAlreadyExists($reel,$edit_id) {
            $select_query = ""; $list = array();
            $select_query = "SELECT * FROM ".$GLOBALS['stock_table']." WHERE reel_no = '".$reel."' AND bill_unique_id != '". $edit_id . "' AND stock_type='Grinding' AND deleted = '0'";
            $list = $this->getQueryRecords('', $select_query);
            // echo $select_query;
            if(!empty($list)) {
                return 1;
            } else {
                return 0;
            }
        }

        public function getReelList() {
            $select_query = ""; $list = array();
            $select_query = "SELECT DISTINCT reel_number FROM ".$GLOBALS['grinding_table']." WHERE deleted = '0' ORDER BY id ASC";
            $list = $this->getQueryRecords('', $select_query);
            // echo $select_query;
            if(!empty($list)) {
                return $list;
            } else {
                return array();
            }
        }

        public function DeleteStockRollingCutting($bill_unique_id) {
            $can_delete = 1;
           
            $prev_list = array();
            if($can_delete == '1'){
                $prev_list = $this->PrevStockList($bill_unique_id);
                if(!empty($prev_list)) {
                    foreach($prev_list as $data) {
                        $stock_id = "";
                        if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                            $stock_id = $data['id'];
                        }
                        if(preg_match("/^\d+$/", $stock_id)) {
                            $columns = array(); $values = array();
                            $columns = array('deleted');
                            $values = array("'1'");
                            $stock_update_id = $this->UpdateSQL($GLOBALS['stock_table'], $stock_id, $columns, $values, '');

                            if(preg_match("/^\d+$/", $stock_update_id)) {
                            }
                        }
                    }
                }
            }
            return $can_delete;
        }

        public function DeleteStockProductionWaste($bill_unique_id) {
            $can_delete = 1;
           
            $prev_list = array();
            if($can_delete == '1'){
                $prev_list = $this->PrevStockList($bill_unique_id);
                if(!empty($prev_list)) {
                    foreach($prev_list as $data) {
                        $stock_id = "";
                        if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                            $stock_id = $data['id'];
                        }
                        if(preg_match("/^\d+$/", $stock_id)) {
                            $columns = array(); $values = array();
                            $columns = array('deleted');
                            $values = array("'1'");
                            $stock_update_id = $this->UpdateSQL($GLOBALS['stock_table'], $stock_id, $columns, $values, '');

                            if(preg_match("/^\d+$/", $stock_update_id)) {
                            }
                        }
                    }
                }
            }
            return $can_delete;
        }

        public function getProductBags($product_id, $godown_id, $brand_id, $quantity) {
            $select_query = "SELECT bag_count, bag_number, packing_material_name, packing_material,
                                    product_id, brand_id, quantity
                            FROM " . $GLOBALS['finished_production_table'] . "
                            WHERE FIND_IN_SET('$product_id', product_id)
                            AND FIND_IN_SET('$godown_id', godown_id)
                            AND FIND_IN_SET('$brand_id', brand_id)
                            AND FIND_IN_SET('$quantity', quantity)
                            AND deleted = 0
                            AND cancelled = 0";

            $list = $this->getQueryRecords($GLOBALS['finished_production_table'], $select_query);

            if (!empty($list)) {
                foreach ($list as $data) {
                    if (!empty($data['bag_count'])) {
                        $product_ids = explode(",", $data['product_id']);
                        $brand_ids = explode(",", $data['brand_id']);
                        $quantities = explode(",", $data['quantity']);
                        $bag_counts = explode(",", $data['bag_count']);
                        $bag_numbers = explode(",", $data['bag_number']);
                        $packing_material_id = explode(",", $data['packing_material']);
                        $packing_material_name = explode(",", $data['packing_material_name']);

                        for ($i = 0; $i < count($product_ids); $i++) {
                            if (
                                isset($product_ids[$i], $brand_ids[$i], $quantities[$i], $bag_counts[$i])
                                && $product_ids[$i] == $product_id
                                && $brand_ids[$i] == $brand_id
                                && $quantities[$i] == $quantity
                            ) {
                                $missing_bags = [];

                                for ($j = 0; $j < $bag_counts[$i]; $j++) {
                                    $bag_index = array_sum(array_slice($bag_counts, 0, $i)) + $j;
                                    if (isset($bag_numbers[$bag_index])) {
                                        $bag_id = $bag_numbers[$bag_index];
                                        $checkstocktable = $this->getTableColumnValue($GLOBALS['stock_table'], 'reel_weight', $bag_id, 'id');
                                        if (empty($checkstocktable)) {
                                            $missing_bags[] = $bag_id;
                                        }
                                    }
                                }
                                if (!empty($missing_bags)) {
                                    return [[
                                        'bag_count' => $bag_counts[$i],
                                        'missing_bag_ids' => $missing_bags,
                                        'packing_material_name' => $packing_material_name[$i],
                                        'packing_material' => $packing_material_id[$i]
                                    ]];
                                }
                            }
                        }
                    }
                }
            }

            return [];
        }

        public function getParentReelNo($product_id, $reel_no) {
            $select_query = "SELECT parent_reel FROM ".$GLOBALS['stock_table']." WHERE product_id = '".$product_id."' AND reel_no = '".$reel_no."' AND deleted = '0' ORDER BY id DESC LIMIT 1";
            $list = $this->getQueryRecords('', $select_query);
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['parent_reel'])) {
                        return $data['parent_reel'];
                    }
                }
            }
            return '';
        }
        public function getProductGodownBags($product_id,$godown_id,$brand_id){
            $return = 0; $select_query= ''; $where = ''; $bill = '';

            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where . " AND godown_id = '". $godown_id . "'";
                } else {
                    $where = " godown_id = '". $godown_id . "'";
                }
            }
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where . " AND product_type = '2'";
                } else {
                    $where = " product_type = '2'";
                }
            }
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where . " AND product_id = '". $product_id . "'";
                } else {
                    $where = " product_id = '". $product_id . "'";
                }
            }

            // $select_query = "SELECT * FROM " . $GLOBALS['stock_table'] . " WHERE ". $where . " AND deleted = '0'";
            $select_query = "
                SELECT * 
                FROM " . $GLOBALS['stock_table'] . " st
                WHERE " . $where . " 
                AND st.deleted = '0'
                AND NOT EXISTS (
                    SELECT 1 
                    FROM " . $GLOBALS['invoice_table'] . " hgi
                    WHERE FIND_IN_SET(st.bag_number, hgi.bag_number)
                    AND hgi.deleted = '0'
                ) group BY st.bag_number
            ";            
            // echo $select_query;

            if(!empty($select_query)) {
                $list = $this->getQueryRecords($GLOBALS['stock_table'], $select_query);
            }

            return $list;

        }

        public function DeleteReelGrinding($bill_unique_id,$reel) {
            $grinding_list = array(); 
            $can_delete = 1;
            if(empty($reel)) {
                $grinding_list = $this->getTableRecords($GLOBALS['grinding_table'], 'grinding_id', $bill_unique_id, '');
                if(!empty($grinding_list)) {
                    foreach($grinding_list as $glist) {
                    
                        if(!empty($glist['reel_number'])){
                            $reel_number = $glist['reel_number'];
                        }
                        if(!empty($glist['gsm_id'])){
                            $gsm_id = $glist['gsm_id'];
                        }
                        if(!empty($glist['reel_size_id'])){
                            $reel_size_id = $glist['reel_size_id'];
                        }
                        if(!empty($glist['prod_reel_number'])){
                            $prod_reel_number = explode(",", $glist['prod_reel_number']);
                            $prod_reel_number = array_reverse($prod_reel_number);
                            $product_count = count($prod_reel_number);
                        }
                        if(!empty($glist['prod_reel_weight'])){
                            $prod_reel_weight = explode(",", $glist['prod_reel_weight']);
                            $prod_reel_weight = array_reverse($prod_reel_weight);
                        }                                   
                    }
                }
                if(!empty($prod_reel_number)){
                    $where = "";
                    for($i=0; $i < count($prod_reel_number); $i++) {
                        if(!empty($prod_reel_number[$i])) {

                            $where = " reel_no like '%".$prod_reel_number[$i]."%' AND ";
                            $select_query = "SELECT * from ".$GLOBALS['rolling_cutting_table']." where ".$where." bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ORDER By id DESC";
                            $rolling_cutting_list = $this->getQueryRecords("", $select_query);
                        
                            if(!empty($rolling_cutting_list)) {
                                $can_delete = 0;
                            }
                        }
                    }
                }
            } else {
                $where = " reel_no like '%".$reel."%' AND ";
                $select_query = "SELECT * from ".$GLOBALS['rolling_cutting_table']." where ".$where." bill_company_id='".$GLOBALS['bill_company_id']."' AND deleted='0' ORDER By id DESC";
                $rolling_cutting_list = $this->getQueryRecords("", $select_query);
            
                if(!empty($rolling_cutting_list)) {
                    $can_delete = 0;
                }
            }

            return $can_delete;
        }
        public function getInwardQtyStock($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type) {
            $where = ""; $select_query = ""; $list = array(); $inward_unit = 0;

            if(!empty($bill_unique_id)) {
                if(!empty($where)) {
                    $where = $where." s.bill_unique_id != '".$bill_unique_id."' AND ";
                }
                else {
                    $where = " s.bill_unique_id != '".$bill_unique_id."' AND ";
                }
            }
            
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." s.godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " s.godown_id = '".$godown_id."' AND ";
                }
            }
            if(!empty($brand_id)) {
                if(!empty($where)) {
                    $where = $where." s.brand_id = '".$brand_id."' AND ";
                }
                else {
                    $where = " s.brand_id = '".$brand_id."' AND ";
                }
            }
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." s.product_id = '".$product_id."' AND ";
                }
                else {
                    $where = " s.product_id = '".$product_id."' AND ";
                }
            }
            if(!empty($gsm_id)) {
                if(!empty($where)) {
                    $where = $where." s.gsm_id = '".$gsm_id."' AND ";
                }
                else {
                    $where = " s.gsm_id = '".$gsm_id."' AND ";
                }
            }
            if(!empty($reel_id)) {
                if(!empty($where)) {
                    $where = $where." s.reel_id = '".$reel_id."' AND ";
                }
                else {
                    $where = " s.reel_id = '".$reel_id."' AND ";
                }
            }            
            if(!empty($reel_no)) {
                if(!empty($where)) {
                    $where = $where." s.reel_no = '".$reel_no."' AND ";
                }
                else {
                    $where = " s.reel_no = '".$reel_no."' AND ";
                }
            }            
            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." s.material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " s.material_type = '".$material_type."' AND ";
                }
            }                                    
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." s.product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " s.product_type = '".$product_type."' AND ";
                }
            }                                                
            if(!empty($unit_id)) {
                if(!empty($where)) {
                    $where = $where." s.unit_id = '".$unit_id."' AND ";
                }
                else {
                    $where = " s.unit_id = '".$unit_id."' AND ";
                }
            }
            if(!empty($where)) {
                $select_query = "
                    SELECT 
                        SUM(
                            CASE 
                                WHEN s.stock_type = 'Grinding' AND s.stock_action = 'Plus' 
                                THEN s.inward_unit / p.sub_unit_contains
                                ELSE s.inward_unit
                            END
                        ) AS inward_unit
                    FROM ".$GLOBALS['stock_table']." s
                    LEFT JOIN ".$GLOBALS['product_table']." p 
                        ON s.product_id = p.product_id
                    WHERE ".$where." s.deleted = '0'
                ";
                // echo $select_query;
                $list = $this->getQueryRecords('', $select_query);
            }
            else
            {
                $select_query = "SELECT SUM(inward_unit) as inward_unit FROM ".$GLOBALS['stock_table']." WHERE  deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            // echo $select_query;
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['inward_unit']) && $data['inward_unit'] != $GLOBALS['null_value']) {
                        $inward_unit = $data['inward_unit'];
                    }
                }
            }
            return $inward_unit;
        }        
        public function getOutwardQtyStock($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type) {
            $where = ""; $select_query = ""; $list = array(); $outward_unit = 0;

            if(!empty($bill_unique_id)) {
                if(!empty($where)) {
                    $where = $where." s.bill_unique_id != '".$bill_unique_id."' AND ";
                }
                else {
                    $where = " s.bill_unique_id != '".$bill_unique_id."' AND ";
                }
            }
            
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." s.godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " s.godown_id = '".$godown_id."' AND ";
                }
            }
            if(!empty($brand_id)) {
                if(!empty($where)) {
                    $where = $where." s.brand_id = '".$brand_id."' AND ";
                }
                else {
                    $where = " s.brand_id = '".$brand_id."' AND ";
                }
            }
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." s.product_id = '".$product_id."' AND ";
                }
                else {
                    $where = " s.product_id = '".$product_id."' AND ";
                }
            }
            if(!empty($gsm_id)) {
                if(!empty($where)) {
                    $where = $where." s.gsm_id = '".$gsm_id."' AND ";
                }
                else {
                    $where = " s.gsm_id = '".$gsm_id."' AND ";
                }
            }
            if(!empty($reel_id)) {
                if(!empty($where)) {
                    $where = $where." s.reel_id = '".$reel_id."' AND ";
                }
                else {
                    $where = " s.reel_id = '".$reel_id."' AND ";
                }
            }            
            if(!empty($reel_no)) {
                if(!empty($where)) {
                    $where = $where." s.reel_no = '".$reel_no."' AND ";
                }
                else {
                    $where = " s.reel_no = '".$reel_no."' AND ";
                }
            }            
            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." s.material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " s.material_type = '".$material_type."' AND ";
                }
            }                                    
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." s.product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " s.product_type = '".$product_type."' AND ";
                }
            }                                                
            if(!empty($unit_id)) {
                if(!empty($where)) {
                    $where = $where." s.unit_id = '".$unit_id."' AND ";
                }
                else {
                    $where = " s.unit_id = '".$unit_id."' AND ";
                }
            }
            if(!empty($where)) {
                $select_query = "
                    SELECT 
                        SUM(
                            CASE 
                                WHEN s.stock_type = 'Rolling & Cutting' AND s.stock_action = 'Minus' 
                                THEN s.outward_unit / p.sub_unit_contains
                                ELSE s.outward_unit
                            END
                        ) AS outward_unit
                    FROM ".$GLOBALS['stock_table']." s
                    LEFT JOIN ".$GLOBALS['product_table']." p 
                        ON s.product_id = p.product_id
                    WHERE ".$where." s.deleted = '0'
                ";
                $list = $this->getQueryRecords('', $select_query);
            }
            else
            {
                $select_query = "SELECT SUM(outward_unit) as outward_unit FROM ".$GLOBALS['stock_table']." WHERE  deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            // echo $select_query;
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['outward_unit']) && $data['outward_unit'] != $GLOBALS['null_value']) {
                        $outward_unit = $data['outward_unit'];
                    }
                }
            }
            return $outward_unit;
        }          
        public function getInwardQtyInvoice($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type,$bag_number) {
            $where = ""; $select_query = ""; $list = array(); $inward_unit = 0;

            if(!empty($bill_unique_id)) {
                if(!empty($where)) {
                    $where = $where." bill_unique_id != '".$bill_unique_id."' AND ";
                }
                else {
                    $where = " bill_unique_id != '".$bill_unique_id."' AND ";
                }
            }
            
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " godown_id = '".$godown_id."' AND ";
                }
            }
            if(!empty($brand_id)) {
                if(!empty($where)) {
                    $where = $where." brand_id = '".$brand_id."' AND ";
                }
                else {
                    $where = " brand_id = '".$brand_id."' AND ";
                }
            }
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." product_id = '".$product_id."' AND ";
                }
                else {
                    $where = " product_id = '".$product_id."' AND ";
                }
            }
            if(!empty($gsm_id)) {
                if(!empty($where)) {
                    $where = $where." gsm_id = '".$gsm_id."' AND ";
                }
                else {
                    $where = " gsm_id = '".$gsm_id."' AND ";
                }
            }
            if(!empty($reel_id)) {
                if(!empty($where)) {
                    $where = $where." reel_id = '".$reel_id."' AND ";
                }
                else {
                    $where = " reel_id = '".$reel_id."' AND ";
                }
            }            
            if(!empty($reel_no)) {
                if(!empty($where)) {
                    $where = $where." reel_no = '".$reel_no."' AND ";
                }
                else {
                    $where = " reel_no = '".$reel_no."' AND ";
                }
            }            
            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " material_type = '".$material_type."' AND ";
                }
            }                                    
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " product_type = '".$product_type."' AND ";
                }
            }                                                
            if(!empty($unit_id)) {
                if(!empty($where)) {
                    $where = $where." unit_id = '".$unit_id."' AND ";
                }
                else {
                    $where = " unit_id = '".$unit_id."' AND ";
                }
            }
            if(!empty($bag_number)) {
                if(!empty($where)) {
                    $where = $where." bag_number = '".$bag_number."' AND ";
                }
                else {
                    $where = " bag_number = '".$bag_number."' AND ";
                }
            }            
            if(!empty($where)) {
                $select_query = "SELECT SUM(inward_unit) as inward_unit FROM ".$GLOBALS['stock_table']." WHERE ".$where." deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            else
            {
                $select_query = "SELECT SUM(inward_unit) as inward_unit FROM ".$GLOBALS['stock_table']." WHERE  deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['inward_unit']) && $data['inward_unit'] != $GLOBALS['null_value']) {
                        $inward_unit = $data['inward_unit'];
                    }
                }
            }
            return $inward_unit;
        }        
        public function getOutwardQtyInvoice($bill_unique_id,$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,$reel_no,$brand_id,$material_type,$product_type,$bag_number) {
            $where = ""; $select_query = ""; $list = array(); $outward_unit = 0;

            if(!empty($bill_unique_id)) {
                if(!empty($where)) {
                    $where = $where." bill_unique_id != '".$bill_unique_id."' AND ";
                }
                else {
                    $where = " bill_unique_id != '".$bill_unique_id."' AND ";
                }
            }
            
            if(!empty($godown_id)) {
                if(!empty($where)) {
                    $where = $where." godown_id = '".$godown_id."' AND ";
                }
                else {
                    $where = " godown_id = '".$godown_id."' AND ";
                }
            }
            if(!empty($brand_id)) {
                if(!empty($where)) {
                    $where = $where." brand_id = '".$brand_id."' AND ";
                }
                else {
                    $where = " brand_id = '".$brand_id."' AND ";
                }
            }
            if(!empty($product_id)) {
                if(!empty($where)) {
                    $where = $where." product_id = '".$product_id."' AND ";
                }
                else {
                    $where = " product_id = '".$product_id."' AND ";
                }
            }
            if(!empty($gsm_id)) {
                if(!empty($where)) {
                    $where = $where." gsm_id = '".$gsm_id."' AND ";
                }
                else {
                    $where = " gsm_id = '".$gsm_id."' AND ";
                }
            }
            if(!empty($reel_id)) {
                if(!empty($where)) {
                    $where = $where." reel_id = '".$reel_id."' AND ";
                }
                else {
                    $where = " reel_id = '".$reel_id."' AND ";
                }
            }            
            if(!empty($reel_no)) {
                if(!empty($where)) {
                    $where = $where." reel_no = '".$reel_no."' AND ";
                }
                else {
                    $where = " reel_no = '".$reel_no."' AND ";
                }
            }            
            if(!empty($material_type)) {
                if(!empty($where)) {
                    $where = $where." material_type = '".$material_type."' AND ";
                }
                else {
                    $where = " material_type = '".$material_type."' AND ";
                }
            }                                    
            if(!empty($product_type)) {
                if(!empty($where)) {
                    $where = $where." product_type = '".$product_type."' AND ";
                }
                else {
                    $where = " product_type = '".$product_type."' AND ";
                }
            }                                                
            if(!empty($unit_id)) {
                if(!empty($where)) {
                    $where = $where." unit_id = '".$unit_id."' AND ";
                }
                else {
                    $where = " unit_id = '".$unit_id."' AND ";
                }
            }
            if(!empty($bag_number)) {
                if(!empty($where)) {
                    $where = $where." bag_number = '".$bag_number."' AND ";
                }
                else {
                    $where = " bag_number = '".$bag_number."' AND ";
                }
            }                        
            if(!empty($where)) {
                $select_query = "SELECT SUM(outward_unit) as outward_unit FROM ".$GLOBALS['stock_table']." WHERE ".$where." deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            else
            {
                $select_query = "SELECT SUM(outward_unit) as outward_unit FROM ".$GLOBALS['stock_table']." WHERE  deleted = '0'";
                $list = $this->getQueryRecords('', $select_query);
            }
            // echo $select_query;
            if(!empty($list)) {
                foreach($list as $data) {
                    if(!empty($data['outward_unit']) && $data['outward_unit'] != $GLOBALS['null_value']) {
                        $outward_unit = $data['outward_unit'];
                    }
                }
            }
            return $outward_unit;
        }          
    }
?>