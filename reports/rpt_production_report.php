<?php 
    include("../include_user_check_and_files.php");
	

    $from_date=""; $to_date=""; $product_id = ""; $reel_no = ""; $reel_id = ""; $open_weight = 0; $product_type = '1';  $total_records_list = array(); $from_date = date('Y-m-d', strtotime('-7 days')); $to_date = date('Y-m-d'); $current_date = date('Y-m-d'); $from = "";

    if(isset($_REQUEST['from_date'])) {
        $from_date = $_REQUEST['from_date'];
    }
    if(isset($_REQUEST['to_date'])) {
        $to_date = $_REQUEST['to_date'];
    }
    if(isset($_REQUEST['filter_product_id'])) {
        $product_id = $_REQUEST['filter_product_id'];
    }

    if(isset($_REQUEST['filter_reel_no'])) {
        $reel_no = $_REQUEST['filter_reel_no'];
    }
    if(isset($_REQUEST['filter_reel_id'])) {
        $reel_id = $_REQUEST['filter_reel_id'];
    }
    
    if(isset($_REQUEST['filter_product_type'])) {
        $product_type = $_REQUEST['filter_product_type'];
    }

    if(isset($_REQUEST['filter_open_weight'])) {
        $open_weight = $_REQUEST['filter_open_weight'];
    }

    if(isset($_REQUEST['from'])) {
        $from = $_REQUEST['from'];
    }
    $case_contain = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id,'sub_unit_contains');

    $product_list = array(); $report_list = array();
    $product_list = $obj->getProductionProductList($product_id, $from_date, $to_date);
    // print_r($product_list);
    $report_list = $obj->getProductionProductReportList($from_date, $to_date, $product_id, $reel_no);

    if(empty($product_id) && $product_type == '2') {
        $total_records_list = $obj->getFinishedProductReportList('2',$product_id, $from_date, $to_date);
        $product_list = $obj->getFinishedProductReportList('2','', '','');
    } else if(!empty($product_id) && $product_type == '2'){
        $product_list = $obj->getFinishedProductReportList('2','', '','');
        $total_records_list = $obj->getProductionFinishedReportList($from_date,$to_date,'2',$product_id);
    }
    $unit_list = array();
    $unit_list = $obj->getTableRecords($GLOBALS['unit_table'], 'bill_company_id', $GLOBALS['bill_company_id']);



    require_once('../fpdf/AlphaPDF.php');
    $pdf = new AlphaPDF('P','mm','A4');
    $pdf->AliasNbPages(); 
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);

    $file_name="Production Report";
    include("rpt_header.php");
    
    $pdf->SetY($header_end);

    $bill_to_y = $pdf->GetY();

    $s_no = 1; $footer_height = 15; $height = 0; $l = 0;  $total = 0;  $total_inward = 0; $total_outward = 0;

    $pdf->SetFont('Arial','B',8);
    if(!empty($product_type) && $product_type == '1') {
        if(empty($reel_no)) {
            $total_pages = array(1);
            $page_number = 1;
            $last_count = 0;
            // $pdf->SetY($bill_to_y);
            // $pdf->SetX(10);
            // $pdf->Cell(190,7,'Raw Material Production Report - ( '.date('d-m-Y',strtotime($from_date)) .' to '.date('d-m-Y',strtotime($to_date)).' )',1,1,'C',0);
            $pdf->SetX(10);
            $pdf->Cell(20,8,'S.No',1,0,'C',0);
            $pdf->Cell(90,8,'Reel Number',1,0,'C',0);
            $pdf->Cell(80,8,'Weight (Ton)',1,1,'C',0);
            $pdf->SetFont('Arial','',8);
            
            $y_axis=$pdf->GetY();

            $s_no = "1";
            if(!empty($total)){
                $height -= 15;
                $footer_height += 15;
            }
            
            if(!empty($product_list)) {
                $previous_product_id = "";
                foreach($product_list as $key => $data) {
                    if($pdf->GetY() > 270){
                        $y = $pdf->GetY();

                        $pdf->SetFont('Arial','I',7);
                        $pdf->SetY(-15);
                        $pdf->SetX(10);
                        $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                        $pdf->AddPage();
                        $pdf->SetAutoPageBreak(false);
                        $page_number += 1;
                        $total_pages[] = $page_number;
                        $last_count = $l+1;
                        $pdf->SetFont('Arial','B',9);

                        $file_name="Production Report";
                        include("rpt_header.php");
                        
                        $pdf->SetY($header_end);

                        $bill_to_y = $pdf->GetY();
                        // $pdf->SetY($bill_to_y);
                        // $pdf->SetX(10);
                        // $pdf->Cell(190,7,'Production Report - ( '.date('d-m-Y',strtotime($from_date)) .' to '.$to_date.' )',1,1,'C',0);
                        $pdf->SetX(10);
                        $pdf->Cell(20,8,'S.No',1,0,'C',0);
                        $pdf->Cell(90,8,'Reel Number',1,0,'C',0);
                        $pdf->Cell(80,8,'Weight (Ton)',1,1,'C',0);
                        $pdf->SetFont('Arial','',8);

                        $y_axis=$pdf->GetY();
                    }

                    if(!empty($data['product_id']) && $previous_product_id != $data['product_id']) { 
                        if(!empty($data['product_name'])) { 
                            $pdf->SetX(10);
                            $pdf->SetFont('Arial','B',8);
                            $pdf->Cell(190,7,$obj->encode_decode('decrypt', $data['product_name']),1,1,'C',0);
                        }
                    }

                    $pdf->SetFont('Arial','',8);
                    $pdf->SetX(10);
                    $pdf->Cell(20,6,$key+1,1,0,'C',0);
                    
                    if(!empty($data['reel_no'])) {
                        $pdf->SetX(30);
                        $pdf->Cell(90,6,$data['reel_no'],1,0,'C',0);
                    }
                    else{
                        $pdf->SetX(30);
                        $pdf->Cell(90,6,' - ',1,0,'C',0);
                    }
                
                    if(!empty($data['total_inward'])) {
                        $pdf->SetX(120);
                        $total += $data['total_inward'];
                        $pdf->Cell(80,6, $data['total_inward'],1,1,'R',0);
                        
                    } else {
                        $pdf->SetX(120);
                        $pdf->Cell(80,6,' - ',1,1,'R',0);
                    }
                    $previous_product_id = $data['product_id'];

                    
                }

                $end_y = $pdf->GetY();

                $last_page_count = $s_no - $last_count;
                
                // if(($footer_height+$end_y) >= 270){
            
                //     $y = $pdf->GetY();
                //     $pdf->SetY($y_axis);
                //     $pdf->SetX(10);
                //     $pdf->Cell(20,270-$y_axis,'',1,0,'C',0);
                //     $pdf->Cell(90,270-$y_axis,'',1,0,'C',0);
                //     $pdf->Cell(80,270-$y_axis,'',1,1,'C',0);
            
            
                //     $next_page = $pdf->PageNo()+1;
                //     $pdf->SetFont('Arial','I',7);
                //     $pdf->SetY(-15);
                //     $pdf->SetX(10);
                //     $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                //     $pdf->SetFont('Arial','B',9);

                //     $pdf->AddPage();
                //     $pdf->SetAutoPageBreak(false);

                //     $file_name="Production Report";
                //     include("rpt_header.php");
                    
                //     $pdf->SetY($header_end);
                //     $bill_to_y = $pdf->GetY();

                //     $pdf->SetFont('Arial','B',8);
                //     $pdf->SetY($bill_to_y);
                //     $pdf->SetX(10);
                //     $pdf->Cell(190,7,'Raw Material Production Report - ( '.date('d-m-Y',strtotime($from_date)) .' to '.date('d-m-Y',strtotime($to_date)).' )',1,1,'C',0);
                //     $pdf->SetX(10);
                //     $pdf->Cell(20,8,'S.No',1,0,'C',0);
                //     $pdf->Cell(90,8,'Reel Number',1,0,'C',0);
                //     $pdf->Cell(80,8,'Weight (Ton)',1,1,'C',0);
                //     $pdf->SetFont('Arial','',8);
                    
                //     $y_axis=$pdf->GetY();

                //     $content_height = 270 - $footer_height;
                //     $pdf->SetY($y_axis);
                //     $pdf->SetX(10);
                //     $pdf->Cell(20,($content_height-$y_axis),'',1,0);
                //     $pdf->Cell(90,($content_height-$y_axis),'',1,0);
                //     $pdf->Cell(80,($content_height-$y_axis),'',1,1);
                //     $pdf->SetY($content_height);
                // } 
                // else {
                //     $content_height = 270 - $footer_height;
                //     $pdf->SetY($y_axis);
                //     $pdf->SetX(10);
                //     $pdf->Cell(20,($content_height-$y_axis),'',1,0);
                //     $pdf->Cell(90,($content_height-$y_axis),'',1,0);
                //     $pdf->Cell(80,($content_height-$y_axis),'',1,1);
                // }
                
                $pdf->SetFont('Arial','B',8);
            
                $pdf->SetX(10);
                $pdf->Cell(110,8,'Total Quantity',1,0,'R',0);

                if(!empty($total)) {
                    $pdf->SetX(120);
                    $pdf->Cell(80,8, $total,1,1,'R',0);
                    
                } else {
                    $pdf->SetX(120);
                    $pdf->Cell(80,8,' - ',1,1,'R',0);
                }
            }
        } else {
            
            $total_pages = array(1);
            $page_number = 1;
            $last_count = 0;

            $pdf->SetX(10);
            $pdf->Cell(10, 8, 'S.No', 1, 0, 'C', 0);
            $pdf->Cell(50, 8, 'Reel Number', 1, 0, 'C', 0);
            $pdf->Cell(50, 8, 'Process', 1, 0, 'C', 0);
            $pdf->Cell(40, 8, 'Inward (Kg)', 1, 0, 'C', 0);
            $pdf->Cell(40, 8, 'Outward (Kg)',1, 1, 'C', 0);

            $start_y = $pdf->GetY();

            $y_axis = $pdf->GetY();

            if(!empty($total_inward) || !empty($total_outward)){
                $height -= 15;
                $footer_height += 15;
            }
            $pdf->SetFont('Arial','',8);


            if(!empty($report_list)) {

                $pdf->SetY($start_y);
                $pdf->SetX(10);
                $pdf->SetFont('Arial','B',8);
                $pdf->Cell(110, 7,'Opening Weight',1, 0, 'R', 0);
                $pdf->SetFont('Arial','',8);

                $pdf->SetY($start_y);
                if(!empty($open_weight)) { 
                    $pdf->SetX(120);
                    $pdf->Cell(40, 7,$open_weight* (float)$case_contain, 1,0,'R', 0); 
                    $total_inward += ($open_weight* (float)$case_contain);
                } 
                else{
                    $pdf->SetY($start_y);
                    $pdf->SetX(120);
                    $pdf->Cell(40, 7,'-', 1,0, 'C', 0);
                }

                $pdf->SetY($start_y);
                $pdf->SetX(160);
                $pdf->Cell(40, 7,'-', 1,1, 'C', 0);

                $product_start_y = $pdf->GetY();

                foreach($report_list as $data) {
                    if($data['unit_id'] == $unit_list[0]['unit_id']) {
                        if($data['total_inward'] != $GLOBALS['null_value'] && !empty($data['total_inward'])) {
                            $data['total_inward'] = $data['total_inward'] * (float)$case_contain;
                        }
                        if($data['total_outward'] != $GLOBALS['null_value'] && !empty($data['total_outward'])) {
                            $data['total_outward'] = $data['total_outward'] * (float)$case_contain;
                        }
                    }
                    if($pdf->GetY() > 270){
                        
                        $y = $pdf->GetY();
                        
                        $pdf->SetFont('Arial','I',7);

                        $pdf->SetY(-15);
                        $pdf->SetX(10);
                        $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                        $pdf->AddPage();
                        $pdf->SetAutoPageBreak(false);
                        $page_number += 1;
                        $total_pages[] = $page_number;
                        $last_count = $l+1;
                        $pdf->SetFont('Arial','B',9);
                
                        $file_name="Production Report";
                        include("rpt_header.php");
                        
                        $pdf->SetY($header_end);

                        $pdf->SetX(10);
                        $pdf->Cell(10, 8, 'S.No', 1, 0, 'C', 0);
                        $pdf->Cell(50, 8, 'Reel Number', 1, 0, 'C', 0);
                        $pdf->Cell(50, 8, 'Process', 1, 0, 'C', 0);
                        $pdf->Cell(40, 8, 'Inward (Kg)', 1, 0, 'C', 0);
                        $pdf->Cell(40, 8, 'Outward (Kg)',1, 1, 'C', 0);
                        $product_start_y = $pdf->GetY();
                        $pdf->SetFont('Arial','',8);
                        $y_axis=$pdf->GetY();
                    }
                    $date_y = ""; $type_y = ""; $remarks_y = ""; $party_y = ""; $godown_y = ""; $case_y = ""; $inward_y = ""; $outward_y = "";  $y_array = array(); $max_y = ""; $brand_y = ""; $godown_room_y = ""; $outward = 0;

                    $pdf->SetY($product_start_y);
                    $pdf->SetX(10);
                    $pdf->MultiCell(10, 7, $s_no, 0, 'C', 0);

                    $pdf->SetY($product_start_y);
                    if(!empty($data['reel_no'])) {
                        $reel_no = "";
                        $reel_no = $data['reel_no'];
                        $pdf->SetX(20);
                        $pdf->MultiCell(50, 7, $reel_no, 0, 'C', 0);
                    }
                    else{
                        $pdf->SetY($product_start_y);
                        $pdf->SetX(20);
                        $pdf->MultiCell(50, 7,'-', 0, 'C', 0);
                    }

                    $reel_no_y = $pdf->GetY() - $product_start_y;

                    $pdf->SetY($product_start_y);
                    if(!empty($data['stock_type'])) {
                        $pdf->SetX(70);
                        $pdf->MultiCell(50, 7, $data['stock_type'], 0, 'C', 0);
                        
                    }
                    else{
                        $pdf->SetY($product_start_y);
                        $pdf->SetX(70);
                        $pdf->MultiCell(50, 7, '-', 0, 'C', 0);
                        $type_y = $pdf->GetY();
                    }

                    $type_y = $pdf->GetY() - $product_start_y;

                    
                    
                    if($data['total_inward'] != $GLOBALS['null_value']) {
                        $total_inward += $data['total_inward'];
                        $inward = $data['total_inward'];
                    }

                    $pdf->SetY($product_start_y);
                    if(!empty($inward)){
                        $pdf->SetX(120);
                        $pdf->MultiCell(40, 7, $inward, 0, 'R', 0);
                    } else {
                        $pdf->SetX(120);
                        $pdf->MultiCell(40, 7,' - ', 0, 'C', 0);
                    }

                    $inward_y = $pdf->GetY() - $product_start_y;


                    if($data['total_outward'] != $GLOBALS['null_value']) {
                        $total_outward += $data['total_outward'];
                        $outward = $data['total_outward'];
                    }
                    
                    $pdf->SetY($product_start_y);
                    if(!empty($outward)){
                        $pdf->SetX(160);
                        $pdf->MultiCell(40, 7, $outward, 0, 'R', 0);
                    } else {
                        $pdf->SetX(160);
                        $pdf->MultiCell(40, 7,' - ', 0, 'C', 0);
                    }
                    $outward_y = $pdf->GetY() - $product_start_y;

                    $max_y = max(array($reel_no_y,$inward_y, $outward_y));
                    
                    $pdf->SetY($product_start_y);
                    $pdf->SetX(10);
                    $pdf->Cell(10,$max_y,'',1,0,'C');
                    $pdf->Cell(50,$max_y,'',1,0,'C');
                    $pdf->Cell(50,$max_y,'',1,0,'C');
                    $pdf->Cell(40,$max_y,'',1,0,'C');
                    $pdf->Cell(40,$max_y,'',1,1,'C');


                    $product_start_y += $max_y;
                    $pdf->SetY($product_start_y);
                    
                    $s_no++;
                    $product_start_y = $pdf->GetY();

                }
                
                $pdf->SetFont('Arial','B',8);
                $pdf->SetX(10);
                $pdf->Cell(110,8,'Total Quantity',1,0,'R',0);
                

                if(!empty($total_inward)){
                    $pdf->SetX(120);
                    $pdf->cell(40, 8, $obj->numberFormat($total_inward,2),1, 0, 'R', 0);
                } else {
                    $pdf->SetX(120);
                    $pdf->cell(40, 8,' - ',1, 0, 'C', 0);
                }

                if(!empty($total_outward)){
                    $pdf->SetX(160);
                    $pdf->cell(40, 8, $obj->numberFormat($total_outward,2),1, 1, 'R', 0);
                } else {
                    $pdf->SetX(160);
                    $pdf->cell(40, 8,' - ',1, 1, 'C', 0);
                }
                
                $pdf->SetFont('Arial','B',8);
                $pdf->SetX(10);
                $pdf->Cell(110,8,'Balance',1,0,'R',0);
                

                $current_stock_total = 0;
                if($total_inward > $total_outward){
                    $current_stock_total = $total_inward - $total_outward;
                    $pdf->SetX(120);
                    $pdf->cell(40, 8,$obj->numberFormat($current_stock_total,2),1, 0, 'R', 0);
                } else{
                    $pdf->SetX(120);
                    $pdf->cell(40, 8, '-',1, 0, 'C', 0);
                }

                if($total_outward > $total_inward ){
                    $current_stock_total = $total_outward - $total_inward;
                    $pdf->SetX(160);
                    $pdf->cell(40, 8, $obj->numberFormat($current_stock_total,2),1, 1, 'R', 0);
                }else{
                    $pdf->SetX(160);
                    $pdf->cell(40, 8, '-',1, 1, 'C', 0);
                }

                
            }

            
        }
    } elseif($product_type == '2' && empty($product_id)) {
            $total_pages = array(1);
            $page_number = 1;
            $last_count = 0;
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            $pdf->Cell(190,7,'Product Overall Stock - ( '.date('d-m-Y',strtotime($from_date)) .' to '.date('d-m-Y',strtotime($to_date)).' )',1,1,'C',0);
            $pdf->SetX(10);
            $pdf->Cell(20,8,'S.No',1,0,'C',0);
            $pdf->Cell(90,8,'Product Name',1,0,'C',0);
            $pdf->Cell(80,8,'Current Stock',1,1,'C',0);
            $pdf->SetFont('Arial','',8);
            
            $y_axis=$pdf->GetY();

            $total_stock = 0; $sno = 1;
            if(!empty($total_stock)){
                $height -= 15;
                $footer_height += 15;
            }
            
            if(!empty($total_records_list)) {
                $previous_product_id = "";
                foreach($total_records_list as $key => $data) {
                    if($pdf->GetY() > 270){
                        $y = $pdf->GetY();

                        $pdf->SetFont('Arial','I',7);
                        $pdf->SetY(-15);
                        $pdf->SetX(10);
                        $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                        $pdf->AddPage();
                        $pdf->SetAutoPageBreak(false);
                        $page_number += 1;
                        $total_pages[] = $page_number;
                        $last_count = $l+1;
                        $pdf->SetFont('Arial','B',9);

                        $file_name="Production Report";
                        include("rpt_header.php");
                        
                        $pdf->SetY($header_end);

                        $bill_to_y = $pdf->GetY();
                        $pdf->SetY($bill_to_y);
                        $pdf->SetX(10);
                        $pdf->Cell(190,7,'Product Overall Stock - ( '.date('d-m-Y',strtotime($from_date)) .' to '.date('d-m-Y',strtotime($to_date)).' )',1,1,'C',0);
                        $pdf->SetX(10);
                        $pdf->Cell(20,8,'S.No',1,0,'C',0);
                        $pdf->Cell(90,8,'Product Name',1,0,'C',0);
                        $pdf->Cell(80,8,'Current Stock',1,1,'C',0);
                        $pdf->SetFont('Arial','',8);

                        $y_axis=$pdf->GetY();
                    }

                    $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'unit_name');
                    $unit_name = $obj->encode_decode('decrypt',$unit_name);

                    $pdf->SetFont('Arial','',8);
                    $pdf->SetX(10);
                    $pdf->Cell(20,6,$sno,1,0,'C',0);
                    
                    if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                        $product_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'product_name');
                        $pdf->SetX(30);
                        $pdf->Cell(90,6,$obj->encode_decode('decrypt', $product_name),1,0,'C',0);
                    }
                    else{
                        $pdf->SetX(30);
                        $pdf->Cell(90,6,' - ',1,0,'C',0);
                    }
                
                    if(!empty($data['total_inward'])) {
                        $pdf->SetX(120);
                        $total_stock += $data['total_inward'];
                        $pdf->Cell(80,6, $data['total_inward'].' '.$unit_name,1,1,'R',0);
                        
                    } else {
                        $pdf->SetX(120);
                        $pdf->Cell(80,6,' - ',1,1,'R',0);
                    }

                    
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
            
            
                    $next_page = $pdf->PageNo()+1;
                    $pdf->SetFont('Arial','I',7);
                    $pdf->SetY(-15);
                    $pdf->SetX(10);
                    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                    $pdf->SetFont('Arial','B',9);

                    $pdf->AddPage();
                    $pdf->SetAutoPageBreak(false);

                    $file_name="Production Report";
                    include("rpt_header.php");
                    
                    $pdf->SetY($header_end);
                    $bill_to_y = $pdf->GetY();

                    $pdf->SetFont('Arial','B',8);
                    $pdf->SetY($bill_to_y);
                    $pdf->SetX(10);
                    $pdf->Cell(190,7,'Product Overall Stock - ( '.date('d-m-Y',strtotime($from_date)) .' to '.date('d-m-Y',strtotime($to_date)).' )',1,1,'C',0);
                    $pdf->SetX(10);
                    $pdf->Cell(20,8,'S.No',1,0,'C',0);
                    $pdf->Cell(90,8,'Product Name',1,0,'C',0);
                    $pdf->Cell(80,8,'Current Stock',1,1,'C',0);
                    $pdf->SetFont('Arial','',8);
                    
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
        
    } else if($product_type == '2' && !empty($product_id)) {
            
            $total_pages = array(1);
            $page_number = 1;
            $last_count = 0;

            $bill_to_y = $pdf->GetY();
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            $pdf->Cell(190,7,'Product Overall Stock - ( '.date('d-m-Y',strtotime($from_date)) .' to '.date('d-m-Y',strtotime($to_date)).' )',1,1,'C',0);

            $pdf->SetX(10);
            $pdf->Cell(20, 8, 'S.No', 1, 0, 'C', 0);
            $pdf->Cell(60, 8, 'Date', 1, 0, 'C', 0);
            $pdf->Cell(60, 8, 'Remarks', 1, 0, 'C', 0);
            $pdf->Cell(50, 8, 'Inward (Kg)',1, 1, 'C', 0);
            $pdf->SetFont('Arial','',8);

            $start_y = $pdf->GetY();

            $y_axis = $pdf->GetY();

            if(!empty($total_stock)){
                $height -= 15;
                $footer_height += 15;
            }
            $pdf->SetFont('Arial','',8);


            if(!empty($total_records_list)) {
                $total_stock = 0;

                foreach($total_records_list as $data) {
                    if($pdf->GetY() > 270){
                        
                        $y = $pdf->GetY();
                        
                        $pdf->SetFont('Arial','I',7);

                        $pdf->SetY(-15);
                        $pdf->SetX(10);
                        $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                        $pdf->AddPage();
                        $pdf->SetAutoPageBreak(false);
                        $page_number += 1;
                        $total_pages[] = $page_number;
                        $last_count = $l+1;
                        $pdf->SetFont('Arial','B',9);
                
                        $file_name="Production Report";
                        include("rpt_header.php");
                        
                        $pdf->SetY($header_end);

                        $bill_to_y = $pdf->GetY();
                        $pdf->SetY($bill_to_y);
                        $pdf->SetX(10);
                        $pdf->Cell(190,7,'Product Overall Stock - ( '.date('d-m-Y',strtotime($from_date)) .' to '.date('d-m-Y',strtotime($to_date)).' )',1,1,'C',0);

                        $pdf->SetX(10);
                        $pdf->Cell(20, 8, 'S.No', 1, 0, 'C', 0);
                        $pdf->Cell(60, 8, 'Date', 1, 0, 'C', 0);
                        $pdf->Cell(60, 8, 'Remarks', 1, 0, 'C', 0);
                        $pdf->Cell(50, 8, 'Inward (Kg)',1, 1, 'C', 0);
                        $start_y = $pdf->GetY();
                        $pdf->SetFont('Arial','',8);

                        $y_axis=$pdf->GetY();
                    }
                    $date_y = ""; $type_y = ""; $remarks_y = ""; $party_y = ""; $godown_y = ""; $case_y = ""; $inward_y = ""; $outward_y = "";  $y_array = array(); $max_y = ""; $brand_y = ""; $godown_room_y = ""; $outward = 0;

                    $pdf->SetY($start_y);
                    $pdf->SetX(10);
                    $pdf->MultiCell(20, 7, $s_no, 0, 'C', 0);

                    $pdf->SetY($start_y);
                    if(!empty($data['stock_date'])) {
                        $stock_date = "";
                        $stock_date = date('d-m-Y', strtotime($data['stock_date']));
                        $pdf->SetX(30);
                        $pdf->MultiCell(60, 7, $stock_date, 0, 'C', 0);
                    }
                    else{
                        $pdf->SetY($start_y);
                        $pdf->SetX(30);
                        $pdf->MultiCell(60, 7,'-', 0, 'C', 0);
                    }

                    $date_y = $pdf->GetY() - $start_y;

                    $pdf->SetY($start_y);
                    if(!empty($data['remarks'])) {
                        $pdf->SetX(90);
                        $pdf->MultiCell(60, 7, $data['remarks'], 0, 'C', 0);
                        
                    }
                    else{
                        $pdf->SetY($start_y);
                        $pdf->SetX(90);
                        $pdf->MultiCell(60, 7, '-', 0, 'C', 0);
                        $type_y = $pdf->GetY();
                    }

                    $type_y = $pdf->GetY() - $start_y;

                    

                    $pdf->SetY($start_y);
                    if(!empty($data['inward_unit'])){
                        $pdf->SetX(150);
                        $pdf->MultiCell(50, 7, $data['inward_unit'], 0, 'R', 0);
                        $total_stock += $data['inward_unit'];
                    } else {
                        $pdf->SetX(150);
                        $pdf->MultiCell(50, 7,' - ', 0, 'C', 0);
                    }

                    $inward_y = $pdf->GetY() - $start_y;

                    $max_y = max(array($date_y,$inward_y, $type_y));
                    
                    $pdf->SetY($start_y);
                    $pdf->SetX(10);
                    $pdf->Cell(20,$max_y,'',1,0,'C');
                    $pdf->Cell(60,$max_y,'',1,0,'C');
                    $pdf->Cell(60,$max_y,'',1,0,'C');
                    $pdf->Cell(50,$max_y,'',1,1,'C');


                    $start_y += $max_y;
                    $pdf->SetY($start_y);
                    
                    $s_no++;
                    $start_y = $pdf->GetY();

                }
                
                $pdf->SetFont('Arial','B',8);
                $pdf->SetX(10);
                $pdf->Cell(140,8,'Total Quantity',1,0,'R',0);
                

                if(!empty($total_stock)){
                    $pdf->SetX(150);
                    $pdf->cell(50, 8, $obj->numberFormat($total_stock,2),1, 1, 'R', 0);
                } else {
                    $pdf->SetX(150);
                    $pdf->cell(50, 8,' - ',1, 1, 'C', 0);
                }

                
            }

            
    }

    $pdf->SetFont('Arial','I',7);
    $pdf->SetY(-15);
    $pdf->SetX(10);
    $pdf->Cell(190,3,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
    
    $pdf_name = "Production Report.pdf";
    $pdf->Output($from, $pdf_name);
?>