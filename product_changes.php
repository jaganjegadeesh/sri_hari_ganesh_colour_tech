<?php
	include("include_files.php");
    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['product_module'];
        }
    }

	if(isset($_REQUEST['show_product_id'])) {
        $show_product_id = "";
        $show_product_id = $_REQUEST['show_product_id'];
        $add_custom_item = "";
        if (isset($_REQUEST['add_custom_item'])) {
            $add_custom_item = $_REQUEST['add_custom_item'];
            $add_custom_item = trim($add_custom_item);
        }
        $product_type = $material_type = $product_name = $hsn = $tax = $unit = $sub_unit = $sub_unit_contains = "";
        $brand = $gsm = $reel = $tube_inner_diameter = $tube_length = $tube_outer_diameter = "";
        $product_combo_array = array();
        $product_exist = array();
        $product_count = 0;

        if(!empty($show_product_id)) {
            $product_list = array();
            $product_list = $obj->getTableRecords($GLOBALS['product_table'], 'product_id', $show_product_id, '');
            if(!empty($product_list)) {
                foreach ($product_list as $data) {
                    if(!empty($data['product_type'])){
                        $product_type = $data['product_type'];
                    }
                    if(!empty($data['material_type'])){
                        $material_type = $data['material_type'];                        
                    }
                    if(!empty($data['product_name'])){
                        $product_name = $data['product_name'];      
                        $product_name = $obj->encode_decode('decrypt',$product_name);                  
                    }
                    if(!empty($data['hsn'])){
                        $hsn = $data['hsn'];                        
                    }
                    if(!empty($data['tax'])){
                        $tax = $data['tax'];                        
                    }
                    if(!empty($data['unit_id'])){
                        $unit = $data['unit_id'];                        
                    }
                    if(!empty($data['sub_unit_id'])){
                        $sub_unit = $data['sub_unit_id'];                        
                    }
                    if(!empty($data['sub_unit_contains'])){
                        $sub_unit_contains = $data['sub_unit_contains'];                        
                    }
                    if(!empty($data['brand_id'])){
                        $brand = $data['brand_id'];                        
                    }
                    if(!empty($data['gsm_id'])){
                        $gsm = $data['gsm_id'];                        
                    }
                    if(!empty($data['reel_id'])){
                        $reel = $data['reel_id'];                        
                    }
                    if(!empty($data['tube_inner_diameter'])){
                        $tube_inner_diameter = $data['tube_inner_diameter'];                        
                    }
                    if(!empty($data['tube_length'])){
                        $tube_length = $data['tube_length'];                        
                    }
                    if(!empty($data['tube_outer_diameter'])){
                        $tube_outer_diameter = $data['tube_outer_diameter'];                        
                    }
                }
            }
            $product_combo_array = $obj->getTableRecords($GLOBALS['product_combo_table'], 'product_id', $show_product_id, '');
            $product_count = count($product_combo_array);
            $product_exist = $obj->getTableRecords($GLOBALS['stock_table'], 'product_id', $show_product_id);
        }
        $bill_company_id = $GLOBALS['bill_company_id'];            
        $unit_list = array();
        $unit_list = $obj->getUnitTableRecords($GLOBALS['unit_table'], 'bill_company_id', $GLOBALS['bill_company_id']);
        $brand_list = array();        
        $brand_list = $obj->getTableRecords($GLOBALS['brand_table'], 'bill_company_id', $GLOBALS['bill_company_id']);  
        $gsm_list = array();      
        $gsm_list = $obj->getTableRecords($GLOBALS['gsm_table'], 'bill_company_id', $GLOBALS['bill_company_id']);    
        $reel_list = array();
        $reel_list = $obj->getTableRecords($GLOBALS['reel_table'], 'bill_company_id', $GLOBALS['bill_company_id']);     
        $packing_material = array();
        $packing_material = $obj->getAllBags($bill_company_id);     
        if(!empty($unit_list)){
            $unit_list = array_map(function($u) use ($obj) {
                $u['unit_name'] = $obj->encode_decode('decrypt', $u['unit_name']);
                return $u;
            }, $unit_list);
        }
        ?>
        <script>
            var unit_list = <?php echo json_encode($unit_list ?? []); ?>;
        </script>
        <form class="poppins pd-20 redirection_form" name="product_form" method="POST">
            <div class="row p-3"> 
                <input type="hidden" name="add_custom" value="<?php if(!empty($add_custom_item)) { echo $add_custom_item; } ?>">                
                <input type="hidden" name="edit_id" value="<?php if(!empty($show_product_id)) { echo $show_product_id; } ?>">
                <?php
                if(!empty($show_product_id)){
                  ?>
                  <input type="hidden" name="product_type" value="<?php if(!empty($product_type)){ echo $product_type; } ?>">
                  <input type="hidden" name="material_type" value="<?php if(!empty($material_type)){ echo $material_type; } ?>">                  
                  <?php  
                }
                ?>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="product_type" id="product_type" name="product_type" onchange="productType()" <?php if(!empty($show_product_id)){ ?>disabled<?php } ?>>
                                <option value="1"
                                    <?php
                                    if($product_type == "1"){
                                        echo "selected";
                                    }
                                    ?>
                                >Raw Material</option>
                                <option value="2"
                                    <?php
                                        if($product_type == "2"){
                                            echo "selected";
                                        }
                                    ?>>
                                Finished</option>
                            </select>
                            <label>Select Material Type</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 rawmaterial <?php if($product_type == '2'){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="material_types" id="material_types"onchange="show_sub_unit_contains(this.value); ReelUnits(this.value, unit_list);" <?php if(!empty($show_product_id)){ ?>disabled<?php } ?>>
                                <option value="">Raw Material Type</option>
                                <option value="1" <?php if($material_type == "1"){ echo "selected"; } ?>>Reel</option>
                                <option value="2 <?php if($material_type == "2"){ echo "selected"; } ?>">Chemical</option>
                                <option value="3" <?php if($material_type == "3"){ echo "selected"; } ?>>Bag</option>
                            </select>
                            <label>Raw Material Type</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 rawmaterial <?php if($product_type == '2'){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="product_name_raw" name="product_name" class="form-control shadow-none" onkeydown="Javascript:KeyboardControls(this,'',50,1);" placeholder="" value="<?php if(!empty($product_name)){ echo $product_name; } ?>" <?php if($product_type == '2'){ ?> disabled <?php } ?> required>
                            <label>Product Name</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 rawmaterial <?php if($product_type == '2'){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="hsn_code" name="hsn_code" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'1');" placeholder="" value="<?php if(!empty($hsn)){ echo $hsn; } ?>" required>
                            <label>HSN</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-6 px-lg-1 py-2 rawmaterial <?php if($product_type == '2'){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="product_tax" id="product_tax">
                                <option value="">Select Tax</option>
                                <option value="0" <?php if($tax == '0'){ ?>selected<?php } ?>>0%</option>
                                <option value="5" <?php if($tax == '5'){ ?>selected<?php } ?>>5%</option>
                                <option value="12" <?php if($tax == '12'){ ?>selected<?php } ?>>12%</option>
                                <option value="18" <?php if($tax == '18'){ ?>selected<?php } ?>>18%</option>
                                <option value="28" <?php if($tax == '28'){ ?>selected<?php } ?>>28%</option>
                            </select>
                            <label>Tax</label>
                        </div>
                    </div> 
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 rawmaterial <?php if($product_type == '2'){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="unit_id" id="unit_id_raw" <?php if($product_type == '2'){ ?> disabled <?php } ?>>
                                <option value="">Select Unit</option>
                                <?php
                                    if (!empty($unit_list)) {
                                        foreach ($unit_list as $data) {
                                            if (!empty($data['unit_id'])) {
                                                ?>
                                                <option value="<?php echo $data['unit_id']; ?>" <?php if (!empty($unit) && $data['unit_id'] == $unit) { ?>selected<?php } ?>>
                                                    <?php
                                                    if (!empty($data['unit_name'])) {
                                                        // $data['unit_name'] = $obj->encode_decode('decrypt', $data['unit_name']);
                                                        echo $data['unit_name'];
                                                    }
                                                    ?>

                                                </option>
                                                <?php
                                            }
                                        }
                                    }
                                ?>
                            </select>
                            <label>Select Unit</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 rawmaterial subunit <?php if($product_type == '2' || $material_type =='3'){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="sub_unit_id" id="sub_unit_id">
                                <option value="">Select Sub Unit</option>
                                <?php
                                    if (!empty($unit_list)) {
                                        foreach ($unit_list as $data) {
                                            if (!empty($data['unit_id'])) {
                                                ?>
                                                <option value="<?php echo $data['unit_id']; ?>" <?php if (!empty($sub_unit) && $data['unit_id'] == $sub_unit) { ?>selected<?php } ?>>
                                                    <?php
                                                    if (!empty($data['unit_name'])) {
                                                        // $data['unit_name'] = $obj->encode_decode('decrypt', $data['unit_name']);
                                                        echo $data['unit_name'];
                                                    }
                                                    ?>

                                                </option>
                                                <?php
                                            }
                                        }
                                    }
                                ?>

                            </select>
                            <label>Select Sub Unit</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 rawmaterial subunitcontains <?php if($product_type == '2' || $material_type =='3'){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="sub_unit_contains" name="sub_unit_contains" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'1');" placeholder="" value="<?php if(!empty($sub_unit_contains)){ echo $sub_unit_contains; } ?>" <?php if(!empty($product_exist)){ ?>readonly<?php } ?> required>
                            <label>Sub Unit Contains</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 finishedmaterial <?php if($product_type == '1' || empty($product_type)){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="brand" id="brand">
                                <option value="">Select Brand</option>
                                <?php
                                    if (!empty($brand_list)) {
                                        foreach ($brand_list as $data) {
                                            if (!empty($data['brand_id'])) {
                                                ?>
                                                <option value="<?php echo $data['brand_id']; ?>" <?php if (!empty($brand) && $data['brand_id'] == $brand) { ?>selected<?php } ?>>
                                                    <?php
                                                    if (!empty($data['brand_name'])) {
                                                        $data['brand_name'] = $obj->encode_decode('decrypt', $data['brand_name']);
                                                        echo $data['brand_name'];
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
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 finishedmaterial <?php if($product_type == '1' || empty($product_type)){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="product_name_finished" name="product_name" class="form-control shadow-none" onkeydown="Javascript:KeyboardControls(this,'text',50,1);" value="<?php if(!empty($product_name)){ echo $product_name; } ?>" placeholder="" required <?php if($product_type == '1' || empty($product_type)){ ?> disabled <?php } ?>>
                            <label>Product Name</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 finishedmaterial <?php if($product_type == '1' || empty($product_type)){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="gsm" id="gsm">
                                <option value="">Select GSM</option>
                                <?php
                                    if (!empty($gsm_list)) {
                                        foreach ($gsm_list as $data) {
                                            if (!empty($data['gsm_id'])) {
                                                ?>
                                                <option value="<?php echo $data['gsm_id']; ?>" <?php if (!empty($gsm) && $data['gsm_id'] == $gsm) { ?>selected<?php } ?>>
                                                    <?php
                                                    if (!empty($data['gsm_name'])) {
                                                        $data['gsm_name'] = $obj->encode_decode('decrypt', $data['gsm_name']);
                                                        echo $data['gsm_name'];
                                                    }
                                                    ?>

                                                </option>
                                                <?php
                                            }
                                        }
                                    }
                                ?>

                            </select>
                            <label>Select GSM</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 finishedmaterial <?php if($product_type == '1' || empty($product_type)){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="reel">
                                <option value="">Select Reel Size</option>
                                <?php
                                    if (!empty($reel_list)) {
                                        foreach ($reel_list as $data) {
                                            if (!empty($data['reel_id'])) {
                                                ?>
                                                <option value="<?php echo $data['reel_id']; ?>" <?php if (!empty($reel) && $data['reel_id'] == $reel) { ?>selected<?php } ?>>
                                                    <?php
                                                    if (!empty($data['reel_name'])) {
                                                        $data['reel_name'] = $obj->encode_decode('decrypt', $data['reel_name']);
                                                        echo $data['reel_name'];
                                                    }
                                                    ?>

                                                </option>
                                                <?php
                                            }
                                        }
                                    }
                                ?>
                            </select>
                            <label>Select Reel Size</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 finishedmaterial <?php if($product_type == '1' || empty($product_type)){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="tube_inner_diameter" name="tube_inner_diameter" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'1');" placeholder="" value="<?php if(!empty($tube_inner_diameter)){ echo $tube_inner_diameter; } ?>" required>
                            <label>Tube Inner Diameter (ID) </label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 finishedmaterial <?php if($product_type == '1' || empty($product_type)){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="tube_length" name="tube_length" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'1');" value="<?php if(!empty($tube_length)){ echo $tube_length; } ?>" placeholder="" required>
                            <label>Tube Length (L)</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 finishedmaterial <?php if($product_type == '1' || empty($product_type)){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="tube_outer_diameter" name="tube_outer_diameter" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'1');" value="<?php if(!empty($tube_outer_diameter)){ echo $tube_outer_diameter; } ?>" placeholder="" required>
                            <label>Tube Outer Diameter (OD)</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-6 py-2 px-lg-1 finishedmaterial <?php if($product_type == '1' || empty($product_type)){ ?> d-none <?php } ?>">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="unit_id" id="unit_id_finished" <?php if($product_type == '1' || empty($product_type)){ ?> disabled <?php } ?>>
                                <option value="">Select Unit</option>
                                <?php
                                    if (!empty($unit_list)) {
                                        foreach ($unit_list as $data) {
                                            if (!empty($data['unit_id'])) {
                                                ?>
                                                <option value="<?php echo $data['unit_id']; ?>" <?php if (!empty($unit) && $data['unit_id'] == $unit) { ?>selected<?php } ?>>
                                                    <?php
                                                    if (!empty($data['unit_name'])) {
                                                        // $data['unit_name'] = $obj->encode_decode('decrypt', $data['unit_name']);
                                                        echo $data['unit_name'];
                                                    }
                                                    ?>

                                                </option>
                                                <?php
                                            }
                                        }
                                    }
                                ?>
                            </select>
                            <label>Select Unit</label>
                        </div>
                    </div>    
                </div>
                <div class="row justify-content-center p-2 finishedmaterial <?php if($product_type == '1' || empty($product_type)){ ?> d-none <?php } ?>"> 
                    <div class="col-lg-2 col-md-3 col-6 px-lg-1 py-2">
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="text" id="output_weight" name="output_weight" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'');" placeholder="" required="">
                                <label>Output weight upto</label>
                            </div>
                        </div> 
                    </div>
                    <div class="col-lg-3 col-md-3 col-6 px-lg-1 py-2">
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="packing_material" id="packing_material">
                                    <option value="">Packing Material</option>
                                    <?php
                                        if (!empty($packing_material)) {
                                            foreach ($packing_material as $data) {
                                                if (!empty($data['product_id'])) {
                                                    ?>
                                                    <option value="<?php echo $data['product_id']; ?>">
                                                        <?php
                                                        if (!empty($data['product_name'])) {
                                                            $data['product_name'] = $obj->encode_decode('decrypt', $data['product_name']);
                                                            echo $data['product_name'];
                                                        }
                                                        ?>

                                                    </option>
                                                    <?php
                                                }
                                            }
                                        }
                                    ?>
                                </select>
                                <label>Select Packing Material</label>
                            </div>
                        </div> 
                    </div>
                    <div class="col-lg-1 col-md-3 col-6 px-lg-1 py-2">
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="text" id="bag_count" name="bag_count" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',8,'');" placeholder="" required="">
                                <label>Count</label>
                            </div>
                        </div> 
                    </div>
                    <div class="col-lg-1 col-md-2 col-6 px-lg-1  py-2">
                        <button class="btn btn-danger py-2" style="font-size:12px; width:100%;" type="button" onclick="Javascript:AddProductBags();">  Add </button>
                    </div>
                    <div class="col-lg-8">
                        <div class="table-responsive text-center">
                            <input type="hidden" name="location_count" value="<?php if (!empty($product_count)) { echo $product_count; } else { echo "0"; } ?>">                            
                            <table class="table nowrap cursor smallfnt w-100 table-bordered product_stock_table">
                                <thead class="bg-dark smallfnt">
                                    <tr style="white-space:pre;">
                                        <th>#</th>
                                        <th>Output weight upto</th>
                                        <th>Packing Material</th>
                                        <th>Count</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if(!empty($product_combo_array)) {
                                            foreach ($product_combo_array as $datas) {
                                                ?>
                                                    <tr class="product_row" id="product_row<?php echo $product_count; ?>">
                                                        <td class="sno"><?php if (!empty($product_count)) {
                                                            echo $product_count;
                                                        } ?></td>
                                                        <td>
                                                            <input type="hidden" name="output_weights[]"  class="form-control" value="<?php if(!empty($datas['output_weight'])){ echo $datas['output_weight']; } ?>">
                                                            <input type="hidden" name="comob_ids[]" value="<?php if(!empty($datas['product_combo_id'])){ echo $datas['product_combo_id']; } ?>">                                                            
                                                            <span><?php if(!empty($datas['output_weight'])){ echo $datas['output_weight']; } ?></span>
                                                        </td>
                                                        <td>
                                                            <input type="hidden" name="packing_materials[]" value="<?php if(!empty($datas['packing_material'])){ echo $datas['packing_material']; } ?>">
                                                            <span><?php if(!empty($datas['packing_material'])){ 
                                                                $pack_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$datas['packing_material'],'product_name');
                                                                echo $obj->encode_decode('decrypt',$pack_name); } ?></span>
                                                        </td>                                                        
                                                        <td>
                                                            <input type="text" name="bag_counts[]" class="form-control" value="<?php if (!empty($datas['packing_count'])) {
                                                                echo $datas['packing_count'];
                                                            } ?>">
                                                        </th>
                                                        <td>
                                                            <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if (!empty($product_count)) { echo $product_count; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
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
                </div>
                <div class="col-md-12 pt-3 text-center">
                    <button class="btn btn-danger" type="button" onClick="Javascript:SaveModalContent('product_form', 'product_changes.php', 'product.php');">
                        Submit
                    </button>
                </div>
            </div> 
            <script src="include/select2/js/select2.min.js"></script>
            <script src="include/select2/js/select.js"></script>
        </form>
                <script>
                    <?php if(isset($add_custom_item) && ($add_custom_item == '1' || $add_custom_item == '2')) { ?>
                        jQuery('#CustomProductModal').on('shown.bs.modal', function () {
                            jQuery('form[name="product_form"]').find('select').select2({
                                dropdownParent: jQuery('#CustomProductModal')
                            });
                        });
                    <?php } ?>
                </script>

		<?php
    } 
    if(isset($_POST['edit_id'])) {
        $product_type = $material_type = $product_name = $hsn = $tax = $unit = $sub_unit = $sub_unit_contains = "";
        $product_type_error = $material_type_error = $product_name_error = $hsn_error = $tax_error = $unit_error = $sub_unit_error = $sub_unit_contains_error = "";

        $brand = $gsm = $reel = $tube_inner_diameter = $tube_length = $tube_outer_diameter = "";
        $brand_error = $gsm_error = $reel_error = $tube_inner_diameter_error = $tube_length_error = $tube_outer_diameter_error = ""; 

        $unit_name = $sub_unit_name = $brand_name = $gsm_name = $reel_name = $lower_case_name = "";

        $output_weights = $packing_materials = $bag_counts = $unique_ids = array();

        $product_error = $valid_product = ""; $form_name = "product_form";
        $add_custom = 0;
        $edit_id = "";
        if(isset($_POST['edit_id'])) {
            $edit_id = $_POST['edit_id'];
            $edit_id = trim($edit_id);
        }
        if(isset($_POST['add_custom'])) {

            $add_custom = $_POST['add_custom'];

        }

        if(isset($_POST['product_type'])){
            $product_type = $_POST['product_type'];
            if(empty($product_type)){
                $product_type_error = "Select Material Type";
            }
            if(!empty($product_type_error)){
                if(!empty($valid_product)){
                    $valid_product = $valid_product." ".$valid->error_display($form_name,'product_type',$product_type_error,'select');
                }
                else{
                    $valid_product = $valid->error_display($form_name,'product_type',$product_type_error,'select');
                }
            }
        }   
        if($product_type == "1"){
            if(isset($_POST['material_types'])){
                $material_type = $_POST['material_types'];
                if(empty($material_type)){
                    $material_type_error = "Select Raw Material Type";
                }
                if(!empty($material_type_error)){
                    if(!empty($valid_product)){
                        $valid_product = $valid_product." ".$valid->error_display($form_name,'material_types',$material_type_error,'select');
                    }
                    else{
                        $valid_product = $valid->error_display($form_name,'material_types',$material_type_error,'select');
                    }
                }
            }         
            
            if($material_type != "3"){
                if(isset($_POST['sub_unit_id'])){
                    $sub_unit = $_POST['sub_unit_id'];
                    if(empty($sub_unit)){
                        $sub_unit_error = "Select Sub Unit";
                    }
                    if(!empty($sub_unit_error)){
                        if(!empty($valid_product)){
                            $valid_product = $valid_product." ".$valid->error_display($form_name,'sub_unit_id',$sub_unit_error,'select');
                        }
                        else{
                            $valid_product = $valid->error_display($form_name,'sub_unit_id',$sub_unit_error,'select');
                        }
                    }
                }    
                if (isset($_POST['sub_unit_contains'])) {
                    $sub_unit_contains = $_POST['sub_unit_contains'];
                    $sub_unit_contains = trim($sub_unit_contains);
                    $sub_unit_contains_error = $valid->valid_price($sub_unit_contains, 'Subunit Contains', 1, '99999');
                    if (empty($sub_unit_contains_error) && $sub_unit_contains > 99999) {
                        $sub_unit_contains_error = "Only 99999 is allowed";
                    }
                    if (!empty($sub_unit_contains_error)) {
                        if (!empty($valid_product)) {
                            $valid_product = $valid_product . " " . $valid->error_display($form_name, 'sub_unit_contains', $sub_unit_contains_error, 'text');
                        } else {
                            $valid_product = $valid->error_display($form_name, 'sub_unit_contains', $sub_unit_contains_error, 'text');
                        }
                    }
                }
            }            
        }
        if($product_type == "2"){
            if(isset($_POST['brand'])){
                $brand = $_POST['brand'];
                if(empty($brand)){
                    $brand_error = "Select Brand";
                }
                if(!empty($brand_error)){
                    if(!empty($valid_product)){
                        $valid_product = $valid_product." ".$valid->error_display($form_name,'brand',$brand_error,'select');
                    }
                    else{
                        $valid_product = $valid->error_display($form_name,'brand',$brand_error,'select');
                    }
                }
            }           
            if(isset($_POST['gsm'])){
                $gsm = $_POST['gsm'];
                if(empty($gsm)){
                    $gsm_error = "Select GSM";
                }
                if(!empty($gsm_error)){
                    if(!empty($valid_product)){
                        $valid_product = $valid_product." ".$valid->error_display($form_name,'gsm',$gsm_error,'select');
                    }
                    else{
                        $valid_product = $valid->error_display($form_name,'gsm',$gsm_error,'select');
                    }
                }
            }                       
            if(isset($_POST['reel'])){
                $reel = $_POST['reel'];
                if(empty($reel)){
                    $reel_error = "Select Reel";
                }
                if(!empty($reel_error)){
                    if(!empty($valid_product)){
                        $valid_product = $valid_product." ".$valid->error_display($form_name,'reel',$reel_error,'select');
                    }
                    else{
                        $valid_product = $valid->error_display($form_name,'reel',$reel_error,'select');
                    }
                }
            }              
            if (isset($_POST['tube_inner_diameter'])) {
                $tube_inner_diameter = $_POST['tube_inner_diameter'];
                $tube_inner_diameter = trim($tube_inner_diameter);
                $tube_inner_diameter_error = $valid->valid_price($tube_inner_diameter, 'Tube Inner Diameter', 1, '99999');
                if (empty($tube_inner_diameter_error) && $tube_inner_diameter > 99999) {
                    $tube_inner_diameter_error = "Only 99999 is allowed";
                }
                if (!empty($tube_inner_diameter_error)) {
                    if (!empty($valid_product)) {
                        $valid_product = $valid_product . " " . $valid->error_display($form_name, 'tube_inner_diameter', $tube_inner_diameter_error, 'text');
                    } else {
                        $valid_product = $valid->error_display($form_name, 'tube_inner_diameter', $tube_inner_diameter_error, 'text');
                    }
                }
            }
            if (isset($_POST['tube_length'])) {
                $tube_length = $_POST['tube_length'];
                $tube_length = trim($tube_length);
                $tube_length_error = $valid->valid_price($tube_length, 'Tube Length', 1, '99999');
                if (empty($tube_length_error) && $tube_length > 99999) {
                    $tube_length_error = "Only 99999 is allowed";
                }
                if (!empty($tube_length_error)) {
                    if (!empty($valid_product)) {
                        $valid_product = $valid_product . " " . $valid->error_display($form_name, 'tube_length', $tube_length_error, 'text');
                    } else {
                        $valid_product = $valid->error_display($form_name, 'tube_length', $tube_length_error, 'text');
                    }
                }
            }
        }   


        if(isset($_POST['product_name'])) {
            $product_name = $_POST['product_name'];
            $product_name = trim($product_name);
            $product_name_error = $valid->valid_product_name($product_name, 'Product Name', '1','50');
            
            if (!empty($product_name_error)) {
                if (!empty($valid_product)) {
                    $valid_product = $valid_product . " " . $valid->error_display($form_name, 'product_name', $product_name_error, 'text');
                } else {
                    $valid_product = $valid->error_display($form_name, 'product_name', $product_name_error, 'text');
                }
            }
        }
        if(isset($_POST['unit_id'])){
            $unit = $_POST['unit_id'];
            if(empty($unit)){
                $unit_error = "Select Unit";
            }
            if(!empty($unit_error)){
                if(!empty($valid_product)){
                    $valid_product = $valid_product." ".$valid->error_display($form_name,'unit_id',$unit_error,'select');
                }
                else{
                    $valid_product = $valid->error_display($form_name,'unit_id',$unit_error,'select');
                }
            }
        }           
        if(isset($_POST['hsn_code'])){
            if(!empty($_POST['hsn_code'])){
                $hsn = $_POST['hsn_code'];
            }
        }

        if(isset($_POST['product_tax'])){
            if(!empty($_POST['product_tax'])){
                $tax = $_POST['product_tax'];
            }            
        }

        if(isset($_POST['tube_outer_diameter'])){
            if(!empty($_POST['tube_outer_diameter'])){
                $tube_outer_diameter = $_POST['tube_outer_diameter'];
            }                        
        }
        $lower_case_name = strtolower($product_name);
        $lower_case_name = $obj->encode_decode('encrypt',$lower_case_name);
        if (!empty($lower_case_name)) {
            $prev_item_id = $obj->CheckProductNameAlreadyExists($GLOBALS['bill_company_id'], $lower_case_name, $edit_id, $brand);
            if(!empty($prev_item_id)) {
                $product_error = "This Brand And Product already exists";
            }
        }
        if($product_type == "1" && $material_type != '3'){
            if($unit == $sub_unit){
                $product_error = "Unit and sub unit are same";
            }
        }
        if(isset($_POST['output_weights'])){
            $output_weights = $_POST['output_weights'];
        }
        if(isset($_POST['packing_materials'])){
            $packing_materials = $_POST['packing_materials'];
        }
        if(isset($_POST['bag_counts'])){
            $bag_counts = $_POST['bag_counts'];
        }        
        if($product_type == "2"){
            if(!empty($output_weights)) {
                for($i=0; $i < count($output_weights); $i++) {
                    $product_name_bag = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $packing_materials[$i], 'product_name');
                    $product_name_bag = $obj->encode_decode('decrypt',$product_name_bag);
                    if(!empty($output_weights[$i]))
                    {
                        if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $output_weights[$i]) && $output_weights[$i] <= 99999999 && $output_weights[$i] > 0){
                            if(!empty($packing_materials[$i])){
                                if(!empty($bag_counts[$i])){
                                    if(preg_match("/^[0-9]+(\\.[0-9]+)?$/", $bag_counts[$i]) && $bag_counts[$i] <= 99999999 && $bag_counts[$i] > 0){
                                        if(!empty($edit_id)) {                                        
                                            $unique_ids[$i] = $obj->updateCombo($GLOBALS['bill_company_id'],$edit_id,'',$packing_materials[$i],'');
                                        }
                                    }else{
                                        $product_error = "Invalid bag count -" .$product_name_bag;                                                                        
                                    }
                                }else{
                                    $product_error = "Enter the bag count -" .$product_name_bag;                                
                                }
                            }else{
                                $product_error = "Enter the packing material";                                
                            }
                        }else{
                            $product_error = "Invalid output weight - " .$product_name_bag;
                        }  
                    }else{
                        $product_error = "Enter the output weight";
                    }
                }
            }
            else{
                $product_error = "Add Bag Count";
            }
        }

		$result = "";$addcombo = 0; $product_insert_id = "";$removecombo = 0;
		if(empty($valid_product) && empty($product_error)) {
            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();
            $bill_company_id = $GLOBALS['bill_company_id'];            
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) {
                $created_date_time = $GLOBALS['create_date_time_label'];
                $creator = $GLOBALS['creator'];
                $creator_name = $obj->encode_decode('encrypt', $GLOBALS['creator_name']);
                if($product_type == "1"){
                    if($material_type != "3"){
                        $sub_unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $sub_unit, 'unit_name');
                    }                    
                }
                if($product_type == "2"){
                    $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'], 'brand_id', $brand, 'brand_name');
                    $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm, 'gsm_name');        
                    $reel_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel, 'reel_name');                                
                }                
                $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $unit, 'unit_name');
                $product_name = $obj->encode_decode('encrypt',$product_name);                    
                if(empty($edit_id)) {
                    $action = "New Product Created. Name - " . $product_name;
                    $null_value = $GLOBALS['null_value'];
                    $columns = array(
                        'created_date_time',
                        'creator',
                        'creator_name',
                        'bill_company_id',
                        'product_id',
                        'product_type',
                        'material_type',
                        'product_name',
                        'lower_case_name',
                        'hsn',
                        'tax',
                        'unit_id',
                        'unit_name',
                        'sub_unit_id',
                        'sub_unit_name',
                        'sub_unit_contains',
                        'brand_id',
                        'brand_name',
                        'gsm_id',
                        'gsm_name',
                        'reel_id',
                        'reel_name',
                        'tube_inner_diameter',
                        'tube_length',
                        'tube_outer_diameter',
                        'deleted'
                    );

                    $values = array(
                        "'".$created_date_time."'",
                        "'".$creator."'",
                        "'".$creator_name."'",
                        "'".$bill_company_id."'",
                        "'".$null_value."'",
                        "'".$product_type."'",
                        "'".$material_type."'",
                        "'".$product_name."'",
                        "'".$lower_case_name."'",
                        "'".$hsn."'",
                        "'".$tax."'",
                        "'".$unit."'",
                        "'".$unit_name."'",
                        "'".$sub_unit."'",
                        "'".$sub_unit_name."'",
                        "'".$sub_unit_contains."'",
                        "'".$brand."'",
                        "'".$brand_name."'",
                        "'".$gsm."'",
                        "'".$gsm_name."'",
                        "'".$reel."'",
                        "'".$reel_name."'",
                        "'".$tube_inner_diameter."'",
                        "'".$tube_length."'",
                        "'".$tube_outer_diameter."'",
                        "'0'" 
                    );
                    $product_insert_id = $obj->InsertSQL($GLOBALS['product_table'], $columns, $values, 'product_id', '', $action);
                    if(preg_match("/^\d+$/", $product_insert_id)) {	
                        $addcombo = 1;
                        if(!empty($add_custom) && $add_custom == 1) { 
                            $result = array('number' => '1', 'msg' => 'Product Successfully Created', 'addcustomproduct'=>'product');
                        }else if(!empty($add_custom) && $add_custom == 2){
                            $result = array('number' => '1', 'msg' => 'Product Successfully Created', 'addcustomfinished'=>'finished');
                        } else { 			
                            $result = array('number' => '1', 'msg' => 'Product Successfully Created');
                        }
                    }
                }else{
                    $product_insert_id = $edit_id;
                    $getUniqueID = "";
                    $getUniqueID = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $edit_id, 'id');

                    if(preg_match("/^\d+$/", $getUniqueID)) {
                        $action = "";
                        if(!empty($product_name)) {
                            $action = "Product Updated. Name - " . $obj->encode_decode('decrypt', $product_name);
                        }

                        $columns = array(
                            'product_name',
                            'hsn',
                            'tax',
                            'unit_id',
                            'unit_name',
                            'sub_unit_id',
                            'sub_unit_name',
                            'sub_unit_contains',
                            'brand_id',
                            'brand_name',
                            'gsm_id',
                            'gsm_name',
                            'reel_id',
                            'reel_name',
                            'tube_inner_diameter',
                            'tube_length',
                            'tube_outer_diameter',
                        );

                        $values = array(
                            "'".$product_name."'",
                            "'".$hsn."'",
                            "'".$tax."'",
                            "'".$unit."'",
                            "'".$unit_name."'",
                            "'".$sub_unit."'",
                            "'".$sub_unit_name."'",
                            "'".$sub_unit_contains."'",
                            "'".$brand."'",
                            "'".$brand_name."'",
                            "'".$gsm."'",
                            "'".$gsm_name."'",
                            "'".$reel."'",
                            "'".$reel_name."'",
                            "'".$tube_inner_diameter."'",
                            "'".$tube_length."'",
                            "'".$tube_outer_diameter."'"
                        );

                        $product_update_id = $obj->UpdateSQL($GLOBALS['product_table'], $getUniqueID, $columns, $values, $action);

                        if(preg_match("/^\d+$/", $product_update_id)) {
                            $addcombo = 1;
                            $removecombo = 1;
                            $result = array('number' => '1', 'msg' => 'Product Updated Successfully');
                        } else {
                            $result = array('number' => '2', 'msg' => $product_update_id);
                        }
                    }
                }
                if($removecombo == '1') {
                    $prev_combo_list = array();
                    $prev_combo_list = $obj->getComboUniqueID($GLOBALS['bill_company_id'],$edit_id);
                    if(!empty($prev_combo_list)) {
                        foreach($prev_combo_list as $data) {
                            $combo_id = ""; 
                            if(!empty($data['id']) && $data['id'] != $GLOBALS['null_value']) {
                                $combo_id = $data['id'];
                            }
                            if(!in_array($combo_id, $unique_ids)) {
                                $columns = array(); $values = array();
                                $columns = array('deleted');
                                $values = array('"1"');
                                $combo_update_id = $obj->UpdateSQL($GLOBALS['product_combo_table'], $combo_id, $columns, $values, '');                                
                                if(preg_match("/^\d+$/", $combo_update_id)) {
                                }
                            }
                        }
                    }
                }

                if($addcombo == 1){
                    $actions = array();$product_id="";
                    if(!empty($edit_id)){
                        $product_id = $edit_id;
                    }else{
                        $product_id = $obj->getTableColumnValue($GLOBALS['product_table'], 'id', $product_insert_id, 'product_id');
                    }
                    if(!empty($output_weights)) {
                        for($i=0; $i < count($output_weights); $i++) {
                            if(!empty($packing_materials[$i])) {
                                $actions[$i] = "New Combo Created";
                            }
                            $ouptutweight = $output_weights[$i];
                            $pack_material = $packing_materials[$i];
                            $bag = $bag_counts[$i];
                            $combo_check = $obj->updateCombo($bill_company_id,$product_id,$output_weights[$i],$packing_materials[$i],$bag_counts[$i]);
                            if(empty($combo_check)){
                                $null_value = $GLOBALS['null_value'];
                                $columns = array('created_date_time', 'creator', 'creator_name', 'bill_company_id', 'product_combo_id','product_id', 'output_weight', 'packing_material','packing_count', 'deleted');
                                $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'", "'".$bill_company_id."'", "'".$null_value."'", "'".$product_id."'","'".$output_weights[$i]."'", "'".$packing_materials[$i]."'", "'".$bag_counts[$i]."'" ,"'0'");

                                $combo_insert_id = $obj->InsertSQL($GLOBALS['product_combo_table'], $columns, $values, 'product_combo_id', '', $actions[$i]);		
                            }else{
                                $getComboID = $obj->updateCombo($bill_company_id,$product_id,$ouptutweight,$pack_material,$bag);
                                $getComboID = $getComboID[0]['id'];
                                if(preg_match("/^\d+$/", $getComboID)) {
                                    $action = "";
                                    if(!empty($product_id)) {
                                        $action = "Combo Updated. Product ID - " . $product_id;
                                    }

                                    $columns = array(
                                        'creator',
                                        'creator_name',
                                        'output_weight',
                                        'packing_material',
                                        'packing_count'
                                    );

                                    $values = array(
                                        "'".$creator."'",
                                        "'".$creator_name."'",
                                        "'".$output_weights[$i]."'",
                                        "'".$packing_materials[$i]."'",
                                        "'".$bag_counts[$i]."'"
                                    );

                                    $combo_update_id = $obj->UpdateSQL($GLOBALS['product_combo_table'], $getComboID, $columns, $values, $action);
                                }
                            }
                        }
                    }
                    
                }
            }
        }
		else {
			if(!empty($valid_product)) {
				$result = array('number' => '3', 'msg' => $valid_product);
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
        $search_text = "";
        if(isset($_POST['search_text'])) {
            $search_text = $_POST['search_text'];
            $search_text = trim($search_text);
        }

        $product_type = "";
        if(isset($_POST['product_type'])) {
            $product_type = $_POST['product_type'];
            $product_type = trim($product_type);
        }

        $material_type = "";
        if(isset($_POST['material_type'])) {
            $material_type = $_POST['material_type'];
            $material_type = trim($material_type);
        }
    
        $total_records_list = array();
        // $total_records_list = $obj->getTableRecords($GLOBALS['product_table'], '', '','');
        $total_records_list = $obj->GetProductList($product_type, $material_type);
    
        if(!empty($search_text)) {
            $search_text = strtolower($search_text);
            $list = array();
            if(!empty($total_records_list)) {
                foreach ($total_records_list as $val) {
                    if((strpos(strtolower(html_entity_decode($obj->encode_decode('decrypt', $val['product_name']))), $search_text) !== false)) {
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
                        <th>Product Type</th>
                        <th>Material Type</th>
                        <th>Product Name</th>
                        <!-- <th>HSN</th> -->
                        <th>Unit</th>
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
                                ?>
                                <tr style="cursor:default;">
                                    <td><?php echo $index; ?></td>    
                                    <td class="text-center">
                                        <?php
                                            if(!empty($list['product_type'])){
                                                if($list['product_type'] == "1"){
                                                    echo "Raw Material";
                                                }else if($list['product_type'] == "2"){
                                                    echo "Finished";
                                                }
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            if(!empty($list['material_type'])){
                                                if($list['material_type'] == "1"){
                                                    echo "Reel";
                                                }else if($list['material_type'] == "2"){
                                                    echo "Chemical";
                                                }else if($list['material_type'] == "3"){
                                                    echo "Bag";
                                                }
                                            }else{
                                                echo "-";
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            if(!empty($list['product_name'])){
                                                echo $obj->encode_decode('decrypt',$list['product_name']);
                                            }
                                        ?>
                                    </td>
                                    <?php /*
                                        <td>
                                            <?php
                                                if(!empty($list['hsn'])){
                                                    echo $list['hsn'];
                                                }else{
                                                    echo '-';
                                                }
                                            ?>
                                        </td>
                                    */ ?>
                                    <td>
                                        <?php
                                            if(!empty($list['unit_name'])){
                                                echo $obj->encode_decode('decrypt',$list['unit_name']);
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
                                                <?php if(empty($edit_access_error)) { ?>
                                                <li><a class="dropdown-item"href="Javascript:ShowModalContent('<?php if (!empty($page_title)) { echo $page_title; } ?>', '<?php if (!empty($list['product_id'])) { echo $list['product_id']; } ?>');"><i class="fa fa-pencil"></i> &ensp; Edit</a></li>
                                                <?php } ?>
                                                <?php
                                                    if(empty($delete_access_error)) {                                                
                                                        $linked_count = 0;
                                                        $linked_count = $obj->GetLinkedCount($list['product_id'], $GLOBALS['stock_table'], 'product_id');
                                                        if(!empty($linked_count)) {
                                                            ?>
                                                            <li><a class="dropdown-item text-secondary"><i class="fa fa-trash"></i> &ensp; Delete</a></li>
                                                        <?php }else{ ?>
                                                            <li><a class="dropdown-item" href="Javascript:DeleteModalContent('<?php if (!empty($page_title)) {
                                                                    echo $page_title;
                                                                } ?>', '<?php if (!empty($list['product_id'])) {
                                                                    echo $list['product_id'];
                                                                } ?>');"><i class="fa fa-trash"></i> &ensp; Delete</a></li>                                                
                                                        <?php } 
                                                                
                                                    } ?>
                                            </ul>
                                        </div>
                                        <?php } ?>
                                    </td>
                                    <?php

                                }
                            } else {
                            ?>
                            <tr>
                                <td colspan="6" class="text-center">Sorry! No records found</td>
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
    if (isset($_REQUEST['product_row_index'])) {
        $product_row_index = $_REQUEST['product_row_index'];
        $output_weight = $_REQUEST['output_weight'];
        $packing_material = $_REQUEST['packing_material'];
        $bag_count = $_REQUEST['bag_count'];
        ?>
        <tr class="product_row" id="product_row<?php echo $product_row_index; ?>">
            <td class="sno"><?php if (!empty($product_row_index)) {
                echo $product_row_index;
            } ?></td>
            <td>
                <?php
                    if(!empty($output_weight)){
                        echo $output_weight;
                    }
                ?>
                <input type="hidden" name="output_weights[]" value="<?php if(!empty($output_weight)){ echo $output_weight; } ?>">
            </td>
            <td>
                <?php
                if (!empty($packing_material)) {
                    $product_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$packing_material,'product_name');
                    echo $obj->encode_decode('decrypt',$product_name);
                }
                ?>
                <input type="hidden" name="packing_materials[]" value="<?php if (!empty($packing_material)) {
                    echo $packing_material;
                } ?>">
            </td>
            
            <td>
                <?php
                if (!empty($bag_count)) {
                    echo $bag_count;
                }
                ?>
                <input type="hidden" name="bag_counts[]" value="<?php if (!empty($bag_count)) {
                    echo $bag_count;
                } ?>">
            </th>
            <td>
                <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if (!empty($product_row_index)) { echo $product_row_index; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
            </td>
        </tr>
        <?php
    } 
    if(isset($_REQUEST['delete_product_id'])) {
        $delete_product_id = $_REQUEST['delete_product_id'];
        $msg = "";
        if (!empty($delete_product_id)) {
            $product_unique_id = "";
            $product_unique_id = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $delete_product_id, 'id');
            if (preg_match("/^\d+$/", $product_unique_id)) {
                $name = "";
                $name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $delete_product_id, 'product_name');
    
                $action = "";
                if (!empty($name)) {
                    $action = "Product Deleted. Name - " . $obj->encode_decode('decrypt', $name);
                }
    
                $linked_count = 0;
                // $linked_count = $obj->GetProductLinkedCount($delete_product_id); 
    
                if (empty($linked_count)) {
                    $columns = array();
                    $values = array();
                    $columns = array('deleted');
                    $values = array("'1'");
                    $msg = $obj->UpdateSQL($GLOBALS['product_table'], $product_unique_id, $columns, $values, $action);
                    $prev_stock_list = array();
                    $tables = "";
                    $prev_combo_list = $obj->getComboUniqueID($GLOBALS['bill_company_id'],$delete_product_id);
                    if (!empty($prev_combo_list)) {
                        foreach ($prev_combo_list as $data) {
                            $combo_id = "";
                            if (!empty($data['id'])) {
                                $combo_id = $data['id'];
                            }
                            $columns = array();
                            $values = array();
                            $columns = array('deleted');
                            $values = array('"1"');
                            $combo_update_id = $obj->UpdateSQL($GLOBALS['stock_table'], $combo_id, $columns, $values, '');
                        }
                    }
                } else {
                    $msg = "This Product is associated with other screens";
                }
            }
        }
        echo $msg;
        exit;
    }       
    ?>