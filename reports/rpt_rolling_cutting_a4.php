<?php

include("../include_user_check_and_files.php");
include("../include/number2words.php");

$view_rolling_cutting_id = "";
if (isset($_REQUEST['view_rolling_cutting_id'])) {
    $view_rolling_cutting_id = $_REQUEST['view_rolling_cutting_id'];
} else {
    header("Location: ../rolling_cutting.php");
    exit;
}

$reel_no = array(); $gsm_id=array(); $reel_id=array(); 
$rolling_cutting_date = date('Y-m-d'); $current_date = date('Y-m-d');$gsm_id = array();$reel_number = array();$reel_size_id = array();$gsm_name = array(); $total_weight = 0; $reel_size_name =array();  $parent_reel_number = array();
$rolling_cutting_list = array(); $deleted = 0;  $rolling_cutting_number  = "";
        


if (!empty($view_rolling_cutting_id)) {
    $rolling_cutting_list = array();
    $rolling_cutting_list = $obj->getTableRecords($GLOBALS['rolling_cutting_table'], 'rolling_cutting_id', $view_rolling_cutting_id, '');
            
    if(!empty($rolling_cutting_list)) {
        foreach($rolling_cutting_list as $data) {
            if(!empty($data['entry_date'])){
                    $entry_date = date('Y-m-d', strtotime($data['entry_date']));
                }
                if(!empty($data['reel_number'])){
                    $reel_number = explode(",", $data['reel_number']);
                    $reel_number = array_reverse($reel_number);
                    $product_count = count($reel_number);
                }
                if(!empty($data['reel_no'])){
                    $reel_no = explode(",", $data['reel_no']);
                    $reel_no = array_reverse($reel_no);
                }
                if(!empty($data['reel_weight'])){
                    $reel_weight = explode(",", $data['reel_weight']);
                    $reel_weight = array_reverse($reel_weight);
                }
                if(!empty($data['reel_size_id'])){
                    $reel_size_id = explode(",", $data['reel_size_id']);
                    $reel_size_id = array_reverse($reel_size_id);
                }
                if(!empty($data['reel_size_name'])){
                    $reel_size_name = explode(",", $data['reel_size_name']);
                    $reel_size_name = array_reverse($reel_size_name);
                }
                if(!empty($data['gsm_id'])){
                    $gsm_id = explode(",", $data['gsm_id']);
                    $gsm_id = array_reverse($gsm_id);
                }
                 if(!empty($data['gsm_name'])){
                    $gsm_name = explode(",", $data['gsm_name']);
                    $gsm_name = array_reverse($gsm_name);
                }
                if(!empty($data['deleted']) && $data['deleted'] != $GLOBALS['null_value']) {
                    $deleted = $data['deleted'];
                }                                           
                if(!empty($data['entry_number']) && $data['entry_number'] != $GLOBALS['null_value']) {
                    $rolling_cutting_number  = $data['entry_number'];
                }  
                if(!empty($data['parent_reel'])){
                    $parent_reel_number = explode(",", $data['parent_reel']);
                    $parent_reel_number = array_reverse($parent_reel_number);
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
$pdf->SetTitle('Rolling & Cutting');
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFont('Arial', 'BI', 10);

$height = 0;
$display = '';
$y2 = $pdf->GetY();
$y = $pdf->GetY();
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetY(11);

$file_name="Rolling & Cutting";
include("rpt_header.php");
if($deleted == '0'){
    include("rpt_watermark.php");
}
if($deleted == '1') {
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
$pdf->Cell(90, 4, 'Rolling & Cutting Date : ', 0, 0, 'L', 0);
$pdf->SetFont('Arial', '', 9);
$pdf->SetX(47);
$pdf->Cell(20, 4,date('d-m-Y',strtotime($rolling_cutting_date)), 0, 0, 'L', 0);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetX(150);
$pdf->Cell(22, 4, 'Bill Number : ', 0, 0, 'L', 0);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(20, 4,$rolling_cutting_number, 0, 1, 'L', 0);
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

// $pdf->Cell(95, 4, 'Rolling & Cutting No : ', 0, 0, 'L', 0);

// $pdf->SetFont('Arial', '', 9);
// $pdf->SetX(145);
// $pdf->Cell(20, 4, $rolling_cutting_number, 0, 1, 'L', 0);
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

$pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
$pdf->Cell(40, 7, 'Parent Reel No', 1, 0, 'C', 1);
$pdf->Cell(40, 7, 'Reel No', 1, 0, 'C', 1);
$pdf->Cell(30, 7, 'GSM', 1, 0, 'C', 1);
$pdf->Cell(35, 7, 'Reel Size', 1, 0, 'C', 1);
$pdf->Cell(35, 7, 'Reel Weight', 1, 1, 'C', 1);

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

if (!empty($view_rolling_cutting_id) && !empty($reel_no)) {
    for ($p = 0; $p < count($reel_no); $p++) {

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
            $pdf->SetTitle('Rolling & Cutting');
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->SetFont('Arial', 'BI', 10);

            $y2 = $pdf->GetY();
            $y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->SetY(11);
      
            $file_name="Rolling & Cutting";

            include("rpt_header.php");
            if($deleted == '0'){
                include("rpt_watermark.php");
            }

            if($deleted == '1') {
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
            $pdf->Cell(90, 4, 'Rolling & Cutting Date : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(47);
            $pdf->Cell(20, 4,date('d-m-Y',strtotime($rolling_cutting_date)), 0, 0, 'L', 0);
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(150);
            $pdf->Cell(22, 4, 'Bill Number : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(20, 4,$rolling_cutting_number, 0, 1, 'L', 0);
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

            // $pdf->Cell(95, 4, 'Rolling & Cutting No : ', 0, 0, 'L', 0);

            // $pdf->SetFont('Arial', '', 9);
            // $pdf->SetX(145);
            // $pdf->Cell(20, 4, $rolling_cutting_number, 0, 1, 'L', 0);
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
            $pdf->Cell(40, 7, 'Parent Reel No', 1, 0, 'C', 1);
            $pdf->Cell(40, 7, 'Reel No', 1, 0, 'C', 1);
            $pdf->Cell(30, 7, 'GSM', 1, 0, 'C', 1);
            $pdf->Cell(35, 7, 'Reel Size', 1, 0, 'C', 1);
            $pdf->Cell(35, 7, 'Reel Weight', 1, 1, 'C', 1);
            $pdf->SetTextColor(0,0,0);
               
            
            $pdf->SetFont('Arial', '', 8);
            $product_y = $pdf->GetY();
        }

        if(!empty($reel_no[$p])){

            $reel_no[$p] = trim($reel_no[$p]);
        }
        $product_list = $unit_id = $unit_name = '';
        $product_list = $obj->GetReelProduct($reel_no[$p]);
        $product_list = explode("$$$", $product_list);
        $unit_id = $product_list[2];
        $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$unit_id, 'unit_name');
        $unit_name = $obj->encode_decode('decrypt',$unit_name);
        if(!empty($reel_weight[$p])){
            $reel_weight[$p] = trim($reel_weight[$p]);
        }
        if(!empty($reel_size_name[$p])){
            $reel_size_name[$p] = trim($reel_size_name[$p]);
        }

        if(!empty($gsm_name[$p])){
            $gsm_name[$p] = trim($gsm_name[$p]);
        }
        $name_y = ""; $parent_y = ""; $gsm_name_y = ""; $reel_no_y = ""; $reel_name_y = ""; $unit_y = ""; $gsm_name_y = ""; $size_y = "";
        $weight_y = "";

        $y = $pdf->GetY();
        $pdf->SetY($product_y);
        $pdf->SetX(10);
        $pdf->Cell(10, 6, $s_no, 0, 0, 'L', 0);

            $pdf->SetY($product_y);
            if(!empty($parent_reel_number[$p])){
                $pdf->SetX(20);
                $pdf->MultiCell(40, 6,  $parent_reel_number[$p], 0, 'C');
            } else {
                $pdf->SetX(20);
                $pdf->Cell(40, 6,' - ',0,0, 'C');
            }
            $parent_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
            if(!empty($reel_no[$p])){
                $pdf->SetX(60);
                $pdf->MultiCell(40, 6,  $reel_no[$p], 0, 'C');
            } else {
                $pdf->SetX(60);
                $pdf->Cell(40, 6,' - ',0,0, 'C');
            }
            $reel_no_y = $pdf->GetY() - $product_y;


            $pdf->SetY($product_y);
            if(!empty($gsm_name[$p])){
                $pdf->SetX(100);
                $pdf->MultiCell(30, 6, html_entity_decode($obj->encode_decode("decrypt", $gsm_name[$p])), 0, 'C');
            } else {
                $pdf->SetX(100);
                $pdf->Cell(30, 6,' - ',0,0, 'C');
            }
            $gsm_name_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($reel_size_name[$p])){
                $pdf->SetX(130);
                $pdf->MultiCell(35, 6,$obj->encode_decode('decrypt', $reel_size_name[$p]), 0, 'R');
            } else {
                $pdf->SetX(130);
                $pdf->MultiCell(35, 6,' - ', 0, 'C');
            }
            $size_y = $pdf->GetY() - $product_y;

            $pdf->SetY($product_y);
            if(!empty($reel_weight[$p])){
                $pdf->SetX(165);
                $pdf->MultiCell(35, 6,$reel_weight[$p] . " " . $unit_name , 0, 'R');
            } else {
                $pdf->SetX(165);
                $pdf->Cell(35, 6,' - ',0,1, 'L');
            }
            $weight_y = $pdf->GetY() - $product_y;
        

        $y_array = array($parent_y,$reel_no_y,$size_y,$reel_name_y, $weight_y, $gsm_name_y);
        $product_max = max($y_array);

        $pdf->SetY($product_y);
        $pdf->SetX(10);
   
            $pdf->Cell(10,$product_max,'',1,0,'C');
            $pdf->Cell(40,$product_max,'',1,0,'C');
            $pdf->Cell(40,$product_max,'',1,0,'C');
            $pdf->Cell(30,$product_max,'',1,0,'C');
            $pdf->Cell(35,$product_max,'',1,0,'C');
            $pdf->Cell(35,$product_max,'',1,1,'C');

        $product_y += $product_max;
        $s_no++;
        $total_weight += $reel_weight[$p];

    }
   
    
}

$end_y = $pdf->GetY();

$last_page_count = $s_no - $last_count;

if (($footer_height + $end_y) > 270) {
    $y = $pdf->GetY();
    $pdf->SetY($y_axis);
    $pdf->SetX(10);

    $pdf->Cell(10,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(40,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(40,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(30,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(35,270 - $y_axis,'',1,0,'C');
    $pdf->Cell(35,270 - $y_axis,'',1,1,'C');


    $pdf->SetFont('Arial','I',7);
    $pdf->SetY(-15);
    $pdf->SetX(10);
    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);

    $pdf->SetTitle('Rolling & Cutting');
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFont('Arial', 'BI', 10);



    $y2 = $pdf->GetY();
    $y = $pdf->GetY();
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetY(11);
    
    $file_name="Rolling & Cutting";

    include("rpt_header.php");
    if($deleted == '0'){
        include("rpt_watermark.php");
    }

    if($deleted == '1') {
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
    $pdf->Cell(90, 4, 'Rolling & Cutting Date : ', 0, 0, 'L', 0);
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetX(47);
    $pdf->Cell(20, 4, date('d-m-Y',strtotime($rolling_cutting_date)), 0, 0, 'L', 0);
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetX(150);
    $pdf->Cell(22, 4, 'Bill Number : ', 0, 0, 'L', 0);
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(20, 4,$rolling_cutting_number, 0, 1, 'L', 0);
    $pdf->Cell(0, 2, '', 0, 1, 'L', 0);


    $starting_y = $pdf->GetY();
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->SetFillColor(101,114,122);
    $pdf->SetTextColor(255,255,255);
    $pdf->SetX(10);
    $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
    $pdf->Cell(40, 7, 'Parent Reel No', 1, 0, 'C', 1);
    $pdf->Cell(40, 7, 'Reel No', 1, 0, 'C', 1);
    $pdf->Cell(30, 7, 'GSM', 1, 0, 'C', 1);
    $pdf->Cell(35, 7, 'Reel Size', 1, 0, 'C', 1);
    $pdf->Cell(35, 7, 'Reel Weight', 1, 1, 'C', 1);
    $pdf->SetTextColor(0,0,0);
       
        
    
    $pdf->SetFont('Arial', '', 8);

    $y_axis = $pdf->GetY();
    $content_height = 270 - $footer_height;

    $pdf->SetY($y_axis);
    $pdf->SetX(10);
   
        $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(40,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(40,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(30,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(35,$content_height - $y_axis,'',1,0,'C');
        $pdf->Cell(35,$content_height - $y_axis,'',1,1,'C');
    
   
    $pdf->SetY($content_height);
}

$max_page = max($total_pages);


$pdf->SetY($y_axis);
$pdf->SetX(10);

$pdf->Cell(10,187 + $height,'',1,0,'C');
$pdf->Cell(40,187 + $height,'',1,0,'C');
$pdf->Cell(40,187 + $height,'',1,0,'C');
$pdf->Cell(30,187 + $height,'',1,0,'C');
$pdf->Cell(35,187 + $height,'',1,0,'C');
$pdf->Cell(35,187 + $height,'',1,1,'C');


    
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetX(10);

    $pdf->Cell(155,5,'Total Weight',1,0,'R',0);
    $pdf->SetX(165);
    $pdf->Cell(35,5,$obj->numberFormat($total_weight,2) ." Kg" ,1,1,'R',0);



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

$pdf->Output('I', $rolling_cutting_number);
}
