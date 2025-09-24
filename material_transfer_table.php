<?php
	include("include_files.php");

    if(isset($_REQUEST['from_godown_id'])){
		$from_godown_id = "";
		$from_godown_id = $_REQUEST['from_godown_id'];

		$godown_list = array();
        $select_query = "";
        $select_query ="SELECT * FROM ".$GLOBALS['godown_table']." WHERE godown_id !='".$from_godown_id."' AND deleted ='0'  ";
        $godown_list = $obj->getQueryRecords($GLOBALS['godown_table'],$select_query);
       
		if(!empty($godown_list)){ 
            ?>
			<option value="">Select</option>
			<?php
            $count = count($godown_list);
			foreach($godown_list as $data){
				if($data['godown_id'] != $from_godown_id){
					$godown_id = ""; $godown_name = "";
					if(!empty($data['godown_id'])){
						$godown_id = $data['godown_id'];
					}
					if(!empty($data['godown_name'])){
						$godown_name = $data['godown_name'];
					}
                    ?>

					<option value="<?php if(!empty($data['godown_id'])) { echo $data['godown_id']; } ?>" <?php if($count == '1'){ ?>selected<?php } ?>>
						<?php
							if(!empty($data['godown_name'])) {
								$data['godown_name'] = $obj->encode_decode('decrypt', $data['godown_name']);
								echo $data['godown_name'];
							}
						?>
					</option>

				<?php }
				
			} ?>
			<?php 
		}
	}      
    if(isset($_REQUEST['product_row_index'])) {
        $product_row_index = $_REQUEST['product_row_index'];
        $product_id = $_REQUEST['selected_product_id'];
        $unit_id = $_REQUEST['selected_unit_id'];
        $quantity = $_REQUEST['selected_quantity'];
        $stock_action = $_REQUEST['selected_stock_action'];
        $godown_id = $_REQUEST['selected_godown_id'];
        $product_type = $_REQUEST['product_types'];
        $material_type = $_REQUEST['material_types'];
        $brand_id  = $_REQUEST['brand_ids'];
        $selected_reel_number = $_REQUEST['selected_reel_number'];
        $gsm_id = $_REQUEST['gsm_id'];
        $reel_id = $_REQUEST['reel_id'];
        $bag_stock_id = $_REQUEST['bag_stock_id'];
        ?>
        <tr class="product_row" id="product_row<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>">
            <td class="text-center px-2 py-3 sno"><?php if(!empty($product_row_index)) { echo $product_row_index; } ?></td>
            <?php
                if($product_type == "2"){
                    ?>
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
             <?php } ?>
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
                <input type="hidden" name="product_id[]" value="<?php if(!empty($product_id)) { echo $product_id; } ?>">
            </td>
            <?php
                if($product_type == "1"){
                    if($material_type == "1"){
                        ?>
                            <td>
                                <?php
                                    if(!empty($selected_reel_number)) {
                                        $reel_value = "";
                                        $reel_value = $obj->getTableColumnValue($GLOBALS['stock_table'], 'id', $selected_reel_number, 'reel_no');
                                        if(!empty($reel_value) && $reel_value != $GLOBALS['null_value']) {
                                            echo $reel_value;
                                        }
                                    }
                                ?>
                                <input type="hidden" name="reel_number[]" value="<?php if(!empty($reel_value)) { echo $reel_value; } ?>">
                                <input type="hidden" name="reel_number_stock_id[]" value="<?php if(!empty($selected_reel_number)) { echo $selected_reel_number; } ?>">                                                                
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
                        <?php
                    }
                }
            ?>
            <td>
                <?php
                    if(!empty($unit_id)) {
                        $unit_name = "";
                        $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $unit_id, 'unit_name');
                        if(!empty($unit_name) && $unit_name != $GLOBALS['null_value']) {
                            echo $obj->encode_decode('decrypt', $unit_name);
                        }
                    }
                ?>
                <input type="hidden" name="unit_id[]" value="<?php if(!empty($unit_id)) { echo $unit_id; } ?>">
            </td>
            <?php
                if($product_type == "2"){
                    ?>
                    <td>
                        <?php
                            $bag_number = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$bag_stock_id,'bag_number');
                        ?>
                        <?php
                            if(!empty($bag_number)) {
                                echo $bag_number;
                            }
                        ?>
                        <input type="hidden" name="bag_number[]" value="<?php if(!empty($bag_number)) { echo $bag_number; } ?>">
                    </td>                                
            <?php } ?>
            <td>
                <input type="text" name="quantity[]" class="form-control shadow-none" value="<?php if(!empty($quantity)) { echo $quantity; }else{ echo "0"; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);" <?php if($product_type == "2"){ ?>readonly<?php } ?> style="width: 100px;">
            </td>
            <td>
                <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
            </td>
        </tr>
        <?php
    }
    if(isset($_REQUEST['getstockbrand'])){
        if(!empty($_REQUEST['finished_product_id'])){
            $product_type = $_REQUEST['finished_product_id'];
            $from_godown_id = $_REQUEST['finished_godown_id'];
            $brand_list = array();
            $brand_list = $obj->getGodownBrands($product_type,$from_godown_id);
            ?>
                <option value="">Select Brand</option>            
            <?php  
            foreach($brand_list as $list)
            {
                ?>
                  <option value="<?php if(!empty($list['brand_id'])){ echo $list['brand_id']; }?>">
                    <?php
                     $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'], 'brand_id', $list['brand_id'], 'brand_name');
                    ?>
                    <?php if(!empty($brand_name)){ echo $obj->encode_decode("decrypt",$brand_name); }?></option>
                <?php   
            }
        }        
    }
    if(isset($_REQUEST['showbrand_products'])){
        if(!empty($_REQUEST['brand_id'])){
            $brand_id = $_REQUEST['brand_id'];
            $godown_id = $_REQUEST['godown_id'];
            $product_type = $_REQUEST['product_type'];
            $product_list = array();
            $product_list = $obj->getGodownBrandProducts($brand_id,$godown_id,$product_type);    
            ?>
                <option value="">Select Product</option>            
            <?php  
            foreach($product_list as $list)
            {
                ?>
                  <option value="<?php if(!empty($list['product_id'])){ echo $list['product_id']; }?>">
                    <?php
                     $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $list['product_id'], 'product_name');
                    ?>
                    <?php if(!empty($product_name)){ echo $obj->encode_decode("decrypt",$product_name); }?></option>

                <?php   
            }
        }
    }
    if(isset($_REQUEST['showproduct_id'])){
        if(!empty($_REQUEST['product_id'])){
            $product_id = $_REQUEST['product_id'];
            $unit_id =$obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'unit_id');
            $unit_name =$obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'unit_name');
            ?>
                  <option value="<?php if(!empty($unit_id)){ echo $unit_id; }?>"><?php if(!empty($unit_name)){ echo $obj->encode_decode("decrypt",$unit_name); }?></option>
            <?php   
        }        
    }
    if(isset($_REQUEST['raw_material_type'])){
        if(!empty($_REQUEST['raw_material_type'])){
            $raw_material_type = $_REQUEST['raw_material_type'];
            $godown_id = $_REQUEST['godown_id'];
            $product_type = $_REQUEST['product_type'];            
            $product_list = array();
            $product_list = $obj->getRawMaterialProducts($raw_material_type,$godown_id,$product_type);    
            ?>
                <option value="">Select Product</option>            
            <?php  
            foreach($product_list as $list)
            {
                ?>
                  <option value="<?php if(!empty($list['product_id'])){ echo $list['product_id']; }?>">
                    <?php
                     $product_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $list['product_id'], 'product_name');
                    ?>
                    <?php if(!empty($product_name)){ echo $obj->encode_decode("decrypt",$product_name); }?></option>
                <?php   
            }
        }     
    }        
    if(isset($_REQUEST['getreelnumber'])){
        if(!empty($_REQUEST['getreelnumber'])){
            $getreelnumber = $_REQUEST['getreelnumber'];
            $raw_material_type = $_REQUEST['raw_material_types'];
            $godown_id = $_REQUEST['godown_id'];
            $product_type = $_REQUEST['product_type'];            
            $product_list = array();
            $product_list = $obj->getReelDetails($godown_id,$product_type,$raw_material_type,$getreelnumber,'material_transfer');    
            ?>
                <option value="">Select Reel Number</option>            
            <?php  
            foreach($product_list as $list)
            {
                ?>
                <option value="<?php if(!empty($list['id'])){ echo $list['id']; }?>"><?php if(!empty($list['reel_no'])){ echo $list['reel_no']; }?></option>
                <?php   
            }
        }                
    }           
?>