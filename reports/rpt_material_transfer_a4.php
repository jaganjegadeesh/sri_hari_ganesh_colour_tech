<?php

include("../include_user_check_and_files.php");
include("../include/number2words.php");

$view_material_transfer_id = "";
if (isset($_REQUEST['view_material_transfer_id'])) {
    $view_material_transfer_id = $_REQUEST['view_material_transfer_id'];
} else {
    header("Location: ../material_transfer.php");
    exit;
}

$material_type = ""; $product_type=""; $reel_no = array(); $gsm_id=array(); $reel_id=array(); 
$material_transfer_date = date('Y-m-d'); $current_date = date('Y-m-d');$material_transfer_number = "";$from_location_ids = "";$from_location_names = "";$to_location_ids = "";$to_location_names = "";$item_ids = array();$item_names = array();$subunit_contains = array();$unit_id = "";$unit_names = array(); $total_quantity = 0;$unit_ids = array(); $subunit_need =array();
$material_transfer_list = array(); $cancelled = 0; $quantity_values = array();
$product_type = ""; $material_type = ""; $gsm_name = array(); $gsm_id = array(); $reel_no = array(); $reel_id = array(); $reel_name = array();
$from_godown_ids = $to_godown_ids = ""; $brand_names = array();
        


if (!empty($view_material_transfer_id)) {
    $material_transfer_list = array();
    $material_transfer_list = $obj->getTableRecords($GLOBALS['material_transfer_table'], 'material_transfer_id', $view_material_transfer_id, '');
            
    if(!empty($material_transfer_list)) {
        foreach($material_transfer_list as $data) {
            if(!empty($data['from_location_id'])) {
                $from_godown_ids = $data['from_location_id'];
            }
            if(!empty($data['to_location_id'])) {
                $to_godown_ids = $data['to_location_id'];
            }                
            if(!empty($data['material_transfer_date'])) {
                $material_transfer_date = date('Y-m-d', strtotime($data['material_transfer_date']));
            }
            if(!empty($data['material_transfer_number']) && $data['material_transfer_number'] != $GLOBALS['null_value']) {
                $material_transfer_number = $data['material_transfer_number'];
            }
            if(!empty($data['from_location_name'])) {
                $from_location_names = $obj->encode_decode('decrypt',$data['from_location_name']);
            }
            if(!empty($data['to_location_name'])) {
                $to_location_names = $obj->encode_decode('decrypt',$data['to_location_name']);
            } 
            if(!empty($data['product_type'])){
                $product_type = $data['product_type'];
            }
            if(!empty($data['material_type'])){
                $material_type = $data['material_type'];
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
            if(!empty($data['quantity']) && $data['quantity'] != $GLOBALS['null_value']) {
                $quantity_values = $data['quantity'];
                $quantity_values = explode(",", $quantity_values);
                // $quantity_values = array_reverse($quantity_values);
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
            if(!empty($data['cancelled']) && $data['cancelled'] != $GLOBALS['null_value']) {
                $cancelled = $data['cancelled'];
            }                                           
        }
    }

    $company_name = "";
    $company_name = $obj->getTableColumnValue($GLOBALS['company_table'], 'primary_company', '1', 'name');
    if(!empty($company_name) && $company_name != $GLOBALS['null_value']){
        $company_name = $obj->encode_decode('decrypt', $company_name);
        $company_name = html_entity_decode($company_name);
    }


require_once('../fpdf/AlphaPDF.php');
$pdf = new AlphaPDF('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(false);
$pdf->SetTitle('Material Transfer');
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFont('Arial', 'BI', 10);

$height = 0;
$display = '';
$y2 = $pdf->GetY();
$y = $pdf->GetY();
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetY(11);

$file_name="Material Transfer";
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
$pdf->Cell(90, 4, 'Material Transfer Date : ', 0, 0, 'L', 0);
$pdf->SetFont('Arial', '', 9);
$pdf->SetX(47);
$pdf->Cell(20, 4,date('d-m-Y',strtotime($material_transfer_date)), 0, 1, 'L', 0);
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

$pdf->Cell(95, 4, 'Material Transfer No : ', 0, 0, 'L', 0);

$pdf->SetFont('Arial', '', 9);
$pdf->SetX(145);
$pdf->Cell(20, 4, $material_transfer_number, 0, 1, 'L', 0);
$bill_to_y2 = $pdf->GetY();
$y_array = array($bill_to_y1, $bill_to_y2);
$max_bill_y = max($y_array);
$pdf->SetY($bill_to_y);
$pdf->SetX(10);
$pdf->cell(0, ($max_bill_y - $bill_to_y), '', 1, 1, 'L', 0);


$bill_to_y = $pdf->GetY();
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetX(10);
$pdf->Cell(0, 1, '', 0, 1, 'L', 0);
$pdf->Cell(90, 4, 'From Location : ', 0, 0, 'L', 0);
$pdf->SetFont('Arial', '', 9);
$pdf->SetX(35);
$pdf->Cell(20, 4,$from_location_names, 0, 1, 'L', 0);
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

$pdf->Cell(95, 4, 'To Location : ', 0, 0, 'L', 0);

$pdf->SetFont('Arial', '', 9);
$pdf->SetX(132);
$pdf->Cell(20, 4, $to_location_names, 0, 1, 'L', 0);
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
    $pdf->Cell(50, 7, 'Products', 1, 0, 'C', 1);
    $pdf->Cell(25, 7, 'Reel No', 1, 0, 'C', 1);
    $pdf->Cell(25, 7, 'Gsm', 1, 0, 'C', 1);
    $pdf->Cell(25, 7, 'Reel Size', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'Unit', 1, 0, 'C', 1);
    $pdf->Cell(25, 7, 'Qty', 1, 1, 'C', 1);
} elseif($product_type == '1' && $material_type != '1'){
    $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
    $pdf->Cell(70, 7, 'Products', 1, 0, 'C', 1);
    $pdf->Cell(70, 7, 'Unit', 1, 0, 'C', 1);
    $pdf->Cell(40, 7, 'Qty', 1, 1, 'C', 1);
} else{
    $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
    $pdf->Cell(50, 7, 'Brand', 1, 0, 'C', 1);
    $pdf->Cell(70, 7, 'Products', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'Unit', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'Qty', 1, 1, 'C', 1);
}
$pdf->SetTextColor(0,0,0);
   

$pdf->SetFont('Arial', '', 8);
$product_y = $pdf->GetY();

$y_axis = $pdf->GetY();
$s_no = 1;
$net_amount = 0;
$footer_height = 0;


$footer_height += 25;
$total_pages = array(1);
$page_number = 1;
$last_count = 0;
$quantity_total = 0;

if (!empty($view_material_transfer_id) && !empty($product_ids)) {
    for ($p = 0; $p < count($product_ids); $p++) {

        if ($pdf->GetY() >= 265) {
            $y = $pdf->GetY();
                
           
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
            $pdf->SetTitle('Material Transfer');
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->SetFont('Arial', 'BI', 10);

            $y2 = $pdf->GetY();
            $y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->SetY(11);
      
            $file_name="Material Transfer";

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
            $pdf->Cell(90, 4, 'Material Transfer Date : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(47);
            $pdf->Cell(20, 4,date('d-m-Y',strtotime($material_transfer_date)), 0, 1, 'L', 0);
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

            $pdf->Cell(95, 4, 'Material Transfer No : ', 0, 0, 'L', 0);

            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(145);
            $pdf->Cell(20, 4, $material_transfer_number, 0, 1, 'L', 0);
            $bill_to_y2 = $pdf->GetY();
            $y_array = array($bill_to_y1, $bill_to_y2);
            $max_bill_y = max($y_array);
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            $pdf->cell(0, ($max_bill_y - $bill_to_y), '', 1, 1, 'L', 0);


            $bill_y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(10);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
            $pdf->Cell(90, 4, 'From Location : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(35);
            $pdf->Cell(20, 4,$from_location_names, 0, 1, 'L', 0);
            $pdf->Cell(0, 2, '', 0, 1, 'L', 0);

            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(12);



            $bill_y1 = $pdf->GetY();

            $pdf->SetY($bill_y);
            $pdf->SetFont('Arial', 'B', 10);

            $pdf->Cell(0, 1, '', 0, 1, 'C', 0);

            $pdf->SetFont('Arial', '', 9);

            $pdf->SetX(110);
            $pdf->SetFont('Arial', 'B', 9);

            $pdf->Cell(95, 4, 'To Location : ', 0, 0, 'L', 0);

            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(132);
            $pdf->Cell(20, 4, $to_location_names, 0, 1, 'L', 0);
            $bill_y2 = $pdf->GetY();
            $y_array = array($bill_y1, $bill_y2);
            $max_y = max($y_array);
            $pdf->SetY($bill_y);
            $pdf->SetX(10);
            $pdf->cell(0, ($max_y - $bill_y), '', 1, 1, 'L', 0);

            $starting_y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetFillColor(101,114,122);
            $pdf->SetTextColor(255,255,255);
            $pdf->SetX(10);
            if($product_type == '1' && $material_type == '1'){
                $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
                $pdf->Cell(50, 7, 'Products', 1, 0, 'C', 1);
                $pdf->Cell(25, 7, 'Reel No', 1, 0, 'C', 1);
                $pdf->Cell(25, 7, 'Gsm', 1, 0, 'C', 1);
                $pdf->Cell(25, 7, 'Reel Size', 1, 0, 'C', 1);
                $pdf->Cell(30, 7, 'Unit', 1, 0, 'C', 1);
                $pdf->Cell(25, 7, 'Qty', 1, 1, 'C', 1);
            } elseif($product_type == '1' && $material_type != '1'){
                $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
                $pdf->Cell(70, 7, 'Products', 1, 0, 'C', 1);
                $pdf->Cell(70, 7, 'Unit', 1, 0, 'C', 1);
                $pdf->Cell(40, 7, 'Qty', 1, 1, 'C', 1);
            } else{
                $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
                $pdf->Cell(50, 7, 'Brand', 1, 0, 'C', 1);
                $pdf->Cell(70, 7, 'Products', 1, 0, 'C', 1);
                $pdf->Cell(30, 7, 'Unit', 1, 0, 'C', 1);
                $pdf->Cell(30, 7, 'Qty', 1, 1, 'C', 1);
            }
            $pdf->SetTextColor(0,0,0);
               
            
            $pdf->SetFont('Arial', '', 8);
            $product_y = $pdf->GetY();
        }


        $quantity_values[$p] = trim($quantity_values[$p]);
        $product_names[$p] = trim($product_names[$p]);
        if(!empty($unit_names[$p])){
            $unit_names[$p] = trim($unit_names[$p]);
        }
        if(!empty($brand_names[$p])){
            $brand_names[$p] = trim($brand_names[$p]);
        }


        $name_y = ""; $brand_y = ""; $gsm_name_y = ""; $reel_no_y = ""; $reel_name_y = ""; $unit_y = ""; $qty_y = "";
     
        $y = $pdf->GetY();
        $pdf->SetY($product_y);
        $pdf->SetX(10);
        $pdf->Cell(10, 6, $s_no, 0, 0, 'L', 0);

        if($product_type == '1' && $material_type == '1'){
            $pdf->SetY($product_y);
            if(!empty($product_names[$p])){
                $pdf->SetX(20);
                $pdf->MultiCell(50, 6, html_entity_decode($obj->encode_decode("decrypt", $product_names[$p])), 0, 'L');
            } else {
                $pdf->SetX(20);
                $pdf->Cell(50, 6,' - ',0,0, 'C');
            }
            $name_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            $pdf->SetX(70);
            $pdf->MultiCell(25, 6,$reel_no[$p], 0, 'R');
            $reel_no_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            $pdf->SetX(95);
            $pdf->MultiCell(25, 6,$obj->encode_decode('decrypt', $gsm_name[$p]), 0, 'R');
            $gsm_name_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            $pdf->SetX(120);
            $pdf->MultiCell(25, 6,$obj->encode_decode('decrypt', $reel_name[$p]), 0, 'R');
            $reel_name_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($unit_names[$p])){
                $pdf->SetX(145);
                $pdf->MultiCell(30, 6,$obj->encode_decode('decrypt', $unit_names[$p]), 0, 'C');
            } else {
                $pdf->SetX(145);
                $pdf->MultiCell(30, 6,' - ', 0, 'C');
            }
            $unit_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($quantity_values[$p])){
                $pdf->SetX(175);
                $pdf->MultiCell(25, 6,$quantity_values[$p], 0, 'R');
            } else {
                $pdf->SetX(175);
                $pdf->Cell(25, 6,' - ',0,1, 'L');
            }
            $qty_y = $pdf->GetY() - $product_y;

        } elseif($product_type == '1' && $material_type != '1'){
            $pdf->SetY($product_y);
            if(!empty($product_names[$p])){
                $pdf->SetX(20);
                $pdf->MultiCell(70, 6, html_entity_decode($obj->encode_decode("decrypt", $product_names[$p])), 0, 'L');
            } else {
                $pdf->SetX(20);
                $pdf->Cell(70, 6,' - ',0,0, 'C');
            }
            $name_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($unit_names[$p])){
                $pdf->SetX(90);
                $pdf->MultiCell(70, 6,$obj->encode_decode('decrypt', $unit_names[$p]), 0, 'C');
            } else {
                $pdf->SetX(90);
                $pdf->MultiCell(70, 6,' - ', 0, 'C');
            }
            $unit_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($quantity_values[$p])){
                $pdf->SetX(160);
                $pdf->MultiCell(40, 6,$quantity_values[$p], 0, 'R');
            } else {
                $pdf->SetX(160);
                $pdf->Cell(40, 6,' - ',0,1, 'L');
            }
            $qty_y = $pdf->GetY() - $product_y;
        } else {
            $pdf->SetY($product_y);
            if(!empty($brand_names[$p])){
                $pdf->SetX(20);
                $pdf->MultiCell(50, 6, html_entity_decode($obj->encode_decode("decrypt", $brand_names[$p])), 0, 'L');
            } else {
                $pdf->SetX(20);
                $pdf->Cell(50, 6,' - ',0,0, 'C');
            }
            $brand_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($product_names[$p])){
                $pdf->SetX(70);
                $pdf->MultiCell(70, 6, html_entity_decode($obj->encode_decode("decrypt", $product_names[$p])), 0, 'L');
            } else {
                $pdf->SetX(70);
                $pdf->Cell(70, 6,' - ',0,0, 'C');
            }
            $name_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($unit_names[$p])){
                $pdf->SetX(140);
                $pdf->MultiCell(30, 6,$obj->encode_decode('decrypt', $unit_names[$p]), 0, 'C');
            } else {
                $pdf->SetX(140);
                $pdf->MultiCell(30, 6,' - ', 0, 'C');
            }
            $unit_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($quantity_values[$p])){
                $pdf->SetX(170);
                $pdf->MultiCell(30, 6,$quantity_values[$p], 0, 'R');
            } else {
                $pdf->SetX(170);
                $pdf->Cell(30, 6,' - ',0,1, 'L');
            }
            $qty_y = $pdf->GetY() - $product_y;
        }



        

        $y_array = array($name_y,$unit_y,$qty_y,$brand_y,$reel_name_y, $reel_no_y, $gsm_name_y);
        $product_max = max($y_array);

        $pdf->SetY($product_y);
        $pdf->SetX(10);
        if($product_type == '1' && $material_type == '1'){
            $pdf->Cell(10,$product_max,'',1,0,'C');
            $pdf->Cell(50,$product_max,'',1,0,'C');
            $pdf->Cell(25,$product_max,'',1,0,'C');
            $pdf->Cell(25,$product_max,'',1,0,'C');
            $pdf->Cell(25,$product_max,'',1,0,'C');
            $pdf->Cell(30,$product_max,'',1,0,'C');
            $pdf->Cell(25,$product_max,'',1,1,'C');
        } elseif($product_type == '1' && $material_type != '1'){
            $pdf->Cell(10,$product_max,'',1,0,'C');
            $pdf->Cell(70,$product_max,'',1,0,'C');
            $pdf->Cell(70,$product_max,'',1,0,'C');
            $pdf->Cell(40,$product_max,'',1,1,'C');
        } else {
            $pdf->Cell(10,$product_max,'',1,0,'C');
            $pdf->Cell(50,$product_max,'',1,0,'C');
            $pdf->Cell(70,$product_max,'',1,0,'C');
            $pdf->Cell(30,$product_max,'',1,0,'C');
            $pdf->Cell(30,$product_max,'',1,1,'C');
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
        $pdf->Cell(50,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(25,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(25,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(25,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(25,270 - $y_axis,'',1,1,'C');
    } elseif($product_type == '1' && $material_type != '1'){
        $pdf->Cell(10,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(70,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(70,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(40,270 - $y_axis,'',1,1,'C');
    } else {
        $pdf->Cell(10,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(50,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(70,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
        $pdf->Cell(30,270 - $y_axis,'',1,1,'C');
    }

    $pdf->SetFont('Arial','I',7);
    $pdf->SetY(-15);
    $pdf->SetX(10);
    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);

    $pdf->SetTitle('Material Transfer');
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFont('Arial', 'BI', 10);



    $y2 = $pdf->GetY();
    $y = $pdf->GetY();
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetY(11);
    
    $file_name="Material Transfer";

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
    $pdf->Cell(90, 4, 'Material Transfer Date : ', 0, 0, 'L', 0);
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetX(47);
    $pdf->Cell(20, 4, date('d-m-Y',strtotime($material_transfer_date)), 0, 1, 'L', 0);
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
    $pdf->Cell(95, 4, 'Material Transfer No : ', 0, 0, 'L', 0);

    $pdf->SetFont('Arial', '', 9);
    $pdf->SetX(145);
    $pdf->Cell(20, 4, $material_transfer_number, 0, 1, 'L', 0);

    $bill_to_y2 = $pdf->GetY();
    $y_array = array($bill_to_y1, $bill_to_y2);
    $max_bill_y = max($y_array);
    $pdf->SetY($bill_to_y);
    $pdf->SetX(10);
    $pdf->cell(0, ($max_bill_y - $bill_to_y), '', 1, 1, 'L', 0);

    $bill_to_y = $pdf->GetY();
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetX(10);
    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
    $pdf->Cell(90, 4, 'From Location : ', 0, 0, 'L', 0);
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetX(35);
    $pdf->Cell(20, 4,$from_location_names, 0, 1, 'L', 0);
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

    $pdf->Cell(95, 4, 'To Location : ', 0, 0, 'L', 0);

    $pdf->SetFont('Arial', '', 9);
    $pdf->SetX(132);
    $pdf->Cell(20, 4, $to_location_names, 0, 1, 'L', 0);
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
    $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
    $pdf->Cell(60, 7, 'Products', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'Qty', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'Type', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'Contains', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'Total Qty', 1, 1, 'C', 1);
    $pdf->SetTextColor(0,0,0);
       
        
    
    $pdf->SetFont('Arial', '', 8);

    $y_axis = $pdf->GetY();
    $content_height = 270 - $footer_height;

    $pdf->SetY($y_axis);
    $pdf->SetX(10);
    if($product_type == '1' && $material_type == '1'){
        $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(50,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(25,$content_height - $y_axis,'',1,1,'C');
    } elseif($product_type == '1' && $material_type != '1'){
        $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(70,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(70,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(40,$content_height - $y_axis,'',1,1,'C');
    } else {
        $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(50,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(70,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(30,$content_height - $y_axis,'',1,1,'C');
    }
   
    $pdf->SetY($content_height);
}

$max_page = max($total_pages);


$pdf->SetY($y_axis);
$pdf->SetX(10);

if($product_type == '1' && $material_type == '1'){
    $pdf->Cell(10,186 + $height,'',1,0,'C');
    $pdf->Cell(50,186 + $height,'',1,0,'C');
    $pdf->Cell(25,186 + $height,'',1,0,'C');
    $pdf->Cell(25,186 + $height,'',1,0,'C');
    $pdf->Cell(25,186 + $height,'',1,0,'C');
    $pdf->Cell(30,186 + $height,'',1,0,'C');
    $pdf->Cell(25,186 + $height,'',1,1,'C');
} elseif($product_type == '1' && $material_type != '1'){
    $pdf->Cell(10,186 + $height,'',1,0,'C');
    $pdf->Cell(70,186 + $height,'',1,0,'C');
    $pdf->Cell(70,186 + $height,'',1,0,'C');
    $pdf->Cell(40,186 + $height,'',1,1,'C');
} else {
    $pdf->Cell(10,186 + $height,'',1,0,'C');
    $pdf->Cell(50,186 + $height,'',1,0,'C');
    $pdf->Cell(70,186 + $height,'',1,0,'C');
    $pdf->Cell(30,186 + $height,'',1,0,'C');
    $pdf->Cell(30,186 + $height,'',1,1,'C');
}

    
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetX(10);

if($product_type == '1' && $material_type == '1'){
    $pdf->Cell(165,5,'Total Qty',1,0,'R',0);
    $pdf->SetX(175);
    $pdf->Cell(25,5,$obj->numberFormat($total_quantity,2),1,1,'R',0);
} elseif($product_type == '1' && $material_type != '1'){
    $pdf->Cell(150,5,'Total Qty',1,0,'R',0);
    $pdf->SetX(160);
    $pdf->Cell(40,5,$obj->numberFormat($total_quantity,2),1,1,'R',0);
} else {
    $pdf->Cell(160,5,'Total Qty',1,0,'R',0);
    $pdf->SetX(170);
    $pdf->Cell(30,5,$obj->numberFormat($total_quantity,2),1,1,'R',0);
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
$pdf->Cell(90, 5,$company_name, 0, 1, 'L', 0);
$pdf->SetFont('Arial', '', 9);

$pdf->SetY($line_y+15);
$pdf->SetX(150);
$pdf->Cell(90, 5, 'Authorized Signatory', 0, 1, 'L', 0);

$pdf->SetFont('Arial', '', 7);
$pdf->SetY(10);
$pdf->SetX(10);
$pdf->Cell(190, 270, '', 1, 0, 'C');


$pdf->SetFont('Arial','I',7);
$pdf->SetY(-15);
$pdf->SetX(10);
$pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

$pdf->Output('I', $material_transfer_number);
}
