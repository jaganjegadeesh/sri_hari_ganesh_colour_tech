<?php

    include("../include_user_check_and_files.php");
    include("../include/number2words.php");

    $view_purchase_entry_id = "";
    if(isset($_REQUEST['view_purchase_entry_id']) && !empty($_SESSION)) {
        $view_purchase_entry_id = $_REQUEST['view_purchase_entry_id'];
    }
    else {
        header("Location: ../purchase_entry.php");
        exit;
    }


    $purchase_entry_date = date('Y-m-d');$purchase_bill_date = date('Y-m-d'); $current_date = date('Y-m-d');$purchase_entry_number = "";$gst_option = 0; $tax_type = 0; $tax_option = 0; $overall_tax = "";$purchase_godown_ids = ""; $godown_type =""; $indv_godown_id =array(); $overall_godown_id =""; $vechicle_details =""; $subunit_need =array(); $discount_option =""; $discount =""; $discount_value=""; $charges_tax =array(); $charges_value=""; $amount =array(); $round_off =""; $round_off_type =""; $round_off_value =""; $subunit_needs =array();
    $godown_ids = array(); $product_ids = array(); $product_names = array();$cases = array();$piece_per_cases = array();$rate_per_piece = array();$rate_per_cases = array(); $product_amount = array();$discount = ""; $discount_value = "";$extra_charges = ""; $extra_charges_value = "";$hsn_codes=array(); $total_amount = ""; $is_discount ="";
    $purchase_entry_list = array();$purchase_godown_ids =""; $purchase_godown_names = "";$purchase_entry_id =""; $selected_rate =""; $selected_per =""; $per_type =array(); $unit_ids =array(); $unit_names=array(); $charges_id = array(); $charges_type = array(); $product_tax =array(); $draft =0; $discount_name = ""; $payment_updation = 0;
    $charges_tax_array = array(); $terms_and_condition =""; $purchase_order_id ="";$round_off_type  =""; $final_rate = array();

    $material_type="";$gsm="";$gsm_names="";$reel="";$reel_names="";$reelno="";$reelweight="";$reel_quantity = array(); 
    $godown_type =""; $indv_godown_id =array(); $overall_godown_id ="";$godown_ids = array(); $sub_total = 0;
    $discounted_total = 0; $charges_total = 0; $cgst_value = 0; $sgst_value = 0; $igst_value = 0;
    $overall_reels = $per = array();
    $company_state = ""; $party_state = ""; $cancelled = 0; $company_details = array(); $party_details = array();
    
    $purchase_entry_list = $obj->getTableRecords($GLOBALS['purchase_entry_table'], 'purchase_entry_id', $view_purchase_entry_id, '');   
    $reel_count = 0;
    if(!empty($purchase_entry_list)) {
        foreach($purchase_entry_list as $data) {
            if(!empty($data['purchase_entry_date'])) {
                $purchase_entry_date = $data['purchase_entry_date'];
                $purchase_entry_date = date('d-m-Y', strtotime($data['purchase_entry_date']));
            }
            if(!empty($data['purchase_bill_date'])) {
                $purchase_bill_date = $data['purchase_bill_date'];
                $purchase_bill_date = date('d-m-Y', strtotime($data['purchase_bill_date']));
            }
            if(!empty($data['purchase_entry_number']) && $data['purchase_entry_number'] != $GLOBALS['null_value']) {
                $purchase_entry_number = $data['purchase_entry_number'];
            }
            if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                $purchase_godown_ids = $data['godown_id'];
            }
            if(!empty($data['godown_name']) && $data['godown_name'] != $GLOBALS['null_value']) {
                $purchase_godown_names = $data['godown_name'];
            }
            if(!empty($data['material_type']) && $data['material_type'] != $GLOBALS['null_value']) {
                $material_type = $data['material_type'];
            }                
            if(!empty($data['godown_type']) && $data['godown_type'] != $GLOBALS['null_value']) {
                $godown_type = $data['godown_type'];
            }                
            if(!empty($data['party_id']) && $data['party_id'] != $GLOBALS['null_value']) {
                $party_id = $data['party_id'];
            }
            if(!empty($data['gst_option']) && $data['gst_option'] != $GLOBALS['null_value']) {
                $gst_option = $data['gst_option'];
            }
            if(!empty($data['tax_type']) && $data['tax_type'] != $GLOBALS['null_value']) {
                $tax_type = $data['tax_type'];
            }
            if(!empty($data['payment_updation'])) {
                $payment_updation = $data['payment_updation'];
            }   
            if(!empty($data['tax_option']) && $data['tax_option'] != $GLOBALS['null_value']) {
                $tax_option = $data['tax_option'];
            }
            if(!empty($data['company_state']) && $data['company_state'] != $GLOBALS['null_value']) {
                $company_state = $data['company_state'];
            }
            if(!empty($data['party_state']) && $data['party_state'] != $GLOBALS['null_value']) {
                $party_state = $data['party_state'];
            }
            if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                $godown_ids = $data['godown_id'];
                $godown_ids = explode(",", $godown_ids);
                $godown_ids = array_reverse($godown_ids);
            }         
            
            if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                $product_ids = $data['product_id'];
                $product_ids = explode(",", $product_ids);
                $product_count = count($product_ids);
                $product_ids = array_reverse($product_ids);
            }
            if(!empty($data['product_name']) && $data['product_name'] != $GLOBALS['null_value']) {
                $product_names = $data['product_name'];
                $product_names = explode(",", $product_names);
                $product_names = array_reverse($product_names);
            }
            if(!empty($data['unit_id']) && $data['unit_id'] != $GLOBALS['null_value']) {
                $unit_ids = $data['unit_id'];
                $unit_ids = explode(",", $unit_ids);
                $unit_ids = array_reverse($unit_ids);
            }
            if(!empty($data['unit_name']) && $data['unit_name'] != $GLOBALS['null_value']) {
                $unit_names = $data['unit_name'];
                $unit_names = explode(",", $unit_names);
                $unit_names = array_reverse($unit_names);
            }
            if(!empty($data['gsm_id']) && $data['gsm_id'] != $GLOBALS['null_value']) {
                $gsm = $data['gsm_id'];
                $gsm = explode(",", $gsm);
                $gsm = array_reverse($gsm);
            }
            if(!empty($data['gsm_name']) && $data['gsm_name'] != $GLOBALS['null_value']) {
                $gsm_names = $data['gsm_name'];
                $gsm_names = explode(",", $gsm_names);
                $gsm_names = array_reverse($gsm_names);
            }
            if(!empty($data['reel_id']) && $data['reel_id'] != $GLOBALS['null_value']) {
                $reels = $data['reel_id'];
                $reels = explode(",", $reels);
                $reels = array_reverse($reels);
            }
            if(!empty($data['reel_name']) && $data['reel_name'] != $GLOBALS['null_value']) {
                $reel_names = $data['reel_name'];
                $reel_names = explode(",", $reel_names);
                $reel_names = array_reverse($reel_names);
            }        
            if(!empty($data['overall_reels']) && $data['overall_reels'] != $GLOBALS['null_value']) {
                $overall_reels = $data['overall_reels'];
                $overall_reels = explode(",", $overall_reels);
                $overall_reels = array_reverse($overall_reels);
            }                
            if(!empty($data['per']) && $data['per'] != $GLOBALS['null_value']) {
                $per = $data['per'];
                $per = explode(",", $per);
                $per = array_reverse($per);
            }                                

            if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) {
                $reelno = $data['reel_no'];
                $reelno = explode(",", $reelno);
                $reelno = array_reverse($reelno);
                $total_reel = count($reelno);
            }                                               
            if(!empty($data['reel_weight']) && $data['reel_weight'] != $GLOBALS['null_value']) {
                $reelweight = $data['reel_weight'];
                $reelweight = explode(",", $reelweight);
                $reelweight = array_reverse($reelweight);
            }                                                               
            if(!empty($data['amount']) && $data['amount'] != $GLOBALS['null_value']) {
                $amount = $data['amount'];
                $amount = explode(",", $amount);
                $amount = array_reverse($amount);
            }
            if(!empty($data['discount']) && $data['discount'] != $GLOBALS['null_value']) {
                $discount = $data['discount'];
            }
            if(!empty($data['discount_value']) && $data['discount_value'] != $GLOBALS['null_value']) {
                $discount_value = $data['discount_value'];
            }
            if(!empty($data['extra_charges']) && $data['extra_charges'] != $GLOBALS['null_value']) {
                $extra_charges = $data['extra_charges'];
            }
            if(!empty($data['extra_charges_value']) && $data['extra_charges_value'] != $GLOBALS['null_value']) {
                $extra_charges_value = $data['extra_charges_value'];
            }
            if(!empty($data['round_off']) && $data['round_off'] != $GLOBALS['null_value']) {
                $round_off = $data['round_off'];
            }
            if(!empty($data['total_amount']) && $data['total_amount'] != $GLOBALS['null_value']) {
                $total_amount = $data['total_amount'];
            }
            if(!empty($data['purchase_entry_id']) && $data['purchase_entry_id'] != $GLOBALS['null_value']) {
                $purchase_entry_id = $data['purchase_entry_id'];
            }                
            if(!empty($data['total_qty']) && $data['total_qty'] != $GLOBALS['null_value']) {
                $total_qty = $data['total_qty'];
                $total_qty = explode(",", $total_qty);
                $total_qty = array_reverse($total_qty);
            }
            if(!empty($data['quantity']) && $data['quantity'] != $GLOBALS['null_value']) {
                $quantity = $data['quantity'];
                $quantity = explode(",", $quantity);
                $quantity = array_reverse($quantity);
            }
            if(!empty($data['charges_tax']) && $data['charges_tax'] != $GLOBALS['null_value']) {
                $charges_tax = $data['charges_tax'];
            }
            if(!empty($data['rate']) && $data['rate'] != $GLOBALS['null_value']) {
                $rates = $data['rate'];
                $rates = explode(",", $rates);
                $rates = array_reverse($rates);
            }
            
            if(!empty($data['final_rate']) && $data['final_rate'] != $GLOBALS['null_value']) {
                $final_rate = $data['final_rate'];
                $final_rate = explode(",", $final_rate);
                $final_rate = array_reverse($final_rate);
            }
            if(!empty($data['product_amount']) && $data['product_amount'] != $GLOBALS['null_value']) {
                $product_amount = $data['product_amount'];
                $product_amount = explode(",", $product_amount);
                $product_amount = array_reverse($product_amount);
            }
            if(!empty($data['product_tax']) && $data['product_tax'] != $GLOBALS['null_value']) {
                $product_tax = $data['product_tax'];
                $product_tax = explode(",", $product_tax);
                $product_tax = array_reverse($product_tax);
            }
            if(!empty($data['discount_name']) && $data['discount_name'] != $GLOBALS['null_value']) {
                $discount_name = $data['discount_name'];
                $discount_name = $obj->encode_decode('decrypt', $discount_name);
            }
            if(!empty($data['discount']) && $data['discount'] != $GLOBALS['null_value']) {
                $discount = $data['discount'];
            }
            if(!empty($data['discounted_total']) && $data['discounted_total'] != $GLOBALS['null_value']) {
                $discounted_total  = $data['discounted_total'];
            }
            if(!empty($data['cgst_value']) && $data['cgst_value'] != $GLOBALS['null_value']) {
                $cgst_value  = $data['cgst_value'];
            }
            if(!empty($data['sgst_value']) && $data['sgst_value'] != $GLOBALS['null_value']) {
                $sgst_value  = $data['sgst_value'];
            }
            if(!empty($data['igst_value']) && $data['igst_value'] != $GLOBALS['null_value']) {
                $igst_value  = $data['igst_value'];
            }
            if(!empty($data['charges_total']) && $data['charges_total'] != $GLOBALS['null_value']) {
                $charges_total  = $data['charges_total'];
            }
            if(!empty($data['charges_id']) && $data['charges_id'] != $GLOBALS['null_value']) {
                $charges_id = $data['charges_id'];
            }
            if(!empty($data['charges_type']) && $data['charges_type'] != $GLOBALS['null_value']) {
                $charges_type = $data['charges_type'];
                $charges_type = explode(",", $charges_type);
            }
            if(!empty($data['bill_company_details']) && $data['bill_company_details'] != $GLOBALS['null_value']) {
                $company_details = $obj->encode_decode('decrypt', $data['bill_company_details']);
                $company_details = explode("$$$", $company_details);
            }
            if(!empty($data['party_details']) && $data['party_details'] != $GLOBALS['null_value']) {
                $party_details = $obj->encode_decode('decrypt', $data['party_details']);
                $party_details = explode("$$$", $party_details);
            }
            if(!empty($data['charges_value']) && $data['charges_value'] != $GLOBALS['null_value']) {
                $charges_value = $data['charges_value'];
            }
            if(!empty($data['overall_tax']) && $data['overall_tax'] != $GLOBALS['null_value']){
                $overall_tax =$data['overall_tax'];
            }
            if(!empty($data['round_off'])){
                $round_off  = $data['round_off'];
            }
            if(!empty($data['round_off_type'])){
                $round_off_type  = $data['round_off_type'];
            }
            if(!empty($data['round_off_value'])){
                $round_off_value  = $data['round_off_value'];
                // $round_off_value = str_replace(".","",$round_off_value);
            }
            if($tax_type == '1'){
                for($i=0;$i<count($product_tax);$i++){
                    $charges_tax_array[$i] = $product_tax[$i];
                }
            }
            else{
                for($i=0;$i<count($product_ids);$i++){
                    $charges_tax_array[]= $overall_tax;
                }
            }
            if(!empty($data['cancelled']) && $data['cancelled'] != $GLOBALS['null_value']) {
                $cancelled = $data['cancelled'];
            }
            if(!empty($data['sub_total'])){
                $sub_total  = $data['sub_total'];
            }
            if(!empty($data['quantity']) && $data['quantity'] != $GLOBALS['null_value']) {
                $reel_quantity = $data['quantity'];
                $reel_quantity = explode(",", $reel_quantity);
                $reel_quantity = array_reverse($reel_quantity);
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
    $pdf = new AlphaPDF('P','mm','A4');
	$pdf->AliasNbPages(); 
	$pdf->AddPage();
	$pdf->SetAutoPageBreak(false);
	$pdf->SetTitle('Purchase Entry');
    $pdf->SetFont('Arial','B',10);


    $height = 0;
    $display = '';
    $y2 = $pdf->GetY();
    $y = $pdf->GetY();
    // $pdf->SetFont('Arial', 'B', 12);
    // $pdf->SetY(11);


	$file_name="Purchase Entry";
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
    $pdf->SetFont('Arial','B',9);
    $pdf->SetX(10);
    $pdf->Cell(0,1,'',0,1,'L',0);
    $pdf->Cell(63,4,'Supplier : ',0,1,'L',0);
    $pdf->Cell(0,1,'',0,1,'L',0);
    $pdf->SetFont('Arial','B',10);
    $pdf->SetX(12);
    if(!empty($party_details)){
        for($i=0;$i<count($party_details);$i++){
            if($party_details[$i]!="NULL" && $party_details[$i]!=""){
                $pdf->SetFont('Arial','',9);
                $pdf->SetX(15);
                if($i==0){
                    $pdf->SetFont('Arial','B',9);
                    $pdf->Cell(65,4,$party_details[$i],0,1,'L',0);
                    $pdf->Cell(0,1,'',0,1,'L',0);
                } else{
                    $party_details[$i] = trim($party_details[$i]);
                    $pdf->MultiCell(65,4,$party_details[$i],0,'L',0);
                    $pdf->Cell(0,1,'',0,1,'L',0);
                }
            }
        }
    }
    


    $bill_to_y1 = $pdf->GetY();

    $pdf->SetY($bill_to_y);
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(0,2,'',0,1,'C',0);
    $pdf->SetFont('Arial','B',9);
    $pdf->SetX(105);
    $pdf->Cell(95,4,'Purchase Entry No.      : '.$purchase_entry_number,0,1,'L',0);
    $pdf->Cell(0,2,'',0,1,'L',0);
    $pdf->SetX(105);
    $pdf->Cell(95,4,'Date                               : '.$purchase_bill_date,0,1,'L',0);

    

    $bill_to_y2 = $pdf->GetY();

    $y_array = array($bill_to_y1,$bill_to_y2);

    $max_bill_y = max($y_array);
    $max_length = $max_bill_y - $bill_to_y;
    if($max_length < 40){
        $max_length = 40;
    }

    $pdf->SetY($bill_to_y);

    $pdf->SetX(10);

    $pdf->cell(95,($max_length),'',1,0,'L',0);

    $pdf->SetX(105);
    $pdf->Cell(95,($max_length),'',1,1,'L',0);



    $header_height = $max_bill_y - 10;

    if($header_height > 45){
        $height -= ($header_height - 45);
    }

    $address_height = $max_bill_y - $bill_to_y;


    $starting_y = $pdf->GetY();
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->SetFillColor(101,114,122);
    $pdf->SetTextColor(255,255,255);

    $pdf->SetFont('Arial','B',8);
    $pdf->SetX(10);

    if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){
        $pdf->Cell(10,7,'S.No',1,0,'C',1);
        $pdf->Cell(45,7,'Products',1,0,'C',1);
        $pdf->Cell(15,7,'GSM',1,0,'C',1);
        $pdf->Cell(15,7,'Reel Size',1,0,'C',1);
        $pdf->Cell(20,7,'Reel No',1,0,'C',1);
        $pdf->Cell(20,7,'Weight',1,0,'C',1);
        $pdf->Cell(20,7,'Total Weight',1,0,'C',1);
        $pdf->Cell(20,7,'Reel Rate',1,0,'C',1);
        $pdf->Cell(25,7,'Amount',1,1,'C',1);
    } elseif ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){
        $pdf->Cell(10,7,'S.No',1,0,'C',1);
        $pdf->Cell(35,7,'Products',1,0,'C',1);
        $pdf->Cell(15,7,'GSM',1,0,'C',1);
        $pdf->Cell(15,7,'Reel Size',1,0,'C',1);
        $pdf->Cell(20,7,'Reel No',1,0,'C',1);
        $pdf->Cell(20,7,'Weight',1,0,'C',1);
        $pdf->Cell(20,7,'Total Weight',1,0,'C',1);
        $pdf->Cell(20,7,'Reel Rate',1,0,'C',1);
        $pdf->Cell(10,7,'Tax',1,0,'C',1);
        $pdf->Cell(25,7,'Amount',1,1,'C',1);
    } elseif($tax_type == '1' && !empty($material_type) && ($material_type != '1')){
        $pdf->Cell(10,7,'S.No',1,0,'C',1);
        $pdf->Cell(55,7,'Products',1,0,'C',1);
        $pdf->Cell(25,7,'Unit',1,0,'C',1);
        $pdf->Cell(25,7,'Qty',1,0,'C',1);
        $pdf->Cell(30,7,'Rate(in Rs)',1,0,'C',1);
        $pdf->Cell(15,7,'Tax',1,0,'C',1);
        $pdf->Cell(30,7,'Amount(in Rs)',1,1,'C',1);
    } elseif(!empty($material_type) && ($material_type != '1') && $tax_type != '1') {
        $pdf->Cell(10,7,'S.No',1,0,'C',1);
        $pdf->Cell(75,7,'Products',1,0,'C',1);
        $pdf->Cell(25,7,'Unit',1,0,'C',1);
        $pdf->Cell(25,7,'Qty',1,0,'C',1);
        $pdf->Cell(25,7,'Rate(in Rs)',1,0,'C',1);
        $pdf->Cell(30,7,'Amount(in Rs)',1,1,'C',1);
    }

    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('Arial','',8);

    $y_axis=$pdf->GetY();
    $start_y = $pdf->GetY();
    $s_no = 1;$net_amount = 0;
    $footer_height = 0;

    if(!empty($discount_value)){
        $height -= 10;
        $footer_height += 10;
    }
    if(!empty($charges_value)){
        $height -= 5;
        $footer_height += 5;
    }
    if($gst_option == 1){
        if($company_state == $party_state){
            $height -= 15;
            $footer_height += 15;
        }
        else{
            $height -= 10;
            $footer_height += 10;
        }
    }
    if(!empty($round_off_value)){
        $height -= 5;
        $footer_height += 5;
    }
    // echo $height;
    $footer_height += 40; //include all rows
    $total_pages = array(1);
    $page_number = 1;
    $last_count = 0;$quantity_total=0;

    $index = 0;
    if(!empty($view_purchase_entry_id) && !empty($product_ids)) { 
        for($p = 0; $p < count($product_ids); $p++) {

            if($pdf->GetY() >= 270){
                $y = $pdf->GetY();
                $pdf->SetY($y_axis);
                
                $pdf->SetX(10);
                if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){
                    $pdf->Cell(10,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(45,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(15,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(15,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(25,277 - $y_axis,'',0,1,'C',0);
                } elseif ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){

                    $pdf->Cell(10,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(35,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(15,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(15,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(10,277 - $y_axis,'',0,0,'C',0);
                    $pdf->Cell(25,277 - $y_axis,'',0,1,'C',0);
                } elseif($tax_type == '1' && !empty($material_type) && ($material_type != '1')){
                    $pdf->Cell(10,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(55,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(30,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(15,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(30,277 - $y_axis,'',1,1,'C',0);
                } elseif(!empty($material_type) && ($material_type != '1') && $tax_type != '1') {
                    $pdf->Cell(10,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(75,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                    $pdf->Cell(30,277 - $y_axis,'',1,1,'C',0);
                }

                $pdf->SetFont('Arial','B',9);

                $next_page = $pdf->PageNo()+1;
                $pdf->SetFont('Arial','I',7);
                $pdf->SetY(-15);
                $pdf->SetX(10);
                $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

                $pdf->AddPage();
                $page_number += 1;
                $total_pages[] = $page_number;
                $last_count = $p+1;
                $pdf->SetTitle('Purchase Entry');
                $pdf->SetFont('Arial','B',10);
                $file_name="Purchase Entry";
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
                $pdf->SetFont('Arial','B',9);
                $pdf->SetX(10);
                $pdf->Cell(0,1,'',0,1,'L',0);
                $pdf->Cell(63,4,'Supplier : ',0,1,'L',0);
                $pdf->Cell(0,1,'',0,1,'L',0);
                $pdf->SetFont('Arial','B',10);
                $pdf->SetX(12);
                if(!empty($party_details)){
                    for($i=0;$i<count($party_details);$i++){
                        if($party_details[$i]!="NULL" && $party_details[$i]!=""){
                            $pdf->SetFont('Arial','',9);
                            $pdf->SetX(15);
                            if($i==0){
                                $pdf->SetFont('Arial','B',9);
                                $pdf->Cell(65,4,$party_details[$i],0,1,'L',0);
                                $pdf->Cell(0,1,'',0,1,'L',0);
                            } else{
                                $party_details[$i] = trim($party_details[$i]);
                                $pdf->MultiCell(65,4,$party_details[$i],0,'L',0);
                                $pdf->Cell(0,1,'',0,1,'L',0);
                            }
                        }
                    }
                }
                


                $bill_to_y1 = $pdf->GetY();

                $pdf->SetY($bill_to_y);
                $pdf->SetFont('Arial','B',10);
                $pdf->Cell(0,2,'',0,1,'C',0);
                $pdf->SetFont('Arial','B',9);
                $pdf->SetX(105);
                $pdf->Cell(95,4,'Purchase Entry No.      : '.$purchase_entry_number,0,1,'L',0);
                $pdf->Cell(0,2,'',0,1,'L',0);
                $pdf->SetX(105);
                $pdf->Cell(95,4,'Date                               : '.$purchase_bill_date,0,1,'L',0);

                

                $bill_to_y2 = $pdf->GetY();

                $y_array = array($bill_to_y1,$bill_to_y2);

                $max_bill_y = max($y_array);
                $max_length = $max_bill_y - $bill_to_y;
                if($max_length < 40){
                    $max_length = 40;
                }

                $pdf->SetY($bill_to_y);

                $pdf->SetX(10);

                $pdf->cell(95,($max_length),'',1,0,'L',0);

                $pdf->SetX(105);
                $pdf->Cell(95,($max_length),'',1,1,'L',0);



                $header_height = $max_bill_y - 10;

                if($header_height > 45){
                    $height -= ($header_height - 45);
                }

                $address_height = $max_bill_y - $bill_to_y;


                $starting_y = $pdf->GetY();
                $pdf->SetFont('Arial', 'B', 8);
                $pdf->SetFillColor(101,114,122);
                $pdf->SetTextColor(255,255,255);

                $pdf->SetFont('Arial','B',8);
                $pdf->SetX(10);

                if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){
                        $pdf->Cell(10,7,'S.No',1,0,'C',1);
                        $pdf->Cell(45,7,'Products',1,0,'C',1);
                        $pdf->Cell(15,7,'GSM',1,0,'C',1);
                        $pdf->Cell(15,7,'Reel Size',1,0,'C',1);
                        $pdf->Cell(20,7,'Reel No',1,0,'C',1);
                        $pdf->Cell(20,7,'Weight',1,0,'C',1);
                        $pdf->Cell(20,7,'Total Weight',1,0,'C',1);
                        $pdf->Cell(20,7,'Reel Rate',1,0,'C',1);
                        $pdf->Cell(25,7,'Amount',1,1,'C',1);

                } elseif ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){
                    
                     $pdf->Cell(10,7,'S.No',1,0,'C',1);
                    $pdf->Cell(35,7,'Products',1,0,'C',1);
                    $pdf->Cell(15,7,'GSM',1,0,'C',1);
                    $pdf->Cell(15,7,'Reel Size',1,0,'C',1);
                    $pdf->Cell(20,7,'Reel No',1,0,'C',1);
                    $pdf->Cell(20,7,'Weight',1,0,'C',1);
                    $pdf->Cell(20,7,'Total Weight',1,0,'C',1);
                    $pdf->Cell(20,7,'Reel Rate',1,0,'C',1);
                    $pdf->Cell(10,7,'Tax',1,0,'C',1);
                    $pdf->Cell(25,7,'Amount',1,1,'C',1);

                } elseif($tax_type == '1' && !empty($material_type) && ($material_type != '1')){
                    $pdf->Cell(10,7,'S.No',1,0,'C',1);
                    $pdf->Cell(55,7,'Products',1,0,'C',1);
                    $pdf->Cell(25,7,'Unit',1,0,'C',1);
                    $pdf->Cell(25,7,'Qty',1,0,'C',1);
                    $pdf->Cell(30,7,'Rate(in Rs)',1,0,'C',1);
                    $pdf->Cell(15,7,'Tax',1,0,'C',1);
                    $pdf->Cell(30,7,'Amount(in Rs)',1,1,'C',1);
                } elseif(!empty($material_type) && ($material_type != '1') && $tax_type != '1') {
                    $pdf->Cell(10,7,'S.No',1,0,'C',1);
                    $pdf->Cell(75,7,'Products',1,0,'C',1);
                    $pdf->Cell(25,7,'Unit',1,0,'C',1);
                    $pdf->Cell(25,7,'Qty',1,0,'C',1);
                    $pdf->Cell(25,7,'Rate(in Rs)',1,0,'C',1);
                    $pdf->Cell(30,7,'Amount(in Rs)',1,1,'C',1);
                }

                $pdf->SetTextColor(0,0,0);
                $pdf->SetFont('Arial','',8);

                $y_axis=$pdf->GetY();
                $start_y = $pdf->GetY();
            }

            $quantity[$p] = trim($quantity[$p]);
            $product_names[$p] = trim($product_names[$p]);
            if(!empty($gsm_names)){
                $gsm_names[$p] = trim($gsm_names[$p]);
            }

            if(!empty($unit_names)){
                $unit_names[$p] = trim($unit_names[$p]);
            }
            if(!empty($reel_quantity[$p])){
                $reel_quantity[$p] = trim($reel_quantity[$p]);
            }
            $amt_y = ""; $gsm_y = ""; $qty_y = ""; $tax_y = ""; $rate_y = ""; $size_y = ""; $weight_y = ""; $product_y = ""; $reel_no_y = "";  
            $unit_y = "";
            
            $final_rate[$p] = trim($final_rate[$p]);
            $product_amount[$p] = trim($product_amount[$p]);

            $start_y = $pdf->GetY();
            $pdf->SetX(10);
            $pdf->Cell(10,6,$s_no,0,0,'C',0);
            $pdf->SetFont('Arial', '', 9);

            if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){
                $pdf->SetY($start_y);
                $pdf->SetX(20);
                $pdf->MultiCell(45,5,html_entity_decode($obj->encode_decode("decrypt",$product_names[$p])),0,'L',0);
                $product_y = $pdf->GetY() - $start_y;

                $pdf->SetY($start_y);
                $pdf->SetX(65);
                $pdf->MultiCell(15,6,$obj->encode_decode('decrypt',$gsm_names[$p]),0,'R');
                $gsm_y = $pdf->GetY() - $start_y;
                
                $pdf->SetY($start_y);
                $pdf->SetX(80);
                $reels[$p] = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$reels[$p],'reel_id');
                $reel_names[$p] = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$reels[$p],'reel_name');
                $pdf->MultiCell(15,6,$obj->encode_decode('decrypt',$reel_names[$p]),0,'R');
                $size_y = $pdf->GetY() - $start_y;

                $pdf->SetY($start_y);
                $pdf->SetX(155);
                $pdf->MultiCell(20,6,$obj->numberFormat($final_rate[$p],2),0,'R');
                $rate_y = $pdf->GetY() - $start_y ;
   
                $pdf->SetY($start_y);
                $pdf->SetX(175);
                $pdf->Cell(25,6,$obj->numberFormat($product_amount[$p],2),0,1,'R');
                $amt_y = $pdf->GetY() - $start_y;

                if(!empty($reel_quantity[$p])){
                    $pdf->SetY($start_y);
                    $pdf->SetX(135);
                    $pdf->MultiCell(20, 6, $reel_quantity[$p], 0, 'R');
                    $reel_qty_y = $pdf->GetY() - $start_y;
                }

                $total_weight = 0;
                
                if (!empty($quantity)) {
                    $reel_no = ''; $reel_weight = "";
                    $pdf->SetY($start_y);
                    for ($j = 0; $j < $overall_reels[$p]; $j++) {
                        $reel_count = 0;
                        $q_starty =$pdf->GetY();
                        $quatity_yaxis = $pdf->GetY();

                        if($pdf->GetY() >= 270){
                            $y = $pdf->GetY();
                            $pdf->SetY($reel_end);
                            
                            $pdf->SetX(10);
                            if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){
                                $pdf->Cell(10,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(45,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(15,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(15,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(25,277 - $reel_end,'',1,1,'C',0);
                            } 

                            $pdf->SetFont('Arial','B',9);

                            $next_page = $pdf->PageNo()+1;
                            $pdf->SetFont('Arial','I',7);
                            $pdf->SetY(-15);
                            $pdf->SetX(10);
                            $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

                            $pdf->AddPage();
                            $page_number += 1;
                            $total_pages[] = $page_number;
                            $last_count = $p+1;
                            $pdf->SetTitle('Purchase Entry');
                            $pdf->SetFont('Arial','B',10);
                            $file_name="Purchase Entry";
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
                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetX(10);
                            $pdf->Cell(0,1,'',0,1,'L',0);
                            $pdf->Cell(63,4,'Supplier : ',0,1,'L',0);
                            $pdf->Cell(0,1,'',0,1,'L',0);
                            $pdf->SetFont('Arial','B',10);
                            $pdf->SetX(12);
                            if(!empty($party_details)){
                                for($i=0;$i<count($party_details);$i++){
                                    if($party_details[$i]!="NULL" && $party_details[$i]!=""){
                                        $pdf->SetFont('Arial','',9);
                                        $pdf->SetX(15);
                                        if($i==0){
                                            $pdf->SetFont('Arial','B',9);
                                            $pdf->Cell(65,4,$party_details[$i],0,1,'L',0);
                                            $pdf->Cell(0,1,'',0,1,'L',0);
                                        } else{
                                            $party_details[$i] = trim($party_details[$i]);
                                            $pdf->MultiCell(65,4,$party_details[$i],0,'L',0);
                                            $pdf->Cell(0,1,'',0,1,'L',0);
                                        }
                                    }
                                }
                            }
                            


                            $bill_to_y1 = $pdf->GetY();

                            $pdf->SetY($bill_to_y);
                            $pdf->SetFont('Arial','B',10);
                            $pdf->Cell(0,2,'',0,1,'C',0);
                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetX(105);
                            $pdf->Cell(95,4,'Purchase Entry No.      : '.$purchase_entry_number,0,1,'L',0);
                            $pdf->Cell(0,2,'',0,1,'L',0);
                            $pdf->SetX(105);
                            $pdf->Cell(95,4,'Date                               : '.$purchase_bill_date,0,1,'L',0);

                            

                            $bill_to_y2 = $pdf->GetY();

                            $y_array = array($bill_to_y1,$bill_to_y2);

                            $max_bill_y = max($y_array);
                            $max_length = $max_bill_y - $bill_to_y;
                            if($max_length < 40){
                                $max_length = 40;
                            }

                            $pdf->SetY($bill_to_y);

                            $pdf->SetX(10);

                            $pdf->cell(95,($max_length),'',1,0,'L',0);

                            $pdf->SetX(105);
                            $pdf->Cell(95,($max_length),'',1,1,'L',0);



                            $header_height = $max_bill_y - 10;

                            if($header_height > 45){
                                $height -= ($header_height - 45);
                            }

                            $address_height = $max_bill_y - $bill_to_y;


                            $starting_y = $pdf->GetY();
                            $pdf->SetFont('Arial', 'B', 8);
                            $pdf->SetFillColor(101,114,122);
                            $pdf->SetTextColor(255,255,255);

                            $pdf->SetFont('Arial','B',8);
                            $pdf->SetX(10);

                            if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){
                                $pdf->Cell(10,7,'S.No',1,0,'C',1);
                                $pdf->Cell(45,7,'Products',1,0,'C',1);
                                $pdf->Cell(15,7,'GSM',1,0,'C',1);
                                $pdf->Cell(15,7,'Reel Size',1,0,'C',1);
                                $pdf->Cell(20,7,'Reel No',1,0,'C',1);
                                $pdf->Cell(20,7,'Weight',1,0,'C',1);
                                $pdf->Cell(20,7,'Total Weight',1,0,'C',1);
                                $pdf->Cell(20,7,'Reel Rate',1,0,'C',1);
                                $pdf->Cell(25,7,'Amount',1,1,'C',1);

                            }

                            $pdf->SetTextColor(0,0,0);
                            $pdf->SetFont('Arial','',8);

                            $q_starty=$pdf->GetY();
                            $start_y = $pdf->GetY();
                        }

                        // if (!empty($reelno)) {
                        //     if (isset($reelno[$index])) {
                        //         $reel_no .= $reelno[$index] . "\n";
                        //     }
                        // }
                        // if (!empty($reelweight)) {
                        //     if (isset($reelweight[$index])) {
                        //         $reel_weight .= $reelweight[$index] . "\n";
                        //     }
                        // }

                        $pdf->SetY($pdf->GetY());
                        $pdf->SetX(95);
                        $pdf->MultiCell(20, 6, $reelno[$index], 0, 'R'); 
                        $reel_no_y = $pdf->GetY();

                        $pdf->SetY($pdf->GetY()-6);
                        $pdf->SetX(115);
                        $pdf->MultiCell(20, 6, $reelweight[$index], 0, 'R');
                        $weight_y = $pdf->GetY();

                        $total_weight +=  $reelweight[$index];


                        $index++;
                        $reel_count = $j +1;
                        
                    }
                    $reel_end_y = $pdf->GetY();
                    $pdf->SetY($reel_end_y);

                    $pdf->SetFont('Arial', 'B', 8);
                    $pdf->SetX(10);
                    $pdf->Cell(105,6,$obj->encode_decode('decrypt',$reel_names[$p]).' -  No. of Reels : '.$reel_count,1,0,'R');
                    $pdf->SetX(115);
                    $pdf->Cell(20,6,$total_weight,1,0,'R');
                    $pdf->SetX(135);
                    $pdf->Cell(65,6,'',1,1,'R');

                    $reel_end = $pdf->GetY();

                }

            } elseif ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){
                $pdf->SetY($start_y);
                $pdf->SetX(20);
                $pdf->MultiCell(35,5,html_entity_decode($obj->encode_decode("decrypt",$product_names[$p])),0,'L',0);
                $product_y = $pdf->GetY() - $start_y;

                $pdf->SetY($start_y);
                $pdf->SetX(55);
                $pdf->MultiCell(15,6,$obj->encode_decode('decrypt',$gsm_names[$p]),0,'R');
                $gsm_y = $pdf->GetY() - $start_y;
                
                $pdf->SetY($start_y);
                $pdf->SetX(70);
                $reels[$p] = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$reels[$p],'reel_id');
                $reel_names[$p] = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$reels[$p],'reel_name');
                $pdf->MultiCell(15,6,$obj->encode_decode('decrypt',$reel_names[$p]),0,'R');
                $size_y = $pdf->GetY() - $start_y;

                if(!empty($reel_quantity[$p])){
                    $pdf->SetY($start_y);
                    $pdf->SetX(125);
                    $pdf->MultiCell(20, 6, $reel_quantity[$p], 0, 'R');
                    $reel_qty_y = $pdf->GetY() - $start_y;
                }

                $pdf->SetY($start_y);
                $pdf->SetX(145);
                $pdf->MultiCell(20,6,$obj->numberFormat($final_rate[$p],2),0,'R');
                $rate_y = $pdf->GetY() - $start_y;

                $pdf->SetY($start_y);
                $pdf->SetX(165);
                $pdf->MultiCell(10,6,$product_tax[$p],0,'R');
                $tax_y = $pdf->GetY() - $start_y;
   
                $pdf->SetY($start_y);
                $pdf->SetX(175);
                $pdf->Cell(25,6,$obj->numberFormat($product_amount[$p],2),0,1,'R');
                $amt_y = $pdf->GetY() - $start_y;

                $total_weight = 0;
                if (!empty($quantity)) {
                    $reel_no = ''; $reel_weight = "";
                    $pdf->SetY($start_y);
                    for ($j = 0; $j < $overall_reels[$p]; $j++) {
                        $reel_count = 0;
                        $q_starty =$pdf->GetY();
                        $quatity_yaxis = $pdf->GetY();
                        if($pdf->GetY() >= 270){
                            $y = $pdf->GetY();
                            $pdf->SetY($reel_end);
                            
                            $pdf->SetX(10);
                            if ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){

                                $pdf->Cell(10,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(35,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(15,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(15,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(10,277 - $reel_end,'',1,0,'C',0);
                                $pdf->Cell(25,277 - $reel_end,'',1,1,'C',0);
                            }

                            $pdf->SetFont('Arial','B',9);

                            $next_page = $pdf->PageNo()+1;
                            $pdf->SetFont('Arial','I',7);
                            $pdf->SetY(-15);
                            $pdf->SetX(10);
                            $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

                            $pdf->AddPage();
                            $page_number += 1;
                            $total_pages[] = $page_number;
                            $last_count = $p+1;
                            $pdf->SetTitle('Purchase Entry');
                            $pdf->SetFont('Arial','B',10);
                            $file_name="Purchase Entry";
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
                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetX(10);
                            $pdf->Cell(0,1,'',0,1,'L',0);
                            $pdf->Cell(63,4,'Supplier : ',0,1,'L',0);
                            $pdf->Cell(0,1,'',0,1,'L',0);
                            $pdf->SetFont('Arial','B',10);
                            $pdf->SetX(12);
                            if(!empty($party_details)){
                                for($i=0;$i<count($party_details);$i++){
                                    if($party_details[$i]!="NULL" && $party_details[$i]!=""){
                                        $pdf->SetFont('Arial','',9);
                                        $pdf->SetX(15);
                                        if($i==0){
                                            $pdf->SetFont('Arial','B',9);
                                            $pdf->Cell(65,4,$party_details[$i],0,1,'L',0);
                                            $pdf->Cell(0,1,'',0,1,'L',0);
                                        } else{
                                            $party_details[$i] = trim($party_details[$i]);
                                            $pdf->MultiCell(65,4,$party_details[$i],0,'L',0);
                                            $pdf->Cell(0,1,'',0,1,'L',0);
                                        }
                                    }
                                }
                            }
                            


                            $bill_to_y1 = $pdf->GetY();

                            $pdf->SetY($bill_to_y);
                            $pdf->SetFont('Arial','B',10);
                            $pdf->Cell(0,2,'',0,1,'C',0);
                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetX(105);
                            $pdf->Cell(95,4,'Purchase Entry No.      : '.$purchase_entry_number,0,1,'L',0);
                            $pdf->Cell(0,2,'',0,1,'L',0);
                            $pdf->SetX(105);
                            $pdf->Cell(95,4,'Date                               : '.$purchase_bill_date,0,1,'L',0);

                            

                            $bill_to_y2 = $pdf->GetY();

                            $y_array = array($bill_to_y1,$bill_to_y2);

                            $max_bill_y = max($y_array);
                            $max_length = $max_bill_y - $bill_to_y;
                            if($max_length < 40){
                                $max_length = 40;
                            }

                            $pdf->SetY($bill_to_y);

                            $pdf->SetX(10);

                            $pdf->cell(95,($max_length),'',1,0,'L',0);

                            $pdf->SetX(105);
                            $pdf->Cell(95,($max_length),'',1,1,'L',0);



                            $header_height = $max_bill_y - 10;

                            if($header_height > 45){
                                $height -= ($header_height - 45);
                            }

                            $address_height = $max_bill_y - $bill_to_y;


                            $starting_y = $pdf->GetY();
                            $pdf->SetFont('Arial', 'B', 8);
                            $pdf->SetFillColor(101,114,122);
                            $pdf->SetTextColor(255,255,255);

                            $pdf->SetFont('Arial','B',8);
                            $pdf->SetX(10);

                            if ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){
                               
                                     $pdf->Cell(10,7,'S.No',1,0,'C',1);
                                    $pdf->Cell(35,7,'Products',1,0,'C',1);
                                    $pdf->Cell(15,7,'GSM',1,0,'C',1);
                                    $pdf->Cell(15,7,'Reel Size',1,0,'C',1);
                                    $pdf->Cell(20,7,'Reel No',1,0,'C',1);
                                    $pdf->Cell(20,7,'Weight',1,0,'C',1);
                                    $pdf->Cell(20,7,'Total Weight',1,0,'C',1);
                                    $pdf->Cell(20,7,'Reel Rate',1,0,'C',1);
                                    $pdf->Cell(10,7,'Tax',1,0,'C',1);
                                    $pdf->Cell(25,7,'Amount',1,1,'C',1);
                            }

                            $pdf->SetTextColor(0,0,0);
                            $pdf->SetFont('Arial','',8);

                            $q_starty=$pdf->GetY();
                            $start_y = $pdf->GetY();
                        }

                        // if (!empty($reelno)) {
                        //     if (isset($reelno[$index])) {
                        //         $reel_no .= $reelno[$index] . "\n";
                        //     }
                        // }
                        // if (!empty($reelweight)) {
                        //     if (isset($reelweight[$index])) {
                        //         $reel_weight .= $reelweight[$index] . "\n";
                        //     }
                        // }

                        $pdf->SetY($pdf->GetY());
                        $pdf->SetX(85);
                        $pdf->MultiCell(20, 6, $reelno[$index], 0, 'R'); 
                        $reel_no_y = $pdf->GetY();

                        $pdf->SetY($pdf->GetY()-6);
                        $pdf->SetX(105);
                        $pdf->MultiCell(20, 6, $reelweight[$index], 0, 'R');
                        $weight_y = $pdf->GetY();

                        $total_weight +=  $reelweight[$index];

                        $index++;
                        $reel_count = $j +1;
                        
                    }

                    $reel_end_y = $pdf->GetY();
                    $pdf->SetY($reel_end_y);
                    $pdf->SetFont('Arial','B',8);
                    $pdf->SetX(10);
                    $pdf->Cell(95,6,$obj->encode_decode('decrypt',$reel_names[$p]).' -   No. of Reels : '.$reel_count,1,0,'R');
                    $pdf->SetX(105);
                    $pdf->Cell(20,6,$total_weight,1,0,'R');
                    $pdf->SetX(125);
                    $pdf->Cell(75,6,'',1,1,'R');

                    $reel_end = $pdf->GetY();
                }

            } elseif($tax_type == '1' && !empty($material_type) && ($material_type != '1')){
                $pdf->SetY($start_y);
                $pdf->SetX(20);
                $pdf->MultiCell(55,5,html_entity_decode($obj->encode_decode("decrypt",$product_names[$p])),0,'L',0);
                $product_y = $pdf->GetY();
                
                $pdf->SetY($start_y);
                $pdf->SetX(75);
                $pdf->MultiCell(25,6,html_entity_decode($obj->encode_decode("decrypt",$unit_names[$p])),0,'R');
                $unit_y = $pdf->GetY();

                $pdf->SetY($start_y);
                $pdf->SetX(100);
                $pdf->MultiCell(25,6,$obj->numberFormat($quantity[$p],2),0,'R');
                $qty_y = $pdf->GetY();

                $pdf->SetY($start_y);
                $pdf->SetX(125);
                $pdf->MultiCell(25,6,$obj->numberFormat($final_rate[$p],2),0,'R');
                $rate_y = $pdf->GetY();

                $pdf->SetY($start_y);
                $pdf->SetX(155);
                $pdf->Cell(15,6,$product_tax[$p],0,1,'R');
                $tax_y = $pdf->GetY();

                $pdf->SetY($start_y);
                $pdf->SetX(170);
                $pdf->Cell(30,6,$obj->numberFormat($product_amount[$p],2),0,1,'R');
                $amt_y = $pdf->GetY();

            } elseif(!empty($material_type) && ($material_type != '1') && $tax_type != '1') {
                $pdf->SetY($start_y);
                $pdf->SetX(20);
                $pdf->MultiCell(75,5,html_entity_decode($obj->encode_decode("decrypt",$product_names[$p])),0,'L',0);
                $product_y = $pdf->GetY();
                
                $pdf->SetY($start_y);
                $pdf->SetX(95);
                $pdf->MultiCell(25,6,html_entity_decode($obj->encode_decode("decrypt",$unit_names[$p])),0,'C');
                $unit_y = $pdf->GetY();

                $pdf->SetY($start_y);
                $pdf->SetX(120);
                $pdf->MultiCell(25,6,$obj->numberFormat($quantity[$p],2),0,'R');
                $qty_y = $pdf->GetY();

                $pdf->SetY($start_y);
                $pdf->SetX(145);
                $pdf->MultiCell(25,6,$obj->numberFormat($final_rate[$p],2),0,'R');
                $rate_y = $pdf->GetY();

                $pdf->SetY($start_y);
                $pdf->SetX(170);
                $pdf->Cell(30,6,$obj->numberFormat($product_amount[$p],2),0,1,'R');
                $amt_y = $pdf->GetY();
            }
            

            $max_y = max(array($product_y,$rate_y,$amt_y,$gsm_y,$size_y,$reel_no_y,$weight_y,$unit_y));
            $pdf->SetY($start_y);
            if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){

                $pdf->Cell(10,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(45,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(15,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(15,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(20,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(20,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(20,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(20,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(25,$max_y - $start_y,'',1,1,'C',0);
                $pdf->SetX(10);
                $pdf->Cell(120,6,'',0,1,'R');
            } elseif ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){

                $pdf->Cell(10,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(35,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(15,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(15,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(20,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(20,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(20,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(20,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(10,$max_y - $start_y,'',1,0,'C',0);
                $pdf->Cell(25,$max_y - $start_y,'',1,1,'C',0);
                $pdf->SetX(10);
                $pdf->Cell(120,6,'',0,1,'R');
            } elseif($tax_type == '1' && !empty($material_type) && ($material_type != '1')){
                $pdf->Cell(10,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(55,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(25,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(25,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(30,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(15,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(30,$max_y - $start_y,'',0,1,'C',0);
            } elseif(!empty($material_type) && ($material_type != '1') && $tax_type != '1') {
                $pdf->Cell(10,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(75,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(25,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(25,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(25,$max_y - $start_y,'',0,0,'C',0);
                $pdf->Cell(30,$max_y - $start_y,'',0,1,'C',0);
            }
            
            $s_no++;
            $middle_y = $pdf->GetY();
            $quantity_total += $quantity[$p];
        }
    }

    $end_y = $pdf->GetY();
    
    $last_page_count = $s_no - $last_count;
    if(($footer_height+$end_y) > 270){
        $pdf->SetY($y_axis);
        $pdf->SetX(10);
        if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){

            $pdf->Cell(10,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(45,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(15,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(15,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(25,277 - $y_axis,'',0,1,'C',0);
        } elseif ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){
                            
            $pdf->Cell(10,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(35,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(15,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(15,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(20,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(10,277 - $y_axis,'',0,0,'C',0);
            $pdf->Cell(25,277 - $y_axis,'',0,1,'C',0);
        } elseif($tax_type == '1' && !empty($material_type) && ($material_type != '1')){
            $pdf->Cell(10,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(55,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(30,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(15,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(30,277 - $y_axis,'',1,1,'C',0);
        } elseif(!empty($material_type) && ($material_type != '1') && $tax_type != '1') {
            $pdf->Cell(10,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(75,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
            $pdf->Cell(30,277 - $y_axis,'',1,1,'C',0);
        }

        $next_page = $pdf->PageNo()+1;
        $pdf->SetFont('Arial','I',7);
        $pdf->SetY(-15);
        $pdf->SetX(10);
        $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

        $pdf->AddPage();
        
        $pdf->SetTitle('Purchase Entry');
        $file_name="Purchase Entry";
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
        $pdf->SetFont('Arial','B',9);
        $pdf->SetX(10);
        $pdf->Cell(0,1,'',0,1,'L',0);
        $pdf->Cell(63,4,'Supplier : ',0,1,'L',0);
        $pdf->Cell(0,1,'',0,1,'L',0);
        $pdf->SetFont('Arial','B',10);
        $pdf->SetX(12);
        if(!empty($party_details)){
            for($i=0;$i<count($party_details);$i++){
                if($party_details[$i]!="NULL" && $party_details[$i]!=""){
                    $pdf->SetFont('Arial','',9);
                    $pdf->SetX(15);
                    if($i==0){
                        $pdf->SetFont('Arial','B',9);
                        $pdf->Cell(65,4,$party_details[$i],0,1,'L',0);
                        $pdf->Cell(0,1,'',0,1,'L',0);
                    } else{
                        $party_details[$i] = trim($party_details[$i]);
                        $pdf->MultiCell(65,4,$party_details[$i],0,'L',0);
                        $pdf->Cell(0,1,'',0,1,'L',0);
                    }
                }
            }
        }
        


        $bill_to_y1 = $pdf->GetY();

        $pdf->SetY($bill_to_y);
        $pdf->SetFont('Arial','B',10);
        $pdf->Cell(0,2,'',0,1,'C',0);
        $pdf->SetFont('Arial','B',9);
        $pdf->SetX(105);
        $pdf->Cell(95,4,'Purchase Entry No.      : '.$purchase_entry_number,0,1,'L',0);
        $pdf->Cell(0,2,'',0,1,'L',0);
        $pdf->SetX(105);
        $pdf->Cell(95,4,'Date                               : '.$purchase_bill_date,0,1,'L',0);

        

        $bill_to_y2 = $pdf->GetY();

        $y_array = array($bill_to_y1,$bill_to_y2);

        $max_bill_y = max($y_array);
        $max_length = $max_bill_y - $bill_to_y;
        if($max_length < 40){
            $max_length = 40;
        }

        $pdf->SetY($bill_to_y);

        $pdf->SetX(10);

        $pdf->cell(95,($max_length),'',1,0,'L',0);

        $pdf->SetX(105);
        $pdf->Cell(95,($max_length),'',1,1,'L',0);



        $header_height = $max_bill_y - 10;

        if($header_height > 45){
            $height -= ($header_height - 45);
        }

        $address_height = $max_bill_y - $bill_to_y;


        $starting_y = $pdf->GetY();
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetFillColor(101,114,122);
        $pdf->SetTextColor(255,255,255);

        $pdf->SetFont('Arial','B',8);
        $pdf->SetX(10);

        if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){
                $pdf->Cell(10,7,'S.No',1,0,'C',1);
                $pdf->Cell(45,7,'Products',1,0,'C',1);
                $pdf->Cell(15,7,'GSM',1,0,'C',1);
                $pdf->Cell(15,7,'Reel Size',1,0,'C',1);
                $pdf->Cell(20,7,'Reel No',1,0,'C',1);
                $pdf->Cell(20,7,'Weight',1,0,'C',1);
                $pdf->Cell(20,7,'Total Weight',1,0,'C',1);
                $pdf->Cell(20,7,'Reel Rate',1,0,'C',1);
                $pdf->Cell(25,7,'Amount',1,1,'C',1);
        } elseif ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){
                    $pdf->Cell(10,7,'S.No',1,0,'C',1);
                    $pdf->Cell(35,7,'Products',1,0,'C',1);
                    $pdf->Cell(15,7,'GSM',1,0,'C',1);
                    $pdf->Cell(15,7,'Reel Size',1,0,'C',1);
                    $pdf->Cell(20,7,'Reel No',1,0,'C',1);
                    $pdf->Cell(20,7,'Weight',1,0,'C',1);
                    $pdf->Cell(20,7,'Total Weight',1,0,'C',1);
                    $pdf->Cell(20,7,'Reel Rate',1,0,'C',1);
                    $pdf->Cell(10,7,'Tax',1,0,'C',1);
                    $pdf->Cell(25,7,'Amount',1,1,'C',1);

        } elseif($tax_type == '1' && !empty($material_type) && ($material_type != '1')){
            $pdf->Cell(10,7,'S.No',1,0,'C',1);
            $pdf->Cell(55,7,'Products',1,0,'C',1);
            $pdf->Cell(25,7,'Unit',1,0,'C',1);
            $pdf->Cell(25,7,'Qty',1,0,'C',1);
            $pdf->Cell(30,7,'Rate(in Rs)',1,0,'C',1);
            $pdf->Cell(15,7,'Tax',1,0,'C',1);
            $pdf->Cell(30,7,'Amount(in Rs)',1,1,'C',1);
        } elseif(!empty($material_type) && ($material_type != '1') && $tax_type != '1') {
            $pdf->Cell(10,7,'S.No',1,0,'C',1);
            $pdf->Cell(75,7,'Products',1,0,'C',1);
            $pdf->Cell(25,7,'Unit',1,0,'C',1);
            $pdf->Cell(25,7,'Qty',1,0,'C',1);
            $pdf->Cell(25,7,'Rate(in Rs)',1,0,'C',1);
            $pdf->Cell(30,7,'Amount(in Rs)',1,1,'C',1);
        }

        $pdf->SetTextColor(0,0,0);
        $pdf->SetFont('Arial','',8);

        $y_axis=$pdf->GetY();
    

        $content_height = 277 - $footer_height;

        $pdf->SetY($y_axis);
        $pdf->SetX(10);
        if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){
            // $pdf->Cell(10,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(50,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            $pdf->Cell(0,($content_height - $y_axis),'',1,1,'C',0);
        } elseif ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){
            // $pdf->Cell(10,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(45,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(10,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(0,($content_height - $y_axis),'',1,1,'C',0);
        } elseif($tax_type == '1' && !empty($material_type) && ($material_type != '1')){
            $pdf->Cell(10,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(55,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(30,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(15,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(30,($content_height - $y_axis),'',1,1,'C',0);
        } elseif(!empty($material_type) && ($material_type != '1') && $tax_type != '1') {
            $pdf->Cell(10,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(75,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(30,($content_height - $y_axis),'',1,1,'C',0);
        }
        $pdf->SetY($content_height);
        
    }else{
        $content_height = 277 - $footer_height;
        $pdf->SetY($y_axis);
        $pdf->SetX(10);
        if(!empty($material_type) && ($material_type == '1') && $tax_type != '1'){
            // $pdf->Cell(10,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(50,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',0,0,'C',0);
            $pdf->Cell(0,($content_height - $y_axis),'',1,1,'C',0);
            // $pdf->SetX(10);
            // $pdf->Cell(120,6,'',0,1,'R');
        } elseif ($tax_type == '1' && !empty($material_type) && ($material_type == '1')){
            // $pdf->Cell(10,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(45,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(20,($content_height - $y_axis),'',1,0,'C',0);
            // $pdf->Cell(10,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(0,($content_height - $y_axis),'',1,1,'C',0);
        } elseif($tax_type == '1' && !empty($material_type) && ($material_type != '1')){
            $pdf->Cell(10,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(55,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(30,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(15,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(30,($content_height - $y_axis),'',1,1,'C',0);
        } elseif(!empty($material_type) && ($material_type != '1') && $tax_type != '1') {
            $pdf->Cell(10,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(75,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(25,($content_height - $y_axis),'',1,0,'C',0);
            $pdf->Cell(30,($content_height - $y_axis),'',1,1,'C',0);
        }
    }
    
    if($material_type == '1'){
        $pdf->SetFont('Arial','B',9);
        $pdf->SetX(10);
        $pdf->Cell(110,5,'Total no of reel : '. count($reelno),0,0,'L',0);
        $pdf->SetX(120);
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(50,5,'Sub total',0,0,'R',0);
        $pdf->SetX(170);
        $pdf->Cell(30,5,$obj->numberFormat($sub_total,2),1,1,'R',0);
    } else {
        $pdf->SetFont('Arial','B',8);
        $pdf->SetX(10);
        $pdf->Cell(160,5,'Sub total',1,0,'R',0);
        $pdf->SetX(170);
        $pdf->Cell(30,5,$obj->numberFormat($sub_total,2),1,1,'R',0);
    }
    

    if(!empty($discount_value)) {
        $pdf->SetFont('Arial','B',8);
        $pdf->SetX(10);
        $pdf->Cell(160,5,$discount_name.' ('.$discount.')',1,0,'R',0);
        $pdf->SetX(170);
        $pdf->Cell(30,5,$obj->numberFormat($discount_value,2),1,1,'R',0);

        $pdf->SetFont('Arial','B',8);
        $pdf->SetX(10);
        $pdf->Cell(160,5,'Discounted Total',1,0,'R',0);
        $pdf->SetX(170);
        $pdf->Cell(30,5,$obj->numberFormat($discounted_total,2),1,1,'R',0);
    }
    
    if(!empty($charges_value)) {
        $pdf->SetX(10);
        $pdf->Cell(160,5,$charges_id.' ('.$charges_value.')',1,0,'R',0);
        $pdf->SetX(170);
        $pdf->Cell(30,5,$obj->numberFormat($charges_total,2),1,1,'R',0);
    }

    $tax_value = ""; $overall_tax_value = "";
    
    
    if($gst_option == 1){
        if($company_state == $party_state){
            if(!empty($overall_tax)){
                $tax_value = str_replace('%','',$overall_tax);
                $overall_tax_value = $tax_value/2;
                $overall_tax_value = ' ('.$overall_tax_value.'%)';
            }
            $pdf->SetX(10); 
            $pdf->Cell(160,5,'CGST'. $overall_tax_value,1,0,'R',0);
            $pdf->SetX(170);
            $pdf->Cell(30,5,$obj->numberFormat($cgst_value,2),1,1,'R',0);

            $pdf->SetX(10);
            $pdf->Cell(160,5,'SGST'. $overall_tax_value,1,0,'R',0);
            $pdf->SetX(170);
            $pdf->Cell(30,5,$obj->numberFormat($sgst_value,2),1,1,'R',0);
        }
        else{
            if(!empty($overall_tax)){
                $tax_value = str_replace('%','',$overall_tax);
                $overall_tax_value = ' ('.$overall_tax_value.'%)';
            }
            $pdf->SetX(10);
            $pdf->Cell(160,5,'IGST'. $overall_tax_value,1,0,'R',0);
            $pdf->SetX(170);
            $pdf->Cell(30,5,$obj->numberFormat($igst_value,2),1,1,'R',0);
        }
    }

    if(!empty($round_off_value)){
        if(!empty($round_off_type)){
            if($round_off_type == '1'){
                $round_off_value = '+ '.$obj->numberFormat($round_off_value,2);
            } elseif($round_off_type == '2'){
                $round_off_value = '- '.$obj->numberFormat($round_off_value,2);
            } else {
                $round_off_value = $obj->numberFormat($round_off_value,2);   
            }
        }
        $pdf->SetX(10);
        $pdf->Cell(160,5,'Round Off',1,0,'R',0);
        $pdf->SetX(170);
        $pdf->Cell(30,5,$round_off_value,1,1,'R',0);
    }

    if(!empty($total_amount)){
        $pdf->SetX(10);
        $pdf->Cell(160,5,'Bill Total',1,0,'R',0);
        $pdf->SetX(170);
        $pdf->Cell(30,5,$obj->numberFormat($total_amount,2),1,1,'R',0);

        $pdf->SetFont('Arial','',8);
        $pdf->SetX(10);
        $pdf->Cell(40,5,'Amount Chargeable (in words) :',0,0,'L',0);
        $pdf->SetX(10);
        $pdf->Cell(0,5,'E. & O.E',0,1,'R',0);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetX(10);
        $pdf->Cell(190,5,getIndianCurrency($total_amount).' Only',0,1,'L',0);
    }
    $line_y = $pdf->GetY();

    $pdf->Line(10,$line_y,200,$line_y);

    $pdf->SetFont('Arial','BU',8);
    $pdf->SetX(10);
    $pdf->Cell(90,5,'Declaration',0,0,'L',0);
    $pdf->SetFont('Arial','B',8);
    $pdf->SetX(130);
    $pdf->MultiCell(60,5,$company_name,0,'R',0);
    $pdf->SetFont('Arial','',9);
    $pdf->SetX(10);
    $pdf->MultiCell(90,5,'We declare that this bill shows the actual price of the goods described and that all particulars are true and correct ',0,'L',0);
   
    $pdf->SetX(150);
    $pdf->Cell(90,3,'Authorised Signatory',0,1,'L',0);
    $pdf->SetFont('Arial','I',7);
    $pdf->SetY(-15);
    $pdf->SetX(10);
    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
    $pdf->SetFont('Arial','',7);
    $pdf->SetY(10);
    $pdf->SetX(10);
    $pdf->Cell(190,266,'',1,0,'C');
    $pdf->SetY(276);
    $pdf->Cell(190,5,'***This is a Computer Generated bill. Hence Digital Signature is not required.***',0,1,'C',0);
  

    $pdf->OutPut('I',$purchase_entry_number);

?>