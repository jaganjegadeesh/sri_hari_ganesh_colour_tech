<?php 
    include("../include_user_check_and_files.php");
	

    $product_id = ""; $category_id = ""; $gsm_id = ""; $reel_id = ""; $brand_id =""; $material_type = "";     $product_id ="";  $godown_id ="";
    $from_date=""; $to_date=""; $product_type = ""; $from = "";
    $from_date = date('Y-m-d', strtotime('-7 days')); $to_date = date('Y-m-d'); $current_date = date('Y-m-d');

    if(isset($_REQUEST['from_date'])) {
        $from_date = $_REQUEST['from_date'];
    }
    if(isset($_REQUEST['to_date'])) {
        $to_date = $_REQUEST['to_date'];
    }
    if(isset($_REQUEST['filter_product_id'])) {
        $product_id = $_REQUEST['filter_product_id'];
    }
    if(isset($_REQUEST['filter_gsm_id'])) {
        $gsm_id = $_REQUEST['filter_gsm_id'];
    }
    if(isset($_REQUEST['filter_brand_id'])) {
        $brand_id = $_REQUEST['filter_brand_id'];
    }
    if(isset($_REQUEST['filter_reel_id'])) {
        $reel_id = $_REQUEST['filter_reel_id'];
    }
    if(isset($_REQUEST['filter_material_type'])) {
        $material_type = $_REQUEST['filter_material_type'];
    }
    
    if(isset($_POST['filter_product_type'])) {
        $product_type = $_POST['filter_product_type'];
    }

    if(isset($_POST['filter_product_id'])) {
        $product_id = $_POST['filter_product_id'];
        $product_type = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'product_type');
    }
    $product_list = array();
    $product_list = $obj->getTableRecords($GLOBALS['product_table'], '','', '');

    $total_records_list = array();

    if(empty($product_id)) {
        $total_records_list = $obj->getSalesProductList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date);
    }
    else if(!empty($product_id)) {
        $total_records_list = $obj->getProductwiseSalesStockReportList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date);
    }


    require_once('../fpdf/AlphaPDF.php');
    $pdf = new AlphaPDF('P','mm','A4');
    $pdf->AliasNbPages(); 
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);

    $file_name="Sales Stock Report";
    include("rpt_header.php");
    
    $pdf->SetY($header_end);

    $bill_to_y = $pdf->GetY();

    $s_no = 1; $footer_height = 15; $height = 0; $l = 0; 
    $total_stock = 0;
    $pdf->SetFont('Arial','B',8);
    if(empty($product_id)) {
        if(!empty($total_records_list)) {
            $total_pages = array(1);
            $page_number = 1;
            $last_count = 0;
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            $pdf->Cell(190,7,'Product Overall Sales - ( '.date('d-m-Y',strtotime($from_date)) .' to '.date('d-m-Y',strtotime($to_date)).' )',1,1,'C',0);
            $pdf->SetX(10);
            $pdf->Cell(20,8,'S.No',1,0,'C',0);
            $pdf->Cell(90,8,'Product Name',1,0,'C',0);
            $pdf->Cell(80,8,'Quantity',1,1,'C',0);
            $pdf->SetFont('Arial','',7);
            
            $y_axis=$pdf->GetY();

            $s_no = "1"; $total_stock = 0; $content_height = 0;
            if(!empty($total_stock)){
                $height -= 15;
                $footer_height += 15;
            }
            
            foreach($total_records_list as $key => $data) {
                if($pdf->GetY() > 270){
                    $y = $pdf->GetY();

                    $pdf->SetFont('Arial','I',7);
                    $pdf->SetY(277);
                    $pdf->SetX(10);
                    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                    $pdf->AddPage();
                    $pdf->SetAutoPageBreak(false);
                    $page_number += 1;
                    $total_pages[] = $page_number;
                    $last_count = $l+1;
                    $pdf->SetFont('Arial','B',9);

                    $file_name="Sales Stock Report";
                    include("rpt_header.php");
                    
                    $pdf->SetY($header_end);

                    $bill_to_y = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetX(10);
                    $pdf->Cell(190,7,'Product Overall Sales - ( '.date('d-m-Y',strtotime($from_date)) .' to '.$to_date.' )',1,1,'C',0);
                    $pdf->SetX(10);
                    $pdf->Cell(20,8,'S.No',1,0,'C',0);
                    $pdf->Cell(90,8,'Product',1,0,'C',0);
                    $pdf->Cell(80,8,'Quantity',1,1,'C',0);
                    $pdf->SetFont('Arial','',7);

                    $y_axis=$pdf->GetY();
                }

                $inward_unit = 0; $outward_unit = 0;
             
                $outward_unit = $obj->getSalesProductOutwardQty($data['product_id'],'');
                $current_stock_unit = 0; $current_stock_subunit = 0;
                $current_stock_unit = $outward_unit;
                $current_stock_unit = number_format($current_stock_unit, 2);
                $current_stock_unit = str_replace(",", "", $current_stock_unit);

                $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'unit_name');
                $unit_name = $obj->encode_decode('decrypt',$unit_name);


                $pdf->SetX(10);
                $pdf->Cell(20,6,$s_no,1,0,'C',0);
                
                $product_name = "";
                if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                    $product_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'product_name');
                    $pdf->SetX(30);
                    $pdf->Cell(90,6,$obj->encode_decode('decrypt', $product_name),1,0,'C',0);
                }
                else{
                    $pdf->SetX(30);
                    $pdf->Cell(90,6,' - ',1,0,'C',0);
                }

               
                if(!empty($current_stock_unit)) {
                    $pdf->SetX(120);
                    $total_stock += $current_stock_unit;
                    $pdf->Cell(80,6, $current_stock_unit.' '.$unit_name,1,1,'R',0);
                    
                } else {
                    $pdf->SetX(120);
                    $pdf->Cell(80,6,' - ',1,1,'R',0);
                }
                
                
                $s_no++;
            }

            

            $end_y = $pdf->GetY();

            $last_page_count = $s_no - $last_count;
            
            if(($footer_height+$end_y) >= 270){
        
                $y = $pdf->GetY();
                $pdf->SetY($y_axis);
                $pdf->SetX(10);
                $pdf->Cell(20,270-$y_axis,'',1,0,'C',0);
                $pdf->Cell(90,270-$y_axis,'',1,0,'C',0);
                $pdf->Cell(80,270-$y_axis,'',1,1,'C',0);
                $pdf->SetFont('Arial','I',7);
                $pdf->SetY(277);
                $pdf->SetX(10);
                $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                $pdf->SetFont('Arial','B',9);
       
                $pdf->AddPage();
                $pdf->SetAutoPageBreak(false);

                $file_name="Sales Stock Report";
                include("rpt_header.php");
                
                $pdf->SetY($header_end);
                $bill_to_y = $pdf->GetY();

                $pdf->SetFont('Arial','B',8);
                $pdf->SetY($bill_to_y);
                $pdf->SetX(10);
                $pdf->Cell(190,7,'Sales Stock Report - ( '.date('d-m-Y',strtotime($from_date)) .' - '.$to_date.' )',1,1,'C',0);
                $pdf->SetX(10);
                $pdf->Cell(20,8,'S.No',1,0,'C',0);
                $pdf->Cell(90,8,'Product Name',1,0,'C',0);
                $pdf->Cell(80,8,'Quantity',1,1,'C',0);
                $pdf->SetFont('Arial','',7);
                
                $y_axis=$pdf->GetY();

                $content_height = 270 - $footer_height;
                $pdf->SetY($y_axis);
                $pdf->SetX(10);
                $pdf->Cell(20,($content_height-$y_axis),'',1,0);
                $pdf->Cell(90,($content_height-$y_axis),'',1,0);
                $pdf->Cell(80,($content_height-$y_axis),'',1,1);
                $pdf->SetY($content_height);
            } 
            else {
                $content_height = 270 - $footer_height;
                $pdf->SetY($y_axis);
                $pdf->SetX(10);
                $pdf->Cell(20,($content_height-$y_axis),'',1,0);
                $pdf->Cell(90,($content_height-$y_axis),'',1,0);
                $pdf->Cell(80,($content_height-$y_axis),'',1,1);
            }
            
            $pdf->SetFont('Arial','B',8);
        
            $pdf->SetX(10);
            $pdf->Cell(110,8,'Total',1,0,'R',0);

            if(!empty($total_stock)) {
                $pdf->SetX(120);
                $pdf->Cell(80,8, $total_stock,1,1,'R',0);
                
            } else {
                $pdf->SetX(120);
                $pdf->Cell(80,8,' - ',1,1,'R',0);
            }
        }
    }
    else if(!empty($product_id)) {
        if(!empty($total_records_list)) {
            $total_pages = array(1);
            $page_number = 1;
            $last_count = 0;
            $inward_unit = 0; $outward_unit = 0;
            $outward_unit = $obj->getSalesProductOutwardQty($product_id,'');
                                                               
            $current_stock_unit = 0;
            $current_stock_unit = $outward_unit;
            $current_stock_unit = number_format($current_stock_unit, 2);
            $current_stock_unit = str_replace(",", "", $current_stock_unit);
            $current_stock = 0; $unit_name = ""; $stock_unit_name = "";
            $current_stock = $current_stock_unit;
            $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'unit_name');
            if($unit_name != $GLOBALS['null_value']) {
                $stock_unit_name = $obj->encode_decode('decrypt', $unit_name);
            }
            $gsm_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'gsm_name');
            if(!empty($gsm_name))
            {
                $gsm_name = $obj->encode_decode("decrypt",$gsm_name);
            }
            $reel_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'reel_name');
            if(!empty($reel_name))
            {
                $reel_name = $obj->encode_decode("decrypt",$reel_name);
            }

            if(!empty($product_id)) {
                $product_name = "";
                $product_name = $obj->GetTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'product_name');
            }
                      
        
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            if(empty($stock_type)){
                $pdf->Cell(190,7,'Product - '.$obj->encode_decode('decrypt', $product_name)." (Current Stock : ".$current_stock." ". $stock_unit_name.")",0,1,'C',0);
                $pdf->Cell(190,3,'GSM  '.$gsm_name." Reel  ".$reel_name,0,1,'C',0);
                $pdf->SetY($bill_to_y);
                $pdf->Cell(190,10,'',1,1,'C',0);
            }
            $product_start_y = $pdf->GetY();
            $pdf->SetX(10);
            $pdf->Cell(10, 8, 'S.No', 1, 0, 'C', 0);
            $pdf->Cell(25, 8, 'Date', 1, 0, 'C', 0);
            $pdf->Cell(25, 8, 'Type ', 1, 0, 'C', 0);
            $pdf->Cell(30, 8, 'Remarks', 1, 0, 'C', 0);
            $pdf->Cell(60, 8, 'Party', 1, 0, 'C', 0);
            $pdf->Cell(40, 8, 'Quantity (in '.$stock_unit_name.')',1, 1,'C', 0);
            
            $start_y = $pdf->GetY();

            $y_axis = $pdf->GetY();

            $total_inward = 0; $total_outward = 0; $s_no = '1'; $content_height = 0;
            if(!empty($total_inward) || !empty($total_outward)){
                $height -= 15;
                $footer_height += 15;
            }
            $pdf->SetFont('Arial','',7);
            
            foreach($total_records_list as $data) {
                $inward_unit = 0; $outward_unit = 0; $unit_name = ""; $subunit_name = ""; $outward_unit = 0; 
                if($pdf->GetY() > 260){
                    
                    $y = $pdf->GetY();
                    
    
                    $pdf->SetFont('Arial','I',7);

                    $pdf->SetY(277);
                    $pdf->SetX(10);
                    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                    $pdf->AddPage();
                    $pdf->SetAutoPageBreak(false);
                    $page_number += 1;
                    $total_pages[] = $page_number;
                    $last_count = $l+1;
                    $pdf->SetFont('Arial','B',9);
            
                    $file_name="Sales Stock Report";
                    include("rpt_header.php");
                    
                    $pdf->SetY($header_end);

                    $bill_to_y = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetX(10);
                    $pdf->Cell(190,7,'Product - '.$obj->encode_decode('decrypt', $product_name)." (Current Stock : ".$current_stock." ". $stock_unit_name.")",1,1,'C',0);
                    $pdf->SetX(10);
                    $pdf->Cell(10, 8, 'S.No', 1, 0, 'C', 0);
                    $pdf->Cell(25, 8, 'Date', 1, 0, 'C', 0);
                    $pdf->Cell(25, 8, 'Type ', 1, 0, 'C', 0);
                    $pdf->Cell(30, 8, 'Remarks', 1, 0, 'C', 0);
                    $pdf->Cell(60, 8, 'Party', 1, 0, 'C', 0);
                    $pdf->Cell(40, 8, 'quantity (in '.$stock_unit_name.')',1, 1, 'C', 0);
                    $start_y = $pdf->GetY();
                    $pdf->SetFont('Arial','',7);
                    $y_axis=$pdf->GetY();
                }
                $date_y = ""; $type_y = ""; $remarks_y = ""; $party_y = ""; $godown_y = ""; $case_y = ""; $inward_y = ""; $outward_y = "";  $y_array = array(); $max_y = ""; $brand_y = ""; $godown_room_y = ""; $outward = 0;

                $pdf->SetY($start_y);
                $pdf->SetX(10);
                $pdf->MultiCell(10, 7, $s_no, 0, 'C', 0);

                $pdf->SetY($start_y);
                if(!empty($data['stock_date'])) {
                    $stock_date = "";
                    $stock_date = date('d-m-Y', strtotime($data['stock_date']));
                    $pdf->SetX(20);
                    $pdf->MultiCell(25, 7, $stock_date, 0, 'C', 0);
                }
                else{
                    $pdf->SetY($start_y);
                    $pdf->SetX(20);
                    $pdf->MultiCell(25, 7,'-', 0, 'C', 0);
                }

                $date_y = $pdf->GetY() - $start_y;

                $pdf->SetY($start_y);
                if(!empty($data['stock_type'])) {
                    $pdf->SetX(45);
                    $pdf->MultiCell(25, 7, $data['stock_type'], 0, 'C', 0);
                    
                }
                else{
                    $pdf->SetY($start_y);
                    $pdf->SetX(45);
                    $pdf->MultiCell(25, 7, '-', 0, 'C', 0);
                    $type_y = $pdf->GetY();
                }

                $type_y = $pdf->GetY() - $start_y;

                $pdf->SetY($start_y);
                if(!empty($data['remarks']) && $data['remarks'] != $GLOBALS['null_value']) {
                    $pdf->SetX(70);
                    $pdf->MultiCell(30, 7, $data['remarks'], 0,  'C', 0);
                }
                else {
                    $pdf->SetX(70);
                    $pdf->MultiCell(30, 7, '-', 0,  'C', 0);
                }

                $remarks_y = $pdf->GetY() - $start_y;

                $pdf->SetY($start_y);
                if(!empty($data['party_id']) && $data['party_id'] != $GLOBALS['null_value']) {
                    $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $data['party_id'], 'name_mobile_city');
                    if(!empty($party_name) && ($party_name != $GLOBALS['null_value'])){
                        $party_name = $obj->encode_decode('decrypt', $party_name);
                    } else {
                        $party_name = "Counter Sales";
                    }
                    $pdf->SetX(100);
                    $pdf->MultiCell(60, 7, $party_name, 0, 'C', 0);
                }
                else {
                    $pdf->SetX(100);
                    $pdf->MultiCell(60, 7, '-', 0, 'C', 0);
                }

                $party_y = $pdf->GetY() - $start_y;

           
                if($data['outward_unit'] != $GLOBALS['null_value']) {
                    $total_outward += $data['outward_unit'];
                    $outward = $data['outward_unit'];
                }

                $pdf->SetY($start_y);
                if(!empty($outward)){
                    $pdf->SetX(160);
                    $pdf->MultiCell(40, 7, $outward, 0, 'R', 0);
                } else {
                    $pdf->SetX(160);
                    $pdf->MultiCell(40, 7,' 0 ', 0, 'C', 0);
                }

                $qty_y = $pdf->GetY() - $start_y;


                
                $pdf->SetY($start_y);
   

                $max_y = max(array($date_y,$type_y,$remarks_y,$party_y,$qty_y));
                
                $pdf->SetY($start_y);
                $pdf->SetX(10);
                $pdf->Cell(10,$max_y,'',1,0,'C');
                $pdf->Cell(25,$max_y,'',1,0,'C');
                $pdf->Cell(25,$max_y,'',1,0,'C');
                $pdf->Cell(30,$max_y,'',1,0,'C');
                $pdf->Cell(60,$max_y,'',1,0,'C');
                $pdf->Cell(40,$max_y,'',1,1,'C');

                $start_y += $max_y;
                $pdf->SetY($start_y);
                
                $s_no++;
                $start_y = $pdf->GetY();

            }
            
            $pdf->SetFont('Arial','B',7);
            $pdf->SetX(10);
            $pdf->Cell(150,8,'Total',1,0,'R',0);
            

      
            if(!empty($total_outward)){
                $pdf->SetX(160);
                $pdf->cell(40, 8, $total_outward,1, 1, 'R', 0);
            } else {
                $pdf->SetX(160);
                $pdf->cell(40, 8,' 0 ',1, 1, 'C', 0);
            }
            

            
        }
    }

    $pdf->SetFont('Arial','I',7);
    $pdf->SetY(272);
    $pdf->SetX(10);
    $pdf->Cell(190,3,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
    
    $pdf_name = "Sales Stock Report.pdf";
    $pdf->Output($from, $pdf_name);
?>