<?php include("include_files.php");

    if(isset($_REQUEST['GetUnitForProduct'])) {
        $product_id = $_REQUEST['GetUnitForProduct'];
        $unit_id = $bag_number = $unit_name = $option = "<option value=''>Select Unit</option>"; 
        $product_list = $obj->getTableRecords($GLOBALS['product_table'], 'product_id', $product_id);
        if(!empty($product_list)) {
            foreach($product_list as $list) {
                if(!empty($list['unit_id']) && $list['unit_id'] != $GLOBALS['null_value']) {
                    $unit_id = $list['unit_id'];
                }
                if(!empty($list['unit_name']) && $list['unit_name'] != $GLOBALS['null_value']) {
                    $unit_name = $list['unit_name'];
                }
            }

            $option = "<option value='".$unit_id."' selected >".$obj->encode_decode('decrypt', $unit_name)."</option>";
        }

        echo $option;
        echo "$$$";
        $godown_id = $_REQUEST['godown_id'];
        $brand_id = $_REQUEST['brand_id'];
        $stock_id = "";
        if(!empty($godown_id) && !empty($product_id)){
            $bag_list = $obj->getProductGodownBags($product_id,$godown_id,'');
            if(!empty($bag_list)) {
                ?>
                <option value=''>Select Bags</option>
                <?php
                foreach($bag_list as $list) {
                    if(!empty($list['bag_number']) && $list['bag_number'] != $GLOBALS['null_value']) {                    
                        if(!empty($list['bag_number']) && $list['bag_number'] != $GLOBALS['null_value']) {
                            $bag_number = $list['bag_number'];
                        }
                        if(!empty($list['id']) && $list['id'] != $GLOBALS['null_value']) {
                            $stock_id = $list['id'];
                        }                    
                ?>
                            <option value="<?php echo $stock_id ?>"><?php echo $bag_number ?></option>;
                <?php
                    }
                }
            }
        }
        
    }

    if(isset($_REQUEST['product_row_index'])) {
        $product_row_index = $_REQUEST['product_row_index'];
        $unit_id = $_REQUEST['selected_unit'];
        $quantity = $_REQUEST['selected_quantity'];
        $product_id = $_REQUEST['selected_product'];
        $amount = $_REQUEST['selected_amount'];
        $rate = $_REQUEST['selected_rate'];
        $price = $_REQUEST['selected_price'];
        $tax_type = $_REQUEST['tax_type'];
        ?>
        <tr class="product_row" id="product_row<?php echo $product_row_index; ?>">
            <td class="sno text-center px-2 py-2"><?php echo $product_row_index; ?></td>

            <td class="text-center px-2 py-2">
                <?php
                $product_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'product_name');
                echo  $obj->encode_decode('decrypt', $product_name);
                ?>
                <input type="hidden" name="product_id[]" id="product_id_<?php echo $product_row_index;?>" value="<?php echo $product_id; ?>">
                <input type="hidden" name="product_name[]" id="product_name_<?php echo $product_row_index;?>" value="<?php echo $product_name; ?>">
            </td>

            <td class="text-center px-2 py-2">
                <?php
                $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$unit_id,'unit_name');
                echo  $obj->encode_decode('decrypt', $unit_name);
                ?>
                <input type="hidden" name="unit_id[]" id="unit_id_<?php echo $product_row_index;?>" value="<?php echo $unit_id; ?>">
                <input type="hidden" name="unit_name[]" id="unit_name_<?php echo $product_row_index;?>" value="<?php echo $unit_name; ?>">
            </td>

            <td class="text-center px-2 py-2">
                <input type="text" name="quantity[]" id="quantity_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php echo $quantity; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');" onfocus="Javascript:KeyboardControls(this,'number',5,'');">
            </td>

            <td class="text-center px-2 py-2">
                <input type="text" name="rate[]" id="rate_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php echo $rate; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');" onfocus="Javascript:KeyboardControls(this,'number',5,'');"><br>
                <span class="text-success final_rate_span_<?php echo $product_row_index;?>"></span>

            </td>

            <td class="text-end px-2 py-2 tax_type_row <?php if(empty($tax_type) || $tax_type == '1') { echo 'd-none'; } ?>">
                <div class="form-group">
                    <div class="form-label-group in-border">
                        <select class="select2 select2-danger" id="tax_<?php echo $product_row_index;?>" data-dropdown-css-class="select2-danger" name="product_tax[]" style="width: 100%;" onchange="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');">
                            <option value="">Select Tax</option>
                            <option value="5%">5%</option>
                            <option value="12%">12%</option>
                            <option value="18%">18%</option>
                            <option value="28%">28%</option>
                        </select>
                        <label>Tax<span class="text-danger">*</span></label>
                    </div>
                </div>
            </td>

            <td class="text-end px-2 py-2 amount_<?php echo $product_row_index;?>">
                <?php echo number_format($amount, 2); ?>
            </td>
            
            <td class="text-center px-2 py-2">
                <input type="hidden" name="price[]" id="price_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php echo $price; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');" onfocus="Javascript:KeyboardControls(this,'number',8,'');">
                <input type="hidden" name="amount[]" id="amount_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php echo $amount; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');" onfocus="Javascript:KeyboardControls(this,'number',8,'');">
                <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('product', '<?php echo $product_row_index; ?>');">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>
        <script>
            if(jQuery('#product_row<?php echo $product_row_index; ?>').length > 0) {
                jQuery('#tax_<?php echo $product_row_index;?>').select2();
            }
        </script>
        <?php 
    }

    if(isset($_REQUEST['GetStateFor'])) {
        $type = $_REQUEST['GetStateFor'];
        $id = $_REQUEST['value'];
        $state = '';
        if(!empty($id) && !empty($type)) {
            $state = $obj->getTableColumnValue($GLOBALS[$type."_table"], $type."_id", $id, "state");
        }

        echo $state;
    }

    if(isset($_REQUEST['GetPartyAdderss'])) {
        $party = $_REQUEST['GetPartyAdderss'];
        $address = '';
        if(!empty($party)) {
            $address = $obj->getTableColumnValue($GLOBALS['party_table'],'party_id',$party,'address');
            if($address != $GLOBALS['null_value'] && !empty($address)){
                $address = $obj->encode_decode('decrypt', $address);
            }
        }

        echo $address;
    }

    if(isset($_REQUEST['GetGodownBrand'])) {
        $godown_id = $_REQUEST['GetGodownBrand'];
        $brand_id = $brand_name = $option = "<option value=''>Select Brand</option>"; 
        $brand_list = $obj->getBrandForGodown($godown_id);
        $brand_count = count($brand_list);
        if(!empty($brand_list)) {
            foreach($brand_list as $list) {
                if(!empty($list['brand_id']) && $list['brand_id'] != $GLOBALS['null_value']) {
                    $brand_id = $list['brand_id'];
                }
                if(!empty($list['brand_name']) && $list['brand_name'] != $GLOBALS['null_value']) {
                    $brand_name = $list['brand_name'];
                }
                if(!empty($list['brand_id'])){
                    $option = $option . "<option value='".$brand_id."'". ($brand_count == 1 ? 'selected' : '') . " >".$obj->encode_decode('decrypt', $brand_name)."</option>";
                }
            }

        }

        echo $option;
    }


    if(isset($_REQUEST['GetBrandProduct'])) {
        $brand_id = $_REQUEST['GetBrandProduct'];
        $product_id = $product_name = $option = "<option value=''>Select Product</option>"; 
        $product_list = $obj->getProductForBrand($brand_id);
        $product_count = count($product_list);
        if(!empty($product_list)) {
            foreach($product_list as $list) {
                if(!empty($list['product_id']) && $list['product_id'] != $GLOBALS['null_value']) {
                    $product_id = $list['product_id'];
                }
                if(!empty($list['product_name']) && $list['product_name'] != $GLOBALS['null_value']) {
                    $product_name = $list['product_name'];
                }
                $current_stock = $obj->getProductLimit('','', $brand_id, $product_id,'','');
                if(!empty($current_stock) && $current_stock > 0) {
                    $option = $option . "<option value='".$product_id."'". ($product_count == 1 ? 'selected' : '') . " >".$obj->encode_decode('decrypt', $product_name)."</option>";
                }
            }

        }

        echo $option;
    }

    if(isset($_REQUEST['showbagcount'])){
        $product_id = $_REQUEST['product_id'];
        $quantity = $_REQUEST['quantity'];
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
                echo $bagcount;
                echo "$$$";
                echo $packing_material;
                echo "$$$";
                ?>
                <b>
                <?php
                echo $obj->encode_decode('decrypt', $bag_name);
                ?></b>
                    <div class="d-flex mt-2">
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="hidden" name="bag_type[]" class="form-control shadow-none" value="W">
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
                                <input type="text" id="" name="bag_number[]" value="" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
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

                <?php
                for($i = 0; $i < $bags['packing_count']; $i++){
                    ?>   
         <script type="text/javascript">                
            jQuery(document).ready(function(){
                jQuery('select').select2();
            });
        </script>                                   
                <?php
                    }

            }
        }
    }

    if(isset($_REQUEST['invoice_product_row_index'])) {
        $product_row_index = $_REQUEST['invoice_product_row_index'];
        $unit_id = $_REQUEST['selected_unit'];
        $quantity = $_REQUEST['selected_quantity'];
        $product_id = $_REQUEST['selected_product'];
        $godown_id = $_REQUEST['selected_godown'];
        $brand_id = $_REQUEST['selected_brand'];
        $amount = $_REQUEST['selected_amount'];
        $rate = $_REQUEST['selected_rate'];
        $price = $_REQUEST['selected_price'];
        $tax_type = $_REQUEST['tax_type'];
        $godown_type = $_REQUEST['godown_type']; 
        $selected_bags = $_REQUEST['selected_bags'];
        ?>
        <tr class="product_row" id="product_row<?php echo $product_row_index; ?>">
            <td class="sno text-center px-2 py-2"><?php echo $product_row_index; ?></td>

            <td class="text-center px-2 py-2 <?php if($godown_type == '1') { echo 'd-none'; } ?>">
                <?php
                $godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'],'godown_id',$godown_id,'godown_name');
                echo  $obj->encode_decode('decrypt', $godown_name);
                ?>
                <input type="hidden" name="godown_id[]" id="godown_id_<?php echo $product_row_index;?>" value="<?php echo $godown_id; ?>">
                <input type="hidden" name="godown_name[]" id="godown_name_<?php echo $product_row_index;?>" value="<?php echo $godown_name; ?>">
            </td>

            <td class="text-center px-2 py-2">
                <?php
                $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'],'brand_id',$brand_id,'brand_name');
                echo  $obj->encode_decode('decrypt', $brand_name);
                ?>
                <input type="hidden" name="brand_id[]" id="brand_id_<?php echo $product_row_index;?>" value="<?php echo $brand_id; ?>">
                <input type="hidden" name="brand_name[]" id="brand_name_<?php echo $product_row_index;?>" value="<?php echo $brand_name; ?>">
            </td>

            <td class="text-center px-2 py-2">
                <?php
                $product_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'product_name');
                echo  $obj->encode_decode('decrypt', $product_name);
                ?>
                <input type="hidden" name="product_id[]" id="product_id_<?php echo $product_row_index;?>" value="<?php echo $product_id; ?>">
                <input type="hidden" name="product_name[]" id="product_name_<?php echo $product_row_index;?>" value="<?php echo $product_name; ?>">
            </td>

            <td class="text-center px-2 py-2">
                <?php
                $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$unit_id,'unit_name');
                echo  $obj->encode_decode('decrypt', $unit_name);
                ?>
                <input type="hidden" name="unit_id[]" id="unit_id_<?php echo $product_row_index;?>" value="<?php echo $unit_id; ?>">
                <input type="hidden" name="unit_name[]" id="unit_name_<?php echo $product_row_index;?>" value="<?php echo $unit_name; ?>">
            </td>

            <td class="text-center px-2 py-2">
                <input type="text" name="quantity[]" id="quantity_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php echo $quantity; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');" onfocus="Javascript:KeyboardControls(this,'number',5,'');" readonly>
                <?php
                    $bag_weight = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$selected_bags,'bag_weight');
                    $bag_number = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$selected_bags,'bag_number');
                ?>
                <div id="bag_row_<?php echo $product_id ?>_<?php echo $brand_id ?>">
                    <div class="d-flex">
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="text" id="" name="bag_number[]" value="<?php echo $bag_number ?>" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
                                <label style="font-size:11px">Bag Number</label>
                            </div>
                        </div> 
                        <div class="form-group">
                            <div class="form-label-group in-border">
                                <input type="hidden" name="<?php echo $product_id ?>_<?php echo $brand_id ?>_count[]">
                                <input type="text" id="" name="bag_weight[]" value="<?php echo $bag_weight ?>" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="" readonly>
                                <label style="font-size:11px">Bag Weight</label>
                            </div>
                        </div>
                    </div>                                        

                </div>                    

            </td>

            <td class="text-center px-2 py-2">
                <input type="text" name="rate[]" id="rate_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php echo $rate; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');" onfocus="Javascript:KeyboardControls(this,'number',5,'');"><br>
                <span class="text-success final_rate_span_<?php echo $product_row_index;?>"></span>

            </td>

            <td class="text-end px-2 py-2 tax_type_row <?php if(empty($tax_type) || $tax_type == '1') { echo 'd-none'; } ?>">
                <div class="form-group">
                    <div class="form-label-group in-border">
                        <select class="select2 select2-danger" id="tax_<?php echo $product_row_index;?>" data-dropdown-css-class="select2-danger" name="product_tax[]" style="width: 100%;" onchange="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');">
                            <option value="">Select Tax</option>
                            <option value="5%">5%</option>
                            <option value="12%">12%</option>
                            <option value="18%">18%</option>
                            <option value="28%">28%</option>
                        </select>
                        <label>Tax<span class="text-danger">*</span></label>
                    </div>
                </div>
            </td>

            <td class="text-end px-2 py-2 amount_<?php echo $product_row_index;?>">
                <?php 
                // echo number_format($amount, 2); 
                ?>
            </td>
            
            <td class="text-center px-2 py-2">
                <input type="hidden" name="price[]" id="price_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php echo $price; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');" onfocus="Javascript:KeyboardControls(this,'number',8,'');">
                <input type="hidden" name="amount[]" id="amount_<?php echo $product_row_index;?>" class="form-control shadow-none" value="<?php echo $amount; ?>" onkeyup="Javascript:CalcProductRowAmount('<?php echo $product_row_index; ?>');" onfocus="Javascript:KeyboardControls(this,'number',8,'');">
                <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('product', '<?php echo $product_row_index; ?>');">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>
        <script>
            if(jQuery('#product_row<?php echo $product_row_index; ?>').length > 0) {
                jQuery('#tax_<?php echo $product_row_index;?>').select2();
            }
        </script>
        <?php 
    }
    if(isset($_REQUEST['GetBagWeightProduct'])){
        if(!empty($_REQUEST['GetBagWeightProduct']) && $_REQUEST['GetBagWeightProduct'] != 'null'){
            $bag_weight = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$_REQUEST['GetBagWeightProduct'],'bag_weight');
            $bag_number = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$_REQUEST['GetBagWeightProduct'],'bag_number');
            $godown_id = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$_REQUEST['GetBagWeightProduct'],'godown_id');
            $product_id = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$_REQUEST['GetBagWeightProduct'],'product_id');
            $brand_id = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$_REQUEST['GetBagWeightProduct'],'brand_id');
            $reel_id = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$_REQUEST['GetBagWeightProduct'],'reel_id');
            $gsm_id = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$_REQUEST['GetBagWeightProduct'],'gsm_id');
            $unit_id = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$_REQUEST['GetBagWeightProduct'],'unit_id');
            $current_inward_stock = 0;
            $current_outward_stock = 0;
            $current_stock = 0;
            $current_inward_stock = $obj->getInwardQtyInvoice('',$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,'',$brand_id,'','2',$bag_number);
            $current_outward_stock = $obj->getOutwardQtyInvoice('',$godown_id,$product_id,$unit_id,$gsm_id,$reel_id,'',$brand_id,'','2',$bag_number);                                                                                                                                            
            $current_stock = $current_inward_stock - $current_outward_stock;
            echo $current_stock; 
        }
    }
    if(isset($_REQUEST['selectedbags'])){
        if(!empty($_REQUEST['selectedbags'])){
            $selected_bags = $_REQUEST['selectedbags'];
            $product_id = $_REQUEST['product_id'];
            $brand_id = $_REQUEST['brand_id'];
            $bag_weight = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$selected_bags,'bag_weight');
            $bag_number = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$selected_bags,'bag_number');            
        }
        ?>
            <div class="d-flex">
                <div class="form-group">
                    <div class="form-label-group in-border">
                        <input type="text" id="" name="bag_number[]" value="<?php echo $bag_number ?>" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="">
                        <label style="font-size:11px">Bag Number</label>
                    </div>
                </div> 
                <div class="form-group">
                    <div class="form-label-group in-border">
                        <input type="hidden" name="<?php echo $product_id ?>_<?php echo $brand_id ?>_count[]">
                        <input type="text" id="" name="bag_weight[]" value="<?php echo $bag_weight ?>" class="form-control shadow-none" style="width:90px; margin-right:10px;" onfocus="Javascript:KeyboardControls(this,'number',15,'');" required="" readonly>
                        <label style="font-size:11px">Bag Weight</label>
                    </div>
                </div>
            </div>                                        
        <?php
    }