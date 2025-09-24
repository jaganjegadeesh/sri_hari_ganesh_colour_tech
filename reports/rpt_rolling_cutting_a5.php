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
    $rolling_cutting_list = array(); $deleted = 0;  $rolling_cutting_number  = ""; $cancelled = 0;
 
    if (!empty($view_rolling_cutting_id)) { 
        $rolling_cutting_list = array();
        $rolling_cutting_list = $obj->getTableRecords($GLOBALS['rolling_cutting_table'], 'rolling_cutting_id', $view_rolling_cutting_id);
                    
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
                    if(!empty($data['cancelled']) && $data['cancelled'] != $GLOBALS['null_value']) {
                        $cancelled = $data['cancelled'];
                    }     
            }
        }
        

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
        $pdf->SetTitle('Rolling & Cutting');
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetY(5);
        $pdf->Cell(0, 5, 'Rolling & Cutting', 0, 1, 'C', 0);
        $pdf->SetFont('Arial', 'BI', 10);
        $height = 0;

        if($deleted == '1') {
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
        $pdf->Cell(20, 5,date('d-m-Y',strtotime($entry_date)), 0, 0, 'L', 0);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetX(90);
        $pdf->Cell(25, 5, 'Bill Number : ', 0, 0, 'L', 0);
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(20, 5,$rolling_cutting_number, 0, 1, 'L', 0);
        $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

        // $pdf->SetFont('Arial', 'B', 9);
        // $pdf->SetX(12);
        // $bill_to_y1 = $pdf->GetY();
        // $pdf->SetY($bill_to_y);
        // $pdf->SetFont('Arial', 'B', 10);
        // $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
        // $pdf->SetX(85);
        // $pdf->SetFont('Arial', 'B', 9);
        // $pdf->Cell(95, 5, 'Entry No       : ', 0, 0, 'L', 0);
        // $pdf->SetFont('Arial', '', 8);
        // $pdf->SetX(107);
        // $pdf->Cell(20, 5, $rolling_cutting_number, 0, 1, 'L', 0);
        // $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

        $end_y = $pdf->GetY();
        $pdf->SetY($bill_to_y);
        $pdf->SetX(10);
        $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');
        
        $starting_y = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetFillColor(101,114,122);
        $pdf->SetTextColor(255,255,255);
        $pdf->SetX(10);
        $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
        $pdf->Cell(25, 7, 'Parent Reel No', 1, 0, 'C', 1);
        $pdf->Cell(23, 7, 'Reel No', 1, 0, 'C', 1);
        $pdf->Cell(22, 7, 'GSM', 1, 0, 'C', 1);
        $pdf->Cell(25, 7, 'Reel Size', 1, 0, 'C', 1);
        $pdf->Cell(25, 7, 'Reel Weight', 1, 1, 'C', 1);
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

        if (!empty($view_rolling_cutting_id) && !empty($reel_no)) {
            for ($p = 0; $p < count($reel_no); $p++) {
                if ($pdf->GetY() >= 180) {
                    $y = $pdf->GetY();
                    $pdf->SetY($y_axis);
                    $pdf->SetX(10);
                    $pdf->Cell(10, 200 - $y_axis, '', 1, 0);
                    $pdf->Cell(25, 200 - $y_axis, '', 1, 0);
                    $pdf->Cell(23, 200 - $y_axis, '', 1, 0);
                    $pdf->Cell(22, 200 - $y_axis, '', 1, 0);
                    $pdf->Cell(25, 200 - $y_axis, '', 1, 0);
                    $pdf->Cell(25, 200 - $y_axis, '', 1, 1); 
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
                    $pdf->SetFont('Arial', 'B', 10);

                    $pdf->SetY(5);
                    $pdf->Cell(0, 5, 'Rolling & Cutting', 0, 1, 'C', 0);
                    $pdf->SetFont('Arial', 'BI', 10);
                    $height = 0;

                    if($deleted == '1') {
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
                                
                                if ($i === 0) {  
                                    $pdf->SetFont('Arial', 'B', 11);
                                    $pdf->SetX(10);
                                    $pdf->MultiCell(0, 7, html_entity_decode($company_details[$i]), 0, 'C');
                                    $rt = $pdf->gety();
                                } else {
                                    $pdf->SetFont('Arial', '', 8);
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
                    $pdf->Cell(20, 5,date('d-m-Y',strtotime($entry_date)), 0, 0, 'L', 0);
                    $pdf->SetFont('Arial', 'B', 9);
                    $pdf->SetX(90);
                    $pdf->Cell(25, 5, 'Bill Number : ', 0, 0, 'L', 0);
                    $pdf->SetFont('Arial', '', 9);
                    $pdf->Cell(20, 5,$rolling_cutting_number, 0, 1, 'L', 0);
                    $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

                    // $pdf->SetFont('Arial', 'B', 9);
                    // $pdf->SetX(12);
                    // $bill_to_y1 = $pdf->GetY();
                    // $pdf->SetY($bill_to_y);
                    // $pdf->SetFont('Arial', 'B', 10);
                    // $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
                    // $pdf->SetX(85);
                    // $pdf->SetFont('Arial', 'B', 9);
                    // $pdf->Cell(95, 5, 'Entry No       : ', 0, 0, 'L', 0);
                    // $pdf->SetFont('Arial', '', 8);
                    // $pdf->SetX(107);
                    // $pdf->Cell(20, 5, $rolling_cutting_number, 0, 1, 'L', 0);
                    // $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

                    // $end_y = $pdf->GetY();
                    // $pdf->SetY($bill_to_y);
                    // $pdf->SetX(10);
                    // $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');
                    

                    $starting_y = $pdf->GetY();
                    $pdf->SetFont('Arial', 'B', 8);
                    $pdf->SetFillColor(101,114,122);
                    $pdf->SetTextColor(255,255,255);
                    $pdf->SetX(10);
                    $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
                    $pdf->Cell(25, 7, 'Parent Reel No', 1, 0, 'C', 1);
                    $pdf->Cell(23, 7, 'Reel No', 1, 0, 'C', 1);
                    $pdf->Cell(22, 7, 'GSM', 1, 0, 'C', 1);
                    $pdf->Cell(25, 7, 'Reel Size', 1, 0, 'C', 1);
                    $pdf->Cell(25, 7, 'Reel Weight', 1, 1, 'C', 1);
                    $pdf->SetTextColor(0,0,0);

                    $pdf->SetFont('Arial', '', 8);
                    $product_y = $pdf->GetY();
                }
                
                $y = $pdf->GetY();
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
                            $pdf->MultiCell(25, 6, $parent_reel_number[$p], 0, 'C');
                        } else {
                            $pdf->SetX(20);
                            $pdf->Cell(25, 6,' - ',0,0, 'C');
                        }
                        $parent_y = $pdf->GetY() - $product_y;

                            $pdf->SetY($product_y);
                        if(!empty($reel_no[$p])){
                            $pdf->SetX(45);
                            $pdf->MultiCell(23, 6,  $reel_no[$p], 0, 'C');
                        } else {
                            $pdf->SetX(45);
                            $pdf->Cell(23, 6,' - ',0,0, 'C');
                        }
                        $reel_no_y = $pdf->GetY() - $product_y;


                        $pdf->SetY($product_y);
                        if(!empty($gsm_name[$p])){
                            $pdf->SetX(68);
                            $pdf->MultiCell(22, 6, html_entity_decode($obj->encode_decode("decrypt", $gsm_name[$p])), 0, 'C');
                        } else {
                            $pdf->SetX(68);
                            $pdf->Cell(22, 6,' - ',0,0, 'C');
                        }
                        $gsm_name_y = $pdf->GetY() - $product_y;

                        $pdf->SetY($product_y);
                        if(!empty($reel_size_name[$p])){
                            $pdf->SetX(90);
                            $pdf->MultiCell(25, 6,$obj->encode_decode('decrypt', $reel_size_name[$p]), 0, 'R');
                        } else {
                            $pdf->SetX(90);
                            $pdf->MultiCell(25, 6,' - ', 0, 'C');
                        }
                        $size_y = $pdf->GetY() - $product_y;

                        $pdf->SetY($product_y);
                        if(!empty($reel_weight[$p])){
                            $pdf->SetX(115);
                            $pdf->MultiCell(25, 6,$reel_weight[$p]. " " . $unit_name, 0, 'R');
                        } else {
                            $pdf->SetX(115);
                            $pdf->Cell(25, 6,' - ',0,1, 'L');
                        }
                        $weight_y = $pdf->GetY() - $product_y;
                    

                    $y_array = array($parent_y,$reel_no_y,$size_y,$reel_name_y, $weight_y, $gsm_name_y);
                    $product_max = max($y_array);
                    $pdf->SetY($product_y);
                    $product_y += $product_max;

                    $total_weight += $reel_weight[$p]; 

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
            $pdf->Cell(10, 190 - $y_axis, '', 1, 0, 'C', 0);
            $pdf->Cell(25, 190 - $y_axis, '', 1, 0, 'C', 0);
            $pdf->Cell(23, 190 - $y_axis, '', 1, 0, 'C', 0);
            $pdf->Cell(22, 190 - $y_axis, '', 1, 0, 'C', 0);
            $pdf->Cell(25, 190 - $y_axis, '', 1, 0, 'C', 0);
            $pdf->Cell(25, 190 - $y_axis, '', 1, 1, 'C', 0);
            
            $pdf->SetFont('Arial','I',7);
            $pdf->SetY(-15);
            $pdf->SetX(10);
            $pdf->Cell(128,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
            $pdf->AddPage();
            $pdf->SetAutoPageBreak(false);
            $pdf->SetFont('Arial','B',10);

            $pdf->SetY(5);
            $pdf->Cell(0, 5, 'Rolling & Cutting', 0, 1, 'C', 0);
            $pdf->SetFont('Arial', 'BI', 10);
            $height = 0;

            if($deleted == '1') {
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
                        
                        if ($i === 0) {  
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
            $pdf->Cell(20, 5,date('d-m-Y',strtotime($entry_date)), 0, 0, 'L', 0);
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetX(90);
            $pdf->Cell(25, 5, 'Bill Number : ', 0, 0, 'L', 0);
            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(20, 5,$rolling_cutting_number, 0, 1, 'L', 0);
            $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

            // $pdf->SetFont('Arial', 'B', 9);
            // $pdf->SetX(12);
            // $bill_to_y1 = $pdf->GetY();
            // $pdf->SetY($bill_to_y);
            // $pdf->SetFont('Arial', 'B', 10);
            // $pdf->Cell(0, 1, '', 0, 1, 'C', 0);
            // $pdf->SetX(85);
            // $pdf->SetFont('Arial', 'B', 9);
            // $pdf->Cell(95, 5, 'Entry No       : ', 0, 0, 'L', 0);
            // $pdf->SetFont('Arial', '', 8);
            // $pdf->SetX(107);
            // $pdf->Cell(20, 5, $rolling_cutting_number, 0, 1, 'L', 0);
            // $pdf->Cell(0, 1, '', 0, 1, 'L', 0);

            // $end_y = $pdf->GetY();
            // $pdf->SetY($bill_to_y);
            // $pdf->SetX(10);
            // $pdf->Cell(130,$end_y - $bill_to_y,'',1,1,'C');
            

            $starting_y = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetFillColor(101,114,122);
            $pdf->SetTextColor(255,255,255);
            $pdf->SetX(10);
            $pdf->Cell(10, 7, 'S.No', 1, 0, 'C', 1);
            $pdf->Cell(25, 7, 'Parent Reel No', 1, 0, 'C', 1);
            $pdf->Cell(23, 7, 'Reel No', 1, 0, 'C', 1);
            $pdf->Cell(22, 7, 'GSM', 1, 0, 'C', 1);
            $pdf->Cell(25, 7, 'Reel Size', 1, 0, 'C', 1);
            $pdf->Cell(25, 7, 'Reel Weight', 1, 1, 'C', 1);
            $pdf->SetTextColor(0,0,0);

            $pdf->SetFont('Arial', '', 8);
            $y_axis = $pdf->GetY();
            $content_height = 199 - $footer_height;

            $pdf->SetY($y_axis);
            // $$pdf->SetY($y_axis);
            $pdf->SetX(10);
            $pdf->Cell(10, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(25, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(23, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(22, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(25, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(25, $content_height - $y_axis, '', 1, 1);
            $pdf->SetY($content_height);
        } else {
            $content_height = 199 - $footer_height;

            $pdf->SetY($y_axis);
            $pdf->SetX(10);
            $pdf->Cell(10, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(25, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(23, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(22, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(25, $content_height - $y_axis, '', 1, 0);
            $pdf->Cell(25, $content_height - $y_axis, '', 1, 1);
        }


        $get_final_y = $pdf->GetY();
        $pdf->SetX(10);
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(105,5,'Total Weight',1,0,'R',0);
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(25,5,$total_weight." Kg",1,1,'R',0);
        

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

        $pdf->OutPut('I', $rolling_cutting_number);
    }
