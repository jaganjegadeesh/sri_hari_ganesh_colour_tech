<?php
    include("../include_user_check_and_files.php");
    include("../include/number2words.php");

    $view_grinding_id = "";
    if (isset($_REQUEST['view_grinding_id'])) {
        $view_grinding_id = $_REQUEST['view_grinding_id'];
    } else {
        header("Location: ../stock_adjustment.php");
        exit;
    }

    $product_count = 0; $entry_date = ""; $gsm_id = "";$reel_size_id = ""; $prod_reel_number = array(); $prod_reel_weight = array(); $paper_waste = 0; $dust_waste = 0; $gsm_name = $reel_size_name = $reel_weight = ''; $reel_number = ""; $company_list = array(); $entry_number = ""; $cancelled = 0; $deleted = 0; $weight_total = 0; $production_unit_name = "";
 
    if (!empty($view_grinding_id)) { 
        $grinding_list = array();
        $grinding_list = $obj->getTableRecords($GLOBALS['grinding_table'], 'grinding_id', $view_grinding_id);
        
        foreach($grinding_list as $glist){
            if(!empty($glist['entry_date'])){
                $entry_date = date('Y-m-d', strtotime($glist['entry_date']));
            }
            if(!empty($glist['reel_number'])){
                $reel_number = $glist['reel_number'];
            }
            if(!empty($glist['entry_number'])){
                $entry_number = $glist['entry_number'];
            }
            if(!empty($glist['cancelled'])){
                $cancelled = $glist['cancelled'];
            }
            if(!empty($glist['deleted'])){
                $deleted = $glist['deleted'];
            }
            if(!empty($glist['gsm_id'])){
                $gsm_id = $glist['gsm_id'];
            }
            if(!empty($glist['gsm_name'])){
                $gsm_name = $glist['gsm_name'];
                $gsm_name = $obj->encode_decode('decrypt',$gsm_name);
            }
            if(!empty($glist['reel_size_id'])){
                $reel_size_id = $glist['reel_size_id'];
            }
            if(!empty($glist['reel_size_name'])){
                $reel_size_name = $glist['reel_size_name'];
                $reel_size_name = $obj->encode_decode('decrypt',$reel_size_name);
            }
            if(!empty($glist['reel_weight'])){
                $reel_weight = $glist['reel_weight'];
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
            if(!empty($glist['paper_waste'])){
                $paper_waste = $glist['paper_waste'];
            }
            if(!empty($glist['dust_waste'])){
                $dust_waste = $glist['dust_waste'];
            }
            if(!empty($glist['bill_company_details'])){
                $company_list = $glist['bill_company_details'];
            }
        }
        $product_list = array(); $unit_id = "";
        $product_list = $obj->GetReelProduct($reel_number);
        $product_list = explode("$$$", $product_list);
        $unit_id = $product_list[2];

        $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$unit_id, 'unit_name');
        $unit_name = $obj->encode_decode('decrypt',$unit_name);
        // echo $company_list;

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

        require_once('../fpdf/AlphaPDF.php');
        $pdf = new AlphaPDF('P', 'mm', 'A5');
        $pdf->AliasNbPages();
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(false);
        $pdf->SetTitle('Grinding');
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetY(5);
        $pdf->Cell(0, 5, 'Grinding', 0, 1, 'C', 0);
        $pdf->SetFont('Arial', 'BI', 10);
        $height = 0;

        if($cancelled == '1') {
            if(file_exists('../include/images/cancelled.jpg')) {
                $pdf->SetAlpha(0.3);
                $pdf->Image('../include/images/cancelled.jpg',40,80,70,30);
                $pdf->SetAlpha(1);
            }
        }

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
        
        $bill_to_y = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetX(10);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
        $pdf->Cell(90, 5, 'Date           : ', 0, 0, 'L', 0);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetX(30);
        $pdf->Cell(20, 5,date('d-m-Y',strtotime($entry_date)), 0, 1, 'L', 0);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetX(12);
        $bill_to_y1 = $pdf->GetY();
        $pdf->SetY($bill_to_y);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
        $pdf->SetX(85);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(95, 5, 'Bill No           : ', 0, 0, 'L', 0);
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetX(107);
        $pdf->Cell(20, 5, $entry_number, 0, 1, 'L', 0);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

        $end_y = $pdf->GetY();
        $pdf->SetY($bill_to_y);
        $pdf->SetX(10);
        $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');
        

        $bill_to_y = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetX(10);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
        $pdf->Cell(90, 5, 'Reel No     : ', 0, 0, 'L', 0);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetX(30);
        $pdf->Cell(20, 5,$reel_number, 0, 1, 'L', 0);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetX(12);
        $bill_to_y1 = $pdf->GetY();
        $pdf->SetY($bill_to_y);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
        $pdf->SetX(85);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(95, 5, 'GSM              : ', 0, 0, 'L', 0);
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetX(107);
        $pdf->Cell(20, 5, $gsm_name, 0, 1, 'L', 0);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

        $end_y = $pdf->GetY();
        $pdf->SetY($bill_to_y);
        $pdf->SetX(10);
        $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');

        $bill_to_y = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetX(10);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
        $pdf->Cell(90, 5, 'Reel Size   : ', 0, 0, 'L', 0);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetX(30);
        $pdf->Cell(20, 5,$reel_size_name, 0, 1, 'L', 0);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetX(12);
        $bill_to_y1 = $pdf->GetY();
        $pdf->SetY($bill_to_y);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
        $pdf->SetX(85);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(95, 5, 'Reel Weight  : ', 0, 0, 'L', 0);
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetX(107);
        $pdf->Cell(20, 5, $reel_weight.' Kg', 0, 1, 'L', 0);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

        $end_y = $pdf->GetY();
        $pdf->SetY($bill_to_y);
        $pdf->SetX(10);
        $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');

        $starting_y = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetFillColor(101,114,122);
        $pdf->SetTextColor(255,255,255);
        $pdf->SetX(10);
        $pdf->Cell(15, 7, 'S.No', 1, 0, 'C', 1);
        $pdf->Cell(75, 7, 'Production Reel Number', 1, 0, 'C', 1);
        $pdf->Cell(40, 7, 'Weight', 1, 1, 'C', 1);
        $pdf->SetTextColor(0,0,0);

        $pdf->SetFont('Arial', '', 8);
        $product_y = $pdf->GetY();
        $y_axis = $pdf->GetY();
        $s_no = 1;
        $net_amount = 0;
        $footer_height = 0;
        $footer_height += 30;

        if(!empty($dust_waste) || (!empty($paper_waste))){
            $footer_height += 5;
        }

        $total_pages = array(1);
        $page_number = 1;
        $last_count = 0; $total_weight = 0;

        if (!empty($view_grinding_id) && !empty($prod_reel_number)) {
            for ($p = 0; $p < count($prod_reel_number); $p++) {
                if ($pdf->GetY() >= 180) {
                    $y = $pdf->GetY();
                    $pdf->SetY($y_axis);
                    $pdf->SetX(10);
                    $pdf->Cell(15, 200 - $y_axis, '', 1, 0);
                    $pdf->Cell(75, 200 - $y_axis, '', 1, 0);
                    $pdf->Cell(40, 200 - $y_axis, '', 1, 1); 
                    $pdf->SetFont('Arial', 'B', 9);
                    $next_page = $pdf->PageNo() + 1;
                    $pdf->SetFont('Arial','I',7);
                    $pdf->SetX(10);
                    $pdf->Cell(128,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                    $pdf->AddPage();
                    $pdf->SetAutoPageBreak(false);
                    $page_number += 1;
                    $total_pages[] = $page_number;
                    $last_count = $p + 1;
                    $pdf->SetY(5);
                    $pdf->Cell(0, 5, 'Grinding', 0, 1, 'C', 0);
                    $pdf->SetFont('Arial', 'BI', 10);
                    $height = 0;

                    if($cancelled == '1') {
                        if(file_exists('../include/images/cancelled.jpg')) {
                            $pdf->SetAlpha(0.3);
                            $pdf->Image('../include/images/cancelled.jpg',40,80,70,30);
                            $pdf->SetAlpha(1);
                        }
                    }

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
                    
                    $bill_to_y = $pdf->GetY();
                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->SetX(10);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
                    $pdf->Cell(90, 5, 'Date           : ', 0, 0, 'L', 0);
                    $pdf->SetFont('Arial', '', 9);
                    $pdf->SetX(30);
                    $pdf->Cell(20, 5,date('d-m-Y',strtotime($entry_date)), 0, 1, 'L', 0);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->SetX(12);
                    $bill_to_y1 = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetFont('Arial', 'B', 10);
                    $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
                    $pdf->SetX(85);
                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->Cell(95, 5, 'Bill No           : ', 0, 0, 'L', 0);
                    $pdf->SetFont('Arial', '', 8);
                    $pdf->SetX(107);
                    $pdf->Cell(20, 5, $entry_number, 0, 1, 'L', 0);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

                    $end_y = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetX(10);
                    $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');
                    

                    $bill_to_y = $pdf->GetY();
                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->SetX(10);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
                    $pdf->Cell(90, 5, 'Reel No     : ', 0, 0, 'L', 0);
                    $pdf->SetFont('Arial', '', 9);
                    $pdf->SetX(30);
                    $pdf->Cell(20, 5,$reel_number, 0, 1, 'L', 0);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->SetX(12);
                    $bill_to_y1 = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetFont('Arial', 'B', 10);
                    $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
                    $pdf->SetX(85);
                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->Cell(95, 5, 'GSM              : ', 0, 0, 'L', 0);
                    $pdf->SetFont('Arial', '', 8);
                    $pdf->SetX(107);
                    $pdf->Cell(20, 5, $gsm_name, 0, 1, 'L', 0);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

                    $end_y = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetX(10);
                    $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');

                    $bill_to_y = $pdf->GetY();
                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->SetX(10);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
                    $pdf->Cell(90, 5, 'Reel Size   : ', 0, 0, 'L', 0);
                    $pdf->SetFont('Arial', '', 9);
                    $pdf->SetX(30);
                    $pdf->Cell(20, 5,$reel_size_name, 0, 1, 'L', 0);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->SetX(12);
                    $bill_to_y1 = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetFont('Arial', 'B', 10);
                    $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
                    $pdf->SetX(85);
                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->Cell(95, 5, 'Reel Weight  : ', 0, 0, 'L', 0);
                    $pdf->SetFont('Arial', '', 8);
                    $pdf->SetX(107);
                    $pdf->Cell(20, 5, $reel_weight .' Kg', 0, 1, 'L', 0);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

                    $end_y = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetX(10);
                    $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');

                    $starting_y = $pdf->GetY();
                    $pdf->SetFont('Arial', 'B', 8);
                    $pdf->SetFillColor(101,114,122);
                    $pdf->SetTextColor(255,255,255);
                    $pdf->SetX(10);
                    $pdf->Cell(15, 7, 'S.No', 1, 0, 'C', 1);
                    $pdf->Cell(75, 7, 'Production Reel Number', 1, 0, 'C', 1);
                    $pdf->Cell(40, 7, 'Weight', 1, 1, 'C', 1);
                    $pdf->SetTextColor(0,0,0);

                    $pdf->SetFont('Arial', '', 8);
                    $product_y = $pdf->GetY();
                }
                 $production_list = array(); $production_unit_id = "";$production_unit_name = "";
                $production_list = $obj->GetReelProduct($prod_reel_number[$p]);
                $production_list = explode("$$$", $production_list);
                $production_unit_id = $production_list[2];

                $production_unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$production_unit_id, 'unit_name');
                $production_unit_name = $obj->encode_decode('decrypt',$production_unit_name);
            
                $y = $pdf->GetY();
                $pdf->SetY($product_y);
                $pdf->SetX(10);
                $pdf->Cell(15, 6, $s_no, 0, 0, 'C', 0);

                $pdf->SetY($product_y);
                $pdf->SetX(25);
                $pdf->MultiCell(75, 6,$prod_reel_number[$p], 0, 'C');
                $prod_reel_number_y = $pdf->GetY() - $product_y;

                $pdf->SetY($product_y);
                $pdf->SetX(100);
                $pdf->MultiCell(40, 6,$prod_reel_weight[$p]." ". $production_unit_name, 0, 'R');
                $prod_reel_weight_y = $pdf->GetY() - $product_y;

                $y_array = array($prod_reel_number_y,$prod_reel_weight_y);
                $product_max = max($y_array);
                $pdf->SetY($product_y);
                $product_y += $product_max;

                $total_weight += $prod_reel_weight[$p]; 

                $s_no++;
            } 
        }

        if(!empty($paper_waste) || (!empty($dust_waste))){
            $weight_total = $total_weight + $paper_waste + $dust_waste;
        }

        if(!empty($weight_total)){
            $footer_height += 5;
        }

        $end_y = $pdf->GetY();
        $last_page_count = $s_no - $last_count;

        if (($footer_height + $end_y) > 190) {
            $y = $pdf->GetY();
            $pdf->SetY($y_axis);
            $pdf->SetX(10);
            $pdf->Cell(15, 190 - $y_axis, '', 1, 0, 'C', 0);
            $pdf->Cell(75, 190 - $y_axis, '', 1, 0, 'C', 0);
            $pdf->Cell(40, 190 - $y_axis, '', 1, 1, 'C', 0);
            
            $pdf->SetFont('Arial','I',7);
            $pdf->SetY(-15);
            $pdf->SetX(10);
            $pdf->Cell(128,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
            $pdf->AddPage();
            $pdf->SetAutoPageBreak(false);

            $pdf->SetY(5);
            $pdf->Cell(0, 5, 'Grinding', 0, 1, 'C', 0);
            $pdf->SetFont('Arial', 'BI', 10);
            $height = 0;

            if($cancelled == '1') {
                if(file_exists('../include/images/cancelled.jpg')) {
                    $pdf->SetAlpha(0.3);
                    $pdf->Image('../include/images/cancelled.jpg',40,80,70,30);
                    $pdf->SetAlpha(1);
                }
            }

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
            
            $bill_to_y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(10);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
            $pdf->Cell(90, 5, 'Date           : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(30);
            $pdf->Cell(20, 5,date('d-m-Y',strtotime($entry_date)), 0, 1, 'L', 0);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(12);
            $bill_to_y1 = $pdf->GetY();
            $pdf->SetY($bill_to_y);
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
            $pdf->SetX(85);
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->Cell(95, 5, 'Bill No           : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 8);
            $pdf->SetX(107);
            $pdf->Cell(20, 5, $entry_number, 0, 1, 'L', 0);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

            $end_y = $pdf->GetY();
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');
            

            $bill_to_y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(10);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
            $pdf->Cell(90, 5, 'Reel No     : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(30);
            $pdf->Cell(20, 5,$reel_number, 0, 1, 'L', 0);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(12);
            $bill_to_y1 = $pdf->GetY();
            $pdf->SetY($bill_to_y);
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
            $pdf->SetX(85);
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->Cell(95, 5, 'GSM              : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 8);
            $pdf->SetX(107);
            $pdf->Cell(20, 5, $gsm_name, 0, 1, 'L', 0);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

            $end_y = $pdf->GetY();
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');

            $bill_to_y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(10);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);
            $pdf->Cell(90, 5, 'Reel Size   : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 9);
            $pdf->SetX(30);
            $pdf->Cell(20, 5,$reel_size_name, 0, 1, 'L', 0);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(12);
            $bill_to_y1 = $pdf->GetY();
            $pdf->SetY($bill_to_y);
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
            $pdf->SetX(85);
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->Cell(95, 5, 'Reel Weight  : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 8);
            $pdf->SetX(107);
            $pdf->Cell(20, 5, $reel_weight.' Kg', 0, 1, 'L', 0);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

            $end_y = $pdf->GetY();
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');

            $starting_y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetFillColor(101,114,122);
            $pdf->SetTextColor(255,255,255);
            $pdf->SetX(10);
            $pdf->Cell(15, 7, 'S.No', 1, 0, 'C', 1);
            $pdf->Cell(75, 7, 'Production Reel Number', 1, 0, 'C', 1);
            $pdf->Cell(40, 7, 'Weight', 1, 1, 'C', 1);
            $pdf->SetTextColor(0,0,0);

            $pdf->SetFont('Arial', '', 8);
            $y_axis = $pdf->GetY();
            $content_height = 199 - $footer_height;

            $pdf->SetY($y_axis);
            $pdf->SetX(10);
            $pdf->Cell(15, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(75, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(40, $content_height - $y_axis, '', 1, 1);
            $pdf->SetY($content_height);
        } else {
            $content_height = 199 - $footer_height;

            $pdf->SetY($y_axis);
            $pdf->SetX(10);
            $pdf->Cell(15, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(75, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(40, $content_height - $y_axis, '', 1, 1);
        }


        $get_final_y = $pdf->GetY();
        $pdf->SetX(10);
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(90,5,'Total Weight',1,0,'R',0);
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(40,5,$total_weight." ". $production_unit_name,1,1,'R',0);

        if(!empty($paper_waste)){
            $pdf->SetX(10);
            $pdf->Cell(90,5,'Paper Waste',1,0,'R',0);
            $pdf->SetFont('Arial','B',8);
            $pdf->Cell(40,5,$paper_waste." ". $production_unit_name,1,1,'R',0);
        }

        if(!empty($dust_waste)){
            $pdf->SetX(10);
            $pdf->Cell(90,5,'Dust Waste',1,0,'R',0);
            $pdf->SetFont('Arial','B',8);
            $pdf->Cell(40,5,$dust_waste." ". $production_unit_name,1,1,'R',0);
        }

        

        if(!empty($weight_total)){
            $pdf->SetX(10);
            $pdf->Cell(90,5,'Total Weight',1,0,'R',0);
            $pdf->SetFont('Arial','B',8);
            $pdf->Cell(40,5,$weight_total." ". $production_unit_name,1,1,'R',0);
        }


        $line_y = $pdf->GetY();

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetY($line_y);
        $pdf->SetX(95);
        $pdf->MultiCell(45, 5,html_entity_decode($company_name), 0, 'L', 0);
        $pdf->Cell(50, 5,'', 0, 1, 'L', 0);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetY($line_y+15);
        $pdf->SetX(95);
        $pdf->Cell(50, 5, 'Authorized Signatory', 0, 1, 'L', 0);

        $pdf->SetFont('Arial', '', 7);
        $pdf->SetY(10);
        $pdf->SetX(10);

        $pdf->Cell(130, 190, '', 1, 0, 'C');

        $pdf->SetFont('Arial','I',7);
        $pdf->SetY(-10);
        $pdf->SetX(10);
        $pdf->Cell(130,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

        $pdf->OutPut('', $entry_number);
    }
