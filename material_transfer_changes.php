<?php
	include("include_files.php");
    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['material_transfer_module'];
        }
    }    
	if(isset($_REQUEST['show_material_transfer_id'])) { 
        $show_material_transfer_id = $_REQUEST['show_material_transfer_id'];
        $show_material_transfer_id = trim($show_material_transfer_id);

        $material_type = "";$product_type="";$reel_no = array();$gsm_id=array();$reel_id=array();$bag_number=array();

        $material_transfer_date = date('Y-m-d'); $current_date = date('Y-m-d');$material_transfer_number = "";$from_location_ids = "";$from_location_names = "";$to_location_ids = "";$to_location_names = "";$item_ids = array();$item_names = array();$subunit_contains = array();$unit_id = "";$unit_names = array();$quantity = array();$total_quantity = array();$unit_ids = array(); $subunit_need =array();
        $stock_adjustment_list = array();
        $from_godown_ids = $to_godown_ids = "";
        $stock_adjustment_list = $obj->getTableRecords($GLOBALS['material_transfer_table'], 'material_transfer_id', $show_material_transfer_id, '');
        if(!empty($stock_adjustment_list)) {
            foreach($stock_adjustment_list as $data) {
                if(!empty($data['from_location_id'])) {
                    $from_godown_ids = $data['from_location_id'];
                }
                if(!empty($data['to_location_id'])) {
                    $to_godown_ids = $data['to_location_id'];
                }                
                if(!empty($data['material_transfer_date'])) {
                    $material_transfer_date = date('Y-m-d', strtotime($data['material_transfer_date']));
                }
                if(!empty($data['material_transfer_number']) && $data['material_transfer_number'] != $GLOBALS['null_value']) {
                    $material_transfer_number = $data['material_transfer_number'];
                }

                if(!empty($data['product_type'])){
                    $product_type = $data['product_type'];
                }
                if(!empty($data['material_type'])){
                    $material_type = $data['material_type'];
                }
                if(!empty($data['godown_name'])) {
                    $godown_names = explode(",", $data['godown_name']);
                }
                if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                    $product_ids = $data['product_id'];
                    $product_ids = explode(",", $product_ids);
                    $product_count = count($product_ids);
                    $product_ids = array_reverse($product_ids);
                }
                if(!empty($data['unit_id']) && $data['unit_id'] != $GLOBALS['null_value']) {
                    $unit_ids = $data['unit_id'];
                    $unit_ids = explode(",", $unit_ids);
                    $unit_ids = array_reverse($unit_ids);
                }
                if(!empty($data['product_name']) && $data['product_name'] != $GLOBALS['null_value']) {
                    $product_names = $data['product_name'];
                    $product_names = explode(",", $product_names);
                    $product_names = array_reverse($product_names);
                }
                if(!empty($data['unit_name']) && $data['unit_name'] != $GLOBALS['null_value']) {
                    $unit_names = $data['unit_name'];
                    $unit_names = explode(",", $unit_names);
                    $unit_names = array_reverse($unit_names);
                }
                if(!empty($data['quantity']) && $data['quantity'] != $GLOBALS['null_value']) {
                    $quantity = $data['quantity'];
                    $quantity = explode(",", $quantity);
                    $quantity = array_reverse($quantity);
                }
                if(!empty($data['stock_action']) && $data['stock_action'] != $GLOBALS['null_value']) {
                    $stock_action = $data['stock_action'];
                    $stock_action = explode(",", $stock_action);
                    $stock_action = array_reverse($stock_action);
                }
                if(!empty($data['remarks']) && $data['remarks'] != $GLOBALS['null_value']) {
                    $remarks = $obj->encode_decode('decrypt', $data['remarks']);
                }
                if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                    $brand_ids = $data['brand_id'];
                    $brand_ids = explode(",", $brand_ids);
                    $brand_ids = array_reverse($brand_ids);
                }
                if(!empty($data['bag_no']) && $data['bag_no'] != $GLOBALS['null_value']) {
                    $bag_number = $data['bag_no'];
                    $bag_number = explode(",", $bag_number);
                    $bag_number = array_reverse($bag_number);
                }                
                if(!empty($data['brand_name']) && $data['brand_name'] != $GLOBALS['null_value']) {
                    $brand_names = $data['brand_name'];
                    $brand_names = explode(",", $brand_names);
                    $brand_names = array_reverse($brand_names);
                }
                if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) {
                    $reel_no = $data['reel_no'];
                    $reel_no = explode(",", $reel_no);
                    $reel_no = array_reverse($reel_no);
                }                
                if(!empty($data['gsm_id']) && $data['gsm_id'] != $GLOBALS['null_value']) {
                    $gsm_id = $data['gsm_id'];
                    $gsm_id = explode(",", $gsm_id);
                    $gsm_id = array_reverse($gsm_id);
                }                
                if(!empty($data['reel_id']) && $data['reel_id'] != $GLOBALS['null_value']) {
                    $reel_id = $data['reel_id'];
                    $reel_id = explode(",", $reel_id);
                    $reel_id = array_reverse($reel_id);
                }                                                
            }
        }
        $godown_list = array();
        $godown_list = $obj->getTableRecords($GLOBALS['godown_table'], '', '', '');

        $brand_list = array();
        $brand_list = $obj->getGodownBrands($product_type,$from_godown_ids);
        ?>
        <form class="poppins pd-20 redirection_form" name="material_transfer_form" method="POST">
			<div class="card-header">
				<div class="row p-2">
					<div class="col-lg-8 col-md-8 col-8 align-self-center">
                        <?php if(!empty($show_material_transfer_id)) { ?>
	    					<div class="h5">Edit Material Transfer</div>
                        <?php }
						else { ?>
    						<div class="h5">Add Material Transfer</div>
                        <?php } ?>
					</div>
					<div class="col-lg-4 col-md-4 col-4">
						<button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('material_transfer.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> &ensp; Back </button>
					</div>
				</div>
			</div>
            <div class="row p-3">
                <input type="hidden" name="edit_id" value="<?php if(!empty($show_material_transfer_id)) { echo $show_material_transfer_id; } ?>">
                <div class="col-lg-12">
                    <div class="row justify-content-center">
                        <div class="col-lg-2 col-md-2 col-6 py-2 px-lg-1">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <input type="date" class="form-control shadow-none" name="material_transfer_date" value="<?php if(!empty($material_transfer_date)) { echo $material_transfer_date; } ?>"  max="<?php if(!empty($current_date)) { echo $current_date; } ?>" placeholder="" required="">
                                    <label>Date</label>
                                </div>
                            </div> 
                        </div>
                        <div class="col-lg-2 col-md-2 col-6 py-2 px-lg-1">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" name="from_godown_id" id="from_godown_id" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="Javascript:show_to_godown(this.value);" <?php if(!empty($show_material_transfer_id)){ echo "disabled"; } ?>>
                                        <option value="">Select From Godown</option>
                                        <?php
                                            if(!empty($godown_list)) {
                                                foreach ($godown_list as $data) {
                                                    if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                                                        ?>
                                                        <option value="<?php echo $data['godown_id']; ?>" <?php if(!empty($from_godown_ids) && $from_godown_ids == $data['godown_id']) { ?>selected<?php } ?>>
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
                                    <label>Select From Godown</label>
                                </div>
                            </div>       
                        </div>
                        <input type="hidden" name='from_godown' id='from_godown' value='<?php if(!empty($from_godown_ids)){ echo $from_godown_ids; }?>'>
                        <div class="col-lg-2 col-md-2 col-6 py-2 px-lg-1">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" name="to_godown_id" data-dropdown-css-class="select2-danger" style="width: 100%;" <?php if(!empty($show_material_transfer_id)){ echo "disabled"; } ?>>
                                        <option value="">Select To Godown</option>
                                            <?php 
                                                if(!empty($godown_list)) {
                                                    foreach ($godown_list as $data) {
                                                        if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) { ?>
                                                            <option value="<?php echo $data['godown_id']; ?>" <?php if(!empty($to_godown_ids) && $to_godown_ids == $data['godown_id']) { ?>selected<?php } ?>>
                                                                <?php
                                                                    if(!empty($data['godown_name']) && $data['godown_name'] != $GLOBALS['null_value']) {
                                                                        echo $obj->encode_decode('decrypt', $data['godown_name']);
                                                                    }
                                                                ?>
                                                            </option>
                                                            <?php 
                                                        }
                                                    } 
                                                } ?>
                                    </select>
                                    <label>Select To Godown</label>
                                </div>
                            </div>        
                        </div>
                        <input type="hidden" name='to_godown' id='to_godown' value='<?php if(!empty($to_godown_ids)){ echo $to_godown_ids; }?>'>
                         <div class="col-lg-2 col-md-2 col-6 py-2 px-lg-1">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" name="product_type" id="product_type" name="product_type" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="MaterialType()" <?php if(!empty($show_material_transfer_id)){ ?>disabled<?php } ?>>
                                        <option value="">Select Material Type</option>
                                        <option value="1" <?php if($product_type == "1"){ echo "selected"; } ?>>Raw Material</option>
                                        <option value="2" <?php if($product_type == "2"){ echo "selected"; } ?>>Finished</option>
                                    </select>
                                    <label>Material Type</label>
                                </div>
                            </div>        
                        </div>
                        <input type="hidden" name="product_type" value='<?php if(!empty($product_type)){ echo $product_type; }?>'>
                        <div class="col-lg-2 col-md-2 col-6 py-2 px-lg-1 rawmaterial <?php if($product_type !='1'){ ?>d-none<?php } ?>">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="material_type" id="material_type" onchange="Javascript:checkRawMaterialType(this.value)" <?php if(!empty($show_material_transfer_id)){ ?>disabled<?php } ?>>
                                        <option value="">Raw Material Type</option>
                                        <option value="1" <?php if($material_type == "1"){ echo "selected"; } ?>>Reel</option>
                                        <option value="2 <?php if($material_type == "2"){ echo "selected"; } ?>">Chemical</option>
                                        <option value="3" <?php if($material_type == "3"){ echo "selected"; } ?>>Bag</option>
                                    </select>
                                    <label>Raw Material Type</label>
                                </div>
                            </div>        
                        </div> 
                        <input type="hidden" name="material_type" value='<?php if(!empty($material_type)){ echo $material_type; }?>'> 
                    </div>
                               
                                       
                    <div class="row justify-content-center pt-3 appenddetails <?php if(empty($show_material_transfer_id)){ ?>d-none<?php } ?>">
                        <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1 finishedmaterial <?php if($product_type !='2'){ ?>d-none<?php } ?>">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" name="brand_id" id="brand_id" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="getBrandProducts();getStock();">
                                        <option value="">Select Brand</option>
                                        <?php
                                            if(!empty($brand_list)) {
                                                foreach ($brand_list as $data) {
                                                    if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                                                        ?>
                                                        <option value="<?php echo $data['brand_id']; ?>">
                                                            <?php
                                                                $data['brand_name'] = $obj->getTableColumnValue($GLOBALS['brand_table'],'brand_id',$data['brand_id'],'brand_name');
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
                        <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" name="selected_item_id" id="selected_item_id" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="getproductUnit();getStock();">
                                        <option value="">Select Product</option>
                                        <?php
                                            if(!empty($show_material_transfer_id)){
                                                $product_list_array = array();
                                                    $product_list_array = $obj->getRawMaterialProducts($material_type,$from_godown_ids,$product_type);    
                                                    foreach($product_list_array as $product){
                                                ?>
                                                    <option value="<?php if(!empty($product['product_id'])){ echo $product['product_id']; }?>">
                                                        <?php
                                                        $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product['product_id'], 'product_name');
                                                        ?>
                                                        <?php if(!empty($product_name)){ echo $obj->encode_decode("decrypt",$product_name); }?></option>
                                                <?php
                                                    }
                                            }
                                        ?>
                                    </select>
                                    <label>Select Product</label>
                                </div>
                            </div>    
                            <span id='span_stock' style='color:red;font-size:11px;' class='d-none fw-bold'></span>       
                        </div>
                        <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1 rawmaterial_fields <?php if($material_type =='2' || $material_type =='3' || empty($material_type)){ ?>d-none<?php } ?>">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" name="selected_reel_number" id="selected_reel_number" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="getreelDetails();getStock();">
                                        <option value="">Select Reel Number</option>
                                    </select>
                                    <label>Select Reel Number</label>
                                </div>
                            </div>        
                        </div>                        
                        <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1 rawmaterial_fields <?php if($material_type =='2' || $material_type =='3' || empty($material_type)){ ?>d-none<?php } ?>">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" name="gsm_id" id="gsm_id" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                        <option value="">Select Gsm</option>
                                    </select>
                                    <label>Select Gsm</label>
                                </div>
                            </div>        
                        </div>                                                
                        <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1 rawmaterial_fields <?php if($material_type =='2' || $material_type =='3' || empty($material_type)){ ?>d-none<?php } ?>">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" name="reel_id" id="reel_id" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                        <option value="">Select Reel Size</option>
                                    </select>
                                    <label>Select Reel Size</label>
                                </div>
                            </div>        
                        </div>                                                                        
                        <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1">
                            <div class="form-group">
                                <div class="form-label-group in-border">
                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="selected_unit_id" id="selected_unit_id">
                                        <option value="">Select Unit</option>
                                    </select>
                                    <label>Select Unit</label>
                                </div>
                            </div>        
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 px-lg-1 py-2 finishedbags d-none">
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
                                    <input type="text" name="selected_quantity" id="selected_quantity" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'');" required=""  onkeyup="javascript:getTotalQuantity();">
                                    <label id="qty_weight">QTY</label>
                                </div>
                            </div> 
                        </div>
                        <div class="col-lg-1 col-md-3 col-12 text-center py-2 px-lg-1">
                            <button class="btn btn-danger add_products_button" style="font-size:12px;" type="button" onclick="Javascript:AddStockProducts('material_transfer_form');">
                                Add
                            </button>
                        </div> 
                    </div>
                    <div class="row justify-content-center"> 
                        <div class="col-lg-9">
                            <div class="table-responsive text-center">
                                <input type="hidden" name="product_count" value="<?php if(!empty($product_count)) { echo $product_count; } else { echo '0'; } ?>">                                
                                <table class="table nowrap cursor smallfnt table-bordered stock_adjustment_table">
                                    <thead class="bg-dark smallfnt">
                                        <tr style="white-space:pre;">
                                            <th>#</th>
                                            <th class="brand_cover <?php if($product_type !='2'){ ?>d-none<?php } ?>">Brand</th>
                                            <th>Product</th>
                                            <th class="reel_cover <?php if($material_type =='2' || $material_type =='3' || empty($material_type)){ ?>d-none<?php } ?>">Reel Number</th>                                            
                                            <th class="gsm_cover <?php if($material_type =='2' || $material_type =='3' || empty($material_type)){ ?>d-none<?php } ?>">Gsm</th>                                                                                        
                                            <th class="size_cover <?php if($material_type =='2' || $material_type =='3' || empty($material_type)){ ?>d-none<?php } ?>">Reel Size</th>                                                                                        
                                            <th>Unit</th>
                                            <th class="brand_cover <?php if($product_type !='2'){ ?>d-none<?php } ?>">Bag Number</th>                                            
                                            <th style="width: 150px;">Qty</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            if(!empty($product_ids)) {                                                
                                                for($i=0; $i < count($product_ids); $i++) {
                                                    ?>
                                                        <tr class="product_row" id="product_row<?php if(!empty($product_count)) { echo $product_count; } ?>">
                                                            <td class="sno"><?php if(!empty($product_count)) { echo $product_count; } ?></td>
                                                            <?php if($product_type == "2"){ ?>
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
                                                            <?php } ?>
                                                            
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
                                                                <input type="hidden" name="product_id[]" value="<?php if(!empty($product_ids[$i])) { echo $product_ids[$i]; } ?>">
                                                            </td>
                                                            <?php
                                                                if($product_type == "1"){
                                                                    if($material_type == "1"){
                                                                        $selected_reel_number = $obj->getReelNoId($reel_no[$i]);
                                                                        ?>
                                                                            <td>
                                                                                <?php
                                                                                    if(!empty($reel_no[$i])) {
                                                                                        if(!empty($reel_no[$i]) && $reel_no[$i] != $GLOBALS['null_value']) {
                                                                                            echo $reel_no[$i];
                                                                                        }
                                                                                    }
                                                                                ?>
                                                                                <input type="hidden" name="reel_number[]" value="<?php if(!empty($reel_no[$i])) { echo $reel_no[$i]; } ?>">
                                                                                <input type="hidden" name="reel_number_stock_id[]" value="<?php if(!empty($selected_reel_number)) { echo $selected_reel_number; } ?>">                                                                                                                                                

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
                                                                        <?php
                                                                    }
                                                                }
                                                            ?>
                                                            <td>
                                                                <?php
                                                                    if(!empty($unit_ids[$i])) {
                                                                        $unit_name = "";
                                                                        $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $unit_ids[$i], 'unit_name');
                                                                        if(!empty($unit_name) && $unit_name != $GLOBALS['null_value']) {
                                                                            echo $obj->encode_decode('decrypt', $unit_name);
                                                                        }
                                                                    }
                                                                ?>
                                                                <input type="hidden" name="unit_id[]" value="<?php if(!empty($unit_ids[$i])) { echo $unit_ids[$i]; } ?>">
                                                            </td>
                                                            <?php if($product_type == "2"){ ?>
                                                            <td>
                                                                <?php if(!empty($bag_number[$i])) { echo $bag_number[$i]; } ?>
                                                                <input type="hidden" name="bag_number[]" value="<?php if(!empty($bag_number[$i])) { echo $bag_number[$i]; } ?>">                                                               
                                                            </td>
                                                            <?php } ?>                                                            
                                                            <td>
                                                                <input type="text" name="quantity[]" class="form-control shadow-none" value="<?php if(!empty($quantity[$i])) { echo $quantity[$i]; }else{
                                                                    echo "0";
                                                                } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);" style="width: 100px;" <?php if($product_type == "2"){ ?>readonly<?php } ?>>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                                                if($product_type == "1"){
                                                                    if($material_type == "1"){
                                                                        $current_inward_stock = $obj->getInwardQty($show_material_transfer_id,$to_godown_ids,$product_ids[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);
                                                                        $current_outward_stock = $obj->getOutwardQty($show_material_transfer_id,$to_godown_ids,$product_ids[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);                                                            
                                                                    }else{
                                                                        $current_inward_stock = $obj->getInwardQty($show_material_transfer_id,$to_godown_ids,$product_ids[$i],$unit_ids[$i],'','','','',$material_type,$product_type);
                                                                        $current_outward_stock = $obj->getOutwardQty($show_material_transfer_id,$to_godown_ids,$product_ids[$i],$unit_ids[$i],'','','','',$material_type,$product_type);                                                            
                                                                    }
                                                                }else{
                                                                        $finished_gsm_id = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$i],'gsm_id');
                                                                        $finished_reel_id = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$i],'reel_id');                                                                                                                                        
                                                                        // $current_inward_stock = $obj->getInwardQtyInvoice($show_material_transfer_id,$to_godown_ids,$product_ids[$i],$unit_ids[$i],$finished_gsm_id,$finished_reel_id,'',$brand_ids[$i],$material_type,$product_type,$bag_number[$i]);
                                                                        // $current_outward_stock = $obj->getOutwardQtyInvoice($show_material_transfer_id,$to_godown_ids,$product_ids[$i],$unit_ids[$i],$finished_gsm_id,$finished_reel_id,'',$brand_ids[$i],$material_type,$product_type,$bag_number[$i]);                                                                                                                                                                                                                    
                                                                        $current_inward_stock = $obj->getInwardQty($show_material_transfer_id,$to_godown_ids,$product_ids[$i],$unit_ids[$i],$finished_gsm_id,$finished_reel_id,'',$brand_ids[$i],$material_type,$product_type);
                                                                        $current_outward_stock = $obj->getOutwardQty($show_material_transfer_id,$to_godown_ids,$product_ids[$i],$unit_ids[$i],$finished_gsm_id,$finished_reel_id,'',$brand_ids[$i],$material_type,$product_type);                                                                                                                                
                                                                }
                                                                // echo $current_inward_stock;
                                                                // echo "|||";
                                                                // echo $current_outward_stock;
                                                                if($current_inward_stock >= $current_outward_stock) {
                                                                     ?>
                                                                        <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if(!empty($product_count)) { echo $product_count; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>                                                                    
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
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12 py-3 text-center">
                            <button class="btn btn-danger" type="button" onClick="Javascript:SaveModalContent('material_transfer_form', 'material_transfer_changes.php', 'material_transfer.php');">
                                Submit
                            </button>
                        </div>
                    </div>
                </div>     
            </div>
            <script src="include/select2/js/select2.min.js"></script>
            <script src="include/select2/js/select.js"></script>
        </form>
	<?php
    } 
    if(isset($_REQUEST['selected_item_id_by_godown_id'])){
		$selected_brand_id = "";$selected_godown_id = "";$product_type="";
		$selected_godown_id = $_REQUEST['selected_item_id_by_godown_id'];
        $product_type = $_REQUEST['product_type'];
		$select_query = '';$where="";
        if(!empty($selected_godown_id)) {
            if(!empty($where)) {
                $where = $where." godown_id = '".$selected_godown_id."' AND ";
            }
            else {
                $where = " godown_id = '".$selected_godown_id."' AND ";
            }
        }
        if(!empty($product_type)) {
            if(!empty($where)) {
                $where = $where." product_type = '".$product_type."' AND ";
            }
            else {
                $where = " product_type = '".$product_type."' AND ";
            }
        }
	    $select_query = "SELECT distinct brand_id from ".$GLOBALS['stock_table']." where ".$where." deleted = '0'";
		
		$product_list = array();
		$product_list = $obj->getQueryRecords($GLOBALS['stock_table'], $select_query);
        $count = count($product_list); ?>
     
		<option value="">Select</option>
		<?php
			if(!empty($product_list)) {
				foreach($product_list as $data) { ?>
					<option value="<?php if(!empty($data['brand_id'])) { echo $data['brand_id']; } ?>" >
						<?php
							$brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'], 'brand_id', $data['brand_id'], 'brand_name');
							if(!empty($brand_name)) {
								$brand_name = $obj->encode_decode('decrypt', $brand_name);
								echo $brand_name;
							}
						?>
					</option>
					<?php
				}
			}
		?>

		<?php
    }
    if(isset($_POST['edit_id'])){
        $stock_adjustment_date = ""; $stock_adjustment_date_error = "";
        $godown_id = ""; $godown_id_error = ""; $product_ids = array();
        $unit_ids = array(); $quantity = array(); $stock_action = array();
        $remarks = ""; $remarks_error = ""; $product_error = "";$product_names = array(); $unit_names = array(); 
        $stock_unique_ids = array(); $godown_ids = array(); $godown_names = array();
        $valid_stock_adjustment = ""; $form_name = "material_transfer_form"; $edit_id = ""; 
        $brand_ids = array(); $brand_names = array();$gsm_names = array();$reel_names = array();$bag_number = array();

        $material_type = "";$product_type="";$gsm_id=array();$reel_no=array();$reel_id = array();
        $material_type_error = "";$product_type_error = "";$stock_adjustment_number = "";$stock_adjustment_id="";

        $from_godown_id = ""; $from_godown_id_error = "";$to_godown_id = ""; $to_godown_id_error = "";

        if(isset($_POST['product_type'])){
            $product_type = $_POST['product_type'];
            if(empty($product_type))
            {
                $product_type_error ="Select Material Type";
            }
            if(!empty($product_type_error)) {
                if(!empty($valid_stock_adjustment)) {
                    $valid_stock_adjustment = $valid_stock_adjustment." ".$valid->error_display($form_name, 'product_type', $product_type_error, 'select');
                }
                else {
                    $valid_stock_adjustment = $valid->error_display($form_name, 'product_type', $product_type_error, 'select');
                }
            }

        }
        if($product_type == "1"){
            if(isset($_POST['material_type'])){
                $material_type = $_POST['material_type'];
                if(empty($material_type))
                {
                    $material_type_error ="Select Raw Material Type";
                }
                if(!empty($material_type_error)) {
                    if(!empty($valid_stock_adjustment)) {
                        $valid_stock_adjustment = $valid_stock_adjustment." ".$valid->error_display($form_name, 'material_type', $material_type_error, 'select');
                    }
                    else {
                        $valid_stock_adjustment = $valid->error_display($form_name, 'material_type', $material_type_error, 'select');
                    }
                }
            }
        }

        if(isset($_POST['edit_id'])) {
            $edit_id = $_POST['edit_id'];
            $edit_id = trim($edit_id);
        }
   
        if(isset($_POST['material_transfer_date'])) {
            $stock_adjustment_date = $_POST['material_transfer_date'];
            $stock_adjustment_date = trim($stock_adjustment_date);
            $stock_adjustment_date_error = $valid->valid_date($stock_adjustment_date, 'Date', '1');
            if(!empty($stock_adjustment_date_error)) {
                if(!empty($valid_stock_adjustment)) {
                    $valid_stock_adjustment = $valid_stock_adjustment." ".$valid->error_display($form_name, 'stock_adjustment_date', $stock_adjustment_date_error, 'text');
                }
                else {
                    $valid_stock_adjustment = $valid->error_display($form_name, 'stock_adjustment_date', $stock_adjustment_date_error, 'text');
                }
            }
        }
        if(empty($edit_id)){
            if(isset($_POST['from_godown_id'])) {
                $from_godown_id = $_POST['from_godown_id'];
                $from_godown_id = trim($from_godown_id);
                $from_godown_id_error = $valid->common_validation($from_godown_id, 'From Godown', 'select');
                if(empty($from_godown_id_error)) {
                    $from_godown_unique_id = "";
                    $from_godown_unique_id = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $from_godown_id, 'id');
                    if(!preg_match("/^\d+$/", $from_godown_unique_id)) {
                        $from_godown_id_error = "Invalid From godown";
                    }
                }
                if(!empty($from_godown_id_error)) {
                    if(!empty($valid_stock_adjustment)) {
                        $valid_stock_adjustment = $valid_stock_adjustment." ".$valid->error_display($form_name, 'from_godown_id', $from_godown_id_error, 'select');
                    }
                    else {
                        $valid_stock_adjustment = $valid->error_display($form_name, 'from_godown_id', $from_godown_id_error, 'select');
                    }
                }
            }
        }
        
        if(empty($from_godown_id)){
            if(isset($_POST['from_godown'])) {
                $from_godown_id = $_POST['from_godown'];
                $from_godown_id = trim($from_godown_id);
            }
        }

        if(empty($edit_id)){
            if(isset($_POST['to_godown_id'])) {
                $to_godown_id = $_POST['to_godown_id'];
                $to_godown_id = trim($to_godown_id);
                $to_godown_id_error = $valid->common_validation($to_godown_id, 'To Godown', 'select');
                if(empty($to_godown_id_error)) {
                    $from_godown_unique_id = "";
                    $from_godown_unique_id = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $to_godown_id, 'id');
                    if(!preg_match("/^\d+$/", $from_godown_unique_id)) {
                        $to_godown_id_error = "Invalid To godown";
                    }
                }
                if(!empty($to_godown_id_error)) {
                    if(!empty($valid_stock_adjustment)) {
                        $valid_stock_adjustment = $valid_stock_adjustment." ".$valid->error_display($form_name, 'to_godown_id', $to_godown_id_error, 'select');
                    }
                    else {
                        $valid_stock_adjustment = $valid->error_display($form_name, 'to_godown_id', $to_godown_id_error, 'select');
                    }
                }
            }
        }
       
        if(empty($to_godown)){
            if(isset($_POST['to_godown'])) {
                $to_godown_id = $_POST['to_godown'];
                $to_godown_id = trim($to_godown_id);
            }
        }
        if(isset($_POST['product_id'])) {
            $product_ids = $_POST['product_id'];
            $product_ids = array_reverse($product_ids);
        }
        if(isset($_POST['unit_id'])) {
            $unit_ids = $_POST['unit_id'];
            $unit_ids = array_reverse($unit_ids);
        }
        if($product_type == "2"){
            if(isset($_POST['brand_id'])) {
                $brand_ids = $_POST['brand_id'];
                $brand_ids = array_reverse($brand_ids);
            }     
            if(isset($_POST['bag_number'])) {
                $bag_number = $_POST['bag_number'];
                $bag_number = array_reverse($bag_number);
            }        
        }
        if(isset($_POST['gsm_id'])) {
            if(!empty($_POST['gsm_id'])){
                $gsm_id = $_POST['gsm_id'];
                $gsm_id = array_reverse($gsm_id);
            }
        }                
        if(isset($_POST['reel_number'])) {
            $reel_no = $_POST['reel_number'];
            $reel_no = array_reverse($reel_no);
        }                        
        if(isset($_POST['reel_id'])) {
            if(!empty($_POST['reel_id'])){
                $reel_id = $_POST['reel_id'];
                $reel_id = array_reverse($reel_id);
            }
        }                                
        if(isset($_POST['quantity'])) {
            $quantity = $_POST['quantity'];
            $quantity = array_reverse($quantity);
        }
        if(isset($_POST['stock_action'])) {
            $stock_action = $_POST['stock_action'];
            $stock_action = array_reverse($stock_action);
        }        
        $stock_error = 0; $valid_stock = "";
        if(!empty($product_ids)) {
            for($i=0; $i < count($product_ids); $i++) {
                $product_ids[$i] = trim($product_ids[$i]);
                $product_unique_id = "";
                $product_unique_id = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'id');
                if(preg_match("/^\d+$/", $product_unique_id)) {
                    $product_name = "";
                    $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_ids[$i], 'product_name');
                    $product_names[$i] = $product_name;
                                          
                    $unit_ids[$i] = trim($unit_ids[$i]);
                    if(!empty($unit_ids[$i])) {
                        $unit_unique_id = "";
                        $unit_unique_id = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $unit_ids[$i], 'id');
                        if(preg_match("/^\d+$/", $unit_unique_id)) {
                            $unit_name = "";
                            $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $unit_ids[$i], 'unit_name');
                            $unit_names[$i] = $unit_name;
                            if(!empty($edit_id)) {
                                // if(!empty($godown_ids[$i])) {
                                //     $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$godown_ids[$i], '', $product_ids[$i], $unit_ids[$i],$case_contains[$i]);
                                // }
                            }
                            $quantity[$i] = trim($quantity[$i]);
                            if(!empty($quantity[$i])) {
                                if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $quantity[$i]) && $quantity[$i] <= 99999999) {
                                    if($product_type == "1"){
                                        if($material_type == "1"){
                                            if(!empty($gsm_id[$i])){
                                                $gsm_names[$i] = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm_id[$i], 'gsm_name');
                                                if(!empty($reel_no[$i])){
                                                    if(!empty($reel_id[$i])){
                                                        if(!empty($edit_id)){
                                                            $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$from_godown_id, $product_ids[$i], '',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type,'');
                                                            $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$to_godown_id, $product_ids[$i], '',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type,'');                                                            
                                                        }
                                                        $reel_names[$i] = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel_id[$i], 'reel_name');                                                           

                                                        $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                                        $current_inward_stock = $obj->getInwardQty($edit_id,$from_godown_id,$product_ids[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);
                                                        $current_outward_stock = $obj->getOutwardQty($edit_id,$from_godown_id,$product_ids[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);                                                            
                                                        $current_outward_stock += $quantity[$i];                                             
                                                        $current_unit_stock = $current_inward_stock - $current_outward_stock;                                                    
                                                        if($current_unit_stock < 0) {
                                                            $valid_stock = "Stock goes to Negative for ".($obj->encode_decode('decrypt', $product_name)). " Unit => ". $obj->encode_decode('decrypt',$unit_names[$i]) . " Stock => ".$current_unit_stock;
                                                            $stock_error = 1;                                                                
                                                        }                                                                                                                

                                                        $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                                        $current_inward_stock = $obj->getInwardQty($edit_id,$to_godown_id,$product_ids[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);
                                                        $current_outward_stock = $obj->getOutwardQty($edit_id,$to_godown_id,$product_ids[$i],'',$gsm_id[$i],$reel_id[$i],$reel_no[$i],'',$material_type,$product_type);                                                            
                                                        $current_inward_stock += $quantity[$i]; 
                                                        $current_unit_stock = $current_inward_stock - $current_outward_stock;
                                                        if($current_unit_stock < 0) {
                                                            $valid_stock = "Stock goes to Negative for ".($obj->encode_decode('decrypt', $product_name))." Reel No => ". $reel_no[$i] . " Stock => ".$current_unit_stock;
                                                            $stock_error = 1;                                                                
                                                        }                                                            
                                                    }else{
                                                        $product_error = "Empty Reel Size in Product - ".($obj->encode_decode('decrypt', $product_name));                                                                                                
                                                    }
                                                }else{
                                                    $product_error = "Empty Reel No in Product - ".($obj->encode_decode('decrypt', $product_name));                                            
                                                }
                                            }else{
                                                $product_error = "Empty Gsm in Product - ".($obj->encode_decode('decrypt', $product_name));                                            
                                            }
                                        }else{
                                            if(!empty($edit_id)){
                                                $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$from_godown_id, $product_ids[$i], $unit_ids[$i],'','','','',$material_type,$product_type,'');
                                                $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$to_godown_id, $product_ids[$i], $unit_ids[$i],'','','','',$material_type,$product_type,'');                                                
                                            }                                                    
                                            $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                            $current_inward_stock = $obj->getInwardQty($edit_id,$from_godown_id,$product_ids[$i],$unit_ids[$i] ,'','','','',$material_type,$product_type);
                                            $current_outward_stock = $obj->getOutwardQty($edit_id,$from_godown_id,$product_ids[$i],$unit_ids[$i],'','','','',$material_type,$product_type);                                                            
                                            // echo $current_inward_stock;
                                            // echo "|||";
                                            // echo $current_outward_stock;
                                            $current_outward_stock += $quantity[$i];                                             
                                            $current_unit_stock = $current_inward_stock - $current_outward_stock;                                                    
                                            // echo "---";
                                            // echo $current_unit_stock;
                                            // echo "___";
                                            if($current_unit_stock < 0) {
                                                $valid_stock = "Stock goes to Negative for ".($obj->encode_decode('decrypt', $product_name)). " Unit => ". $obj->encode_decode('decrypt',$unit_names[$i]) . " Stock => ".$current_unit_stock;
                                                $stock_error = 1;                                                                
                                            }                                                                                                                

                                            $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                            $current_inward_stock = $obj->getInwardQty($edit_id,$to_godown_id,$product_ids[$i],$unit_ids[$i] ,'','','','',$material_type,$product_type);
                                            $current_outward_stock = $obj->getOutwardQty($edit_id,$to_godown_id,$product_ids[$i],$unit_ids[$i],'','','','',$material_type,$product_type);                                                            
                                            // echo $current_inward_stock;
                                            // echo "|||";
                                            // echo $current_outward_stock;
                                            $current_inward_stock += $quantity[$i];                                             
                                            $current_unit_stock = $current_inward_stock - $current_outward_stock;                                                    
                                            // echo "---";
                                            // echo $current_unit_stock;
                                            if($current_unit_stock < 0) {
                                                $valid_stock = "Stock goes to Negative for ".($obj->encode_decode('decrypt', $product_name)). " Unit => ". $obj->encode_decode('decrypt',$unit_names[$i]) . " Stock => ".$current_unit_stock;
                                                $stock_error = 1;                                                                
                                            }                                                                                                                
                                        }
                                    }else{
                                        if(!empty($brand_ids[$i])){
                                            if(!empty($edit_id)){
                                                $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$from_godown_id, $product_ids[$i], $unit_ids[$i],'','','','',$material_type,$product_type,$brand_ids[$i]);
                                                $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,$to_godown_id, $product_ids[$i], $unit_ids[$i],'','','','',$material_type,$product_type,$brand_ids[$i]);                                                
                                            }                                                                                                        
                                            $brand_names[$i] = $obj->getTableColumnValue($GLOBALS['brand_table'], 'brand_id', $brand_ids[$i], 'brand_name');

                                            $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                            $current_inward_stock = $obj->getInwardQty($edit_id,$from_godown_id,$product_ids[$i],$unit_ids[$i] ,'','','',$brand_ids[$i],$material_type,$product_type);
                                            $current_outward_stock = $obj->getOutwardQty($edit_id,$from_godown_id,$product_ids[$i],$unit_ids[$i],'','','',$brand_ids[$i],$material_type,$product_type);                                                            
                                            // echo $current_inward_stock;
                                            // echo "|||";
                                            // echo $current_outward_stock;
                                            // echo "---";
                                            $current_outward_stock += $quantity[$i];                                             
                                            $current_unit_stock = $current_inward_stock - $current_outward_stock;      
                                            // echo $current_unit_stock;           
                                            // echo "___";                                   
                                            if($current_unit_stock < 0) {
                                                $valid_stock = "Stock goes to Negative for ".($obj->encode_decode('decrypt', $product_name)). " Unit => ". $obj->encode_decode('decrypt',$unit_names[$i]) . " Stock => ".$current_unit_stock;
                                                $stock_error = 1;                                                                
                                            }                                                                                                                


                                            $current_inward_stock = 0; $current_outward_stock = 0; $current_unit_stock = 0;
                                            $current_inward_stock = $obj->getInwardQty($edit_id,$to_godown_id,$product_ids[$i],$unit_ids[$i] ,'','','',$brand_ids[$i],$material_type,$product_type);
                                            $current_outward_stock = $obj->getOutwardQty($edit_id,$to_godown_id,$product_ids[$i],$unit_ids[$i],'','','',$brand_ids[$i],$material_type,$product_type);                                                            
                                            // echo $current_inward_stock;
                                            // echo "|||";
                                            // echo $current_outward_stock;
                                            // echo "---";                                            
                                            $current_inward_stock += $quantity[$i];                                             
                                            $current_unit_stock = $current_inward_stock - $current_outward_stock;   
                                            // echo $current_unit_stock;                                                                                                                                           
                                            if($current_unit_stock < 0) {
                                                $valid_stock = "Stock goes to Negative for ".($obj->encode_decode('decrypt', $product_name)). " Brand => ". $obj->encode_decode('decrypt',$brand_names[$i]) . " Stock => ".$current_unit_stock;
                                                $stock_error = 1;                                                                
                                            }                                                                                                                
                                        }else{
                                            $product_error = "Empty Brand in Product - ".($obj->encode_decode('decrypt', $product_name));                                            
                                        }
                                    }                                            
                                }
                                else {
                                    $product_error = "Invalid Quantity";

                                    if(!empty($valid_stock_adjustment)) {
                                        $valid_stock_adjustment = $valid_stock_adjustment." ".$valid->row_error_display($form_name, "quantity[]", $product_error, 'text', 'product_row', ($i+1));
                                    }
                                    else {
                                        $valid_stock_adjustment = $valid->row_error_display($form_name, "quantity[]", $product_error, 'text', 'product_row', ($i+1));
                                    }
                                }
                            }
                            else {
                                $quantity[$i] = 0;
                                $total_qty += 0;
                               
                            }
                        }
                        else {
                            $product_error = "Invalid Unit in Product - ".($obj->encode_decode('decrypt', $product_name));
                        }
                    }
                    else {
                        $product_error = "Empty Unit in Product - ".($obj->encode_decode('decrypt', $product_name));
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
        // echo $valid_stock;
        // exit;
        $result = "";
        if(empty($valid_stock_adjustment) && empty($product_error) && empty($stock_error)) {
            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();	
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) {
                $bill_company_id =$GLOBALS['bill_company_id'];
                $bill_company_details = "";
                if (!empty($bill_company_id)) {
                    $bill_company_details = $obj->BillCompanyDetails($bill_company_id, $GLOBALS['purchase_entry_table']);
                }

                $from_godown_name ="";
                if(!empty($from_godown_id)) {
                    $from_godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $from_godown_id, 'godown_name');
                }
                else {
                    $from_godown_id = $GLOBALS['null_value'];
                    $from_godown_name = $GLOBALS['null_value'];
                }

                $to_godown_name ="";
                if(!empty($to_godown_id)) {
                    $to_godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $to_godown_id, 'godown_name');
                }
                else {
                    $to_godown_id = $GLOBALS['null_value'];
                    $to_godown_name = $GLOBALS['null_value'];
                }
                
                if(empty($stock_adjustment_number)) {
                    $stock_adjustment_number = $GLOBALS['null_value'];
                }
                if(!empty($stock_adjustment_date)) {
                    $stock_adjustment_date = date('Y-m-d', strtotime($stock_adjustment_date));
                }
                if(!empty($product_ids)) {
                    // $product_ids = array_reverse($product_ids);
                    $product_ids = implode(",", $product_ids);
                }
                if(!empty($product_names)) {
                    // $product_names = array_reverse($product_names);
                    $product_names = implode(",", $product_names);
                }
                if(!empty($unit_ids)) {
                    // $unit_ids = array_reverse($unit_ids);
                    $unit_ids = implode(",", $unit_ids);
                }
                if(!empty($unit_names)) {
                    // $unit_names = array_reverse($unit_names);
                    $unit_names = implode(",", $unit_names);
                }
                if(!empty($quantity)) {
                    // $quantity = array_reverse($quantity);
                    $quantity = implode(",", $quantity);
                }
                if(!empty($godown_ids)) {
                    // $godown_ids = array_reverse($godown_ids);
                    $godown_ids = implode(",", $godown_ids);
                }
                if(!empty($godown_names)) {
                    // $godown_names = array_reverse($godown_names);
                    $godown_names = implode(",", $godown_names);
                }
                if(!empty($brand_ids)){
                    $brand_ids = implode(",", $brand_ids );
                }else {
                    $brand_ids = $GLOBALS['null_value'];
                }
                if(!empty($bag_number)){
                    $bag_number = implode(",", $bag_number );
                }else {
                    $bag_number = $GLOBALS['null_value'];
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
                if(!empty($reel_no)){
                    $reel_no = implode(",", $reel_no );
                }else {
                    $reel_no = $GLOBALS['null_value'];
                }                           
                $created_date_time = $GLOBALS['create_date_time_label']; $creator = $GLOBALS['creator'];
                $creator_name = $obj->encode_decode('encrypt', $GLOBALS['creator_name']);
                 $balance =0;$stock_update=0;$stock_remove=0;
                if(empty($edit_id)) {
                    $action = "";
                    if(!empty($purchase_entry_number)) {
                        $action = "Material Transfer";
                    }
                    $null_value = $GLOBALS['null_value'];
                    $columns = array(); $values = array();
                    $columns = array('created_date_time', 'creator', 'creator_name','bill_company_id', 'bill_company_details', 'material_transfer_id', 'material_transfer_number', 'material_transfer_date','from_location_id','from_location_name','to_location_id','to_location_name','product_id','product_name','unit_id','unit_name','brand_id','brand_name','gsm_id','gsm_name','reel_id','reel_name','product_type','material_type','quantity','deleted','reel_no','bag_no');
                    $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",  "'".$null_value."'", "'".$null_value."'", "'".$stock_adjustment_date."'","'".$from_godown_id."'","'".$from_godown_name."'","'".$to_godown_id."'","'".$to_godown_name."'","'".$product_ids."'","'".$product_names."'","'".$unit_ids."'","'".$unit_names."'","'".$brand_ids."'","'".$brand_names."'","'".$gsm_id."'","'".$gsm_names."'","'".$reel_id."'","'".$reel_names."'","'".$product_type."'","'".$material_type."'","'".$quantity."'","'0'","'".$reel_no."'","'".$bag_number."'");

                    $purchase_insert_id = $obj->InsertSQL($GLOBALS['material_transfer_table'], $columns, $values,'material_transfer_id','material_transfer_number',$action);
        
                    if(preg_match("/^\d+$/", $purchase_insert_id)) {
                        $stock_update = 1;
                        $stock_adjustment_id = $obj->getTableColumnValue($GLOBALS['material_transfer_table'],'id',$purchase_insert_id,'material_transfer_id');
                        $stock_adjustment_number = $obj->getTableColumnValue($GLOBALS['material_transfer_table'],'material_transfer_id',$stock_adjustment_id,'material_transfer_number');                        
                        $result = array('number' => '1', 'msg' => 'Material Transfer Successfully Created');            
                    }
                    else {
                        $result = array('number' => '2', 'msg' => $purchase_insert_id);
                    }
                }
                else
                {
                    $getMaterialTransferID = "";
                    $stock_adjustment_id = $obj->getTableColumnValue($GLOBALS['material_transfer_table'], 'material_transfer_id', $edit_id, 'material_transfer_id');
                    $stock_adjustment_number = $obj->getTableColumnValue($GLOBALS['material_transfer_table'], 'material_transfer_id', $edit_id, 'material_transfer_number');
                    $getMaterialTransferID = $obj->getTableColumnValue($GLOBALS['material_transfer_table'], 'material_transfer_id', $edit_id, 'id');

                    if(preg_match("/^\d+$/", $getMaterialTransferID)) {
                        $action = "Material Transfer Updated. Ref No. - " . $stock_adjustment_number;

                        $columns = array(
                            'created_date_time', 'creator', 'creator_name', 'bill_company_id', 'bill_company_details', 
                             'material_transfer_date', 
                            'product_id', 'product_name', 'unit_id', 'unit_name', 
                            'brand_id', 'brand_name', 'gsm_id', 'gsm_name', 
                            'reel_id', 'reel_name',
                            'quantity', 'reel_no','bag_no'
                        );

                        $values = array(
                            "'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'", "'".$bill_company_id."'", "'".$bill_company_details."'", 
                            "'".$stock_adjustment_date."'", 
                            "'".$product_ids."'", "'".$product_names."'", "'".$unit_ids."'", "'".$unit_names."'", 
                            "'".$brand_ids."'", "'".$brand_names."'", "'".$gsm_id."'", "'".$gsm_names."'", 
                            "'".$reel_id."'", "'".$reel_names."'",
                            "'".$quantity."'", "'".$reel_no."'","'".$bag_number."'"
                        );

                        $update_id = $obj->UpdateSQL($GLOBALS['material_transfer_table'], $getMaterialTransferID, $columns, $values, $action);

                        if(preg_match("/^\d+$/", $update_id)) {
                            $stock_update = 1; $stock_remove = 1;                           
                            $result = array('number' => '1', 'msg' => 'Material Transfer Updated Successfully', 'redirection_page' => 'material_transfer.php');
                        } else {
                            $result = array('number' => '2', 'msg' => $update_id);
                        }
                    }
                }
                if($stock_remove == "1"){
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
                    if(!empty($stock_adjustment_id) && !empty($stock_adjustment_number) ) {
                        $product_ids = explode(",", $product_ids);
                        $quantity = explode(",", $quantity);
                        $gsm_id = explode(",", $gsm_id);
                        $reel_id = explode(",", $reel_id);
                        $unit_ids = explode(",", $unit_ids);                        
                        $reel_no = explode(",",$reel_no);
                        $bag_number = explode(",",$bag_number);                        
                        // $godown_ids = explode(",",$godown_ids);
                        $brand_ids = explode(",", $brand_ids);    
                        $index = 0;
                        for($i=0; $i < count($product_ids); $i++) {
                            if($product_type == "1"){
                                if($material_type == "1"){
                                    if(!empty($from_godown_id)) {
                                        $stock_update = $obj->StockUpdate($GLOBALS['material_transfer_table'], "Out", $stock_adjustment_id,$stock_adjustment_number, $product_ids[$i],$stock_adjustment_number, $stock_adjustment_date, $from_godown_id, '', $quantity[$i],$gsm_id[$i],$reel_id[$i],$reel_no[$i],$quantity[$i],$material_type,$product_type,'');
                                    }
                                    if(!empty($to_godown_id)) {
                                        $stock_update = $obj->StockUpdate($GLOBALS['material_transfer_table'], "In", $stock_adjustment_id,$stock_adjustment_number, $product_ids[$i],$stock_adjustment_number, $stock_adjustment_date, $to_godown_id, '', $quantity[$i],$gsm_id[$i],$reel_id[$i],$reel_no[$i],$quantity[$i],$material_type,$product_type,'');
                                    }
                                }else{
                                    if(!empty($from_godown_id)) {                                    
                                        $stock_update = $obj->StockUpdate($GLOBALS['material_transfer_table'], "Out", $stock_adjustment_id,$stock_adjustment_number, $product_ids[$i],$stock_adjustment_number, $stock_adjustment_date, $from_godown_id, $unit_ids[$i], $quantity[$i],'','','','',$material_type,$product_type,'');
                                    }
                                    if(!empty($to_godown_id)) {
                                        $stock_update = $obj->StockUpdate($GLOBALS['material_transfer_table'], "In", $stock_adjustment_id,$stock_adjustment_number, $product_ids[$i],$stock_adjustment_number, $stock_adjustment_date, $to_godown_id, $unit_ids[$i], $quantity[$i],'','','','',$material_type,$product_type,'');
                                    }
                                }
                            }else{
                                $finished_gsm_id = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$i],'gsm_id');
                                $finished_reel_id = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_ids[$i],'reel_id');                                                                                                                                        
                                if(!empty($from_godown_id)) {                                                                    
                                    $stock_update = $obj->StockUpdate($GLOBALS['material_transfer_table'], "Out", $stock_adjustment_id,$stock_adjustment_number, $product_ids[$i],$stock_adjustment_number, $stock_adjustment_date, $from_godown_id, $unit_ids[$i], $quantity[$i],$finished_gsm_id,$finished_reel_id,'',$bag_number[$i],$material_type,$product_type,$brand_ids[$i]);                                        
                                }
                                if(!empty($to_godown_id)) {
                                    $stock_update = $obj->StockUpdate($GLOBALS['material_transfer_table'], "In", $stock_adjustment_id,$stock_adjustment_number, $product_ids[$i],$stock_adjustment_number, $stock_adjustment_date, $to_godown_id, $unit_ids[$i], $quantity[$i],$finished_gsm_id,$finished_reel_id,'',$bag_number[$i],$material_type,$product_type,$brand_ids[$i]);
                                }
                            }
                        }
                    }
                }                
            }
            else {
                $result = array('number' => '2', 'msg' => 'Invalid IP');
            }            
        }
        else {
            if(!empty($valid_stock_adjustment)) {
                $result = array('number' => '3', 'msg' => $valid_stock_adjustment);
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

    if(isset($_POST['page_number'])) {
		$page_number = $_POST['page_number'];
		$page_limit = $_POST['page_limit'];
		$page_title = $_POST['page_title']; 
        
        $from_date = ""; $to_date = ""; $search_text = "";
        $show_bill = 0;$from_godown ="";$to_godown ="";$show_draft_bill = 0;
        if(isset($_POST['from_date'])) {
            $from_date = $_POST['from_date'];
        }
        if(isset($_POST['to_date'])) {
            $to_date = $_POST['to_date'];
        }
        if(isset($_POST['show_bill'])) {
            $show_bill = $_POST['show_bill'];
        }
        if(isset($_POST['from_godown_id'])) {
            $from_godown = $_POST['from_godown_id'];
        }
        if(isset($_POST['to_godown_id'])) {
            $to_godown = $_POST['to_godown_id'];
        }
        if(isset($_POST['show_draft_bill'])) {
            $show_draft_bill = $_POST['show_draft_bill'];
        }

        $total_records_list = array();
        $total_records_list = $obj->getMaterialTransferList($from_date, $to_date, $from_godown,$to_godown,$show_bill);
        
        if(!empty($search_text)) {
            $search_text = strtolower($search_text);
            $list = array();
            if(!empty($total_records_list)) {
                foreach($total_records_list as $val) {
                    if( (strpos(strtolower($val['material_transfer_number']), $search_text) !== false) ) {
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
                <tr style="white-space:pre;">
                    <th>S.No</th>
                    <th>Date</th>
                    <th>Bill No</th>
                    <th>From Godown</th>
                    <th>To Godown</th>
                    <th>Bill Type</th>
                    <th>Quantity</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($show_records_list)) {
                    foreach ($show_records_list as $key => $list) {
                        $index = $key + 1;
                        if (!empty($prefix)) {
                            $index = $index + $prefix;
                        }
                        ?>
                        <tr>
                            <td> <?php echo $index; ?></td>
                            <td>
                                
                                <?php
                                    if(!empty($list['material_transfer_date'])) {
                                        echo date('d-m-Y', strtotime($list['material_transfer_date']));
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    if(!empty($list['material_transfer_number']) && $list['material_transfer_number'] != $GLOBALS['null_value']) {
                                        echo $list['material_transfer_number'];
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    if(!empty($list['from_location_name']) && $list['from_location_name'] != $GLOBALS['null_value']) {
                                        echo $obj->encode_decode('decrypt',$list['from_location_name']);
                                    }
                                
                                    if(!empty($list['cancelled'])) { ?>
                                                <br><span style="color: red;">Cancelled</span>
                                        <?php	
                                    } ?>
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
                                if(!empty($list['to_location_name']) && $list['to_location_name'] != $GLOBALS['null_value']) {
                                    echo $obj->encode_decode('decrypt',$list['to_location_name']);
                                } ?>
                            </td>
                            <td>
                               <?php
                                if(!empty($list['product_type']) && $list['product_type'] != $GLOBALS['null_value']) {
                                    if($list['product_type'] == "1"){
                                        echo 'Raw Material/';
                                    }else{
                                        echo 'Finished';
                                    }
                                }
                                if(!empty($list['material_type']) && $list['material_type'] != $GLOBALS['null_value']) {
                                    if($list['material_type'] == "1"){
                                        echo 'Reel';
                                    }else if($list['material_type'] == "2"){
                                        echo 'Chemical';
                                    }else if($list['material_type'] == "3"){
                                        echo "Bag";
                                    }
                                }                                
                                ?>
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
                                                    <a class="dropdown-item" style="cursor:pointer;"  target="_blank" href="reports/rpt_material_transfer_a4.php?view_material_transfer_id=<?php if(!empty($list['material_transfer_id'])) { echo $list['material_transfer_id']; } ?>"><i class="fa fa-print"></i>&ensp;Print</a>
                                                </li>
                                                <?php 
                                                    if(empty($edit_access_error) && $list['deleted'] == '0') {
                                                        ?>
                                                        <li>
                                                            <a class="dropdown-item" href="Javascript:ShowModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['material_transfer_id'])) { echo $list['material_transfer_id']; } ?>');"><i class="fa fa-pencil"></i> &ensp;Edit</a>
                                                        </li>
                                                        <?php
                                                    } 
                                                ?>  
                                                 <?php 
                                                    if(empty($delete_access_error) && $list['deleted'] == '0') {
                                                        ?>
                                                            <li>
                                                                <a class="dropdown-item" href="Javascript:DeleteModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['material_transfer_id'])) { echo $list['material_transfer_id']; } ?>');"><i class="fa fa-trash"></i> &ensp;  Delete</a>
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
                        <td colspan="5" class="text-center">Sorry! No records found</td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>                
		<?php	
        }
	}
    if(isset($_REQUEST['delete_material_transfer_id'])) {
        $delete_material_transfer_id = $_REQUEST['delete_material_transfer_id'];
        $delete_material_transfer_id = trim($delete_material_transfer_id);
        $msg = "";
        if(!empty($delete_material_transfer_id)) {	
            $material_transfer_unique_id = "";
            $material_transfer_unique_id = $obj->getTableColumnValue($GLOBALS['material_transfer_table'], 'material_transfer_id', $delete_material_transfer_id, 'id');
        
            if(preg_match("/^\d+$/", $material_transfer_unique_id)) {
                $material_transfer_number = "";
                $material_transfer_number = $obj->getTableColumnValue($GLOBALS['material_transfer_table'], 'material_transfer_id', $delete_material_transfer_id, 'material_transfer_number');
            
                $action = "";
                
                $action = "Material Transfer";
                
                $stock_delete = "";
                $stock_delete = $obj->DeleteMaterialTransfer($delete_material_transfer_id);
                if($stock_delete == '1') {
                    $columns = array(); $values = array();			
                    $columns = array('cancelled');
                    $values = array("'1'");
                    $msg = $obj->UpdateSQL($GLOBALS['material_transfer_table'], $material_transfer_unique_id, $columns, $values, $action);
                }
                else {
                    $msg = "Can't Delete. Stock goes to negative!";
                }
            }
            else {
                $msg = "Invalid Material Transfer";
            }
        }
        else {
            $msg = "Empty Material Transfer";
        }
        echo $msg;
        exit;	
    }    
?>