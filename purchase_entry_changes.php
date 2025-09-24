<?php
	include("include_files.php");

    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['purchase_entry_module'];
        }
    }

	if(isset($_REQUEST['show_purchase_entry_id'])) {
        $show_purchase_entry_id = $_REQUEST['show_purchase_entry_id'];
        $show_purchase_entry_id = trim($show_purchase_entry_id);

         $voucher_date = date("Y-m-d"); 
        $payment_mode_list = array(); 
		$payment_mode_list = $obj->getTableRecords($GLOBALS['payment_mode_table'], '','',''); 
		// $payment_mode_list = $obj->BankLinkedPaymentModes();


        $purchase_entry_date = date('Y-m-d');$purchase_bill_date = date('Y-m-d'); $current_date = date('Y-m-d');$purchase_entry_number = "";$gst_option = 0; $tax_type = 0; $tax_option = 0; $overall_tax = "";$purchase_godown_ids = ""; $godown_type =""; $indv_godown_id =array(); $overall_godown_id =""; $vechicle_details =""; $subunit_need =array(); $discount_option =""; $discount =""; $discount_value=""; $charges_tax =array(); $charges_value=""; $amount =array(); $round_off =""; $round_off_type =""; $round_off_value =""; $subunit_needs =array();
        $godown_ids = array(); $product_ids = array(); $product_names = array();$cases = array();$piece_per_cases = array();$rate_per_piece = array();$rate_per_cases = array(); $product_amount = array();$discount = ""; $discount_value = "";$extra_charges = ""; $extra_charges_value = "";$hsn_codes=array(); $total_amount = ""; $is_discount ="";
        $purchase_entry_list = array();$purchase_godown_ids =""; $purchase_godown_names = "";$purchase_entry_id =""; $selected_rate =""; $selected_per =""; $per_type =array(); $unit_ids =array(); $unit_names=array(); $charges_id = array(); $charges_type = array(); $charges_value = array();  $product_tax =array(); $draft =0; $discount_name = ""; $payment_updation = 0;
        $charges_tax_array = array(); $terms_and_condition =""; $purchase_order_id ="";$round_off_type  ="";
        $overall_reels = $per = array();
        $material_type="";$gsm="";$gsm_names="";$reel="";$reel_names="";$reelno="";$reelweight="";
        $godown_type =""; $indv_godown_id =array(); $overall_godown_id ="";$godown_ids = array();
        
        $purchase_entry_list = $obj->getTableRecords($GLOBALS['purchase_entry_table'], 'purchase_entry_id', $show_purchase_entry_id, '');   
        
        if(!empty($purchase_entry_list)) {
            foreach($purchase_entry_list as $data) {
                if(!empty($data['purchase_entry_date'])) {
                    $purchase_entry_date = date('Y-m-d', strtotime($data['purchase_entry_date']));
                }
                if(!empty($data['purchase_bill_date'])) {
                    $purchase_bill_date = date('Y-m-d', strtotime($data['purchase_bill_date']));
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
                if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) {
                    $reelno = $data['reel_no'];
                    $reelno = explode(",", $reelno);
                    $reelno = array_reverse($reelno);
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
                if(!empty($data['charges_id']) && $data['charges_id'] != $GLOBALS['null_value']) {
                    $charges_id = $data['charges_id'];
                    // $charges_id = explode(",", $charges_id);
                    // $charges_count = count($charges_id);
                }
                if(!empty($data['charges_type']) && $data['charges_type'] != $GLOBALS['null_value']) {
                    $charges_type = $data['charges_type'];
                    $charges_type = explode(",", $charges_type);
                }
                if(!empty($data['charges_value']) && $data['charges_value'] != $GLOBALS['null_value']) {
                    $charges_value = $data['charges_value'];
                }
                if(!empty($data['overall_tax']) && $data['overall_tax'] != $GLOBALS['null_value'])
                {
                    $overall_tax =$data['overall_tax'];
                }
                if(!empty($data['round_off']))
                {
                    $round_off  = $data['round_off'];
                }
                if(!empty($data['round_off_type']))
                {
                    $round_off_type  = $data['round_off_type'];
                }
                if(!empty($data['round_off_value']))
                {
                    $round_off_value  = $data['round_off_value'];
                    $round_off_value = str_replace(".","",$round_off_value);
                }
                if($tax_type == '1')
                {
                    for($i=0;$i<count($product_tax);$i++)
                    {
                        $charges_tax_array[$i] = $product_tax[$i];
                    }
                }
                else
                {
                    for($i=0;$i<count($product_ids);$i++)
                    {
                        $charges_tax_array[]= $overall_tax;
                    }
                }
            }
            $party_state = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'state');
            $party_state = $obj->encode_decode('decrypt',$party_state);
        }
        $charges_tax_array = array_unique($charges_tax_array);
        
		$company_state = "";$country = "India"; $state = "";
		$company_state = $obj->getTableColumnValue($GLOBALS['company_table'], 'company_id', $GLOBALS['bill_company_id'], 'state');
        if(!empty($company_state)) {
			$company_state = $obj->encode_decode('decrypt', $company_state);
		}
        
        // $party_list = array();
        // $party_list = $obj->getTableRecords($GLOBALS['party_table'], 'party_type', '1');

        $party_list = array();
        $party_list = $obj->getPartyList('1'); 

        $unit_list = array();
        $unit_list = $obj->getUnitTableRecords($GLOBALS['unit_table'], 'bill_company_id', $GLOBALS['bill_company_id']);

        $gsm_list = array();
        $gsm_list = $obj->getTableRecords($GLOBALS['gsm_table'], 'bill_company_id', $GLOBALS['bill_company_id']);

        $reel_list = array();
        $reel_list = $obj->getTableRecords($GLOBALS['reel_table'], 'bill_company_id', $GLOBALS['bill_company_id']);

        $product_list = array();
        $product_list = $obj->getTableRecords($GLOBALS['product_table'], 'material_type', $material_type);

        $godown_list = array();
        $godown_list = $obj->getTableRecords($GLOBALS['godown_table'], 'bill_company_id', $GLOBALS['bill_company_id']);
        ?>
        <form class="poppins pd-20 redirection_form" name="purchase_invoice_form" method="POST">
            <input type="hidden" name="edit_id" value="<?php if(!empty($show_purchase_entry_id)) { echo $show_purchase_entry_id; } ?>">
            <input type="hidden" name="payment_updation" value="<?php if(!empty($payment_updation)) { echo $payment_updation; } ?>" id="PaymentUpdation">

           
			<div class="card-header">
				<div class="row p-2">
					<div class="col-lg-8 col-md-8 col-8 align-self-center">
                        <?php if(!empty($show_purchase_entry_id)) {  ?>
						    <div class="h5">Edit Purchase Entry</div>
                            <?php
                        }else{ ?>
						    <div class="h5">Add Purchase Entry</div>
                        <?php

                        } ?>

					</div>
					<div class="col-lg-4 col-md-4 col-4">
						<button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('purchase_entry.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> &ensp; Back </button>
					</div>
				</div>
			</div>
            <div class="row p-3">
                <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="date" name="purchase_entry_date" class="form-control shadow-none" placeholder="" required="" value="<?php if(!empty($purchase_entry_date)) { echo $purchase_entry_date; } ?>" max="<?php if(!empty($current_date)) { echo $current_date; } ?>">
                            <label>Entry Date<span class="text-danger">*</span></label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="date" name="purchase_bill_date" class="form-control shadow-none" placeholder="" required="" value="<?php if(!empty($purchase_bill_date)) { echo $purchase_bill_date; } ?>" max="<?php if(!empty($current_date)) { echo $current_date; } ?>">
                            <label style="font-size:12px;">Purchase Bill Date<span class="text-danger">*</span></label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-1 col-md-2 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="purchase_entry_number" name="purchase_entry_number" class="form-control shadow-none" required value="<?php if(!empty($purchase_entry_number)) { echo $purchase_entry_number; } ?>">
                            <label>Bill No <span class="text-danger">*</span></label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-3 col-md-3 col-6 py-2 px-lg-1 produt_type_div">
                    <div class="form-group">
                        <div class="form-label-group in-border">                        
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="material_type" id="material_type" onchange="Javascript:showProductContents()" <?php if(!empty($show_purchase_entry_id)){ ?>disabled<?php } ?>>
                                <option value="">Raw Material Type</option>
                                <option value="1" <?php if($material_type == "1"){ echo "selected"; } ?>>Reel</option>
                                <option value="2" <?php if($material_type == "2"){ echo "selected"; } ?>>Chemical</option>
                                <option value="3" <?php if($material_type == "3"){ echo "selected"; } ?>>Bag</option>
                            </select>
                            <label>Raw Material Type</label>
                            <input type="hidden" name="material_type_input" id="material_type_input" value="<?php echo $material_type ?>">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-12 py-2 px-lg-1 party_div">
                    <div class="form-group">
                        <div class="form-label-group in-border chargesaction">
                            <div class="input-group">
                                <select class="select2 select2-danger" name="party_id" data-dropdown-css-class="select2-danger" style="width: 100%!important;" onchange="Javascript:getPartyState(this.value);Javascript:HideDetails('party');">
                                    <option value="">Select</option>
                                    <?php
                                        if(!empty($party_list)) {
                                            foreach ($party_list as $data) {
                                                if(!empty($data['party_id']) && $data['party_id'] != $GLOBALS['null_value']) {
                                                ?>
                                                    <option value="<?php echo $data['party_id']; ?>" <?php if(!empty($party_id) && $party_id == $data['party_id']) { ?>selected<?php } ?>>
                                                        <?php
                                                            if(!empty($data['name_mobile_city']) && $data['name_mobile_city'] != $GLOBALS['null_value']) {
                                                                echo $obj->encode_decode('decrypt', $data['name_mobile_city']);
                                                            }
                                                        ?>
                                                    </option>
                                                <?php
                                                }
                                            }
                                        }
                                    ?>
                                </select>
                                <label>Party <span class="text-danger">*</span></label>
                                <div class="input-group-append">
                                    <span class="input-group-text" onclick="Javascript:CustomAddModalContent('party');" style="background-color:#f06548!important; cursor:pointer; height:100%;"><i class="fa fa-plus text-white"></i></span>
                                </div>
                            </div>
                            <a href="Javascript:ViewPartyDetails('party');" class="<?php if(empty($show_purchase_entry_id)){?>d-none<?php }?> details_element" style="font-size: 12px;font-weight: bold;">Click to view details</a>
                        </div>
                    </div>      
                </div>
                <div class="col-lg-2 col-md-3 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="godown_type" id="godown_type" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="getGodownType();" <?php if(!empty($show_purchase_entry_id)){ ?>disabled<?php } ?>>
                                <option value="">Select Godown Type</option>
                                <option value="1" <?php if($godown_type == '1'){ ?>selected<?php } ?>>Overall Godown</option>
                                <option value="2" <?php if($godown_type == '2'){ ?>selected<?php } ?>>Productwise</option>
                            </select>
                            <label>Godown Type</label>
                            <input type="hidden" name="godown_type" value = "<?php echo $godown_type ?>">
                        </div>
                    </div> 
                </div> 
                <div class="col-lg-2 col-md-3 col-6 py-2 godown_cover1 <?php if($godown_type != '1'){ ?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                           <select class="select2 select2-danger" name="overall_godown_id" data-dropdown-css-class="select2-danger" style="width: 100%!important;"  <?php if(!empty($show_purchase_entry_id)){ ?>disabled<?php } ?>>
                                <option value="">Select</option>
                                <?php
                                    if(!empty($godown_list)) {
                                        foreach ($godown_list as $data) {
                                            if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                                                ?>
                                                <option value="<?php echo $data['godown_id']; ?>" <?php if(!empty($godown_ids[0]) && $godown_ids[0] == $data['godown_id']) { ?>selected<?php } ?>>
                                                    <?php
                                                        if(!empty($data['godown_name']) && $data['godown_name'] != $GLOBALS['null_value']) {
                                                            echo $obj->encode_decode('decrypt', $data['godown_name']);
                                                        }
                                                    ?>
                                                </option>
                                                <?php
                                            }
                                        }
                                    }
                                ?>
                            </select>
                            <label>Godown</label>
                        </div>
                    </div> 
                    <?php
                    if(!empty($show_purchase_entry_id)){
                    ?>                    
                    <input type="hidden" class="form-control shadow-none" name="overall_godown_id" value="<?php  if(!empty($godown_ids[0])){ echo $godown_ids[0]; } ?>">  
                    <?php } ?>
                </div> 
                <div class="col-lg-2 col-md-3 col-6 px-lg-1 py-2">
                        <div class="flex-shrink-0">
                            <div class="form-check form-switch form-switch-right form-switch-md">
                                <label for="gst_option" class="form-label text-muted smallfnt">GST/Non GST</label>
                        <input class="form-check-input code-switcher" type="checkbox" name="gst_option" onchange="Javascript:ShowGST(this,this.value);"
                         value="<?php echo $gst_option; ?>" <?php if ($gst_option == '1') echo 'checked'; ?> id="gst_option">
                        <!-- <input class="form-check-input" type="checkbox" id="gst_option" name="gst_option"
                            onChange="Javascript:ShowGST(this,this.value);"
                            value="<?php echo $gst_option; ?>"
                            <?php if ($gst_option == '1') echo 'checked'; ?>> -->
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6 px-lg-1 py-2 tax_cover <?php if($gst_option !='1'){?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" name="tax_type" style="width: 100%;" onchange="Javascript:ShowGST(this,this.value);changeChargesTax();">
                                <option value="">Select</option>
                                <option value="1" <?php if($tax_type == '1'){ ?>selected<?php } ?>>Product</option>
                                <option value="2" <?php if($tax_type == '2'){ ?>selected<?php } ?>>Overall</option>
                            </select>
                            <label>Tax Type</label>
                        </div>
                    </div> 
                </div> 
                <div class="col-lg-2 col-md-3 col-6 px-lg-1 py-2 <?php if($gst_option !='1'){?>d-none<?php } ?> tax_cover1" id="tax_option_div">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="tax_option" data-dropdown-css-class="select2-danger" style="width: 100%!important;" onchange="Javascript:getRateByTaxOption();" onchange="Javascript:ShowGST(this,this.value);">
                                <option value="">Select</option>
                                <option value="1" <?php if($tax_option == '1'){ ?>selected<?php } ?>>Exclusive Tax</option>
                                <option value="2" <?php if($tax_option == '2'){ ?>selected<?php } ?>>Inclusive Tax</option>
                            </select>
                            <label>Tax Option <span class="text-danger">*</span></label>
                        </div>
                    </div>  
                </div>  
                <div class="col-lg-2 col-md-3 col-6 px-lg-1 py-2 <?php if($tax_type !='2'){ ?>d-none <?php } ?> tax_cover2">
                    <div class="form-group">
                        <div class="form-label-group in-border mb-0">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" name="overall_tax" style="width: 100%;" onchange="Javascript:ShowGST(this,this.value);getRateByTaxOption();">
                                <option value="">Select</option>
                                <option value="0%" <?php if($overall_tax == '0%'){ ?>selected<?php } ?>>0%</option>
                                <option value="5%" <?php if($overall_tax == '5%'){ ?>selected<?php } ?>>5%</option>
                                <option value="12%" <?php if($overall_tax == '12%'){ ?>selected<?php } ?>>12%</option>
                                <option value="18%" <?php if($overall_tax == '18%'){ ?>selected<?php } ?>>18%</option>
                                <option value="28%" <?php if($overall_tax == '28%'){ ?>selected<?php } ?>>28%</option>
                            </select>
                            <label>Tax</label>
                        </div>
                    </div> 
                </div>           
            </div>
            <div class="row justify-content-center p-3">
                <div class="col-lg-2 col-md-3 col-12 px-lg-1 py-2 godown_cover2 <?php if($godown_type != '2'){ ?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                           <select class="select2 select2-danger" name="indv_godown_id" data-dropdown-css-class="select2-danger" style="width: 100%!important;" onchange="Javascript:getGodownType();" >
                                <option value="">Select</option>
                                <?php
                                    $count = count($godown_list);
                                    if(!empty($godown_list)) {
                                        foreach ($godown_list as $data) {
                                            if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                                                ?>
                                                <option value="<?php echo $data['godown_id']; ?>" <?php if((!empty($overall_godown_ids) && $overall_godown_ids == $data['godown_id']) || $count == '1') { ?>selected<?php } ?>>
                                                    <?php
                                                        if(!empty($data['godown_name']) && $data['godown_name'] != $GLOBALS['null_value']) {
                                                            echo $obj->encode_decode('decrypt', $data['godown_name']);
                                                        }
                                                    ?>
                                                </option>
                                                <?php
                                            }
                                        }
                                    }
                                ?>
                            </select>
                            <label>Godown</label>
                        </div>
                    </div> 
                    <!-- <input type="hidden" class="form-control shadow-none" name="overall_godown_id" value="">   -->
                </div> 
                <div class="col-lg-2 col-md-3 col-12 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border chargesaction itemsaction">
                            <div class="input-group ">
                                <select class="select2 select2-danger" name="selected_product_id" id="selected_product_id" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="Javascript:getUnit(this.value);">
                                    <option value="">Select</option>
                                    <?php
                                        if(!empty($product_list)) {
                                            foreach ($product_list as $data) {
                                                if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                                                    ?>          
                                                    <option value="<?php echo $data['product_id']; ?>" <?php if(!empty($product_ids) && $product_ids == $data['product_id']) { ?>selected<?php } ?>>
                                                        <?php
                                                            if(!empty($data['product_name']) && $data['product_name'] != $GLOBALS['null_value']) {
                                                                echo $obj->encode_decode('decrypt', $data['product_name']);
                                                            }
                                                        ?>
                                                    </option>
                                    <?php
                                                }
                                            }
                                        }
                                    ?>
                                </select>
                                <label>Product</label>
                                <div class="input-group-append">
                                    <span class="input-group-text" onclick="Javascript:CustomProductModal(this,'purchase');" style="background-color:#f06548!important; cursor:pointer; height:100%;"><i class="fa fa-plus text-white"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>        
                </div>
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2 reelmaterial <?php if($material_type == '2' || $material_type == '3'){ ?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="gsm_id"  id="gsm_id" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                <option value="">Select</option>
                                <?php 
                                    if(!empty($gsm_list)) {
                                        foreach($gsm_list as $data) { ?>
                                            <option value="<?php if(!empty($data['gsm_id'])) { echo $data['gsm_id']; } ?>" <?php if(!empty($unit_id) && $data['unit_id'] == $unit_id) { ?> selected <?php } ?> >
                                                <?php
                                                    if(!empty($data['gsm_name'])) {
                                                        $data['gsm_name'] = $obj->encode_decode('decrypt', $data['gsm_name']);
                                                        echo $data['gsm_name'];
                                                    }
                                                ?>
                                            </option>
                                            <?php
                                        }
                                    } ?>
                            </select>
                            <label>GSM</label>
                        </div>
                    </div>     
                </div>                
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2 reelmaterial <?php if($material_type == '2' || $material_type == '3'){ ?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="reel_id"  id="reel_id" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                <option value="">Select</option>
                                <?php 
                                    if(!empty($reel_list)) {
                                        foreach($reel_list as $data) { ?>
                                            <option value="<?php if(!empty($data['reel_id'])) { echo $data['reel_id']; } ?>" <?php if(!empty($unit_id) && $data['unit_id'] == $unit_id) { ?> selected <?php } ?> >
                                                <?php
                                                    if(!empty($data['reel_name'])) {
                                                        $data['reel_name'] = $obj->encode_decode('decrypt', $data['reel_name']);
                                                        echo $data['reel_name'];
                                                    }
                                                ?>
                                            </option>
                                            <?php
                                        }
                                    } ?>                                
                            </select>
                            <label>Reel Size</label>
                        </div>
                    </div>     
                </div>         
                <!-- <div class="col-lg-2 col-md-3 col-6 py-2 othermaterial <?php if($material_type == '1'){ ?>d-none<?php } ?>"> -->
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="selected_unit_id"  id="selected_unit_id" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange=javascript:getTotalQuantity();getPurchaseRate();>
                                <option value="">Select</option>
                            </select>
                            <label>Unit</label>
                        </div>
                    </div>     
                </div>                                       
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2 reelmaterial <?php if($material_type == '2' || $material_type == '3'){ ?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" name="total_reels" onkeyup="javascript:getTotalQuantity();" class="form-control shadow-none" required="">
                            <label>No Of reels</label>
                        </div>
                    </div> 
                </div>                
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" name="selected_quantity" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'');" required="">
                            <label class="qty_cover">QTY</label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" name="selected_rate" class="form-control shadow-none" onkeyup="javascript:getTotalQuantity();" onfocus="Javascript:KeyboardControls(this,'number',8,'');" required="">
                            <label>Rate</label>
                        </div>
                    </div> 
                </div>   
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2 reelmaterial <?php if($material_type == '2' || $material_type == '3'){ ?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" name="selected_per" onkeyup="javascript:getTotalQuantity();" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'');" required="" value="1">
                            <label>Per</label>
                        </div>
                    </div> 
                </div>                
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="number" name="selected_amount" id="selected_amount" class="form-control shadow-none" required="" readonly>
                            <label>Amount</label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-1 col-md-2 col-4 py-2 px-lg-1 text-center">
                    <button class="btn btn-danger add_products_button w-100" style="font-size:12px;" type="button" onclick="Javascript:AddDetails();">
                        Add
                    </button>
                </div> 
            </div>                   
            <div class="row"> 
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <input type="hidden" name="company_state" value="<?php if(!empty($company_state)) { echo $company_state; } ?>">
                        <input type="hidden" name="party_state" value="<?php if(!empty($party_state)) { echo $party_state; } ?>">
                        <input type="hidden" name="product_count" value="<?php if(!empty($product_count)) { echo $product_count; } else { echo '0'; } ?>">
                        <table class="table nowrap cursor text-center table-bordered smallfnt w-100     ">
                            <thead class="bg-dark text-white">
                                <tr style="white-space:pre;">
                                    <th style="width: 20px;">#</th>
                                    <th style="width: 20%;" class="godown_cover3 <?php if($godown_type != '2'){?>d-none<?php } ?>">Godown</th>
                                    <th style="width: 250px;">Product</th>
                                    <!-- <th style="width: 250px;" class="unit_cover <?php if($material_type == '1'){?>d-none<?php } ?>">Unit</th> -->
                                    <th style="width: 150px;" class="gsm_cover <?php if($material_type != '1'){?>d-none<?php } ?>">Gsm</th>
                                    <th style="width: 130px;" class="reel_cover <?php if($material_type != '1'){?>d-none<?php } ?>">Reel Size</th>       
                                    <th style="width: 80px;" class="qty_cover"><?php if($material_type == '1'){?>No Of Reel<?php }else{ ?>Qty<?php } ?></th>
                                    <th style="width: 80px;" class="reel_weight <?php if($material_type != '1'){?>d-none<?php } ?>">Reel Weight</th>
                                    <th style="width: 250px;" class="">Unit</th>
                                    <th style="width: 150px;" class="rate_cover"><?php if($material_type == '1'){?>Rate & Unit<?php }else{ ?>Rate<?php } ?></th>
                                    <th style="width: 10%;" class="<?php if($tax_type != '1'){ ?>d-none <?php }?> tax_element">Tax</th>
                                    <th style="width: 150px;">Amount</th>
                                    <th style="width: 70px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                               <?php
                                if(!empty($product_ids)) {
                                    $index = 0;
                                    for($i=0; $i < count($product_ids); $i++) {    
                                        ?>
                                        <tr class="product_row" id="product_row<?php if(!empty($product_count)) { echo $product_count; } ?>">
                                            <th class="text-center px-2 py-2 sno"><?php if(!empty($product_count)) { echo $product_count; } ?></th>
                                            <th class="text-center px-2 py-2 godown_cover2 <?php if($godown_type != '2'){?>d-none<?php } ?>">
                                                <?php
                                                    if(!empty($godown_ids[$i])) {
                                                        $godown_name = "";
                                                        $godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $godown_ids[$i], 'godown_name');
                                                        if(!empty($godown_name) && $godown_name != $GLOBALS['null_value']) {
                                                            echo $obj->encode_decode('decrypt', $godown_name);
                                                        }
                                                    }
                                                ?>
                                                <input type="hidden" name="godown_id[]" value="<?php if(!empty($godown_ids[$i])) { echo $godown_ids[$i]; } ?>">
                                            </th>

                                            <th class="text-center px-2 py-2">
                                                <?php
                                                    if(!empty($product_ids[$i])) {
                                                        $product_name = "";
                                                        $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'product_name');
                                                        if(!empty($product_name) && $product_name != $GLOBALS['null_value']) {
                                                            echo $obj->encode_decode('decrypt', $product_name);
                                                        }
                                                    }
                                                ?>
                                                <input type="hidden" name="product_id[]" value="<?php if(!empty($product_ids[$i])) { echo $product_ids[$i]; } ?>"><br>
                                            
                                            </th>
                                            <?php if($material_type == "1"){ ?>
                                                <th class="text-center px-2 py-2">
                                                <?php 
                                                $gsm[$i] = $obj->getTableColumnValue($GLOBALS['gsm_table'],'gsm_id',$gsm[$i],'gsm_id');
                                                $gsm_names[$i] = $obj->getTableColumnValue($GLOBALS['gsm_table'],'gsm_id',$gsm[$i],'gsm_name');
                                                if(!empty($gsm_names[$i]) && $gsm_names[$i] !='NULL')
                                                {
                                                    echo $gsm_names[$i] = $obj->encode_decode("decrypt",$gsm_names[$i]);
                                                }
                                                ?>
                                                <input type="hidden" name="gsm[]" class="form-control shadow-none" value="<?php if(!empty($gsm[$i])) { echo $gsm[$i]; } ?>">
                                                <input type="hidden" name="gsm_name[]" class="form-control shadow-none" value="<?php if(!empty($gsm_names[$i])) { echo $gsm_names[$i]; } ?>" >
                                                    
                                                </th>
                                                <th class="text-center px-2 py-2">
                                                <?php 
                                                $reels[$i] = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$reels[$i],'reel_id');
                                                $reel_names[$i] = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$reels[$i],'reel_name');
                                                if(!empty($reel_names[$i]) && $reel_names[$i] !='NULL')
                                                {
                                                    echo $reel_names[$i] = $obj->encode_decode("decrypt",$reel_names[$i]);
                                                }
                                                ?>
                                                <input type="hidden" name="reel[]" class="form-control shadow-none" value="<?php if(!empty($reels[$i])) { echo $reels[$i]; } ?>">
                                                <input type="hidden" name="reel_name[]" class="form-control shadow-none" value="<?php if(!empty($reel_names[$i])) { echo $reel_names[$i]; } ?>" >
                                                    
                                                </th>                                                
                                            <?php } ?> 
                                            <th class="text-center px-2 py-2">
                                                <?php
                                                $show_button = 0;$can_delete = 'true';                                                   
                                                $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                                if($material_type == "1"){
                                                    if(!empty($overall_reels)){ ?>
                                                    <div><?php if(!empty($overall_reels[$i])) { echo $overall_reels[$i]; } ?></div>    
                                                    <input type="hidden" name="overall_reels[]" class="form-control shadow-none" value="<?php if(!empty($overall_reels[$i])) { echo $overall_reels[$i]; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);">                                    
                                                    <?php 
                                                    for ($j = 0; $j < $overall_reels[$i]; $j++) {
                                                        if (isset($reelno[$index])) {
                                                            $checkreelno = $obj->checkReelNo('checkingReelNo',$godown_ids[$i],$product_ids[$i],$gsm[$i],$reels[$i],$reelno[$index],$show_purchase_entry_id);
                                                            if(!empty($checkreelno)){
                                                                $can_delete = 'false';
                                                            }
                                                    ?>   
                                                        <div class="d-flex">
                                                            <div class="form-group">
                                                                <div class="form-label-group in-border">
                                                                    <input type="text" id="" name="reelno[]" class="form-control shadow-none" value="<?php echo $reelno[$index] ?>" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',12,'');" required="" <?php if(!empty($checkreelno)){ ?>readonly<?php } ?>>
                                                                    <label style="font-size:11px">Reel No</label>
                                                                </div>
                                                            </div> 
                                                            <div class="form-group">
                                                                <div class="form-label-group in-border">
                                                                    <input type="text" id="" name="reelweight[]" class="form-control shadow-none" value="<?php echo $reelweight[$index] ?>" style="width:90px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="" <?php if(!empty($checkreelno)){ ?>readonly<?php } ?>>
                                                                    <label style="font-size:11px">Reel Weight</label>
                                                                </div>
                                                            </div> 
                                                        </div>                    
                                                    <?php
                                                             $index++;
                                                        }
                                                    }
                                                        $current_inward_stock = $obj->getInwardQty($show_purchase_entry_id,$godown_ids[$i],$product_ids[$i],'',$gsm[$i],$reels[$i],'','',$material_type,'1');
                                                        $current_outward_stock = $obj->getOutwardQty($show_purchase_entry_id,$godown_ids[$i],$product_ids[$i],'',$gsm[$i],$reels[$i],'','',$material_type,'1');                                                            
                                                        if($current_inward_stock >= $current_outward_stock) {
                                                            $show_button = 1;
                                                        }

                                                    ?>
                                                <?php } }else{ 
                                                        $current_inward_stock = $obj->getInwardQty($show_purchase_entry_id,$godown_ids[$i],$product_ids[$i],$unit_ids[$i],'','','','',$material_type,'1');
                                                        $current_outward_stock = $obj->getOutwardQty($show_purchase_entry_id,$godown_ids[$i],$product_ids[$i],$unit_ids[$i],'','','','',$material_type,'1');                                                            
                                                        // echo $current_inward_stock;
                                                        // echo "|||";
                                                        // echo $current_outward_stock;
                                                        if($current_inward_stock >= $current_outward_stock) {
                                                            $show_button = 1;
                                                        }
                                                    ?>
                                                    <input type="text" name="quantity[]" class="form-control shadow-none" value="<?php if(!empty($quantity[$i])) { echo $quantity[$i]; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);">
                                                <?php } ?>
                                            </th>
                                            <?php
                                            if($material_type == "1"){ ?>
                                            <th class="text-center px-2 py-2">
                                                    <input type="text" name="quantity[]" class="form-control shadow-none" value="<?php if(!empty($quantity[$i])) { echo $quantity[$i]; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);" style="width: 60px;">                            
                                            </th>
                                            <?php } ?>
                                            <?php
                                            if($material_type == "2" || $material_type == "3" || $material_type == "1"){ ?>
                                                <th class="text-center px-2 py-2">
                                                <?php 
                                                $unit_ids[$i] = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$i],'unit_id');
                                                $unit_names[$i] = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$i],'unit_name');

                                                if(!empty($unit_names[$i]) && $unit_names[$i] !='NULL')
                                                {
                                                    echo $unit_names[$i] = $obj->encode_decode("decrypt",$unit_names[$i]);
                                                }
                                                ?>
                                                <input type="hidden" name="unit_id[]" class="form-control shadow-none" value="<?php if(!empty($unit_ids[$i])) { echo $unit_ids[$i]; } ?>">
                                                <input type="hidden" name="unit_name[]" class="form-control shadow-none" value="<?php if(!empty($unit_names[$i])) { echo $unit_names[$i]; } ?>" >
                                                    
                                                </th>
                                            <?php } ?>
                                            
                                            <td>
                                                <div class="form-group mb-1">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" id="name" name="rate[]" onkeyup="ProductRowCheck(this);" class="form-control shadow-none" style="width: 150px;" value="<?php if(!empty($rates[$i])){ echo $rates[$i]; }?>" required>
                                                        <p class="tax_element text-success final_rate inclusiv_final_rate fw-bold"><?php if(!empty($final_rate[$i])){ echo "Final Rate : ".$final_rate[$i]; } ?></p>
                                                        <input type="hidden" name="final_rate[]" class="form-control shadow-none" value="<?php if(!empty($rates[$i])) { echo $rates[$i]; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" >
                                                        <?php
                                                            if($material_type == "1"){
                                                                if(!empty($per)){
                                                        ?>
                                                            <input type="hidden" name="per[]" class="form-control shadow-none" value="<?php if(!empty($per[$i])) { echo $per[$i]; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');">                                                   
                                                            <br>Per : 
                                                            <?php if(!empty($per[$i])){ echo $per[$i]; } ?>
                                                        <?php }  } ?>
                                                    </div>
                                                </div> 
                                            </td>
                                            
                                            <td class="tax_element <?php if($tax_option != '1'){ ?> d-none  <?php }?>">
                                                <div class="form-group">
                                                    <div class="form-label-group in-border mb-0">
                                                        <select class="select2 select2-danger" name="product_tax[]" data-dropdown-css-class="select2-danger" style="width: 100%;"  onchange="ProductRowCheck(this);ShowGST();">
                                                            <option value="">Select</option>
                                                            <option value="0%" <?php if(isset($product_tax[$i])){ if($product_tax[$i] == '0%'){ ?>selected<?php } } ?>>0%</option>
                                                            <option value="5%" <?php if(isset($product_tax[$i])){ if($product_tax[$i] == '5%'){ ?>selected<?php } } ?>>5%</option>
                                                            <option value="12%" <?php if(isset($product_tax[$i])){ if($product_tax[$i] == '12%'){ ?>selected<?php } } ?>>12%</option>
                                                            <option value="18%" <?php if(isset($product_tax[$i])){ if($product_tax[$i] == '18%'){ ?>selected<?php } } ?>>18%</option>
                                                            <option value="28%" <?php if(isset($product_tax[$i])){ if($product_tax[$i] == '28%'){ ?>selected<?php } } ?>>28%</option>
                                                        </select>
                                                        <label>Tax</label>
                                                    </div>
                                                </div> 
                                            </td>
                                           
                                            <td>
                                                <p class="amount"><?php if(!empty($amount[$i])){ echo number_format($amount[$i],2); } ?></p>
                                                <input type="hidden" id="amount[]" name="amount[]" value="<?php if(!empty($amount[$i])){ echo $amount[$i]; }?>" class="form-control shadow-none">
                                            </td>
                                            <td class="text-center px-2 py-2">
                                                <?php
                                                $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                                if($show_button == '1' && $can_delete == "true") {
                                                        ?>
                                                        <button class="btn btn-danger" type="button" onclick="Javascript:DeletePurchaseRow('<?php if(!empty($product_count)) { echo $product_count; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
                                                        <?php
                                                }else{
                                                    ?>
                                                        <span class="text-danger" style="font-weight:bold!important;">Can't Delete</span>                                                                     
                                                    <?php
                                                }            
                                                ?>                                                
                                            </td>
                                        </tr>
                                        <?php
                                        $product_count --;
                                    }
                                } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td class="text-right h6 subtotal_amount"> Total : </td>
                                    <td class="text-right h6 sub_total"></td>     
                                    <td></td>                               
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
             <div class="col-lg-5 border-end fw-bold p-3" style="border: 1px solid #dee2e6;">
                </div>
                <div class="col-lg-6 fw-bold p-3 " style="border: 1px solid #dee2e6;">
                    <div class="ps-lg-2 pl-4 pe-4 pt-3 pb-3" >
                        <div class="row">
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" name="discount_name" class="form-control"
                                            value="<?php if (!empty($discount_name)) echo $discount_name; ?>" 
                                            placeholder="Discount Name">
                                        <label class="f-10">Enter Discount</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-3 mb-2">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="discount" name="discount" onkeyup="Javascript:checkDiscount();" 
                                            class="form-control shadow-none" 
                                            value="<?php if (!empty($discount)) echo $discount; ?>" 
                                            placeholder="Rupees / %" required>
                                        <label class="f-10">Rs / %</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-3 mb-2 d-flex align-items-center justify-content-end">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-currency-rupee me-1"></i>
                                    <p class="mb-0 discount_value"></p>
                                </div>
                            </div>

                            <div class="col-12 mt-2">
                                <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                    <div class="font-weight-bold">Total Amount</div>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-currency-rupee me-1"></i>
                                        <p class="mb-0 discounted_total"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row charges_row border-top my-2 div_charges">
                            <div class="col-4 col-lg-4 pt-2">
                                <div class="form-group">
                                    <input type="text" name="charges_id[]" value="<?php if(!empty($charges_id)) { echo $charges_id; } ?>" class="form-control shadow-none" placeholder="Charges" onchange="Javascript:checkCharges();">
                                </div>
                            </div>
                            <div class="col-4 col-lg-5 pt-2">
                                <div class="form-label-group in-border">
                                    <div class="input-group">
                                        <input type='hidden' name='hidden_charges[]' id='hidden_charges' value="<?php if(!empty($charges_tax)){ echo $charges_tax; } ?>">                                        
                                        <input type="text"  name="charges_value[]" onkeyup="Javascript:CheckCharges();" value="<?php if(!empty($charges_value)) { echo $charges_value; } ?>" class="form-control shadow-none">
                                        <div class="input-group-append charges_tax <?php if($gst_option == 0) { ?> d-none <?php } ?>" style="width:50%!important;">
                                                <select name="charges_tax[]"  class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" onChange="Javascript:checkGST();">
                                                    <option value="" >select tax</option>       
                                                    <?php
                                                    for($c=0; $c < count($charges_tax_array); $c++) {
                                                        if(!empty($charges_tax_array[$c]) && $charges_tax_array[$c] != $GLOBALS['null_value']) {
                                                            ?>
                                                            <option value="<?php echo $charges_tax_array[$c]; ?>" <?php if(isset($charges_tax)){ if(!empty($charges_tax_array[$c]) && $charges_tax_array[$c] == $charges_tax) { ?>selected<?php } } ?>>
                                                                <?php
                                                                    echo $charges_tax_array[$c];
                                                                ?>
                                                            </option>
                                                            <?php
                                                        }
                                                    }
                                                    
                                                ?>                                                                                             
                                                </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-3 pt-3 pb-3">
                                <div class="form-group">
                                    <div class="form-label-group in-border d-flex justify-content-end">
                                        <!-- <input type="text" id="discounted_total" name="discounted_total" class="form-control shadow-none discounted_total" placeholder="" required> -->
                                        <i class="bi bi-currency-rupee"></i><p class="charges_total"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-12 d-flex p-0">
                                <div class="col-lg-8 col-8 p-2 font-weight-bold">
                                    Total Amount
                                </div>
                                <div class="col-lg-4 col-3 d-flex justify-content-end pb-2 text-right">
                                    <i class="bi bi-currency-rupee"></i><p class="charges_sub_total"></p>
                                </div>
                            </div>
                        </div>

                        <div class="sgst d-none">
                            <div class="col-lg-12 col-12 d-flex p-0">
                                <div class="col-lg-8 col-8 cgst_tax_value  font-weight-bold">
                                    CGST
                                </div>
                                <div class="col-lg-4 col-3 text-right d-flex justify-content-end p-0 d-flex">
                                    <i class="bi bi-currency-rupee"></i> <p class="sgst_value"> </p>
                                </div>
                            </div>
                        </div>
                        <div class="cgst d-none">
                            <div class="col-lg-12 col-12 d-flex p-0">
                                <div class="col-lg-8 col-8 sgst_tax_value  font-weight-bold">
                                    SGST
                                </div>
                                <div class="col-lg-4 col-3 text-right d-flex justify-content-end p-0 d-flex" >
                                    <i class="bi bi-currency-rupee"></i> <p class="cgst_value"> </p>
                                </div>
                            </div>
                        </div>
                        <div class="igst d-none">
                            <div class="col-lg-12 col-12 d-flex p-0">
                                <div class="col-lg-8 col-8 igst_tax_value  font-weight-bold">
                                    IGST
                                </div>
                                <div class="col-lg-4 col-3 text-right justify-content-end p-0 d-flex">
                                    <i class="bi bi-currency-rupee"></i> <p class="igst_value"> </p>
                                </div>
                            </div>
                        </div>
                        <div class="border-top my-2"></div>
                        <div class="total_tax d-none ">
                            <div class="col-lg-12 col-12 d-flex p-0">
                                <div class="col-lg-8 col-8  font-weight-bold">Total Tax  </div>
                                <div class="col-lg-4 col-3 text-right justify-content-end p-0 d-flex">
                                    <i class="bi bi-currency-rupee"></i><p class="total_tax_value"> </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-12 d-flex p-0">
                            <div class="col-lg-6 col-8">
                                <div class="form-check">
                                    <input class="form-check-input" onclick="Javascript:CheckRoundOff(this)" name="round_off" type="checkbox" value="<?php if(!empty($round_off)){ echo $round_off; } ?>" id="flexCheckDefault1" <?php if($round_off == '1'){ ?>checked<?php } ?>>
                                    <label class="form-check-label" for="flexCheckDefault1">Auto Round Off</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-4 text-right" id="round_off_div">
                                <div class="form-group">
                                    <div class="form-label-group in-border">
                                        <div class="input-group">
                                            <div class="input-group-append" style="width:50%!important;">
                                                <select name="round_off_type" onchange="Javascript:CalRoundOff();" class="select2 select2-danger select2-hidden-accessible" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                                    <option value="">Select</option>
                                                    <option value="1" <?php if($round_off_type == '1'){ ?>selected<?php } ?>>Add</option>
                                                    <option value="2" <?php if($round_off_type == '2'){ ?>selected<?php } ?>>Subtract</option>
                                                </select>
                                            </div>
                                            <input type="text" id="" onKeyup="Javascript:CalRoundOff()" onfocus="Javascript:KeyboardControls(this,'number','2',1);" name="round_off_value" value="<?php if(!empty($round_off_type)){ echo $round_off_value; } ?>" class="form-control shadow-none">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-12 d-flex p-0">
                            <div class="col-lg-8 col-8 p-2 font-weight-bold">
                                Total Amount
                            </div>
                            <div class="col-lg-4 col-3 d-flex justify-content-end p-0 text-right">
                                <i class="bi bi-currency-rupee"></i><p class="overall_total"></p>
                                <input type="hidden" name="overall_total" class="overall_totalround_off" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 py-3 text-center">
                    <button class="btn btn-dark" type="button" onClick="Javascript:SaveModalContent('purchase_invoice_form', 'purchase_entry_changes.php', 'purchase_entry.php');"> Submit </button>
                </div>
            </div>
            <script src="include/select2/js/select2.min.js"></script>
            <script src="include/select2/js/select.js"></script>
            <script>
                jQuery(document).ready(function(){
                    <?php 
                        if(!empty($show_purchase_entry_id)) { ?>
                        checkDiscount();
                        calTotal();
                        CheckRoundOff('<?php echo $round_off; ?>')
                        <?php }
                    ?>
                });
            </script>
            <script>
            function SubmitWithPayment() {
                $('#PaymentUpdation').val('1');
            }

            function SubmitWithOutPayment() {
                $('#PaymentUpdation').val('0');
            }
        </script> 
        <?php
    } 
    if(isset($_POST['page_number'])) {
		$page_number = $_POST['page_number'];
		$page_limit = $_POST['page_limit'];
		$page_title = $_POST['page_title'];
        
        $from_date = ""; $to_date = ""; $search_text = ""; $party_id = "";
        $show_bill = 0;$show_draft_bill = 0;$material_type = "";
        if(isset($_POST['from_date'])) {
            $from_date = $_POST['from_date'];
        }
        if(isset($_POST['to_date'])) {
            $to_date = $_POST['to_date'];
        }
        if(isset($_POST['show_bill'])) {
            $show_bill = $_POST['show_bill'];
        }
        if(isset($_POST['show_draft_bill'])) {
            $show_draft_bill = $_POST['show_draft_bill'];
        }
        if(isset($_POST['search_text'])) {
            $search_text = $_POST['search_text'];
        }

        if(isset($_POST['party_id']))
        {
               $party_id = $_POST['party_id'];
        }
        if(isset($_POST['material_types']))
        {
               $material_type = $_POST['material_types'];
        }
        $total_records_list = array();
        $total_records_list = $obj->getPurchaseList($from_date, $to_date, $search_text,$show_bill,$party_id,$material_type);
        
        if(!empty($search_text)) {
            $search_text = strtolower($search_text);
            $list = array();
            if(!empty($total_records_list)) {
                foreach($total_records_list as $val) {
                    if( (strpos(strtolower($val['purchase_entry_number']), $search_text) !== false) ) {
                        $list[] = $val;
                    }
                }
            }
            $total_records_list = $list;
        }

        $total_pages = 0;	
		$total_pages = count($total_records_list);

        $page_start = 0; $page_end = 0;
		if(!empty($page_number) && !empty($page_limit) && !empty($total_pages)) {
			if($total_pages > $page_limit) {
				if($page_number) {
					$page_start = ($page_number - 1) * $page_limit;
					$page_end = $page_start + $page_limit;
				}
			}
			else {
				$page_start = 0;
				$page_end = $page_limit;
			}
		}

		$show_records_list = array();
        if(!empty($total_records_list)) {
            foreach($total_records_list as $key => $val) {
                if($key >= $page_start && $key < $page_end) {
                    $show_records_list[] = $val;
                }
            }
        }
		
		$prefix = 0;
		if(!empty($page_number) && !empty($page_limit)) {
			$prefix = ($page_number * $page_limit) - $page_limit;
		}
        ?> 
        <?php if($total_pages > $page_limit) { ?>
            <div class="pagination_cover mt-3"> 
                <?php include("pagination.php"); ?> 
            </div> 
        <?php } ?>
        <?php
   
        $access_error = "";
        if(!empty($login_staff_id)) {
            $permission_action = $view_action;
            include('permission_action.php');
        }
        if(empty($access_error)) { ?>
            
            <table class="table nowrap cursor text-center smallfnt">
                <thead class="bg-light">
                    <tr>
                        <th>S.No</th>
                        <th>Bill Date</th>
                        <th> Bill Number</th>
                        <th>Party Name</th>
                        <th>Total Weight</th>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(!empty($show_records_list)) {
                        foreach($show_records_list as $key => $list) {
                            $index = $key + 1;
                            if(!empty($prefix)) { $index = $index + $prefix; }   
                            ?>
                            <tr>
                                <td class="ribbon-header" style="cursor:default;">
                                    <?php echo $index; ?>
                                </td>
                                <td>
                                    <?php
                                        if(!empty($list['purchase_entry_date'])) {
                                            echo date('d-m-Y', strtotime($list['purchase_entry_date']));
                                        }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                        if(!empty($list['purchase_entry_number']) && $list['purchase_entry_number'] != $GLOBALS['null_value']) {
                                            echo $list['purchase_entry_number'];
                                        }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                        if(!empty($list['party_name_mobile_city']) && $list['party_name_mobile_city'] != $GLOBALS['null_value']) {
                                            echo ($obj->encode_decode('decrypt', $list['party_name_mobile_city']));
                                        }
                                        else {
                                            echo '-';
                                        }
                                    
                                    if(!empty($list['cancelled'])) {
                                        ?>
                                                <br><span style="color: red;">Cancelled</span>
                                        <?php	
                                    }	 
                                    ?>
                                    <p style="padding-top:10px;font-size:10px;">
                                        <?php
                                        if(!empty($list['creator_name'])) {
                                            $list['creator_name'] = $obj->encode_decode('decrypt', $list['creator_name']);
                                            echo " Creator : ". $list['creator_name'];
                                        }
                                        ?>   
                                    </p>
                                </td>
                                <td>
                                    <?php
                                        if(!empty($list['total_qty'])) {
                                            if($list['material_type'] == '1'){
                                                echo number_format(array_sum(explode(",", $list['total_qty'])),2);
                                            }else{
                                                echo '-';
                                            }
                                        }
                                        else {
                                            echo '-';
                                        }
                                    ?>

                                </td>
                                <td>
                                    <?php
                                        if(!empty($list['overall_reels'])) {
                                            if($list['material_type'] == '1'){
                                                echo number_format(array_sum(explode(",", $list['overall_reels'])),2);
                                            }else{
                                                echo number_format(array_sum(explode(",", $list['total_qty'])),2);

                                            }
                                        }
                                        else {
                                            echo '-';
                                        }
                                    ?>

                                </td>

                                <td>
                                    <?php
                                        if(!empty($list['total_amount'])) {
                                            echo number_format($list['total_amount'],2);
                                        }
                                        else {
                                            echo '-';
                                        }
                                    ?>
                                </td>
                                <td>
                                <?php 
                                    $edit_access_error = "";
                                    if(!empty($login_staff_id)) {
                                        $permission_action = $edit_action;
                                        include('permission_action.php');
                                    }
                                    $delete_access_error = "";
                                    if(!empty($login_staff_id)) {
                                        $permission_action = $delete_action;
                                        include('permission_action.php');
                                    }
                                ?>

                                    <div class="dropdown">
                                        <button class="btn btn-dark show-button py-1 px-2" type="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                            <li>
                                                <a class="dropdown-item" style="cursor:pointer;"  target="_blank" href="reports/rpt_purchase_entry_a4.php?view_purchase_entry_id=<?php if(!empty($list['purchase_entry_id'])) { echo $list['purchase_entry_id']; } ?>"><i class="fa fa-print"></i>&ensp;Print</a>
                                            </li>
                                            <?php 
                                                if(empty($edit_access_error) && $list['deleted'] == '0' && $list['cancelled'] == '0') {
                                                    ?>
                                                    <li>
                                                        <a class="dropdown-item" href="Javascript:ShowModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['purchase_entry_id'])) { echo $list['purchase_entry_id']; } ?>');"><i class="fa fa-pencil"></i> &ensp;Edit</a>
                                                    </li>
                                                    <?php
                                                } 
                                            ?>  
                                                <?php 
                                                if(empty($delete_access_error) && $list['deleted'] == '0' && $list['cancelled'] == '0') {
                                                    ?>
                                                        <li>
                                                            <a class="dropdown-item" href="Javascript:DeleteModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['purchase_entry_id'])) { echo $list['purchase_entry_id']; } ?>');"><i class="fa fa-trash"></i> &ensp;  Delete</a>
                                                        </li>  
                                                    <?php
                                                } 
                                            ?>  
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        }
                    }
                    else {
                        ?>
                        <tr>
                            <td colspan="7" class="text-center">Sorry! No records found</td>
                        </tr>
                    <?php 
                        } 
                    ?>
                </tbody>
            </table>                
            <?php	
        }
	}

    if(isset($_REQUEST['edit_id'])) 
    {
        $purchase_entry_date = ""; $purchase_entry_date_error = "";$purchase_bill_date = ""; $purchase_bill_date_error = ""; $purchase_entry_number = ""; $purchase_entry_number_error = "";$party_id = ""; $party_id_error = ""; $gst_option = ""; $gst_option_error = ""; $tax_type = ""; $tax_type_error = "";$tax_option = ""; $tax_option_error = ""; $overall_tax =""; $product_ids = array(); $quantity = array(); $types = array(); $unit_id =array(); $total_qty = array();$rates = array(); $per = $overall_reels = array(); $per_type =array(); $final_rate =array(); $product_amount =array(); $brand_error = ""; $product_error = ""; $product_names = array(); $amount =array(); $cgst_value = 0; $sgst_value = 0; $igst_value = 0; $round_off = ""; $sub_total = 0; $total_amount = 0; $total_tax_value = 0; $overall_tax ="";$unit_id = "";$unit_ids = array(); $unit_id =""; $unit_id_error =""; $gst_option ="";  $product_tax =array(); $charges_tax =array(); $terms_and_condition =""; $subunit_need =array();
        $company_state = ""; $party_state = ""; $draft = 0; $payment_updation = 0;
        $conversion_id =""; $per_rate =array();$charges_id = array(); $charges_names = array();
        $charges_values = array(); $charges_type = array(); $charges_total = array();  $is_discount =""; $discount_name = "";
        $valid_purchase = ""; $form_name = "purchase_invoice_form"; $edit_id = ""; $discount_value =""; $discounted_total =0;

        $godown_type =""; $godown_type_error=""; $godown_ids ="";  $godown_ids = array(); $godown_id_error = "";
        $material_type = "";$gsm="";$reel="";$reelno = "";$reelweight="";$stock_unique_ids = array();
        $material_type_error = "";

        if(isset($_POST['material_type_input'])){
            $material_type = $_POST['material_type_input'];
            if(empty($material_type))
            {
                $material_type_error ="Select Material Type";
            }
            if(!empty($material_type_error)) {
                if(!empty($valid_purchase)) {
                    $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'material_type', $material_type_error, 'select');
                }
                else {
                    $valid_purchase = $valid->error_display($form_name, 'material_type', $material_type_error, 'select');
                }
            }

        }

        if(isset($_POST['edit_id'])) {
            $edit_id = $_POST['edit_id'];
            $edit_id = trim($edit_id);
        }

        $purchase_entry_date = $_POST['purchase_entry_date'];
        $purchase_entry_date = trim($purchase_entry_date);
        $purchase_entry_date_error = $valid->common_validation($purchase_entry_date, 'Entry Date', '1');
        if(!empty($purchase_entry_date_error)) {
            if(!empty($valid_purchase)) {
                $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'purchase_entry_date', $purchase_entry_date_error, 'text');
            }
            else {
                $valid_purchase = $valid->error_display($form_name, 'purchase_entry_date', $purchase_entry_date_error, 'text');
            }
        }

        $purchase_bill_date = $_POST['purchase_bill_date'];
        $purchase_bill_date = trim($purchase_bill_date);
        $purchase_bill_date_error = $valid->common_validation($purchase_bill_date, 'Bill Date', '1');
        if(!empty($purchase_bill_date_error)) {
            if(!empty($valid_purchase)) {
                $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'purchase_bill_date', $purchase_bill_date_error, 'text');
            }
            else {
                $valid_purchase = $valid->error_display($form_name, 'purchase_bill_date', $purchase_bill_date_error, 'text');
            }
        }

        $purchase_entry_number = $_POST['purchase_entry_number'];
        $purchase_entry_number = trim($purchase_entry_number);
        $purchase_entry_number_error = $valid->valid_address($purchase_entry_number, 'Bill Number', '1','25');
        if(empty($purchase_entry_number_error) && strlen($purchase_entry_number) > 25) {
            $purchase_entry_number_error = "Only 25 characters allowed";
        }
        if(!empty($purchase_entry_number_error)) {
            if(!empty($valid_purchase)) {
                $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'purchase_entry_number', $purchase_entry_number_error, 'text');
            }
            else {
                $valid_purchase = $valid->error_display($form_name, 'purchase_entry_number', $purchase_entry_number_error, 'text');
            }
        }
        if(isset($_POST['godown_type']))
        {
            $godown_type = $_POST['godown_type'];
            if(empty($godown_type))
            {
                $godown_type_error ="Select Godown Type";
            }
            if(!empty($godown_type_error)) {
                if(!empty($valid_purchase)) {
                    $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'godown_type', $godown_type_error, 'select');
                }
                else {
                    $valid_purchase = $valid->error_display($form_name, 'godown_type', $godown_type_error, 'select');
                }
            }
        }    
        if(isset($_POST['party_id']))
        {
            $party_id = $_POST['party_id'];
            $party_id = trim($party_id);
            if(!empty($party_id)) {
                $party_unique_id = "";
                $party_unique_id = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'id');
                if(!preg_match("/^\d+$/", $party_unique_id)) {
                    $party_id_error = "Invalid Party";
                }
            }
            else
            {
                $party_id_error ="Select the party ";
            }   
        }
        
        if(!empty($party_id_error)) {
            if(!empty($valid_purchase)) {
                $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'party_id', $party_id_error, 'select');
            }
            else {
                $valid_purchase = $valid->error_display($form_name, 'party_id', $party_id_error, 'select');
            }
        }

        if(isset($_POST['gst_option']))
        {
            $gst_option = $_POST['gst_option'];
            $gst_option = trim($gst_option);
            $gst_option_error = $valid->common_validation($gst_option, 'GST option', 'select');
            if(empty($gst_option_error)) {
                if($gst_option != '1' && $gst_option != '2') {
                    $gst_option_error = "Invalid GST option";
                }
            }
        }
        
        if(!empty($gst_option_error)) {
            if(!empty($valid_purchase)) {
                $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'gst_option', $gst_option_error, 'text');
            }
            else {
                $valid_purchase = $valid->error_display($form_name, 'gst_option', $gst_option_error, 'text');
            }
        }

        if($gst_option == '1') {
            $tax_type = $_POST['tax_type'];
            $tax_type = trim($tax_type);
            $tax_type_error = $valid->common_validation($tax_type, 'Tax Type', 'select');
            if(empty($tax_type_error)) {
                if($tax_type != '1' && $tax_type != '2') {
                    $tax_type_error = "Invalid Tax Type";
                }
            }
            if(!empty($tax_type_error)) {
                if(!empty($valid_purchase)) {
                    $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'tax_type', $tax_type_error, 'select');
                }
                else {
                    $valid_purchase = $valid->error_display($form_name, 'tax_type', $tax_type_error, 'select');
                }
            }

            $tax_option = $_POST['tax_option'];
            $tax_option = trim($tax_option);
            $tax_option_error = $valid->common_validation($tax_option, 'Tax Option', 'select');
            if(empty($tax_option_error)) {
                if($tax_option != '1' && $tax_option != '2') {
                    $tax_option_error = "Invalid Tax Option";
                }
            }
            if(!empty($tax_option_error)) {
                if(!empty($valid_purchase)) {
                    $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'tax_option', $tax_option_error, 'select');
                }
                else {
                    $valid_purchase = $valid->error_display($form_name, 'tax_option', $tax_option_error, 'select');
                }
            }

            if($tax_type == '2') {
                if(isset($_POST['overall_tax'])) {
                    $overall_tax = $_POST['overall_tax'];
                    $overall_tax = trim($overall_tax);
                }
            }
        }else{
            $overall_tax = $GLOBALS['null_value']; 
        }

        if(isset($_POST['company_state'])) {
            $company_state = $_POST['company_state'];
            $company_state = trim($company_state);
        }
        if(isset($_POST['party_state'])) {
            $party_state = $_POST['party_state'];
            $party_state = trim($party_state);
        }

        // if(isset($_POST['godown_id'])) {
        //     $godown_id = $_POST['godown_id'];
        // }
       
        if(isset($_POST['product_id'])) {
            $product_ids = $_POST['product_id'];
        }
        if(isset($_POST['overall_reels'])) {
            $overall_reels = $_POST['overall_reels'];
        }
        if(isset($_POST['per'])) {
            $per = $_POST['per'];
        }
        if(isset($_POST['quantity'])) {
            $quantity = $_POST['quantity'];
        }
        if(isset($_POST['total_qty'])) {
            $total_qty = $_POST['total_qty'];
        }
        if(isset($_POST['rate']))
        {
            $rates = $_POST['rate'];
        }
      
        if(isset($_POST['product_tax']))
        {
            $product_tax = $_POST['product_tax'];
        }
        // print_r($_POST['charges_tax']);
        if(isset($_POST['charges_tax']))
        {
            $charges_tax = $_POST['charges_tax'];
        }
        
        if(isset($_POST['unit_id']))
        {
            $unit_ids = $_POST['unit_id'];
        }
        if(isset($_POST['final_rate']))
        {
            $final_rate = $_POST['final_rate'];
        }
        if(isset($_POST['gsm'])){
            $gsm = $_POST['gsm'];
        }
        if(isset($_POST['reel'])){
            $reel = $_POST['reel'];
        }
        if(isset($_POST['reelno'])){
            $reelno = $_POST['reelno'];
        }
        if(isset($_POST['reelweight'])){
            $reelweight = $_POST['reelweight'];
        }
        if(empty($edit_id)){           
            if($godown_type == '1')
            {
                $gdwn_id = $_POST['overall_godown_id'];
                for($i=0;$i<count($product_ids);$i++)
                {
                    $godown_ids[$i] = $gdwn_id;
                }
            }
            else
            {
                if(isset($_POST['godown_id']))
                {
                    $godown_ids = $_POST['godown_id'];
                }
            }
          
            if(!empty($godown_id_error)) {
                if(!empty($valid_purchase)) {
                    $valid_purchase = $valid_purchase." ".$valid->error_display($form_name, 'godown_id', $godown_id_error, 'select');
                }
                else {
                    $valid_purchase = $valid->error_display($form_name, 'godown_id', $godown_id_error, 'select');
                }
            }
        }else{
            if(isset($_POST['godown_id'])) {
                $godown_ids = $_POST['godown_id'];
            }
        }        
        $stock_error = 0; $valid_stock = "";
        $final_rate =array(); $rate_per_unit =array();$unit_names = array();$gsm_names = array();$reel_names = array();$index=0;$used_reels = [];
        if(!empty($product_ids)) {
            for($i=0; $i < count($product_ids); $i++) {
                if(!empty($godown_ids))
                {
                    $godown_name[$i] = $obj->getTableColumnValue($GLOBALS['godown_table'],'godown_id',$godown_ids[$i],'godown_name');
                }

                $product_ids[$i] = trim($product_ids[$i]);
                $product_unique_id = "";
                $product_unique_id = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'id');
                if(preg_match("/^\d+$/", $product_unique_id)) {
                    $product_name = "";
                    $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'product_name');
                    $product_names[$i] = $product_name;
                    $unit_name = "";$gsm_name = ""; $reel_name = "";
                    if($material_type == "1"){
                        $gsm[$i] = trim($gsm[$i]);
                        $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm[$i], 'gsm_name');
                        $gsm_names[$i] = $gsm_name;

                        $reel[$i] = trim($reel[$i]);
                        $reel_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel[$i], 'reel_name');
                        $reel_names[$i] = $reel_name;
                    }else{
                        $unit_ids[$i] = trim($unit_ids[$i]);
                        $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $unit_ids[$i], 'unit_name');
                        $unit_names[$i] = $unit_name; 
                    }
                    $quantity[$i] = trim($quantity[$i]);
                    if(!empty($quantity[$i])) {
                        $change_rate = $rates[$i];
                        if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $quantity[$i]) && $quantity[$i] <= 99999) 
                        {
                            $original_rate = 0;
                            $total_qty[$i] = $quantity[$i]; 
                            if($material_type == "1"){
                                $original_rate = trim($rates[$i]);
                                $rates[$i] = $original_rate / $per[$i];
                            }else{
                                $rates[$i] = trim($rates[$i]);
                            }

                                   
                            if(!empty($rates[$i])) {
                                if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $rates[$i]) && $rates[$i] <= 99999) 
                                {  
                                    $final_rate[$i] = $rates[$i];
                                    if($gst_option == '1')
                                    {
                                        if($tax_option == '2')
                                        {
                                            
                                            $tax ="";
                                            if($tax_type == '1')
                                            {
                                                $tax= $product_tax[$i];
                                            }
                                            else
                                            {
                                                $tax = $overall_tax;
                                            }
                                            if($tax != ''){
                                                $tax = trim(str_replace("%", "",$tax));
                                                $final_rate[$i] = $final_rate[$i]-($final_rate[$i] * $tax)/($tax + 100);                                            
                                            }
                                            else{
                                                    $product_error = "Invalid Tax in Product - ".($obj->encode_decode('decrypt', $product_name));                                                                                                                                            
                                            }
                                        }
                                    }
                                    if(!empty($final_rate[$i]))
                                    {
                                        $final_rate[$i] = floor($final_rate[$i] * 100) / 100;
                                        
                                    }
                                    // echo $final_rate[$i];
                                    // if(!empty($final_rate[$i]) && !empty($quantity[$i]))
                                    // {
                                    //     $rate_per_unit[$i] = $final_rate[$i];
                                    //     $product_amount[$i] = $final_rate[$i] * $quantity[$i];
                                    //     $amount[$i] = $product_amount[$i];
                                    // }
                                    // $sub_total += $product_amount[$i];
                                    if(!empty($final_rate[$i]) && !empty($quantity[$i]))
                                    {
                                        // $final_rate[$i] = number_format($final_rate[$i],2);
                                        // $final_rate[$i] = str_replace(",","",$final_rate[$i]);
                                        // echo $final_rate[$i]." * ".$quantity[$i]."=";
                                        $rate_per_unit[$i] = $final_rate[$i];
                                        $product_amount[$i] = $final_rate[$i] * $quantity[$i];
                                        $amount[$i] = $product_amount[$i];
                                    }
                                    // echo $product_amount[$i]."<br>";
                                    $sub_total += $product_amount[$i];
                                    if($material_type == "1"){
                                        $total_reel_weight = 0;
                                        $counting = 1;
                                        $reel_weight_check = 0;
                                        for($j = 0; $j < $overall_reels[$i]; $j++){
                                            if(!empty($reelno[$index])){
                                                if(!empty($reelweight[$index])){
                                                    if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $reelno[$index])) 
                                                    {
                                                        if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $reelweight[$index])){
                                                            $reel_weight_check += $reelweight[$index];
                                                            if (in_array($reelno[$index], $used_reels)) {
                                                                $product_error = "Duplicate Reel No found: " . $reelno[$index] . " in Product - " . ($obj->encode_decode('decrypt', $product_name)) . '. In ' . $counting . ' Line';
                                                                // $valid_purchase = $valid_purchase." ".$valid->row_error_display($form_name, 'rate[]', $product_errors, 'text', 'product_row', ($i+1));                                                                
                                                                break;
                                                            } else {
                                                                $used_reels[] = $reelno[$index];
                                                            }                                                    
                                                            $reeluniqueId = "";$reelnocheck = "";
                                                            if(empty($edit_id)){
                                                                $reeluniqueId = $obj->getStockUniqueID('',$godown_ids[$i], $product_ids[$i], '',$gsm[$i],$reel[$i],$reelno[$index],'',$material_type,'1','');
                                                                $reelnocheck = $obj->checkReelNo($reeluniqueId,$godown_ids[$i],$product_ids[$i],$gsm[$i],$reel[$i],$reelno[$index],'');
                                                            }else{
                                                                $reeluniqueId = $obj->getStockUniqueID('',$godown_ids[$i], $product_ids[$i], '',$gsm[$i],$reel[$i],$reelno[$index],'',$material_type,'1','');
                                                                $reelnocheck = $obj->checkReelNo($reeluniqueId,$godown_ids[$i],$product_ids[$i],$gsm[$i],$reel[$i],$reelno[$index],$edit_id);                                                                
                                                                $stock_unique_ids[$index] = $obj->getStockUniqueID($edit_id,$godown_ids[$i], $product_ids[$i], '',$gsm[$i],$reel[$i],$reelno[$index],'',$material_type,'1','');
                                                            }
                                                            $total_reel_weight = $total_reel_weight + $reelweight[$index];
                                                            if(!empty($reelnocheck)){
                                                                $product_error = "Reel no ".$reelno[$index] . " already exist in Product - ".($obj->encode_decode('decrypt', $product_name)). '. In '.$counting .' Line';                                                                                                                                                    
                                                            }
                                                        }else{
                                                            $product_error = "Invalid Reel Weight in Product - ".($obj->encode_decode('decrypt', $product_name)). '. In '.$counting.' Line';                                                                                            
                                                        }
                                                    }else{
                                                        $product_error = "Invalid Reel No in Product - ".($obj->encode_decode('decrypt', $product_name)). '. In '.$counting.' Line';                                                                                                                                        
                                                    }
                                                }else{
                                                    $product_error = "Empty Reel Weight in Product - ".($obj->encode_decode('decrypt', $product_name)). '. In '.$counting.' Line';                                                                                                                                                
                                                }
                                            }else{
                                                    $product_error = "Empty Reel No in Product - ".($obj->encode_decode('decrypt', $product_name)). '. In '.$counting.' Line';                                                                                                                                                                                        
                                            }
                                            $index++;
                                            $counting++;
                                        }
                                        if(empty($product_error)){
                                            if($reel_weight_check != $quantity[$i]){
                                                $product_error = "Mis Match Reel Weight in Product - ".($obj->encode_decode('decrypt', $product_name)). ' Reel => '.$obj->encode_decode('decrypt',$reel_names[$i]).' Gsm =>'.$obj->encode_decode('decrypt',$gsm_names[$i]);
                                            }
                                        }
                                        $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                        $current_inward_stock = $obj->getInwardQty($edit_id,$godown_ids[$i],$product_ids[$i],'' ,$gsm[$i],$reel[$i],'','',$material_type,'1');
                                        $current_outward_stock = $obj->getOutwardQty($edit_id,$godown_ids[$i],$product_ids[$i],'',$gsm[$i],$reel[$i],'','',$material_type,'1');                                                            
                                        $current_inward_stock = $current_inward_stock + $total_reel_weight;
                                        $current_unit_stock = $current_inward_stock - $current_outward_stock;     
                                        // echo $obj->encode_decode('decrypt', $product_names[$i]);
                                        // echo $current_inward_stock;
                                        // echo "|||";
                                        // echo $current_outward_stock;                                               
                                        // echo "---";
                                        // echo $current_unit_stock;
                                        // echo "___";
                                        if($current_unit_stock < 0) {
                                            $valid_stock = "Stock goes to Negative for ".($obj->encode_decode('decrypt', $product_names[$i])). " Stock => ".$current_unit_stock;
                                            $stock_error = 1;                                                                
                                        }                                                                                                                

                                    }else{
                                        $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                        $current_inward_stock = $obj->getInwardQty($edit_id,$godown_ids[$i],$product_ids[$i],$unit_ids[$i] ,'','','','',$material_type,'1');
                                        $current_outward_stock = $obj->getOutwardQty($edit_id,$godown_ids[$i],$product_ids[$i],$unit_ids[$i],'','','','',$material_type,'1');                                                            
                                        $current_inward_stock = $current_inward_stock + $quantity[$i];
                                        $current_unit_stock = $current_inward_stock - $current_outward_stock;     
                                        // echo $current_inward_stock;
                                        // echo "|||";
                                        // echo $current_outward_stock;                                               
                                        // echo "---";
                                        if($current_unit_stock < 0) {
                                            $valid_stock = "Stock goes to Negative for ".($obj->encode_decode('decrypt', $product_names[$i])). " Unit => ". $obj->encode_decode('decrypt',$unit_names[$i]) . " Stock => ".$current_unit_stock;
                                            $stock_error = 1;                                                                
                                        }                                                                                                                
                                    }
                                    if(!empty($edit_id)) {
                                        if($material_type == "1"){
                                        }else{
                                            $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$godown_ids[$i], $product_ids[$i], $unit_ids[$i],'','','','',$material_type,'1','');
                                        }
                                    }                                                    
                                    
                                }
                                else {
                                    $product_error = "Invalid rate in Product - ".($obj->encode_decode('decrypt', $product_name));
                                }
                            }
                            else {
                                $product_error = "Empty Rate in Product - ".($obj->encode_decode('decrypt', $product_name));
                            } 
                            $rates[$i] = $change_rate;
                        }
                        else {
                            $product_error = "Invalid quantity in Product - ".($obj->encode_decode('decrypt', $product_name));
                        }
                    }
                    else {
                        $product_error = "Empty quantity in Product - ".($obj->encode_decode('decrypt', $product_name));
                    }  
                }
                else {
                    $product_error = "Invalid Product";
                }
            }
        }
        else {
            $product_error = "Add Products";
        }
        // print_r($rates);
        // print_r($final_rate);
        // echo $product_error;
        // exit;
        $total_amount = $sub_total;

        if(empty($product_error) && empty($total_amount)) {
            $product_error = "Bill value cannot be 0";
        }
        if(isset($_POST['charges_id'])) {
            $charges_id = $_POST['charges_id'];
        }
      
        if(isset($_POST['charges_value'])) {
            $charges_values = $_POST['charges_value'];
        }

        $discount_option =""; $discount_option_error ="";  $discount =""; $discount_error ="";  

        if(isset($_POST['discount_name'])) {
            $discount_name = $_POST['discount_name'];
        }
        if(isset($_POST['charges_value'])) {
            $charges_values = $_POST['charges_value'];
        }
        
        if(isset($_POST['discount'])) {
            $discount = $_POST['discount'];
            $discount = trim($discount);
        }
        if(!empty($discount) && empty($product_error)) {
            if(empty($discount_name)){
                $product_error = "Enter Discount Name";
            }
            else{
                if(empty($discount)){
                    $product_error = "Enter Discount Value";
                }
                if(strpos($discount, '%') !== false) {
                    $discount_percent = str_replace('%', '', $discount);
                    $discount_percent = trim($discount_percent);
                    if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $discount_percent) && ($discount_percent > 0) && ($discount_percent < 100)){
                        $discount_value = ($discount_percent * $sub_total) / 100;
                    }
                    else {
                        $product_error = "Invalid Discount";
                    }
                }
                else {
                    if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $discount) && ($discount > 0) && ($discount <= $sub_total)){
                        $discount_value = $discount;
                    }
                    else {
                        $product_error = "Invalid Discount";
                    }
                }
                if(!empty($discount_value)) {
                    $discount_value = number_format($discount_value, 2);
                    $discount_value = str_replace(",", "", $discount_value);
                    $total_amount = $total_amount - $discount_value;
                }
            } 
                
            
            
        }
        $discounted_total = $total_amount;   
        
        $charges_total_amounts = array();
        if(!empty($charges_id) && empty($product_error)) {
            for($i=0; $i < count($charges_id); $i++) {
                $charges_id[$i] = trim($charges_id[$i]);
                if(!empty($charges_id[$i])) {
                    $charges_name = ""; $charges_value = 0;
                    $charges_name = $charges_id[$i];
                    $charges_names[$i] = $charges_name;
                    $charges_values[$i] = trim($charges_values[$i]);
                    if(isset($charges_values[$i])) {
                        $charges_error = "";
                        if(strpos($charges_values[$i], '%') !== false) {
                            $charges_value = str_replace('%', '', $charges_values[$i]);
                            $charges_value = trim($charges_value);
                        }
                        else {
                            $charges_value = $charges_values[$i];
                        }
                        $charges_error = $valid->valid_price($charges_value, ( $charges_name), 1, '');
                        if(!empty($charges_error)) {
                            if(!empty($purchase_entry_error)) {
                                $purchase_entry_error = $purchase_entry_error."<br>".$charges_error;
                            }
                            else {
                                $purchase_entry_error = $charges_error;
                            }
                        }
                        else {
                            if(strpos($charges_values[$i], '%') !== false) {
                                $charges_value = ($charges_value * $total_amount) / 100;
                                $charges_value = number_format($charges_value, 2);
                                $charges_value = str_replace(",", "", $charges_value);
                            }
                        }
                    }
                    if(empty($purchase_entry_error)) {
                        $charges_total[$i] = $charges_value;
                        
                        $total_amount += $charges_value;

                        if($gst_option == '1')
                        {
                            if(!empty($charges_tax[$i])) {
                                $chrg_tax[$i] = str_replace('%', '', $charges_tax[$i]);
                                $charges_tax_value[$i] = ($charges_value * $chrg_tax[$i]) / 100;
                                if(!empty($charges_tax_value[$i])) {
                                    $total_tax_value += $charges_tax_value[$i];
                                    $total_tax_value = round($total_tax_value, 2);
                                }
                            }
                            else
                            {
                                $purchase_entry_error = "Select Charges tax";
                            }
                            
                        }
                        
                    }
                    $charges_total_amounts[] = $total_amount;
                }
                else{
                    if(!empty($charges_values[$i]))
                        {
                            $purchase_entry_error = "Select Charges";
                        }
                        $charges_values[$i] = "";
                }
            }
        }

        // $prd_amount = 0;

        if($gst_option == '1' && empty($product_error) && empty($valid_purchase)) {
            $percentage = 100;
            if($tax_type == '1')
            {
                if(!empty($discount))
                {
                    if (strpos($discount, '%') !== false) {
                        $final_discount = str_replace("%",'',$discount);
                    }
                    else
                    {
                        $final_discount = ($discount/$sub_total) * 100;
                    }
                    
                }

                for ($a = 0; $a < count($product_ids); $a++) {
                    $indv_discount = 0;
                    if(!empty($final_discount))
                    {
                        // echo $final_rate[$a].'hlo'.$final_discount.'hlohlo   ';
                        $indv_discount = ($final_rate[$a] * $final_discount) / 100;
                        // $indv_discount = round($indv_discount, 2);
                        $prd_rate[$a] = $final_rate[$a]- $indv_discount;
                        // $prd_rate[$a] = number_format($prd_rate[$a],2);
                        // echo $prd_rate[$a].'hello'.$quantity[$a]."<br>";
                        $prd_amount[$a] = $prd_rate[$a]*$quantity[$a];
                    }
                    else
                    {
                        $prd_amount[$a] = $final_rate[$a]*$quantity[$a];
                    }
                    // echo $prd_amount[$a].'test';
                    $prd_amount[$a] = number_format($prd_amount[$a], 2, '.', '');
                    $tax = trim(str_replace("%", "",$product_tax[$a]));
                    if ($product_tax[$a] != '' && $tax != '%') {
                        // echo $prd_amount[$a].'string'.$tax.' hlo';
                        $tax_plus_value = ($prd_amount[$a] * $tax) / 100;
                        $tax_plus_value = round($tax_plus_value, 2);
                        // echo $tax_plus_value.'hai';
                        $total_tax_value += $tax_plus_value;
                        
                        $total_tax_amount = $total_tax_value;
                    } else {
                        $product_error = "Select tax";
                    }
                    // if (!empty($tax_error)) {
                    //     if (!empty($purchase_entry_error)) {
                    //         $purchase_entry_error = $purchase_entry_error . "<br>" . $tax_error;
                    //     } else {
                    //         $purchase_entry_error = $tax_error;
                    //     }
                    // }
                }
            }
            elseif($tax_type == '2') {
                $tax = "";
                $tax = str_replace("%", "", $overall_tax);
                $tax = trim($tax);
                if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $tax)) {
                    $total_tax_value = ($tax * $total_amount) / $percentage;
                }
                else {
                    $product_error = "Invalid Overall tax";
                }
            }
            if(!empty($total_tax_value)) {
                $total_tax_value = number_format($total_tax_value, 2);
                $total_tax_value = str_replace(",", "", $total_tax_value);
                if($company_state == $party_state) {
                    $cgst_value = $total_tax_value / 2;
                    $cgst_value = number_format($cgst_value, 2);
                    $cgst_value = str_replace(",", "", $cgst_value);
                    $sgst_value = $total_tax_value / 2;
                    $sgst_value = number_format($sgst_value, 2);
                    $sgst_value = str_replace(",", "", $sgst_value);
                }
                else {
                    $igst_value = $total_tax_value;
                    $igst_value = number_format($igst_value, 2);
                    $igst_value = str_replace(",", "", $igst_value);
                }
                $total_amount = $total_amount + $total_tax_value;
            }
        }

   
        $round_off =0;  $round_off_type =""; $round_off_value ="";
        if(!empty($total_amount)) {	
            // echo $_POST['round_off'];
            if(isset($_POST['round_off']))
            {
                $round_off = $_POST['round_off'];
            }
            else
            {
                $round_off ="2";
            }
            if(isset($_POST['round_off_type']))
            {
                $round_off_type = $_POST['round_off_type'];
            }
            if(isset($_POST['round_off_value']))
            {
                $round_off_value = $_POST['round_off_value'];
            }
            if($round_off == '2')
            {
                
                        // if(!empty($round_off_value)){
                        //     if($round_off_value < 10) {
                        //          $round_off_value = "0.".$round_off_value;
                        //     }
                        // }
                        // echo $round_off_value;
                        $round_off_calculation = 0; $final_round_off = 0;
                            if (!empty($round_off_value)) {
                                $round_off_calculation = $round_off_value;
                         
                                if($round_off_calculation != "00") {
                                    if(strlen($round_off_calculation) == 1) {
                                        $round_off_calculation = ".0".$round_off_calculation;
                                        $final_round_off = $round_off_calculation;
                                        $round_off_value = "0".$round_off_calculation;
                                    }else{
                                        $final_round_off = "0.".$round_off_calculation;
                                        $round_off_value = "0.".$round_off_calculation;
                                    }
                                }
                            }
                
              
                        if($round_off_type == '1')
                        {
                          
                            $total_amount = $total_amount+$final_round_off;
                    
                        }
                        else if($round_off_type == '2')
                        {
                    
                            $total_amount = $total_amount-$final_round_off;
                        }
            
            }
            else
            {
                
                if(!empty($total_amount)) {	
                    if (strpos( $total_amount, "." ) !== false) {
                        $pos = strpos($total_amount, ".");
                        $decimal = substr($total_amount, ($pos + 1), strlen($total_amount));
                        if($decimal != "00") {
                            if(strlen($decimal) == 1) {
                                $decimal = $decimal."0";
                            }
                            if($decimal >= 50) {				
                                $rnd_off = 100 - $decimal;
                                if($rnd_off < 10) {
                                    $rnd_off = "0.0".$rnd_off;
                                }
                                else {
                                    $rnd_off = "0.".$rnd_off;
                                }
                                $round_off_type = 1;
                                $round_off_value = $rnd_off;
                                $total_amount = $total_amount + $rnd_off;
                            }
                            else {
                                $decimal = "0.".$decimal;
                                $rnd_off = "-".$decimal;
                                $round_off_type = 2;
                                $round_off_value = $decimal;
                                $total_amount = $total_amount - $decimal;
                            }
                        }
                    }
                }
            }
        }
        $grand_total = $total_amount;
        // echo $grand_total;
        $result = "";
        // print_r($godown_ids);
        
        for($i=0;$i<count($product_ids);$i++)
        {
            for($j=$i+1;$j<count($product_ids);$j++)
            {
				if((!empty($product_ids[$i]) && !empty($product_ids[$j])) && (!empty($godown_ids[$i]) && !empty($godown_ids[$j]))) {
					if(($product_ids[$i] == $product_ids[$j]) && ($godown_ids[$i] == $godown_ids[$j]))
					{
                        $product = ""; $brand = "";
						$product = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$j],'product_name');
						
						if(!empty($product))
						{
							$product = $obj->encode_decode("decrypt",$product);
						}
                        
                        // $product_error ="Product :".$product."&nbsp;&nbsp;  >   &nbsp;&nbsp; already exist";
					}
				}
            }
        }
        
        if(empty($valid_purchase) && empty($product_error) && empty($payment_error) && empty($purchase_entry_error) && empty($stock_error)) {
            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();	
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) {
                $bill_company_id =$GLOBALS['bill_company_id'];
                $bill_company_details = "";
                if (!empty($bill_company_id)) {
                    $bill_company_details = $obj->BillCompanyDetails($bill_company_id, $GLOBALS['purchase_entry_table']);
                }
    
                if(!empty($purchase_entry_date)) {
                    $purchase_entry_date = date('Y-m-d', strtotime($purchase_entry_date));
                }
                if(!empty($purchase_bill_date)) {
                    $purchase_bill_date = date('Y-m-d', strtotime($purchase_bill_date));
                }
                if(empty($purchase_entry_number)) {
                    $purchase_entry_number = $GLOBALS['null_value'];
                }
                $party_name ="";
                if(!empty($party_id)) {
                    $party_name_mobile_city = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'name_mobile_city');
                    $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'party_name');
                    $party_details = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'party_details');
                }
                else {
                    $party_id = $GLOBALS['null_value'];
                    $party_name = $GLOBALS['null_value'];
                    $party_name_mobile_city = $GLOBALS['null_value'];
                    $party_details = $GLOBALS['null_value'];
                }
             
                if(!empty($product_ids)) {
                    $product_ids = array_reverse($product_ids);
                    $product_ids = implode(",", $product_ids);
                }else{
                    $product_ids = $GLOBALS['null_value'];
                }
               
                if(!empty($product_names)) {
                    $product_names = array_reverse($product_names);
                    $product_names = implode(",", $product_names);
                }else{
                    $product_names = $GLOBALS['null_value'];
                }
    
                if(!empty($unit_ids)) {
                    $unit_ids = array_reverse($unit_ids);
                    $unit_ids = implode(",", $unit_ids);
                }else{
                    $unit_ids = $GLOBALS['null_value'];
                }
                if(!empty($godown_ids)) {
                    $godown_ids = array_reverse($godown_ids);
                    $godown_ids = implode(",", $godown_ids);
                }else{
                    $godown_ids = $GLOBALS['null_value'];
                }

                if(!empty($godown_name)) {
                    $godown_name = array_reverse($godown_name);
                    $godown_name = implode(",", $godown_name);
                }else{
                    $godown_name = $GLOBALS['null_value'];
                }
                if(!empty($unit_names)) {
                    $unit_names = array_reverse($unit_names);
                    $unit_names = implode(",", $unit_names);
                }else{
                    $unit_names = $GLOBALS['null_value'];
                }

                if(!empty($gsm)) {
                    $gsm = array_reverse($gsm);
                    $gsm = implode(",", $gsm);
                }else{
                    $gsm = $GLOBALS['null_value'];
                }

                if(!empty($gsm_names)) {
                    $gsm_names = array_reverse($gsm_names);
                    $gsm_names = implode(",", $gsm_names);
                }else{
                    $gsm_names = $GLOBALS['null_value'];
                }                

                if(!empty($reel)) {
                    $reel = array_reverse($reel);
                    $reel = implode(",", $reel);
                }else{
                    $reel = $GLOBALS['null_value'];
                }

                if(!empty($reel_names)) {
                    $reel_names = array_reverse($reel_names);
                    $reel_names = implode(",", $reel_names);
                }else{
                    $reel_names = $GLOBALS['null_value'];
                }                                

                if(!empty($quantity)) {
                    $quantity = array_reverse($quantity);
                    $quantity = implode(",", $quantity);
                }else{
                    $quantity = $GLOBALS['null_value'];
                }
                if(!empty($overall_reels)){
                    $overall_reels = array_reverse($overall_reels);
                    $overall_reels = implode(",", $overall_reels);
                }else{
                    $overall_reels = $GLOBALS['null_value'];
                }
                if(!empty($per)) {
                    $per = array_reverse($per);
                    $per = implode(",", $per);

                }else{
                    $per = $GLOBALS['null_value'];
                }
                if(!empty($total_qty)) {
                    $total_qty = array_reverse($total_qty);
                    $total_qty = implode(",", $total_qty);
                }else{
                    $total_qty = $GLOBALS['null_value'];
                }
                
                if(!empty($rates)) {
                    $rates = array_reverse($rates);
                    $rates = implode(",", $rates);
                }else{
                    $rates = $GLOBALS['null_value'];
                }
                if(!empty($final_rate)) {
                    $final_rate = array_reverse($final_rate);
                    $final_rate = implode(",", $final_rate);
                }else{
                    $final_rate = $GLOBALS['null_value'];
                }
                
                if(!empty($product_amount)) {
                    $product_amount = array_reverse($product_amount);
                    $product_amount = implode(",", $product_amount);
                }else{
                    $product_amount = $GLOBALS['null_value'];
                }

                if(!empty($amount)) {
                    $amount = array_reverse($amount);
                    $amount = implode(",", $amount);
                }else{
                    $amount = $GLOBALS['null_value'];
                }

                if(!empty($reelno)) {
                    $reelno = array_reverse($reelno);
                    $reelno = implode(",", $reelno);
                }else{
                    $reelno = $GLOBALS['null_value'];
                }
                if(!empty($reelweight)) {
                    $reelweight = array_reverse($reelweight);
                    $reelweight = implode(",", $reelweight);
                }else{
                    $reelweight = $GLOBALS['null_value'];
                }
                
                
                if(!empty($product_tax)) {
                    $product_tax = array_reverse($product_tax);
                    $product_tax = implode(",", $product_tax);
                }else{
                    $product_tax = $GLOBALS['null_value'];
                }
                // print_r($charges_tax);
                if(!empty($charges_tax)) {
                    $charges_tax = array_reverse($charges_tax);
                    $charges_tax = implode(",", $charges_tax);
                }else{
                    $charges_tax = $GLOBALS['null_value'];
                }

                if(!empty(array_filter($charges_id, fn($value) => $value !== ""))) {
                    $charges_id = implode(",", $charges_id);
                }
                else {
                    $charges_id = $GLOBALS['null_value'];
                }
                if(!empty(array_filter($charges_type, fn($value) => $value !== ""))) {
                    $charges_type = implode(",", $charges_type);
                }
                else {
                    $charges_type = $GLOBALS['null_value'];
                }
                if(!empty(array_filter($charges_values, fn($value) => $value !== ""))) {
                    $charges_values = implode(",", $charges_values);
                }
                else {
                    $charges_values = $GLOBALS['null_value'];
                }
                if(!empty(array_filter($charges_total, fn($value) => $value !== ""))) {
                    $charges_total = implode(",", $charges_total);
                }
                else {
                    $charges_total = $GLOBALS['null_value'];
                }

                if(!empty($charges_total_amounts)) {
                    $charges_total_amounts = implode(",", $charges_total_amounts);
                }else{
                    $charges_total_amounts = $GLOBALS['null_value'];
                }

                $purchase_entry_error = "";$check_bills ="";
                // if(!empty($purchase_entry_number) && !empty($bill_company_id)) {
                //     $prev_bill_id="";
                //     $prev_bill_id=$obj->PurchaseBillNumberAlreadyExists($bill_company_id,$purchase_entry_number);
                //     if(!empty($prev_bill_id) && $prev_bill_id != $edit_id) {
                //         $purchase_entry_error = "This bill number is already exist";
                //     }	
                // }
                if(!empty($party_id)){
                    $party_type = $obj->getTableColumnValue($GLOBALS['party_table'],'party_id',$party_id,'party_type');
                }

                $purchase_entry_id = "";
                if(!empty($conversion_id)) {
                    $purchase_entry_id = $conversion_id;
                }
                else {
                    $purchase_entry_id = $GLOBALS['null_value'];
                }

                if(empty($discount_value))
                {
                    $discount_value = $GLOBALS['null_value'];
                }
                if(empty($discounted_total))
                {
                    $discounted_total = $GLOBALS['null_value'];
                }

                if(!empty($discount_name)){
                    $discount_name = $obj->encode_decode('encrypt', $discount_name);
                }
                $mobile_number =""; $city =""; $decrypted_party_name = ""; $decrypted_mbl ="";
  
                $bill_company_id = $GLOBALS['bill_company_id']; 
                   if(!empty($payment_updation) && $payment_updation == 1){
                    
                        if(!empty($party_id)){
                            $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'party_name');
                            if(!empty($party_name) && $party_name != $GLOBALS['null_value']){
                                $decrypted_party_name =  $obj->encode_decode('decrypt', $party_name);
                                $name_mobile_city = $decrypted_party_name;
                            }
                            $mobile_number = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'mobile_number');
                            if(!empty($mobile_number) && $mobile_number != $GLOBALS['null_value']){
                                $decrypted_mbl =  $obj->encode_decode('decrypt', $mobile_number);

                                $name_mobile_city .= ' - '.$decrypted_mbl;
                            }
                        
                            if(!empty($name_mobile_city) && $name_mobile_city != $GLOBALS['null_value']){
                                $name_mobile_city = $obj->encode_decode('encrypt', $name_mobile_city);
                            }
                        } else {
                            $party_id = $GLOBALS['null_value'];
                            $party_name = $GLOBALS['null_value'];
                            $name_mobile_city = $GLOBALS['null_value'];
                        }

                        if(empty($party_type)){
                            $party_type = $GLOBALS['null_value'];
                        }
                    }
                $created_date_time = $GLOBALS['create_date_time_label']; $creator = $GLOBALS['creator'];
                $creator_name = $obj->encode_decode('encrypt', $GLOBALS['creator_name']);
                 $balance =0;$stock_update=0;$stock_remove=0;
                if(empty($edit_id)) {
                    $action = "";
                    if(!empty($purchase_entry_number)) {
                        $action = "New Purchase Created. Bill No. - ".$purchase_entry_number;
                    }
                    $null_value = $GLOBALS['null_value'];
                    $columns = array(); $values = array();
                    $columns = array('created_date_time', 'creator', 'creator_name','bill_company_id', 'bill_company_details', 'purchase_entry_id', 'purchase_entry_number', 'purchase_entry_date','purchase_bill_date','party_id', 'party_name_mobile_city', 'party_details', 'gst_option', 'tax_type', 'tax_option', 'overall_tax', 'charges_tax', 'product_tax', 'company_state', 'party_state', 'product_id', 'product_name', 'quantity', 'unit_id' ,'unit_name' , 'total_qty', 'rate','final_rate', 'product_amount', 'amount', 'sub_total', 'discount', 'discount_value', 'discounted_total',  'charges_id',  'charges_value', 'charges_total', 'cgst_value', 'sgst_value', 'igst_value', 'total_tax_value', 'round_off', 'total_amount', 'round_off_type' , 'round_off_value','cancelled', 'discount_name','payment_updation',  'deleted','material_type','gsm_id','gsm_name','reel_id','reel_name','reel_no','reel_weight','godown_id','godown_name','godown_type','overall_reels','per');
                    $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",  "'".$null_value."'", "'".$purchase_entry_number."'", "'".$purchase_entry_date."'","'".$purchase_bill_date."'","'".$party_id."'", "'".$party_name_mobile_city."'", "'".$party_details."'", "'".$gst_option."'", "'".$tax_type."'", "'".$tax_option."'", "'".$overall_tax."'", "'".$charges_tax."'","'".$product_tax."'", "'".$company_state."'", "'".$party_state."'", "'".$product_ids."'", "'".$product_names."'","'".$quantity."'", "'".$unit_ids."'","'".$unit_names."'", "'".$total_qty."'","'".$rates."'","'".$final_rate."'", "'".$product_amount."'", "'".$amount."'","'".$sub_total."'", "'".$discount."'", "'".$discount_value."'" , "'".$discounted_total."'",   "'".$charges_id."'",  "'".$charges_values."'", "'".$charges_total."'", "'".$cgst_value."'", "'".$sgst_value."'", "'".$igst_value."'", "'".$total_tax_value."'", "'".$round_off."'", "'".$total_amount."'", "'".$round_off_type."'", "'".$round_off_value."'", "'0'", "'".$discount_name."'", "'".$payment_updation."'","'0'","'".$material_type."'","'".$gsm."'","'".$gsm_names."'","'".$reel."'","'".$reel_names."'","'".$reelno."'","'".$reelweight."'","'".$godown_ids."'","'".$godown_name."'","'".$godown_type."'","'".$overall_reels."'","'".$per."'");

                    $purchase_insert_id = $obj->InsertSQL($GLOBALS['purchase_entry_table'], $columns, $values,'purchase_entry_id','',$action);
        
                    if(preg_match("/^\d+$/", $purchase_insert_id)) {
                        $purchase_entry_id = $obj->getTableColumnValue($GLOBALS['purchase_entry_table'],'id',$purchase_insert_id,'purchase_entry_id');
                        $purchase_balance =1;
                        $stock_update = 1;
                        $result = array('number' => '1', 'msg' => 'Purchase Entry Successfully Created','redirection_page' =>'purchase_entry.php');					
                    }
                    else {
                        $result = array('number' => '2', 'msg' => $purchase_insert_id);
                    }
                }
                else
                {
                    $getUniqueID = "";
                    $getUniqueID = $obj->getTableColumnValue($GLOBALS['purchase_entry_table'], 'purchase_entry_id', $edit_id, 'id');
                    if(preg_match("/^\d+$/", $getUniqueID)) {
                        $action = "";
                        if(!empty($purchase_entry_number)) {
                            $action = "Purchase Entry Updated. Bill No. - ".$purchase_entry_number;
                        }

                        $columns = array(); $values = array();						
                        $columns = array('creator_name','bill_company_id', 'bill_company_details', 'purchase_entry_date','purchase_bill_date','purchase_entry_number','party_id', 'party_name_mobile_city', 'party_details', 'gst_option', 'tax_type', 'tax_option', 'overall_tax', 'product_tax', 'company_state', 'party_state','product_id', 'product_name', 'quantity', 'unit_id' ,'unit_name' ,'total_qty', 'rate','final_rate', 'product_amount', 'amount', 'sub_total', 'discount', 'discount_value', 'discounted_total',  'charges_id',  'charges_value', 'charges_total', 'cgst_value', 'sgst_value', 'igst_value', 'total_tax_value', 'round_off', 'total_amount', 'charges_tax', 'round_off_type', 'round_off_value', 'discount_name','payment_updation','gsm_id','gsm_name','reel_id','reel_name','reel_no','reel_weight','godown_id','godown_name','godown_type','overall_reels','per');
                        $values = array("'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",  "'".$purchase_entry_date."'","'".$purchase_bill_date."'","'".$purchase_entry_number."'","'".$party_id."'", "'".$party_name_mobile_city."'", "'".$party_details."'", "'".$gst_option."'", "'".$tax_type."'", "'".$tax_option."'", "'".$overall_tax."'","'".$product_tax."'", "'".$company_state."'", "'".$party_state."'", "'".$product_ids."'", "'".$product_names."'","'".$quantity."'", "'".$unit_ids."'","'".$unit_names."'", "'".$total_qty."'","'".$rates."'","'".$final_rate."'", "'".$product_amount."'", "'".$amount."'","'".$sub_total."'", "'".$discount."'", "'".$discount_value."'" , "'".$discounted_total."'",  "'".$charges_id."'",  "'".$charges_values."'", "'".$charges_total."'", "'".$cgst_value."'", "'".$sgst_value."'", "'".$igst_value."'", "'".$total_tax_value."'", "'".$round_off."'", "'".$total_amount."'", "'".$charges_tax."'","'".$round_off_type."'", "'".$round_off_value."'", "'".$discount_name."'","'0'","'".$gsm."'","'".$gsm_names."'","'".$reel."'","'".$reel_names."'","'".$reelno."'","'".$reelweight."'","'".$godown_ids."'","'".$godown_name."'","'".$godown_type."'","'".$overall_reels."'","'".$per."'");
                        
                        $purchase_update_id = $obj->UpdateSQL($GLOBALS['purchase_entry_table'], $getUniqueID, $columns, $values, $action);

                        if(preg_match("/^\d+$/", $purchase_update_id)) {
                            $purchase_entry_id = $edit_id;
                            $purchase_entry_number = $obj->getTableColumnValue($GLOBALS['purchase_entry_table'], 'purchase_entry_id', $edit_id, 'purchase_entry_number');
                            $result = array('number' => '1', 'msg' => 'Updated Successfully','redirection_page' =>'purchase_entry.php');
                            $purchase_balance =1; 
                            $stock_remove = 1;
                            $stock_update = 1;
                        }
                        else {
                            $result = array('number' => '2', 'msg' => $purchase_update_id);
                        }							
                    }
                }
                if(!empty($purchase_balance) && $purchase_balance == 1) {
                    // echo $purchase_entry_number;
                    $bill_company_id = $GLOBALS['bill_company_id']; $bill_id = $purchase_entry_id; $bill_date = $purchase_entry_date;$credit  = 0; $debit = 0; $bill_type ="Purchase Entry";$bill_number = $purchase_entry_number; $party_name =""; $party_type = "Purchase Party"; $payment_mode_id = $GLOBALS['null_value']; $payment_mode_name = $GLOBALS['null_value'];$bank_id =  $GLOBALS['null_value'];$bank_name =  $GLOBALS['null_value']; $open_balance_type = "Credit"; $payment_tax_type = $GLOBALS['null_value'];


                    $credit  = $total_amount; 
                    
                    if(empty($credit)){
                        $credit = 0;
                    }
                    if(empty($debit)){
                        $debit = 0;
                    }
                    if(empty($opening_balance)){
                        $opening_balance = 0;
                    }
                    if(empty($opening_balance_type)){
                        $opening_balance_type = $GLOBALS['null_value'];
                    }
                    if(!empty($party_id)){
                        $party_name = $obj->getTableColumnValue($GLOBALS['party_table'],'party_id',$party_id,'party_name');
                    }
                    $update_balance ="";
                    $update_balance = $obj->UpdateBalance($bill_id,$bill_number,$bill_date,$bill_type,$party_id,$party_name,$party_type,$payment_mode_id,$payment_mode_name,$bank_id,$bank_name,$credit,$debit,$open_balance_type);

                }
                if($stock_remove == '1') {
                    $prev_stock_list = array();
                    $prev_stock_list = $obj->PrevStockList($edit_id);
                    if(!empty($prev_stock_list)) {
                        foreach($prev_stock_list as $data) {
                            $stock_id = ""; 
                            if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                                $stock_id = $data['id'];
                            }
                            if(!in_array($stock_id, $stock_unique_ids)) {
                                $columns = array(); $values = array();
                                $columns = array('deleted');
                                $values = array('"1"');
                                $stock_update_id = $obj->UpdateSQL($GLOBALS['stock_table'], $stock_id, $columns, $values, '');                                
                                if(preg_match("/^\d+$/", $stock_update_id)) {
                                }
                            }
                        }
                    }
                }                
                if($stock_update == '1') {
                    if(!empty($purchase_entry_id) && !empty($purchase_entry_number) ) {
                        $product_ids = explode(",", $product_ids);
                        $quantity = explode(",", $quantity);
                        $gsm = explode(",", $gsm);
                        $reel = explode(",", $reel);
                        $unit_ids = explode(",", $unit_ids);                        
                        $reelno = explode(",",$reelno);
                        $reelweight = explode(",",$reelweight);                        
                        $godown_ids = explode(",",$godown_ids);
                        $overall_reels = explode(",", $overall_reels);
                        $index = 0;
                        for($i=0; $i < count($product_ids); $i++) {
                            if($material_type == "1"){
                                for($j=0; $j < $overall_reels[$i]; $j++) {
                                    $stock_update = $obj->StockUpdate($GLOBALS['purchase_entry_table'], "In", $purchase_entry_id,$purchase_entry_number, $product_ids[$i],$purchase_entry_number, $purchase_entry_date, $godown_ids[$i], '', $reelweight[$index],$gsm[$i],$reel[$i],$reelno[$index],$reelweight[$index],$material_type,'1','');
                                    $index++;
                                }
                            }else{
                                    $stock_update = $obj->StockUpdate($GLOBALS['purchase_entry_table'], "In", $purchase_entry_id,$purchase_entry_number, $product_ids[$i],$purchase_entry_number, $purchase_entry_date, $godown_ids[$i], $unit_ids[$i], $quantity[$i],'','','','',$material_type,'1','');
                            }
                        }
                    }
                }                
            }
            else {
                $result = array('number' => '2', 'msg' => 'Invalid IP');
            }
        }else {
            if(!empty($valid_purchase)) {
                $result = array('number' => '3', 'msg' => $valid_purchase);
            }
            else if(!empty($product_error)) {
                $result = array('number' => '2', 'msg' => $product_error);
            }
            else if(!empty($purchase_entry_error)) {
                $result = array('number' => '2', 'msg' => $purchase_entry_error);
            }
            else if(!empty($payment_error)) {
                $result = array('number' => '2', 'msg' => $payment_error);   
            }else if(!empty($valid_stock)) {
                $result = array('number' => '2', 'msg' => $valid_stock);
            }            
        }
        
        if(!empty($result)) {
            $result = json_encode($result);
        }
        echo $result; exit;

    }

    if(isset($_REQUEST['product_row_index']))
    {
        $product_id = $_REQUEST['selected_product_id'];
        $selected_unit_type = $_REQUEST['selected_unit_id'];
        $selected_quantity = $_REQUEST['selected_quantity'];
        $total_quantity = $_REQUEST['total_qty'];
        $rate = $_REQUEST['selected_rate'];
        $amount = $_REQUEST['selected_amount'];
        $product_row_index = $_REQUEST['product_row_index'];
        $final_rate = $_REQUEST['final_rate'];
        $tax_option = $_REQUEST['tax_option'];
        $tax_type =$_REQUEST['tax_type'];
        $godown_type  = $_REQUEST['godown_type'];
        $godown_id = $_REQUEST['godown_id'];
        $gsm_id = $_REQUEST['gsm_id'];
        $reel_id = $_REQUEST['reel_id'];
        $material_type = $_REQUEST['material_type'];
        $total_reels = $_REQUEST['total_reels'];
        $selected_per = $_REQUEST['selected_per'];
        $final_rate_raw = 0;
        if($material_type == "1" || $selected_per != ""){
            $final_rate = ($final_rate) / $selected_per;
            $final_rate_raw = $final_rate;
        }

        $selected_unit_id = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'unit_id');
        
        $product_tax = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'tax');

        if($tax_option == '2' && $tax_type == '1')
        {
            if(!empty($product_tax))
            {
                $tax = str_replace("%","",$product_tax);
                if($tax != "" && $tax != $GLOBALS['null_value']){
                    $final_rate =$final_rate -( ($final_rate * $tax)/(100+$tax));
                }
                
                // echo $final_rate;
            }
            
        }
        
        if(!empty($final_rate))
        {
            $final_rate = floor($final_rate * 100) / 100;
            
        }
        if($material_type == "1"){
            if($tax_option == '2' && $tax_type == '1'){
                // $amount = ($selected_quantity * $final_rate_raw) / $selected_per;                
                $amount = $final_rate * $selected_quantity;
            }
            else if($tax_option == '2' && $tax_type == '2'){
                $amount = $final_rate * $selected_quantity;
            }
        }else{
            $amount =$final_rate * $selected_quantity;
        }
        $product_tax = $product_tax.'%';
        ?>
        <tr class="product_row" id="product_row<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>">
            <th class="text-center px-2 py-2 sno"><?php if(!empty($product_row_index)) { echo $product_row_index; } ?></th>
            <?php if($godown_type == '2'){ ?>
                <th class="text-center px-2 py-2 godown_data">
                    <?php
                        if(!empty($godown_id)) {
                            $godown_name = "";
                            $godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $godown_id, 'godown_name');
                            if(!empty($godown_name) && $godown_name != $GLOBALS['null_value']) {
                                echo $obj->encode_decode('decrypt', $godown_name);
                            }
                        }
                    ?>   
                </th>
            <?php  } ?>
            <input type="hidden" name="godown_id[]" value="<?php if(!empty($godown_id)) { echo $godown_id; } ?>"><br>
            <th class="text-center px-2 py-2">
                <?php
                    if(!empty($product_id)) {
                        $product_name = "";
                        $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'product_name');
                        if(!empty($product_name) && $product_name != $GLOBALS['null_value']) {
                            echo $obj->encode_decode('decrypt', $product_name);
                        }
                    }
                ?>
                <input type="hidden" name="product_id[]" value="<?php if(!empty($product_id)) { echo $product_id; } ?>"><br>
                
            </th>
            <?php
            if($material_type == "1"){ ?>
                <th class="text-center px-2 py-2">
                    <?php
                        if(!empty($gsm_id)) {
                            $gsm_name = "";
                            $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm_id, 'gsm_name');
                            if(!empty($gsm_name) && $gsm_name != $GLOBALS['null_value']) {
                                echo $obj->encode_decode('decrypt', $gsm_name);
                            }
                        }
                    ?>

                    <input type="hidden" name="gsm[]" value="<?php if(!empty($gsm_id)) { echo $gsm_id; } ?>">
                </th>
                <th class="text-center px-2 py-2">
                    <?php
                        if(!empty($reel_id)) {
                            $reel_name = "";
                            $reel_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel_id, 'reel_name');
                            if(!empty($reel_name) && $reel_name != $GLOBALS['null_value']) {
                                echo $obj->encode_decode('decrypt', $reel_name);
                            }
                        }
                    ?>

                    <input type="hidden" name="reel[]" value="<?php if(!empty($reel_id)) { echo $reel_id; } ?>">
                </th>                
            <?php
            } ?>
            <th class="text-center px-2 py-2">
                <?php if($material_type == "1"){ ?>         
                    <div><?php if(!empty($total_reels)) { echo $total_reels; } ?></div>    
                    <input type="hidden" name="overall_reels[]" class="form-control shadow-none" value="<?php if(!empty($total_reels)) { echo $total_reels; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);">                                    
                    <?php 
                    for($i = 0; $i < $total_reels; $i++){
                       ?>   
                        <div class="d-flex">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <input type="text" id="" name="reelno[]" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',12,'');" required="">
                                    <label style="font-size:11px">Reel No</label>
                                </div>
                            </div> 
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <input type="text" id="" name="reelweight[]" class="form-control shadow-none" style="width:90px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
                                    <label style="font-size:11px">Reel Weight</label>
                                </div>
                            </div> 
                        </div>                    
                    <?php
                        }
                    ?>
                <?php }else{ ?>
                    <input type="text" name="quantity[]" class="form-control shadow-none" value="<?php if(!empty($selected_quantity)) { echo $selected_quantity; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);">                
                <?php } ?>    
            </th>
            <?php
            if($material_type == "1"){ ?>
            <th class="text-center px-2 py-2">
                    <input type="text" name="quantity[]" class="form-control shadow-none" value="<?php if(!empty($selected_quantity)) { echo $selected_quantity; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);" style="width: 80px;">                            
            </th>
            <?php } ?>
            <th class="text-center px-2 py-2">
                <?php
                    if(!empty($selected_unit_id)) {
                        $unit_name = "";
                        $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $selected_unit_id, 'unit_name');
                        if(!empty($unit_name) && $unit_name != $GLOBALS['null_value']) {
                            echo $obj->encode_decode('decrypt', $unit_name);
                        }
                    }
                ?>

                <input type="hidden" name="unit_id[]" value="<?php if(!empty($selected_unit_id)) { echo $selected_unit_id; } ?>">
            </th>

            <th class="text-center px-2 py-2" style="width: 100px;">
                <input type="text" name="rate[]" class="form-control shadow-none" value="<?php if(!empty($rate)) { echo $rate; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);">
                <p class=" text-success inclusiv_final_rate final_rate"><?php if(!empty($final_rate)){ echo "Final Rate : ".$final_rate; }?></p>
                <input type="hidden" name="final_rate[]" class="form-control shadow-none" value="<?php if(!empty($rate)) { echo $rate; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" >
                <?php
                    if($material_type == "1"){
                ?>
                    <input type="hidden" name="per[]" class="form-control shadow-none" value="<?php if(!empty($selected_per)) { echo $selected_per; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');">                                                   
                    <br>Per : 
                    <?php if(!empty($selected_per)){ echo $selected_per; } ?>
                <?php } ?>
            </th>
            <th class="tax_element text-center px-2 py-2 d-none">
                <div class="form-group">
                    <div class="form-label-group in-border mb-0">
                        <select class="select2 select2-danger" name="product_tax[]" data-dropdown-css-class="select2-danger" style="width: 100%;"  onchange="ProductRowCheck(this);ShowGST();">
                            <option value="">Select</option>
                            <option value="0%" <?php if($product_tax == '0%'){ ?>selected<?php } ?>>0%</option>
                            <option value="5%" <?php if($product_tax == '5%'){ ?>selected<?php } ?>>5%</option>
                            <option value="12%" <?php if($product_tax == '12%'){ ?>selected<?php } ?>>12%</option>
                            <option value="18%" <?php if($product_tax == '18%'){ ?>selected<?php } ?>>18%</option>
                            <option value="28%" <?php if($product_tax == '28%'){ ?>selected<?php } ?>>28%</option>
                        </select>
                        <label>Tax</label>
                    </div>
                </div>
            </th>
            
            <th class="text-center px-2 py-2">
                <p class="amount"><?php if(!empty($amount)){ echo number_format($amount,2); } ?></p>
                <input type="hidden" name="amount[]" class="form-control shadow-none" value="<?php if(!empty($amount)) { echo $amount; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" readonly>
            </th>
            <th class="text-center px-2 py-2">
                <button class="btn btn-danger" type="button" onclick="Javascript:DeletePurchaseRow('<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
            </th>
        </tr>
        <script type="text/javascript">
            if(jQuery('tr#product_row<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>').find('select').length > 0) {
                jQuery('tr#product_row<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>').find('select').select2();
            }
        </script>
        <?php
    }

    if(isset($_REQUEST['delete_purchase_entry_id'])) {
        $delete_purchase_entry_id = $_REQUEST['delete_purchase_entry_id'];
        $delete_purchase_entry_id = trim($delete_purchase_entry_id);
        $msg = "";
        if(!empty($delete_purchase_entry_id)) {	
            $purchase_entry_unique_id = ""; $voucher_unique_id = ""; $voucher_id = "";
            $purchase_entry_unique_id = $obj->getTableColumnValue($GLOBALS['purchase_entry_table'], 'purchase_entry_id', $delete_purchase_entry_id, 'id');
            if(preg_match("/^\d+$/", $purchase_entry_unique_id)) {
                $bill_number = "";
                $bill_number = $obj->getTableColumnValue($GLOBALS['purchase_entry_table'], 'purchase_entry_id', $delete_purchase_entry_id, 'purchase_entry_number');
            
                $action = "";
                $payment_delete = "";
                $payment_delete = $obj->DeletePurchaseInvoice($delete_purchase_entry_id);
                if($payment_delete == '1') {
                    $payment_bill_list = array(); $payment_unique_id = "";

                    $payment_bill_list = $obj->getTableRecords($GLOBALS['payment_table'], 'bill_id', $delete_purchase_entry_id,'');
                    if(!empty($payment_bill_list)){
                        foreach($payment_bill_list as $value){
                            if(!empty($value['id'])){
                                $payment_unique_id = $value['id'];
                            }
                            if(preg_match("/^\d+$/", $payment_unique_id)) {
                                $action = "Payment Deleted.";
                            
                                $columns = array(); $values = array();						
                                $columns = array('deleted');
                                $values = array("'1'");
                                $msg = $obj->UpdateSQL($GLOBALS['payment_table'], $payment_unique_id, $columns, $values, $action);
                            }
                        }
                    }
                // if($payment_delete == '1') {
             

                    $columns = array(); $values = array();			
                    $columns = array('cancelled');
                    $values = array("'1'");
                    $msg = $obj->UpdateSQL($GLOBALS['purchase_entry_table'], $purchase_entry_unique_id, $columns, $values, $action);


                }
                else {
                    $msg = "Can't Delete.";
                }
            }
            else {
                $msg = "Invalid Purchase";
            }
        }
        else {
            $msg = "Empty Purchase";
        }
        echo $msg;
        exit;	
    } 
    ?>