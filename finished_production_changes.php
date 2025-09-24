<?php
	include("include_files.php");
    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        $company_count = $obj->CompanyCount();
        if(empty($company_count)) {
            header("Location:dashboard.php");
            exit;
        }
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['finished_production_module'];
            include("permission_check.php");
        }
    }
	if(isset($_REQUEST['show_finished_production_id'])) { 
        $show_finished_production_id = "";
        $show_finished_production_id = $_REQUEST['show_finished_production_id'];

         $finished_production_date = date('Y-m-d'); $current_date = date('Y-m-d');

        $godown_list = array();
        $godown_list = $obj->getTableRecords($GLOBALS['godown_table'], '', '', '');

        $brand_list = array();
        $brand_list = $obj->getTableRecords($GLOBALS['brand_table'], '', '', '');        
        
        $product_ids = array(); $product_names = array(); $quantity = array();
        $godown_id = "";$product_count = 0;$godown_ids = ''; $godown_names = array();$brand_ids = array(); $brand_names = array(); $total_quantity = array();
        $material_type = "";$product_type="";$gsm_id=array();$reel_id=array();

        $gsm_names = $reel_names = $bag_number = $packing_material = $packing_material_name = $bag_count = $bag_type = $bag_weight = array();

        $finished_production_list = array();
        $finished_production_list = $obj->getTableRecords($GLOBALS['finished_production_table'], 'finished_production_id', $show_finished_production_id, '');
        if(!empty($finished_production_list)) {
            foreach($finished_production_list as $data) {
                if(!empty($data['godown_id'])) {
                    $godown_ids =$data['godown_id'];
                }
                if(!empty($data['finished_production_date'])) {
                    $finished_production_date = date('Y-m-d', strtotime($data['finished_production_date']));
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
                if(!empty($data['quantity']) && $data['quantity'] != $GLOBALS['null_value']) {
                    $quantity = $data['quantity'];
                    $quantity = explode(",", $quantity);
                    $quantity = array_reverse($quantity);
                }
                if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                    $brand_ids = $data['brand_id'];
                    $brand_ids = explode(",", $brand_ids);
                    $brand_ids = array_reverse($brand_ids);
                }
                if(!empty($data['brand_name']) && $data['brand_name'] != $GLOBALS['null_value']) {
                    $brand_names = $data['brand_name'];
                    $brand_names = explode(",", $brand_names);
                    $brand_names = array_reverse($brand_names);
                }
                if(!empty($data['gsm_id']) && $data['gsm_id'] != $GLOBALS['null_value']) {
                    $gsm_id = $data['gsm_id'];
                    $gsm_id = explode(",", $gsm_id);
                    $gsm_id = array_reverse($gsm_id);
                }                
                if(!empty($data['gsm_name']) && $data['gsm_name'] != $GLOBALS['null_value']) {
                    $gsm_names = $data['gsm_name'];
                    $gsm_names = explode(",", $gsm_names);
                    $gsm_names = array_reverse($gsm_names);
                }                                
                if(!empty($data['reel_id']) && $data['reel_id'] != $GLOBALS['null_value']) {
                    $reel_id = $data['reel_id'];
                    $reel_id = explode(",", $reel_id);
                    $reel_id = array_reverse($reel_id);
                }                                
                if(!empty($data['reel_name']) && $data['reel_name'] != $GLOBALS['null_value']) {
                    $reel_names = $data['reel_name'];
                    $reel_names = explode(",", $reel_names);
                    $reel_names = array_reverse($reel_names);
                }                                                                
                if(!empty($data['bag_number']) && $data['bag_number'] != $GLOBALS['null_value']) {
                    $bag_number = $data['bag_number'];
                    $bag_number = explode(",", $bag_number);
                    $bag_number = array_reverse($bag_number);
                }                                                                                
                if(!empty($data['packing_material']) && $data['packing_material'] != $GLOBALS['null_value']) {
                    $packing_material = $data['packing_material'];
                    $packing_material = explode(",", $packing_material);
                    $packing_material = array_reverse($packing_material);
                }                                                                                
                if(!empty($data['packing_material_name']) && $data['packing_material_name'] != $GLOBALS['null_value']) {
                    $packing_material_name = $data['packing_material_name'];
                    $packing_material_name = explode(",", $packing_material_name);
                    $packing_material_name = array_reverse($packing_material_name);
                }                                                                                
                if(!empty($data['bag_count']) && $data['bag_count'] != $GLOBALS['null_value']) {
                    $bag_count = $data['bag_count'];
                    $bag_count = explode(",", $bag_count);
                    $bag_count = array_reverse($bag_count);
                }                                                                                                                                
                if(!empty($data['bag_type']) && $data['bag_type'] != $GLOBALS['null_value']) {
                    $bag_type = $data['bag_type'];
                    $bag_type = explode(",", $bag_type);
                    $bag_type = array_reverse($bag_type);
                }                                                                                                                                                
                if(!empty($data['bag_weight']) && $data['bag_weight'] != $GLOBALS['null_value']) {
                    $bag_weight = $data['bag_weight'];
                    $bag_weight = explode(",", $bag_weight);
                    $bag_weight = array_reverse($bag_weight);
                }                                                                                                                                                                
            }
        }

        ?>
        <form class="poppins pd-20 redirection_form" name="finished_production_form" method="POST">
			<div class="card-header">
				<div class="row p-2">
					<div class="col-lg-8 col-md-8 col-8 align-self-center">
                        <?php if(!empty($show_finished_production_id)) { ?>
	    					<div class="h5">Edit Finished Production</div>
                        <?php }
						else { ?>
    						<div class="h5">Add Finished Production</div>
                        <?php } ?>
					</div>
					<div class="col-lg-4 col-md-4 col-4">
						<button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('finished_production.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> &ensp; Back </button>
					</div>
				</div>
			</div>
            <div class="row justify-content-center p-3">
                <input type="hidden" name="edit_id" value="<?php if(!empty($show_finished_production_id)) { echo $show_finished_production_id; } ?>">
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="date" id="finished_production_date" name="finished_production_date" value="<?php if(!empty($finished_production_date)) { echo $finished_production_date; } ?>"  max="<?php if(!empty($current_date)) { echo $current_date; } ?>" class="form-control shadow-none" placeholder="" required>
                            <label>Date</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="selected_godown_id" data-dropdown-css-class="select2-danger" style="width: 100%;" <?php if(!empty($show_finished_production_id)){ ?>disabled<?php } ?>>
                                <option value="">Select</option>
                                <?php
                                    if(!empty($godown_list)) {
                                        foreach ($godown_list as $data) {
                                            if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                                                ?>
                                                <option value="<?php echo $data['godown_id']; ?>" <?php if(!empty($godown_ids) && $godown_ids == $data['godown_id']) { ?>selected<?php } ?>>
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
                            <label>Select Godown</label>
                        </div>
                    </div>
                </div>                
            </div>
            <?php
                if(!empty($show_finished_production_id)){
                    ?>
                        <input type="hidden" name="selected_godown_id" value="<?php if(!empty($godown_ids)){ echo $godown_ids; } ?>">
                    <?php
                }
            ?>
            <div class="row justify-content-center p-3">    
                <div class="col-lg-2 col-md-4 col-12 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" name="brand_id" id="brand_id" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="getBrandProducts()">
                                <option value="">Select Brand</option>
                                <?php
                                    if(!empty($brand_list)) {
                                        foreach ($brand_list as $data) {
                                            if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                                                ?>
                                                <option value="<?php echo $data['brand_id']; ?>">
                                                    <?php
                                                        if(!empty($data['brand_name']) && $data['brand_name'] != $GLOBALS['null_value']) {
                                                            echo $obj->encode_decode('decrypt', $data['brand_name']);
                                                        }
                                                    ?>
                                                </option>
                                                <?php
                                            }
                                        }
                                    }
                                ?>
                            </select>
                            <label>Select Brand</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-2 col-md-2 col-12 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border chargesaction itemsaction">
                            <div class="input-group ">
                                <select class="select2 select2-danger" name="selected_item_id" id="selected_item_id" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="getproductDetails();">
                                    <option value="">Select Product</option>
                                </select>
                                <label>Select Product</label>
                                <div class="input-group-append">
                                    <button class="btn btn-success input-group-text" style="background-color:#20ac15;font-size:12px;width:100%;justify-content: center;" type="button" onClick="Javascript:CustomProductModal(this,'finished_production');"><i class="fa fa-plus" style='color:white;'></i></button>
                                </div> 
                             </div>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-1 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" id="reel_id" name="reel_id">
                                <option value="">Reel Size</option>
                            </select>
                            <label>Reel Size</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-1 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" id="gsm_id" name="gsm_id">
                                <option value="">GSM</option>
                            </select>
                            <label>GSM</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" name="selected_quantity" id="selected_quantity" class="form-control shadow-none" onkeydown="Javascript:KeyboardControls(this,'',150,'1');" placeholder="" required>
                            <label>Production Weight</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <?php if(!empty($unit_name)) {
                                echo $unit_name;
                            } ?>
                        </div>
                        <select class="select2 select2-danger unit_name" data-dropdown-css-class="select2-danger" style="width: 100%;" id="unit_name" name="unit_name">
                            <option value="">Select Unit</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-1 col-md-2 col-6 px-lg-1  py-2">
                    <button class="btn btn-danger py-2" style="font-size:12px; width:100%;" type="button" onclick="Javascript:AddDetails('finished_production_form');">  Add </button>
                </div>
            </div>    
            <div class="row justify-content-center p-2"> 
                <div class="col-lg-11">
                    <div class="table-responsive text-center">
                        <input type="hidden" name="product_count" value="<?php if(!empty($product_count)) { echo $product_count; } else { echo '0'; } ?>">                                
                        <table class="table nowrap cursor smallfnt w-100 table-bordered stock_adjustment_table">
                            <thead class="bg-dark smallfnt">
                                <tr style="white-space:pre;">
                                    <th>#</th>
                                    <th>Brand</th>
                                    <th>Product</th>
                                    <th>Size</th>
                                    <th>GSM</th>
                                    <th style="width: 150px;">Weight</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $index = 0;
                                if(!empty($product_ids)) {                                                
                                    for($i=0; $i < count($product_ids); $i++) {
                                        ?>
                                            <tr class="product_row" id="product_row<?php if(!empty($product_count)) { echo $product_count; } ?>">
                                                <td class="sno"><?php if(!empty($product_count)) { echo $product_count; } ?></td>
                                                <td>
                                                    <?php
                                                        if(!empty($brand_ids[$i])) {
                                                            $brand_name = "";
                                                            $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'], 'brand_id', $brand_ids[$i], 'brand_name');
                                                            if(!empty($brand_name) && $brand_name != $GLOBALS['null_value']) {
                                                                echo $obj->encode_decode('decrypt', $brand_name);
                                                            }
                                                        }
                                                    ?>
                                                    <input type="hidden" name="brand_id[]" value="<?php if(!empty($brand_ids[$i])) { echo $brand_ids[$i]; } ?>">                                                               
                                                </td>                                                
                                                <td>
                                                    <?php
                                                        if(!empty($product_ids[$i])) {
                                                            $product_name = "";
                                                            $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'product_name');
                                                            if(!empty($product_name) && $product_name != $GLOBALS['null_value']) {
                                                                echo $obj->encode_decode('decrypt', $product_name);
                                                            }
                                                        }
                                                    ?>
                                                    <input type="hidden" name="product_id[]" id="product_id_<?php echo $product_count;?>" value="<?php if(!empty($product_ids[$i])) { echo $product_ids[$i]; } ?>">
                                                </td>
                                                <td>
                                                    <?php
                                                        if(!empty($gsm_id[$i])) {
                                                            $gsm_name = "";
                                                            $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm_id[$i], 'gsm_name');
                                                            if(!empty($gsm_name) && $gsm_name != $GLOBALS['null_value']) {
                                                            echo $obj->encode_decode('decrypt', $gsm_name);
                                                            }
                                                        }
                                                    ?>
                                                    <input type="hidden" name="gsm_id[]" value="<?php if(!empty($gsm_id[$i])) { echo $gsm_id[$i]; } ?>">
                                                </td>                            
                                                <td>
                                                    <?php
                                                        if(!empty($reel_id[$i])) {
                                                            $reel_name = "";
                                                            $reel_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel_id[$i], 'reel_name');
                                                            if(!empty($reel_name) && $reel_name != $GLOBALS['null_value']) {
                                                                echo $obj->encode_decode('decrypt', $reel_name);
                                                            }
                                                        } 
                                                    ?>
                                                    <input type="hidden" name="reel_id[]" value="<?php if(!empty($reel_id[$i])) { echo $reel_id[$i]; } ?>">
                                                </td>                                                        
                                                <td class="">
                                                    <div>
                                                         <div class="d-flex">
                                                            <div class="form-group">
                                                                <div class="form-label-group in-border">
                                                                    <input type="text" name="quantity[]" id="quantity_<?php echo $product_count;?>" class="form-control shadow-none" value="<?php if(!empty($quantity[$i])) { echo $quantity[$i]; }else{ echo "0"; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:CheckBagCounts('<?php echo $product_count; ?>');">
                                                                    <label>
                                                                        <?php $unit_name = "";
                                                                        $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'unit_name');
                                                                        if(!empty($unit_name) && $unit_name != $GLOBALS['null_value']) {
                                                                            echo "&nbsp;&nbsp;". $obj->encode_decode('decrypt', $unit_name);
                                                                        } ?>                                                                        
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="bag_count[]" id="bag_count_<?php echo $product_count;?>" class="form-control shadow-none" value="<?php if(!empty($bag_count[$i])) { echo $bag_count[$i]; }else{ echo "0"; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);">                
                                                    <input type="hidden" name="packing_material_id[]" id="packing_material_id_<?php echo $product_count;?>" class="form-control shadow-none" value="<?php if(!empty($packing_material[$i])) { echo $packing_material[$i]; }else{ echo "0"; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);">
                                                    <div id="bag_row_<?php echo $product_count ?>"><b>
                                                        <?php 
                                                        if(!empty($packing_material_name[$i]) && $packing_material_name[$i] != $GLOBALS['null_value']) {
                                                            echo $obj->encode_decode('decrypt', $packing_material_name[$i]);
                                                        }
                                                        ?>
                                                        </b>
                                                        <?php
                                                        $can_delete = true;
                                                        if(!empty($bag_count)){
                                                            if($bag_count[$i] != '' || $bag_count[$i] != $GLOBALS['null_value']){
                                                                for($j = 0; $j < $bag_count[$i]; $j++){
                                                                    $bag_exists = $obj->getTableColumnValue($GLOBALS['stock_table'], 'reel_weight', $bag_number[$index], 'id');
                                                                    if (!empty($bag_exists)) {
                                                                        $can_delete = false;
                                                                    }                                                        
                                                                ?>   
                                                                <div class="d-flex">
                                                                    <div class="form-group">
                                                                        <div class="form-label-group in-border">
                                                                            <input type="hidden" name="bag_type[]" value="W">
                                                                            <!-- <select class="select2 select2-danger" name="bag_type[]" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                                                                <option value="">Select</option>
                                                                                <option value="W" <?php if(!empty($bag_type[$index]) && $bag_type[$index] == "W"){ ?>selected<?php } ?>>W</option>                                    
                                                                                <option value="B" <?php if(!empty($bag_type[$index]) && $bag_type[$index] == "B"){ ?>selected<?php } ?>>B</option>                                                                        
                                                                            </select>
                                                                            <label style="font-size:11px">Bag Type</label> -->
                                                                        </div>
                                                                    </div> 
                                                                    <div class="form-group">
                                                                        <div class="form-label-group in-border">
                                                                            <input type="text" id="" name="bag_number[]" value="<?php if(!empty($bag_number[$index])){ echo $bag_number[$index]; } ?>" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
                                                                            <label style="font-size:11px">Bag Number</label>
                                                                        </div>                                                                        
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <div class="form-label-group in-border">
                                                                            <input type="text" id="" name="bag_weight[]" value="<?php if(!empty($bag_weight[$index])){ echo $bag_weight[$index]; } ?>" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
                                                                            <label style="font-size:11px">Bag Weight</label>
                                                                        </div>
                                                                    </div>
                                                                </div>                    
                                                            <?php
                                                                $index++;
                                                                break;
                                                                }
                                                        }
                                                    }
                                                    ?>
                                                    </div>                    
                                                </td>
                                                <td>
                                                <?php
                                                    $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                                    $current_inward_stock = $obj->getInwardQty($show_finished_production_id,$godown_ids,$product_ids[$i],'','','','',$brand_ids[$i],'','2');
                                                    $current_outward_stock = $obj->getOutwardQty($show_finished_production_id,$godown_ids,$product_ids[$i],'','','','',$brand_ids[$i],'','2');                                                                                                                                
                                                    $current_unit_stock = $current_inward_stock - $current_outward_stock;
                                                    if($current_unit_stock < 0) {
                                                            ?>
                                                            <span class="text-danger" style="font-weight:bold!important;">Can't Delete</span>                                                                     
                                                            <?php
                                                    }else{
                                                        ?>
                                                            <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if(!empty($product_count)) { echo $product_count; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>                                                                    
                                                        <?php
                                                    }            
                                                ?>                                                
                                                </td>
                                            </tr>
                                    <?php
                                        $product_count --;
                                    }
                                }
                            ?>
                            </tbody> 
                        </table>
                    </div>
                </div>
                <div class="col-md-12 pt-3 text-center">
                    <button class="btn btn-danger" type="button" onClick="Javascript:SaveModalContent('finished_production_form', 'finished_production_changes.php', 'finished_production.php');">
                        Submit
                    </button>
                </div>
            </div>
            <script src="include/select2/js/select2.min.js"></script>
            <script src="include/select2/js/select.js"></script>
        </form>
		<?php
    } 

    if(isset($_POST['edit_id'])){

        function combineAndSumUp ($myArray) {
            $finalArray = Array ();
            foreach ($myArray as $nkey => $nvalue) {
                $has = false;
                $fk = false;
                foreach ($finalArray as $fkey => $fvalue) {
                    if(($fvalue['godown_id'] == $nvalue['godown_id']) && ($fvalue['product_id'] == $nvalue['product_id']) && ($fvalue['unit_id'] == $nvalue['unit_id'])) {    
                        $has = true;
                        $fk = $fkey;
                        break;
                    }
                }
    
                if($has === false) {
                    $finalArray[] = $nvalue;
                } else {
                    $finalArray[$fk]['product_id'] = $nvalue['product_id'];
                    $finalArray[$fk]['godown_id'] = $nvalue['godown_id'];
                    $finalArray[$fk]['unit_id'] = $nvalue['unit_id'];                    
                    $finalArray[$fk]['quantity'] += $nvalue['quantity'];
                }
            }
            return $finalArray;
            // print_r($final_array);
        }


        $finished_production_date = ""; $finished_production_date_error = "";
        $godown_id = $godown_names = ""; $godown_id_error = ""; $product_ids = array();
        $quantity = array();$product_error = "";$product_names = array();
        $stock_unique_ids = array();
        $valid_finished_production = ""; $form_name = "finished_production_form"; $edit_id = ""; 
        $brand_ids = array(); $brand_names = array();$gsm_names = array();$reel_names = array();
        $gsm_id=array();$reel_id = array();$bag_number = $packing_material = $bagcount = $packing_material_name =  array();
        $finished_production_id = ""; $finished_production_number = "";
        $bag_type = $bag_weight = array();
        if(isset($_POST['edit_id'])) {
            $edit_id = $_POST['edit_id'];
            $edit_id = trim($edit_id);
        }
   
        if(isset($_POST['finished_production_date'])) {
            $finished_production_date = $_POST['finished_production_date'];
            $finished_production_date = trim($finished_production_date);
            $finished_production_date_error = $valid->valid_date($finished_production_date, 'Date', '1');
            if(!empty($finished_production_date_error)) {
                if(!empty($valid_finished_production)) {
                    $valid_finished_production = $valid_finished_production." ".$valid->error_display($form_name, 'finished_production_date', $finished_production_date_error, 'text');
                }
                else {
                    $valid_finished_production = $valid->error_display($form_name, 'finished_production_date', $finished_production_date_error, 'text');
                }
            }
        }
        if(isset($_POST['selected_godown_id'])) {
            $godown_id = $_POST['selected_godown_id'];
            if(empty($godown_id))
            {
                $godown_id_error ="Select Godown";
            }
            if(!empty($godown_id_error)) {
                if(!empty($valid_finished_production)) {
                    $valid_finished_production = $valid_finished_production." ".$valid->error_display($form_name, 'selected_godown_id', $godown_id_error, 'select');
                }
                else {
                    $valid_finished_production = $valid->error_display($form_name, 'selected_godown_id', $godown_id_error, 'select');
                }
            }

        }

        if(isset($_POST['product_id'])) {
            $product_ids = $_POST['product_id'];
        }
        if(isset($_POST['gsm_id'])) {
            if(!empty($_POST['gsm_id'])){
                $gsm_id = $_POST['gsm_id'];
            }
        }                
        if(isset($_POST['reel_id'])) {
            if(!empty($_POST['reel_id'])){
                $reel_id = $_POST['reel_id'];
            }
        }                                
        if(isset($_POST['quantity'])) {
            if(!empty($_POST['quantity'])){            
                $quantity = $_POST['quantity'];
            }
        }
        if(isset($_POST['brand_id'])) {
            if(!empty($_POST['brand_id'])){
                $brand_ids = $_POST['brand_id'];
            }
        }
        if(isset($_POST['bag_number'])){
            if(!empty($_POST['bag_number'])){
                $bag_number = $_POST['bag_number'];
            }            
        }
        if(isset($_POST['packing_material_id'])){
            if(!empty($_POST['packing_material_id'])){
                $packing_material = $_POST['packing_material_id'];
            }            
        }
        if(isset($_POST['bag_count'])){
            if(!empty($_POST['bag_count'])){
                $bag_count = $_POST['bag_count'];
            }            
        }        
        if(isset($_POST['bag_type'])){
            if(!empty($_POST['bag_type'])){
                $bag_type = $_POST['bag_type'];
            }            
        }                
        if(isset($_POST['bag_weight'])){
            if(!empty($_POST['bag_weight'])){
                $bag_weight = $_POST['bag_weight'];
            }            
        }                        
        $stock_error = 0; $valid_stock = "";$index = 0;$used_reels = [];$individual_tax = array();
        if(!empty($product_ids)) {
            for($i=0; $i < count($product_ids); $i++) {
                $product_ids[$i] = trim($product_ids[$i]);
                $product_unique_id = "";
                $product_unique_id = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'id');
                if(preg_match("/^\d+$/", $product_unique_id)) {
                    $product_name = "";
                    $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'product_name');
                    $product_names[$i] = $product_name;
                    $gsm_name = ""; $reel_name = "";$brand_name = "";

                    $gsm_id[$i] = trim($gsm_id[$i]);
                    $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm_id[$i], 'gsm_name');
                    $gsm_names[$i] = $gsm_name;

                    $reel_id[$i] = trim($reel_id[$i]);
                    $reel_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel_id[$i], 'reel_name');
                    $reel_names[$i] = $reel_name;

                    $brand_ids[$i] = trim($brand_ids[$i]);
                    $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'], 'brand_id', $brand_ids[$i], 'brand_name');
                    $brand_names[$i] = $brand_name; 

                    $quantity[$i] = trim($quantity[$i]);
                    if(!empty($quantity[$i])) {
                        $packing_material_name[$i] = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $packing_material[$i], 'product_name');
                        if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $quantity[$i])) 
                        { 
                            $counting = 1;
                            if($bag_count[$i] != '0' && !empty($bag_count[$i])){
                                for($j = 0; $j < $bag_count[$i]; $j++){
                                    if(!empty($bag_number[$index])){
                                        if(!empty($bag_type[$index])){
                                            if(!empty($bag_weight[$index])){
                                                if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $bag_number[$index])) 
                                                {
                                                    if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $bag_number[$index])) 
                                                    {                                                    
                                                        if (in_array($bag_number[$index], $used_reels)) {
                                                            $product_error = "Duplicate Bag No found: " . $bag_number[$index] . " in Product - " . ($obj->encode_decode('decrypt', $product_name));
                                                            // $valid_purchase = $valid_purchase." ".$valid->row_error_display($form_name, 'rate[]', $product_errors, 'text', 'product_row', ($i+1));                                                                
                                                            break;
                                                        } else {
                                                            $used_reels[] = $bag_number[$index];
                                                        }             
                                                        $bagnocheck = $obj->checkBagNo($edit_id,$bag_number[$index]);
                                                        if(!empty($bagnocheck)){
                                                            $product_error = "Bag no ".$bag_number[$index] . " already exist in Product - ".($obj->encode_decode('decrypt', $product_name));
                                                        }
                                                    }else{
                                                        $product_error = "Invalid Bag Weight in Product - ".($obj->encode_decode('decrypt', $product_name));                                                                                                                                        
                                                    }
                                                }else{
                                                    $product_error = "Invalid Bag No in Product - ".($obj->encode_decode('decrypt', $product_name));                                                                                                                                        
                                                }
                                            }else{
                                                $product_error = "Empty Bag Weight in Product - ".($obj->encode_decode('decrypt', $product_name));                                                                                                                                                                                    
                                            }
                                        }else{
                                                $product_error = "Empty Bag Type in Product - ".($obj->encode_decode('decrypt', $product_name));                                                                                                                                                                                    
                                        }
                                    }else{
                                            $product_error = "Empty Bag No in Product - ".($obj->encode_decode('decrypt', $product_name));                                                                                                                                        
                                    }
                                    $index++;
                                    $counting++;
                                    break;
                                }
                                $bag_unit = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$packing_material[$i],'unit_id');
                                $individual_tax[] = array( 'godown_id' => $godown_id,'product_id' => $packing_material[$i],'unit_id' => $bag_unit,'quantity' => $bag_count[$i]);                                
                                
                            }else{
                                    $product_error = "Empty Bag No in Product - ".($obj->encode_decode('decrypt', $product_name));                                                                                                                                                                                        
                            }
                            if(!empty($edit_id)){
                                $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$godown_id, $product_ids[$i], '',$gsm_id[$i],$reel_id[$i],'','','','2',$brand_ids[$i]);                                                                               
                            }
                        }
                        else {
                            $product_error = "Invalid weight in Product - ".($obj->encode_decode('decrypt', $product_name));
                        }
                    }
                    else {
                        $product_error = "Empty weight in Product - ".($obj->encode_decode('decrypt', $product_name));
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

        if(empty($product_error))
        {
            $final_array = combineAndSumUp($individual_tax);
        }
        if(!empty($final_array) && empty($product_error))
        {
            $current_unit_stock = $current_inward_stock = $current_outward_stock = 0;
            foreach($final_array as $data)
            {
                $current_inward_stock = $obj->getInwardQty($edit_id,$data['godown_id'],$data['product_id'],$data['unit_id'],'','','','','3','1');
                $current_outward_stock = $obj->getOutwardQty($edit_id,$data['godown_id'],$data['product_id'],$data['unit_id'],'','','','','3','1');                                                            
                $current_outward_stock += (float)$data['quantity'];                
                $current_unit_stock = $current_inward_stock - $current_outward_stock;
                // echo $current_inward_stock;
                // echo "|||";
                // echo $current_outward_stock;
                // echo "---";
                // echo $current_unit_stock;
                // echo "___";
                // echo $data['quantity'];
                if($current_unit_stock < 0) {                
                        $bag_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'product_name');
                        $product_error  = "Bag Stocks goes negative for ".$obj->encode_decode('decrypt',$bag_name);
                }
            }
        }
        $result = "";            
        if(empty($valid_finished_production) && empty($product_error) && empty($stock_error)) {     
            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();	
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) {
                $bill_company_id =$GLOBALS['bill_company_id'];
                $bill_company_details = "";
                $godown_names = $obj->getTableColumnValue($GLOBALS['godown_table'],'godown_id',$godown_id,'godown_name');
                if (!empty($bill_company_id)) {
                    $bill_company_details = $obj->BillCompanyDetails($bill_company_id, $GLOBALS['purchase_entry_table']);
                }
                if(!empty($finished_production_date)) {
                    $finished_production_date = date('Y-m-d', strtotime($finished_production_date));
                }
                if(!empty($product_ids)) {
                    // $product_ids = array_reverse($product_ids);
                    $product_ids = implode(",", $product_ids);
                }
                if(!empty($product_names)) {
                    // $product_names = array_reverse($product_names);
                    $product_names = implode(",", $product_names);
                }
                if(!empty($quantity)) {
                    // $quantity = array_reverse($quantity);
                    $quantity = implode(",", $quantity);
                }
                if(!empty($brand_ids)){
                    $brand_ids = implode(",", $brand_ids );
                }else {
                    $brand_ids = $GLOBALS['null_value'];
                }
                if(!empty($brand_names)){
                    $brand_names = implode(",", $brand_names );
                }else {
                    $brand_names = $GLOBALS['null_value'];
                }
                if(!empty($gsm_id)){
                    $gsm_id = implode(",", $gsm_id );
                }else {
                    $gsm_id = $GLOBALS['null_value'];
                }
                if(!empty($gsm_names)){
                    $gsm_names = implode(",", $gsm_names );
                }else {
                    $gsm_names = $GLOBALS['null_value'];
                }
                if(!empty($reel_id)){
                    $reel_id = implode(",", $reel_id );
                }else {
                    $reel_id = $GLOBALS['null_value'];
                }
                if(!empty($reel_names)){
                    $reel_names = implode(",", $reel_names );
                }else {
                    $reel_names = $GLOBALS['null_value'];
                }     
                if(!empty($bag_number)){
                    $bag_number = implode(",", $bag_number );
                }else {
                    $bag_number = $GLOBALS['null_value'];
                }                           
                if(!empty($packing_material)){
                    $packing_material = implode(",", $packing_material );
                }else {
                    $packing_material = $GLOBALS['null_value'];
                }                                           
                if(!empty($packing_material_name)){
                    $packing_material_name = implode(",", $packing_material_name );
                }else {
                    $packing_material_name = $GLOBALS['null_value'];
                }                                                           
                if(!empty($bag_count)){
                    $bag_count = implode(",", $bag_count );
                }else {
                    $bag_count = $GLOBALS['null_value'];
                }                                                           
                if(!empty($bag_type)){
                    $bag_type = implode(",", $bag_type );
                }else {
                    $bag_type = $GLOBALS['null_value'];
                }                                                           
                if(!empty($bag_weight)){
                    $bag_weight = implode(",", $bag_weight );
                }else {
                    $bag_weight = $GLOBALS['null_value'];
                }                                                           
                $created_date_time = $GLOBALS['create_date_time_label']; $creator = $GLOBALS['creator'];
                $creator_name = $obj->encode_decode('encrypt', $GLOBALS['creator_name']);
                 $balance =0;$stock_update=0;$stock_remove=0;
                if(empty($edit_id)) {
                    $action = "";
                    if(!empty($purchase_entry_number)) {
                        $action = "New Finished Production Created";
                    }
                    $null_value = $GLOBALS['null_value'];
                    $columns = array(); $values = array();
                    $columns = array('created_date_time', 'creator', 'creator_name','bill_company_id', 'bill_company_details', 'finished_production_id', 'finished_production_number', 'finished_production_date','godown_id','godown_name','product_id','product_name','brand_id','brand_name','gsm_id','gsm_name','reel_id','reel_name','quantity','bag_number','packing_material','packing_material_name','bag_count','deleted','bag_type','bag_weight');
                    $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",  "'".$null_value."'", "'".$null_value."'", "'".$finished_production_date."'","'".$godown_id."'","'".$godown_names."'","'".$product_ids."'","'".$product_names."'","'".$brand_ids."'","'".$brand_names."'","'".$gsm_id."'","'".$gsm_names."'","'".$reel_id."'","'".$reel_names."'","'".$quantity."'","'".$bag_number."'","'".$packing_material."'","'".$packing_material_name."'","'".$bag_count."'","'0'","'".$bag_type."'","'".$bag_weight."'");

                    $insert_id = $obj->InsertSQL($GLOBALS['finished_production_table'], $columns, $values,'finished_production_id','finished_production_number',$action);
        
                    if(preg_match("/^\d+$/", $insert_id)) {
                        $stock_update = 1;
                        $finished_production_id = $obj->getTableColumnValue($GLOBALS['finished_production_table'],'id',$insert_id,'finished_production_id');
                        $finished_production_number = $obj->getTableColumnValue($GLOBALS['finished_production_table'],'finished_production_id',$finished_production_id,'finished_production_number');                        
                        $result = array('number' => '1', 'msg' => 'Finished Production Added Successfully');            
                    }
                    else {
                        $result = array('number' => '2', 'msg' => $insert_id);
                    }
                }
                else
                {
                    $getFinishedProductionID = "";
                    $getFinishedProductionID = $obj->getTableColumnValue($GLOBALS['finished_production_table'], 'finished_production_id', $edit_id, 'id');
                    $finished_production_id = $edit_id;
                    $finished_production_number = $obj->getTableColumnValue($GLOBALS['finished_production_table'], 'finished_production_id', $edit_id, 'finished_production_number');
                    if(preg_match("/^\d+$/", $getFinishedProductionID)) {
                        $action = "Finished Production Updated. Ref No. - " . $finished_production_number;

                        $columns = array(
                            'created_date_time', 'creator', 'creator_name', 'bill_company_id', 'bill_company_details', 
                            'finished_production_date', 'bag_type','bag_weight',
                            'product_id', 'product_name', 
                            'brand_id', 'brand_name', 'gsm_id', 'gsm_name', 
                            'reel_id', 'reel_name', 'quantity', 'bag_number', 
                            'packing_material', 'packing_material_name', 'bag_count','godown_name'
                        );

                        $values = array(
                            "'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'", "'".$bill_company_id."'", "'".$bill_company_details."'", 
                            "'".$finished_production_date."'", "'".$bag_type."'", "'".$bag_weight."'",
                            "'".$product_ids."'", "'".$product_names."'", 
                            "'".$brand_ids."'", "'".$brand_names."'", "'".$gsm_id."'", "'".$gsm_names."'", 
                            "'".$reel_id."'", "'".$reel_names."'", "'".$quantity."'", "'".$bag_number."'", 
                            "'".$packing_material."'", "'".$packing_material_name."'", "'".$bag_count."'","'".$godown_names."'"
                        );

                        $update_id = $obj->UpdateSQL($GLOBALS['finished_production_table'], $getFinishedProductionID, $columns, $values, $action);

                        if(preg_match("/^\d+$/", $update_id)) {
                            $stock_remove = 1;$stock_update = 1;
                            $result = array('number' => '1', 'msg' => 'Finished Production Updated Successfully', 'redirection_page' => 'finished_production.php');
                        } else {
                            $result = array('number' => '2', 'msg' => $update_id);
                        }
                    }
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

                if($stock_update == "1"){
                    if(!empty($finished_production_id) && !empty($finished_production_number) ) {
                        $product_ids = explode(",", $product_ids);
                        $quantity = explode(",", $quantity);
                        $gsm_id = explode(",", $gsm_id);
                        $reel_id = explode(",", $reel_id);
                        $brand_ids = explode(",", $brand_ids);     
                        $bag_count = explode(",",$bag_count);
                        $packing_material = explode(",",$packing_material);
                        $bag_number = explode(",",$bag_number);
                        $bag_weight = explode(",",$bag_weight);
                        $index = 0;
                        for($i=0; $i < count($product_ids); $i++) {
                            $finished_unit_id = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'unit_id');
                            $stock_update = $obj->StockUpdate($GLOBALS['finished_production_table'], "In", $finished_production_id,$finished_production_number, $product_ids[$i],$finished_production_number, $finished_production_date, $godown_id, $finished_unit_id, $quantity[$i],$gsm_id[$i],$reel_id[$i],'',$bag_number[$index],'','2',$brand_ids[$i]);
                            for($j = 0; $j < $bag_count[$i]; $j++){
                                $bag_unit = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$packing_material[$i],'unit_id');
                                $stock_update = $obj->StockUpdate($GLOBALS['finished_production_table'], "Out", $finished_production_id,$finished_production_number, $packing_material[$i],$finished_production_number, $finished_production_date, $godown_id, $bag_unit,$bag_count[$i], '','',$product_ids[$i],$bag_number[$index],'3','1',$bag_weight[$index]);
                                $index++;
                                break;
                            }
                        }
                    }

                }
            }
        }
        else {
            if(!empty($valid_finished_production)) {
                $result = array('number' => '3', 'msg' => $valid_finished_production);
            }
            else if(!empty($product_error)) {
                $result = array('number' => '2', 'msg' => $product_error);
            }
            else if(!empty($valid_stock)) {
                $result = array('number' => '2', 'msg' => $valid_stock);
            }
        }
        if(!empty($result)) {
            $result = json_encode($result);
        }
        echo $result; exit;
    }
    if(isset($_REQUEST['product_row_index'])){
        $product_row_index = $_REQUEST['product_row_index'];
        $product_id = $_REQUEST['selected_product_id'];
        $quantity = $_REQUEST['selected_quantity'];
        $brand_id  = $_REQUEST['brand_ids'];
        $gsm_id = $_REQUEST['gsm_id'];
        $reel_id = $_REQUEST['reel_id'];
        if(isset($_REQUEST['selected_unit_name'])){
            $selected_unit_name = $_REQUEST['selected_unit_name'];
        }
        ?>
        <tr class="product_row" id="product_row<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>">
            <td class="text-center px-2 py-3 sno"><?php if(!empty($product_row_index)) { echo $product_row_index; } ?></td>
            <td>
                <?php
                    if(!empty($brand_id)) {
                        $brand_name = "";
                        $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'], 'brand_id', $brand_id, 'brand_name');
                        if(!empty($brand_name) && $brand_name != $GLOBALS['null_value']) {
                            echo $obj->encode_decode('decrypt', $brand_name);
                        }
                    }
                ?>
                <input type="hidden" name="brand_id[]" value="<?php if(!empty($brand_id)) { echo $brand_id; } ?>">
            </td>
            <td>
                <?php
                    if(!empty($product_id)) {
                        $product_name = "";
                        $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'product_name');
                        if(!empty($product_name) && $product_name != $GLOBALS['null_value']) {
                            echo $obj->encode_decode('decrypt', $product_name);
                        }
                    }
                ?>
                <input type="hidden" name="product_id[]" id="product_id_<?php echo $product_row_index;?>" value="<?php if(!empty($product_id)) { echo $product_id; } ?>">
            </td>
            <td>
                <?php
                    if(!empty($reel_id)) {
                        $reel_name = "";
                        $reel_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel_id, 'reel_name');
                        if(!empty($reel_name) && $reel_name != $GLOBALS['null_value']) {
                            echo $obj->encode_decode('decrypt', $reel_name);
                        }
                    }
                ?>
                <input type="hidden" name="reel_id[]" value="<?php if(!empty($reel_id)) { echo $reel_id; } ?>">
            </td>                                                        
            <td>
                <?php
                    if(!empty($gsm_id)) {
                        $gsm_name = "";
                        $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm_id, 'gsm_name');
                        if(!empty($gsm_name) && $gsm_name != $GLOBALS['null_value']) {
                            echo $obj->encode_decode('decrypt', $gsm_name);
                        }
                    }
                ?>
                <input type="hidden" name="gsm_id[]" value="<?php if(!empty($gsm_id)) { echo $gsm_id; } ?>">
            </td>                            
            <td class="d-flex">
                <div>
                    <div class="d-flex">
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="text" name="quantity[]" id="quantity_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php if(!empty($quantity)) { echo $quantity; }else{ echo "0"; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:CheckBagCounts('<?php echo $product_row_index; ?>');" style="width: 100px;"> 
                                <label style="font-size:11px"><?php if(!empty($selected_unit_name)) { echo "&nbsp;&nbsp;" .$selected_unit_name; } ?></label>
                            </div>
                        </div> 
                    </div>
                </div>
                <?php 
                $bagcombo = $obj->getProductComboForWeight($product_id,$quantity);
                $bagcount = $bag_name ="";$packing_material="";
                if(!empty($bagcombo)){
                    foreach($bagcombo as $bags){
                        if(!empty($bags['packing_count']) && $bags['packing_count'] != $GLOBALS['null_value']){
                            $bagcount = $bags['packing_count'];
                        }
                        if(!empty($bags['packing_material']) && $bags['packing_material'] != $GLOBALS['null_value']){
                            $packing_material = $bags['packing_material'];
                            $bag_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $packing_material, 'product_name');
                        }                        
                    }
                }
                ?>
                    <input type="hidden" name="bag_count[]" id="bag_count_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php if(!empty($bagcount)) { echo $bagcount; }else{ echo "0"; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);">                
                    <input type="hidden" name="packing_material_id[]" id="packing_material_id_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php if(!empty($packing_material)) { echo $packing_material; }else{ echo "0"; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);">
                    <div class="px-2" id="bag_row_<?php echo $product_row_index ?>"><b>
                        <?php 
                        if(!empty($bag_name) && $bag_name != $GLOBALS['null_value']) {
                            echo $obj->encode_decode('decrypt', $bag_name);
                        }
                        ?>
                    </b>
                    <?php
                    if(!empty($bagcount) && $bagcount != 0){
                    ?>
                    <div class="d-flex mt-2">
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="hidden" name="bag_type[]" id="bag_type_<?php echo $product_row_index;?>" class="form-control shadow-none" value="W" readonly>
                                <!-- <select class="select2 select2-danger" name="bag_type[]" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                    <option value="">Select</option>
                                    <option value="W">W</option>                                    
                                    <option value="B">B</option>                                                                        
                                </select>
                                <label style="font-size:11px">Bag Type</label> -->
                            </div>
                        </div> 
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="text" id="" name="bag_number[]" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
                                <label style="font-size:11px">Bag Number</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="text" id="" name="bag_weight[]" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="" value="<?php if(!empty($quantity)) { echo $quantity; }else{ echo "0"; } ?>">
                                <label style="font-size:11px">Bag Weight</label>
                            </div>
                        </div>
                    </div>    
                    <?php } ?>                                                            
                <?php
                for($i = 0; $i < $bagcount; $i++){
                    ?>   
                    <!-- <div class="d-flex">
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <select class="select2 select2-danger" name="bag_type[]" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                    <option value="">Select</option>
                                    <option value="W">W</option>                                    
                                    <option value="B">B</option>                                                                        
                                </select>
                                <label style="font-size:11px">Bag Type</label>
                            </div>
                        </div> 
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="text" id="" name="bag_number[]" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
                                <label style="font-size:11px">Bag Number</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="text" id="" name="bag_weight[]" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
                                <label style="font-size:11px">Bag Weight</label>
                            </div>
                        </div>
                    </div>                                         -->
                <?php
                    }
                ?>
                 </div>                    
            </td>
            <td>
                <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
            </td>
        </tr>
         <script type="text/javascript">                
            jQuery(document).ready(function(){
                jQuery('select').select2();
            });
        </script>        
        <?php
    }    
    if(isset($_POST['page_number'])) {
		$page_number = $_POST['page_number'];
        $page_limit = $_POST['page_limit'];
        $page_title = $_POST['page_title']; 
        $from_date = ""; $to_date = ""; $search_text = ""; 
        $show_bill = 0;$filter_product_id = "";$filter_number = "";$from_godown_id ="";
        if(isset($_POST['from_date'])) {
            $from_date = $_POST['from_date'];
        }
        if(isset($_POST['to_date'])) {
            $to_date = $_POST['to_date'];
        }
        if(isset($_POST['show_bill'])) {
            $show_bill = $_POST['show_bill'];
        }
        if(isset($_POST['search_text'])) {
            $search_text = $_POST['search_text'];
        }
        if(isset($_POST['filter_product_id'])) {
            $filter_product_id = $_POST['filter_product_id'];
        }
        if(isset($_POST['filter_number'])) {
            $filter_number = $_POST['filter_number'];
        }
        if(isset($_POST['from_godown_id'])) {
            $from_godown_id = $_POST['from_godown_id'];
        }

        $total_records_list = array();
        $total_records_list = $obj->getFinishedProductionList($from_date, $to_date,$show_bill,$filter_product_id,$filter_number,$from_godown_id);
        if(!empty($search_text)) {
            $search_text = strtolower($search_text);
            $list = array();
            if(!empty($total_records_list)) {
                foreach($total_records_list as $val) {
                    if( (strpos(strtolower($val['finished_production_number']), $search_text) !== false) ) {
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
        <?php } 
        $login_staff_id = "";
        if($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_type'] == $GLOBALS['staff_user_type']) {
            $login_staff_id =  $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
        }
    
        $view_access_error = "";
        if(!empty($login_staff_id)) {
            $permission_action = $view_action;
            include('permission_action.php');
        }

        if(empty($view_access_error)) { 
        ?>
    
		<table class="table nowrap cursor text-center smallfnt">
            <thead class="bg-light">
                <tr>
                    <th>S.No</th>
                    <th>Date</th>
                    <th>Bill Number</th>
                    <th>Godown</th>                    
                    <th>Weight</th>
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
                            <td> <?php echo $index; ?></td>
                            <td>
                                <?php
                                    if(!empty($list['finished_production_date'])) {
                                        echo date('d-m-Y', strtotime($list['finished_production_date']));
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    if(!empty($list['finished_production_number']) && $list['finished_production_number'] != $GLOBALS['null_value']) {
                                        echo $list['finished_production_number'];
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
                                if(!empty($list['godown_name']) && $list['godown_name'] != $GLOBALS['null_value']) {
                                    $godown_name = explode(",",$list['godown_name']);
                                    echo $obj->encode_decode('decrypt',$godown_name[0]);
                                } ?>
                            </td>

                            <td>
                                <?php
                                    if(!empty($list['quantity'])) {
                                        $quantitys = explode(",",$list['quantity']);
                                        $quantity = array_sum($quantitys);
                                        echo $quantity;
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
                                <?php 
                                        ?>
                                        <div class="dropdown">
                                            <button class="btn btn-dark show-button py-1 px-2" type="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                <li>
                                                    <a class="dropdown-item" style="cursor:pointer;"  target="_blank" href="reports/rpt_finished_production.php?view_finished_production_id=<?php if(!empty($list['finished_production_id'])) { echo $list['finished_production_id']; } ?>"><i class="fa fa-print"></i>&ensp; Print</a>
                                                </li>
                                                <?php 
                                                    if(empty($edit_access_error) && $list['deleted'] == '0' && $list['cancelled'] == '0') {
                                                        ?>
                                                        <li>
                                                            <a class="dropdown-item" href="Javascript:ShowModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['finished_production_id'])) { echo $list['finished_production_id']; } ?>');"><i class="fa fa-pencil"></i> &ensp;Edit</a>
                                                        </li>
                                                        <?php
                                                    } 
                                                ?>  
                                                 <?php 
                                                    if(empty($delete_access_error) && $list['deleted'] == '0'  && $list['cancelled'] == '0') {
                                                        ?>
                                                            <li>
                                                                <a class="dropdown-item" href="Javascript:DeleteModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['finished_production_id'])) { echo $list['finished_production_id']; } ?>');"><i class="fa fa-trash"></i> &ensp;  Delete</a>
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
                }else {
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

    if(isset($_REQUEST['delete_finished_production_id'])) {
        $delete_finished_production_id = $_REQUEST['delete_finished_production_id'];
        $delete_finished_production_id = trim($delete_finished_production_id);
        $msg = "";
        if(!empty($delete_finished_production_id)) {	
            $unique_id = ""; $voucher_unique_id = ""; $voucher_id = "";
            $unique_id = $obj->getTableColumnValue($GLOBALS['finished_production_table'], 'finished_production_id', $delete_finished_production_id, 'id');
            if(preg_match("/^\d+$/", $unique_id)) {
                $bill_number = "";
                $bill_number = $obj->getTableColumnValue($GLOBALS['finished_production_table'], 'finished_production_id', $delete_finished_production_id, 'finished_production_number');
            
                $action = "";
                $payment_delete = "";
                $payment_delete = $obj->DeleteFinishedProduct($delete_finished_production_id);
                if($payment_delete == '1') {
                    $payment_bill_list = array(); $payment_unique_id = "";             
                    $columns = array(); $values = array();			
                    $columns = array('cancelled');
                    $values = array("'1'");
                    $msg = $obj->UpdateSQL($GLOBALS['finished_production_table'], $unique_id, $columns, $values, $action);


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