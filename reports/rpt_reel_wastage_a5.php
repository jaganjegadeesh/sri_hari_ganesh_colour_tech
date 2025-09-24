<?php
    include("../include_files.php");

    $from_date = date('Y-m-d', strtotime('-30 days')); $to_date = date('Y-m-d');$current_date = date('Y-m-d');

    $from_date = "";
    if(isset($_REQUEST['from_date'])) {
        $from_date = $_REQUEST['from_date'];
    }

    $to_date = "";
    if(isset($_REQUEST['to_date'])) {
        $to_date = $_REQUEST['to_date'];
    }

    $from = "";
    if(isset($_REQUEST['from'])) {
        $from = $_REQUEST['from'];
    }

    $total_records_list = array();
    $total_records_list = $obj->getProductionWasteList($from_date, $to_date);

    $company_list = array(); $company_details = "";
    $company_list = $obj->getTableColumnValue($GLOBALS['company_table'], 'primary_company', '1', 'company_details');
    if(!empty($company_list)){
        $company_details =html_entity_decode($obj->encode_decode('decrypt',$company_list));
        $company_details = explode("$$$", $company_details);
    }

    $company_logo = "";
    $company_logo = $obj->getTableColumnValue($GLOBALS['company_table'],'primary_company','1','logo');
    $company_name = "";
    $company_name = $obj->getTableColumnValue($GLOBALS['company_table'], 'primary_company', '1', 'name');
    if(!empty($company_name) && $company_name != $GLOBALS['null_value']){
        $company_name = html_entity_decode($obj->encode_decode('decrypt', $company_name));
    }
    
   

    require_once('../fpdf/fpdf.php');
    $pdf = new FPDF('P','mm','A5');
    $pdf->AliasNbPages(); 
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);
    $pdf->SetTitle('Production Reel Wastage');
    $pdf->SetFont('Arial','B',10);
    $pdf->SetY(5);
    $pdf->Cell(0, 5, 'Production Reel Wastage', 0, 1, 'C', 0);
    $y = $pdf->GetY(); 
    $pdf->SetFont('Arial','B',8);
    $pdf->SetY($y);
    $pdf->SetX(50);

    if (!empty($company_details)) {
        for ($i = 0; $i < count($company_details); $i++) {
            $company_details[$i] = trim($company_details[$i]);
            if (!empty($company_details[$i]) && $company_details[$i] != $GLOBALS['null_value']) {
                
                if ($i === 0) {  // Corrected comparison
                    $pdf->SetFont('Arial', 'B', 11);
                    $pdf->SetX(10);
                    $pdf->MultiCell(0, 7, html_entity_decode($company_details[$i]), 0, 'C');
                    $rt = $pdf->gety();
                } else {
                    $pdf->SetFont('Arial', '', 8);
                    // $pdf->sety($rt);
                    $pdf->SetX(10);
                    $pdf->MultiCell(0, 4, $company_details[$i], 0, 'C');
                    $end_y =$pdf->GetY();
                }
            }
        }
    }

    if(!empty($company_logo)) {
        if(file_exists('../include/images/upload/'.$company_logo)){
            $pdf->Image('../include/images/upload/'.$company_logo,15,15,20,20);
        }
    }
   if($end_y < 40){
            $end_y = 40;
        }
    $pdf->SetY(10);
    $pdf->SetX(10);
    $pdf->Cell(130,($end_y - 10),'',1,1,'C');
    $header_end = $pdf->GetY();
    $pdf->SetY($header_end);

    $y_axis = $pdf->GetY();
    $s_no = 1;
    $net_amount = 0;
    $total_quantity = 0;

    $total_pages = array(1);
    $page_number = 1;
    $last_count = 0; 

    $footer_height = 0;
    // $footer_height += 5;

    $pdf->SetFont('Arial','B',8);
    
    $pdf->SetFillColor(101,114,122);
    $pdf->SetTextColor(255,255,255);
    $pdf->SetFont('Arial','B',9);
    $pdf->SetX(10);
    $pdf->Cell(10,7,'S.No',1,0,'C',1);
    $pdf->Cell(25,7,'Date',1,0,'C',1);
    $pdf->Cell(20,7,'Qty',1,0,'C',1);
    $pdf->Cell(30,7,'Unit',1,0,'C',1);
    $pdf->Cell(45,7,'Remarks',1,1,'C',1);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('Arial','',8);

    $start_y = $pdf->GetY();

    if(!empty($total_records_list)) {
        foreach($total_records_list as $key => $list) {
            if($pdf->GetY() > 185) {
                $pdf->SetFont('Arial','I',7);
                $pdf->SetY(-10);
                $pdf->SetX(10);
                $pdf->Cell(128,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                $pdf->AddPage();
                $pdf->SetAutoPageBreak(false);

                $pdf->SetTitle('Production Reel Wastage');
                $pdf->SetFont('Arial','B',10);
                $pdf->SetY(5);
                $pdf->Cell(0, 5, 'Production Reel Wastage', 0, 1, 'C', 0);
                if (!empty($company_details)) {
                    for ($i = 0; $i < count($company_details); $i++) {
                        $company_details[$i] = trim($company_details[$i]);
                        if (!empty($company_details[$i]) && $company_details[$i] != $GLOBALS['null_value']) {
                            
                            if ($i === 0) {  // Corrected comparison
                                $pdf->SetFont('Arial', 'B', 11);
                                $pdf->SetX(10);
                                $pdf->MultiCell(0, 7, html_entity_decode($company_details[$i]), 0, 'C');
                                $rt = $pdf->gety();
                            } else {
                                $pdf->SetFont('Arial', '', 8);
                                // $pdf->sety($rt);
                                $pdf->SetX(10);
                                $pdf->MultiCell(0, 4, $company_details[$i], 0, 'C');
                                $end_y =$pdf->GetY();
                            }
                        }
                    }
                }

                if(!empty($company_logo)) {
                    if(file_exists('../include/images/upload/'.$company_logo)){
                        $pdf->Image('../include/images/upload/'.$company_logo,15,15,20,20);
                    }
                }
                     if($end_y < 40){
                        $end_y = 40;
                    }
                $pdf->SetY(10);
                $pdf->SetX(10);
                $pdf->Cell(130,($end_y - 10),'',1,1,'C');
                $header_end = $pdf->GetY();
                $pdf->SetY($header_end);

                
                $pdf->SetFillColor(101,114,122);
                $pdf->SetTextColor(255,255,255);
                $pdf->SetFont('Arial','B',9);
                $pdf->SetX(10);
                $pdf->Cell(10,7,'S.No',1,0,'C',1);
                $pdf->Cell(25,7,'Date',1,0,'C',1);
                $pdf->Cell(20,7,'Qty',1,0,'C',1);
                $pdf->Cell(30,7,'Unit',1,0,'C',1);
                $pdf->Cell(45,7,'Remarks',1,1,'C',1);
                $pdf->SetTextColor(0,0,0);
                $pdf->SetFont('Arial','',8);


                $start_y = $pdf->GetY();
            }
            $key = $key + 1;

            $date_y = ""; $qty_y = ""; $unit_y = ""; $remarks_y = "";
            $y_array = array(); $max_y = "";
            
            $pdf->SetY($start_y);
            $pdf->SetX(10);
            $pdf->Cell(10,7,$s_no,0,0,'C');


            if(!empty($list['entry_date'])) {
                $list['entry_date'] = date('d-m-Y', strtotime($list['entry_date']));
                $pdf->SetY($start_y);
                $pdf->SetX(20);
                $pdf->MultiCell(25,4,$list['entry_date'],0,'C');
                $pdf->SetY($start_y + 4);
                $pdf->SetX(20);
                $pdf->MultiCell(25,3,$list['entry_number'],0,'C');
            }
            else {
                $pdf->SetY($start_y);
                $pdf->SetX(20);
                $pdf->MultiCell(25,7,'-',0,'C');
            }
            $date_y = $pdf->GetY() - $start_y;

            if(!empty($list['quantity']) && $list['quantity'] != $GLOBALS['null_value']) {
                $pdf->SetY($start_y);
                $pdf->SetX(45);
                $pdf->Cell(20,7,$list['quantity'],0,0,'R');
            }
            else {
                $pdf->SetY($start_y);
                $pdf->SetX(45);
                $pdf->Cell(20,7,'-',0,0,'C');
            }

            $qty_y = $pdf->GetY() - $start_y;

            if(!empty($list['unit_id']) && $list['unit_id'] != $GLOBALS['null_value']) {
                $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$list['unit_id'],'unit_name'); 
                $unit_name = html_entity_decode($obj->encode_decode('decrypt',$unit_name));
                $pdf->SetY($start_y);
                $pdf->SetX(65);
                $pdf->MultiCell(30,7,$unit_name,0,'C');
            }
            else {
                $pdf->SetY($start_y);
                $pdf->SetX(65);
                $pdf->MultiCell(30,7,'-',0,'C');
            }
            $unit_y = $pdf->GetY() - $start_y;

            if(!empty($list['remarks']) && $list['remarks'] != $GLOBALS['null_value']) {
                $list['remarks'] = html_entity_decode($obj->encode_decode('decrypt',$list['remarks']));
                $pdf->SetY($start_y);
                $pdf->SetX(95);
                $pdf->MultiCell(45,7,$list['remarks'],0,'C');
            } 
            else {
                $pdf->SetY($start_y);
                $pdf->SetX(95);
                $pdf->MultiCell(45,7,'-',0,'C');
            }
            $remarks_y = $pdf->GetY() - $start_y;


            $y_array = array($date_y, $qty_y, $unit_y, $remarks_y);
            $max_y = max($y_array);

            $pdf->SetY($start_y);
            $pdf->SetX(10);
            $pdf->Cell(10,$max_y,'',1,0,'C');
            $pdf->Cell(25,$max_y,'',1,0,'C');
            $pdf->Cell(20,$max_y,'',1,0,'C');
            $pdf->Cell(30,$max_y,'',1,0,'C');
            $pdf->Cell(45,$max_y,'',1,1,'C');

            $start_y += $max_y;
            $s_no++;

            $total_quantity += $list['quantity'];
        }

    }

    if (($footer_height + $end_y) > 190) {
        $y = $pdf->GetY();
        $pdf->SetY($y_axis);
        $pdf->SetX(10);
        $pdf->Cell(15, 185 - $y_axis, '', 1, 0);
        $pdf->Cell(30, 185 - $y_axis, '', 1, 0);
        $pdf->Cell(35, 185 - $y_axis, '', 1, 0);
        $pdf->Cell(45, 185 - $y_axis, '', 1, 0);
        $pdf->Cell(65, 185 - $y_axis, '', 1, 1);
        
        $pdf->SetFont('Arial','I',7);
        $pdf->SetY(-10);
        $pdf->SetX(10);
        $pdf->Cell(128,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(false);

        $pdf->SetTitle('Production Reel Wastage');
        $pdf->SetFont('Arial','B',10);
        $pdf->SetY(5);
        $pdf->Cell(0, 5, 'Production Reel Wastage', 0, 1, 'C', 0);
        if (!empty($company_details)) {
            for ($i = 0; $i < count($company_details); $i++) {
                $company_details[$i] = trim($company_details[$i]);
                if (!empty($company_details[$i]) && $company_details[$i] != $GLOBALS['null_value']) {
                    
                    if ($i === 0) {  // Corrected comparison
                        $pdf->SetFont('Arial', 'B', 11);
                        $pdf->SetX(10);
                        $pdf->MultiCell(0, 7, html_entity_decode($company_details[$i]), 0, 'C');
                        $rt = $pdf->gety();
                    } else {
                        $pdf->SetFont('Arial', '', 8);
                        // $pdf->sety($rt);
                        $pdf->SetX(10);
                        $pdf->MultiCell(0, 4, $company_details[$i], 0, 'C');
                        $end_y =$pdf->GetY();
                    }
                }
            }
        }

        if(!empty($company_logo)) {
            if(file_exists('../include/images/upload/'.$company_logo)){
                $pdf->Image('../include/images/upload/'.$company_logo,15,15,20,20);
            }
        }
        if($end_y < 40){
            $end_y = 40;
        }
        $pdf->SetY(10);
        $pdf->SetX(10);
        $pdf->Cell(130,($end_y - 10),'',1,1,'C');
        $header_end = $pdf->GetY();
        $pdf->SetY($header_end);

        
    
        $pdf->SetFillColor(101,114,122);
        $pdf->SetTextColor(255,255,255);
        $pdf->SetFont('Arial','B',9);
        $pdf->SetX(10);
        $pdf->Cell(10,7,'S.No',1,0,'C',1);
        $pdf->Cell(25,7,'Date',1,0,'C',1);
        $pdf->Cell(20,7,'Qty',1,0,'C',1);
        $pdf->Cell(30,7,'Unit',1,0,'C',1);
        $pdf->Cell(45,7,'Remarks',1,1,'C',1);
        $pdf->SetTextColor(0,0,0);
        $pdf->SetFont('Arial','',8);

        $y_axis = $pdf->GetY();
        $content_height = 185 - $footer_height;

        $pdf->SetY($y_axis);
        $$pdf->SetY($y_axis);
        $pdf->SetX(10);
        $pdf->Cell(10, $content_height - $y_axis, '', 1, 0);
        $pdf->Cell(25, $content_height - $y_axis, '', 1, 0);
        $pdf->Cell(20, $content_height - $y_axis, '', 1, 0);
        $pdf->Cell(30, $content_height - $y_axis, '', 1, 0);
        $pdf->Cell(45, $content_height - $y_axis, '', 1, 1);
        $pdf->SetY($content_height);
    } else {
        $content_height = 185 - $footer_height;

        $pdf->SetY($y_axis);
        $pdf->SetX(10);
        $pdf->Cell(10, $content_height - $y_axis, '', 1, 0);
        $pdf->Cell(25, $content_height - $y_axis, '', 1, 0);
        $pdf->Cell(20, $content_height - $y_axis, '', 1, 0);
        $pdf->Cell(30, $content_height - $y_axis, '', 1, 0);
        $pdf->Cell(45, $content_height - $y_axis, '', 1, 1);
    }


    if(!empty($total_quantity)){
        $pdf->SetX(10);
        $pdf->SetFont('Arial','B',9);
        $pdf->Cell(35,6,'Total Qty',1,0,'R',0);
        $pdf->SetFont('Arial','B',9);
        $pdf->Cell(20,6,$total_quantity,1,0,'C',0);
        $pdf->Cell(30,6,'',1,0,'R',0);
        $pdf->Cell(45,6,'',1,1,'R',0);
    }
    

    $pdf->SetFont('Arial','I',7);
    $pdf->SetY(-10);
    $pdf->SetX(10);
    $pdf->Cell(128,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
    
    $pdf->Output($from,'Production Reel Wastage.pdf');
?>