<?php

include("../include_user_check_and_files.php");
include("../include/number2words.php");

$view_stock_adjustment_id = "";
if (isset($_REQUEST['view_stock_adjustment_id'])) {
    $view_stock_adjustment_id = $_REQUEST['view_stock_adjustment_id'];
} else {
    header("Location: ../stock_adjustment.php");
    exit;
}


$from_date = date('Y-m-d', strtotime('-7 days')); $to_date = date('Y-m-d');
$bill_number = ""; $stock_adjustment_date = date('Y-m-d');
$stock_adjustment_number = "";
$product_ids = array(); $product_names = array(); $unit_ids = array(); $unit_names = array();
$total_amount = 0;  $stock_adjustment_list = array(); $location_ids =array(); $brand_ids =array(); $total_quantity = 0; $brand_names = array();
$quantity_values = array(); $company_name = "";  $stock_action = ""; $remarks = ""; $total_case_contains = 0; $cancelled = 0;
$product_type = ""; $material_type = ""; $gsm_name = array(); $gsm_id = array(); $reel_no = array(); $reel_id = array(); $reel_name = array();

if (!empty($view_stock_adjustment_id)) {
    $stock_adjustment_list = array();
    $stock_adjustment_list = $obj->getTableRecords($GLOBALS['stock_adjustment_table'], 'stock_adjustment_id', $view_stock_adjustment_id, '');
            
    if (!empty($stock_adjustment_list)) {
        foreach ($stock_adjustment_list as $data) {
            if(!empty($data['entry_date'])) {
                $entry_date = date('Y-m-d', strtotime($data['entry_date']));
            }
            if(!empty($data['stock_adjustment_number']) && $data['stock_adjustment_number'] != $GLOBALS['null_value']) {
                $stock_adjustment_number = $data['stock_adjustment_number'];
            }
            if(!empty($data['stock_adjustment_date'])) {
                $stock_adjustment_date = date('Y-m-d', strtotime($data['stock_adjustment_date']));
            }
            if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                $location_ids = $data['godown_id'];
                $location_ids = explode(",", $location_ids);
                // $location_ids = array_reverse($location_ids);
            }
            if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                $brand_ids = $data['brand_id'];
                $brand_ids = explode(",", $brand_ids);
                // $brand_ids = array_reverse($brand_ids);
            }
            if(!empty($data['brand_name']) && $data['brand_name'] != $GLOBALS['null_value']) {
                $brand_names = $data['brand_name'];
                $brand_names = explode(",", $brand_names);
                // $brand_names = array_reverse($brand_names);
            }
            if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                $product_ids = $data['product_id'];
                $product_ids = explode(",", $product_ids);
                $product_count = count($product_ids);
                // $product_ids = array_reverse($product_ids);
            }
            if(!empty($data['unit_id']) && $data['unit_id'] != $GLOBALS['null_value']) {
                $unit_ids = $data['unit_id'];
                $unit_ids = explode(",", $unit_ids);
                // $unit_ids = array_reverse($unit_ids);
            }
            if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                $godown_ids = $data['godown_id'];
                $godown_ids = explode(",", $godown_ids);
                // $godown_ids = array_reverse($godown_ids);
            }
            if(!empty($data['product_name']) && $data['product_name'] != $GLOBALS['null_value']) {
                $product_names = $data['product_name'];
                $product_names = explode(",", $product_names);
                // $product_names = array_reverse($product_names);
            }
            if(!empty($data['unit_name']) && $data['unit_name'] != $GLOBALS['null_value']) {
                $unit_names = $data['unit_name'];
                $unit_names = explode(",", $unit_names);
                // $unit_names = array_reverse($unit_names);
            }
            if(!empty($data['godown_name']) && $data['godown_name'] != $GLOBALS['null_value']) {
                $godown_names = $data['godown_name'];
                $godown_names = explode(",", $godown_names);
                // $godown_names = array_reverse($godown_names);
            }
            if(!empty($data['unit_type']) && $data['unit_type'] != $GLOBALS['null_value']) {
                $unit_types = $data['unit_type'];
                $unit_types = explode(",", $unit_types);
                // $unit_types = array_reverse($unit_types);
            }
            if(!empty($data['quantity']) && $data['quantity'] != $GLOBALS['null_value']) {
                $quantity_values = $data['quantity'];
                $quantity_values = explode(",", $quantity_values);
                // $quantity_values = array_reverse($quantity_values);
            }

            if(!empty($data['stock_action']) && $data['stock_action'] != $GLOBALS['null_value']) {
                $stock_action = $data['stock_action'];
                $stock_action = explode(",", $stock_action);
                // $stock_action = array_reverse($stock_action);
            }
            if(!empty($data['remarks']) && $data['remarks'] != $GLOBALS['null_value']) {
                $remarks = $data['remarks'];
                $remarks = $obj->encode_decode('decrypt', $remarks);
            }

            if(!empty($data['cancelled']) && $data['cancelled'] != $GLOBALS['null_value']) {
                $cancelled = $data['cancelled'];
            }

            if(!empty($data['product_type']) && $data['product_type'] != $GLOBALS['null_value']) {
                $product_type = $data['product_type'];
            }

            if(!empty($data['material_type']) && $data['material_type'] != $GLOBALS['null_value']) {
                $material_type = $data['material_type'];
            }

            if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) {
                $reel_no = $data['reel_no'];
                $reel_no = explode(",", $reel_no);
                // $reel_no = array_reverse($reel_no);
            }                
            if(!empty($data['gsm_id']) && $data['gsm_id'] != $GLOBALS['null_value']) {
                $gsm_id = $data['gsm_id'];
                $gsm_id = explode(",", $gsm_id);
                // $gsm_id = array_reverse($gsm_id);
            } 
            if(!empty($data['gsm_name']) && $data['gsm_name'] != $GLOBALS['null_value']) {
                $gsm_name = $data['gsm_name'];
                $gsm_name = explode(",", $gsm_name);
                // $gsm_name = array_reverse($gsm_name);
            } 
            if(!empty($data['reel_name']) && $data['reel_name'] != $GLOBALS['null_value']) {
                $reel_name = $data['reel_name'];
                $reel_name = explode(",", $reel_name);
                // $reel_name = array_reverse($reel_name);
            }
            if(!empty($data['reel_id']) && $data['reel_id'] != $GLOBALS['null_value']) {
                $reel_id = $data['reel_id'];
                $reel_id = explode(",", $reel_id);
                // $reel_id = array_reverse($reel_id);
            } 

            
            if(!empty($company_details)){
                for($n=0;$n<count($company_details);$n++){
                    if($company_details[$p] != "NULL"){
                        $company_name = $company_details[$p];
                    }
                }
            }
        }
    }


    $company_name = "";
    $company_name = $obj->getTableColumnValue($GLOBALS['company_table'], 'primary_company', '1', 'name');
    if(!empty($company_name) && $company_name != $GLOBALS['null_value']){
        $company_name = html_entity_decode($obj->encode_decode('decrypt', $company_name));
    }


    require_once('../fpdf/AlphaPDF.php');
    $pdf = new AlphaPDF('P', 'mm', 'A4');
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);
    $pdf->SetTitle('Stock Adjustment');
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFont('Arial', 'BI', 10);

    $height = 0;
    $display = '';
    $y2 = $pdf->GetY();
    $y = $pdf->GetY();

    $file_name="Stock Adjustment";
    include("rpt_header.php");
    if($cancelled == '0'){
        include("rpt_watermark.php");
    }
    if($cancelled == '1') {
        if(file_exists('../include/images/cancelled.jpg')) {
            $pdf->SetAlpha(0.3);
            $pdf->Image('../include/images/cancelled.jpg',45,110,125,70);
            $pdf->SetAlpha(1);
        }
    }

    $bill_to_y = $pdf->GetY();
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetX(10);
    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
    $pdf->Cell(90, 4, 'Stock Adjustment Date : ', 0, 0, 'L', 0);
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetX(50);
    $pdf->Cell(20, 4,date('d-m-Y',strtotime($stock_adjustment_date)), 0, 1, 'L', 0);
    $pdf->Cell(0, 2, '', 0, 1, 'L', 0);

    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetX(12);



    $bill_to_y1 = $pdf->GetY();

    $pdf->SetY($bill_to_y);
    $pdf->SetFont('Arial', 'B', 10);

    $pdf->Cell(0, 1, '', 0, 1, 'C', 0);

    $pdf->SetFont('Arial', '', 9);

    $pdf->SetX(110);
    $pdf->SetFont('Arial', 'B', 9);

    $pdf->Cell(95, 4, 'Stock Adjustment No : ', 0, 0, 'L', 0);

    $pdf->SetFont('Arial', '', 10);
    $pdf->SetX(145);
    $pdf->Cell(20, 4, $stock_adjustment_number, 0, 1, 'L', 0);
    $bill_to_y2 = $pdf->GetY();
    $y_array = array($bill_to_y1, $bill_to_y2);
    $max_bill_y = max($y_array);
    $pdf->SetY($bill_to_y);
    $pdf->SetX(10);
    $pdf->cell(0, ($max_bill_y - $bill_to_y), '', 1, 1, 'L', 0);

    $header_height = $max_bill_y - 10;
    if ($header_height > 55) {
        $height -= ($header_height - 45);
    }
    $address_height = $max_bill_y - $bill_to_y;

    $starting_y = $pdf->GetY();
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->SetFillColor(101,114,122);
    $pdf->SetTextColor(255,255,255);
    $pdf->SetX(10);

    if($product_type == '1' && $material_type == '1'){
        $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
        $pdf->Cell(30, 7, 'Godown', 1, 0, 'C', 1);
        $pdf->Cell(40, 7, 'Products', 1, 0, 'C', 1);
        $pdf->Cell(20, 7, 'Reel No', 1, 0, 'C', 1);
        $pdf->Cell(20, 7, 'Gsm', 1, 0, 'C', 1);
        $pdf->Cell(20, 7, 'Reel Size', 1, 0, 'C', 1);
        $pdf->Cell(20, 7, 'Unit', 1, 0, 'C', 1);
        $pdf->Cell(15, 7, 'Qty', 1, 0, 'C', 1);
        $pdf->MultiCell(15, 3.5, 'Stock Action', 1, 'C', 1);
    } elseif($product_type == '1' && $material_type != '1'){
        $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
        $pdf->Cell(40, 7, 'Godown', 1, 0, 'C', 1);
        $pdf->Cell(40, 7, 'Products', 1, 0, 'C', 1);
        $pdf->Cell(40, 7, 'Unit', 1, 0, 'C', 1);
        $pdf->Cell(30, 7, 'Qty', 1, 0, 'C', 1);
        $pdf->Cell(30, 7, 'Stock Action', 1, 1, 'C', 1);
    } else{
        $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
        $pdf->Cell(30, 7, 'Brand', 1, 0, 'C', 1);
        $pdf->Cell(30, 7, 'Godown', 1, 0, 'C', 1);
        $pdf->Cell(40, 7, 'Products', 1, 0, 'C', 1);
        $pdf->Cell(30, 7, 'Unit', 1, 0, 'C', 1);
        $pdf->Cell(25, 7, 'Qty', 1, 0, 'C', 1);
        $pdf->Cell(25, 7, 'Stock Action', 1, 1, 'C', 1);
    }

    $pdf->SetTextColor(0,0,0);
    

    $pdf->SetFont('Arial', '', 8);
    $product_y = $pdf->GetY();

    $y_axis = $pdf->GetY();
    $s_no = 1;
    $net_amount = 0;
    $footer_height = 0;


    $footer_height += 25;
    $total_pages = array(1); $total_unit = 0; $total_subunit = 0;
    $page_number = 1;
    $last_count = 0;

    if (!empty($view_stock_adjustment_id) && !empty($product_ids)) {
        for ($p = 0; $p < count($product_ids); $p++) {

            if ($pdf->GetY() >= 265) {
                $y = $pdf->GetY();
                $pdf->SetY($y_axis);
                $pdf->SetX(10);
            
                // $pdf->Cell(10, 277 - $y_axis, '', 1, 0, 'C', 0);
                // $pdf->Cell(40, 277 - $y_axis, '', 1, 0, 'C', 0);
                // $pdf->Cell(40, 277 - $y_axis, '', 1, 0, 'C', 0);
                // $pdf->Cell(40, 277 - $y_axis, '', 1, 0, 'C', 0);
                // $pdf->Cell(30, 277 - $y_axis, '', 1, 0, 'C', 0);
                // $pdf->Cell(30, 277 - $y_axis, '', 1, 1, 'C', 0);
                    
            
                $pdf->SetFont('Arial', 'B', 9);

                $next_page = $pdf->PageNo() + 1;
                $pdf->SetFont('Arial','I',7);
                $pdf->SetY(-15);
                $pdf->SetX(10);
                $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

                $pdf->AddPage();
                $pdf->SetAutoPageBreak(false);

                $page_number += 1;
                $total_pages[] = $page_number;
                $last_count = $p + 1;
                $pdf->SetTitle('Stock Adjustment');
                $pdf->SetFont('Arial', 'B', 10);

                $y2 = $pdf->GetY();
                $y = $pdf->GetY();
                $pdf->SetFont('Arial', 'B', 12);
                $pdf->SetY(11);
        
                $file_name="Stock Adjustment";
                include("rpt_header.php");
                if($cancelled == '0'){
                    include("rpt_watermark.php");
                }
                if($cancelled == '1') {
                    if(file_exists('../include/images/cancelled.jpg')) {
                        $pdf->SetAlpha(0.3);
                        $pdf->Image('../include/images/cancelled.jpg',45,110,125,70);
                        $pdf->SetAlpha(1);
                    }
                }
                

                $bill_to_y = $pdf->GetY();
                $pdf->SetFont('Arial', 'B', 9);
                $pdf->SetX(10);
                $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
                $pdf->Cell(90, 4, 'Stock Adjustment Date : ', 0, 0, 'L', 0);
                $pdf->SetFont('Arial', '', 9);
                $pdf->SetX(50);
                $pdf->Cell(20, 4, date('d-m-Y',strtotime($stock_adjustment_date)), 0, 1, 'L', 0);
                $pdf->Cell(0, 2, '', 0, 1, 'L', 0);
    
                $pdf->SetFont('Arial', 'B', 9);
                $pdf->SetX(12);
        

                $bill_to_y1 = $pdf->GetY();

                $pdf->SetY($bill_to_y);
                $pdf->SetFont('Arial', 'B', 10);

                $pdf->Cell(0, 1, '', 0, 1, 'C', 0);

                $pdf->SetFont('Arial', '', 10);
        
                $pdf->SetX(110);
                $pdf->SetFont('Arial', 'B', 9);
                $pdf->Cell(95, 4, 'Stock Adjustment No : ', 0, 0, 'L', 0);

                $pdf->SetFont('Arial', '', 10);
                $pdf->SetX(145);
                $pdf->Cell(20, 4, $stock_adjustment_number, 0, 1, 'L', 0);

                $bill_to_y2 = $pdf->GetY();
                $y_array = array($bill_to_y1, $bill_to_y2);
                $max_bill_y = max($y_array);
                $pdf->SetY($bill_to_y);
                $pdf->SetX(10);
                $pdf->cell(0, ($max_bill_y - $bill_to_y), '', 1, 1, 'L', 0);

        

                $starting_y = $pdf->GetY();
                $pdf->SetFont('Arial', 'B', 8);
                $pdf->SetFillColor(101,114,122);
                $pdf->SetTextColor(255,255,255);
                $pdf->SetX(10);
                if($product_type == '1' && $material_type == '1'){
                    $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
                    $pdf->Cell(30, 7, 'Godown', 1, 0, 'C', 1);
                    $pdf->Cell(40, 7, 'Products', 1, 0, 'C', 1);
                    $pdf->Cell(20, 7, 'Reel No', 1, 0, 'C', 1);
                    $pdf->Cell(20, 7, 'Gsm', 1, 0, 'C', 1);
                    $pdf->Cell(20, 7, 'Reel Size', 1, 0, 'C', 1);
                    $pdf->Cell(20, 7, 'Unit', 1, 0, 'C', 1);
                    $pdf->Cell(15, 7, 'Qty', 1, 0, 'C', 1);
                    $pdf->MultiCell(15, 3.5, 'Stock Action', 1, 'C', 1);
                } elseif($product_type == '1' && $material_type != '1'){
                    $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
                    $pdf->Cell(40, 7, 'Godown', 1, 0, 'C', 1);
                    $pdf->Cell(40, 7, 'Products', 1, 0, 'C', 1);
                    $pdf->Cell(40, 7, 'Unit', 1, 0, 'C', 1);
                    $pdf->Cell(30, 7, 'Qty', 1, 0, 'C', 1);
                    $pdf->Cell(30, 7, 'Stock Action', 1, 1, 'C', 1);
                } else{
                    $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
                    $pdf->Cell(30, 7, 'Brand', 1, 0, 'C', 1);
                    $pdf->Cell(30, 7, 'Godown', 1, 0, 'C', 1);
                    $pdf->Cell(40, 7, 'Products', 1, 0, 'C', 1);
                    $pdf->Cell(30, 7, 'Unit', 1, 0, 'C', 1);
                    $pdf->Cell(25, 7, 'Qty', 1, 0, 'C', 1);
                    $pdf->Cell(25, 7, 'Stock Action', 1, 1, 'C', 1);
                }
                $pdf->SetTextColor(0,0,0);
                
                
                
                $pdf->SetFont('Arial', '', 8);
                $product_y = $pdf->GetY();

                // $y_axis = $pdf->GetY();
            }
            $quantity_values[$p] = trim($quantity_values[$p]);
            
            $product_names[$p] = trim($product_names[$p]);
            $unit_names[$p] = trim($unit_names[$p]);
            $stock_action[$p] = trim($stock_action[$p]);

            if(!empty($stock_action[$p])){
                if($stock_action[$p] == "1"){
                    $stock_action[$p] = "Plus";
                } elseif ($stock_action[$p] == "2"){
                    $stock_action[$p] = "Minus";
                }
            }

            $name_y = ""; $godown_y = ""; $brand_y = ""; $gsm_name_y = ""; $reel_no_y = ""; $reel_name_y = ""; $unit_y = ""; $qty_y = ""; $action_y = "";
        
        
            $y = $pdf->GetY();
            $pdf->SetY($product_y);
            $pdf->SetX(10);
            $pdf->Cell(10, 6, $s_no, 0, 0, 'C', 0);

            if($product_type == '1' && $material_type == '1'){
                $pdf->SetY($product_y);
                $pdf->SetX(20);
                $pdf->MultiCell(30, 6, html_entity_decode($obj->encode_decode("decrypt", $godown_names[$p])), 0, 'L');
                $godown_y= $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(50);
                $pdf->MultiCell(40, 6, html_entity_decode($obj->encode_decode("decrypt", $product_names[$p])), 0, 'L');
                $name_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(90);
                $pdf->MultiCell(20, 6,$reel_no[$p], 0, 'R');
                $reel_no_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(110);
                $pdf->MultiCell(20, 6,$obj->encode_decode('decrypt', $gsm_name[$p]), 0, 'R');
                $gsm_name_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(130);
                $pdf->MultiCell(20, 6,$obj->encode_decode('decrypt', $reel_name[$p]), 0, 'R');
                $reel_name_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(150);
                $pdf->MultiCell(20, 6,$obj->encode_decode('decrypt', $unit_names[$p]), 0, 'C');
                $unit_y = $pdf->GetY() - $product_y;

                
                $pdf->SetY($product_y);
                $pdf->SetX(170);
                $pdf->MultiCell(15, 6,$quantity_values[$p], 0, 'R');
                $qty_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(185);
                $pdf->MultiCell(15, 6,$stock_action[$p], 1, 'C');
                $action_y = $pdf->GetY() - $product_y;

            } elseif($product_type == '1' && $material_type != '1'){
                $pdf->SetY($product_y);
                $pdf->SetX(20);
                $pdf->MultiCell(40, 6, html_entity_decode($obj->encode_decode("decrypt", $godown_names[$p])), 0, 'L');
                $godown_y= $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(60);
                $pdf->MultiCell(40, 6, html_entity_decode($obj->encode_decode("decrypt", $product_names[$p])), 0, 'L');
                $name_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(100);
                $pdf->MultiCell(40, 6,$obj->encode_decode('decrypt', $unit_names[$p]), 0, 'C');
                $unit_y = $pdf->GetY() - $product_y;

                
                $pdf->SetY($product_y);
                $pdf->SetX(140);
                $pdf->MultiCell(30, 6,$quantity_values[$p], 0, 'R');
                $qty_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(170);
                $pdf->MultiCell(30, 6,$stock_action[$p], 1, 'C');
                $action_y = $pdf->GetY() - $product_y;

            } else {
                $pdf->SetY($product_y);
                $pdf->SetX(20);
                $pdf->MultiCell(30, 6, html_entity_decode($obj->encode_decode("decrypt", $brand_names[$p])), 0, 'C');
                $brand_y= $pdf->GetY() - $product_y;
                
                $pdf->SetY($product_y);
                $pdf->SetX(50);
                $pdf->MultiCell(30, 6, html_entity_decode($obj->encode_decode("decrypt", $godown_names[$p])), 0, 'L');
                $godown_y= $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(80);
                $pdf->MultiCell(40, 6, html_entity_decode($obj->encode_decode("decrypt", $product_names[$p])), 0, 'L');
                $name_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(120);
                $pdf->MultiCell(30, 6,$obj->encode_decode('decrypt', $unit_names[$p]), 0, 'C');
                $unit_y = $pdf->GetY() - $product_y;

                
                $pdf->SetY($product_y);
                $pdf->SetX(150);
                $pdf->MultiCell(25, 6,$quantity_values[$p], 0, 'R');
                $qty_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(175);
                $pdf->MultiCell(25, 6,$stock_action[$p], 1, 'C');
                $action_y = $pdf->GetY() - $product_y;
            }

            $y_array = array($name_y, $unit_y,$godown_y, $qty_y, $action_y,$brand_y,$reel_name_y,$reel_no_y,$gsm_name_y);
            $product_max = max($y_array);

            $pdf->SetY($product_y);
            $pdf->SetX(10);
            if($product_type == '1' && $material_type == '1'){
                $pdf->Cell(10,$product_max,'',1,0,'C');
                $pdf->SetX(20);
                $pdf->Cell(30,$product_max,'',1,0,'C');
                $pdf->SetX(50);
                $pdf->Cell(40,$product_max,'',1,0,'C');
                $pdf->SetX(90);
                $pdf->Cell(20,$product_max,'',1,0,'C');
                $pdf->SetX(110);
                $pdf->Cell(20,$product_max,'',1,0,'C');
                $pdf->SetX(130);
                $pdf->Cell(20,$product_max,'',1,0,'C');
                $pdf->SetX(150);
                $pdf->Cell(20,$product_max,'',1,0,'C');
                $pdf->SetX(170);
                $pdf->Cell(15,$product_max,'',1,0,'C');
                $pdf->SetX(185);
                $pdf->Cell(15,$product_max,'',1,1,'C');
            } elseif($product_type == '1' && $material_type != '1'){
                $pdf->Cell(10,$product_max,'',1,0,'C');
                $pdf->SetX(20);
                $pdf->Cell(40,$product_max,'',1,0,'C');
                $pdf->SetX(60);
                $pdf->Cell(40,$product_max,'',1,0,'C');
                $pdf->SetX(100);
                $pdf->Cell(40,$product_max,'',1,0,'C');
                $pdf->SetX(140);
                $pdf->Cell(30,$product_max,'',1,0,'C');
                $pdf->SetX(170);
                $pdf->Cell(30,$product_max,'',1,1,'C');
            } else {
                $pdf->Cell(10,$product_max,'',1,0,'C');
                $pdf->SetX(20);
                $pdf->Cell(30,$product_max,'',1,0,'C');
                $pdf->SetX(50);
                $pdf->Cell(30,$product_max,'',1,0,'C');
                $pdf->SetX(80);
                $pdf->Cell(40,$product_max,'',1,0,'C');
                $pdf->SetX(120);
                $pdf->Cell(30,$product_max,'',1,0,'C');
                $pdf->SetX(150);
                $pdf->Cell(25,$product_max,'',1,0,'C');
                $pdf->SetX(175);
                $pdf->Cell(25,$product_max,'',1,1,'C');
            }
            

            $product_y += $product_max;
            $s_no++;

            $total_quantity += $quantity_values[$p];
            

        }
    }

    $end_y = $pdf->GetY();

    $last_page_count = $s_no - $last_count;

    if (($footer_height + $end_y) > 270) {
        $y = $pdf->GetY();
        $pdf->SetY($y_axis);
        $pdf->SetX(10);

        if($product_type == '1' && $material_type == '1'){
            $pdf->Cell(10,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(20);
            $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(50);
            $pdf->Cell(40,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(90);
            $pdf->Cell(20,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(110);
            $pdf->Cell(20,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(130);
            $pdf->Cell(20,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(150);
            $pdf->Cell(20,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(170);
            $pdf->Cell(15,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(185);
            $pdf->Cell(15,270 - $y_axis,'',1,1,'C');
        } elseif($product_type == '1' && $material_type != '1'){
            $pdf->Cell(10,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(20);
            $pdf->Cell(40,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(60);
            $pdf->Cell(40,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(100);
            $pdf->Cell(40,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(140);
            $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(170);
            $pdf->Cell(30,270 - $y_axis,'',1,1,'C');
        } else {
            $pdf->Cell(10,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(20);
            $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(50);
            $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(80);
            $pdf->Cell(40,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(120);
            $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(150);
            $pdf->Cell(25,270 - $y_axis,'',1,0,'C');
            $pdf->SetX(175);
            $pdf->Cell(25,270 - $y_axis,'',1,1,'C');
        }
    

        $pdf->SetFont('Arial','I',7);
        $pdf->SetY(-15);
        $pdf->SetX(10);
        $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(false);

        $pdf->SetTitle('Stock Adjustment');
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFont('Arial', 'BI', 10);
    


        $y2 = $pdf->GetY();
        $y = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetY(11);
        
        $file_name="Stock Adjustment";
        include("rpt_header.php");
        if($cancelled == '0'){
            include("rpt_watermark.php");
        }
        if($cancelled == '1') {
            if(file_exists('../include/images/cancelled.jpg')) {
                $pdf->SetAlpha(0.3);
                $pdf->Image('../include/images/cancelled.jpg',45,110,125,70);
                $pdf->SetAlpha(1);
            }
        }
        
        $bill_to_y = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetX(10);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
        $pdf->Cell(90, 4, 'Stock Adjustment Date : ', 0, 0, 'L', 0);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetX(50);
        $pdf->Cell(20, 4, date('d-m-Y',strtotime($stock_adjustment_date)), 0, 1, 'L', 0);
        $pdf->Cell(0, 2, '', 0, 1, 'L', 0);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetX(12);


        $bill_to_y1 = $pdf->GetY();

        $pdf->SetY($bill_to_y);
        $pdf->SetFont('Arial', 'B', 10);

        $pdf->Cell(0, 1, '', 0, 1, 'C', 0);

        $pdf->SetFont('Arial', '', 10);

        $pdf->SetX(110);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(95, 4, 'Stock Adjustment No : ', 0, 0, 'L', 0);

        $pdf->SetFont('Arial', '', 10);
        $pdf->SetX(145);
        $pdf->Cell(20, 4, $stock_adjustment_number, 0, 1, 'L', 0);

        $bill_to_y2 = $pdf->GetY();
        $y_array = array($bill_to_y1, $bill_to_y2);
        $max_bill_y = max($y_array);
        $pdf->SetY($bill_to_y);
        $pdf->SetX(10);
        $pdf->cell(0, ($max_bill_y - $bill_to_y), '', 1, 1, 'L', 0);


        $starting_y = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetFillColor(101,114,122);
        $pdf->SetTextColor(255,255,255);
        $pdf->SetX(10);
        if($product_type == '1' && $material_type == '1'){
            $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
            $pdf->Cell(30, 7, 'Godown', 1, 0, 'C', 1);
            $pdf->Cell(40, 7, 'Products', 1, 0, 'C', 1);
            $pdf->Cell(20, 7, 'Reel No', 1, 0, 'C', 1);
            $pdf->Cell(20, 7, 'Gsm', 1, 0, 'C', 1);
            $pdf->Cell(20, 7, 'Reel Size', 1, 0, 'C', 1);
            $pdf->Cell(20, 7, 'Unit', 1, 0, 'C', 1);
            $pdf->Cell(15, 7, 'Qty', 1, 0, 'C', 1);
            $pdf->MultiCell(15, 3.5, 'Stock Action', 1, 'C', 1);
        } elseif($product_type == '1' && $material_type != '1'){
            $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
            $pdf->Cell(40, 7, 'Godown', 1, 0, 'C', 1);
            $pdf->Cell(40, 7, 'Products', 1, 0, 'C', 1);
            $pdf->Cell(40, 7, 'Unit', 1, 0, 'C', 1);
            $pdf->Cell(30, 7, 'Qty', 1, 0, 'C', 1);
            $pdf->Cell(30, 7, 'Stock Action', 1, 1, 'C', 1);
        } else{
            $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
            $pdf->Cell(30, 7, 'Brand', 1, 0, 'C', 1);
            $pdf->Cell(30, 7, 'Godown', 1, 0, 'C', 1);
            $pdf->Cell(40, 7, 'Products', 1, 0, 'C', 1);
            $pdf->Cell(30, 7, 'Unit', 1, 0, 'C', 1);
            $pdf->Cell(25, 7, 'Qty', 1, 0, 'C', 1);
            $pdf->Cell(25, 7, 'Stock Action', 1, 1, 'C', 1);
        }
        $pdf->SetTextColor(0,0,0);
        
            
        
        $pdf->SetFont('Arial', '', 8);

        $y_axis = $pdf->GetY();
        $content_height = 270 - $footer_height;

        $pdf->SetY($y_axis);
        $pdf->SetX(10);

        if($product_type == '1' && $material_type == '1'){
            $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(20);
            $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(50);
            $pdf->Cell(40,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(90);
            $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(110);
            $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(130);
            $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(150);
            $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(170);
            $pdf->Cell(15,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(185);
            $pdf->Cell(15,$content_height - $y_axis,'',1,1,'C');
        } elseif($product_type == '1' && $material_type != '1'){
            $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(20);
            $pdf->Cell(40,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(60);
            $pdf->Cell(40,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(100);
            $pdf->Cell(40,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(140);
            $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(170);
            $pdf->Cell(30,$content_height - $y_axis,'',1,1,'C');
        } else {
            $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(20);
            $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(50);
            $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(80);
            $pdf->Cell(40,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(120);
            $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(150);
            $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C');
            $pdf->SetX(175);
            $pdf->Cell(25,$content_height - $y_axis,'',1,1,'C');
        }
    
        $pdf->SetY($content_height);
    }

    $max_page = max($total_pages);


    $pdf->SetY($y_axis);
    $pdf->SetX(10);

    if($product_type == '1' && $material_type == '1'){
        $pdf->Cell(10,190 + $height,'',1,0,'C');
        $pdf->SetX(20);
        $pdf->Cell(30,190 + $height,'',1,0,'C');
        $pdf->SetX(50);
        $pdf->Cell(40,190 + $height,'',1,0,'C');
        $pdf->SetX(90);
        $pdf->Cell(20,190 + $height,'',1,0,'C');
        $pdf->SetX(110);
        $pdf->Cell(20,190 + $height,'',1,0,'C');
        $pdf->SetX(130);
        $pdf->Cell(20,190 + $height,'',1,0,'C');
        $pdf->SetX(150);
        $pdf->Cell(20,190 + $height,'',1,0,'C');
        $pdf->SetX(170);
        $pdf->Cell(15,190 + $height,'',1,0,'C');
        $pdf->SetX(185);
        $pdf->Cell(15,190 + $height,'',1,1,'C');
    } elseif($product_type == '1' && $material_type != '1'){
        $pdf->Cell(10,190 + $height,'',1,0,'C');
        $pdf->SetX(20);
        $pdf->Cell(40,190 + $height,'',1,0,'C');
        $pdf->SetX(60);
        $pdf->Cell(40,190 + $height,'',1,0,'C');
        $pdf->SetX(100);
        $pdf->Cell(40,190 + $height,'',1,0,'C');
        $pdf->SetX(140);
        $pdf->Cell(30,190 + $height,'',1,0,'C');
        $pdf->SetX(170);
        $pdf->Cell(30,190 + $height,'',1,1,'C');
    } else {
        $pdf->Cell(10,190 + $height,'',1,0,'C');
        $pdf->SetX(20);
        $pdf->Cell(30,190 + $height,'',1,0,'C');
        $pdf->SetX(50);
        $pdf->Cell(30,190 + $height,'',1,0,'C');
        $pdf->SetX(80);
        $pdf->Cell(40,190 + $height,'',1,0,'C');
        $pdf->SetX(120);
        $pdf->Cell(30,190 + $height,'',1,0,'C');
        $pdf->SetX(150);
        $pdf->Cell(25,190 + $height,'',1,0,'C');
        $pdf->SetX(175);
        $pdf->Cell(25,190 + $height,'',1,1,'C');
    }
        
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->SetX(10);

    if($product_type == '1' && $material_type == '1'){
        $pdf->Cell(160,5,'Total Qty',1,0,'R',0);
        $pdf->SetX(170);
        $pdf->Cell(15,5,$obj->numberFormat($total_quantity,2),1,0,'R',0);
        $pdf->SetX(185);
        $pdf->Cell(15,5,'',1,1,'R',0);
    } elseif($product_type == '1' && $material_type != '1'){
        $pdf->Cell(130,5,'Total Qty',1,0,'R',0);
        $pdf->SetX(140);
        $pdf->Cell(30,5,$obj->numberFormat($total_quantity,2),1,0,'R',0);
        $pdf->SetX(170);
        $pdf->Cell(30,5,'',1,1,'R',0);
    } else {
        $pdf->Cell(140,5,'Total Qty',1,0,'R',0);
        $pdf->SetX(150);
        $pdf->Cell(25,5,$obj->numberFormat($total_quantity,2),1,0,'R',0);
        $pdf->SetX(175);
        $pdf->Cell(25,5,'',1,1,'R',0);
    }
    

    
    $line_y = $pdf->GetY();

    $pdf->Line(10, $line_y, 200, $line_y);

    $pdf->SetFont('Arial', 'BU', 8);
    $pdf->SetX(10);

    $pdf->SetY($line_y);
    $pdf->SetX(155);
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetY($line_y+2);
    $pdf->SetX(150);
    $pdf->Cell(90, 5,html_entity_decode($company_name), 0, 1, 'L', 0);
    $pdf->SetFont('Arial', '', 9);

    $pdf->SetY($line_y + 20);
    $pdf->SetX(150);
    $pdf->Cell(90, 5, 'Authorized Signatory', 0, 1, 'L', 0);

    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetY($line_y);
    $pdf->SetX(10);
    $pdf->MultiCell(140,5,'Remarks : '.$remarks,0,'L');

    $pdf->SetFont('Arial', '', 7);
    $pdf->SetY(10);
    $pdf->SetX(10);
    $pdf->Cell(190, 270, '', 1, 0, 'C');


    $pdf->SetFont('Arial','I',7);
    // $pdf->SetY(287);
    $pdf->SetY(-15);
    $pdf->SetX(10);
    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

    $pdf->OutPut('I', $stock_adjustment_number);
}
