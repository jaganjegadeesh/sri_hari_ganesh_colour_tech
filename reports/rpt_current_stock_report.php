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
    
    if(isset($_REQUEST['filter_product_type'])) {
        $product_type = $_REQUEST['filter_product_type'];
    }
    $parent_reel ="";
    if(isset($_REQUEST['filter_parent_reel'])) {
        $parent_reel = $_REQUEST['filter_parent_reel'];
    }
    if(isset($_REQUEST['filter_product_id'])) {
        $product_id = $_REQUEST['filter_product_id'];
        if(!empty($product_id)) {
            $product_type = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'product_type');
        }
    }

    $product_list = array();
    $product_list = $obj->getTableRecords($GLOBALS['product_table'], '','', '');

    $unit_list = array();
    $unit_list = $obj->getTableRecords($GLOBALS['unit_table'], 'bill_company_id', $GLOBALS['bill_company_id']);

    $total_records_list = array();

    // echo $product_type,"fcvghjb";
    if(empty($product_id)) {
        $total_records_list = $obj->getStockProductList($product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id);
    }
    else if(!empty($product_id)) {
        $total_records_list = $obj->getStockReportList($from_date,$to_date,$product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$parent_reel);
    }


    require_once('../fpdf/AlphaPDF.php');
    $pdf = new AlphaPDF('P','mm','A4');
    $pdf->AliasNbPages(); 
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);

    $file_name="Current Stock Report";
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
            $pdf->Cell(190,7,'Product Overall Stock - ( '.date('d-m-Y',strtotime($from_date)) .' to '.date('d-m-Y',strtotime($to_date)).' )',1,1,'C',0);
            $pdf->SetX(10);
            $pdf->Cell(20,8,'S.No',1,0,'C',0);
            $pdf->Cell(60,8,'Brand Name',1,0,'C',0);
            $pdf->Cell(60,8,'Product Name',1,0,'C',0);
            $pdf->Cell(50,8,'Current Stock',1,1,'C',0);
            $pdf->SetFont('Arial','',8);
            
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
                    $pdf->SetY(-15);
                    $pdf->SetX(10);
                    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                    $pdf->AddPage();
                    $pdf->SetAutoPageBreak(false);
                    $page_number += 1;
                    $total_pages[] = $page_number;
                    $last_count = $l+1;
                    $pdf->SetFont('Arial','B',9);

                    $file_name="Current Stock Report";
                    include("rpt_header.php");
                    
                    $pdf->SetY($header_end);

                    $bill_to_y = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetX(10);
                    $pdf->Cell(190,7,'Product Overall Stock - ( '.date('d-m-Y',strtotime($from_date)) .' to '.$to_date.' )',1,1,'C',0);
                    $pdf->SetX(10);
                    $pdf->Cell(20,8,'S.No',1,0,'C',0);
                    $pdf->Cell(60,8,'Brand Name',1,0,'C',0);
                    $pdf->Cell(60,8,'Product Name',1,0,'C',0);
                    $pdf->Cell(50,8,'Current Stock',1,1,'C',0);
                    $pdf->SetFont('Arial','',8);

                    $y_axis=$pdf->GetY();
                }

                $inward_unit = 0; $outward_unit = 0;
                $inward_unit = $obj->getInwardQtyStock('',$godown_id,$data['product_id'],'',$gsm_id,$reel_id,'',$brand_id,$material_type,$product_type);

                $outward_unit = $obj->getOutwardQtyStock('',$godown_id,$data['product_id'],'',$gsm_id,$reel_id,'',$brand_id,$material_type,$product_type);
                
                $current_stock_unit = 0; $current_stock_subunit = 0;
                $current_stock_unit = $inward_unit - $outward_unit;
                $current_stock_unit = number_format($current_stock_unit, 2);
                $current_stock_unit = str_replace(",", "", $current_stock_unit);

                $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'unit_name');
                $unit_name = $obj->encode_decode('decrypt',$unit_name);


                $pdf->SetX(10);
                $pdf->Cell(20,6,$s_no,1,0,'C',0);

                $brand_name = "";
                if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                    $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'],'brand_id',$data['brand_id'],'brand_name');
                    $pdf->SetX(30);
                    $pdf->Cell(60,6,$obj->encode_decode('decrypt', $brand_name),1,0,'C',0);
                }
                else{
                    $pdf->SetX(30);
                    $pdf->Cell(60,6,' - ',1,0,'C',0);
                }
                
                $product_name = "";
                if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                    $product_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'product_name');
                    $pdf->SetX(90);
                    $pdf->Cell(60,6,$obj->encode_decode('decrypt', $product_name),1,0,'C',0);
                }
                else{
                    $pdf->SetX(90);
                    $pdf->Cell(60,6,' - ',1,0,'C',0);
                }

               
                if(!empty($current_stock_unit)) {
                    $pdf->SetX(150);
                    $total_stock += $current_stock_unit;
                    $pdf->Cell(50,6, $current_stock_unit.' '.$unit_name,1,1,'R',0);
                    
                } else {
                    $pdf->SetX(150);
                    $pdf->Cell(50,6,' - ',1,1,'R',0);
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
                $pdf->Cell(60,270-$y_axis,'',1,0,'C',0);
                $pdf->Cell(60,270-$y_axis,'',1,0,'C',0);
                $pdf->Cell(50,270-$y_axis,'',1,1,'C',0);
        
        
                $next_page = $pdf->PageNo()+1;
                $pdf->SetFont('Arial','I',7);
                $pdf->SetY(-15);
                $pdf->SetX(10);
                $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                $pdf->SetFont('Arial','B',9);

                $pdf->AddPage();
                $pdf->SetAutoPageBreak(false);

                $file_name="Current Stock Report";
                include("rpt_header.php");
                
                $pdf->SetY($header_end);
                $bill_to_y = $pdf->GetY();

                $pdf->SetFont('Arial','B',8);
                $pdf->SetY($bill_to_y);
                $pdf->SetX(10);
                $pdf->Cell(190,7,'Current Stock Report - ( '.date('d-m-Y',strtotime($from_date)) .' - '.$to_date.' )',1,1,'C',0);
                $pdf->SetX(10);
                $pdf->Cell(20,8,'S.No',1,0,'C',0);
                $pdf->Cell(60,8,'Brand Name',1,0,'C',0);
                $pdf->Cell(60,8,'Product Name',1,0,'C',0);
                $pdf->Cell(50,8,'Current Stock',1,1,'C',0);
                $pdf->SetFont('Arial','',8);
                
                $y_axis=$pdf->GetY();

                $content_height = 270 - $footer_height;
                $pdf->SetY($y_axis);
                $pdf->SetX(10);
                $pdf->Cell(20,($content_height-$y_axis),'',1,0);
                $pdf->Cell(60,($content_height-$y_axis),'',1,0);
                $pdf->Cell(60,($content_height-$y_axis),'',1,0);
                $pdf->Cell(50,($content_height-$y_axis),'',1,1);
                $pdf->SetY($content_height);
            } 
            else {
                $content_height = 270 - $footer_height;
                $pdf->SetY($y_axis);
                $pdf->SetX(10);
                $pdf->Cell(20,($content_height-$y_axis),'',1,0);
                $pdf->Cell(60,($content_height-$y_axis),'',1,0);
                $pdf->Cell(60,($content_height-$y_axis),'',1,0);
                $pdf->Cell(50,($content_height-$y_axis),'',1,1);
            }
            
            $pdf->SetFont('Arial','B',8);
        
            $pdf->SetX(10);
            $pdf->Cell(140,8,'Total Stock',1,0,'R',0);

            if(!empty($total_stock)) {
                $pdf->SetX(150);
                $pdf->Cell(50,8, $total_stock . " Units",1,1,'R',0);
                
            } else {
                $pdf->SetX(150);
                $pdf->Cell(50,8,' - ',1,1,'R',0);
            }
        }
    }
    else if(!empty($product_id)) {
        if(!empty($total_records_list)) {

            $total_pages = array(1);
            $page_number = 1;
            $last_count = 0;
            $inward_unit = 0; $outward_unit = 0;
                                        
            $inward_unit = $obj->getInwardQty('','',$product_id,'','','','','','','');
            $outward_unit = $obj->getOutwardQty('','',$product_id,'','','','','','','');
            
            $current_stock_unit = 0;
            $current_stock_unit = $inward_unit - $outward_unit;
            $current_stock_unit = number_format($current_stock_unit, 2);
            $current_stock_unit = str_replace(",", "", $current_stock_unit);
            $current_stock = 0; $unit_name = ""; $stock_unit_name = "";
            $current_stock = $current_stock_unit;
            $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'unit_name');
            if($unit_name != $GLOBALS['null_value']) {
                $unit_name = $obj->encode_decode('decrypt', $unit_name);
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
            $case_contain = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'sub_unit_contains');
            if(empty($case_contain) || $case_contain == $GLOBALS['null_value']) {
                $case_contain = 1;
            }
            if(!empty($product_id)) {
                $product_name = "";
                $product_name = $obj->GetTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'product_name');
            }

        
            $pdf->SetY($bill_to_y);
            $pdf->SetX(10);
            if(empty($stock_type)){
                $pdf->SetFont('Arial','B',9);
                $pdf->Cell(190,8,'Product - '.$obj->encode_decode('decrypt', $product_name). ($product_type == '2' ? " (GSM  : ".$gsm_name." Reel  : ".$reel_name.")" : ''),0,1,'C',0);
                $pdf->SetY($bill_to_y);
                $pdf->Cell(190,8,'',1,1,'C',0);
            }
            
            $pdf->SetFont('Arial','B',8);

            $product_start_y = $pdf->GetY();
            

            if(($product_type == '1' && $material_type == '1') && empty($parent_reel)) {
                $pdf->SetX(10);
                $pdf->Cell(10, 8, 'S.No', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Date / Bill', 1,0, 'C', 0);
                $pdf->Cell(15, 8, 'Type', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Godown', 1,0, 'C', 0);
                $pdf->Cell(30, 8, 'Reel No', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'GSM', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Size', 1,0, 'C', 0);
                $pdf->Cell(30, 8, 'Party', 1,0, 'C', 0);
                $pdf->Cell(25, 8, 'Current Stock', 1,1, 'C', 0);
            } 
            elseif(($product_type == '2')) { 
                $pdf->SetX(10);
                $pdf->Cell(10, 8, 'S.No', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Date / Bill', 1,0, 'C', 0);
                $pdf->Cell(25, 8, 'Type', 1,0, 'C', 0);
                $pdf->Cell(25, 8, 'Godown', 1,0, 'C', 0);
                $pdf->Cell(30, 8, 'Brand', 1,0, 'C', 0);
                $pdf->Cell(40, 8, 'Party', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Inward', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Outward', 1,1, 'C', 0);
            } 
            else {
                $pdf->SetX(10);
                $pdf->Cell(10, 8, 'S.No', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Date / Bill', 1,0, 'C', 0);
                $pdf->Cell(15, 8, 'Type', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Godown', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Reel No', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'GSM', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Size', 1,0, 'C', 0);
                $pdf->Cell(25, 8, 'Party', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Inward', 1,0, 'C', 0);
                $pdf->Cell(20, 8, 'Outward', 1,1, 'C', 0);
            }
            
    
            $start_y = $pdf->GetY();

            $y_axis = $pdf->GetY();

            $total_product_stock = 0;
            $total_inward = 0; $total_outward = 0; $s_no = '1'; $content_height = 0;
            if(!empty($total_inward) || !empty($total_outward)){
                $height -= 15;
                $footer_height += 15;
            }
            $pdf->SetFont('Arial','',8);
            foreach($total_records_list as $data) {
                $inward_unit = 0; $outward_unit = 0; $unit_name = ""; $subunit_name = ""; $outward_unit = 0; 
                if($pdf->GetY() > 260){
                    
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
            
                    $file_name="Current Stock Report";
                    include("rpt_header.php");
                    
                    $pdf->SetY($header_end);

                    $bill_to_y = $pdf->GetY();
                    $pdf->SetY($bill_to_y);
                    $pdf->SetX(10);
                    if(empty($stock_type)){
                        $pdf->SetFont('Arial','B',9);
                        $pdf->Cell(190,8,'Product - '.$obj->encode_decode('decrypt', $product_name)." (Current Stock : ".$current_stock." ". $stock_unit_name.")",0,1,'C',0);
                        // $pdf->Cell(190,3,'GSM  '.$gsm_name." Reel  ".$reel_name,0,1,'C',0);
                        $pdf->SetY($bill_to_y);
                        $pdf->Cell(190,8,'',1,1,'C',0);
                    }
                    $pdf->SetX(10);
                    $pdf->SetFont('Arial','B',8);

                    $product_start_y = $pdf->GetY();
                    if(($product_type == '1' && $material_type == '1') && empty($parent_reel)) {
                        $pdf->SetX(10);
                        $pdf->Cell(10, 8, 'S.No', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Date / Bill', 1,0, 'C', 0);
                        $pdf->Cell(15, 8, 'Type', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Godown', 1,0, 'C', 0);
                        $pdf->Cell(30, 8, 'Reel No', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'GSM', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Size', 1,0, 'C', 0);
                        $pdf->Cell(30, 8, 'Party', 1,0, 'C', 0);
                        $pdf->Cell(25, 8, 'Current Stock', 1,1, 'C', 0);
                    } 
                    elseif(($product_type == '2')) { 
                        $pdf->SetX(10);
                        $pdf->Cell(10, 8, 'S.No', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Date / Bill', 1,0, 'C', 0);
                        $pdf->Cell(25, 8, 'Type', 1,0, 'C', 0);
                        $pdf->Cell(25, 8, 'Godown', 1,0, 'C', 0);
                        $pdf->Cell(30, 8, 'Brand', 1,0, 'C', 0);
                        $pdf->Cell(40, 8, 'Party', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Inward', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Outward', 1,1, 'C', 0);
                    } 
                    else {
                        $pdf->SetX(10);
                        $pdf->Cell(10, 8, 'S.No', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Date / Bill', 1,0, 'C', 0);
                        $pdf->Cell(15, 8, 'Type', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Godown', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Reel No', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'GSM', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Size', 1,0, 'C', 0);
                        $pdf->Cell(25, 8, 'Party', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Inward', 1,0, 'C', 0);
                        $pdf->Cell(20, 8, 'Outward', 1,1, 'C', 0);
                    }
                    $start_y = $pdf->GetY();
                    $pdf->SetFont('Arial','',8);
                    $y_axis=$pdf->GetY();
                }

                $stock_unit_name = $obj->GetTableColumnValue($GLOBALS['unit_table'],'unit_id',$data['unit_id'],'unit_name');
                $stock_unit_name = $obj->encode_decode("decrypt", $stock_unit_name);
                $product_unit_id = $obj->GetTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'unit_id');
                $product_subunit_id = $obj->GetTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'sub_unit_id');
                $unit_contains = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'sub_unit_contains');
                $reel_current_weight = $obj->ParentReelNoCurrentWeight($data['reel_no'],'','');
                if($product_unit_id == $data['unit_id']){
                    $total_product_stock += $reel_current_weight; 
                }else if($product_subunit_id == $data['unit_id']){
                    $total_product_stock += $reel_current_weight / $unit_contains; 
                }
                $date_y = ""; $type_y = ""; $remarks_y = ""; $party_y = ""; $godown_y = ""; $case_y = ""; $inward_y = ""; $outward_y = "";  $y_array = array(); $max_y = ""; $brand_y = ""; $godown_room_y = ""; $outward = 0; $reel_no_y = ""; $gsm_y = ""; $size_y = "";
                $brand_y = ""; 

                if(($product_type == '1' && $material_type == '1') && empty($parent_reel)) { 

                    $pdf->SetY($start_y);
                    $pdf->SetX(10);
                    $pdf->MultiCell(10, 7, $s_no, 0, 'C', 0);

                    $pdf->SetY($start_y);
                    if(!empty($data['stock_date'])) {
                        $stock_date = "";
                        $stock_date = date('d-m-Y', strtotime($data['stock_date']));
                        $pdf->SetX(20);
                        $pdf->MultiCell(20, 4, $stock_date, 0, 'C', 0);
                        if(!empty($data['remarks']) && $data['remarks'] != $GLOBALS['null_value']) {
                            $pdf->SetY($start_y+5);
                            $pdf->SetX(20);
                            $pdf->MultiCell(20, 3, $data['remarks'], 0, 'C', 0);
                        }
                    }
                    else{
                        $pdf->SetY($start_y);
                        $pdf->SetX(20);
                        $pdf->MultiCell(20, 7,'-', 0, 'C', 0);
                    }

                    $date_y = $pdf->GetY() - $start_y;

                    $pdf->SetY($start_y);
                    if(!empty($data['stock_type'])) {
                        $pdf->SetX(40);
                        $pdf->MultiCell(15, 4, $data['stock_type'], 0, 'C', 0);
                        
                    }
                    else{
                        $pdf->SetY($start_y);
                        $pdf->SetX(40);
                        $pdf->MultiCell(15, 7, '-', 0, 'C', 0);
                        $type_y = $pdf->GetY();
                    }

                    $type_y = $pdf->GetY() - $start_y;

                    $pdf->SetY($start_y);
                    if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                        $godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $data['godown_id'], 'godown_name');
                        if(!empty($godown_name) && ($godown_name != $GLOBALS['null_value'])){
                            $godown_name = $obj->encode_decode('decrypt', $godown_name);
                        } 
                        $pdf->SetX(55);
                        $pdf->MultiCell(20, 4, $godown_name, 0, 'C', 0);
                    }
                    else {
                        $pdf->SetX(55);
                        $pdf->MultiCell(20, 7, '-', 0, 'C', 0);
                    }

                    $godown_y = $pdf->GetY() - $start_y;
                    
                    if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) {
                        $pdf->SetY($start_y);
                        $pdf->SetX(75);
                        $pdf->MultiCell(30, 4, $data['reel_no'], 0,  'C', 0);
                    }
                    else {
                        $pdf->SetY($start_y);
                        $pdf->SetX(75);
                        $pdf->MultiCell(30, 7, '-', 0,  'C', 0);
                    }

                    $reel_no_y = $pdf->GetY()- $start_y;

                    $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'],'gsm_id',$data['gsm_id'],'gsm_name');
                    if(!empty($gsm_name)) {
                        $pdf->SetY($start_y);
                        $pdf->SetX(105);
                        $pdf->MultiCell(20, 4,  $obj->encode_decode("decrypt",$gsm_name), 0,  'C', 0);
                    }
                    else {
                        $pdf->SetY($start_y);
                        $pdf->SetX(105);
                        $pdf->MultiCell(20, 7, '-', 0,  'C', 0);
                    }

                    $gsm_y = $pdf->GetY()- $start_y;

                    $size_name = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$data['reel_id'],'reel_name');
                    if(!empty($size_name)) {
                        $pdf->SetY($start_y);
                        $pdf->SetX(125);
                        $pdf->MultiCell(20, 4, $obj->encode_decode("decrypt",$size_name), 0,  'C', 0);
                    }
                    else {
                        $pdf->SetY($start_y);
                        $pdf->SetX(125);
                        $pdf->MultiCell(20, 7, '-', 0,  'C', 0);
                    }

                    $size_y = $pdf->GetY()- $start_y;
                        
                    
                        
                    $pdf->SetY($start_y);
                    if(!empty($data['party_id']) && $data['party_id'] != $GLOBALS['null_value']) {
                        $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $data['party_id'], 'name_mobile_city');
                        if(!empty($party_name) && ($party_name != $GLOBALS['null_value'])){
                            $party_name = $obj->encode_decode('decrypt', $party_name);
                        } 
                        $pdf->SetX(145);
                        $pdf->MultiCell(30, 4, $party_name, 0, 'C', 0);
                    }
                    else {
                        $pdf->SetX(145);
                        $pdf->MultiCell(30, 7, '-', 0, 'C', 0);
                    }

                    $party_y = $pdf->GetY() - $start_y;
                    
                    if($data['stock_type'] == 'Purchase Entry' && $data['material_type'] == '1') { 
                        $display = "Ton";
                    }else{
                        $display = "Kg";
                    }
                    $pdf->SetY($start_y);
                    $pdf->SetX(175);
                    $pdf->MultiCell(25, 7, $reel_current_weight ." " .$display, 0, 'R', 0);

                    $reel_weight_y = $pdf->GetY() - $start_y;

                }
                elseif($product_type == '2'){

                    $pdf->SetY($start_y);
                    $pdf->SetX(10);
                    $pdf->MultiCell(10, 7, $s_no, 0, 'C', 0);

                    $pdf->SetY($start_y);
                    if(!empty($data['stock_date'])) {
                        $stock_date = "";
                        $stock_date = date('d-m-Y', strtotime($data['stock_date']));
                        $pdf->SetX(20);
                        $pdf->MultiCell(20, 4, $stock_date, 0, 'C', 0);
                        if(!empty($data['remarks']) && $data['remarks'] != $GLOBALS['null_value']) {
                            $pdf->SetY($start_y+5);
                            $pdf->SetX(20);
                            $pdf->MultiCell(20, 3, $data['remarks'], 0, 'C', 0);
                        }
                    }
                    else{
                        $pdf->SetY($start_y);
                        $pdf->SetX(20);
                        $pdf->MultiCell(20, 7,'-', 0, 'C', 0);
                    }

                    $date_y = $pdf->GetY() - $start_y;

                    $pdf->SetY($start_y);
                    if(!empty($data['stock_type'])) {
                        $pdf->SetX(40);
                        $pdf->MultiCell(25, 4, $data['stock_type'], 0, 'C', 0);
                        
                    }
                    else{
                        $pdf->SetY($start_y);
                        $pdf->SetX(40);
                        $pdf->MultiCell(25, 7, '-', 0, 'C', 0);
                        $type_y = $pdf->GetY();
                    }

                    $type_y = $pdf->GetY() - $start_y;

                    $pdf->SetY($start_y);
                    if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                        $godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $data['godown_id'], 'godown_name');
                        if(!empty($godown_name) && ($godown_name != $GLOBALS['null_value'])){
                            $godown_name = $obj->encode_decode('decrypt', $godown_name);
                        } 
                        $pdf->SetX(65);
                        $pdf->MultiCell(25, 4, $godown_name, 0, 'C', 0);
                    }
                    else {
                        $pdf->SetX(65);
                        $pdf->MultiCell(25, 7, '-', 0, 'C', 0);
                    }

                    $godown_y = $pdf->GetY() - $start_y;

                    if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                        $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'],'brand_id',$data['brand_id'],'brand_name');
                        $pdf->SetY($start_y);
                        $pdf->SetX(90);
                        $pdf->MultiCell(30, 7, $obj->encode_decode('decrypt', $brand_name), 0,  'C', 0);
                    }
                    else {
                        $pdf->SetY($start_y);
                        $pdf->SetX(90);
                        $pdf->MultiCell(30, 7, '-', 0,  'C', 0);
                    }
                    $brand_y = $pdf->GetY() - $start_y;
                    
                        
                    $pdf->SetY($start_y);
                    if(!empty($data['party_id']) && $data['party_id'] != $GLOBALS['null_value']) {
                        $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $data['party_id'], 'name_mobile_city');
                        if(!empty($party_name) && ($party_name != $GLOBALS['null_value'])){
                            $party_name = $obj->encode_decode('decrypt', $party_name);
                        } 
                        $pdf->SetX(120);
                        $pdf->MultiCell(40, 4, $party_name, 0, 'C', 0);
                    }
                    else {
                        $pdf->SetX(120);
                        $pdf->MultiCell(40, 7, '-', 0, 'C', 0);
                    }

                    $party_y = $pdf->GetY() - $start_y;

                    
                    
                    if($data['inward_unit'] != $GLOBALS['null_value'] && !empty($data['inward_unit'])) {
                        $total_inward += $data['inward_unit'];
                        $inward = $data['inward_unit'];
                    }

                    $pdf->SetY($start_y);
                    if(!empty($inward)){
                        $pdf->SetX(160);
                        $pdf->MultiCell(20, 7, $inward ." " .$stock_unit_name, 0, 'R', 0);
                    } else {
                        $pdf->SetX(160);
                        $pdf->MultiCell(20, 7,' - ', 0, 'C', 0);
                    }

                    $inward_y = $pdf->GetY() - $start_y;


                    if($data['outward_unit'] != $GLOBALS['null_value'] && !empty($data['outward_unit'])) {
                        $total_outward += $data['outward_unit'];
                        $outward = $data['outward_unit'];
                    }
                    
                    $pdf->SetY($start_y);
                    if(!empty($outward)){
                        $pdf->SetX(180);
                        $pdf->MultiCell(20, 7, $outward." " .$stock_unit_name, 0, 'R', 0);
                    } else {
                        $pdf->SetX(180);
                        $pdf->MultiCell(20, 7,' - ', 0, 'C', 0);
                    }

                    $outward_y = $pdf->GetY() - $start_y;
                } 
                else { 

                    if($data['material_type'] == '1') {
                        if(!empty($unit_list)){
                            if($data['unit_id'] == $unit_list[0]['unit_id']) {
                                if($data['inward_unit'] != $GLOBALS['null_value'] && !empty($data['inward_unit'])) {
                                    $data['inward_unit'] = $data['inward_unit'] * (float)$case_contain;
                                }
                                if($data['outward_unit'] != $GLOBALS['null_value'] && !empty($data['outward_unit'])) {
                                    $data['outward_unit'] = $data['outward_unit'] * (float)$case_contain;
                                }
                            }
                            
                        }
                        $stock_unit_name = "Kg";
                        
                    }

                    $pdf->SetY($start_y);
                    $pdf->SetX(10);
                    $pdf->MultiCell(10, 7, $s_no, 0, 'C', 0);

                    $pdf->SetY($start_y);
                    if(!empty($data['stock_date'])) {
                        $stock_date = "";
                        $stock_date = date('d-m-Y', strtotime($data['stock_date']));
                        $pdf->SetX(20);
                        $pdf->MultiCell(20, 4, $stock_date, 0, 'C', 0);
                        if(!empty($data['remarks']) && $data['remarks'] != $GLOBALS['null_value']) {
                            $pdf->SetY($start_y+5);
                            $pdf->SetX(20);
                            $pdf->MultiCell(20, 3, $data['remarks'], 0, 'C', 0);
                        }
                    }
                    else{
                        $pdf->SetY($start_y);
                        $pdf->SetX(20);
                        $pdf->MultiCell(20, 7,'-', 0, 'C', 0);
                    }

                    $date_y = $pdf->GetY() - $start_y;

                    $pdf->SetY($start_y);
                    if(!empty($data['stock_type'])) {
                        $pdf->SetX(40);
                        $pdf->MultiCell(15, 4, $data['stock_type'], 0, 'C', 0);
                        
                    }
                    else{
                        $pdf->SetY($start_y);
                        $pdf->SetX(40);
                        $pdf->MultiCell(15, 7, '-', 0, 'C', 0);
                        $type_y = $pdf->GetY();
                    }

                    $type_y = $pdf->GetY() - $start_y;

                    $pdf->SetY($start_y);
                    if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                        $godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $data['godown_id'], 'godown_name');
                        if(!empty($godown_name) && ($godown_name != $GLOBALS['null_value'])){
                            $godown_name = $obj->encode_decode('decrypt', $godown_name);
                        } 
                        $pdf->SetX(55);
                        $pdf->MultiCell(20, 4, $godown_name, 0, 'C', 0);
                    }
                    else {
                        $pdf->SetX(55);
                        $pdf->MultiCell(20, 7, '-', 0, 'C', 0);
                    }

                    $godown_y = $pdf->GetY() - $start_y;
                    
                    if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) {
                        $pdf->SetY($start_y);
                        $pdf->SetX(75);
                        $pdf->MultiCell(20, 4, $data['reel_no'], 0,  'C', 0);
                    }
                    else {
                        $pdf->SetY($start_y);
                        $pdf->SetX(75);
                        $pdf->MultiCell(20, 7, '-', 0,  'C', 0);
                    }

                    $reel_no_y = $pdf->GetY()- $start_y;

                    $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'],'gsm_id',$data['gsm_id'],'gsm_name');
                    if(!empty($gsm_name)) {
                        $pdf->SetY($start_y);
                        $pdf->SetX(95);
                        $pdf->MultiCell(20, 4,  $obj->encode_decode("decrypt",$gsm_name), 0,  'C', 0);
                    }
                    else {
                        $pdf->SetY($start_y);
                        $pdf->SetX(95);
                        $pdf->MultiCell(20, 7, '-', 0,  'C', 0);
                    }

                    $gsm_y = $pdf->GetY()- $start_y;

                    $size_name = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$data['reel_id'],'reel_name');
                    if(!empty($size_name)) {
                        $pdf->SetY($start_y);
                        $pdf->SetX(115);
                        $pdf->MultiCell(20, 4, $obj->encode_decode("decrypt",$size_name), 0,  'C', 0);
                    }
                    else {
                        $pdf->SetY($start_y);
                        $pdf->SetX(115);
                        $pdf->MultiCell(20, 7, '-', 0,  'C', 0);
                    }

                    $size_y = $pdf->GetY()- $start_y;
                        
                    
                        
                    $pdf->SetY($start_y);
                    if(!empty($data['party_id']) && $data['party_id'] != $GLOBALS['null_value']) {
                        $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $data['party_id'], 'name_mobile_city');
                        if(!empty($party_name) && ($party_name != $GLOBALS['null_value'])){
                            $party_name = $obj->encode_decode('decrypt', $party_name);
                        } 
                        $pdf->SetX(135);
                        $pdf->MultiCell(25, 4, $party_name, 0, 'C', 0);
                    }
                    else {
                        $pdf->SetX(135);
                        $pdf->MultiCell(25, 7, '-', 0, 'C', 0);
                    }

                    $party_y = $pdf->GetY() - $start_y;
                    
                    if($data['inward_unit'] != $GLOBALS['null_value']) {
                        $total_inward += $data['inward_unit'];
                        $inward = $data['inward_unit'];
                    }

                    $pdf->SetY($start_y);
                    if(!empty($inward)){
                        $pdf->SetX(160);
                        $pdf->MultiCell(20, 7, $inward ." " .$stock_unit_name, 0, 'R', 0);
                    } else {
                        $pdf->SetX(160);
                        $pdf->MultiCell(20, 7,' - ', 0, 'C', 0);
                    }

                    $inward_y = $pdf->GetY() - $start_y;


                    if($data['outward_unit'] != $GLOBALS['null_value']) {
                        $total_outward += $data['outward_unit'];
                        $outward = $data['outward_unit'];
                    }
                    
                    $pdf->SetY($start_y);
                    if(!empty($outward)){
                        $pdf->SetX(180);
                        $pdf->MultiCell(20, 7, $outward." " .$stock_unit_name, 0, 'R', 0);
                    } else {
                        $pdf->SetX(180);
                        $pdf->MultiCell(20, 7,' - ', 0, 'C', 0);
                    }

                    $outward_y = $pdf->GetY() - $start_y;

                }
                $max_y = max(array($date_y,$type_y,$godown_y,$party_y,$inward_y, $outward_y,$brand_y,$reel_no_y,$gsm_y,$size_y));
                
                $pdf->SetY($start_y);
                $pdf->SetX(10);
                if(($product_type == '1' && $material_type == '1') && empty($parent_reel)) {
                    $pdf->SetX(10);
                    $pdf->Cell(10, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(15, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(30, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(30, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(25, $max_y, '', 1,1, 'C', 0);
                } elseif($product_type == '2') {
                    $pdf->SetX(10);
                    $pdf->Cell(10, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(25, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(25, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(30, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(40, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,1, 'C', 0);
                } else {
                    $pdf->SetX(10);
                    $pdf->Cell(10, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(15, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(25, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,0, 'C', 0);
                    $pdf->Cell(20, $max_y, '', 1,1, 'C', 0);
                }
               


                $start_y += $max_y;
                $pdf->SetY($start_y);
                
                $s_no++;
                $start_y = $pdf->GetY();

            }

            if(($product_type == '1' && $material_type == '1') && empty($parent_reel)) { 
                $pdf->SetFont('Arial','B',8);
                $pdf->SetX(10);
                $pdf->Cell(165,8,'Current Stock',1,0,'R',0);
                $pdf->Cell(25, 8, $total_product_stock." ". 'Ton',1, 0, 'R', 0);
            } else {
                $pdf->SetFont('Arial','B',8);
                $pdf->SetX(10);
                $pdf->Cell(150,8,'Total',1,0,'R',0);
                if(!empty($total_inward)){
                    $pdf->Cell(20, 8, number_format($total_inward,2),1, 0, 'R', 0);
                } else {
                    $pdf->Cell(20, 8,' - ',1, 0, 'C', 0);
                }
                if(!empty($total_outward)){
                    $pdf->Cell(20, 8, number_format($total_outward,2),1, 1, 'R', 0);
                } else {
                    $pdf->Cell(20, 8,' - ',1, 1, 'C', 0);
                }

                
                $pdf->SetFont('Arial','B',8);
                $pdf->SetX(10);
                $pdf->Cell(150,8,'Current Stock',1,0,'R',0);
                if($total_inward > $total_outward){
                    $total_stock = $total_inward - $total_outward;
                    if(!empty($total_stock)){
                        $pdf->Cell(20, 8, number_format($total_stock,2). " ".$stock_unit_name,1, 0,'R', 0);
                    } else {
                        $pdf->Cell(20, 8,' - ',1, 0, 'C', 0);
                    }
                } else {
                    $pdf->Cell(20, 8,' - ',1, 0, 'C', 0);
                }
                if($total_outward > $total_inward){
                    $total_stock =  $total_outward - $total_inward;
                    if(!empty($total_stock)){
                        $pdf->Cell(20, 8, number_format($total_stock,2). " ".$stock_unit_name,1, 1, 'R', 0);
                    } else {
                        $pdf->Cell(20, 8,' - ',1, 1, 'C', 0);
                    }
                } else {
                    $pdf->Cell(20, 8,' - ',1, 1, 'C', 0);
                }
                
            }
        }
    }

    $pdf->SetFont('Arial','I',7);
    $pdf->SetY(-15);
    $pdf->SetX(10);
    $pdf->Cell(190,3,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
    
    $pdf_name = "Current Stock Report.pdf";
    $pdf->Output($from, $pdf_name);
?>