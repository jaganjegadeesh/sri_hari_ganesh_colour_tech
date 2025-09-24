<?php
	include("include_files.php");
    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['production_wastage_module'];
            include("permission_check.php");
        }
    }
	if(isset($_REQUEST['show_production_reel_wastage_id'])) { 
        $current_date = date('Y-m-d');
        $unit_list = array();
        $unit_list = $obj->getUnitTableRecords($GLOBALS['unit_table'], 'bill_company_id', $GLOBALS['bill_company_id']);
        $show_production_reel_wastage_id = "";
        $show_production_reel_wastage_id = $_REQUEST['show_production_reel_wastage_id'];

        if(!empty($show_production_reel_wastage_id)){
            $production_waste_list = array();
            $production_waste_list = $obj->getTableRecords($GLOBALS['production_waste_table'], 'production_waste_id', $show_production_reel_wastage_id);
            $product_count = 0; $entry_date = ""; $unit = $quantity = ''; $remarks = "";

            foreach($production_waste_list as $glist){
                if(!empty($glist['entry_date'])){
                    $entry_date = date('Y-m-d', strtotime($glist['entry_date']));
                }
                if(!empty($glist['quantity'])){
                    $quantity = $glist['quantity'];
                }
                if(!empty($glist['unit_id'])){
                    $unit = $glist['unit_id'];
                }
                if(!empty($glist['remarks'])){
                    $remarks = $obj->encode_decode('decrypt',$glist['remarks']);
                }
            }
        }
        if(empty($entry_date)){
            $entry_date = $current_date;
        } ?>

        <form class="poppins pd-20" name="production_waste_form" method="POST">
			<div class="card-header">
				<div class="row p-2">
					<div class="col-lg-8 col-md-8 col-8 align-self-center">
						<div class="h5">Add Production Reel Wastage</div>
					</div>
					<div class="col-lg-4 col-md-4 col-4">
						<button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('production_reel_wastage.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> &ensp; Back </button>
					</div>
				</div>
			</div>
            <div class="row justify-content-center p-3">
                <input type="hidden" name="edit_id" value="<?php if(!empty($show_production_reel_wastage_id)) { echo $show_production_reel_wastage_id; } ?>">
                <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="date" id="entry_date" name="entry_date" class="form-control shadow-none" placeholder="" max="<?php if(!empty($current_date)) { echo $current_date; } ?>" value="<?php if(!empty($entry_date)) { echo $entry_date; } ?>" required>
                            <label>Date<span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="quantity" name="quantity" class="form-control shadow-none" onfocus="Javascript:KeyboardControls(this,'number',7,'1');" placeholder="" value="<?php if(!empty($quantity)) { echo $quantity; } ?>">
                            <label>QTY<span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="unit_id" id="unit_id_raw">
                                <option value="">Select Unit</option>
                                <option value="<?php if(!empty($unit_list[0]['unit_id'])) { echo  $unit_list[0]['unit_id']; }?>" <?php if (!empty($unit) && $unit_list[0]['unit_id'] == $unit) { ?>selected<?php } ?>><?php if(!empty($unit_list[0]['unit_name'])) { echo $obj->encode_decode('decrypt', $unit_list[0]['unit_name']); }?></option>
                                <option value="<?php if(!empty($unit_list[1]['unit_id'])) { echo  $unit_list[1]['unit_id']; }?>" <?php if (!empty($unit) && $unit_list[1]['unit_id'] == $unit) { ?>selected<?php } ?>><?php if(!empty($unit_list[1]['unit_name'])) { echo $obj->encode_decode('decrypt', $unit_list[1]['unit_name']); }?></option>
                            </select>
                            <label>Unit<span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-6 px-lg-1 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <textarea class="form-control" id="remarks" name="remarks" onkeydown="Javascript:KeyboardControls(this,'',100,'1');" placeholder="Enter Your Remarks"><?php if(!empty($remarks)) { echo $remarks; } ?></textarea>
                            <label>Remarks<span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center p-3">
                <div class="col-md-12 pt-3 text-center">
                    <button class="btn btn-danger" type="button" onClick="Javascript:SaveModalContent('production_waste_form', 'production_reel_wastage_changes.php', 'production_reel_wastage.php');">
                        Submit
                    </button>
                </div>
            </div>    
            <script src="include/select2/js/select2.min.js"></script>
            <script src="include/select2/js/select.js"></script>
        </form>
		<?php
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
    
        $total_records_list = array();
        $total_records_list = $obj->getProductionWasteList($from_date, $to_date);
    
        
    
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
                        <th>Qty</th>
                        <th>Unit Name</th>
                        <th>Remarks</th>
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
                                            if(!empty($list['quantity'])){
                                                echo $list['quantity'];
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            if(!empty($list['unit_id'])){
                                                $unit_name = $obj->getTableColumnValue($GLOBALS['unit_table'],'unit_id',$list['unit_id'],'unit_name'); 
                                                echo $obj->encode_decode('decrypt', $unit_name);
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                            if(!empty($list['remarks'])){
                                                echo $obj->encode_decode('decrypt', $list['remarks']);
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
                                                <li><a class="dropdown-item"href="Javascript:ShowModalContent('<?php if (!empty($page_title)) { echo $page_title; } ?>', '<?php if (!empty($list['production_waste_id'])) { echo $list['production_waste_id']; } ?>');"><i class="fa fa-pencil"></i>&nbsp;Edit</a></li>
                                                <?php } ?>
                                                <?php
                                                    if(empty($delete_access_error)) {                                                
                                                        ?>
                                                    <li><a class="dropdown-item" href="Javascript:DeleteModalContent('<?php if (!empty($page_title)) {
                                                            echo $page_title;
                                                        } ?>', '<?php if (!empty($list['production_waste_id'])) {
                                                            echo $list['production_waste_id'];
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

    if(isset($_POST['edit_id'])){
        $edit_id = ""; $entry_date = ""; $quantity = $unit = ""; $valid_production_waste = ""; $result = ""; $form_name = "production_waste_form"; $remarks = ""; $remarks_error = "";  
        if(isset($_POST['edit_id'])){
            $edit_id = $_POST['edit_id'];
        }

        if(isset($_POST['entry_date'])){
            $entry_date = $_POST['entry_date'];
            $entry_date = trim($entry_date);
            $entry_date_error = $valid->valid_date($entry_date, 'Entry Date', '1');
            if(!empty($entry_date_error)) {
                if(!empty($valid_production_waste)) {
                    $valid_production_waste = $valid_production_waste." ".$valid->error_display($form_name, 'entry_date', $entry_date_error, 'text');
                }
                else {
                    $valid_production_waste = $valid->error_display($form_name, 'entry_date', $entry_date_error, 'text');
                }
            }
            $entry_date = date('Y-m-d', strtotime($entry_date));
        }
        if(isset($_POST['remarks'])) {
			$remarks = $_POST['remarks'];
			$remarks = $valid->clean_value($remarks);
            if(strlen($remarks) > 100){
                $remarks_error = "Only 100 characters allowed";
            }
            else{
                $remarks_error = $valid->valid_address($remarks,"remarks",'1','100');
            }
            if(!empty($remarks_error)){
                if(!empty($valid_production_waste)) {
                    $valid_production_waste = $valid_production_waste." ".$valid->error_display($form_name, "remarks", $remarks_error, 'textarea');
                }
                else {
                    $valid_production_waste = $valid->error_display($form_name, "remarks", $remarks_error, 'textarea');
                }
            }
        }
        if(isset($_POST['quantity'])){
            $quantity = $_POST['quantity'];
            $quantity = trim($quantity);
            $quantity_error = $valid->valid_number($quantity, 'Quantity', '1');
            if(!empty($quantity_error)) {
                if(!empty($valid_production_waste)) {
                    $valid_production_waste = $valid_production_waste." ".$valid->error_display($form_name, 'quantity', $quantity_error, 'text');
                }
                else {
                    $valid_production_waste = $valid->error_display($form_name, 'quantity', $quantity_error, 'text');
                }
            }
        }
        if(isset($_POST['unit_id'])){
            $unit = $_POST['unit_id'];
            $unit = trim($unit);
            $unit_error = $valid->common_validation($unit, 'Unit', '1');
            if(!empty($unit_error)) {
                if(!empty($valid_production_waste)) {
                    $valid_production_waste = $valid_production_waste." ".$valid->error_display($form_name, 'unit_id', $unit_error, 'text');
                }
                else {
                    $valid_production_waste = $valid->error_display($form_name, 'unit_id', $unit_error, 'text');
                }
            }
        }

        if(empty($valid_production_waste) && empty($product_error)){

            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();
            $unit_name = "";
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) {
                $bill_company_id =$GLOBALS['bill_company_id'];
                $bill_company_details = "";
                if (!empty($bill_company_id)) {
                    $bill_company_details = $obj->BillCompanyDetails($bill_company_id, '');
                }
                if(empty($quantity)) {
                    $quantity = $GLOBALS['null_value'];
                }
                if(!empty($unit)) {
                    $unit_name =  $obj->getTableColumnValue($GLOBALS['unit_table'], 'unit_id', $unit, 'unit_name');
                } else {
                    $unit = $GLOBALS['null_value'];
                    $unit_name = $GLOBALS['null_value'];
                }

                if(!empty($remarks)) {
                    $remarks = $obj->encode_decode('encrypt', $remarks);
                } else {
                    $remarks = $GLOBALS['null_value'];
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
                    $columns = array('created_date_time', 'creator', 'creator_name','bill_company_id', 'bill_company_details',  'entry_date','remarks','quantity','unit_id', 'unit_name','deleted');
                    $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",    "'".$entry_date."'","'".$remarks."'","'".$quantity."'","'".$unit."'", "'".$unit_name."'", "'0'");

                    $production_waste_insert_id = $obj->InsertSQL($GLOBALS['production_waste_table'], $columns, $values,'production_waste_id', 'entry_number', $action);
                    
                    if(preg_match("/^\d+$/", $production_waste_insert_id)) {
                        $production_waste_id = $obj->getTableColumnValue($GLOBALS['production_waste_table'], 'id', $production_waste_insert_id, 'production_waste_id');

                        $result = array('number' => '1', 'msg' => 'Production Reel Wastage Add Successfully','redirection_page' =>'production_waste.php','production_waste_id' => $production_waste_id);
                    }
                    else {
                        $result = array('number' => '2', 'msg' => $production_waste_insert_id);
                    }
                }
                else{
                    $getUniqueID = "";
                    $getUniqueID = $obj->getTableColumnValue($GLOBALS['production_waste_table'], 'production_waste_id', $edit_id, 'id');

                    $entry_number = "";
                    $entry_number = $obj->getTableColumnValue($GLOBALS['production_waste_table'], 'production_waste_id', $edit_id, 'entry_number');

                    if(preg_match("/^\d+$/", $getUniqueID)) {
                        $action = "";
                        if(!empty($entry_number)) {
                            $action = "Record Updated. Bill No. - ".$entry_number;
                        }
                        
                        $columns = array(); $values = array();						
                        $columns = array('creator_name','bill_company_id', 'bill_company_details','entry_date','remarks','quantity','unit_id', 'unit_name');
                        $values = array("'".$creator_name."'","'".$bill_company_id."'","'".$bill_company_details."'",  "'".$entry_date."'","'".$remarks."'","'".$quantity."'","'".$unit."'", "'".$unit_name."'");  
                        $production_waste_update_id = $obj->UpdateSQL($GLOBALS['production_waste_table'], $getUniqueID, $columns, $values, $action);

                        if(preg_match("/^\d+$/", $production_waste_update_id)) {
                            $result = array('number' => '1', 'msg' => 'Updated Successfully','redirection_page' =>'production_waste.php');
                        }
                        else {
                            $result = array('number' => '2', 'msg' => $production_waste_update_id);
                        }							
                    }
                }

            }
            else {
                $result = array('number' => '2', 'msg' => 'Invalid IP');
            }
        }
        else{
            if(!empty($valid_production_waste)) {
                $result = array('number' => '3', 'msg' => $valid_production_waste);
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

    if(isset($_REQUEST['delete_production_reel_wastage_id'])) {
        $delete_production_waste_id = $_REQUEST['delete_production_reel_wastage_id'];
        $msg = "";
        if(!empty($delete_production_waste_id)) {
            $production_waste_unique_id = "";
            $production_waste_unique_id = $obj->getTableColumnValue($GLOBALS['production_waste_table'], 'production_waste_id', $delete_production_waste_id, 'id');
            if(preg_match("/^\d+$/", $production_waste_unique_id)) {
                $production_waste_number = "";
                $production_waste_number = $obj->getTableColumnValue($GLOBALS['production_waste_table'], 'production_waste_id', $delete_production_waste_id, 'entry_number');

                $action = "";
                $stock_delete = "";
                $stock_delete = $obj->DeleteStockProductionWaste($delete_production_waste_id);
                // echo $stock_delete;
                if($stock_delete == '1') {
                    if(!empty($production_waste_number)) {
                        $action = "Waste Deleted. Number - " . $production_waste_number;
                    }

                    $columns = array();
                    $values = array();
                    $columns = array('deleted');
                    $values = array("'1'");
                    $msg = $obj->UpdateSQL($GLOBALS['production_waste_table'], $production_waste_unique_id, $columns, $values, $action);
                }
                else {
                    $msg = "Stock Goes Negative. Cannot Delete Waste";
                }
            }
        }
        echo $msg;
        exit;
    }
    ?>