<?php
	include("include_files.php");

    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['invoice_module'];
        }
    }

	if(isset($_REQUEST['show_invoice_id'])) { 
        $show_invoice_id = $_REQUEST['show_invoice_id'];
        $current_date = date('Y-m-d');
        $invoice_date = date('Y-m-d'); $bank_id = ""; $party_id = ""; $taxcheck = ""; $product_ids = array(); $product_names = array(); $unit_ids = array(); $unit_names = array(); $quantity = array(); $old_quantity = array(); $rate = array(); $product_tax = array(); $final_rate = array(); $amount = array(); $other_charges_id = array();$charges_type = array(); $other_charges_value = array(); $bill_total = ""; $party_state = "";
        $tax_type = $taxcheck = $discount = ""; 
        $tax_value = ""; $tax_option = ''; $transport = ''; $address = ''; $payment_mode = ''; $bank_id = ''; $sameaddress = '';
        $godown_id = array(); $godown_type = ''; $single_godown = '';
        $bag_number = $bag_count = $packing_material_id = $packing_material_name = $bag_weight = array();
        if(!empty($show_invoice_id)) {
            $invoice_list = $obj->getTableRecords($GLOBALS['invoice_table'], 'invoice_id', $show_invoice_id);
            // print_r($invoice_list);

            if(!empty($invoice_list)) {
                foreach($invoice_list as $est) {
               
                    if(!empty($est['invoice_date'])) {
                        $invoice_date = date('Y-m-d', strtotime($est['invoice_date']));
                    }
                    if(!empty($est['tax'])) {
                        $taxcheck = $est['tax'];
                    }
                    if(!empty($est['tax_option'])) {
                        $tax_option = $est['tax_option'];
                    }
                    if(!empty($est['tax_type'])) {
                        $tax_type = $est['tax_type'];
                    }
                    if(!empty($est['tax_value'])) {
                        $tax_value = $est['tax_value'];
                    }
                    if(!empty($est['company_state'])) {
                        $company_state = $est['company_state'];
                    }
                    if(!empty($est['party_state'])) {
                        $party_state = $est['party_state'];
                    }
                    if(!empty($est['party_id'])) {
                        $party_id = $est['party_id'];
                    }
                    if(!empty($est['discount']) && $est['discount'] != $GLOBALS['null_value']) {
                        $discount = $est['discount'];
                    }
                    if(!empty($est['charges']) && $est['charges'] != $GLOBALS['null_value']) {
                        $charges = $est['charges'];
                    }
                    if(!empty($est['payment_mode_id']) && $est['payment_mode_id'] != $GLOBALS['null_value']) {
                        $payment_mode = $est['payment_mode_id'];
                    }
                    if(!empty($est['bank_id']) && $est['bank_id'] != $GLOBALS['null_value']) {
                        $bank_id = $est['bank_id'];
                    }
                    if(!empty($est['same_address']) && $est['same_address'] != $GLOBALS['null_value']) {
                        $same_address = $est['same_address'];
                    }
                    if(!empty($est['transport']) && $est['transport'] != $GLOBALS['null_value']) {
                        $transport = $obj->encode_decode('decrypt', $est['transport']);
                    }
                    if(!empty($est['address']) && $est['address'] != $GLOBALS['null_value']) {
                        $address = $obj->encode_decode('decrypt', $est['address']);
                    }
                    if(!empty($est['godown_type']) && $est['godown_type'] != $GLOBALS['null_value']) {
                        $godown_type = $est['godown_type'];
                    }
                    if(!empty($est['godown_id']) && $est['godown_id'] != $GLOBALS['null_value']) {
                        $godown_id = $est['godown_id'];
                        $godown_id = explode(",", $godown_id);
                        $godown_id = array_reverse($godown_id);
                    }  
                    if(!empty($est['godown_name'])) {
                        $godown_name = $est['godown_name'];
                        $godown_name = explode(",", $godown_name);
                        $godown_name = array_reverse($godown_name);
                    }
                    if(!empty($est['brand_id'])) {
                        $brand_id = $est['brand_id'];
                        $brand_id = explode(",", $brand_id);
                        $brand_id = array_reverse($brand_id);
                    }
                    if(!empty($est['brand_name'])) {
                        $brand_name = $est['brand_name'];
                        $brand_name = explode(",", $brand_name);
                        $brand_name = array_reverse($brand_name);
                    }
                    if(!empty($est['product_id'])) {
                        $product_id = $est['product_id'];
                        $product_id = explode(",", $product_id);
                        $product_id = array_reverse($product_id);
                    }
                    if(!empty($est['product_name'])) {
                        $product_name = $est['product_name'];
                        $product_name = explode(",", $product_name);
                        $product_name = array_reverse($product_name);
                    }
                    if(!empty($est['unit_id'])) {
                        $unit_id = $est['unit_id'];
                        $unit_id = explode(",", $unit_id);
                        $unit_id = array_reverse($unit_id);
                    }
                    if(!empty($est['unit_name'])) {
                        $unit_name = $est['unit_name'];
                        $unit_name = explode(",", $unit_name);
                        $unit_name = array_reverse($unit_name);
                    }
                    if(!empty($est['quantity'])) {
                        $quantity = $est['quantity'];
                        $quantity = explode(",", $quantity);
                        $quantity = array_reverse($quantity);
                    }
                    if(!empty($est['rate'])) {
                        $rate = $est['rate'];
                        $rate = explode(",", $rate);
                        $rate = array_reverse($rate);
                    }    
                    if(!empty($est['product_tax'])) {
                        $product_tax = $est['product_tax'];
                        $product_tax = explode(",", $product_tax);
                        $product_tax = array_reverse($product_tax);
                    }     
                    if(!empty($est['final_rate'])) {
                        $final_rate = $est['final_rate'];
                        $final_rate = explode(",", $final_rate);
                        $final_rate = array_reverse($final_rate);
                    }      
                        
                    if(!empty($est['amount'])) {
                        $amount = $est['amount'];
                        $amount = explode(",", $amount);
                        $amount = array_reverse($amount);
                    }
                    if(!empty($est['bag_number'])) {
                        $bag_number = $est['bag_number'];
                        $bag_number = explode(",", $bag_number);
                        $bag_number = array_reverse($bag_number);
                    }                    
                    if(!empty($est['bag_count'])) {
                        $bag_count = $est['bag_count'];
                        $bag_count = explode(",", $bag_count);
                        $bag_count = array_reverse($bag_count);
                    }                    
                    if(!empty($est['packing_material'])) {
                        $packing_material_id = $est['packing_material'];
                        $packing_material_id = explode(",", $packing_material_id);
                        $packing_material_id = array_reverse($packing_material_id);
                    }                                                            
                    if(!empty($est['packing_material_name'])) {
                        $packing_material_name = $est['packing_material_name'];
                        $packing_material_name = explode(",", $packing_material_name);
                        $packing_material_name = array_reverse($packing_material_name);
                    }                                                                                
                    if(!empty($est['bag_weight'])) {
                        $bag_weight = $est['bag_weight'];
                        $bag_weight = explode(",", $bag_weight);
                        $bag_weight = array_reverse($bag_weight);
                    }                                                                                                    
                }

            }
        }
        if($godown_type == '1') {
            $single_godown = $godown_id[0];
        }
        $godown_list = array();
        $godown_list = $obj->getTableRecords($GLOBALS['godown_table'], 'bill_company_id', $GLOBALS['bill_company_id']);
        $brand_list = array();
        $brand_list = $obj->getBrandForGodown($single_godown);
        $product_list =array();
        $product_list = $obj->getTableRecords($GLOBALS['product_table'], 'product_type', '2');
        $party_list = array();
        $party_list = $obj->getPartyList('2'); 
        $company_state = $obj->getTableColumnValue($GLOBALS['company_table'], 'company_id', $GLOBALS['bill_company_id'], 'state');
        $payment_mode_list = array();
		$payment_mode_list = $obj->getTableRecords($GLOBALS['payment_mode_table'], '','','');
        $payment_mode_count = 0;
        $payment_mode_count = count($payment_mode_list);  
        $filtered_banks = array();
        // if(!empty($payment_mode)) {
        //     $bank_list = $obj->getTableRecords($GLOBALS['bank_table'], '', '','');
        //     $filtered_banks = array();
        //     foreach($bank_list as $bank) {
        //         $payment_modes = explode(',', $bank['payment_mode_id']);
        //         if (in_array($payment_mode, $payment_modes)) {
        //             $filtered_banks[] = $bank;
        //         }
        //     }
        // }
		$filtered_banks = $obj->getTableRecords($GLOBALS['bank_table'], '','','');

        ?>
        <form class="poppins pd-20" name="invoice_form" method="POST">
			<div class="card-header">
				<div class="row p-2">
					<div class="col-lg-8 col-md-8 col-8 align-self-center">
						<div class="h5"><?php if(empty($show_invoice_id)) { echo "Add Invoice"; } else { echo "Edit Invoice"; } ?></div>
					</div>
					<div class="col-lg-4 col-md-4 col-4">
						<button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('invoice.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> &ensp; Back </button>
					</div>
				</div>
			</div>
            <div class="row justify-content-center p-3">
                <input type="hidden" name="edit_id" value="<?php if(!empty($show_invoice_id)) { echo $show_invoice_id; } ?>">
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="date" name="invoice_date" class="form-control shadow-none" placeholder="" value="<?php if (!empty($invoice_date)) { echo $invoice_date; } ?>" max="<?php echo $current_date; ?>">
                            <label>Bill Date <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-12 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border chargesaction">
                            <div class="input-group">
                                <select class="select2 select2-danger" name="party" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="GetState(this.value)">
                                    <option value="">Select Sales Party</option>
                                    <?php foreach($party_list as $list) { ?>
                                        <option value="<?php if(!empty($list['party_id'])) { echo $list['party_id']; } ?>" <?php if(!empty($party_id) && $party_id == $list['party_id']) { echo 'selected'; } ?>><?php if(!empty($list['party_details'])) { echo $obj->encode_decode('decrypt', $list['name_mobile_city']); } ?></option>
                                    <?php } ?>
                                    
                                </select>
                                <label>Select Sales Party<span class="text-danger">*</span></label>
                                <div class="input-group-append">
                                    <span class="input-group-text" onclick="Javascript:CustomAddModalContent('party');" style="background-color:#f06548!important; cursor:pointer; height:100%;"><i class="fa fa-plus text-white"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>    
                </div>
                <input type="hidden" name="party_state" value="<?php echo $party_state; ?>">
                <input type="hidden" name="company_state" value="<?php echo $company_state; ?>">
                <div class="col-lg-3 col-md-4 col-12 py-2 px-lg-1">
                    <div class="form-group party_address">
                        <div class="form-label-group in-border">
                            <textarea class="form-control" id="address" name="address" onkeydown="Javascript:KeyboardControls(this,'',300,'1');" placeholder="Enter Your Address"><?php if(!empty($address)) { echo $address; } ?></textarea>
                            <label>Delivery Address<span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" name="sameaddress" type="checkbox" value="on" id="flexCheckDefault" onchange="GetPartyAddress()" <?php if(!empty($same_address) && $same_address == 'on') { echo 'checked'; } ?>>
                        <label class="form-check-label" for="flexCheckDefault">
                            Same as party address
                        </label>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-6 py-2 px-lg-1 d-none">
                    <div class="form-group pb-2">
                        <div class="form-label-group in-border mb-0">
                            <select name="selected_payment_mode_id" class="select2 select2-danger smallfnt" style="width: 100%;" onchange="Javascript:getBankDetails(this.value);">
                                <option value="">Select</option>
                                <?php
                                    if(!empty($payment_mode_list)) {
                                        foreach($payment_mode_list as $data) { ?>
                                            <option value="<?php if(!empty($data['payment_mode_id'])) { echo $data['payment_mode_id']; } ?>" <?php if((!empty($payment_mode_count) && $payment_mode_count == 1) || (!empty($payment_mode) && $payment_mode == $data['payment_mode_id'])){ ?> selected <?php } ?>>
                                                <?php
                                                    $selected_payment_mode = $data['payment_mode_id'];

                                                    if(!empty($data['payment_mode_name'])) {
                                                        $data['payment_mode_name'] = $obj->encode_decode('decrypt', $data['payment_mode_name']);
                                                        echo $data['payment_mode_name'];
                                                    }
                                                ?>
                                            </option>
                                            <?php
                                        }
                                    }
                                ?>
                            </select>
                            <label>Select Payment Mode<span class="text-danger">*</span></label>
                        </div>
                    </div>        
                </div>
                <div class="col-lg-3 col-md-3 col-12 py-2 px-lg-1" id="bank_list">
                    <div class="form-group">
                        <div class="form-label-group in-border mt-0">
                            <select name="selected_bank_id" class="select2 select2-danger smallfnt form-control" style="width:100% !important;">
                                <option value="">Select Bank</option>
                                <?php 
                                    if(!empty($filtered_banks)){
                                        foreach($filtered_banks as $col){
                                            ?>
                                            <option value="<?php if(!empty($col['bank_id'])){echo $col['bank_id'];} ?>" <?php if(!empty($bank_id) && $col['bank_id'] == $bank_id){ ?>selected<?php } ?>>
                                                <?php 
                                                    if(!empty($col['bank_name'])){
                                                        echo $obj->encode_decode('decrypt',$col['bank_name'])." - ".$obj->encode_decode('decrypt',$col['account_number']);
                                                    }
                                                ?>
                                            </option>
                                            <?php
                                        }
                                    }
                                ?>
                            </select>
                            <label>Select Bank</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="transport" name="transport" class="form-control shadow-none" onkeydown="Javascript:KeyboardControls(this,'text',25,1);" placeholder="" value="<?php if(!empty($transport)) { echo $transport; } ?>">
                            <label>Transport<span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6 px-lg-1 py-2 godown_div">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="godown_type" id="godown_type" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="getGodownType();InvoiceGSTTypeChange();">
                                <option value="">Select Godown Type</option>
                                <option value="1" <?php if($godown_type == '1'){ ?>selected<?php } ?>>Overall Godown</option>
                                <option value="2" <?php if($godown_type == '2'){ ?>selected<?php } ?>>Productwise</option>
                            </select>
                            <label>Godown Type</label>
                            <!-- <input type="hidden" name="godown_type" value = "<?php echo $godown_type ?>"> -->
                        </div>
                    </div> 
                </div> 
                <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1 godown_cover1 <?php if($godown_type != '1'){ ?>d-none<?php } ?> godown_div">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                           <select class="select2 select2-danger" name="overall_godown_id" data-dropdown-css-class="select2-danger" style="width: 100%!important;" onchange="GetGodownBrand();"  <?php if(!empty($show_purchase_invoice_id) && $conversion_update == '0'){ echo "disabled"; } ?>>
                                <option value="">Select</option>
                                <?php
                                    if(!empty($godown_list)) {
                                        foreach ($godown_list as $data) {
                                            if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                                                ?>
                                                <option value="<?php echo $data['godown_id']; ?>" <?php if(!empty($godown_id[0]) && $godown_id[0] == $data['godown_id']) { ?>selected<?php } ?>>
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
                <div class="col-lg-2 col-md-4 col-12 py-2 px-lg-1 d-none">
                    <div class="form-group mb-1">
                        <div class="flex-shrink-0">
                            <div class="form-check form-switch form-switch-right form-switch-md">
                                <label for="FormSelectDefault" class="form-label text-muted smallfnt">GST/Non GST</label>
                                <input class="form-check-input code-switcher" type="checkbox" name="taxcheck" onchange="Javascript:InvoiceGST(this);" value="1"  type="checkbox" id="FormSelectDefault" checked>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="col-lg-2 col-md-4 col-12 py-2 px-lg-1 tax_row <?php if($taxcheck !='1'){?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" name="tax_option" style="width: 100%;" onchange="Javascript:RecalculateAll();">
                                <option value="">Select Tax Option</option>
                                <option value="1" <?php if($tax_option == '1'){ ?>selected<?php } ?>>Exclusive</option>
                                <option value="2" <?php if($tax_option == '2'){ ?>selected<?php } ?>>Inclusive</option>
                            </select>
                            <label>Tax Option<span class="text-danger">*</span></label>
                        </div>
                    </div> 
                </div> 
                <div class="col-lg-2 col-md-4 col-12 py-2 px-lg-1 tax_row <?php if($taxcheck !='1'){?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" name="tax_type" style="width: 100%;" onchange="Javascript:InvoiceGST(this);">
                                <option value="">Select Tax Type</option>
                                <option value="1" <?php if($tax_type == '1'){ ?>selected<?php } ?>>Overall</option>
                                <option value="2" <?php if($tax_type == '2'){ ?>selected<?php } ?>>Product</option>
                            </select>
                            <label>Tax Type<span class="text-danger">*</span></label>
                        </div>
                    </div> 
                </div> 
                <div class="col-lg-2 col-md-4 col-12 py-2 px-lg-1 tax_row <?php if($tax_type !='1'){ ?>d-none <?php } ?> tax_cover2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" name="tax_value" onchange="RecalculateAll();" style="width: 100%;">
                                <option value="">Select Tax</option>
                                <option value="5%" <?php if($tax_value == '5%' || $tax_value == '5'){ ?>selected<?php } ?>>5%</option>
                                <option value="12%" <?php if($tax_value == '12%' || $tax_value == '12'){ ?>selected<?php } ?>>12%</option>
                                <option value="18%" <?php if($tax_value == '18%' || $tax_value == '18'){ ?>selected<?php } ?>>18%</option>
                                <option value="28%" <?php if($tax_value == '28%' || $tax_value == '28'){ ?>selected<?php } ?>>28%</option>
                            </select>
                            <label>Tax<span class="text-danger">*</span></label>
                        </div>
                    </div> 
                </div>
            </div>    
            <div class="row justify-content-center p-3"> 
                <div class="col-lg-2 col-md-3 col-6 px-lg-1 py-2 godown_cover2 <?php if($godown_type != '2'){ ?>d-none<?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                           <select class="select2 select2-danger" name="indv_godown_id" data-dropdown-css-class="select2-danger" style="width: 100%!important;" onchange="Javascript:getGodownType();GetGodownBrand();" >
                                <option value="">Select</option>
                                <?php
                                    $count = count($godown_list);
                                    if(!empty($godown_list)) {
                                        foreach ($godown_list as $data) {
                                            if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                                                ?>
                                                <option value="<?php echo $data['godown_id']; ?>" <?php if($count == '1') { ?>selected<?php } ?>>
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
                <div class="col-lg-2 col-md-4 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="selected_brand" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="GetBrandProduct();">
                                <?php
                                    if(!empty($show_invoice_id)){
                                ?>
                                <option value="">Select Brand</option>
                                <?php foreach($brand_list as $list) { ?>
                                        <?php if(!empty($list['brand_id'])) { ?>
                                    <option value="<?php if(!empty($list['brand_id'])) { echo $list['brand_id']; } ?>"><?php if(!empty($list['brand_name'])) { echo $obj->encode_decode('decrypt', $list['brand_name']); } ?></option>
                                        <?php } ?>
                                <?php } ?>
                                <?php } ?>
                            </select>
                            <label>Select Brand</label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-2 col-md-4 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="selected_product" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="GetProductUnit();">
                                <option value="">Select Product</option>
                                <?php foreach($product_list as $list) { ?>
                                    <option value="<?php if(!empty($list['product_id'])) { echo $list['product_id']; } ?>"><?php if(!empty($list['product_name'])) { echo $obj->encode_decode('decrypt', $list['product_name']); } ?></option>
                                <?php } ?>
                            </select>
                            <label>Select Product</label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="selected_unit" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                <option>Select Unit</option>
                                
                            </select>
                            <label>Select Unit</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-2 col-md-4 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="selected_bags" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="GetProductBags();">
                                <option value="">Select Bags</option>

                            </select>
                            <label>Select Bags</label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="selected_quantity" name="selected_quantity" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="CalculateAmount()" placeholder="" required="" readonly>
                            <input type="hidden" id="selected_rate" name="selected_rate" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="CalculateAmount()" placeholder="" required="">
                            <input type="hidden" id="selected_price" name="selected_price" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="CalculateAmount()" placeholder="" required="">
                            <input type="hidden" id="selected_amount" name="selected_amount" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'');" placeholder="" required="">
                            <label>QTY</label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2 d-none">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <label>Rate</label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2 d-none">
                    <div class="form-group">
                        <div class="form-label-group in-border" style="pointer-events: none;">
                            <label>Amount</label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-1 col-md-2 col-6 px-lg-1  py-2">
                    <button class="btn btn-danger py-2" style="font-size:12px; width:100%;" type="button" onclick="AppendInvoiceProduct()">  Add </button>
                </div>
            </div>
            <div class="row">    
                <div class="col-lg-12">
                    <div class="table-responsive text-center">
                        <input type="hidden" name="product_count" value="<?php if (!empty($product_id)) { echo count($product_id); } else { echo "0"; } ?>">
                        <table class="table nowrap cursor smallfnt w-100 table-bordered invoice_table">
                            <thead class="bg-dark smallfnt">
                                <tr>
                                    <th>#</th>
                                    <th class= "godown_row <?php if($godown_type != '2') { echo 'd-none'; } ?>">Godown</th>
                                    <th>Brand</th>
                                    <th>Product</th>
                                    <th>Unit</th>
                                    <th style="width:120px;">QTY</th>
                                    <th style="width:120px;">Rate</th>
                                    <th style="width:120px;" class="tax_type_row <?php if(empty($tax_type) || $tax_type == '1') { echo 'd-none'; } ?>">Tax</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                 <?php if(!empty($show_invoice_id)) {
                                    if(!empty($product_id)) {
                                        $index = 0;
                                        $product_count = count($product_id);
                                        for($i = 0; $i < count($product_id); $i++) { ?>
                                            <tr class="product_row" id="product_row<?php echo $i; ?>">
                                                <td class="sno text-center px-2 py-2"><?php echo $product_count; ?></td>

                                                <td class="text-center px-2 py-2 godown_row <?php if($godown_type != '2') { echo 'd-none'; } ?>">
                                                    <?php if(!empty($godown_name[$i]) && $godown_name[$i] != $GLOBALS['null_value']) {
                                                        echo  $obj->encode_decode('decrypt', $godown_name[$i]);
                                                    } ?>
                                                    <input type="hidden" name="godown_id[]" id="godown_id_<?php echo $i;?>" value="<?php echo $godown_id[$i]; ?>">
                                                    <input type="hidden" name="godown_name[]" id="godown_name_<?php echo $i;?>" value="<?php echo $godown_name[$i]; ?>">
                                                </td>

                                                <td class="text-center px-2 py-2">
                                                    <?php if(!empty($brand_name[$i]) && $brand_name[$i] != $GLOBALS['null_value']) {
                                                        echo  $obj->encode_decode('decrypt', $brand_name[$i]);
                                                    } ?>
                                                    <input type="hidden" name="brand_id[]" id="brand_id_<?php echo $i;?>" value="<?php echo $brand_id[$i]; ?>">
                                                    <input type="hidden" name="brand_name[]" id="brand_name_<?php echo $i;?>" value="<?php echo $brand_name[$i]; ?>">
                                                </td>

                                                <td class="text-center px-2 py-2">
                                                    <?php if(!empty($product_name[$i]) && $product_name[$i] != $GLOBALS['null_value']) {
                                                        echo  $obj->encode_decode('decrypt', $product_name[$i]);
                                                    } ?>
                                                    <input type="hidden" name="product_id[]" id="product_id_<?php echo $i;?>" value="<?php echo $product_id[$i]; ?>">
                                                    <input type="hidden" name="product_name[]" id="product_name_<?php echo $i;?>" value="<?php echo $product_name[$i]; ?>">
                                                </td>

                                                <td class="text-center px-2 py-2">
                                                    <?php if(!empty($unit_name[$i])) {
                                                        echo  $obj->encode_decode('decrypt', $unit_name[$i]);
                                                    } ?>
                                                    <input type="hidden" name="unit_id[]" id="unit_id_<?php echo $i;?>" value="<?php echo $unit_id[$i]; ?>">
                                                    <input type="hidden" name="unit_name[]" id="unit_name_<?php echo $i;?>" value="<?php echo $unit_name[$i]; ?>">
                                                </td>

                                                <td class="text-center px-2 py-2">
                                                    <input type="text" name="quantity[]" id="quantity_<?php echo $i;?>" class="form-control shadow-none" value="<?php echo $quantity[$i]; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $i; ?>');" onfocus="Javascript:KeyboardControls(this,'number',5,'');" readonly>
                                                    <div id="bag_row_<?php echo $product_id[$i] ?>_<?php echo $brand_id[$i] ?>">
                                                        <?php
                                                            for($j=0;$j<$bag_count[$i];$j++){
                                                        ?>
                                                        <div class="d-flex">
                                                            <div class="form-group">
                                                                <div class="form-label-group in-border">
                                                                    <input type="text" id="" name="bag_number[]" value="<?php echo $bag_number[$index] ?>" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
                                                                    <label style="font-size:11px">Bag Number</label>
                                                                </div>
                                                            </div> 
                                                            <div class="form-group">
                                                                <div class="form-label-group in-border">
                                                                    <input type="hidden" name="<?php echo $product_id[$i] ?>_<?php echo $brand_id[$i] ?>_count[]">
                                                                    <input type="text" id="" name="bag_weight[]" value="<?php echo $bag_weight[$index] ?>" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="" readonly>
                                                                    <label style="font-size:11px">Bag Weight</label>
                                                                </div>
                                                            </div>
                                                        </div>                                
                                                        <?php
                                                            $index++;
                                                            }
                                                        ?>        
                                                    </div>                    
                                                </td>

                                                <td class="text-center px-2 py-2">
                                                    <input type="text" name="rate[]" id="rate_<?php echo $i;?>" class="form-control shadow-none" value="<?php echo $rate[$i]; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $i; ?>');" onfocus="Javascript:KeyboardControls(this,'number',5,'');">
                                                </td>

                                                <td class="text-end px-2 py-2 tax_type_row <?php if(empty($tax_type) || $tax_type == '1') { echo 'd-none'; } ?>">
                                                    <div class="form-group">
                                                        <div class="form-label-group in-border">
                                                            <select class="select2 select2-danger" id="tax_<?php echo $i;?>" data-dropdown-css-class="select2-danger" name="product_tax[]" style="width: 100%;" onchange="Javascript:CalcProductRowAmount('<?php echo $i; ?>');">
                                                                <option value="">Select Tax</option>
                                                                <option value="5%" <?php if(!empty($product_tax[$i]) && $product_tax[$i] == "5%") { echo 'selected'; } ?>>5%</option>
                                                                <option value="12%" <?php if(!empty($product_tax[$i]) && $product_tax[$i] == "12%") { echo 'selected'; } ?>>12%</option>
                                                                <option value="18%" <?php if(!empty($product_tax[$i]) && $product_tax[$i] == "18%") { echo 'selected'; } ?>>18%</option>
                                                                <option value="28%" <?php if(!empty($product_tax[$i]) && $product_tax[$i] == "28%") { echo 'selected'; } ?>>28%</option>
                                                            </select>
                                                            <label>Tax</label>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="text-end px-2 py-2 amount_<?php echo $i;?>">
                                                    <?php echo number_format($amount[$i], 2); ?>
                                                </td>
                                                
                                                <td class="text-center px-2 py-2">
                                                    <input type="hidden" name="price[]" id="price_<?php echo $i;?>" class="form-control shadow-none" value="<?php echo $final_rate[$i]; ?>">
                                                    <input type="hidden" name="amount[]" id="amount_<?php echo $i;?>" class="form-control shadow-none" value="<?php echo $amount[$i]; ?>">
                                                    
                                                   
                                                    <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('product', '<?php echo $i; ?>');">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                       
                                                </td>
                                            </tr>
                                        <?php $product_count--;
                                        }
                                    }
                                } ?>
                            </tbody> 
                            <tfoot>
                                <?php 
                                    $col_Span = 6; $other_col_Span = 5;
                                    if(!empty($tax_type) && $tax_type == '2') {
                                        $other_col_Span = $other_col_Span + 1;
                                        $col_Span = $col_Span + 1;
                                    } 
                                    if($godown_type == '2') {
                                        $other_col_Span = $other_col_Span + 1;
                                        $col_Span = $col_Span + 1;
                                    }
                                    

                                ?>
                                <tr>
                                    <td colspan="<?php echo $col_Span; ?> " class="text-end sub_total_row"> 
                                        Overall Total : <input type="hidden" value="" name="sub_total">
                                    </td>
                                    <td class="text-end sub_total"></td>
                                </tr>
                                <tr>
                                    <td colspan="<?php echo $other_col_Span; ?> " class="text-end discount_row"> Discount : </td>
                                    <td class="text-end">
                                        <div class="form-group w-100 float-end">
                                            <div class="form-label-group in-border">
                                                <input type="text" name="discount" class="form-control shadow-none"  value="<?php if(!empty($discount)) { echo $discount; } ?>" onfocus="Javascript:KeyboardControls(this,'number',5,'');" onkeyup="CalculateDiscount();">
                                                <label style="font-size:12px;">Discount Value</label>
                                            </div>
                                        </div> 
                                    </td>
                                    <td class="text-end discount_amount"></td>
                                </tr>
                                <tr>
                                    <td colspan="<?php echo $col_Span; ?>" class="text-end after_discount_row"> 
                                        <input type="hidden" value="" name="after_discount">
                                        Total : 
                                    </td>
                                    <td class="text-end after_discount"></td>
                                </tr>
                                <tr>
                                    <td colspan="<?php echo $other_col_Span; ?> " class="text-end charges_row">Extra Charges :</td>
                                    <td class="text-end">
                                        <div class="form-group w-100 float-end">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="charges" name="charges" class="form-control shadow-none" value="<?php if(!empty($charges)) { echo $charges; } ?>" onfocus="Javascript:KeyboardControls(this,'number',5,'1');" onkeyup="Javascript:CalculateCharges();">
                                                <label style="font-size:12px;">Charges</label>
                                            </div>
                                        </div> 
                                    </td>
                                    <td class="text-end charge_amount"></td>
                                </tr>
                                <tr>
                                    <td colspan="<?php echo $col_Span; ?>" class="text-end after_charge_row"> 
                                        <input type="hidden" value="" name="after_charge">
                                        <input type="hidden" value="" name="charge_amount">
                                        Total : 
                                    </td>
                                    <td class="text-end after_charge"></td>
                                </tr>
                                <tr class="tax_row <?php if(empty($taxcheck)) { echo 'd-none'; } ?>">
                                    <td colspan="<?php echo $other_col_Span; ?>" class="text-end tax_charge_row">Tax :</td>
                                    <td class="tax_divid">
                                        
                                    </td>
                                    <td class="text-end tax_amount"></td>
                                </tr>
                                <tr class="tax_row <?php if(empty($taxcheck)) { echo 'd-none'; } ?>  tax_type_row">
                                    <td colspan="<?php echo $col_Span; ?>" class="text-end after_tax_row"> Total : </td>
                                    <td class="text-end after_tax"></td>
                                </tr>
                                <tr>
                                    <td colspan="<?php echo $col_Span; ?> " class="text-end total_rows">Round OFF :</td>
                                    <td class="text-end round_off"></td>
                                </tr>
                                <tr>
                                    <td colspan="<?php echo $col_Span; ?> " class="text-end total_rows">
                                        <input type="hidden" value="" name="grand_total">
                                        Total :
                                    </td>
                                    <td class="text-end grand_total"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="col-md-12 py-3 text-center">
                    <button class="btn btn-danger " type="button" onClick="Javascript:SaveModalContent('invoice_form', 'invoice_changes.php', 'invoice.php');">
                        Submit
                    </button>
                </div>
            </div>
            <script src="include/select2/js/select2.min.js"></script>
            <script src="include/select2/js/select.js"></script>
            <script>
                jQuery(document).ready(function(){
                    CalculateSubtotal();
                    InvoiceGST(jQuery('#FormSelectDefault'));
                    <?php if(!empty($show_invoice_id)) { ?>
                        if(jQuery('.godown_div').length > 0) {
                            jQuery('.godown_div').attr('style', 'pointer-events: none;');
                        }
                    <?php } ?>
                });
            </script>
        </form>
		<?php
    } 

    if(isset($_POST['edit_id'])) {
        // Strings
        $party_id = ""; $party_id_error = ""; $valid_invoice = "";  $edit_id = ""; $invoice_error = ""; $draft = "0"; $price_type_error = ""; $price_type = ""; $taxcheck = ""; $tax_option = ""; $tax_type = ""; $overall_tax = ""; $product_count = ""; $company_state = ""; $party_state = ""; $product_error = ""; $invoice_id = ""; $invoice_number = "";  $invoice_date = ""; $invoice_date_error = ""; $taxcheck_error = ""; $cgst = $sgst = $igst = ""; $address = ""; $address_error = "";  
        $payment_mode = ""; $payment_mode_error = ""; $transport = ""; $transport_error = ""; $bank_id = ""; $bank_error = ""; $sameaddress = ''; $godown_type = '';
        // Arrays
        $product_ids = array(); $unit_ids = array(); $unit_names = array(); $quantity = array(); $rates = array(); $product_tax = array(); $final_rate = array(); $amount = array(); $product_names = array(); $godown_ids = array(); $godown_names = array(); $brand_ids = array(); $brand_names = array(); $stock_unique_ids = array();
       
        // Doubles
        $total_amount = 0; $round_off = 0; $grand_total = 0; $sub_total = 0; $tax_value = 0; $cgst_value = 0; $sgst_value = 0; $igst_value = 0;
       
        // Statics
        $form_name = "invoice_form"; $current_date = date('Y-m-d'); 

        $bag_count = $packing_material_id = $bag_number = $packing_material_name = $bag_weight = array();

        if(isset($_POST['edit_id'])) {
            $edit_id = $_POST['edit_id'];
            $edit_id = trim($edit_id);
        }

        if(isset($_POST['invoice_date'])) {
            $invoice_date = $_POST['invoice_date'];
            $invoice_date = trim($invoice_date);
            $invoice_date_error = $valid->valid_date($invoice_date, 'Bill Date', '1');
            if(empty($invoice_date_error)) {
                if($invoice_date > $current_date) {
                    $invoice_date_error = "Future Date not allowed";
                }
            }
        }

        if(!empty($invoice_date_error)) {
            if(!empty($valid_invoice)) {
                $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "invoice_date", $invoice_date_error, 'text');
            }
            else {
                $valid_invoice = $valid->error_display($form_name, "invoice_date", $invoice_date_error, 'text');
            }
        }

        if(isset($_POST['party'])) {
            $party_id = $_POST['party'];
            $party_id = trim($party_id);
            $party_id_error = $valid->common_validation($party_id, 'party', 'select');
        }

        if(!empty($party_id_error)) {
            if(!empty($valid_invoice)) {
                $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "party", $party_id_error, 'select');
            }
            else {
                $valid_invoice = $valid->error_display($form_name, "party", $party_id_error, 'select');
            }
        }
        if(isset($_POST['address'])) {
			$address = $_POST['address'];
			$address = $valid->clean_value($address);
            if(strlen($address) > 150){
                $address_error = "Only 150 characters allowed";
            }
            else{
                $address_error = $valid->valid_address($address,"address",1);
            }
            if(!empty($address_error)){
                if(!empty($valid_invoice)) {
                    $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "address", $address_error, 'textarea');
                }
                else {
                    $valid_invoice = $valid->error_display($form_name, "address", $address_error, 'textarea');
                }
            }
        }
        // if(isset($_POST['selected_payment_mode_id'])) {
        //     $payment_mode = $_POST['selected_payment_mode_id'];
        //     $payment_mode = trim($payment_mode);
        //     $payment_mode_error = $valid->common_validation($payment_mode, 'Payment Mode', 'select');
        // }

        // if(!empty($payment_mode_error)) {
        //     if(!empty($valid_invoice)) {
        //         $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "selected_payment_mode_id", $payment_mode_error, 'select');
        //     }
        //     else {
        //         $valid_invoice = $valid->error_display($form_name, "selected_payment_mode_id", $payment_mode_error, 'select');
        //     }
        // }
        // $cash = $obj->encode_decode('encrypt', 'cash');
        // $cash_id = $obj->getTableColumnValue($GLOBALS['payment_mode_table'], 'lower_case_name', $cash, 'payment_mode_id');
        // if(!empty($payment_mode) && ($payment_mode != $cash_id)) {
            if(isset($_POST['selected_bank_id'])) {
                $bank_id = $_POST['selected_bank_id'];
                $bank_id = trim($bank_id);
                $bank_error = $valid->common_validation($bank_id, 'Bank', 'select');
            }

            if(!empty($bank_error)) {
                if(!empty($valid_invoice)) {
                    $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "selected_bank_id", $bank_error, 'select');
                }
                else {
                    $valid_invoice = $valid->error_display($form_name, "selected_bank_id", $bank_error, 'select');
                }
            }
        // }
        if(isset($_POST['transport'])) {
            $transport = $_POST['transport'];
            $transport = trim($transport);
            $transport_error = $valid->common_validation($transport, 'transport', 'input');
        }

        if(!empty($transport_error)) {
            if(!empty($valid_invoice)) {
                $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "transport", $transport_error, 'text');
            }
            else {
                $valid_invoice = $valid->error_display($form_name, "transport", $transport_error, 'text');
            }
        }

        if(isset($_POST['taxcheck'])){
            $taxcheck = $_POST['taxcheck'];
            $taxcheck = trim($taxcheck);
            $taxcheck_error = $valid->common_validation($taxcheck, 'GST option', 'select');
            if(empty($taxcheck_error)) {
                if($taxcheck != '1' && $taxcheck != '2') {
                    $taxcheck_error = "Invalid GST option";
                }
            }
        }
        
        if(!empty($taxcheck_error)) {
            if(!empty($valid_invoice)) {
                $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, 'taxcheck', $taxcheck_error, 'text');
            } else {
                $valid_invoice = $valid->error_display($form_name, 'taxcheck', $taxcheck_error, 'text');
            }
        }

        if($taxcheck == '1') {
            $tax_type = $_POST['tax_type'];
            $tax_type = trim($tax_type);
            $tax_type_error = $valid->common_validation($tax_type, 'Tax Type', 'select');
            if(empty($tax_type_error)) {
                if($tax_type != '1' && $tax_type != '2') {
                    $tax_type_error = "Invalid Tax Type";
                }
            }
            if(!empty($tax_type_error)) {
                if(!empty($valid_invoice)) {
                    $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, 'tax_type', $tax_type_error, 'select');
                } else {
                    $valid_invoice = $valid->error_display($form_name, 'tax_type', $tax_type_error, 'select');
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
                if(!empty($valid_invoice)) {
                    $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, 'tax_option', $tax_option_error, 'select');
                } else {
                    $valid_invoice = $valid->error_display($form_name, 'tax_option', $tax_option_error, 'select');
                }
            }
        }

        if(isset($_POST['sameaddress'])) {
            $sameaddress = $_POST['sameaddress'];
        }
        if(isset($_POST['godown_type'])) {
            $godown_type = $_POST['godown_type'];
            $godown_type = trim($godown_type);
            $godown_type_error = $valid->common_validation($godown_type, 'Godown Type', 'select');
            if(empty($godown_type_error)) {
                if($godown_type != '1' && $godown_type != '2') {
                    $godown_type_error = "Invalid Godown Type";
                }
            }
            if(!empty($godown_type_error)) {
                if(!empty($valid_invoice)) {
                    $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, 'godown_type', $godown_type_error, 'select');
                } else {
                    $valid_invoice = $valid->error_display($form_name, 'godown_type', $godown_type_error, 'select');
                }
            }
        }

        if(isset($_POST['company_state'])) {
            $company_state = $_POST['company_state'];
            $company_state = trim($company_state);
        }

        if(isset($_POST['party_state'])) {
            $party_state = $_POST['party_state'];
            $party_state = trim($party_state);
        }

        if(isset($_POST['product_count'])) {
            $product_count = $_POST['product_count'];
            $product_count = trim($product_count);
        }

        if(isset($_POST['product_id'])) {
            $product_ids = $_POST['product_id'];
            $product_ids = array_reverse($product_ids);
        }

        if(isset($_POST['product_name'])) {
            $product_names = $_POST['product_name'];
            $product_names = array_reverse($product_names);
        }

        if(isset($_POST['godown_id'])) {
            $godown_ids = $_POST['godown_id'];
            $godown_ids = array_reverse($godown_ids);
        }

        if(isset($_POST['godown_name'])) {
            $godown_names = $_POST['godown_name'];
            $godown_names = array_reverse($godown_names);
        }

        if(isset($_POST['brand_id'])) {
            $brand_ids = $_POST['brand_id'];
            $brand_ids = array_reverse($brand_ids);
        }

        if(isset($_POST['brand_name'])) {
            $brand_names = $_POST['brand_name'];
            $brand_names = array_reverse($brand_names);
        }

        if(isset($_POST['unit_id'])) {
            $unit_ids = $_POST['unit_id'];
            $unit_ids = array_reverse($unit_ids);
        }

        if(isset($_POST['unit_name'])) {
            $unit_names = $_POST['unit_name'];
            $unit_names = array_reverse($unit_names);
        }

        if(isset($_POST['quantity'])) {
            $quantity = $_POST['quantity'];
            $quantity = array_reverse($quantity);
        }

        if(isset($_POST['rate'])) {
            $rate = $_POST['rate'];
            $rate = array_reverse($rate);
        }

        if(isset($_POST['product_tax'])) {
            $product_tax = $_POST['product_tax'];
            $product_tax = array_reverse($product_tax);
        }

        if(isset($_POST['price'])) {
            $final_rate = $_POST['price'];
            $final_rate = array_reverse($final_rate);
        }

        if(isset($_POST['amount'])) {
            $amount = $_POST['amount'];
            $amount = array_reverse($amount);
        }
        if(isset($_POST['bag_count'])) {
            $bag_count = $_POST['bag_count'];
            $bag_count = array_reverse($bag_count);
        }
        if(isset($_POST['packing_material_id'])) {
            $packing_material_id = $_POST['packing_material_id'];
            $packing_material_id = array_reverse($packing_material_id);
        }
        if(isset($_POST['bag_number'])) {
            $bag_number = $_POST['bag_number'];
            $bag_number = array_reverse($bag_number);
        }                
        if(isset($_POST['bag_weight'])) {
            $bag_weight = $_POST['bag_weight'];
            $bag_weight = array_reverse($bag_weight);
        }                        
        if(isset($_POST['charges'])) {
            $charges = $_POST['charges'];
            $charges = trim($charges);
        }
        // print_r($_POST);

       $sub_total = 0;$product_count = array();
        $quantity_error = '';$index = 0;$used_reels =[];$individual_tax = array();
        if(!empty($product_ids) && count($product_ids) > 0) {
            for($i = 0; $i < count($product_ids); $i++) {
                $brand_ids[$i] = trim($brand_ids[$i]);
                $godown_ids[$i] = trim($godown_ids[$i]);
                $product_ids[$i] = trim($product_ids[$i]);
                $unit_ids[$i] = trim($unit_ids[$i]);

                if(!empty($unit_ids[$i])) {
                    $unit_names[$i] = trim($unit_names[$i]);
                    $quantity[$i] = trim($quantity[$i]);
                    if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $quantity[$i]) && $quantity[$i] <= 99999 && $quantity[$i] > 0){
                        $limit = 0; $current_stock = 0;
                        $counting = 1;    
                        $rate[$i] = trim($rate[$i]);
                            if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $rate[$i]) && $rate[$i] <= 99999 && $rate[$i] > 0) {
                                $final_rate[$i] = trim($final_rate[$i]);
                                $amount[$i] = number_format((float)trim($amount[$i]), 2, '.', '');
                                if($taxcheck == '1' && $tax_type == '2' && $product_tax[$i] == '') {
                                    $tax_error = "Select The Tax";
                                    if(!empty($valid_invoice)) {
                                        $valid_invoice = $valid_invoice." ".$valid->row_error_display($form_name, 'product_tax[]', $tax_error, 'select', 'product_row', ($i+1));
                                    }
                                    else {
                                        $valid_invoice = $valid->row_error_display($form_name, 'product_tax[]', $tax_error, 'select', 'product_row', ($i+1));
                                    }
                                }
                                if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $amount[$i]) && $amount[$i] <= 999999 && $amount[$i] > 0) {
                                    $sub_total = (float)$sub_total + (float)$amount[$i];
                                } else {
                                    $product_error = "Invalid Amount For the  Product - " . $obj->encode_decode('decrypt',$product_names[$i]);
                                }
                            } else {
                                $rate_error = "Enter The Rate";
                                if(!empty($valid_invoice)) {
                                    $valid_invoice = $valid_invoice." ".$valid->row_error_display($form_name, 'rate[]', $rate_error, 'text', 'product_row', ($i+1));
                                }
                                else {
                                    $valid_invoice = $valid->row_error_display($form_name, 'rate[]', $rate_error, 'text', 'product_row', ($i+1));
                                }
                            }          
                            $product_count[$i] = count($_POST[$product_ids[$i].'_'. $brand_ids[$i].'_count']);
                            if(!empty($edit_id)) {
                                $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$godown_ids[$i], $product_ids[$i], $unit_ids[$i],'','','','','', '2',$brand_ids[$i]);

                                $limit = $obj->getProductLimit($edit_id, $godown_ids[$i], $brand_ids[$i], $product_ids[$i],$unit_ids[$i],2);
                                // echo $limit;

                                if((float)$quantity[$i] > (float)$limit) {
                                    $quantity_error = "Stock goes Negative";
                                    if(!empty($valid_invoice)) {
                                        $valid_invoice = $valid_invoice." ".$valid->row_error_display($form_name, 'quantity[]', $quantity_error, 'text', 'product_row', ($i+1));
                                    }
                                    else {
                                        $valid_invoice = $valid->row_error_display($form_name, 'quantity[]', $quantity_error, 'text', 'product_row', ($i+1));
                                    }
                                }
                            } else {
                                $current_stock = $obj->getProductLimit('',$godown_ids[$i], $brand_ids[$i], $product_ids[$i],$unit_ids[$i],'');
                                // echo $current_stock;
                                if((float)$quantity[$i] > (float)$current_stock) {
                                    $quantity_error = "Stock goes Negative";
                                    $product_error  = "Stock goes Negative for ".$obj->encode_decode('decrypt',$product_names[$i]);
                                    // if(!empty($valid_invoice)) {
                                    //     $valid_invoice = $valid_invoice." ".$valid->row_error_display($form_name, 'quantity[]', $quantity_error, 'text', 'product_row', ($i+1));
                                    // }
                                    // else {
                                    //     $valid_invoice = $valid->row_error_display($form_name, 'quantity[]', $quantity_error, 'text', 'product_row', ($i+1));
                                    // }
                                }
                            }                            
                    } else {
                        $quantity_error = "Enter the Quantity";
                        if(!empty($valid_invoice)) {
                            $valid_invoice = $valid_invoice." ".$valid->row_error_display($form_name, 'quantity[]', $quantity_error, 'text', 'product_row', ($i+1));
                        }
                        else {
                            $valid_invoice = $valid->row_error_display($form_name, 'quantity[]', $quantity_error, 'text', 'product_row', ($i+1));
                        }
                    }
                } else {
                    $product_error = "Invalid Unit";
                }
            }
        }  else {
            $product_error = "Please Append Atleast one Unit";
        }
        $total_amount = $sub_total;

        // if(empty($product_error) && empty($total_amount)) {
        //     $product_error = "Bill value cannot be 0";
        // }

        if(isset($_POST['discount'])) {
            $discount = $_POST['discount'];
            $discount = trim($discount);
            $discount_error = $valid->valid_percentage($discount,'Discount Value','0');
        }

         if(!empty($discount_error)) {
            if(!empty($valid_invoice)) {
                $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "discount", $discount_error, 'text');
            }
            else {
                $valid_invoice = $valid->error_display($form_name, "discount", $discount_error, 'text');
            }
        }

        $discount_amount = 0; $c_val = $discount;
        if(!empty($discount) && empty($discount_error)) {
            if (preg_match('/%$/', $discount)) {
                $discount = rtrim($discount, '%');
                $discount_amount =((float) $sub_total * $discount) / 100;
                $discount = $c_val;
            } else {
                $discount_amount = $discount;
            }
        }

        $after_discount = 0;
        $after_discount = (float)$sub_total - (float)$discount_amount;
       
        // echo $after_discount,"BR",$discount_amount;

        if(isset($_POST['charges'])) {
            $charges = $_POST['charges'];
            $charges = trim($charges);
            $charges_error = $valid->valid_percentage($charges,'Charges Value','0');
        }

        if(!empty($charges_error)) {
            if(!empty($valid_invoice)) {
                $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "charges", $charges_error, 'text');
            }
            else {
                $valid_invoice = $valid->error_display($form_name, "charges", $charges_error, 'text');
            }
        }

        $charges_amount = 0; $c_val = $charges;
        if(!empty($charges) && empty($charges_error)) {
            if (preg_match('/%$/', $charges)) {
                $charges = rtrim($charges, '%');
                $charges_amount = ((float) $after_discount * $charges) / 100;
                $charges = $c_val;
            } else {
                $charges_amount = $charges;
            }
        }

        $after_charges = 0;
        $after_charges = (float)$after_discount + (float)$charges_amount;
       
    
        // echo $after_charges,"BR",$charges_amount;
        $tax_amount = 0;
        if($taxcheck == 1) {
            if(isset($_POST['tax_type'])) {
                $tax_type = $_POST['tax_type'];
                $tax_type = trim($tax_type);
                $tax_error = $valid->common_validation($tax_type,'Tax Type','select');
                if(!empty($tax_error)) {
                    if(!empty($valid_invoice)) {
                        $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "tax_type", $tax_error, 'select');
                    }
                    else {
                        $valid_invoice = $valid->error_display($form_name, "tax_type", $tax_error, 'select');
                    }
                }
            }
            if(isset($_POST['tax_value'])) {
                $tax_value = $_POST['tax_value'];
                $tax_value = trim($tax_value);
                $tax_error = $valid->common_validation($tax_value,'Tax value','select');
                if(!empty($tax_error) && $tax_type == '1') {
                    if(!empty($valid_invoice)) {
                        $valid_invoice = $valid_invoice." ".$valid->error_display($form_name, "tax_value", $tax_error, 'select');
                    }
                    else {
                        $valid_invoice = $valid->error_display($form_name, "tax_value", $tax_error, 'select');
                    }
                }
            }
            // echo $sub_total;
            if(!empty($tax_type)){
                if($tax_type == 2) {
                    for($t = 0; $t < count($quantity); $t++) {
                        $dis_price = 0;
                        $dis = $_POST['discount'];
                        if($dis != '') {
                           if(preg_match('/%$/', $dis)) {
                                $dis = rtrim($dis, '%');
                                $dis_price = ((float)$rate[$t] * (float)$dis) / 100;
                            } else {
                                $dis_percentage = ((float)$dis/(float)$sub_total)*100;
                                $dis_price = ((float)$rate[$t] * (float)$dis_percentage) / 100;
                            }
                        } 
                        $after_dis = (float)$rate[$t] - (float)$dis_price;

                        if(preg_match('/%$/',$product_tax[$t])) {
                            $pro_tax = str_replace('%','',$product_tax[$t]);
                        } else {
                            $pro_tax = $product_tax[$t];
                        }
                        $pro_tax_rate = 0;
                        if($tax_option == '1') {
                            $pro_tax_rate = ((float)$after_dis * (float)$pro_tax) / 100;
                        } else if($tax_option == '2') {
                            $pro_tax_rate = ((float)$after_dis * (float)$pro_tax) / (100 + (float)$pro_tax);
                        }
                        $tax_amount += (float) $quantity[$t] * (float)$pro_tax_rate;
                    }

                    $char = $_POST['charges'];
                    $pro_tax = $product_tax;
                    for($e = 0; $e < count($pro_tax); $e++) {
                        if(preg_match('/%$/', $pro_tax[$e])) {
                            $pro_tax[$e] = rtrim($pro_tax[$e], '%');
                        }
                    }

                    $max_pro_tax = max($pro_tax);
                    $char_tax = 0;
                    if(!empty($char)) {
                        if($tax_option == '1') {
                            $char_tax = ((float)$charges_amount * $max_pro_tax) / 100;
                        } else if($tax_option == '2') {
                            $char_tax = ((float)$charges_amount * $max_pro_tax) / (100 + $max_pro_tax);
                        }
                    }

                    // echo $max_pro_tax, "<br>", $char_tax,"<br>",$charges_amount,"<br>",$char,"<br>", $tax_amount;

                    $tax_amount = (float)$tax_amount + (float)$char_tax;
                } else {
                    if(!empty($tax_value)) {
                        if (preg_match('/%$/', $tax_value)) {
                            $tax_value = rtrim($tax_value, '%');
                            $tax_amount = ((float) $after_charges * $tax_value) / 100;
                        } else {
                            $tax_amount = $tax_value;
                        }
                    }
                }
            }
        }

        if(!empty($tax_amount)) {
            if($company_state == $party_state) {
                $cgst = number_format($tax_amount/2, 2);
                $sgst = number_format($tax_amount/2, 2);
                $igst = $GLOBALS['null_value'];
            } else {
                $cgst = $GLOBALS['null_value'];
                $sgst = $GLOBALS['null_value'];
                $igst = number_format($tax_amount, 2);
            }
        }

        
        $after_tax = 0;
        $after_tax = (float)$after_charges + (float)$tax_amount;
        // echo $after_tax;
        $tax_amount = number_format($tax_amount, 2);
        
        $round_off = 0; $grand_total = 0;
        if((float)$after_tax > 0) {	
            if (strpos( $after_tax, "." ) !== false) {
                $pos = strpos($after_tax, ".");
                $decimal = substr($after_tax, ($pos + 1), strlen($after_tax));
                if($decimal != "00") {
                    if(strlen($decimal) == 1) {
                        $decimal = $decimal."0";
                    }
                    if(strlen($decimal) > 2) {
                        $next_no = substr($decimal, 2, 1);
                        $decimal = substr($decimal, 0, 2);
                        if($next_no >= 5) {
                            $decimal = $decimal + 1;
                        }
                    }

                    if($decimal >= 50) {				
                        $round_off = 100 - $decimal;
                        if($round_off < 10) {
                            $round_off = "0.0".$round_off;
                        }
                        else {
                            $round_off = "0.".$round_off;
                        }
                        
                        $grand_total = number_format($after_tax + (float)$round_off,2);
                        // echo $decimal;

                    }
                    else {
                        $decimal = "0.".$decimal;
                        $round_off = "-".$decimal;
                        $grand_total = number_format((float)$after_tax - $decimal, 2);
                    }

                }
            } else {
                $grand_total = number_format($after_tax,2);
            }
        }

        $result = "";
        if(empty($valid_invoice) && empty($product_error) && empty($invoice_error)) {
            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();	
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) { 
                $party_name_mobile_city = ""; $party_details = "";

                if(!empty($invoice_date)) {
                    $invoice_date = date('Y-m-d', strtotime($invoice_date));
                }
                
                if(!empty($party_id)) {
                    $party_name_mobile_city = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'name_mobile_city');
                    $party_details = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'party_details');
                } else {
                    $party_id = $GLOBALS['null_value'];
                    $party_name_mobile_city = $GLOBALS['null_value'];
                    $party_details = $GLOBALS['null_value'];
                }

                if(!empty($godown_ids)) {
                    $godown_ids = array_reverse($godown_ids);
                    $godown_ids = implode(",", $godown_ids);
                } else {
                    $godown_ids = $GLOBALS['null_value'];
                }
               
                if(!empty($godown_names)) {
                    $godown_names = array_reverse($godown_names);
                    $godown_names = implode(",", $godown_names);
                } else {
                    $godown_names = $GLOBALS['null_value'];
                }

                if(!empty($brand_ids)) {
                    $brand_ids = array_reverse($brand_ids);
                    $brand_ids = implode(",", $brand_ids);
                } else {
                    $brand_ids = $GLOBALS['null_value'];
                }
               
                if(!empty($brand_names)) {
                    $brand_names = array_reverse($brand_names);
                    $brand_names = implode(",", $brand_names);
                } else {
                    $brand_names = $GLOBALS['null_value'];
                }

                if(!empty($product_ids)) {
                    $product_ids = array_reverse($product_ids);
                    $product_ids = implode(",", $product_ids);
                } else {
                    $product_ids = $GLOBALS['null_value'];
                }
               
                if(!empty($product_names)) {
                    $product_names = array_reverse($product_names);
                    $product_names = implode(",", $product_names);
                } else {
                    $product_names = $GLOBALS['null_value'];
                }

                if(!empty($unit_ids)) {
                    $unit_ids = array_reverse($unit_ids);
                    $unit_ids = implode(",", $unit_ids);
                } else {
                    $unit_ids = $GLOBALS['null_value'];
                }

                if(!empty($unit_names)) {
                    $unit_names = array_reverse($unit_names);
                    $unit_names = implode(",", $unit_names);
                } else {
                    $unit_names = $GLOBALS['null_value'];
                }

                if(!empty($quantity)) {
                    $quantity = array_reverse($quantity);
                    $quantity = implode(",", $quantity);
                } else {
                    $quantity = $GLOBALS['null_value'];
                }
                
                if(!empty($rate)) {
                    $rate = array_reverse($rate);
                    $rate = implode(",", $rate);
                } else {
                    $rate = $GLOBALS['null_value'];
                }

                if(!empty($product_tax)) {
                    $product_tax = array_reverse($product_tax);
                    $product_tax = implode(",", $product_tax);
                } else {
                    $product_tax = $GLOBALS['null_value'];
                }
                if(!empty($bag_count)) {
                    $bag_count = array_reverse($bag_count);
                    $bag_count = implode(",", $bag_count);
                } else {
                    $bag_count = $GLOBALS['null_value'];
                }
                if(!empty($packing_material_id)) {
                    $packing_material_id = array_reverse($packing_material_id);
                    $packing_material_id = implode(",", $packing_material_id);
                } else {
                    $packing_material_id = $GLOBALS['null_value'];
                }
                if(!empty($packing_material_name)) {
                    $packing_material_name = array_reverse($packing_material_name);
                    $packing_material_name = implode(",", $packing_material_name);
                } else {
                    $packing_material_name = $GLOBALS['null_value'];
                }
                if(!empty($bag_number)) {
                    $bag_number = array_reverse($bag_number);
                    $bag_number = implode(",", $bag_number);
                } else {
                    $bag_number = $GLOBALS['null_value'];
                }                                                
                if(!empty($bag_weight)) {
                    $bag_weight = array_reverse($bag_weight);
                    $bag_weight = implode(",", $bag_weight);
                } else {
                    $bag_weight = $GLOBALS['null_value'];
                }                                        
                if(!empty($product_count)) {
                    $product_count = array_reverse($product_count);
                    $product_count = implode(",", $product_count);
                } else {
                    $product_count = $GLOBALS['null_value'];
                }                                                                                
                if(!empty($final_rate)) {
                    $final_rate = array_reverse($final_rate);
                    $final_rate = implode(",", $final_rate);
                } else {
                    $final_rate = $GLOBALS['null_value'];
                }

                if(!empty($amount)) {
                    $amount = array_reverse($amount);
                    $amount = implode(",", $amount);
                } else {
                    $amount = $GLOBALS['null_value'];
                }
                if(!empty($address)) {
                    $address = str_replace("\r\n", " ", $address);
                    $address = htmlentities($address,ENT_QUOTES);
                    $address = $obj->encode_decode('encrypt', $address);
                } else {
                    $address = $GLOBALS['null_value'];
                }
                if(!empty($transport)) {
                    $transport = $obj->encode_decode('encrypt', $transport);
                } else {
                    $transport = $GLOBALS['null_value'];
                }
                if(empty($sameaddress)) {
                    $sameaddress = $GLOBALS['null_value'];
                }
                if(empty($bank_id)) {
                    $bank_id = $GLOBALS['null_value'];
                }
                if(empty($charges)) {
                    $charges = $GLOBALS['null_value'];
                }
                if(empty($discount)) {
                    $discount = $GLOBALS['null_value'];
                }
                if(empty($godown_type)) {
                    $godown_type = $GLOBALS['null_value'];
                }
                if(!empty($discount_amount)) {
                    $discount_amount = number_format($discount_amount,2);
                }
                if(!empty($charges_amount)) {
                    $charges_amount = number_format($charges_amount, 2);
                }

                $created_date_time = $GLOBALS['create_date_time_label']; $creator = $GLOBALS['creator']; $creator_name = $obj->encode_decode('encrypt', $GLOBALS['creator_name']); $bill_company_id = $GLOBALS['bill_company_id']; $null_value = $GLOBALS['null_value']; $balance = 0; $invoice_insert_id = "";
                $balance =0;$stock_update=0;$stock_remove=0;$invoice_balance =0;
                if(empty($edit_id)) {
                    $action = "New invoice Created.";
                    
                    
                    $columns = array(); $values = array();
                    $columns = array('created_date_time', 'creator', 'creator_name', 'bill_company_id', 'invoice_id', 'invoice_number', 'invoice_date',  'party_id', 'party_name_mobile_city', 'party_details', 'party_state','address', 'transport','bank_id','payment_mode_id', 'same_address', 'tax', 'godown_type', 'godown_id', 'godown_name', 'brand_id', 'brand_name', 'product_id', 'product_name', 'unit_id', 'unit_name', 'quantity', 'rate', 'amount', 'final_rate', 'sub_total', 'discount', 'discount_amount','charges', 'charges_amount', 'tax_value', 'tax_option', 'tax_type','product_tax', 'cgst', 'sgst', 'igst', 'tax_amount', 'round_off', 'grand_total', 'deleted','bag_number','packing_material','packing_material_name','bag_weight','bag_count');
                    $values = array("'" . $created_date_time . "'", "'" . $creator . "'", "'" . $creator_name . "'", "'" . $bill_company_id . "'", "'" . $null_value . "'", "'" . $null_value . "'", "'" . $invoice_date . "'", "'" . $party_id . "'", "'" . $party_name_mobile_city . "'", "'" . $party_details . "'", "'" . $party_state . "'","'" . $address . "'", "'" . $transport . "'", "'" . $bank_id . "'", "'" . $payment_mode . "'", "'" . $sameaddress . "'", "'" . $taxcheck . "'" ,"'" . $godown_type . "'" ,"'" . $godown_ids . "'" ,"'" . $godown_names . "'", "'" . $brand_ids . "'" ,"'" . $brand_names . "'", "'" . $product_ids . "'" ,"'" . $product_names . "'", "'" . $unit_ids . "'" ,"'" . $unit_names . "'","'" . $quantity . "'","'" . $rate . "'","'" . $amount . "'", "'" . $final_rate . "'", "'" . $sub_total . "'","'" . $discount . "'",  "'" . $discount_amount . "'", "'" . $charges . "'",  "'" . $charges_amount . "'", "'" . $tax_value . "'", "'" . $tax_option . "'", "'" . $tax_type . "'","'" . $product_tax . "'", "'" . $cgst . "'", "'" . $sgst . "'", "'" . $igst . "'", "'" . $tax_amount . "'", "'" . $round_off ."'", "'" . $grand_total . "'", "'0'","'".$bag_number."'","'".$packing_material_id."'","'".$packing_material_name."'","'".$bag_weight."'","'".$product_count."'");

                    $invoice_insert_id = $obj->InsertSQL($GLOBALS['invoice_table'], $columns, $values, 'invoice_id', 'invoice_number', $action);

                    if(preg_match("/^\d+$/", $invoice_insert_id)) {
                        $invoice_id = $obj->getTableColumnValue($GLOBALS['invoice_table'], 'id', $invoice_insert_id, 'invoice_id');
                        $invoice_number = $obj->getTableColumnValue($GLOBALS['invoice_table'], 'id', $invoice_insert_id, 'invoice_number');
                        $invoice_balance =1;
                        $stock_update = 1;
                        $result = array('number' => '1', 'msg' => 'Invoice Successfully Created','redirection_page'=>'invoice.php');
                    }
                    else {
                        $result = array('number' => '2', 'msg' => $invoice_insert_id);
                    }
                } else {
                    $getUniqueID = "";
                    $getUniqueID = $obj->getTableColumnValue($GLOBALS['invoice_table'], 'invoice_id', $edit_id, 'id');

                    if(preg_match("/^\d+$/", $getUniqueID)) {
                        $action = "invoice Updated.";
                        

                        $columns = array(); $values = array();		
                        $columns = array( 'invoice_date',  'party_id', 'party_name_mobile_city', 'party_details', 'party_state','address', 'transport','bank_id','payment_mode_id', 'same_address',  'tax', 'godown_type', 'godown_id', 'godown_name', 'brand_id', 'brand_name', 'product_id', 'product_name', 'unit_id', 'unit_name', 'quantity', 'rate', 'amount', 'final_rate', 'sub_total', 'discount', 'discount_amount','charges', 'charges_amount', 'tax_value', 'tax_option', 'tax_type', 'product_tax','cgst', 'sgst', 'igst', 'tax_amount', 'round_off', 'grand_total','bag_number','packing_material','packing_material_name','bag_count','bag_weight');
                        $values = array( "'" . $invoice_date . "'", "'" . $party_id . "'", "'" . $party_name_mobile_city . "'", "'" . $party_details . "'", "'" . $party_state . "'","'" . $address . "'", "'" . $transport . "'", "'" . $bank_id . "'", "'" . $payment_mode . "'", "'" . $sameaddress . "'", "'" . $taxcheck . "'" ,"'" . $godown_type . "'" ,"'" . $godown_ids . "'" ,"'" . $godown_names . "'", "'" . $brand_ids . "'" ,"'" . $brand_names . "'", "'" . $product_ids . "'" ,"'" . $product_names . "'", "'" . $unit_ids . "'" ,"'" . $unit_names . "'","'" . $quantity . "'","'" . $rate . "'","'" . $amount . "'", "'" . $final_rate . "'", "'" . $sub_total . "'","'" . $discount . "'",  "'" . $discount_amount . "'", "'" . $charges . "'",  "'" . $charges_amount . "'", "'" . $tax_value . "'", "'" . $tax_option . "'", "'" . $tax_type . "'","'" . $product_tax . "'", "'" . $cgst . "'", "'" . $sgst . "'", "'" . $igst . "'", "'" . $tax_amount . "'", "'" . $round_off ."'", "'" . $grand_total . "'","'".$bag_number."'","'".$packing_material_id."'","'".$packing_material_name."'","'".$product_count."'","'".$bag_weight."'");

                        $invoice_update_id = $obj->UpdateSQL($GLOBALS['invoice_table'], $getUniqueID, $columns, $values, $action);

                        if(preg_match("/^\d+$/", $invoice_update_id)) {
                            $invoice_id = $edit_id;
                            $invoice_number = $obj->getTableColumnValue($GLOBALS['invoice_table'], 'invoice_id', $edit_id, 'invoice_number');
                            $invoice_balance =1; 
                            $stock_remove = 1;
                            $stock_update = 1;
                            $result = array('number' => '1', 'msg' => 'Invoice Updated Successfully','redirection_page'=> 'invoice.php');
                        }
                        else {
                            $result = array('number' => '2', 'msg' => $invoice_update_id);
                        }							
                    }
                }
                if(!empty($invoice_balance) && $invoice_balance == 1) {
                    // echo $invoice_number;
                    $bill_company_id = $GLOBALS['bill_company_id']; $bill_id = $invoice_id; $bill_date = $invoice_date;$credit  = 0; $debit = 0; $bill_type ="Invoice Entry";$bill_number = $invoice_number; $party_name =""; $party_type = "";  $payment_mode_name = ''; $bank_name =  ''; $open_balance_type = "Debit"; 


                    $debit  = $total_amount; 
                    
                    if(empty($credit)){
                        $credit = 0;
                    }
                    if(empty($debit)){
                        $debit = 0;
                    }

                    if(!empty($party_id)){
                        $party_name = $obj->getTableColumnValue($GLOBALS['party_table'],'party_id',$party_id,'party_name');
                        $party_type = $obj->getTableColumnValue($GLOBALS['party_table'],'party_id',$party_id,'party_type');
                        if(!empty($party_type) && $party_type == '2') {
                            $party_type = "Sales Party";
                        } else if(!empty($party_type) && $party_type == '3') {
                            $party_type = "Both Party";
                        }
                    }
                    // if(!empty($payment_mode)) {
                    //     $payment_mode_name = $obj->getTableColumnValue($GLOBALS['payment_mode_table'], 'payment_mode_id', $payment_mode, 'payment_mode_name');
                    // } else {
                    //     $payment_mode_name = $GLOBALS['null_value'];
                    // }
                    // if(!empty($bank_id)) {
                    //     $bank_name = $obj->getTableColumnValue($GLOBALS['bank_table'], 'bank_id', $bank_id, 'bank_name');
                    // } else {
                    //     $bank_name = $GLOBALS['null_value'];
                    // }
                    $update_balance ="";
                    $update_balance = $obj->UpdateBalance($bill_id,$bill_number,$bill_date,$bill_type,$party_id,$party_name,$party_type,$payment_mode,$payment_mode_name,$bank_id,$bank_name,$credit,$debit,$open_balance_type);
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
                    if(!empty($invoice_id) && !empty($invoice_number) ) {
                        $product_ids = explode(",", $product_ids);
                        $brand_ids = explode(",", $brand_ids);
                        $quantity = explode(",", $quantity);
                        $unit_ids = explode(",", $unit_ids);                        
                        $godown_ids = explode(",",$godown_ids);
                        $bag_number = explode(",",$bag_number);
                        $index = 0;
                        for($i=0; $i < count($product_ids); $i++) {
                            $finished_gsm_id = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$i],'gsm_id');
                            $finished_reel_id = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$i],'reel_id');                                                                                                                                                                
                            $stock_update = $obj->StockUpdate($GLOBALS['invoice_table'], "Out", $invoice_id,$invoice_number, $product_ids[$i],$invoice_number, $invoice_date, $godown_ids[$i], $unit_ids[$i],$quantity[$i],$finished_gsm_id,$finished_reel_id,'',$bag_number[$i],'','2',$brand_ids[$i]);
                        }
                    }
                }   
            } else {
                $result = array('number' => '2', 'msg' => 'Invalid IP');
            }
        } else {
            if(!empty($valid_invoice)) {
                $result = array('number' => '3', 'msg' => $valid_invoice);
            } else if(!empty($product_error)) {
                $result = array('number' => '2', 'msg' => $product_error);
            } else if(!empty($invoice_error)) {
                $result = array('number' => '2', 'msg' => $invoice_error);
            }
        }
        
        if(!empty($result)) {
            $result = json_encode($result);
        }
        echo $result; exit;
    }

    if(isset($_POST['page_number'])) {
		$page_number = $_POST['page_number']; $page_limit = $_POST['page_limit']; $page_title = $_POST['page_title'];
        $from_date = ""; $to_date = ""; $search_text = ""; $show_bill = '0'; $agent_id = "";$transport_id = "";
        $party_id = "";
        if(isset($_POST['from_date'])) {
            $from_date = $_POST['from_date'];
        }
        if(isset($_POST['to_date'])) {
            $to_date = $_POST['to_date'];
        }
        if(isset($_POST['show_bill'])) {
            $show_bill = $_POST['show_bill'];
        }
        if(isset($_POST['party_id'])) {
            $party_id = $_POST['party_id'];
        }

        if(isset($_POST['search_text'])) {
            $search_text = $_POST['search_text'];
        }
        $total_records_list = array();
        $total_records_list = $obj->getSalesList($from_date, $to_date, $party_id, $show_bill, 'invoice');
        
        if(!empty($search_text)) {
            $search_text = strtolower($search_text);
            $list = array();
            if(!empty($total_records_list)) {
                foreach($total_records_list as $val) {
                    if( (strpos(strtolower($val['invoice_number']), $search_text) !== false) ) {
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
        if(empty($access_error)) { 
        ?>
        
		<table class="table nowrap cursor text-center smallfnt">
            <thead class="bg-light">
                <tr>
                    <th>S.No</th>
                    <th>Date</th>
                    <th>Invoice No</th>
                    <th>Party Name</th>
                    <th>Amount</th>
                    <th>Type</th>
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
                            <td>
                                <?php echo $index; ?>
                            </td>
                            <td>
                                <?php
                                    if(!empty($list['invoice_date'])) {
                                        echo date('d-m-Y', strtotime($list['invoice_date']));
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    if(!empty($list['invoice_number']) && $list['invoice_number'] != $GLOBALS['null_value']) {
                                        echo $list['invoice_number'];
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
                                
                                if(!empty($list['deleted'])) {
                                    ?>
                                            <br><span style="color: red;">Cancelled</span>
                                    <?php	
                                }	 ?>
                            </td>
                            
                            <td>
                                <?php
                                    if(!empty($list['grand_total'])) {
                                        echo $list['grand_total'];
                                    }
                                    else {
                                        echo '-';
                                    }
                                ?>
                            </td>
                             <td class="text-center px-2 py-2">
                                <select name="rpt_type" id="<?php echo 'rpt_type_'.$list['invoice_id']; ?>" class="select2 select2-danger smallfnt form-control shadow-none" style="width:100%;border:1px solid black;">
                                    <option value="all">All</option>
                                    <option value="1">Original</option>
                                    <option value="2">Duplicate</option>
                                    <option value="3">Triplicate</option>
                                </select>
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
                                <?php 
                                        ?>
                                        <div class="dropdown">
                                            <button class="btn btn-dark show-button py-1 px-2" type="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                <li>
                                                    <a class="dropdown-item" target="_blank" onclick="open_invoice('<?php echo $list['invoice_id']; ?>',document.getElementById('<?php echo 'rpt_type_'.$list['invoice_id']; ?>').value)"><i class="fa fa-print"></i> &ensp; A4 Print</a></li>
                                                </li>
                                                <script>
                                                    function open_invoice(invoice_id,rpt_type){
                                                        var url = "reports/rpt_invoice_a4.php?view_invoice_id="+invoice_id+"&rpt_type="+rpt_type;
                                                        window.open(url,'_blank');
                                                        
                                                    }
                                                </script>
                                                <?php 
                                                    if(empty($edit_access_error) && $list['deleted'] == '0') {
                                                        ?>
                                                        <li>
                                                            <a class="dropdown-item" href="Javascript:ShowModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['invoice_id'])) { echo $list['invoice_id']; } ?>');"><i class="fa fa-pencil"></i> &ensp;Edit</a>
                                                        </li>
                                                        <?php
                                                    } 
                                                ?>  
                                                 <?php 
                                                    if(empty($delete_access_error) && $list['deleted'] == '0') {
                                                        ?>
                                                            <li>
                                                                <a class="dropdown-item" href="Javascript:DeleteModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['invoice_id'])) { echo $list['invoice_id']; } ?>');"><i class="fa fa-trash"></i> &ensp;  Delete</a>
                                                            </li>  
                                                        <?php
                                                    } 
                                                ?>  
                                            </ul>
                                        </div>
                                        <?php
                                ?>
                            </td>
                        </tr>
                        
                        <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="7" class="text-center">Sorry! No records found</td>
                    </tr>
                <?php 
                    } 
                ?>
            </tbody>
        </table>               
		<?php	}
	}

    if(isset($_REQUEST['delete_invoice_id'])) {
        $delete_invoice_id = $_REQUEST['delete_invoice_id'];
        $msg = "";
        if(!empty($delete_invoice_id)) {
            $invoice_unique_id = "";
            $invoice_unique_id = $obj->getTableColumnValue($GLOBALS['invoice_table'], 'invoice_id', $delete_invoice_id, 'id');
            if(preg_match("/^\d+$/", $invoice_unique_id)) {
                $invoice_number = "";
                $invoice_number = $obj->getTableColumnValue($GLOBALS['invoice_table'], 'invoice_id', $delete_invoice_id, 'invoice_number');

                $action = "";
                if(!empty($invoice_number)) {
                    $action = "Invoice Deleted. Number - " . $invoice_number;
                }

                $columns = array();
                $values = array();
                $columns = array('deleted', 'cancelled');
                $values = array("'1'","'1'");
                $msg = $obj->UpdateSQL($GLOBALS['invoice_table'], $invoice_unique_id, $columns, $values, $action);

                $payment_unique_id = "";
                $payment_unique_id = $obj->getTableColumnValue($GLOBALS['payment_table'], 'bill_id', $delete_invoice_id, 'id');

                $columns = array();
                $values = array();
                $columns = array('deleted');
                $values = array("'1'");
                $msg = $obj->UpdateSQL($GLOBALS['payment_table'], $payment_unique_id, $columns, $values, $action);


                $prev_stock_list = array();
                $prev_stock_list = $obj->PrevStockList($delete_invoice_id);
                if(!empty($prev_stock_list)) {
                    foreach($prev_stock_list as $data) {
                        $stock_id = $data['id'];
                        $columns = array(); $values = array();			
                        $columns = array('deleted');
                        $values = array("'1'");                    
                        $msg = $obj->UpdateSQL($GLOBALS['stock_table'], $stock_id, $columns, $values, $action);                    
                        
                    }
                }                    
            }
        }
        echo $msg;
        exit;
    }
    ?>