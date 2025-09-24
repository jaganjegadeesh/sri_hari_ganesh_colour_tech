<?php
	include("include_files.php");
    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['rolling_cutting_module'];
            include("permission_check.php");
        }
    }
	if(isset($_REQUEST['show_rolling_cutting_id'])) {
        $show_rolling_cutting_id = "";
        $show_rolling_cutting_id = $_REQUEST['show_rolling_cutting_id'];
        $reel_number = "";
        if(!empty($show_rolling_cutting_id)){
            $rolling_cutting_list = array();
            $rolling_cutting_list = $obj->getTableRecords($GLOBALS['rolling_cutting_table'], 'rolling_cutting_id', $show_rolling_cutting_id);
            $product_count = 0; $entry_date = ""; $gsm_id = array();$reel_size_id = array(); $reel_number = array(); $reel_no = array(); $parent_reel = array(); $reel_weight = array();

            foreach($rolling_cutting_list as $glist){
                if(!empty($glist['entry_date'])){
                    $entry_date = date('Y-m-d', strtotime($glist['entry_date']));
                }
                if(!empty($glist['reel_number'])){
                    $reel_number = explode(",", $glist['reel_number']);
                    $reel_number = array_reverse($reel_number);
                    $product_count = count($reel_number);
                }
                if(!empty($glist['reel_no'])){
                    $reel_no = explode(",", $glist['reel_no']);
                    $reel_no = array_reverse($reel_no);
                }
                if(!empty($glist['parent_reel'])){
                    $parent_reel = explode(",", $glist['parent_reel']);
                    $parent_reel = array_reverse($parent_reel);
                }
                if(!empty($glist['reel_weight'])){
                    $reel_weight = explode(",", $glist['reel_weight']);
                    $reel_weight = array_reverse($reel_weight);
                }
                if(!empty($glist['reel_size_id'])){
                    $reel_size_id = explode(",", $glist['reel_size_id']);
                    $reel_size_id = array_reverse($reel_size_id);
                }
                if(!empty($glist['gsm_id'])){
                    $gsm_id = explode(",", $glist['gsm_id']);
                    $gsm_id = array_reverse($gsm_id);
                }
            }
        }
        $reel_list = array();
        $reel_list = $obj->getProductionReelList('');
        $current_date = date('Y-m-d');

        if(empty($entry_date)){
            $entry_date = $current_date;
        }
        
        ?>
        <form class="poppins pd-20 redirection_form" name="rolling_cutting_form" method="POST">
			<div class="card-header">
				<div class="row p-2">
					<div class="col-lg-8 col-md-8 col-8 align-self-center">
						<div class="h5">Add Cutting</div>
					</div>
					<div class="col-lg-4 col-md-4 col-4">
						<button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('rolling_cutting.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> &ensp; Back </button>
					</div>
				</div>
			</div>
            <div class="row justify-content-center p-3">
                <input type="hidden" name="edit_id" value="<?php if(!empty($show_rolling_cutting_id)) { echo $show_rolling_cutting_id; } ?>">
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="date" id="entry_date" name="entry_date" class="form-control shadow-none" placeholder="" max="<?php if(!empty($current_date)) { echo $current_date; } ?>" value="<?php if(!empty($entry_date)) { echo $entry_date; } ?>" required>
                            <label>Date</label>
                        </div>
                    </div>
                </div>
            </div>    
            <div class="row justify-content-center p-2"> 
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" id="selected_prod_reel_number" name="selected_prod_reel_number" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange='getReelDtls(this);getStock();'>
                                <option value="">Select</option>
                                <?php 
                                    if(!empty($reel_list)){
                                        foreach($reel_list as $rlist){
                                            ?>
                                            <option value="<?php if(!empty($rlist['reel_number'])){ echo $rlist['reel_number']; } ?>" data-product-id="<?php if(!empty($rlist['product_id'])){ echo $rlist['product_id']; } ?>" data-gsm-id="<?php if(!empty($rlist['gsm_id'])){ echo $rlist['gsm_id']; } ?>" data-reel-id="<?php if(!empty($rlist['reel_id'])){ echo $rlist['reel_id']; } ?>" data-reel-weight="<?php if(!empty($rlist['reel_weight'])){ echo $rlist['reel_weight']; } ?>" data-reelno="<?php if(!empty($rlist['reel_no'])){ echo $rlist['reel_no']; } ?>" <?php if($reel_number == $rlist['reel_number']){ echo "selected"; } ?> data-unit-id="<?php if(!empty($rlist['unit_id'])){ echo $rlist['unit_id']; } ?>"><?php if(!empty($rlist['reel_no'])){ echo $rlist['reel_no']; } ?></option>
                                            <?php
                                        }
                                    } 
                                ?>
                            </select>
                            <label>Select Reel Number</label>
                        </div>
                    </div>    
                    <span id='span_stock' style='color:red;font-size:11px;' class='d-none fw-bold'></span>       
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger div_gsm" name='selected_gsm_id' data-dropdown-css-class="select2-danger" style="width: 100%;">
                                <option value="">Select GSM</option>
                            </select>
                            <label>Select GSM</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger div_reel_size" name='selected_reel_size_id' data-dropdown-css-class="select2-danger" style="width: 100%;">
                                <option value="">Select Reel Size</option>
                            </select>
                            <label>Select Reel Size</label>
                        </div>
                    </div>    
                </div>
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="reel_weight" onfocus="Javascript:KeyboardControls(this,'number',5,'');"  name="selected_reel_weight" class="form-control shadow-none" placeholder="" required>
                            <label>Reel Weight</label>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="current_reel_weight" id="current_reel_weight">
                <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1" <?php if (!empty($show_grinding_id) && empty($reel_list)) { echo "style='pointer-events: none;'"; } ?>>
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select name="unit_name" id="unit_name">
                                <option value=""><?php if(!empty($unit_name)) { echo $unit_name; } else { echo "Select"; } ?></option>
                            </select>
                            <label>Unit</label>
                        </div>
                        <input type="hidden" name="unit_name" class="unit_name">
                    </div>
                </div>
                <div class="col-lg-1 col-md-2 col-6 px-lg-1  py-2">
                    <button class="btn btn-danger py-2" style="font-size:12px; width:100%;" type="button" onclick="Javascript:AddDetails();">  Add </button>
                </div>
                <div class="col-lg-8">
                    <div class="table-responsive text-center">
                        <input type="hidden" name="product_count" value="<?php if(!empty($product_count)) { echo $product_count; } else { echo '0'; } ?>">
                        <table class="table nowrap cursor smallfnt w-100 table-bordered rolling_cutting_table">
                            <thead class="bg-dark smallfnt">
                                <tr style="white-space:pre;">
                                    <th>#</th>
                                    <th>Parent Reel</th>
                                    <th>Reel Number</th>
                                    <th>GSM</th>
                                    <th>Reel Size</th>
                                    <th>Reel Weight</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($reel_number)){
                                    for($i = 0; $i < count($reel_number); $i++){
                                        $product_list = $obj->GetReelProduct($reel_no[$i]);
                                        $product_list = explode("$$$", $product_list);
                                        $unit_id = $product_list[2];
                                        $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$unit_id, 'unit_name');
                                        $unit_name = $obj->encode_decode('decrypt',$unit_name);
                                        ?>
                                        <tr class="product_row" id="product_row<?php if(!empty($product_count)) { echo $product_count; } ?>">
                                            <th class="text-center px-2 py-2 sno"><?php if(!empty($product_count)) { echo $product_count; } ?></th>
                                            <th class="text-center px-2 py-2 reel_number">
                                                <?php
                                                    if(!empty($parent_reel[$i])) {
                                                        echo $parent_reel[$i];
                                                    }
                                                ?>   
                                                <input type='hidden' name='parent_reel[]' value='<?php echo $parent_reel[$i]; ?>'>
                                            </th>  
                                            <th class="text-center px-2 py-2 reel_number">
                                                <?php
                                                    if(!empty($reel_no[$i])) {
                                                        echo $reel_no[$i];
                                                    }
                                                ?>   
                                                <input type='hidden' name='reel_number[]' value='<?php echo $reel_number[$i]; ?>'>
                                                <input type='hidden' name='reel_no[]' value='<?php echo $reel_no[$i]; ?>'>
                                            </th>  
                                            <th class="text-center px-2 py-2 gsm_id">
                                                <?php
                                                    if(!empty($gsm_id[$i])) {
                                                        $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm_id[$i], 'gsm_name');
                                                        if(!empty($gsm_name)){
                                                            $gsm_name = $obj->encode_decode('decrypt', $gsm_name);
                                                            echo $gsm_name;
                                                        }
                                                    }
                                                ?>   
                                                <input type='hidden' name='gsm_id[]' value='<?php echo $gsm_id[$i]; ?>'>
                                            </th>
                                            <th class="text-center px-2 py-2 reel_size_id">
                                                <?php
                                                    if(!empty($reel_size_id[$i])) {
                                                        $reel_size_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel_size_id[$i], 'reel_name');
                                                        if(!empty($reel_size_name)){
                                                            $reel_size_name = $obj->encode_decode('decrypt', $reel_size_name);
                                                            echo $reel_size_name;
                                                        }
                                                    }
                                                ?>   
                                                <input type='hidden' name='reel_size_id[]' value='<?php echo $reel_size_id[$i]; ?>'>
                                            </th>  
                                            <th class="text-center px-2 py-2 reel_weight d-flex">
  
                                                <input type='text' name='reel_weight[]' class="form-control shadow-none w-80" onfocus="Javascript:KeyboardControls(this,'number',7,'1');" onkeyup="Javascript:CalculateTotalWeight();" value='<?php echo $reel_weight[$i]; ?>'> <?php if(!empty($unit_name)) { echo "&nbsp;&nbsp;".$unit_name; } ?>
                                            </th> 
                                            <th class="text-center px-2 py-2">
                                                <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if(!empty($product_count)) { echo $product_count; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
                                            </th>  
                                        </tr>
                                        <?php
                                        $product_count --;
                                    }
                                } ?>
                                <tr>
                                    <td class="text-end" colspan="5">Total</td>
                                    <td class="text-center"><span class="total_weight"></span>&nbsp;&nbsp;Kg</td>
                                    <td></td>
                                </tr>
                            </tbody> 
                        </table>
                    </div>
                </div>
                <div class="col-md-12 pt-3 text-center">
                    <button class="btn btn-danger" type="button" onClick="Javascript:SaveModalContent('rolling_cutting_form', 'rolling_cutting_changes.php', 'rolling_cutting.php');">
                        Submit
                    </button>
                </div>
            </div>
            <script src="include/select2/js/select2.min.js"></script>
            <script src="include/select2/js/select.js"></script>
            <script>
                <?php if(!empty($show_rolling_cutting_id)){
                    ?>
                    getReelDtls(document.getElementById("reel_number"));
                    <?php
                } ?>
                <?php if(!empty($show_rolling_cutting_id)){  ?>
                    CalculateTotalWeight();
                <?php } ?>
                
            </script>
        </form>
		<?php
    } 
    if(isset($_POST['edit_id'])){
        $edit_id = ""; $entry_date = ""; $reel_number = ""; $gsm_id = ""; $reel_size = ""; $reel_number = ''; $reel_weight = ''; $reel_numbers = array(); $reel_weights = array(); $gsm_ids = array(); $reel_sizes = array(); $gsm_names = array(); $reel_size_names = array(); $valid_rolling_cutting = ""; $result = ""; $form_name = "rolling_cutting_form"; $reel_weight = "";

        if(isset($_POST['edit_id'])){
            $edit_id = $_POST['edit_id'];
        }

        if(isset($_POST['entry_date'])){
            $entry_date = $_POST['entry_date'];
            $entry_date = trim($entry_date);
            $entry_date_error = $valid->valid_date($entry_date, 'Entry Date', '1');
            if(!empty($entry_date_error)) {
                if(!empty($valid_rolling_cutting)) {
                    $valid_rolling_cutting = $valid_rolling_cutting." ".$valid->error_display($form_name, 'entry_date', $entry_date_error, 'text');
                }
                else {
                    $valid_rolling_cutting = $valid->error_display($form_name, 'entry_date', $entry_date_error, 'text');
                }
            }
            $entry_date = date('Y-m-d', strtotime($entry_date));
        }

        if(isset($_POST['reel_number'])){
            $reel_numbers = $_POST['reel_number'];
        }
        if(isset($_POST['reel_no'])){
            $reel_nos = $_POST['reel_no'];
        }
        if(isset($_POST['parent_reel'])){
            $parent_reels = $_POST['parent_reel'];
        }
        if(isset($_POST['reel_weight'])){
            $reel_weights = $_POST['reel_weight'];
        }

        if(isset($_POST['gsm_id'])){
            $gsm_ids = $_POST['gsm_id'];
        }

        if(isset($_POST['reel_size_id'])){
            $reel_sizes = $_POST['reel_size_id'];
        }
        $stock_unique_ids = array(); 
        if(!empty($reel_numbers)){
            if(!empty($reel_weights)){
                for($i = 0; $i < count($reel_numbers); $i++){
                    if(empty($reel_numbers[$i])){
                        $product_error = "Select Reel Number at Row ".($i+1);
                    }
                    else if(empty($reel_weights[$i])){
                        $product_error = "Select Reel Weight at Row ".($i+1);
                    }
                    $reel_numbers_weight_check = $obj->ReelNoWeightCheck($reel_nos[$i],$reel_weights[$i],$edit_id);
                    
                    if(!empty($reel_numbers_weight_check)){
                        $product_error = "Reel No. - ".$reel_nos[$i]."'s Weight - goes negative. Please check the Reel No. and Weight.";
                    }

                    $gsm_names[$i] = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $gsm_ids[$i], 'gsm_name');

                    $reel_size_names[$i] = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $reel_sizes[$i], 'reel_name');
                    $stock_unique_ids[$i] = $obj->getStockUniqueID($edit_id,'', $reel_numbers[$i], '','','',$reel_nos[$i],'','1','1','');

                }
            }
            else {
                $product_error = "Enter Reel Weight";
            }
        }
        else {
            $product_error = "Select Reel Number";
        }
        // print_r($stock_unique_ids);

        if(empty($valid_rolling_cutting) && empty($product_error)){

            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) {
                $bill_company_id =$GLOBALS['bill_company_id'];
                $bill_company_details = "";
                if (!empty($bill_company_id)) {
                    $bill_company_details = $obj->BillCompanyDetails($bill_company_id, '');
                }

                if(!empty($reel_numbers)) {
                    $reel_numbers = array_reverse($reel_numbers);
                    $reel_numbers = implode(",", $reel_numbers);
                }else{
                    $reel_numbers = $GLOBALS['null_value'];
                }

                if(!empty($reel_nos)) {
                    $reel_nos = array_reverse($reel_nos);
                    $reel_nos = implode(",", $reel_nos);
                }else{
                    $reel_nos = $GLOBALS['null_value'];
                }

                if(!empty($parent_reels)) {
                    $parent_reels = array_reverse($parent_reels);
                    $parent_reels = implode(",", $parent_reels);
                }else{
                    $parent_reels = $GLOBALS['null_value'];
                }

                if(!empty($reel_weights)) {
                    $reel_weights = array_reverse($reel_weights);
                    $reel_weights = implode(",", $reel_weights);
                }else{
                    $reel_weights = $GLOBALS['null_value'];
                }

                if(!empty($gsm_ids)) {
                    $gsm_ids = array_reverse($gsm_ids);
                    $gsm_ids = implode(",", $gsm_ids);
                }else{
                    $gsm_ids = $GLOBALS['null_value'];
                }

                if(!empty($reel_sizes)) {
                    $reel_sizes = array_reverse($reel_sizes);
                    $reel_sizes = implode(",", $reel_sizes);
                }else{
                    $reel_sizes = $GLOBALS['null_value'];
                }

                if(!empty($gsm_names)) {
                    $gsm_names = array_reverse($gsm_names);
                    $gsm_names = implode(",", $gsm_names);
                }else{
                    $gsm_names = $GLOBALS['null_value'];
                }

                if(!empty($reel_size_names)) {
                    $reel_size_names = array_reverse($reel_size_names);
                    $reel_size_names = implode(",", $reel_size_names);
                }else{
                    $reel_size_names = $GLOBALS['null_value'];
                }

                $created_date_time = $GLOBALS['create_date_time_label']; $creator = $GLOBALS['creator'];
                $creator_name = $obj->encode_decode('encrypt', $GLOBALS['creator_name']);

                if(empty($edit_id)) {
                    $action = "";
                    if(!empty($entry_number)) {
                        $action = "New Purchase Created. Bill No. - ".$entry_number;
                    }
                    
                    $null_value = $GLOBALS['null_value'];
                    $columns = array(); $values = array();
                    $columns = array('created_date_time', 'creator', 'creator_name','bill_company_id', 'bill_company_details',  'entry_date','reel_number','reel_no','parent_reel', 'gsm_id', 'gsm_name', 'reel_size_id', 'reel_size_name', 'reel_weight', 'cancelled', 'deleted');
                    $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",    "'".$entry_date."'","'".$reel_numbers."'","'".$reel_nos."'","'".$parent_reels."'", "'".$gsm_ids."'", "'".$gsm_names."'", "'".$reel_sizes."'", "'".$reel_size_names."'", "'".$reel_weights."'", "'0'", "'0'");

                    $rolling_cutting_insert_id = $obj->InsertSQL($GLOBALS['rolling_cutting_table'], $columns, $values,'rolling_cutting_id', 'entry_number', $action);
                    
                    if(preg_match("/^\d+$/", $rolling_cutting_insert_id)) {
                        $stock_update = 1;
                        $rolling_cutting_id = $obj->getTableColumnValue($GLOBALS['rolling_cutting_table'], 'id', $rolling_cutting_insert_id, 'rolling_cutting_id');
                        $entry_number = $obj->getTableColumnValue($GLOBALS['rolling_cutting_table'], 'id', $rolling_cutting_insert_id, 'entry_number');
                        $result = array('number' => '1', 'msg' => 'Reel Cutting Successfully','redirection_page' =>'rolling_cutting.php','rolling_cutting_id' => $rolling_cutting_id);
                    }
                    else {
                        $result = array('number' => '2', 'msg' => $rolling_cutting_insert_id);
                    }
                }
                else{
                    $getUniqueID = "";
                    $getUniqueID = $obj->getTableColumnValue($GLOBALS['rolling_cutting_table'], 'rolling_cutting_id', $edit_id, 'id');

                    $entry_number = "";
                    $entry_number = $obj->getTableColumnValue($GLOBALS['rolling_cutting_table'], 'rolling_cutting_id', $edit_id, 'entry_number');

                    if(preg_match("/^\d+$/", $getUniqueID)) {
                        $action = "";
                        if(!empty($entry_number)) {
                            $action = "Record Updated. Bill No. - ".$entry_number;
                        }
                        
                        $columns = array(); $values = array();						
                        $columns = array('creator_name','bill_company_id', 'bill_company_details','entry_date','reel_number','reel_no','parent_reel', 'gsm_id', 'gsm_name', 'reel_size_id', 'reel_size_name', 'reel_weight');
                        $values = array("'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",  "'".$entry_date."'","'".$reel_numbers."'","'".$reel_nos."'","'".$parent_reels."'", "'".$gsm_ids."'", "'".$gsm_names."'", "'".$reel_sizes."'", "'".$reel_size_names."'", "'".$reel_weights."'");  
                        $rolling_cutting_update_id = $obj->UpdateSQL($GLOBALS['rolling_cutting_table'], $getUniqueID, $columns, $values, $action);

                        if(preg_match("/^\d+$/", $rolling_cutting_update_id)) {
                            $stock_update = 1;
                            $rolling_cutting_id = $edit_id;
                            $result = array('number' => '1', 'msg' => 'Updated Successfully','redirection_page' =>'rolling_cutting.php');
                        }
                        else {
                            $result = array('number' => '2', 'msg' => $rolling_cutting_update_id);
                        }							
                    }
                }

                if($stock_update == "1"){
                    $reel_numbers = explode(",", $reel_numbers);
                    $reel_nos = explode(",", $reel_nos);
                    $reel_weights = explode(",", $reel_weights);
                    $gsm_ids = explode(",", $gsm_ids);
                    $reel_sizes = explode(",", $reel_sizes);

                    for($i=0; $i < count($reel_numbers); $i++) {
                        if(!empty($edit_id)){
                            $stock_unique_ids[count($stock_unique_ids)] = $obj->getStockUniqueID($edit_id,'', $reel_numbers[$i], '','','',$reel_number,'','1','1','');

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

                        $product_list = array(); $product_id = ""; $godown_id = ""; $unit_id = "";
                        $product_list = $obj->GetProdReelProduct($reel_nos[$i]);
                        $product_list = explode("$$$", $product_list);
                        $product_id = $product_list[0];
                        $godown_id = $product_list[1];
                        $unit_id = $product_list[2];

                        $stock_update = $obj->StockUpdate($GLOBALS['rolling_cutting_table'],'Out',$rolling_cutting_id,$entry_number,$product_id,$entry_number, $entry_date, $godown_id, $unit_id, $reel_weights[$i],$gsm_ids[$i],$reel_sizes[$i],$reel_nos[$i],$reel_weights[$i],'1', '1', '');
                    }
                }
            }
            else {
                $result = array('number' => '2', 'msg' => 'Invalid IP');
            }
        }
        else{
            if(!empty($valid_rolling_cutting)) {
                $result = array('number' => '3', 'msg' => $valid_rolling_cutting);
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
        $search_text = ""; $reel_number = "";  $from_date = ""; $to_date = ""; 

        if(isset($_POST['from_date'])) {
            $from_date = $_POST['from_date'];
        }
        if(isset($_POST['to_date'])) {
            $to_date = $_POST['to_date'];
        }
        if(isset($_POST['search_text'])) {
            $search_text = $_POST['search_text'];
        }
    
        $total_records_list = array();
        $total_records_list = $obj->getRollingCuttingList($search_text, $reel_number, $from_date, $to_date);
    
        
    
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
                        <th>Consumption Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <script>
                        reels = [];
                        reelWeights = [];
                        parent_reel = [];
                    </script>
                        <?php
                        if(!empty($show_records_list)) {
                            $count_unit = 0;
                            foreach ($show_records_list as $key => $list) {
                                $index = $key + 1;
    
                                if(!empty($prefix)) {
                                    $index = $index + $prefix;
                                } 
                                $reel_weights = array();
                                if(!empty($list['reel_weight'])){
                                    $reel_weights = explode(",", $list['reel_weight']);
                                }
                                $parent_reel = array();
                                if(!empty($list['parent_reel'])){
                                    $parent_reel = explode(",", $list['parent_reel']);
                                }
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
                                        <?php $reel = array();
                                            if(!empty($list['reel_no'])) {
                                                $reel = explode(',',$list['reel_no']);
                                                echo count($reel);
                                            }
                                        ?>
                                        <script>
                                            reels[<?= $key ?>] = <?= json_encode($reel) ?>;
                                            reelWeights[<?= $key ?>] = <?= json_encode($reel_weights) ?>;
                                            parent_reel[<?= $key ?>] = <?= json_encode($parent_reel) ?>;
                                        </script>
                                        &nbsp;&nbsp;
                                        
                                       <a href="#" onclick="viewData(reels[<?= $key ?>], reelWeights[<?= $key ?>], parent_reel[<?= $key ?>])"> <img src="images/pupil.gif" alt="Show" width="30" > </a>

                                    </td>
                                    <td>
                                        <?php
                                            echo array_sum($reel_weights);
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
                                                    <a class="dropdown-item" style="cursor:pointer;"  target="_blank" href="reports/rpt_rolling_cutting_a4.php?view_rolling_cutting_id=<?php if(!empty($list['rolling_cutting_id'])) { echo $list['rolling_cutting_id']; } ?>"><i class="fa fa-print"></i>&ensp;A4 Print</a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" style="cursor:pointer;"  target="_blank" href="reports/rpt_rolling_cutting_a5.php?view_rolling_cutting_id=<?php if(!empty($list['rolling_cutting_id'])) { echo $list['rolling_cutting_id']; } ?>"><i class="fa fa-print"></i>&ensp;A5 Print</a>
                                                </li>
                                                <?php if(empty($edit_access_error)) { ?>
                                                <li><a class="dropdown-item"href="Javascript:ShowModalContent('<?php if (!empty($page_title)) { echo $page_title; } ?>', '<?php if (!empty($list['rolling_cutting_id'])) { echo $list['rolling_cutting_id']; } ?>');"><i class="fa fa-pencil"></i>&nbsp;Edit</a></li>
                                                <?php } ?>
                                                <?php
                                                    if(empty($delete_access_error)) {                                                
                                                        ?>
                                                    <li><a class="dropdown-item" href="Javascript:DeleteModalContent('<?php if (!empty($page_title)) {
                                                            echo $page_title;
                                                        } ?>', '<?php if (!empty($list['rolling_cutting_id'])) {
                                                            echo $list['rolling_cutting_id'];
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
                                <td colspan="5" class="text-center">Sorry! No records found</td>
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

        echo "$$$".$selected_reel_weight;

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
        if(isset($_REQUEST['selected_gsm_id'])){
            $selected_gsm_id = $_REQUEST['selected_gsm_id'];
        }
        if(isset($_REQUEST['selected_reel_size_id'])){
            $selected_reel_size_id = $_REQUEST['selected_reel_size_id'];
        }
        if(isset($_REQUEST['selected_reel_weight'])){
            $selected_reel_weight = $_REQUEST['selected_reel_weight'];
        }
        if(isset($_REQUEST['reelno'])){
            $reelno = $_REQUEST['reelno'];
        }
        if(isset($_REQUEST['selected_unit_name'])){
            $selected_unit_name = $_REQUEST['selected_unit_name'];
        }
        $product_list = array(); $product_id = ""; $parent_reel = "";
        $product_list = $obj->GetProdReelProduct($reelno);
        $product_list = explode("$$$", $product_list);
        $product_id = $product_list[0];
        $parent_reel = $obj->getParentReelNo($product_id, $reelno);
        ?>
        <tr class="product_row" id="product_row<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>">
            <th class="text-center px-2 py-2 sno"><?php if(!empty($product_row_index)) { echo $product_row_index; } ?></th>
            <th class="text-center px-2 py-2">
                <?php
                    if(!empty($parent_reel)) {
                        echo $parent_reel;
                    }
                ?>   
                <input type='hidden' name='parent_reel[]' value='<?php echo $parent_reel; ?>'>
            </th>  
            <th class="text-center px-2 py-2 production_reel_number">
                <?php
                    if(!empty($reelno)) {
                        echo $reelno;
                    }
                ?>   
                <input type='hidden' name='reel_number[]' value='<?php echo $selected_prod_reel_number; ?>'>
                <input type='hidden' name='reel_no[]' value='<?php echo $reelno; ?>'>
            </th>  
            <th class="text-center px-2 py-2 gsm_id">
                <?php
                    $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'], 'gsm_id', $selected_gsm_id, 'gsm_name');
                    if(!empty($gsm_name)){
                        $gsm_name = $obj->encode_decode('decrypt', $gsm_name);
                    }
                    if(!empty($gsm_name)) {
                        echo $gsm_name;
                    }
                ?>   
                <input type='hidden' name='gsm_id[]' value='<?php echo $selected_gsm_id; ?>'>
            </th> 
            <th class="text-center px-2 py-2 reel_size_id">
                <?php
                    $reel_size_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $selected_reel_size_id, 'reel_name');
                    if(!empty($reel_size_name)){
                        $reel_size_name = $obj->encode_decode('decrypt', $reel_size_name);
                    }
                    if(!empty($reel_size_name)) {
                        echo $reel_size_name;
                    }
                ?>   
                <input type='hidden' name='reel_size_id[]' value='<?php echo $selected_reel_size_id; ?>'>
            </th>
            <th class="text-center px-2 py-2 reel_weight d-flex">
                <input type='text' name='reel_weight[]' class="form-control shadow-none w-70" onkeyup="Javascript:CalculateTotalWeight();" onfocus="Javascript:KeyboardControls(this,'number',7,'1');" value='<?php echo $selected_reel_weight; ?>'>
            </th> 
            <th class="text-center px-2 py-2">
                <button class="btn btn-danger" type="button" onclick="Javascript:DeleteRow('<?php if(!empty($product_row_index)) { echo $product_row_index; } ?>', 'product_row');"><i class="fa fa-trash"></i></button>
            </th>  
        </tr>     
        <?php
    }
    if(isset($_REQUEST['getStock'])){
        $prod_reel_number = $_REQUEST['getStock'];
        // $reel_no = $obj->getTableColumnValue($GLOBALS['stock_table'], 'parent_reel', $prod_reel_number, 'reel_no');
        $current_stock = $obj->getPendingRolling($prod_reel_number);    
        
        echo $current_stock;

    }
    if(isset($_REQUEST['delete_rolling_cutting_id'])) {
        $delete_rolling_cutting_id = $_REQUEST['delete_rolling_cutting_id'];
        $msg = "";
        if(!empty($delete_rolling_cutting_id)) {
            $rolling_cutting_unique_id = "";
            $rolling_cutting_unique_id = $obj->getTableColumnValue($GLOBALS['rolling_cutting_table'], 'rolling_cutting_id', $delete_rolling_cutting_id, 'id');
            if(preg_match("/^\d+$/", $rolling_cutting_unique_id)) {
                $rolling_cutting_number = "";
                $rolling_cutting_number = $obj->getTableColumnValue($GLOBALS['rolling_cutting_table'], 'rolling_cutting_id', $delete_rolling_cutting_id, 'entry_number');

                $action = "";
                $stock_delete = "";
                $stock_delete = $obj->DeleteStockRollingCutting($delete_rolling_cutting_id);
                echo $stock_delete;
                if($stock_delete == '1') {
                    if(!empty($rolling_cutting_number)) {
                        $action = "Cutting Deleted. Number - " . $rolling_cutting_number;
                    }

                    $columns = array();
                    $values = array();
                    $columns = array('deleted');
                    $values = array("'1'");
                    $msg = $obj->UpdateSQL($GLOBALS['rolling_cutting_table'], $rolling_cutting_unique_id, $columns, $values, $action);
                }
                else {
                    $msg = "Stock Goes Negative. Cannot Delete Cutting";
                }
            }
        }
        echo $msg;
        exit;
    }

    if(isset($_REQUEST['view_details'])) {
        $reel_list = explode(',', $_REQUEST['view_details']);
        $weight = explode(',', $_REQUEST['weight']);
        $parent_reel = explode(',', $_REQUEST['parent_reel']);
        // print_r($_REQUEST);
        if(!empty($reel_list)) { ?>
        <div class="table-responsive">
            <table class="nowrap cursor text-center smallfnt" style="min-width: 460px !important;">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Parent Reel</th>
                        <th>Reel Number</th>
                        <th>Weight (KG)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for($i=0; $i<count($reel_list);$i++) { ?>
                        <tr>
                            <td><?php echo $i+1; ?></td>
                            <td><?php echo $parent_reel[$i]; ?></td>
                            <td><?php echo $reel_list[$i]; ?></td>
                            <td><?php echo $weight[$i]; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php }
    }
    ?>