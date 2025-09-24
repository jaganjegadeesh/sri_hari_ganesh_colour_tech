<?php
include("include_files.php");
$login_staff_id = "";
if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
    if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
        $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
        $permission_module = $GLOBALS['godown_module'];
    }
}
if(isset($_REQUEST['show_godown_id'])) {
    $show_godown_id = "";
    $show_godown_id = $_REQUEST['show_godown_id'];
    $godown_name = "";
    $godown_location = ""; 
    if(!empty($show_godown_id)) {
        $godown_list = array();
        $godown_list = $obj->getTableRecords($GLOBALS['godown_table'], 'godown_id', $show_godown_id, '');
        if(!empty($godown_list)) {
            foreach ($godown_list as $data) {
                if(!empty($data['godown_name'])) {
                    $godown_name = $obj->encode_decode('decrypt', $data['godown_name']);
                    $godown_location = $obj->encode_decode('decrypt', $data['godown_location']);
                }
            }
        }
    } 
    ?>
        <form class="poppins pd-20 redirection_form" name="godown_form" method="POST">
			<div class="card-header">
				<div class="row p-2">
					<div class="col-lg-8 col-md-8 col-8 align-self-center">
                    <?php if(!empty($show_godown_id)){ ?>
                        <div class="h5">Edit Godown</div>
                    <?php 
                    } else{ ?>
                        <div class="h5">Add Godown</div>
                    <?php
                    } ?>
					</div>
					<div class="col-lg-4 col-md-4 col-4">
						<button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('godown.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> &ensp; Back </button>
					</div>
				</div>
			</div>
            <div class="row justify-content-center p-2">
                <input type="hidden" name="edit_id" value="<?php if(!empty($show_godown_id)) {  echo $show_godown_id; } ?>">
                <div class="col-lg-3 col-md-4 col-12 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="godown_name" name="godown_name" class="form-control shadow-none" placeholder="" value="<?php if(!empty($godown_name)) { echo $godown_name; } ?>" onkeydown="Javascript:KeyboardControls(this,'',20,'');" onkeyup="Javascript:InputBoxColor(this,'text');" required>
                            <label>Godown Name<span class="text-danger">*</span></label>
                        </div>
                        <div class="new_smallfnt">Contains Text, Symbols &amp;, -,',.</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-12 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <input type="text" id="godown_location" name="godown_location" class="form-control shadow-none" placeholder="" value="<?php if(!empty($godown_location)) { echo $godown_location; } ?>" onkeydown="Javascript:KeyboardControls(this,'text',30,'');" onkeyup="Javascript:InputBoxColor(this,'text');" required>
                            <label>Location<span class="text-danger">*</span></label>
                        </div>
                        <div class="new_smallfnt">Contains Text, Symbols &amp;, -,',.</div>
                    </div>
                </div>
                <div class="col-lg-1 col-md-3 col-12 py-2 text-center">
                <?php if(empty($show_godown_id)) { ?>
                    <button class="btn btn-danger add_products_button" style="font-size:12px;" type="button" onclick="Javascript:addCreationFormDetails('godown', 30);">
                        Add
                    </button>
                <?php } ?>                    
                </div> 
            </div>
            <div class="row justify-content-center"> 
                <?php if(empty($show_godown_id)) { ?>
                <div class="col-lg-8 col-md-8 col-12">
                    <div class="table-responsive text-center">
                        <input type="hidden" name="godown_count" value="0">                        
                        <table class="table nowrap cursor smallfnt w-100 table-bordered added_godown_table">
                            <thead class="bg-dark smallfnt">
                                <tr style="white-space:pre;">
                                    <th>#</th>
                                    <th>Godown Name</th>
                                    <th>Location</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>    
                        </table>
                    </div>
                </div>
                <?php } ?>
                <div class="col-md-12 py-3 text-center">
                    <button class="btn btn-danger" type="button" onClick="Javascript:SaveModalContent('godown_form', 'godown_changes.php', 'godown.php');">
                        Submit
                    </button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    jQuery('#godown_name').on("keypress", function(e) {
                        if(e.keyCode == 13) {
                            addCreationFormDetails('godown', 30);
                            return false;
                        }
                    });
                });
            </script>            
            <script src="include/select2/js/select2.min.js"></script>
            <script src="include/select2/js/select.js"></script>
        </form>
		<?php
    } 
    if(isset($_POST['edit_id'])) {
        $godown_name = array(); $godown_name_error = ""; $single_lower_case_name = "";
        $valid_godown = ""; $form_name = "godown_form"; $godown_error = "";
        $single_godown_name = ""; $prev_godown_id = ""; $lower_case_name = array();
        $godown_location_array = array();
        if(isset($_POST['godown_count'])){
            $godown_count = $_POST['godown_count'];
        }else{
            $godown_count = 0;
        }
        $edit_id = "";
        if(isset($_POST['edit_id'])) {
            $edit_id = $_POST['edit_id'];
            $edit_id = trim($edit_id);
        }
        if(!empty($edit_id)) {
            if (isset($_POST['godown_name'])) {
                $single_godown_name = trim($_POST['godown_name']);
                $godown_name_error = $valid->common_validation($single_godown_name, "Godown Name", "1", "30");
            }
            
            if (isset($_POST['godown_location'])) {
                $single_godown_location = trim($_POST['godown_location']);
                $godown_location_error = $valid->common_validation($single_godown_location, "Godown Location", "1", "30");
            }
            
            if (!empty($godown_name_error)) {
                $valid_godown .= $valid->error_display($form_name, "godown_name", $godown_name_error, 'text');
            }
            
            if (!empty($godown_location_error)) {
                $valid_godown .= $valid->error_display($form_name, "godown_location", $godown_location_error, 'text');
            }
            
            if (empty($valid_godown)) {
                $single_lower_case_name = strtolower($single_godown_name);
                $single_godown_name = $obj->encode_decode("encrypt", $single_godown_name);
                $single_godown_location = $obj->encode_decode("encrypt", $single_godown_location);
                $single_lower_case_name = $obj->encode_decode("encrypt", $single_lower_case_name);
            
                if (!empty($single_lower_case_name)) {
                    $prev_godown_id = $obj->CheckGodownAlreadyExists($GLOBALS['bill_company_id'], $single_lower_case_name);
                    if (!empty($prev_godown_id) && $prev_godown_id != $edit_id) {
                        $godown_error = "This Godown name - " . $obj->encode_decode("decrypt", $single_lower_case_name) . " already exists";
                    }
                }
            }    
        }
        
    
        if(empty($edit_id)) {
            if(isset($_POST['godown_names'])) {
                $godown_name = $_POST['godown_names'];
            }
            $inputbox_godown_name = "";
            $inputbox_godown_name = $_POST['godown_name'];
            $inputbox_godown_location = $_POST['godown_location'];                        
    
            if(!empty($inputbox_godown_name) && empty($godown_name)) {
                $godown_add_error = "Click Add Button to Append Godown";
                if(!empty($godown_add_error)) {
                    $valid_godown = $valid->error_display($form_name, "godown_name", $godown_add_error, 'text');
                }
            } else if(empty($inputbox_godown_name) && empty($godown_name) || empty($inputbox_godown_number) || empty($inputbox_godown_location)) {
                $godown_add_error = "Enter Godown Name";
                if(empty($godown_count) && empty($edit_id)){
                    if(!empty($godown_add_error)) {
                        $valid_godown .= $valid->error_display($form_name, "godown_name", $godown_add_error, 'text');
                    }
                    if(empty($inputbox_godown_location)) {
                        $godown_add_error = "Enter Godown Location";                    
                        $valid_godown .= $valid->error_display($form_name, "godown_location", $godown_add_error, 'text');
                    }                                    
                }
                if(!empty($edit_id)){
                    if(!empty($godown_add_error)) {
                        $valid_godown .= $valid->error_display($form_name, "godown_name", $godown_add_error, 'text');
                    }
                    if(empty($inputbox_godown_location)) {
                        $godown_add_error = "Enter Godown Location";                    
                        $valid_godown .= $valid->error_display($form_name, "godown_location", $godown_add_error, 'text');
                    }                                    
                }                
            } else if(!empty($inputbox_godown_name)) {
                $godown_add_error = "Click Add Button to Append Godown";
                if(!empty($godown_add_error)) {
                    $valid_godown = $valid->error_display($form_name, "godown_name", $godown_add_error, 'text');
                }
            }
            if(!empty($godown_name)) {
                for ($p = 0; $p < count($godown_name); $p++) {
                    $godown_name_error = $valid->common_validation($godown_name[$p], "Invalid Godown name - ". $godown_name[$p], "1", "30");
                    $godown_location_error = $valid->common_validation($inputbox_godown_location[$p], "Invalid Godown Location - ". $inputbox_godown_location[$p], "1", "30");
                    if(!empty($godown_name_error || !empty($godown_location_error))) {
                        if(!empty($godown_name_error)){
                            $godown_name_error = "Invalid Godown name - " . $godown_name[$p];                            
                        }                    
                        if(!empty($godown_location_error)){
                            $godown_location_error = "Invalid Godown Location - " . $godown_name[$p];                            
                        }                                            
                    }
                    else {
                        $lower_case_name[$p] = strtolower($godown_name[$p]);
                        $godown_name[$p] = $obj->encode_decode('encrypt', $godown_name[$p]);
                        $lower_case_name[$p] = $obj->encode_decode('encrypt', $lower_case_name[$p]);
                        $godown_location_array[$p] = $obj->encode_decode('encrypt', $inputbox_godown_location[$p]);
                    }
    
                                        
                }
            }
        }
    
        $result = "";
        if(empty($valid_godown) && empty($godown_name_error)) {
            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();
            $bill_company_id = $GLOBALS['bill_company_id'];
    
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) {
                for ($i = 0; $i < count($lower_case_name); $i++) {
                    if(!empty($lower_case_name[$i])) {
                        $prev_godown_id = $obj->CheckGodownAlreadyExists($bill_company_id, $lower_case_name[$i]);
                        if(!empty($prev_godown_id)) {
                            $godown_error = "This Godown name - " . $obj->encode_decode("decrypt", $lower_case_name[$i]) . " is already exist";
                        }
                    }
                }
                $created_date_time = $GLOBALS['create_date_time_label'];
                $creator = $GLOBALS['creator'];
                $creator_name = $obj->encode_decode('encrypt', $GLOBALS['creator_name']);
    
                if(empty($godown_error)) {
                    if(empty($edit_id)) {
                        $action = array();
                        for ($p = 0; $p < count($godown_name); $p++) {
                            if(empty($prev_godown_id)) {
                                if(!empty($godown_name[$p])) {
                                    $action[$p] = "New Godown Created. Name - " . $obj->encode_decode('decrypt', $godown_name[$p]);
                                }
    
                                $null_value = $GLOBALS['null_value'];
                                $columns = array('created_date_time', 'creator', 'creator_name', 'bill_company_id', 'godown_id', 'godown_name', 'lower_case_name', 'deleted','godown_location');
                                $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'", "'".$bill_company_id."'", "'".$null_value."'", "'".$godown_name[$p]."'", "'".$lower_case_name[$p]."'", "'0'", "'".$godown_location_array[$p]."'");
    
                                $godown_insert_id = $obj->InsertSQL($GLOBALS['godown_table'], $columns, $values, 'godown_id', '', $action[$p]);		
                                if(preg_match("/^\d+$/", $godown_insert_id)) {								
                                    $result = array('number' => '1', 'msg' => 'Godown Successfully Created');						
                                }
                                else {
                                    $result = array('number' => '2', 'msg' => $godown_insert_id);
                                }
                            } 
                            else {
                                $result = array('number' => '2', 'msg' => $godown_error);
                            }
                        }
                    } 
                    else if(!empty($edit_id)) {
                        $getUniqueID = "";
                        $getUniqueID = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $edit_id, 'id');
                        if(preg_match("/^\d+$/", $getUniqueID)) {
                            $action = "";
                            if(!empty($single_godown_name)) {
                                $action = "Godown Updated. Name - " . $obj->encode_decode('decrypt', $single_godown_name);
                            }
    
                            $columns = array(); $values = array();
                            $columns = array('creator_name', 'godown_name', 'lower_case_name', 'godown_location');
                            $values = array("'".$creator_name."'", "'".$single_godown_name."'", "'".$single_lower_case_name."'", "'".$single_godown_location."'",);
                            $godown_update_id = $obj->UpdateSQL($GLOBALS['godown_table'], $getUniqueID, $columns, $values, $action);
                            if(preg_match("/^\d+$/", $godown_update_id)) {
                                $result = array('number' => '1', 'msg' => 'Updated Successfully');
                            } 
                            else {
                                $result = array('number' => '2', 'msg' => $godown_update_id);
                            }
                        }
                    }
                } 
                else {
                    $result = array('number' => '2', 'msg' => $godown_error);
                }
            } 
            else {
                $result = array('number' => '2', 'msg' => 'Invalid IP');
            }
        }
        else {
            if(!empty($valid_godown)) {
                $result = array('number' => '3', 'msg' => $valid_godown);
            }
             if(!empty($godown_name_error)) {
                $result = array('number' => '2', 'msg' => $godown_name_error);		
            }
        }
    
        if(!empty($result)) {
            $result = json_encode($result);
        }
        echo $result;
        exit;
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
    
        $total_records_list = array();
        $total_records_list = $obj->getTableRecords($GLOBALS['godown_table'], '', '','');
    
        if(!empty($search_text)) {
            $search_text = strtolower($search_text);
            $list = array();
            if(!empty($total_records_list)) {
                foreach ($total_records_list as $val) {
                    if((strpos(strtolower(html_entity_decode($obj->encode_decode('decrypt', $val['godown_name']))), $search_text) !== false)) {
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
                        <th>Godown Name</th>
                        <th>Location</th>                        
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($show_records_list)) {
                            $count_godown = 0;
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
                                            $godown_name = "";
                                            if(!empty($list['godown_name'])) {
                                                $godown_name = $list['godown_name'];
                                                $godown_name = $obj->encode_decode('decrypt', $godown_name);
                                                echo $godown_name;
                                            }
                                        ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                            $godown_location = "";
                                            if(!empty($list['godown_location'])) {
                                                $godown_location = $list['godown_location'];
                                                $godown_location = $obj->encode_decode('decrypt', $godown_location);
                                                echo $godown_location;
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
                                <?php if (empty($edit_access_error) || empty($delete_access_error)) { ?>
                                    
                                    <div class="dropdown">
                                        <a href="#" role="button" id="dropdownMenuLink1" class="btn btn-dark show-button py-1 px-2"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                        <?php if(empty($edit_access_error)) { 
                                                ?>
                                            <li><a class="dropdown-item" href="Javascript:ShowModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['godown_id'])) { echo $list['godown_id']; } ?>');"><i class="fa fa-pencil"></i> &ensp;Edit</a></li>
                                            <?php } 
                                            
                                            if(empty($delete_access_error)) {
                                                $linked_count = 0;
                                                $linked_count = $obj->GetLinkedCount($list['godown_id'], $GLOBALS['stock_table'], 'godown_id');
                                                if(!empty($linked_count)) { ?>
                                                    <li><a class="dropdown-item text-secondary"><i class="fa fa-trash"></i> &ensp; Delete</a></li>
                                                <?php }else{  ?>
                                                    <li><a class="dropdown-item" onclick="Javascript:DeleteModalContent('<?php if(!empty($page_title)) { echo $page_title;} ?>', '<?php if(!empty($list['godown_id'])) { echo $list['godown_id']; } ?>');"><i class="fa fa-trash"></i> &ensp; Delete</a></li>
                                                <?php } 
                                                    } ?>
                                                    </ul>
                                            </div>
                                    <?php } ?>  
                                    </td>
                                </tr>
                                <?php
                            }
                        } 
                        else {
                            ?>
                            <tr>
                                <td colspan="3" class="text-center">Sorry! No records found</td>
                            </tr>
                            <?php 
                        }  
                    ?>
                </tbody>
            </table>
            <?php
        }
    }
    if (isset($_REQUEST['godown_row_index'])) {
        $godown_row_index = $_REQUEST['godown_row_index'];
        $selected_godown_name = $_REQUEST['selected_godown_name'];
        $selected_godown_location = $_REQUEST['selected_godown_location'];
        ?>
        <tr class="godown_row" id="godown_row<?php echo $godown_row_index; ?>">
            <td class="text-center sno"><?php echo $godown_row_index; ?></td>
    
            <td class="text-center">
                <?php
                 $selected_godown_name = str_replace("@@@", "&", $selected_godown_name);
                 echo $selected_godown_name; 
                ?>
                <input type="hidden" name="godown_names[]" value="<?php echo $selected_godown_name; ?>">
            </td>
            <td class="text-center">
                <?php 
                     $selected_godown_location = str_replace("@@@", "&", $selected_godown_location);                
                    echo $selected_godown_location; 
                ?>
                <input type="hidden" name="godown_location[]" value="<?php echo $selected_godown_location; ?>">
            </td>
    
            <td class="text-center product_pad">
                <button class="btn btn-danger align-self-center px-2 py-1" type="button" onclick="Javascript:DeleteCreationRow('godown', '<?php echo $godown_row_index; ?>');"> 
                    <i class="fa fa-trash" aria-hidden="true"></i>
                </button>
            </td>
        </tr>
        <?php
    }
    if(isset($_REQUEST['delete_godown_id'])) {
        $delete_godown_id = $_REQUEST['delete_godown_id'];
        $msg = "";
        if(!empty($delete_godown_id)) {
            $godown_unique_id = "";
            $godown_unique_id = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $delete_godown_id, 'id');
            if(preg_match("/^\d+$/", $godown_unique_id)) {
                $godown_name = "";
                $godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'], 'godown_id', $delete_godown_id, 'godown_name');
    
                $action = "";
                if(!empty($godown_name)) {
                    $action = "Godown Deleted. Name - " . $obj->encode_decode('decrypt', $godown_name);
                }
                // $linked_count = 0;
                // $linked_count = $obj->GetGodownLinkedCount($delete_godown_id);
                // if(empty($linked_count)) {
                    $columns = array();
                    $values = array();
                    $columns = array('deleted');
                    $values = array("'1'");
                    $msg = $obj->UpdateSQL($GLOBALS['godown_table'], $godown_unique_id, $columns, $values, $action);
                // // }
                // else {
                //     $msg = "This Godown is associated with other screens";
                // }
            }
        }
        echo $msg;
        exit;
    }    
?>    