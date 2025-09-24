<?php

include("../include_user_check_and_files.php");
include("../include/number2words.php");

$view_finished_production_id = "";
if (isset($_REQUEST['view_finished_production_id'])) {
    $view_finished_production_id = $_REQUEST['view_finished_production_id'];
} else {
    header("Location: ../finished_production.php");
    exit;
}

$brand_names = array(); $gsm_id=array(); $reel_id=array();  $product_ids = array();
$finished_production_date = date('Y-m-d'); $current_date = date('Y-m-d');$gsm_id = array();$reel_number = array();$reel_size_id = array();$gsm_name = array(); $total_weight = 0; $reel_size_name =array();  $parent_reel_number = array(); $reel_id = array();
$finished_production_list = array(); $canclled = 0;  $finished_production_number  = ""; $quantity =array(); $product_names = array();
        $godown_name = ""; $godown_id = ""; $godown_location = "";


if (!empty($view_finished_production_id)) {
    $finished_production_list = array();
    $finished_production_list = $obj->getTableRecords($GLOBALS['finished_production_table'], 'finished_production_id', $view_finished_production_id, '');
            
    if(!empty($finished_production_list)) {
        foreach($finished_production_list as $data) {
            if(!empty($data['entry_date'])){
                    $entry_date = date('Y-m-d', strtotime($data['entry_date']));
                }
                if(!empty($data['product_id'])){
                    $product_ids = explode(",", $data['product_id']);
                    $product_ids = array_reverse($product_ids);
                    $product_count = count($product_ids);
                }
                if(!empty($data['brand_name'])){
                    $brand_names = explode(",", $data['brand_name']);
                    $brand_names = array_reverse($brand_names);
                }
                if(!empty($data['product_name'])){
                    $product_names = explode(",", $data['product_name']);
                    $product_names = array_reverse($product_names);
                }
                if(!empty($data['quantity'])){
                    $quantity = explode(",", $data['quantity']);
                    $quantity = array_reverse($quantity);
                }
                if(!empty($data['reel_size_id'])){
                    $reel_size_id = explode(",", $data['reel_size_id']);
                    $reel_size_id = array_reverse($reel_size_id);
                }
                if(!empty($data['reel_size_name'])){
                    $reel_size_name = explode(",", $data['reel_size_name']);
                    $reel_size_name = array_reverse($reel_size_name);
                }
                if(!empty($data['reel_id'])){
                    $reel_id = explode(",", $data['reel_id']);
                    $reel_id = array_reverse($reel_id);
                }
                if(!empty($data['gsm_id'])){
                    $gsm_id = explode(",", $data['gsm_id']);
                    $gsm_id = array_reverse($gsm_id);
                }
                 if(!empty($data['gsm_name'])){
                    $gsm_name = explode(",", $data['gsm_name']);
                    $gsm_name = array_reverse($gsm_name);
                }
                if(!empty($data['canclled']) && $data['canclled'] != $GLOBALS['null_value']) {
                    $canclled = $data['canclled'];
                }                                           
                if(!empty($data['finished_production_number']) && $data['finished_production_number'] != $GLOBALS['null_value']) {
                    $finished_production_number  = $data['finished_production_number'];
                }  
                if(!empty($data['parent_reel'])){
                    $parent_reel_number = explode(",", $data['parent_reel']);
                    $parent_reel_number = array_reverse($parent_reel_number);
                }
                if(!empty($data['godown_name']) && $data['godown_name'] != $GLOBALS['null_value']) {
                    $godown_name = $obj->encode_decode('decrypt', $data['godown_name']);
                }   
                if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                    $godown_id = $data['godown_id'];
                }      
        }
    }
    if(!empty($godown_id) && $godown_id != $GLOBALS['null_value']) {
        $godown_location = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $godown_id, 'godown_location');
        if(!empty($godown_location) && $godown_location != $GLOBALS['null_value']) {
            $godown_location = $obj->encode_decode('decrypt', $godown_location);
             $godown_name .= " , ".$godown_location;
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
$pdf->SetTitle('Finished Production');
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFont('Arial', 'BI', 10);

$height = 0;
$display = '';
$y2 = $pdf->GetY();
$y = $pdf->GetY();
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetY(11);

$file_name="Finished Production";
include("rpt_header.php");
if($canclled == '0'){
    include("rpt_watermark.php");
}
if($canclled == '1') {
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
$pdf->Cell(90, 4, 'Production Date      : ', 0, 0, 'L', 0);
$pdf->SetFont('Arial', '', 9);
$pdf->SetX(47);
$pdf->Cell(20, 4,date('d-m-Y',strtotime($finished_production_date)), 0, 1, 'L', 0);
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

$pdf->Cell(95, 4, 'Finished Production No : ', 0, 0, 'L', 0);

$pdf->SetFont('Arial', '', 9);
$pdf->SetX(150);
$pdf->Cell(20, 4, $finished_production_number, 0, 1, 'L', 0);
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

$pdf->SetX(10);
$pdf->SetFont('Arial', 'B', 9);

$pdf->Cell(90, 6, 'Godown : ', 0, 0, 'R', 0);

$pdf->SetFont('Arial', '', 9);
$pdf->SetX(100);
$pdf->Cell(80, 6, $godown_name, 0, 1, 'L', 0);
$pdf->SetY($max_bill_y);
$pdf->Cell(190, 6, '', 1, 1, 'L', 0);

$starting_y = $pdf->GetY();
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetFillColor(101,114,122);
$pdf->SetTextColor(255,255,255);
$pdf->SetX(10);
$pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
$pdf->Cell(35, 7, 'Brand', 1, 0, 'C', 1);
$pdf->Cell(50, 7, 'Product Name', 1, 0, 'C', 1);
$pdf->Cell(30, 7, 'Size', 1, 0, 'C', 1);
$pdf->Cell(30, 7, 'GSM', 1, 0, 'C', 1);
$pdf->Cell(35, 7, 'Weight', 1, 1, 'C', 1);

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

if (!empty($view_finished_production_id) && !empty($product_ids)) {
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
            $pdf->SetTitle('Finished Production');
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->SetFont('Arial', 'BI', 10);

            $y2 = $pdf->GetY();
            $y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->SetY(11);
      
            $file_name="Finished Production";

            include("rpt_header.php");
            if($canclled == '0'){
                include("rpt_watermark.php");
            }

            if($canclled == '1') {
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
            $pdf->Cell(90, 4, 'Production Date      : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(47);
            $pdf->Cell(20, 4,date('d-m-Y',strtotime($finished_production_date)), 0, 1, 'L', 0);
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

            $pdf->Cell(95, 4, 'Finished Production No : ', 0, 0, 'L', 0);

            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(150);
            $pdf->Cell(20, 4, $finished_production_number, 0, 1, 'L', 0);
            $bill_to_y2 = $pdf->GetY();
            $y_array = array($bill_to_y1, $bill_to_y2);
            $max_bill_y = max($y_array);
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            $pdf->cell(0, ($max_bill_y - $bill_to_y), '', 1, 1, 'L', 0);


            $pdf->SetX(10);
            $pdf->SetFont('Arial', 'B', 9);

            $pdf->Cell(90, 6, 'Godown : ', 0, 0, 'R', 0);

            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(100);
            $pdf->Cell(80, 6, $godown_name, 0, 1, 'L', 0);
            $pdf->SetY($max_bill_y);
            $pdf->Cell(190, 6, '', 1, 1, 'L', 0);
            $starting_y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetFillColor(101,114,122);
            $pdf->SetTextColor(255,255,255);
            $pdf->SetX(10);
                    
            $pdf->SetX(10);
            $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
            $pdf->Cell(35, 7, 'Brand', 1, 0, 'C', 1);
            $pdf->Cell(50, 7, 'Product Name', 1, 0, 'C', 1);
            $pdf->Cell(30, 7, 'Size', 1, 0, 'C', 1);
            $pdf->Cell(30, 7, 'GSM', 1, 0, 'C', 1);
            $pdf->Cell(35, 7, 'Weight', 1, 1, 'C', 1);
            $pdf->SetTextColor(0,0,0);
               
            
            $pdf->SetFont('Arial', '', 8);
            $product_y = $pdf->GetY();
        }

        if(!empty($brand_names[$p])){
            $brand_names[$p] = trim($brand_names[$p]);
        }
        if(!empty($product_names[$p])){
            $product_names[$p] = trim($product_names[$p]);
        }
        if(!empty($quantity[$p])){
            $quantity[$p] = trim($quantity[$p]);
        }
        if(!empty($reel_size_name[$p])){
            $reel_size_name[$p] = trim($reel_size_name[$p]);
        }

        if(!empty($gsm_name[$p])){
            $gsm_name[$p] = trim($gsm_name[$p]);
        }
        $name_y = ""; $brand_y = ""; $gsm_name_y = ""; $product_name_y = ""; $reel_name_y = ""; $unit_y = ""; $gsm_name_y = ""; $size_y = "";
        $weight_y = "";

        $y = $pdf->GetY();
        $pdf->SetY($product_y);
        $pdf->SetX(10);
        $pdf->Cell(10, 6, $s_no, 0, 0, 'L', 0);

            $pdf->SetY($product_y);
            if(!empty($brand_names[$p])){
                $pdf->SetX(20);
                $pdf->MultiCell(35, 6, html_entity_decode($obj->encode_decode("decrypt", $brand_names[$p])), 0, 'C');
            } else {
                $pdf->SetX(20);
                $pdf->Cell(35, 6,' - ',0,0, 'C');
            }
            $brand_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
            if(!empty($product_names[$p])){
                $pdf->SetX(55);
                $pdf->MultiCell(50, 6,   html_entity_decode($obj->encode_decode("decrypt", $product_names[$p])), 0, 'C');
            } else {
                $pdf->SetX(55);
                $pdf->Cell(50, 6,' - ',0,0, 'C');
            }
            $product_name_y = $pdf->GetY() - $product_y;


            $pdf->SetY($product_y);
            if(!empty($gsm_name[$p])){
                $pdf->SetX(105);
                $pdf->MultiCell(30, 6, html_entity_decode($obj->encode_decode("decrypt", $gsm_name[$p])), 0, 'C');
            } else {
                $pdf->SetX(105);
                $pdf->Cell(30, 6,' - ',0,0, 'C');
            }
            $gsm_name_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($reel_id[$p])){
                   $reel_name = "";
                    $reel_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel_id[$p], 'reel_name');
                $pdf->SetX(135);
                $pdf->MultiCell(30, 6,$obj->encode_decode('decrypt', $reel_name), 0, 'R');
            } else {
                $pdf->SetX(135);
                $pdf->MultiCell(30, 6,' - ', 0, 'C');
            }
            $size_y = $pdf->GetY() - $product_y;
            $unit_name = "";
            $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$p], 'unit_name');
            if(!empty($unit_name) && $unit_name != $GLOBALS['null_value']) {
                $unit_name =   $obj->encode_decode('decrypt', $unit_name);
            }
            $pdf->SetY($product_y);
            if(!empty($quantity[$p])){
                $pdf->SetX(165);
                $pdf->MultiCell(35, 6,$quantity[$p] ." ".$unit_name, 0, 'R');
            } else {
                $pdf->SetX(165);
                $pdf->Cell(35, 6,' - ',0,1, 'L');
            }
            $weight_y = $pdf->GetY() - $product_y;
        

        $y_array = array($brand_y,$product_name_y,$size_y,$reel_name_y, $weight_y, $gsm_name_y);
        $product_max = max($y_array);

        $pdf->SetY($product_y);
        $pdf->SetX(10);
        $pdf->Cell(10,$product_max,'',1,0,'C');
        $pdf->Cell(35,$product_max,'',1,0,'C');
        $pdf->Cell(50,$product_max,'',1,0,'C');
        $pdf->Cell(30,$product_max,'',1,0,'C');
        $pdf->Cell(30,$product_max,'',1,0,'C');
        $pdf->Cell(35,$product_max,'',1,1,'C');

        $product_y += $product_max;
        $s_no++;
        $total_weight += $quantity[$p];

    }
}

$end_y = $pdf->GetY();

$last_page_count = $s_no - $last_count;

if (($footer_height + $end_y) > 270) {
    $y = $pdf->GetY();
    $pdf->SetY($y_axis);
    $pdf->SetX(10);

    $pdf->Cell(10,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(35,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(50,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(35,270 - $y_axis,'',1,1,'C');


    $pdf->SetFont('Arial','I',7);
    $pdf->SetY(-15);
    $pdf->SetX(10);
    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);

    $pdf->SetTitle('Finished Production');
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFont('Arial', 'BI', 10);



    $y2 = $pdf->GetY();
    $y = $pdf->GetY();
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetY(11);
    
    $file_name="Finished Production";

    include("rpt_header.php");
    if($canclled == '0'){
        include("rpt_watermark.php");
    }

    if($canclled == '1') {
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
    $pdf->Cell(90, 4, 'Production Date      : ', 0, 0, 'L', 0);
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetX(47);
    $pdf->Cell(20, 4, date('d-m-Y',strtotime($finished_production_date)), 0, 1, 'L', 0);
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

    $pdf->Cell(95, 4, 'Finished Production No : ', 0, 0, 'L', 0);

    $pdf->SetFont('Arial', '', 9);
    $pdf->SetX(150);
    $pdf->Cell(20, 4, $finished_production_number, 0, 1, 'L', 0);
    $bill_to_y2 = $pdf->GetY();
    $y_array = array($bill_to_y1, $bill_to_y2);
    $max_bill_y = max($y_array);
    $pdf->SetY($bill_to_y);
    $pdf->SetX(10);
    $pdf->cell(0, ($max_bill_y - $bill_to_y), '', 1, 1, 'L', 0);

    $pdf->SetX(10);
    $pdf->SetFont('Arial', 'B', 9);

    $pdf->Cell(90, 6, 'Godown : ', 0, 0, 'R', 0);

    $pdf->SetFont('Arial', '', 9);
    $pdf->SetX(100);
    $pdf->Cell(80, 6, $godown_name, 0, 1, 'L', 0);
        $pdf->SetY($max_bill_y);
    $pdf->Cell(190, 6, '', 1, 1, 'L', 0);
    $starting_y = $pdf->GetY();
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->SetFillColor(101,114,122);
    $pdf->SetTextColor(255,255,255);
                
    $pdf->SetX(10);
    $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
    $pdf->Cell(35, 7, 'Brand', 1, 0, 'C', 1);
    $pdf->Cell(50, 7, 'Product Name', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'Size', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'GSM', 1, 0, 'C', 1);
    $pdf->Cell(35, 7, 'Weight', 1, 1, 'C', 1);
    $pdf->SetTextColor(0,0,0);
       
        
    
    $pdf->SetFont('Arial', '', 8);

    $y_axis = $pdf->GetY();
    $content_height = 270 - $footer_height;

    $pdf->SetY($y_axis);
    $pdf->SetX(10);
   
        $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(35,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(50,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(35,$content_height - $y_axis,'',1,1,'C');
    
   
    $pdf->SetY($content_height);
}

$max_page = max($total_pages);


$pdf->SetY($y_axis);
$pdf->SetX(10);

$pdf->Cell(10,183 + $height,'',1,0,'C');
$pdf->Cell(35,183 + $height,'',1,0,'C');
$pdf->Cell(50,183 + $height,'',1,0,'C');
$pdf->Cell(30,183 + $height,'',1,0,'C');
$pdf->Cell(30,183 + $height,'',1,0,'C');
$pdf->Cell(35,183 + $height,'',1,1,'C');


    
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetX(10);

    $pdf->Cell(155,5,'Total Weight',1,0,'R',0);
    $pdf->SetX(165);
    $pdf->Cell(35,5,$obj->numberFormat($total_weight,2)." Units" ,1,1,'R',0);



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

$pdf->Output('I', $finished_production_number);
}
