<?php
	include("include_files.php");
    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['grinding_module'];
        }
    }
	if(isset($_REQUEST['show_grinding_id'])) {
        $show_grinding_id = "";
        $show_grinding_id = $_REQUEST['show_grinding_id'];
        $reel_number = $case_contain = "";
        if(!empty($show_grinding_id)){
            $grinding_list = array();
            $grinding_list = $obj->getTableRecords($GLOBALS['grinding_table'], 'grinding_id', $show_grinding_id);
            $product_count = 0; $entry_date = ""; $gsm_id = "";$reel_size_id = ""; $prod_reel_number = array(); $prod_reel_weight = array(); $paper_waste = 0; $dust_waste = 0; $gsm_name = $reel_size_name = $reel_weight = ''; $product_list = array(); $unit_id = $unit_name =""; $parent_current_weight = "";
            // print_r($grinding_list);

            foreach($grinding_list as $glist){
                if(!empty($glist['entry_date'])){
                    $entry_date = date('Y-m-d', strtotime($glist['entry_date']));
                }
                if(!empty($glist['reel_number'])){
                    $reel_number = $glist['reel_number'];
                }
                $product_list = $obj->GetReelProduct($glist['reel_number']);
                $product_list = explode("$$$", $product_list);
                $case_contain = $product_list[3];
                if(!empty($glist['gsm_id'])){
                    $gsm_id = $glist['gsm_id'];
                }
                if(!empty($glist['gsm_name'])){
                    $gsm_name = $glist['gsm_name'];
                }
                if(!empty($glist['reel_size_id'])){
                    $reel_size_id = $glist['reel_size_id'];
                }
                if(!empty($glist['reel_size_name'])){
                    $reel_size_name = $glist['reel_size_name'];
                }
                if(!empty($glist['reel_weight'])){
                    $reel_weight = $glist['reel_weight'];
                }
                if(!empty($glist['parent_current_weight'])){
                    $parent_current_weight = $glist['parent_current_weight'];                        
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
            }
            $product_list = $obj->GetReelProduct($reel_number);
            $product_list = explode("$$$", $product_list);
            $unit_id = $product_list[2];

            $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$unit_id, 'unit_name');
            $unit_name = $obj->encode_decode('decrypt',$unit_name);
        }
        $reel_list = array();
        $reel_list = $obj->getGrindingReelList($reel_number);
        $can_delete = count($reel_list) > 0 ? 0 : 1;
        
        $current_date = date('Y-m-d');
        if(empty($entry_date)){
            $entry_date = $current_date;
        }
        $unit_list = array();
        $unit_list = $obj->getUnitTableRecords($GLOBALS['unit_table'], 'bill_company_id', $GLOBALS['bill_company_id']);
        
        
        ?>
        <script>
            var unit_list = <?php echo json_encode($unit_list ?? []); ?>;
        </script>
        <form class="poppins pd-20 redirection_form" name="grinding_form" method="POST">
			<div class="card-header">
				<div class="row p-2">
					<div class="col-lg-8 col-md-8 col-8 align-self-center">
						<div class="h5">Add Grinding</div>
					</div>
					<div class="col-lg-4 col-md-4 col-4">
						<button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('grinding.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> &ensp; Back </button>
					</div>
				</div>
			</div>
            <div class="row justify-content-center p-3">
                <input type="hidden" name="edit_id" value="<?php if(!empty($show_grinding_id)) { echo $show_grinding_id; } ?>">
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="date" id="entry_date" name="entry_date" class="form-control shadow-none" placeholder="" max="<?php if(!empty($current_date)) { echo $current_date; } ?>" value="<?php if(!empty($entry_date)) { echo $entry_date; } ?>" required>
                            <label>Date</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 parent_reel_div" <?php if (!empty($show_grinding_id) && empty($reel_list)) { echo "style='pointer-events: none;'"; } ?>>
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" id="reel_number" name="reel_number" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange='getReelDtls(this)'>
                                <option value="">Select</option>
                                <?php 
                                    if(!empty($reel_list)){
                                        foreach($reel_list as $rlist){
                                            ?>
                                            <option value="<?php if(!empty($rlist['reel_number'])){ echo $rlist['reel_number']; } ?>" data-product-id="<?php if(!empty($rlist['product_id'])){ echo $rlist['product_id']; } ?>" data-gsm-id="<?php if(!empty($rlist['gsm_id'])){ echo $rlist['gsm_id']; } ?>" data-reel-id="<?php if(!empty($rlist['reel_id'])){ echo $rlist['reel_id']; } ?>" data-reel-weight="<?php if(!empty($rlist['reel_weight'])){ echo $rlist['reel_weight']; } ?>" <?php if($reel_number == $rlist['reel_number']){ echo "selected"; } ?> data-unit-id="<?php if(!empty($rlist['unit_id'])){ echo $rlist['unit_id']; } ?>" data-case-contain="<?php if(!empty($rlist['case_contain'])){ echo $rlist['case_contain']; } ?>"><?php echo $rlist['reel_number']; ?></option>
                                            <?php
                                        } 
                                    } else {
                                        ?>
                                        <option value="<?php if(!empty($reel_number)){ echo $reel_number; } ?>" selected><?php if(!empty($reel_number)){ echo $reel_number; } ?></option>
                                        <?php
                                    }
                                ?>
                            </select>
                            <label>Select Reel Number</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 parent_reel_div" <?php if (!empty($show_grinding_id) && empty($reel_list)) { echo "style='pointer-events: none;'"; } ?>>
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger div_gsm" name='gsm_id' data-dropdown-css-class="select2-danger" style="width: 100%;">
                                <option value="">Select GSM</option>
                                <?php if(!empty($gsm_id) && !empty($gsm_name)) { ?>
                                    <option value="<?php if(!empty($gsm_id)) { echo $gsm_id; } ?>" selected><?php if(!empty($gsm_name)) { echo $obj->encode_decode('decrypt', $gsm_name); } ?></option>
                                <?php } ?>
                            </select>
                            <label>Select GSM</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 parent_reel_div"  <?php if (!empty($show_grinding_id) && empty($reel_list)) { echo "style='pointer-events: none;'"; } ?>>
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger div_reel_size" name='reel_size_id' data-dropdown-css-class="select2-danger" style="width: 100%;">
                                <option value="">Select Reel Size</option>
                                 <?php if(!empty($reel_size_id) && !empty($reel_size_name)) { ?>
                                    <option value="<?php if(!empty($reel_size_id)) { echo $reel_size_id; } ?>" selected><?php if(!empty($reel_size_name)) { echo $obj->encode_decode('decrypt', $reel_size_name); } ?></option>
                                <?php } ?>
                            </select>
                            <label>Select Reel Size</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 parent_reel_div d-none" style='pointer-events: none;'>
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="reel_weight" name="reel_weight" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',7,'1');" placeholder="" value="<?php if(!empty($reel_weight)) { echo $reel_weight; } ?>" required tabindex = '1'>
                            <label>Reel Weight</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 parent_reel_div" style='pointer-events: none;'>
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="parent_current_weight" name="parent_current_weight" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',7,'1');" placeholder="" value="<?php if(!empty($parent_current_weight)) { echo $parent_current_weight; } ?>" required tabindex = '1'>
                            <label>Reel Weight</label>
                        </div>
                        <div class="new_smallfnt current_reel_weight text-danger"></div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1" <?php if (!empty($show_grinding_id) && empty($reel_list)) { echo "style='pointer-events: none;'"; } ?>>
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select name="unit_name">
                                <option value="<?php if(!empty($unit_list[1]['unit_id'])) { echo $unit_list[1]['unit_id']; } ?>"><?php if(!empty($unit_list[1]['unit_name'])) { echo $obj->encode_decode('decrypt', $unit_list[1]['unit_name']); } ?></option>
                            </select>
                            <label>Unit</label>
                        </div>
                    </div>
                </div>
            </div> 
            <input type="hidden" name="case_contain" value="<?php if(!empty($case_contain)) { echo $case_contain; } ?>" id="case_contain">   
            <div class="row justify-content-center p-2"> 
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="selected_prod_reel_number" name="selected_prod_reel_number" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',12,'1');" placeholder="" required>
                            <label>Prod.Reel Number</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="selected_prod_reel_weight" name="selected_prod_reel_weight" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',7,'1');" placeholder="" required>
                            <label>Prod.Reel Weight</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select name="selected_unit_name" id="selected_unit_name">
                                <option value="1"><?php if(!empty($unit_list[0]['unit_name'])) { echo $obj->encode_decode('decrypt', $unit_list[0]['unit_name']); }?></option>
                                <option value="2" selected><?php if(!empty($unit_list[1]['unit_name'])) { echo $obj->encode_decode('decrypt', $unit_list[1]['unit_name']); }?></option>
                            </select>
                            <label>Unit</label>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="current_reel_weight" id="current_reel_weight">
                <div class="col-lg-1 col-md-2 col-6 px-lg-1  py-2">
                    <button class="btn btn-danger py-2" style="font-size:12px; width:100%;" type="button" onclick="Javascript:AddDetails();">  Add </button>
                </div>
                <div class="col-lg-8">
                    <div class="table-responsive text-center">
                        <input type="hidden" name="product_count" value="<?php if(!empty($product_count)) { echo $product_count; } else { echo '0'; } ?>">
                        <table class="table nowrap cursor smallfnt w-100 table-bordered grinding_table">
                            <thead class="bg-dark smallfnt">
                                <tr style="white-space:pre;">
                                    <th>#</th>
                                    <th>Production Reel Number</th>
                                    <th style="width:200px;">Reel Weight (KG)</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($prod_reel_number)){
                                    for($i = 0; $i < count($prod_reel_number); $i++){
                                        $rolling_stock_list = array();
                                        $rolling_stock_list = $obj->GetRollingStock($prod_reel_number[$i]);
                                        ?>
                                        <tr class="product_row" id="product_row<?php if(!empty($product_count)) { echo $product_count; } ?>">
                                            <th class="text-center px-2 py-2 sno"><?php if(!empty($product_count)) { echo $product_count; } ?></th>
                                            <th class="text-center px-2 py-2 production_reel_number">
                                                <?php
                                                    if(!empty($prod_reel_number[$i])) {
                                                        echo $prod_reel_number[$i];
                                                    }
                                                ?>   
                                                <input type='hidden' name='prod_reel_number[]' value='<?php echo $prod_reel_number[$i]; ?>'>
                                            </th>  
                                            <th class="text-center px-2 py-2 production_reel_weight">
                                                <input type='text' name='prod_reel_weight[]' class="form-control shadow-none" value='<?php echo $prod_reel_weight[$i]; ?>' onkeyup="Javascript:CalculateTotalWeight();" onfocus="Javascript:KeyboardControls(this,'number',7,'1');">
                                            </th> 
                                            <th class="text-center px-2 py-2">
                                                <?php  $reel_delete = "";
                                                $reel_delete = $obj->DeleteReelGrinding('',$prod_reel_number[$i]);
                                                if((empty($rolling_stock_list) && $can_delete == 0) && $reel_delete == '1') { ?>
                                                    <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if(!empty($product_count)) { echo $product_count; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
                                                    <?php
                                                } ?>
                                            </th>  
                                        </tr>
                                        <?php
                                        $product_count --;
                                    }
                                } ?>
                                <tr>
                                    <td></td>
                                    <td class="text-end">Total Production</td>
                                    <td class="text-center"><span class="total_production"></span>&nbsp;<span>&nbsp; Kg </span></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex">
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="paper_waste" name="paper_waste" class="form-control shadow-none" style="width:150px; margin-right:10px;" value="<?php if(!empty($paper_waste)){ echo $paper_waste; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" placeholder="" onkeyup="Javascript:CalculateTotalWeight();">
                                                    <label style="font-size:11px;">Paper Wastage</label>
                                                </div>
                                            </div> 
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="dust_waste" name="dust_waste" class="form-control shadow-none" style="width:95px;" value="<?php if(!empty($dust_waste)){ echo $dust_waste; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" placeholder="" onkeyup="Javascript:CalculateTotalWeight();">
                                                    <label style="font-size:11px;">Dust Wastage</label>
                                                </div>
                                            </div> 
                                        </div>
                                    </td>
                                    <td class="text-end">Total Wastage</td>
                                    <td class="text-center"><span class="total_waste"></span>&nbsp;<span>&nbsp; Kg</span></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td class="text-end">Total</td>
                                    <td class="text-center"><span class="total_weight"></span>&nbsp;<span>&nbsp; Kg</span></td>
                                    <td></td>
                                </tr>
                            </tbody> 
                        </table>
                    </div>
                </div>
                <div class="col-md-12 pt-3 text-center">
                    <button class="btn btn-danger" type="button" onClick="Javascript:SaveModalContent('grinding_form', 'grinding_changes.php', 'grinding.php');">
                        Submit
                    </button>
                </div>
            </div>
            <script src="include/select2/js/select2.min.js"></script>
            <script src="include/select2/js/select.js"></script>
            <script>
                <?php if(!empty($show_grinding_id) && $can_delete == 0) { ?>
                    getReelDtls(document.getElementById("reel_number"));
                    <?php
                } ?>
                <?php if(!empty($prod_reel_number)){  ?>
                    CalculateTotalWeight();
                <?php } ?>
            </script>
        </form>
		<?php
    } 
    if(isset($_POST['edit_id'])){
        $edit_id = ""; $entry_date = ""; $reel_number = ""; $gsm_id = ""; $reel_size = ""; $reel_weight = ""; $prod_reel_number = ''; $prod_reel_weight = ''; $prod_reel_numbers = array(); $prod_reel_weights = array(); $valid_grinding = ""; $result = ""; $form_name = "grinding_form"; $reel_weight = ""; $paper_waste = 0; $dust_waste = 0;

        $unit_list = array();
        $unit_list = $obj->getUnitTableRecords($GLOBALS['unit_table'], 'bill_company_id', $GLOBALS['bill_company_id']);

        if(isset($_POST['edit_id'])){
            $edit_id = $_POST['edit_id'];
        }

        if(isset($_POST['parent_current_weight'])){
            $parent_current_weight = $_POST['parent_current_weight'];
        }

        if(isset($_POST['reel_weight'])){
            $reel_weight = $_POST['reel_weight'];
        }

        if(isset($_POST['gsm_id'])){
            $gsm_id = $_POST['gsm_id'];
        }

        if(isset($_POST['reel_size_id'])){
            $reel_size_id = $_POST['reel_size_id'];
        }

        if(isset($_POST['paper_waste'])){
            $paper_waste = $_POST['paper_waste'];
        }

        if(isset($_POST['dust_waste'])){
            $dust_waste = $_POST['dust_waste'];
        }
        if(isset($_POST['case_contain'])){
            $case_contain = $_POST['case_contain'];
        }

        if(isset($_POST['entry_date'])){
            $entry_date = $_POST['entry_date'];
            $entry_date = trim($entry_date);
            $entry_date_error = $valid->valid_date($entry_date, 'Entry Date', '1');
            if(!empty($entry_date_error)) {
                if(!empty($valid_grinding)) {
                    $valid_grinding = $valid_grinding." ".$valid->error_display($form_name, 'entry_date', $entry_date_error, 'text');
                }
                else {
                    $valid_grinding = $valid->error_display($form_name, 'entry_date', $entry_date_error, 'text');
                }
            }
            $entry_date = date('Y-m-d', strtotime($entry_date));
        }

        if(isset($_POST['reel_number'])){
            $reel_number = $_POST['reel_number'];
            $reel_number = trim($reel_number);
            if(empty($reel_number)){
                $reel_number_error = 'Select Reel Number';
                if(!empty($reel_number_error)) {
                    if(!empty($valid_grinding)) {
                        $valid_grinding = $valid_grinding." ".$valid->error_display($form_name, 'reel_number', $reel_number_error, 'select');
                    }
                    else {
                        $valid_grinding = $valid->error_display($form_name, 'reel_number', $reel_number_error, 'select');
                    }
                }
            }
        }

        if(isset($_POST['prod_reel_number'])) {
            $prod_reel_numbers = $_POST['prod_reel_number'];
        }
        if(isset($_POST['prod_reel_weight'])) {
            $prod_reel_weights = $_POST['prod_reel_weight'];
        }

        $stock_unique_ids = array(); 
        if(!empty($prod_reel_numbers)){
            if(!empty($prod_reel_weights)){
                for($i = 0; $i < count($prod_reel_numbers); $i++){
                    $prod_reel_numbers[$i] = trim($prod_reel_numbers[$i]);
                    $check = $obj->CheckProdReelWeightAlreadyExists($prod_reel_numbers[$i],$edit_id);
                    if($check == '1') {
                        $product_error = "Reel Number at Row ".($i+1) . " Already Exists";
                    } else {
                        if(empty($prod_reel_numbers[$i])){
                            $product_error = "Enter Reel Number at Row ".($i+1);
                        }
                        else if(empty($prod_reel_weights[$i])){
                            $product_error = "Enter Reel Weight at Row ".($i+1);
                        }
                        else{
                            $product_list = $obj->GetReelProduct($reel_number);
                            $product_list = explode("$$$", $product_list);

                            $product_id = $product_list[0];
                            $reel_current_weight = $obj->ReelNoCurrentWeight($prod_reel_numbers[$i],'','');

                            if($reel_current_weight > $prod_reel_weights[$i]) {
                                $product_error = "Production Reel Weight For ".$prod_reel_numbers[$i]." Goes Negative";
                            }
                            
                            $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,'', $product_id, '','','',$prod_reel_numbers[$i],'','1','1','');
                        }
                    }
                }
            }
            else {
                $product_error = "Enter Production Reel Weight";
            }
        }
        else {
            $product_error = "Enter Production Reel Number";
        }
       

        $total_reel_weights = 0;
        if(!empty($prod_reel_weights)){
            $total_reel_weights = array_sum($prod_reel_weights);
        }

        if(!empty($paper_waste)){
            $total_reel_weights += $paper_waste;
        }

        if(!empty($dust_waste)){
            $total_reel_weights += $dust_waste;
        }
        $parent_reel_current_weight = $obj->ParentReelNoCurrentWeight($reel_number,$edit_id,'');

        // $total_reel_weights_ton = $total_reel_weights/(float)$case_contain;
        // if(!empty($total_reel_weights_ton) && !empty($reel_weight)){
        //     if($total_reel_weights_ton > $reel_weight){
        //         $product_error = "Production Reel Weight & Wastage must be Less than Reel Weight";
        //     }
        // }
        $parent_reel_current_weight_kg = $parent_reel_current_weight * (float)$case_contain;
        $parent_reel_current_weight_kg = trim($parent_reel_current_weight_kg);
        if(!empty($parent_reel_current_weight_kg)) {
            if((float)$parent_reel_current_weight_kg < (float)$reel_weight) {
                $product_error = "Stock goes Negative";
                if(!empty($reel_number_error)) {
                    if(!empty($valid_grinding)) {
                        $valid_grinding = $valid_grinding." ".$valid->error_display($form_name, 'reel_weight', $reel_number_error, 'text');
                    }
                    else {
                        $valid_grinding = $valid->error_display($form_name, 'reel_weight', $reel_number_error, 'text');
                    }
                }
            }
        }

        if(!empty($edit_id)) {
            if($total_reel_weights > $parent_current_weight) {
                $product_error = "Total Production Reel Weight & Wastage must be Less than Parent Reel Weight";
            }
        }

        if(empty($valid_grinding) && empty($product_error)){

            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) {
                $bill_company_id =$GLOBALS['bill_company_id'];
                $bill_company_details = "";
                if (!empty($bill_company_id)) {
                    $bill_company_details = $obj->BillCompanyDetails($bill_company_id, '');
                }

                if(!empty($prod_reel_numbers)) {
                    $prod_reel_numbers = array_reverse($prod_reel_numbers);
                    $prod_reel_numbers = implode(",", $prod_reel_numbers);
                }else{
                    $prod_reel_numbers = $GLOBALS['null_value'];
                }

                if(!empty($prod_reel_weights)) {
                    $prod_reel_weights = array_reverse($prod_reel_weights);
                    $prod_reel_weights = implode(",", $prod_reel_weights);
                }else{
                    $prod_reel_weights = $GLOBALS['null_value'];
                }

                $created_date_time = $GLOBALS['create_date_time_label']; $creator = $GLOBALS['creator'];
                $creator_name = $obj->encode_decode('encrypt', $GLOBALS['creator_name']);

                $gsm_name = "";
                $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm_id, 'gsm_name');

                $reel_size_name = "";
                $reel_size_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel_size_id, 'reel_name');

                if(empty($edit_id)) {
                    $action = "";
                    if(!empty($entry_number)) {
                        $action = "New Purchase Created. Bill No. - ".$entry_number;
                    }
                    
                    $null_value = $GLOBALS['null_value'];
                    $columns = array(); $values = array();
                    $columns = array('created_date_time', 'creator', 'creator_name','bill_company_id', 'bill_company_details',  'entry_date','reel_number', 'gsm_id', 'gsm_name', 'reel_size_id', 'reel_size_name', 'reel_weight', 'prod_reel_number', 'prod_reel_weight', 'paper_waste', 'dust_waste', 'cancelled', 'deleted','parent_current_weight');
                    $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",    "'".$entry_date."'","'".$reel_number."'", "'".$gsm_id."'", "'".$gsm_name."'", "'".$reel_size_id."'", "'".$reel_size_name."'", "'".$reel_weight."'",  "'".$prod_reel_numbers."'", "'".$prod_reel_weights."'", "'".$paper_waste."'", "'".$dust_waste."'", "'0'", "'0'","'".$parent_current_weight."'");
                    $grinding_insert_id = $obj->InsertSQL($GLOBALS['grinding_table'], $columns, $values,'grinding_id', 'entry_number', $action);
                    
                    if(preg_match("/^\d+$/", $grinding_insert_id)) {
                        $stock_update = 1;
                        $grinding_id = $obj->getTableColumnValue($GLOBALS['grinding_table'], 'id', $grinding_insert_id, 'grinding_id');
                        $entry_number = $obj->getTableColumnValue($GLOBALS['grinding_table'], 'id', $grinding_insert_id, 'entry_number');
                        $result = array('number' => '1', 'msg' => 'Reel Grinded Successfully','redirection_page' =>'grinding.php','grinding_id' => $grinding_id);
                    }
                    else {
                        $result = array('number' => '2', 'msg' => $grinding_insert_id);
                    }
                }
                else{
                    $getUniqueID = "";
                    $getUniqueID = $obj->getTableColumnValue($GLOBALS['grinding_table'], 'grinding_id', $edit_id, 'id');

                    $entry_number = "";
                    $entry_number = $obj->getTableColumnValue($GLOBALS['grinding_table'], 'grinding_id', $edit_id, 'entry_number');

                    if(preg_match("/^\d+$/", $getUniqueID)) {
                        $action = "";
                        if(!empty($entry_number)) {
                            $action = "Record Updated. Bill No. - ".$entry_number;
                        }
                        
                        $columns = array(); $values = array();						
                        $columns = array('creator_name','bill_company_id', 'bill_company_details','entry_date','reel_number', 'gsm_id', 'gsm_name', 'reel_size_id', 'reel_size_name', 'reel_weight', 'prod_reel_number', 'prod_reel_weight', 'paper_waste', 'dust_waste');
                        $values = array("'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",  "'".$entry_date."'","'".$reel_number."'", "'".$gsm_id."'", "'".$gsm_name."'", "'".$reel_size_id."'", "'".$reel_size_name."'", "'".$reel_weight."'", "'".$prod_reel_numbers."'", "'".$prod_reel_weights."'", "'".$paper_waste."'", "'".$dust_waste."'");  
                        $grinding_update_id = $obj->UpdateSQL($GLOBALS['grinding_table'], $getUniqueID, $columns, $values, $action);

                        if(preg_match("/^\d+$/", $grinding_update_id)) {
                            $stock_update = 1;
                            $grinding_id = $edit_id;
                            $result = array('number' => '1', 'msg' => 'Updated Successfully','redirection_page' =>'grinding.php');
                        }
                        else {
                            $result = array('number' => '2', 'msg' => $grinding_update_id);
                        }							
                    }
                }

                $product_list = array(); $product_id = ""; $godown_id = ""; $unit_id = "";
                $product_list = $obj->GetReelProduct($reel_number);
                $product_list = explode("$$$", $product_list);

                $product_id = $product_list[0];
                $godown_id = $product_list[1];
                $unit_id = $product_list[2];

                if($stock_update == "1"){
                    
                    if(!empty($edit_id)){
                        $stock_unique_ids[count($stock_unique_ids)] = $obj->getStockUniqueID($edit_id,'', $product_id, '','','',$reel_number,'','1','1','');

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
                    
                    $prod_reel_numbers = explode(",", $prod_reel_numbers);
                    $prod_reel_weights = explode(",", $prod_reel_weights);
                    $reel_weights_kg = $reel_weight * (float)$case_contain;
                    $total_reel_weights_ton = $total_reel_weights / (float)$case_contain;
                    $total_reel_weights_ton = number_format((float)$total_reel_weights_ton, 3, '.', '');
                    $stock_update = $obj->StockUpdate($GLOBALS['grinding_table'],'Out',$grinding_id,$entry_number,$product_id,$entry_number, $entry_date, $godown_id, $unit_list[0]['unit_id'], $total_reel_weights_ton,$gsm_id,$reel_size_id,$reel_number, $total_reel_weights_ton, '1', '1', $reel_number);

                    for($i=0; $i < count($prod_reel_numbers); $i++) {
                        
                        $stock_update = $obj->StockUpdate($GLOBALS['grinding_table'],'In',$grinding_id,$entry_number,$product_id,$entry_number, $entry_date, $godown_id, $unit_list[1]['unit_id'], $prod_reel_weights[$i],$gsm_id,$reel_size_id, $prod_reel_numbers[$i], $prod_reel_weights[$i],'1', '1', $reel_number);
                    }
                }
            }
            else {
                $result = array('number' => '2', 'msg' => 'Invalid IP');
            }
        }
        else{
            if(!empty($valid_grinding)) {
                $result = array('number' => '3', 'msg' => $valid_grinding);
            }
            else if(!empty($product_error)) {
                $result = array('number' => '2', 'msg' => $product_error);
            }
        }
        if(!empty($result)) {
            $result = json_encode($result);
        }
        echo $result; exit;
    }
    if(isset($_POST['page_number'])) {
		$page_number = $_POST['page_number'];
		$page_limit = $_POST['page_limit'];
		$page_title = $_POST['page_title']; 
        $search_text = ""; $reel_number = ""; $from_date = ""; $to_date = ""; 
        if(isset($_POST['search_text'])) {
            $search_text = $_POST['search_text'];
            $search_text = trim($search_text);
        }
        if(isset($_POST['from_date'])) {
            $from_date = $_POST['from_date'];
        }
        if(isset($_POST['to_date'])) {
            $to_date = $_POST['to_date'];
        }
    
        $total_records_list = array();
        $total_records_list = $obj->getGrindingList($search_text, $reel_number, $from_date, $to_date);
        if(!empty($search_text)) {
            $search_text = strtolower($search_text);
            $list = array();
            if(!empty($total_records_list)) {
                foreach ($total_records_list as $val) {
                    if((strpos(strtolower(html_entity_decode( $val['reel_number'])), $search_text) !== false)) {
                        $list[] = $val;
                    }
                }
            }
            $total_records_list = $list;
        }
    
        $total_pages = 0;
        $total_pages = count($total_records_list);
    
        $page_start = 0;
        $page_end = 0;
        if(!empty($page_number) && !empty($page_limit) && !empty($total_pages)) {
            if($total_pages > $page_limit) {
                if($page_number) {
                    $page_start = ($page_number - 1) * $page_limit;
                    $page_end = $page_start + $page_limit;
                }
            } else {
                $page_start = 0;
                $page_end = $page_limit;
            }
        }
    
        $show_records_list = array();
        if(!empty($total_records_list)) {
            foreach ($total_records_list as $key => $val) {
                if($key >= $page_start && $key < $page_end) {
                    $show_records_list[] = $val;
                }
            }
        }
    
        $prefix = 0;
        if(!empty($page_number) && !empty($page_limit)) {
            $prefix = ($page_number * $page_limit) - $page_limit;
        }
        if($total_pages > $page_limit) { ?>
            <div class="pagination_cover mt-3">
                <?php
                include("pagination.php");
                ?>
            </div>
            <?php 
        } 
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
                        <th>Bill No</th>
                        <th>Reel Number</th>
                        <th>GSM</th>
                        <th>Reel Size</th>
                        <th>Consumption Weight</th>
                        <th>Production Weight</th>
                        <th>Waste Weight</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                        <?php
                        if(!empty($show_records_list)) {
                            $count_unit = 0;
                            foreach ($show_records_list as $key => $list) {
                                $index = $key + 1;
    
                                if(!empty($prefix)) {
                                    $index = $index + $prefix;
                                } 
                                $product_list = $obj->GetReelProduct($list['reel_number']);
                                $product_list = explode("$$$", $product_list);
                                $unit_id = $product_list[2];

                                $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$unit_id, 'unit_name');
                                $unit_name = $obj->encode_decode('decrypt',$unit_name);
                                ?>
                                <tr style="cursor:default;">
                                    <td><?php echo $index; ?></td>    
                                    <td class="text-center">
                                        <?php
                                            if(!empty($list['entry_date'])){
                                                echo date('d-m-Y', strtotime($list['entry_date']));
                                            }
                                            
                                        ?>
                                    </td>
                                    <td>
                                        <?php if(!empty($list['entry_number'])){
                                                echo $list['entry_number'];
                                        } ?>
                                    </td>
                                    <td>
                                        <?php
                                            if(!empty($list['reel_number'])){
                                                echo $list['reel_number'];
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            if(!empty($list['gsm_name'])){
                                                $list['gsm_name'] = $obj->encode_decode('decrypt', $list['gsm_name']);
                                                echo $list['gsm_name'];
                                            }
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                            if(!empty($list['reel_size_name'])){
                                                $list['reel_size_name'] = $obj->encode_decode('decrypt', $list['reel_size_name']);
                                                echo $list['reel_size_name'];
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            if(!empty($list['reel_weight'])){
                                                echo $list['reel_weight'] . " ".$unit_name;
                                            }
                                        ?>
                                    </td>     
                                    <td>
                                        <?php
                                            if(!empty($list['prod_reel_weight'])){
                                                $reel_weights = explode(",", $list['prod_reel_weight']);
                                                echo array_sum($reel_weights) . " Kg";
                                            }
                                        ?>
                                    </td>   
                                    <td>
                                        <?php $paper = $dust = 0;
                                            if(!empty($list['paper_waste'])){
                                                $paper = $list['paper_waste'];
                                            }
                                            if(!empty($list['dust_waste'])){
                                                $dust = $list['dust_waste'];
                                            }
                                            $total_waste = (float)$paper + (float)$dust;
                                            if(!empty($total_waste)) {
                                                echo $total_waste ." Kg";
                                            } else {
                                                echo "-";
                                            }
                                        ?>
                                    </td>                               
                                    <td>
                                        <?php $edit_access_error = "";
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
                                        <?php if (empty($edit_access_error) || empty($delete_access_error)) { ?>
                                        <div class="dropdown">
                                            <a href="#" role="button" class="btn btn-dark py-1 px-2" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                <li>
                                                    <a class="dropdown-item" style="cursor:pointer;"  target="_blank" href="reports/rpt_grinding_a5.php?view_grinding_id=<?php if(!empty($list['grinding_id'])) { echo $list['grinding_id']; } ?>"><i class="fa fa-print"></i>&ensp;A5 Print</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" style="cursor:pointer;"  target="_blank" href="reports/rpt_grinding_a4.php?view_grinding_id=<?php if(!empty($list['grinding_id'])) { echo $list['grinding_id']; } ?>"><i class="fa fa-print"></i>&ensp;A4 Print</a>
                                                </li>
                                                <?php if(empty($edit_access_error)) { ?>
                                                <li><a class="dropdown-item"href="Javascript:ShowModalContent('<?php if (!empty($page_title)) { echo $page_title; } ?>', '<?php if (!empty($list['grinding_id'])) { echo $list['grinding_id']; } ?>');"><i class="fa fa-pencil"></i>&nbsp;Edit</a></li>
                                                <?php } ?>
                                                <?php
                                                    if(empty($delete_access_error)) {                                                
                                                        ?>
                                                    <li><a class="dropdown-item" href="Javascript:DeleteModalContent('<?php if (!empty($page_title)) {
                                                            echo $page_title;
                                                        } ?>', '<?php if (!empty($list['grinding_id'])) {
                                                            echo $list['grinding_id'];
                                                        } ?>');"><i class="fa fa-trash"></i>&nbsp;Delete</a></li>                                                
                                                <?php } ?>
                                            </ul>
                                        </div>
                                        <?php } ?>
                                    </td>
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
                    </tr>
                </tbody>
            </table>               
		<?php	
        }
	}

    if(isset($_REQUEST['selected_reel_number'])){
        $selected_reel_number = $_REQUEST['selected_reel_number'];
        $selected_product_id = $_REQUEST['selected_product_id'];
        $selected_reel_id = $_REQUEST['selected_reel_id'];
        $selected_gsm_id = $_REQUEST['selected_gsm_id'];
        $selected_reel_weight = $_REQUEST['selected_reel_weight'];
        $reelunit = $_REQUEST['reelunit'];
        $gsm_name = '';
        $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $selected_gsm_id, 'gsm_name');
        if(!empty($gsm_name)){
            $gsm_name = $obj->encode_decode('decrypt', $gsm_name);
            ?>
            <option value='<?php if(!empty($selected_gsm_id)){ echo $selected_gsm_id; } ?>' selected><?php if(!empty($gsm_name)){ echo $gsm_name; } ?></option>
            <?php
        }
        echo "$$$";

        $reel_name = '';
        $reel_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $selected_reel_id, 'reel_name');
        if(!empty($reel_name)){
            $reel_name = $obj->encode_decode('decrypt', $reel_name);
            ?>
            <option value='<?php if(!empty($selected_reel_id)){ echo $selected_reel_id; } ?>' selected><?php if(!empty($reel_name)){ echo $reel_name; } ?></option>
            <?php
        }
        $reel_current_weight = $obj->ParentReelNoCurrentWeight($selected_reel_number,'','');

        echo "$$$".$reel_current_weight;

        $unit_name = "";
        if(!empty($reelunit)) {
            $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $reelunit, 'unit_name');
            $unit_name = $obj->encode_decode('decrypt',$unit_name);
        }

        echo "$$$" . $unit_name;

    }

    if(isset($_REQUEST['product_row_index'])){
        $selected_prod_reel_number = ""; $selected_prod_reel_weight = ""; $product_row_index = "";
        if(isset($_REQUEST['product_row_index'])){
            $product_row_index = $_REQUEST['product_row_index'];
        }
        if(isset($_REQUEST['selected_prod_reel_number'])){
            $selected_prod_reel_number = $_REQUEST['selected_prod_reel_number'];
        }
        if(isset($_REQUEST['selected_prod_reel_weight'])){
            $selected_prod_reel_weight = $_REQUEST['selected_prod_reel_weight'];
        }
        ?>
        <tr class="product_row" id="product_row<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>">
            <th class="text-center px-2 py-2 sno"><?php if(!empty($product_row_index)) { echo $product_row_index; } ?></th>
            <th class="text-center px-2 py-2 production_reel_number">
                <?php
                    if(!empty($selected_prod_reel_number)) {
                        echo $selected_prod_reel_number;
                    }
                ?>   
                <input type='hidden' name='prod_reel_number[]' value='<?php echo $selected_prod_reel_number; ?>'>
            </th>  
            <th class="text-center px-2 py-2 production_reel_weight">
                
                <input type='text' name='prod_reel_weight[]' class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',10,'1');" value='<?php echo $selected_prod_reel_weight; ?>' onkeyup="Javascript:CalculateTotalWeight();"> 
            </th>
            <th class="text-center px-2 py-2">
                <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
            </th>  
        </tr>     
        <?php
    }

     if(isset($_REQUEST['delete_grinding_id'])) {
        $delete_grinding_id = $_REQUEST['delete_grinding_id'];
        $msg = "";
        if(!empty($delete_grinding_id)) {
            $grinding_unique_id = "";
            $grinding_unique_id = $obj->getTableColumnValue($GLOBALS['grinding_table'], 'grinding_id', $delete_grinding_id, 'id');
            if(preg_match("/^\d+$/", $grinding_unique_id)) {
                $grinding_number = "";
                $grinding_number = $obj->getTableColumnValue($GLOBALS['grinding_table'], 'grinding_id', $delete_grinding_id, 'entry_number');
                $check_delete = $obj->CheckDeleteGrinding($grinding_unique_id);
                if($check_delete == '1') {
                    $msg = "Cannot Delete Grinding.";
                    echo $msg;
                    exit;
                }
                $action = "";
                $stock_delete = "";
                $stock_delete = $obj->DeleteStockGrinding($delete_grinding_id);
                // echo $stock_delete;
                if($stock_delete == '1') {
                    $reel_delete = "";
                    $reel_delete = $obj->DeleteReelGrinding($delete_grinding_id,'');
                    if($reel_delete == "1") {
                        if(!empty($grinding_number)) {
                            $action = "grinding Deleted. Number - " . $grinding_number;
                        }

                        $columns = array();
                        $values = array();
                        $columns = array('deleted');
                        $values = array("'1'");
                        $msg = $obj->UpdateSQL($GLOBALS['grinding_table'], $grinding_unique_id, $columns, $values, $action);
                    } else {
                        $msg = "Cannot Delete Grinding";
                    }
                }
                else {
                    $msg = "Stock Goes Negative. Cannot Delete Grinding";
                }
            }
        }
        echo $msg;
        exit;
    }
    ?>