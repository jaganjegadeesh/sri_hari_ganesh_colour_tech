<?php
	include("include_files.php");

    if(isset($_REQUEST['brand_id'])){
        if(!empty($_REQUEST['brand_id'])){
            $brand_id = $_REQUEST['brand_id'];
            $product_list = array();
            $product_list = $obj->getTableRecords($GLOBALS['product_table'],'brand_id',$brand_id,'');    
            ?>
                <option value="">Select Product</option>            
            <?php  
            foreach($product_list as $list)
            {
                ?>
                  <option value="<?php if(!empty($list['product_id'])){ echo $list['product_id']; }?>" data-unit="<?php if(!empty($list['unit_name'])){ echo $obj->encode_decode('decrypt',$list['unit_name']); }?>"><?php if(!empty($list['product_name'])){ echo $obj->encode_decode("decrypt",$list['product_name']); }?></option>
                <?php   
            }
        }
    }

    if(isset($_REQUEST['product_id'])){
        if(!empty($_REQUEST['product_id'])){
            $product_id = $_REQUEST['product_id'];
            $unit_id =$obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'unit_id');
            $unit_name =$obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'unit_name');
            ?>
                  <option value="<?php if(!empty($unit_id)){ echo $unit_id; }?>"><?php if(!empty($unit_name)){ echo $obj->encode_decode("decrypt",$unit_name); }?></option>
            <?php   
        }        
    }
    if(isset($_REQUEST['product_type'])){
        if(!empty($_REQUEST['product_type'])){
            $product_type = $_REQUEST['product_type'];
            $brand_list = array();
            $brand_list = $obj->getTableRecords($GLOBALS['brand_table'],'','','');    
            ?>
                <option value="">Select Brand</option>            
            <?php  
            foreach($brand_list as $list)
            {
                ?>
                  <option value="<?php if(!empty($list['brand_id'])){ echo $list['brand_id']; }?>"><?php if(!empty($list['brand_name'])){ echo $obj->encode_decode("decrypt",$list['brand_name']); }?></option>
                <?php   
            }
        }        
    }
    if(isset($_REQUEST['raw_material_type'])){
        if(!empty($_REQUEST['raw_material_type'])){
            $raw_material_type = $_REQUEST['raw_material_type'];
            $product_list = array();
            $product_list = $obj->getTableRecords($GLOBALS['product_table'],'material_type',$raw_material_type,'');    
            ?>
                <option value="">Select Product</option>            
            <?php  
            foreach($product_list as $list)
            {
                ?>
                  <option value="<?php if(!empty($list['product_id'])){ echo $list['product_id']; }?>"><?php if(!empty($list['product_name'])){ echo $obj->encode_decode("decrypt",$list['product_name']); }?></option>
                <?php   
            }
        }        
    }
    if(isset($_REQUEST['getreelnumber'])){
        if(!empty($_REQUEST['getreelnumber'])){
            $getreelnumber = $_REQUEST['getreelnumber'];
            $product_list = array();
            $product_list = $obj->getReelDetails('','','',$getreelnumber,'stock_adjustment');    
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
    if(isset($_REQUEST['getreelnodetails'])){
        if(!empty($_REQUEST['getreelnodetails'])){
            $stock_id = $_REQUEST['getreelnodetails'];
            $gsm_id =$obj->getTableColumnValue($GLOBALS['stock_table'],'id',$stock_id,'gsm_id');
            $gsm_name =$obj->getTableColumnValue($GLOBALS['gsm_table'],'gsm_id',$gsm_id,'gsm_name');
            ?>
                  <option value="<?php if(!empty($gsm_id)){ echo $gsm_id; }?>"><?php if(!empty($gsm_name)){ echo $obj->encode_decode("decrypt",$gsm_name); }?></option>
                    $$$
            <?php   
            $reel_id =$obj->getTableColumnValue($GLOBALS['stock_table'],'id',$stock_id,'reel_id');
            $reel_name =$obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$reel_id,'reel_name');            
            ?>
                  <option value="<?php if(!empty($reel_id)){ echo $reel_id; }?>"><?php if(!empty($reel_name)){ echo $obj->encode_decode("decrypt",$reel_name); }?></option>
                  $$$
            <?php
            $unit_id =$obj->getTableColumnValue($GLOBALS['stock_table'],'id',$stock_id,'unit_id');
            $unit_name =$obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$unit_id,'unit_name');            
            ?>
                  <option value="<?php if(!empty($unit_id)){ echo $unit_id; }?>"><?php if(!empty($unit_name)){ echo $obj->encode_decode("decrypt",$unit_name); }?></option>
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
                <input type="hidden" name="godown_id[]" value="<?php if(!empty($godown_id)) { echo $godown_id; } ?>">                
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
                <input type="text" name="quantity[]" class="form-control shadow-none" value="<?php if(!empty($quantity)) { echo $quantity; }else{ echo "0"; } ?>" onfocus="Javascript:KeyboardControls(this,'number',8,'');" onkeyup="Javascript:ProductRowCheck(this);" style="width: 100px;">
            </td>
            <td>
                <?php
                    if(!empty($stock_action)) { 
                        if($stock_action == '1') {
                            echo 'Plus';
                        }
                        else if($stock_action == '2') {
                            echo 'Minus';
                        }
                    } 
                ?>
                <input type="hidden" name="stock_action[]" class="form-control shadow-none" value="<?php if(!empty($stock_action)) { echo $stock_action; } ?>">
            </td>
            <td>
                <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
            </td>
        </tr>
        <?php
    }    

    if(isset($_REQUEST['getproductdetails'])){
        if(!empty($_REQUEST['getproductdetails'])){
            $product_id = $_REQUEST['getproductdetails'];
            $gsm_id =$obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'gsm_id');
            $gsm_name =$obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'gsm_name');
            ?>
                  <option value="<?php if(!empty($gsm_id)){ echo $gsm_id; }?>"><?php if(!empty($gsm_name)){ echo $obj->encode_decode("decrypt",$gsm_name); }?></option>
                    $$$
            <?php   
            $reel_id =$obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'reel_id');
            $reel_name =$obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'reel_name');
            ?>
                  <option value="<?php if(!empty($reel_id)){ echo $reel_id; }?>"><?php if(!empty($reel_name)){ echo $obj->encode_decode("decrypt",$reel_name); }?></option>
            <?php
        }

    }
    if(isset($_REQUEST['getStock'])){
        $product_id = "";
        $product_id = $_REQUEST['getStock'];
    
        $godown_id = ""; $where = "";
        $godown_id = $_REQUEST['godown_id_stock'];
    
        $brand_id = "";
        $brand_id = $_REQUEST['brand_id_stock'];
    
        $product_type = "";
        $product_type = $_REQUEST['product_type_stock'];

        $material_type = "";
        $material_type = $_REQUEST['material_type_stock'];

        $reel_number = "";
        $reel_number = $_REQUEST['reel_number_stock'];

        $gsm_id = "";
        $gsm_id = $_REQUEST['gsm_id_stock'];

        $reel_id = "";
        $reel_id = $_REQUEST['reel_id_stock'];

        $selected_unit_id = "";
        $selected_unit_id = $_REQUEST['unit_id'];

        if(!empty($product_type))
        {
            $where .= "s.product_type = '".$product_type."' AND ";
        }
        
        if(!empty($material_type))
        {
            $where .= "s.material_type = '".$material_type."' AND ";
        }
        if(!empty($product_id))
        {
            $where .= "s.product_id = '".$product_id."' AND ";
        }

        if(!empty($godown_id))
        {
            $where .= "s.godown_id = '".$godown_id."' AND ";
        }


        if($product_type == "1"){
            if($material_type == "1"){
                if(!empty($reel_number))
                {
                    $getreel = $obj->getTableColumnValue($GLOBALS['stock_table'],'id',$reel_number,'reel_no');
                    $where .= "s.reel_no = '".$getreel."' AND ";
                }        
                if(!empty($gsm_id))
                {
                    $where .= "s.gsm_id = '".$gsm_id."' AND ";
                }        
                if(!empty($reel_id))
                {
                    $where .= "s.reel_id = '".$reel_id."' AND ";
                }        
            }else{
                // if(!empty($selected_unit_id))
                // {
                //     $where .= "unit_id = '".$selected_unit_id."' AND ";
                // }                                
            }
        }else{
            if(!empty($brand_id))
            {
                $where .= "s.brand_id = '".$brand_id."' AND ";
            }
            // if(!empty($selected_unit_id))
            // {
            //     $where .= "unit_id = '".$selected_unit_id."' AND ";
            // }                                            
        }
    
        $unit_id =$obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'unit_id');

        $select_query = "";
        $select_query = "
            SELECT 
                SUM(
                    CASE 
                        WHEN s.stock_type = 'Grinding' AND s.stock_action = 'Plus' 
                        THEN s.inward_unit / p.sub_unit_contains
                        ELSE s.inward_unit
                    END
                ) AS inward_unit,
                SUM(
                    CASE 
                        WHEN s.stock_type = 'Rolling & Cutting' AND s.stock_action = 'Minus' 
                        THEN s.outward_unit / p.sub_unit_contains
                        ELSE s.outward_unit
                    END
                ) AS outward_unit,
                s.unit_id                 
            FROM ".$GLOBALS['stock_table']." s
            LEFT JOIN ".$GLOBALS['product_table']." p 
                ON s.product_id = p.product_id
            WHERE ".$where." s.deleted = '0'
        ";        
        // $select_query = "SELECT sum(inward_unit) as inward, sum(outward_unit) as outward, unit_id from ".$GLOBALS['stock_table']." where ".$where." deleted='0' ";
        $unit_id = "";
        // $unit_id = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'unit_id');

        $stock_list = $obj->getQueryRecords($GLOBALS['stock_table'], $select_query);
        $current_stock = 0;
        foreach($stock_list as $stock){
            $current_stock += $stock['inward_unit'] - $stock['outward_unit'];
            $unit_id = $stock['unit_id'];
        }
    
        $unit_name = "";
        $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $unit_id, 'unit_name');
        if(!empty($unit_name)){
            $unit_name = $obj->encode_decode('decrypt', $unit_name);
        }

        echo "Current Stock : ".$current_stock.' '.$unit_name;
    }
?>