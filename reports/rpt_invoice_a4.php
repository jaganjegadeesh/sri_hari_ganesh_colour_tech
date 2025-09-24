<?php

    include("../include_user_check_and_files.php");
    include("../include/number2words.php");

    $view_invoice_id = "";
    if(isset($_REQUEST['view_invoice_id'])) {
        $view_invoice_id = $_REQUEST['view_invoice_id'];
    }
    else {
        header("Location: ../invoice.php");
        exit;
    }


    $rpt_type = ""; $copies = array();
    if(isset($_REQUEST['rpt_type'])){
        $rpt_type = $_REQUEST['rpt_type'];
    }
    $display="";
    if($rpt_type == "all") {
        $copies = array('Original', 'Duplicate', 'Triplicate');
    } else {
        if($rpt_type == "1"){
            $display = "Original";
        }else if($rpt_type == "2"){
            $display= "Duplicate";
        }else if($rpt_type == "3"){
            $display="Triplicate";
        }
        $copies[] = $display;

    }

    if(empty($rpt_type)){
        $display = "Original";
        $copies[] = $display;
    }

    $current_date = date('Y-m-d');
    $invoice_date = date('Y-m-d'); $bank_id = ""; $party_id = ""; $taxcheck = ""; $product_ids = array(); $product_names = array(); $unit_ids = array(); $unit_names = array(); $quantity = array(); $old_quantity = array(); $rate = array(); $product_tax = array(); $final_rate = array(); $amount = array(); $other_charges_id = array();$charges_type = array(); $other_charges_value = array(); $bill_total = ""; $party_state = ""; $company_state = ""; $party_details = array(); $tax_value1 = "";
    $tax_type = $taxcheck = $discount = ""; $total_tax_value = 0; $final_rate = array();
    $tax_value = array(); $tax_option = ''; $transport = ''; $address = ''; $payment_mode = ''; $bank_id = ''; $sameaddress = '';
    $godown_id = array(); $godown_type = ''; $single_godown = ''; $cancelled = ""; $deleted = ""; $invoice_number = ""; $sub_total = 0;
    $discount_amount = 0; $charges_amount = 0; $charges = ""; $discount = ""; $discounted_total = 0; $cgst_value = 0; $sgst_value = 0; $igst_value = 0; $bill_total = 0; $grand_product_amount = 0;

    $total_cases = 0;
    if(!empty($view_invoice_id)) {
        $invoice_list = array();
        $invoice_list = $obj->getAllRecords($GLOBALS['invoice_table'], 'invoice_id', $view_invoice_id);
        if(!empty($invoice_list)) {
            foreach($invoice_list as $data) {
                if(!empty($data['invoice_date'])) {
                    $invoice_date = $data['invoice_date'];
                    $invoice_date = date('d-m-Y', strtotime($data['invoice_date']));
                }
                if(!empty($data['tax'])) {
                    $taxcheck = $data['tax'];
                }
                if(!empty($data['tax_option'])) {
                    $tax_option = $data['tax_option'];
                }
                if(!empty($data['tax_type'])) {
                    $tax_type = $data['tax_type'];
                }
                if($tax_type == "2"){
                    if(!empty($data['product_tax']) && $data['product_tax'] != $GLOBALS['null_value']) {
                        $tax_value = explode(",", $data['product_tax']);
                    }
                }
                else {
                    if(!empty($data['tax_value']) && $data['tax_value'] != $GLOBALS['null_value']) {
                        $tax_value1 = $data['tax_value'];
                    }
                }
                if(!empty($data['party_state'])) {
                    $party_state = $data['party_state'];
                    $party_state = $obj->encode_decode('decrypt',$party_state);
                }
                if(!empty($data['party_id'])) {
                    $party_id = $data['party_id'];
                }
                if(!empty($data['party_details']) && $data['party_details'] != $GLOBALS['null_value']) {
                    $party_details =$obj->encode_decode('decrypt',$data['party_details']);
                    $party_details = explode("$$$", $party_details);
                }
                if(!empty($data['discount']) && $data['discount'] != $GLOBALS['null_value']) {
                    $discount = $data['discount'];
                }
                if(!empty($data['charges']) && $data['charges'] != $GLOBALS['null_value']) {
                    $charges = $data['charges'];
                }
                if(!empty($data['discount_amount']) && $data['discount_amount'] != $GLOBALS['null_value']) {
                    $discount_amount = $data['discount_amount'];
                }
                if(!empty($data['charges_amount']) && $data['charges_amount'] != $GLOBALS['null_value']) {
                    $charges_amount = $data['charges_amount'];
                }
                if(!empty($data['payment_mode_id']) && $data['payment_mode_id'] != $GLOBALS['null_value']) {
                    $payment_mode = $data['payment_mode_id'];
                }
                if(!empty($data['bank_id']) && $data['bank_id'] != $GLOBALS['null_value']) {
                    $bank_id = $data['bank_id'];
                }
                if(!empty($data['same_address']) && $data['same_address'] != $GLOBALS['null_value']) {
                    $same_address = $data['same_address'];
                }
                if(!empty($data['transport']) && $data['transport'] != $GLOBALS['null_value']) {
                    $transport = $obj->encode_decode('decrypt', $data['transport']);
                }
                if(!empty($data['address']) && $data['address'] != $GLOBALS['null_value']) {
                    $address = $obj->encode_decode('decrypt', $data['address']);
                }
                if(!empty($data['godown_type']) && $data['godown_type'] != $GLOBALS['null_value']) {
                    $godown_type = $data['godown_type'];
                }
                if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                    $godown_id = $data['godown_id'];
                    $godown_id = explode(",", $godown_id);
                    // $godown_id = array_reverse($godown_id);
                }  
                if(!empty($data['godown_name'])) {
                    $godown_name = $data['godown_name'];
                    $godown_name = explode(",", $godown_name);
                    // $godown_name = array_reverse($godown_name);
                }
                if(!empty($data['brand_id'])) {
                    $brand_ids = $data['brand_id'];
                    $brand_ids = explode(",", $brand_ids);
                    // $brand_ids = array_reverse($brand_ids);
                }
                if(!empty($data['brand_name'])) {
                    $brand_names = $data['brand_name'];
                    $brand_names = explode(",", $brand_names);
                    // $brand_names = array_reverse($brand_names);
                }
                if(!empty($data['product_id'])) {
                    $product_ids = $data['product_id'];
                    $product_ids = explode(",", $product_ids);
                    // $product_ids = array_reverse($product_ids);
                }
                if(!empty($data['product_name'])) {
                    $product_names = $data['product_name'];
                    $product_names = explode(",", $product_names);
                    // $product_names = array_reverse($product_names);
                }
                if(!empty($data['unit_id'])) {
                    $unit_ids = $data['unit_id'];
                    $unit_ids = explode(",", $unit_ids);
                    // $unit_ids = array_reverse($unit_ids);
                }
                if(!empty($data['unit_name'])) {
                    $unit_names = $data['unit_name'];
                    $unit_names = explode(",", $unit_names);
                    // $unit_names = array_reverse($unit_names);
                }
                if(!empty($data['quantity'])) {
                    $quantity = $data['quantity'];
                    $quantity = explode(",", $quantity);
                    // $quantity = array_reverse($quantity);
                }
                if(!empty($data['rate'])) {
                    $rate = $data['rate'];
                    $rate = explode(",", $rate);
                    // $rate = array_reverse($rate);
                }    
                if(!empty($data['product_tax'])) {
                    $product_tax = $data['product_tax'];
                    $product_tax = explode(",", $product_tax);
                    // $product_tax = array_reverse($product_tax);
                }     
                if(!empty($data['final_rate'])) {
                    $final_rate = $data['final_rate'];
                    $final_rate = explode(",", $final_rate);
                    // $final_rate = array_reverse($final_rate);
                }      

                if($tax_option == '1'){
                    $rate_values = $rate;
                } elseif($tax_option == '2'){
                    $rate_values = $final_rate;
                }
                    
                if(!empty($data['amount'])) {
                    $amount = $data['amount'];
                    $amount = explode(",", $amount);
                    // $amount = array_reverse($amount);
                }
                if(!empty($data['cancelled']) && $data['cancelled'] != $GLOBALS['null_value']) {
                    $cancelled = $data['cancelled'];
                }
                if(!empty($data['deleted']) && $data['deleted'] != $GLOBALS['null_value']) {
                    $deleted = $data['deleted'];
                }
                if(!empty($data['invoice_number']) && $data['invoice_number'] != $GLOBALS['null_value']) {
                    $invoice_number  = $data['invoice_number'];
                }

                if(!empty($data['tax_amount']) && $data['tax_amount'] != $GLOBALS['null_value']) {
                    $total_tax_value  = $data['tax_amount'];
                }

                if(!empty($data['sub_total']) && $data['sub_total'] != $GLOBALS['null_value']) {
                    $sub_total = $data['sub_total'];
                }

                if(!empty($data['cgst']) && $data['cgst'] != $GLOBALS['null_value']) {
                    $cgst_value =  $data['cgst'];
                }

                if(!empty($data['sgst']) && $data['sgst'] != $GLOBALS['null_value']) {
                    $sgst_value =  $data['sgst'];
                }

                if(!empty($data['igst']) && $data['igst'] != $GLOBALS['null_value']) {
                    $igst_value =  $data['igst'];
                }

                if(!empty($data['grand_total']) && $data['grand_total'] != $GLOBALS['null_value']) {
                    $bill_total = $data['grand_total'];
                }


            }

        }
    }


    $company_state = $obj->getTableColumnValue($GLOBALS['company_table'], 'company_id', $GLOBALS['bill_company_id'], 'state');
    $company_state = $obj->encode_decode('decrypt',$company_state);

    $company_name = $obj->getTableColumnValue($GLOBALS['company_table'], 'company_id', $GLOBALS['bill_company_id'], 'name');
    $company_name = $obj->encode_decode('decrypt',$company_name);
    $company_name = html_entity_decode($company_name);

    

    if(!empty($bank_id)){
        $bank_list = $obj->getTableRecords($GLOBALS['bank_table'],'bank_id',$bank_id);
        if(!empty($bank_list)){
            foreach($bank_list as $bank){
                if(!empty($bank['account_name']) && $bank['account_name'] != $GLOBALS['null_value']){
                    $account_name = $obj->encode_decode('decrypt',$bank['account_name']);
                }
                if(!empty($bank['bank_name']) && $bank['bank_name'] != $GLOBALS['null_value']){
                    $bank_name = $obj->encode_decode('decrypt',$bank['bank_name']);
                }
                if(!empty($bank['account_number']) && $bank['account_number'] != $GLOBALS['null_value']){
                    $account_number = $obj->encode_decode('decrypt',$bank['account_number']);
                }
                if(!empty($bank['ifsc_code']) && $bank['ifsc_code'] != $GLOBALS['null_value']){
                    $ifsc_code = $obj->encode_decode('decrypt',$bank['ifsc_code']);
                }
            }
        }
    }


    function combineAndSumUp ($myArray) {
		$finalArray = Array ();
        foreach ($myArray as $nkey => $nvalue) {
			$has = false;
			$fk = false;
			foreach ($finalArray as $fkey => $fvalue) {
				if (($fvalue['product_tax'] == $nvalue['product_tax'])) {
					$has = true;
					$fk = $fkey;
					break;
				}
			}
			if ( $has === false ) {
				$finalArray[] = $nvalue;
			} else {
				$finalArray[$fk]['product_amount'] += $nvalue['product_amount'];
                $finalArray[$fk]['product_quantity'] += $nvalue['product_quantity'];
			}
		}
		return $finalArray;
	}

    require_once('../fpdf/AlphaPDF.php');
    $pdf = new AlphaPDF('P','mm','A4');
	$pdf->AliasNbPages(); 
    if(!empty($copies)) {
        for($x = 0; $x < count($copies); $x++) {
            if(!empty($copies[$x])) {
                $display = $copies[$x];
                $pdf->AddPage();
                $pdf->SetAutoPageBreak(false);
                $pdf->SetTitle('Tax Invoice');
                $pdf->SetFont('Arial','BI',10);
                $pdf->SetY(5);
                $pdf->Cell(0,5,$display,0,0,'R',0);
                $pdf->SetFont('Arial','BI',10);


                $height = 0;
                $display='';
                $y2 = $pdf->GetY();
                $y = $pdf->GetY();
                $file_name="Tax Invoice";
                include("rpt_header.php");
                if($cancelled == '0' && $deleted == '0'){
                    include("rpt_watermark.php");
                }

                if($cancelled == '1' && $deleted == '1') {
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
                $pdf->Cell(63,4,'Buyer : ',0,1,'L',0);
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
                                $pdf->Cell(60,4,$party_details[$i],0,1,'L',0);
                                $pdf->Cell(0,1,'',0,1,'L',0);
                            } else{
                                $party_details[$i] = trim($party_details[$i]);
                                $pdf->MultiCell(60,4,$party_details[$i],0,'L',0);
                                $pdf->Cell(0,1,'',0,1,'L',0);
                            }
                        }
                    }
                }

                $bill_to_y1 = $pdf->GetY();

                $pdf->SetY($bill_to_y);
                $pdf->SetFont('Arial','B',9);
                $pdf->SetX(73);
                $pdf->Cell(0,1,'',0,1,'L',0);
                $pdf->SetX(73);
                $pdf->Cell(63,4,'Delivery Address',0,1,'L',0);
                $pdf->Cell(0,1,'',0,1,'L',0);
                if(!empty($address)){
                    $pdf->SetFont('Arial','',8);
                    $pdf->SetX(75);
                    $pdf->MultiCell(61,4,html_entity_decode($address,ENT_QUOTES),0,'L');
                }
                $delivery_y = $pdf->GetY();

                $pdf->SetY($bill_to_y);
                $pdf->SetFont('Arial','B',10);
                
                $pdf->Cell(0,2,'',0,1,'C',0);

                $pdf->SetFont('Arial','B',9);
                $pdf->SetX(136);
                $pdf->Cell(64,4,'Invoice No.      : '.$invoice_number,0,1,'L',0);
                $pdf->Cell(0,2,'',0,1,'L',0);
                $pdf->SetX(136);
                $pdf->Cell(64,4,'Date               : '.$invoice_date,0,1,'L',0);
                $pdf->Cell(0,2,'',0,1,'L',0); 
                if(!empty($transport)){
                    $pdf->SetX(136);
                    $pdf->Cell(24,4,'Transport        : ',0,0,'L',0);
                    $pdf->SetX(160);
                    $pdf->MultiCell(40,4,$transport,0,'L');
                    $pdf->Cell(0,2,'',0,1,'L',0);
                }
                
                $bill_to_y2 = $pdf->GetY();
                $y_array = array($bill_to_y1,$bill_to_y2,$delivery_y);
                $max_bill_y = max($y_array);

                
                $max_length = $max_bill_y - $bill_to_y;
                if($max_length < 40){
                    $max_length = 40;
                }
                $pdf->SetY($bill_to_y);
                $pdf->SetX(10);
                $pdf->Cell(63,($max_length),'',1,0,'L',0);
                $pdf->SetX(73);
                $pdf->Cell(63,($max_length),'',1,0,'L',0);
                $pdf->SetX(136);
                $pdf->Cell(64,($max_length),'',1,1,'L',0);

                $header_height = $max_bill_y - 10;
                if($header_height > 45){
                    $height -= ($header_height - 45);
                }
                $address_height = $max_bill_y - $bill_to_y;

                $starting_y = $pdf->GetY();
                $pdf->SetFillColor(101,114,122);
                $pdf->SetTextColor(255,255,255);
                $pdf->SetFont('Arial','B',8);
                $pdf->SetX(10);
                if($tax_type == '1'){
                    $pdf->Cell(10,8,'S.No',1,0,'C',1);
                    $pdf->Cell(25,8,'Brand',1,0,'C',1);
                    $pdf->Cell(55,8,'Products',1,0,'C',1);
                    $pdf->Cell(25,8,'Unit',1,0,'C',1);
                    $pdf->Cell(20,8,'Qty',1,0,'C',1);
                    $pdf->Cell(25,8,'Rate(in Rs)',1,0,'C',1);
                    $pdf->Cell(30,8,'Amount(in Rs)',1,1,'C',1);
                } else {
                    $pdf->Cell(10,8,'S.No',1,0,'C',1);
                    $pdf->Cell(20,8,'Brand',1,0,'C',1);
                    $pdf->Cell(50,8,'Products',1,0,'C',1);
                    $pdf->Cell(20,8,'Unit',1,0,'C',1);
                    $pdf->Cell(20,8,'Qty',1,0,'C',1);
                    $pdf->Cell(25,8,'Rate(in Rs)',1,0,'C',1);
                    $pdf->Cell(15,8,'Tax',1,0,'C',1);
                    $pdf->Cell(30,8,'Amount(in Rs)',1,1,'C',1);
                }
                
                $pdf->SetTextColor(0,0,0);
                $pdf->SetFont('Arial','',8);

                $y_axis=$pdf->GetY();
                $s_no = 1;$net_amount = 0;
                $tot_subtotal = 0; $tax_plus_value1 = 0; $tax_plus_value2 = 0; $tot_cgst = 0; $tot_sgst = 0; $tot_igst = 0;
                $footer_height=0;
                if($tax_type == '2'){
                    $footer_height += 95;
                } else {
                    $footer_height += 40;
                }
                if(!empty($discount_values)){
                    $height -= 10;
                    $footer_height += 10;
                }
                if(!empty($charges_values)){
                    $height -= 5;
                    $footer_height += 5;
                }
                
                if($company_state == $party_state){
                    $height -= 15;
                    $footer_height += 15;
                }
                else{
                    $height -= 10;
                    $footer_height += 10;
                }
                
                if(!empty($round_off)){
                    $height -= 5;
                    $footer_height += 5;
                }

                $total_pages = array(1);
                $page_number = 1;
                $last_count = 0;$quantity_total=0;


                if(!empty($view_invoice_id) && !empty($product_ids)) { 
                    for($p = 0; $p < count($product_ids); $p++) {

                        if($pdf->GetY() >= 270){
                            $y = $pdf->GetY();
                            $pdf->SetY($y_axis);
                            $pdf->SetX(10);
                            if($tax_type == '1'){
                                $pdf->Cell(10,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(55,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(30,277 - $y_axis,'',1,1,'C',0);
                            } else {
                                $pdf->Cell(10,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(50,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(20,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(15,277 - $y_axis,'',1,0,'C',0);
                                $pdf->Cell(30,277 - $y_axis,'',1,1,'C',0);
                            }

                            $pdf->SetFont('Arial','B',9);

                            $next_page = $pdf->PageNo()+1;

                            $pdf->SetFont('Arial','I',7);
                            $pdf->SetY(-13);
                            $pdf->SetX(10);
                            $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                    
                            $pdf->AddPage();
                            $page_number += 1;
                            $total_pages[] = $page_number;
                            $last_count = $p+1;
                            $pdf->SetTitle('Tax Invoice');
                            $file_name="Tax Invoice";
                            include("rpt_header.php");
                            if($cancelled == '0' && $deleted == '0'){
                                include("rpt_watermark.php");
                            }

                            if($cancelled == '1' && $deleted == '1') {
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
                            $pdf->Cell(63,4,'Buyer : ',0,1,'L',0);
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
                                            $pdf->Cell(60,4,$party_details[$i],0,1,'L',0);
                                            $pdf->Cell(0,1,'',0,1,'L',0);
                                        } else{
                                            $party_details[$i] = trim($party_details[$i]);
                                            $pdf->MultiCell(60,4,$party_details[$i],0,'L',0);
                                            $pdf->Cell(0,1,'',0,1,'L',0);
                                        }
                                    }
                                }
                            }

                            $bill_to_y1 = $pdf->GetY();

                            $pdf->SetY($bill_to_y);
                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetX(73);
                            $pdf->Cell(0,1,'',0,1,'L',0);
                            $pdf->SetX(73);
                            $pdf->Cell(63,4,'Delivery Address',0,1,'L',0);
                            $pdf->Cell(0,1,'',0,1,'L',0);
                            if(!empty($address)){
                                $pdf->SetFont('Arial','',8);
                                $pdf->SetX(75);
                                $pdf->MultiCell(61,4,html_entity_decode($address,ENT_QUOTES),0,'L');
                            }
                            $delivery_y = $pdf->GetY();

                            $pdf->SetY($bill_to_y);
                            $pdf->SetFont('Arial','B',10);
                            
                            $pdf->Cell(0,2,'',0,1,'C',0);

                            $pdf->SetFont('Arial','B',9);
                            $pdf->SetX(136);
                            $pdf->Cell(64,4,'Invoice No.      : '.$invoice_number,0,1,'L',0);
                            $pdf->Cell(0,2,'',0,1,'L',0);
                            $pdf->SetX(136);
                            $pdf->Cell(64,4,'Date               : '.$invoice_date,0,1,'L',0);
                            $pdf->Cell(0,2,'',0,1,'L',0); 
                            if(!empty($transport)){
                                $pdf->SetX(136);
                                $pdf->Cell(24,4,'Transport        : ',0,0,'L',0);
                                $pdf->SetX(160);
                                $pdf->MultiCell(40,4,$transport,0,'L');
                                $pdf->Cell(0,2,'',0,1,'L',0);
                            }
                            
                            $bill_to_y2 = $pdf->GetY();
                            $y_array = array($bill_to_y1,$bill_to_y2,$delivery_y);
                            $max_bill_y = max($y_array);

                            
                            $max_length = $max_bill_y - $bill_to_y;
                            if($max_length < 40){
                                $max_length = 40;
                            }
                            $pdf->SetY($bill_to_y);
                            $pdf->SetX(10);
                            $pdf->Cell(63,($max_length),'',1,0,'L',0);
                            $pdf->SetX(73);
                            $pdf->Cell(63,($max_length),'',1,0,'L',0);
                            $pdf->SetX(136);
                            $pdf->Cell(64,($max_length),'',1,1,'L',0);

                            $header_height = $max_bill_y - 10;
                            if($header_height > 45){
                                $height -= ($header_height - 45);
                            }
                            $address_height = $max_bill_y - $bill_to_y;

                            $starting_y = $pdf->GetY();
                            $pdf->SetFillColor(101,114,122);
                            $pdf->SetTextColor(255,255,255);
                            $pdf->SetFont('Arial','B',8);
                            $pdf->SetX(10);
                            if($tax_type == '1'){
                                $pdf->Cell(10,8,'S.No',1,0,'C',1);
                                $pdf->Cell(25,8,'Brand',1,0,'C',1);
                                $pdf->Cell(55,8,'Products',1,0,'C',1);
                                $pdf->Cell(25,8,'Unit',1,0,'C',1);
                                $pdf->Cell(20,8,'Qty',1,0,'C',1);
                                $pdf->Cell(25,8,'Rate(in Rs)',1,0,'C',1);
                                $pdf->Cell(30,8,'Amount(in Rs)',1,1,'C',1);
                            } else {
                                $pdf->Cell(10,8,'S.No',1,0,'C',1);
                                $pdf->Cell(20,8,'Brand',1,0,'C',1);
                                $pdf->Cell(50,8,'Products',1,0,'C',1);
                                $pdf->Cell(20,8,'Unit',1,0,'C',1);
                                $pdf->Cell(20,8,'Qty',1,0,'C',1);
                                $pdf->Cell(25,8,'Rate(in Rs)',1,0,'C',1);
                                $pdf->Cell(15,8,'Tax',1,0,'C',1);
                                $pdf->Cell(30,8,'Amount(in Rs)',1,1,'C',1);
                            }
                            
                            $pdf->SetTextColor(0,0,0);
                            $pdf->SetFont('Arial','',8);

                            $y_axis=$pdf->GetY();
                        }
                        $quantity[$p] = trim($quantity[$p]);
                        $product_names[$p] = trim($product_names[$p]);
                        $rate_values[$p] = trim($rate_values[$p]);
                        $unit_names[$p] = trim($unit_names[$p]);
                        $amount[$p] = trim($amount[$p]);

                        $brand_y = ""; $tax_y = ""; $product_y = ""; $unit_y = ""; $qty_y = ""; $amt_y = "";

                        

                        $y = $pdf->GetY();
                        $pdf->SetX(10);
                        $pdf->Cell(10,6,$s_no,0,0,'L',0);

                        if($tax_type == '1'){
                            $pdf->SetFont('Arial', '', 9);

                            $pdf->SetY($y);
                            $pdf->SetX(20);
                            $pdf->MultiCell(25,6,html_entity_decode($obj->encode_decode("decrypt",$brand_names[$p])),0,'L');
                            $brand_y = $pdf->GetY();


                            $pdf->SetY($y);
                            $gsm_value = ""; $reel_value = "";
                            $gsm_value = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$p],'gsm_name');
                            $gsm_value = $obj->encode_decode('decrypt',$gsm_value);
                            $reel_value = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$p],'reel_name');
                            $reel_value = $obj->encode_decode('decrypt',$reel_value);
                            $pdf->SetX(45);
                            $pdf->MultiCell(55,6,html_entity_decode($obj->encode_decode("decrypt",$product_names[$p])). ' ('.$gsm_value.' * '. $reel_value.')',0,'L');
                            
                            
                            $product_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(100);
                            $pdf->MultiCell(25,6,html_entity_decode($obj->encode_decode("decrypt",$unit_names[$p])),0,'C');
                            $unit_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(125);
                            $pdf->MultiCell(20,6,$quantity[$p],0,'R');
                            $qty_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(145);
                            $pdf->MultiCell(25,6,$obj->numberFormat($rate_values[$p],2),0,'R');
                            $rate_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(170);
                            $pdf->Cell(30,6,$obj->numberFormat($amount[$p],2),0,1,'R');
                            $amt_y = $pdf->GetY();

                        } else {
                            $pdf->SetFont('Arial', '', 9);

                            $pdf->SetY($y);
                            $pdf->SetX(20);
                            $pdf->MultiCell(20,6,html_entity_decode($obj->encode_decode("decrypt",$brand_names[$p])),0,'L');
                            $brand_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(40);
                            $gsm_value = ""; $reel_value = "";
                            $gsm_value = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$p],'gsm_name');
                            $gsm_value = $obj->encode_decode('decrypt',$gsm_value);

                            $reel_value = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$p],'reel_name');
                            $reel_value = $obj->encode_decode('decrypt',$reel_value);
                            $pdf->MultiCell(50,6,html_entity_decode($obj->encode_decode("decrypt",$product_names[$p])). ' ('.$gsm_value.' * '. $reel_value.')',0,'L');
                            $product_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(90);
                            $pdf->MultiCell(20,6,html_entity_decode($obj->encode_decode("decrypt",$unit_names[$p])),0,'C');
                            $unit_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(110);
                            $pdf->MultiCell(20,6,$quantity[$p],0,'R');
                            $qty_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(130);
                            $pdf->MultiCell(25,6,$obj->numberFormat($rate_values[$p],2),0,'R');
                            $rate_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(155);
                            $pdf->MultiCell(15,6,$product_tax[$p],0,'C');
                            $tax_y = $pdf->GetY();

                            $pdf->SetY($y);
                            $pdf->SetX(170);
                            $pdf->Cell(30,6,$obj->numberFormat($amount[$p],2),0,1,'R');
                            $amt_y = $pdf->GetY();
                        }

                        $max_y = max(array($product_y,$rate_y,$amt_y,$qty_y,$tax_y));

                        $pdf->SetY($max_y);
                        $s_no++;
                        $middle_y = $pdf->GetY();
                        $quantity_total += $quantity[$p];

                        

                        if(!empty($tax_value[$p])){
                            $tax_value[$p] = str_replace("%", '', $tax_value[$p]);
                        } elseif(!empty($tax_value1)){
                            $tax_value[$p] = $tax_value1;
                        }
                        if(!empty($total_tax_value)){
                            if($company_state == $party_state) { 
                                
                                $tax_plus_value1 = (float)$total_tax_value/2 ;
                            }
                            else{
                                $tax_plus_value2 = (float)$total_tax_value;
                            }
                        }
                        // echo $total_tax_value,"<br>",$tax_plus_value1;

                        $tot_subtotal += $amount[$p];
                        $tot_cgst += $tax_plus_value1;
                        $tot_sgst += $tax_plus_value1;
                        $tot_igst += $tax_plus_value2;


                        $individual_tax[$p] = array('product_hsn_sac' => $tax_value[$p], 'product_amount' => $amount[$p], 'product_tax' => $tax_value[$p], 'product_tax_amount' => $tax_plus_value1,'product_quantity' => $quantity[$p]);

                    }
                    
                }

                $end_y = $pdf->GetY();

                $last_page_count = $s_no - $last_count;
                if(($footer_height+$end_y) > 270){
            
                    $y = $pdf->GetY();
                    $pdf->SetY($y_axis);
                    $pdf->SetX(10);
                    if($tax_type == '1'){
                        $pdf->Cell(10,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(55,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(30,277 - $y_axis,'',1,1,'C',0);
                    } else {
                        $pdf->Cell(10,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(50,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(15,277 - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(30,277 - $y_axis,'',1,1,'C',0);
                    }

                    $pdf->SetFont('Arial','B',9);

                    $next_page = $pdf->PageNo()+1;
                    $pdf->SetFont('Arial','I',7);
                    $pdf->SetY(-13);
                    $pdf->SetX(10);
                    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

                    $pdf->AddPage();
                    $pdf->SetTitle('Tax Invoice');
                    $file_name="Tax Invoice";
                    include("rpt_header.php");
                    if($cancelled == '0' && $deleted == '0'){
                                include("rpt_watermark.php");
                            }

                            if($cancelled == '1' && $deleted == '1') {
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
                    $pdf->Cell(63,4,'Buyer : ',0,1,'L',0);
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
                                    $pdf->Cell(60,4,$party_details[$i],0,1,'L',0);
                                    $pdf->Cell(0,1,'',0,1,'L',0);
                                } else{
                                    $party_details[$i] = trim($party_details[$i]);
                                    $pdf->MultiCell(60,4,$party_details[$i],0,'L',0);
                                    $pdf->Cell(0,1,'',0,1,'L',0);
                                }
                            }
                        }
                    }

                    $bill_to_y1 = $pdf->GetY();

                    $pdf->SetY($bill_to_y);
                    $pdf->SetFont('Arial','B',9);
                    $pdf->SetX(73);
                    $pdf->Cell(0,1,'',0,1,'L',0);
                    $pdf->SetX(73);
                    $pdf->Cell(63,4,'Delivery Address',0,1,'L',0);
                    $pdf->Cell(0,1,'',0,1,'L',0);
                    if(!empty($address)){
                        $pdf->SetFont('Arial','',8);
                        $pdf->SetX(75);
                        $pdf->MultiCell(61,4,html_entity_decode($address,ENT_QUOTES),0,'L');
                    }
                    $delivery_y = $pdf->GetY();

                    $pdf->SetY($bill_to_y);
                    $pdf->SetFont('Arial','B',10);
                    
                    $pdf->Cell(0,2,'',0,1,'C',0);

                    $pdf->SetFont('Arial','B',9);
                    $pdf->SetX(136);
                    $pdf->Cell(64,4,'Invoice No.      : '.$invoice_number,0,1,'L',0);
                    $pdf->Cell(0,2,'',0,1,'L',0);
                    $pdf->SetX(136);
                    $pdf->Cell(64,4,'Date               : '.$invoice_date,0,1,'L',0);
                    $pdf->Cell(0,2,'',0,1,'L',0); 
                    if(!empty($transport)){
                        $pdf->SetX(136);
                        $pdf->Cell(24,4,'Transport        : ',0,0,'L',0);
                        $pdf->SetX(160);
                        $pdf->MultiCell(40,4,$transport,0,'L');
                        $pdf->Cell(0,2,'',0,1,'L',0);
                    }
                    
                    $bill_to_y2 = $pdf->GetY();
                    $y_array = array($bill_to_y1,$bill_to_y2,$delivery_y);
                    $max_bill_y = max($y_array);

                    
                    $max_length = $max_bill_y - $bill_to_y;
                    if($max_length < 40){
                        $max_length = 40;
                    }
                    $pdf->SetY($bill_to_y);
                    $pdf->SetX(10);
                    $pdf->Cell(63,($max_length),'',1,0,'L',0);
                    $pdf->SetX(73);
                    $pdf->Cell(63,($max_length),'',1,0,'L',0);
                    $pdf->SetX(136);
                    $pdf->Cell(64,($max_length),'',1,1,'L',0);

                    $header_height = $max_bill_y - 10;
                    if($header_height > 45){
                        $height -= ($header_height - 45);
                    }
                    $address_height = $max_bill_y - $bill_to_y;

                    $starting_y = $pdf->GetY();
                    $pdf->SetFillColor(101,114,122);
                    $pdf->SetTextColor(255,255,255);
                    $pdf->SetFont('Arial','B',8);
                    $pdf->SetX(10);
                    if($tax_type == '1'){
                        $pdf->Cell(10,8,'S.No',1,0,'C',1);
                        $pdf->Cell(25,8,'Brand',1,0,'C',1);
                        $pdf->Cell(55,8,'Products',1,0,'C',1);
                        $pdf->Cell(25,8,'Unit',1,0,'C',1);
                        $pdf->Cell(20,8,'Qty',1,0,'C',1);
                        $pdf->Cell(25,8,'Rate(in Rs)',1,0,'C',1);
                        $pdf->Cell(30,8,'Amount(in Rs)',1,1,'C',1);
                    } else {
                        $pdf->Cell(10,8,'S.No',1,0,'C',1);
                        $pdf->Cell(20,8,'Brand',1,0,'C',1);
                        $pdf->Cell(50,8,'Products',1,0,'C',1);
                        $pdf->Cell(20,8,'Unit',1,0,'C',1);
                        $pdf->Cell(20,8,'Qty',1,0,'C',1);
                        $pdf->Cell(25,8,'Rate(in Rs)',1,0,'C',1);
                        $pdf->Cell(15,8,'Tax',1,0,'C',1);
                        $pdf->Cell(30,8,'Amount(in Rs)',1,1,'C',1);
                    }
                    
                    $pdf->SetTextColor(0,0,0);
                    $pdf->SetFont('Arial','',8);

                    $y_axis=$pdf->GetY();
            
                    $content_height = 270 - $footer_height;
                    $pdf->SetY($y_axis);
                    $pdf->SetX(10);
                    if($tax_type == '1'){
                        $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(55,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(30,$content_height - $y_axis,'',1,1,'C',0);
                    } else {
                        $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(50,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(15,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(30,$content_height - $y_axis,'',1,1,'C',0);
                    }
                    $pdf->SetY($content_height);
                }else{
                    $content_height = 270 - $footer_height;
                    $pdf->SetY($y_axis);
                    $pdf->SetX(10);
                    if($tax_type == '1'){
                        $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(55,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(30,$content_height - $y_axis,'',1,1,'C',0);
                    } else {
                        $pdf->Cell(10,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(50,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(20,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(25,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(15,$content_height - $y_axis,'',1,0,'C',0);
                        $pdf->Cell(30,$content_height - $y_axis,'',1,1,'C',0);
                    }
                }

                $pdf->SetFont('Arial','B',8);
                if($tax_type == '1'){
                    $pdf->SetX(10);
                    $pdf->Cell(115,5,'Total',1,0,'R',0);
                    $pdf->SetX(125);
                    $pdf->Cell(20,5,$quantity_total,1,0,'C',0);
                    $pdf->SetX(145);
                    $pdf->Cell(25,5,'Sub total',1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$obj->numberFormat($sub_total,2),1,1,'R',0);
                } else {
                    $pdf->SetX(10);
                    $pdf->Cell(100,5,'Total',1,0,'R',0);
                    $pdf->SetX(110);
                    $pdf->Cell(20,5,$quantity_total,1,0,'C',0);
                    $pdf->SetX(130);
                    $pdf->Cell(40,5,'Sub total',1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$obj->numberFormat($sub_total,2),1,1,'R',0);
                }
                
                $calculation_y = $pdf->GetY();

                if(!empty($discount)) {

                    $discount_name = "";
                    if (strpos($discount, '%') !== false) {
                        $discount_name = $discount;
                    } else {
                        $discount_name = 'Rs. ' . $discount;
                    }


                    $pdf->SetFont('Arial','B',8);
                    $pdf->SetX(95);
                    $pdf->Cell(75,5,'Discount ('.$discount_name.')',1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$discount_amount,1,1,'R',0);

                    $discounted_total = $sub_total - floatval(str_replace(',', '', $discount_amount));

                    $pdf->SetFont('Arial','B',8);
                    $pdf->SetX(95);
                    $pdf->Cell(75,5,'Discounted Total',1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$obj->numberFormat($discounted_total,2),1,1,'R',0);
                    $grand_product_amount -= $discounted_total;
                }
                
                if(!empty($charges)) {

                    $charges_name = "";
                    if (strpos($charges, '%') !== false) {
                        $charges_name = $charges;
                    } else {
                        $charges_name = 'Rs. ' . $charges;
                    }

                    $pdf->SetX(95);
                    $pdf->Cell(75,5,'Charges ('.$charges_name.')',1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$charges_amount,1,1,'R',0);
                }

                $greater_tax = 0;$extra_charges_tax=0;
                if(!empty($charges)) {
                    $tax_count = 0; $greater_tax = 0; $taxes_amount = 0; $str_tax = 0;
                    if(!empty($tax_value)){
                        $tax_count = count($tax_value);
                        $tax = $tax_value;
                        for($i=0;$i<$tax_count;$i++)
                        {
                            $taxes_amount = trim(str_replace("%", "", $tax[$i]));
                            // echo $tax_amount ;
                            if($taxes_amount > $str_tax)
                            {
                                $greater_tax = $taxes_amount;
                            }
                            else{
                                $greater_tax = $str_tax;
                            }
                            $str_tax = $greater_tax;
                        }
                    } elseif(!empty($tax_value1)) {
                        $greater_tax = $tax_value1;
                    }

                    // if (strpos($charges, '%') !== false) {
                    //     $charges = trim(str_replace("%", "", $charges));
                    // }else{
                    //     $charges = trim(str_replace("Rs.", "", $charges));
                    // }
                    $charges_tax = (floatval(str_replace(',', '', $charges_amount)) * $greater_tax)/100;
                }

                $tax_value2 = "";
                if($company_state == $party_state){
                    if(!empty($tax_value1)){
                        $tax_value2 =  $tax_value1/2; 
                        $tax_value2 = ' ('. $tax_value2.'%'.')';
                    }
                    $pdf->SetX(95); 
                    $pdf->Cell(75,5,'CGST'. $tax_value2,1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$cgst_value,1,1,'R',0);

                    $pdf->SetX(95);
                    $pdf->Cell(75,5,'SGST'. $tax_value2,1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$sgst_value,1,1,'R',0);
                }
                else{
                    if(!empty($tax_value1)){
                        $tax_value2 = ' ('. $tax_value1.'%'.')';
                    }
                    $pdf->SetX(95);
                    $pdf->Cell(75,5,'IGST'. $tax_value2,1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$igst_value,1,1,'R',0);
                }
                

                if(!empty($round_off)){
                    $pdf->SetX(95);
                    $pdf->Cell(75,5,'Round Off',1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$obj->numberFormat($round_off,2),1,1,'R',0);
                }

                if(!empty($bill_total)){
                    $pdf->SetX(95);
                    $pdf->Cell(75,5,'Bill Total',1,0,'R',0);
                    $pdf->SetX(170);
                    $pdf->Cell(30,5,$bill_total,1,1,'R',0);

                    $bill_total = str_replace(',','',$bill_total);
                    // echo $bill_total;

                    

                }

                $total_y = $pdf->GetY();

                

                

                $pdf->SetFont('Arial','BU',8);
                $pdf->SetY($calculation_y);
                $pdf->SetX(10);
                $pdf->Cell(90,3,'Bank Details :-',0,1,'L');
                

                if(!empty($bank_name)){
                    $pdf->SetFont('Arial','',8);
                    $pdf->SetX(10);
                    $pdf->Cell(26,3,'Bank Name          : ',0,0,'L');
                    $pdf->SetX(36);
                    $pdf->MultiCell(64,3,$bank_name,0,'L');
                }
                
                if(!empty($account_name)){
                    $pdf->SetFont('Arial','',8);
                    $pdf->SetX(10);
                    $pdf->Cell(26,4,'Account Name     : ',0,0,'L');
                    $pdf->SetX(36);
                    $pdf->MultiCell(64,4,$account_name,0,'L');
                }

                if(!empty($account_number)){
                    $pdf->SetFont('Arial','',8);
                    $pdf->SetX(10);
                    $pdf->Cell(26,4,'Account Number  : ',0,0,'L');
                    $pdf->SetX(36);
                    $pdf->MultiCell(64,4,$account_number,0,'L');
                }
                if(!empty($ifsc_code)){
                    $pdf->SetFont('Arial','',8);
                    $pdf->SetX(10);
                    $pdf->Cell(26,4,'IFSC                    : ',0,0,'L');
                    $pdf->SetX(36);
                    $pdf->MultiCell(64,4,$ifsc_code,0,'L');
                }

                $bank_y = $pdf->GetY();

                if($total_y > $bank_y){
                    $pdf->SetY($calculation_y);
                    $pdf->SetX(10);
                    $pdf->Cell(85,($total_y - $calculation_y),'',1,0,'C');
                    $pdf->SetX(95);
                    $pdf->Cell(105,($total_y - $calculation_y),'',1,1,'R',0);
                } else {
                    $pdf->SetY($calculation_y);
                    $pdf->SetX(10);
                    $pdf->Cell(85,($bank_y - $calculation_y),'',1,0,'C');
                    $pdf->SetX(95);
                    $pdf->Cell(105,($bank_y - $calculation_y),'',1,1,'R',0);
                }   

                $max_y = max(array($bank_y,$total_y));

                $name_y = $pdf->GetY();

                $pdf->Cell(190,0,'',1,0,'L');
                $pdf->SetFont('Arial','',8);
                $pdf->SetY($max_y);
                $pdf->SetX(10);
                $pdf->Cell(40,5,'Amount Chargeable (in words) :',0,0,'L',0);
                $pdf->SetX(10);
                $pdf->Cell(0,5,'E. & O.E',0,1,'R',0);
                $pdf->SetFont('Arial','B',8);
                $pdf->SetX(10);
                $pdf->Cell(190,5,getIndianCurrency($bill_total).' Only',0,1,'L',0);

                $name_end_y = $pdf->GetY();
                $pdf->SetY($name_y);
                $pdf->SetX(10);
                $pdf->Cell(0,$name_end_y - $name_y,'',1,1,'C',0);

                if($tax_type == '2'){
                    
                $final_array = combineAndSumUp($individual_tax);

                    $pdf->SetFont('Arial','B',8);
                    $pdf->SetX(10);
                    $pdf->Cell(20,10,'Tax',1,0,'C',0);
                    $pdf->SetX(30);
                    $pdf->Cell(35,10,'Taxable Value',1,0,'C',0);
                    // if(!empty($cgst_value) && !empty($party_state)) {
                        $y=$pdf->GetY();
                        if($company_state == $party_state) {
                            $pdf->SetX(65);
                            $pdf->Cell(52,5,'Central Tax',1,1,'C',0);
                            $pdf->SetX(65);
                            $pdf->Cell(26,5,'Tax',1,0,'C',0);
                            $pdf->SetX(91);
                            $pdf->Cell(26,5,'Amount',1,0,'C',0);
                            $pdf->SetY($y);
                            $pdf->SetX(117);
                            $pdf->Cell(52,5,'State Tax',1,1,'C',0);
                            $pdf->SetX(117);
                            $pdf->Cell(26,5,'Tax',1,0,'C',0);
                            $pdf->SetX(143);
                            $pdf->Cell(26,5,'Amount',1,0,'C',0);
                            $pdf->SetY($y);
                            $pdf->SetX(169);
                            $pdf->Cell(31,5,'Total',1,1,'C',0);
                            $pdf->SetX(169);
                            $pdf->Cell(31,5,'Tax Amount',1,1,'C',0);
                        }
                        else{
                            $y=$pdf->GetY();
                            $pdf->SetX(65);
                            $pdf->Cell(72,5,'Integrated Tax',1,1,'C',0);
                            $pdf->SetX(65);
                            $pdf->Cell(36,5,'Tax',1,0,'C',0);
                            $pdf->SetX(101);
                            $pdf->Cell(36,5,'Amount',1,0,'C',0);
                            $pdf->SetY($y);
                            $pdf->SetX(137);
                            $pdf->Cell(63,5,'Total',1,1,'C',0);
                            $pdf->SetX(137);
                            $pdf->Cell(63,5,'Tax Amount',1,1,'C',0);
                        }
                    // }

                    $grand_tax_amount = 0; $grand_quantity = 0;
                    $pdf->SetFont('Arial','',8);
                    $yaxis=$pdf->GetY();
                    foreach($final_array as $tax_data) {
                        $strtax_amount = 0; $discount_cal = "";
                        $pdf->SetX(10);
                        $pdf->Cell(20,5,$tax_data['product_tax']."%",0,0,'C',0);
                        $tax = trim(str_replace("%", "", $tax_data['product_tax']));
                        $pdf->SetX(30);
                        if(!empty($discount)){
                            $product_discount = 0;
                            if (strpos($discount, '%') !== false) {
                                $discount_cal = trim(str_replace("%", "", $discount));
                                $product_discount = $discount_cal;
                            }else{
                                $discount = trim(str_replace("Rs.", "", $discount));
                                $product_discount = round((($discount / $sub_total) * 100),2);
                            }

                            
                            $tax_data['product_amount'] = round($tax_data['product_amount'] - (($tax_data['product_amount'] * $product_discount) / 100),2);

                            $grand_product_amount += $tax_data['product_amount'];
                        }
                    
                        
                        $pdf->Cell(35,5,number_format($tax_data['product_amount'],2),0,0,'R',0);
                        $tax = 0;
                        $tax = trim(str_replace("%", "", $tax_data['product_tax']));
                        $percentage = 100;
                        // if($tax_option == "1"){
                        //     $percentage = 100 + $tax;
                        // }
                        $strtax_amount = (($tax_data['product_amount'])*$tax)/$percentage;

                        if(!empty($company_state) && !empty($party_state)) {
                            
                            if($company_state == $party_state) {
                                // echo "statesss :".$company_state." / ".$party_state;
                                $pdf->SetX(65);
                                $pdf->Cell(26,5,($tax/2)."%",0,0,'C',0);
                                $pdf->SetX(91);
                                $pdf->Cell(26,5,number_format($strtax_amount/2,2),0,0,'R',0);
                                $pdf->SetX(117);
                                $pdf->Cell(26,5,($tax/2)."%",0,0,'C',0);
                                $pdf->SetX(143);
                                $pdf->Cell(26,5,number_format($strtax_amount/2,2),0,0,'R',0);
                                $pdf->SetX(169);
                                $pdf->Cell(31,5,number_format($strtax_amount,2),0,1,'R',0);
                                $strtax_amount = $strtax_amount;

                                if(!empty($charges_amount) && $charges_amount != ''){
                                    $pdf->SetX(10);
                                    $pdf->Cell(20,5,'Chrages',0,0,'C',0);

                                    $pdf->SetX(30);
                                    $pdf->Cell(35,5,$charges_amount,0,0,'R',0);
                                    $grand_product_amount += floatval(str_replace(',', '', $charges_amount));

                                    $pdf->SetX(65);
                                    $pdf->Cell(26,5,($greater_tax/2).'%',0,0,'C',0);

                                    $pdf->SetX(91);
                                    $pdf->Cell(26,5,number_format(($charges_tax/2),2),0,0,'R',0);

                                    $pdf->SetX(117);
                                    $pdf->Cell(26,5,($greater_tax/2).'%',0,0,'C',0);

                                    $pdf->SetX(143);
                                    $pdf->Cell(26,5,number_format(($charges_tax/2),2),0,0,'R',0);

                                    $grand_tax_amount += $charges_tax;

                                    $pdf->SetX(137);
                                    $pdf->Cell(63,5,number_format($charges_tax, 2),0,1,'R',0);
                                }
                            }
                            else
                            {
                                $pdf->SetX(65);
                                $pdf->Cell(36,5,$tax.'%',0,0,'C',0);
                                $pdf->SetX(101);
                                $pdf->Cell(36,5,number_format($strtax_amount,2),0,0,'C',0);
                                $pdf->SetX(137);
                                $pdf->Cell(63,5,number_format($strtax_amount,2),0,1,'R',0);

                                if(!empty($charges_amount) && $charges_amount != ''){
                                    $pdf->SetX(10);
                                    $pdf->Cell(20,5,'Chrages',0,0,'C',0);

                                    $pdf->SetX(30);
                                    $pdf->Cell(35,5,$charges_amount,0,0,'R',0);
                                    $grand_product_amount += $charges_amount;

                                    $pdf->SetX(65);
                                    $pdf->Cell(36,5,($greater_tax).'%',0,0,'C',0);

                                    $pdf->SetX(101);
                                    $pdf->Cell(36,5,number_format(($charges_tax),2),0,0,'C',0);

                                    // $pdf->SetX(117);
                                    // $pdf->Cell(26,5,($greater_tax/2).'%',0,0,'C',0);

                                    // $pdf->SetX(127);
                                    // $pdf->Cell(63,5,number_format(($charges_tax),2),0,0,'R',0);

                                    $grand_tax_amount += $charges_tax;

                                    $pdf->SetX(137);
                                    $pdf->Cell(63,5,number_format($charges_tax, 2),0,1,'R',0);
                                }
                            }
                        }
                        $no_of_products = 0;
                        $strproduct_amount = 0;

                        $no_of_products++;
                        $grand_tax_amount += $strtax_amount;
                        $grand_product_amount += $tax_data['product_amount'];
                        $grand_quantity += $tax_data['product_quantity'];
                    }


                    
                    

                    $pdf->SetY($yaxis);
                    $pdf->SetX(10);
                    $pdf->Cell(20,30,'',1,0,'C',0);
                    $pdf->SetX(30);
                    $pdf->Cell(35,30,'',1,0,'R',0);
                    // if(!empty($company_state) && !empty($party_state)) {
                        if($company_state == $party_state) {
                            $pdf->SetX(65);
                            $pdf->Cell(26,30,'',1,0,'C',0);
                            $pdf->SetX(91);
                            $pdf->Cell(26,30,'',1,0,'R',0);
                            $pdf->SetX(117);
                            $pdf->Cell(26,30,'',1,0,'C',0);
                            $pdf->SetX(143);
                            $pdf->Cell(26,30,'',1,0,'R',0);
                            $pdf->SetX(169);
                            $pdf->Cell(31,30,'',1,1,'R',0);
                        }
                        else
                        {
                            $pdf->SetX(65);
                            $pdf->Cell(36,30,'',1,0,'C',0);
                            $pdf->SetX(101);
                            $pdf->Cell(36,30,'',1,0,'C',0);
                            $pdf->SetX(137);
                            $pdf->Cell(63,30,'',1,1,'R',0);
                        }
                    // }

                    $pdf->setFont('Arial','B',8);
                    $pdf->SetX(10);
                    $pdf->Cell(20,5,'Total',1,0,'C',0);
                    $pdf->SetX(30);
                    $pdf->Cell(35,5,number_format($grand_product_amount,2),1,0,'R',0);
                    
                    // if(!empty($company_state) && !empty($party_state)) {
                        if($company_state == $party_state) {
                            $pdf->SetX(65);
                            $pdf->Cell(26,5,'',1,0,'C',0);
                            $pdf->SetX(91);
                            // $pdf->Cell(26,5,number_format($grand_tax_amount/2,2),1,0,'R',0);
                            $pdf->Cell(26,5,number_format($grand_tax_amount/2,2),1,0,'R',0);
                            $pdf->SetX(117);
                            $pdf->Cell(26,5,'',1,0,'C',0);
                            $pdf->SetX(143);
                            $pdf->Cell(26,5,number_format($grand_tax_amount/2,2),1,0,'R',0);
                            $pdf->SetX(169);
                            $pdf->Cell(31,5,number_format($grand_tax_amount,2),1,1,'R',0);
                        }
                        else
                        {
                            $pdf->SetX(65);
                            $pdf->Cell(36,5,'',1,0,'C',0);
                            $pdf->SetX(101);
                            $pdf->Cell(36,5,number_format($grand_tax_amount,2),1,0,'C',0);
                            $pdf->SetX(137);
                            $pdf->Cell(63,5,number_format($grand_tax_amount,2),1,1,'R',0);
                        }
                    // }
                    $y_start_y=$pdf->GetY();
                    $pdf->SetFont('Arial','',8);
                    $pdf->SetX(10);
                    $pdf->Cell(30,5,'Tax Amount (in words) : ',0,0,'L',0);
                    $pdf->SetX(40);
                    $pdf->SetFont('Arial','B',8);
                    $pdf->Cell(150,5,getIndianCurrency($grand_tax_amount),0,1,'L',0);
                    $y_end_y = $pdf->GetY();

                    $pdf->SetY($y_start_y);
                    $pdf->SetX(10);
                    $pdf->Cell(0,$y_end_y - $y_start_y,'',1,1,'C',0);

                }

                
                $line_y = $pdf->GetY();
                $terms_y = $pdf->GetY();


                $pdf->Line(10,$line_y,200,$line_y);

                $pdf->SetFont('Arial','BU',8);
                $pdf->SetX(10);
                $pdf->Cell(90,4,'Terms & Conditions',0,0,'L',0);
                $pdf->SetFont('Arial','B',8);
                // $pdf->SetY($line_y+10);
                $pdf->SetX(135);
                $pdf->MultiCell(50,5,$company_name,0,'R',0);
                $pdf->SetFont('Arial','',8);
                $pdf->SetX(10);
                $pdf->MultiCell(125,4,'We are not responsible for any loss, damage, Shortage or pilferage during transit. Incase of any such loss, the buyers have to obtain proper certificates from careers within 21 days from the date of invoice and forward the same to us to enable to lodge claim with the insurance company. ',0,'L',0);
                $pdf->SetFont('Arial','',9);
                // $pdf->SetY($line_y+10);
                $pdf->SetX(148);
                $pdf->Cell(90,4,'Authorised Signatory',0,1,'L',0);

                $terms_end_y = $pdf->GetY();
                $pdf->SetY($terms_y);
                $pdf->SetX(10);
                $pdf->Cell(0,$terms_end_y - $terms_y,'',1,1,'C',0);

                $end_in_y = $pdf->GetY();

                $pdf->SetFont('Arial','',7);
                $pdf->SetY(10);
                $pdf->SetX(10);
                // $pdf->Cell(190,270,'',1,0,'C');
                $pdf->SetY($end_in_y);
                $pdf->Cell(190,5,'***This is a Computer Generated bill. Hence Digital Signature is not required.***',0,0,'C',0);
                
                $pdf->SetFont('Arial','I',7);
                $pdf->SetY(-13);
                $pdf->SetX(10);
                $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

            }
        }
    }
	


    $pdf->Output('I',$invoice_number);

?>