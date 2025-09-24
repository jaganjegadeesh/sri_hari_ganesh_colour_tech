<?php
include("include_files.php");
$login_staff_id = "";
if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
    if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
        $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
        $permission_module = $GLOBALS['reel_module'];
    }
}
	if(isset($_REQUEST['show_reel_size_id'])) { 
        $show_reel_id = "";
        $show_reel_id = $_REQUEST['show_reel_size_id'];
    
        $reel_name = "";
        if(!empty($show_reel_id)) {
            $reel_list = array();
            $reel_list = $obj->getTableRecords($GLOBALS['reel_table'], 'reel_id', $show_reel_id, '');
            if(!empty($reel_list)) {
                foreach ($reel_list as $data) {
                    if(!empty($data['reel_name'])) {
                        $reel_name = $obj->encode_decode('decrypt', $data['reel_name']);
                    }
                }
            }
        } 
    ?>
        <form class="poppins pd-20 redirection_form" name="reel_form" method="POST">
			<div class="card-header">
				<div class="row p-2">
					<div class="col-lg-8 col-md-8 col-8 align-self-center">
                        <?php if(!empty($show_reel_id)){ ?>
                            <div class="h5">Edit Reel Size</div>
                        <?php 
                        } else{ ?>
                            <div class="h5">Add Reel Size</div>
                        <?php
                        } ?>
					</div>
					<div class="col-lg-4 col-md-4 col-4">
						<button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('reel_size.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> &ensp; Back </button>
					</div>
				</div>
			</div>
            <div class="row justify-content-center p-3">
                <input type="hidden" name="edit_id"value="<?php if(!empty($show_reel_id)) {  echo $show_reel_id; } ?>">
                <div class="col-lg-3 col-md-6 col-12 py-2">
                    <div class="form-group">
                        <div class="form-label-group in-border">
                            <div class="input-group">
                                <input type="text" class="form-control shadow-none" placeholder=""  id="reel_size_name" name="reel_size_name" value="<?php if(!empty($reel_name)) { echo $reel_name; } ?>" onkeydown="Javascript:KeyboardControls(this,'',6,'');" onkeyup="Javascript:InputBoxColor(this,'text');" required="">
                                <label>Reel Size<span class="text-danger">*</span></label>
                                <?php if(empty($show_reel_id)) { ?>                                
                                <div class="input-group-append">
                                    <button class="btn btn-dark" type="button" onclick="Javascript:addCreationDetails('reel_size', 15);"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <!-- <div class="new_smallfnt">Contains Text, Symbols &amp;, -,',.</div> -->
                    </div>
                </div>
            </div>
            <div class="row justify-content-center"> 
                <?php if(empty($show_reel_id)) { ?>
                <div class="col-lg-6">
                    <div class="table-responsive text-center">
                        <input type="hidden" name="reel_size_count" value="0">                        
                        <table class="table nowrap cursor smallfnt w-100 table-bordered added_reel_size_table">
                            <thead class="bg-dark smallfnt">
                                <tr style="white-space:pre;">
                                    <th>#</th>
                                    <th>Reel Size Value</th>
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
                    <button class="btn btn-danger" type="button" onClick="Javascript:SaveModalContent('reel_form', 'reel_size_changes.php', 'reel_size.php');">
                        Submit
                    </button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    jQuery('#reel_name').on("keypress", function(e) {
                        if(e.keyCode == 13) {
                            addCreationDetails('reel', 15);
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
        $reel_name = array(); $reel_name_error = ""; 
        $valid_reel = ""; $form_name = "reel_form"; $reel_error = "";
        $single_reel_name = ""; $prev_reel_id = "";
    
        $edit_id = "";
        if(isset($_POST['edit_id'])) {
            $edit_id = $_POST['edit_id'];
            $edit_id = trim($edit_id);
        }
        if(!empty($edit_id)) {
            if(isset($_POST['reel_size_name'])) {
                $single_reel_name = $_POST['reel_size_name'];
                $single_reel_name = trim($single_reel_name);
                if(!empty($single_reel_name)){
                    if(!preg_match('/^\d+(\.\d+)?\s*"?$/',$single_reel_name)){
                        $reel_name_error = "Invalid Reel Size";
                    }
                } else {
                    $reel_name_error = "Enter Reel Size";
                }
                
                // $reel_name_error = $valid->valid_decimal($single_reel_name, "Reel Size", "1");
            }
            if(!empty($reel_name_error)) {
                $valid_reel = $valid->error_display($form_name, "reel_name", $reel_name_error, 'text');
            }
            else {
                $single_reel_name = $obj->encode_decode("encrypt", $single_reel_name);
                if(!empty($single_reel_name)) {
                    $prev_reel_id = $obj->CheckReelSizeAlreadyExists($GLOBALS['bill_company_id'], $single_reel_name);
                    if(!empty($prev_reel_id)) {
                        if($prev_reel_id != $edit_id) {
                            $reel_error = "This Reel Size - " . $obj->encode_decode("decrypt", $single_reel_name) . " is already exist";
                        }
                    }
                }
            }
        }
    
        if(empty($edit_id)) {
            if(isset($_POST['reel_names'])) {
                $reel_name = $_POST['reel_names'];
            }
            $inputbox_reel_name = "";
            $inputbox_reel_name = $_POST['reel_size_name'];
    
            if(!empty($inputbox_reel_name) && empty($reel_name)) {
                $reel_add_error = "Click Add Button to Append Reel Size";
                if(!empty($reel_add_error)) {
                    $valid_reel = $valid->error_display($form_name, "reel_name", $reel_add_error, 'text');
                }
            } else if(empty($inputbox_reel_name) && empty($reel_name)) {
                $reel_add_error = "Enter Reel Size Value";
                if(!empty($reel_add_error)) {
                    $valid_reel = $valid->error_display($form_name, "reel_name", $reel_add_error, 'text');
                }
            } else if(!empty($inputbox_reel_name)) {
                $reel_add_error = "Click Add Button to Append Reel Size";
                if(!empty($reel_add_error)) {
                    $valid_reel = $valid->error_display($form_name, "reel_name", $reel_add_error, 'text');
                }
            }
            if(!empty($reel_name)) {
                for ($p = 0; $p < count($reel_name); $p++) {
                    if (!preg_match('/^\d+(\.\d+)?\s*"?$/', trim($reel_name[$p]))) {
                        $reel_name_error = "Invalid Reel Size Value - " . $reel_name[$p];
                    } else {
                        $reel_name[$p] = $obj->encode_decode('encrypt', $reel_name[$p]);
                    }
    
                    // $reel_name_error = $valid->valid_decimal($reel_name[$p], "Invalid Reel Size Value - ". $reel_name[$p], "0");
                    // if(!empty($reel_name_error)) {
                    //     $reel_name_error = "Invalid Reel Size Value - " . $reel_name[$p];
                    // }
                    // else {
                    //     $reel_name[$p] = $obj->encode_decode('encrypt', $reel_name[$p]);
                    // }
    
                    if(!empty($reel_name_error)) {
                        if(!empty($valid_reel)) {
                            $valid_reel = $valid_reel." ".$valid->error_display($form_name, "reel_name", $reel_name_error, 'text');
                        }
                        else {
                            $valid_reel = $valid->error_display($form_name, "reel_name", $reel_name_error, 'text');
                        }
                    }
                }
            }
        }
    
        $result = "";
        if(empty($valid_reel) && empty($reel_name_error)) {
            $check_user_id_ip_address = 0;
            $check_user_id_ip_address = $obj->check_user_id_ip_address();
            $bill_company_id = $GLOBALS['bill_company_id'];
            
            if(preg_match("/^\d+$/", $check_user_id_ip_address)) {
                for ($i = 0; $i < count($reel_name); $i++) {
                    if(!empty($reel_name[$i])) {
                        $prev_reel_id = $obj->CheckReelSizeAlreadyExists($bill_company_id, $reel_name[$i]);
                        if(!empty($prev_reel_id)) {
                            $reel_error = "This Reel Size - " . $obj->encode_decode("decrypt", $reel_name[$i]) . " is already exist";
                        }
                    }
                }
                $created_date_time = $GLOBALS['create_date_time_label'];
                $creator = $GLOBALS['creator'];
                $creator_name = $obj->encode_decode('encrypt', $GLOBALS['creator_name']);
    
                if(empty($reel_error)) {
                    if(empty($edit_id)) {
                        $action = array();
                        for ($p = 0; $p < count($reel_name); $p++) {
                            if(empty($prev_reel_id)) {
                                if(!empty($reel_name[$p])) {
                                    $action[$p] = "New Reel Size Created. Name - " . $obj->encode_decode('decrypt', $reel_name[$p]);
                                }
    
                                $null_value = $GLOBALS['null_value'];
                                $columns = array('created_date_time', 'creator', 'creator_name', 'bill_company_id', 'reel_id', 'reel_name', 'deleted');
                                $values = array("'".$created_date_time."'", "'".$creator."'", "'".$creator_name."'", "'".$bill_company_id."'", "'".$null_value."'", "'".$reel_name[$p]."'",  "'0'");
    
                                $reel_insert_id = $obj->InsertSQL($GLOBALS['reel_table'], $columns, $values, 'reel_id', '', $action[$p]);		
                                if(preg_match("/^\d+$/", $reel_insert_id)) {								
                                    $result = array('number' => '1', 'msg' => 'Reel Size Successfully Created');						
                                }
                                else {
                                    $result = array('number' => '2', 'msg' => $reel_insert_id);
                                }
                            } 
                            else {
                                $result = array('number' => '2', 'msg' => $reel_error);
                            }
                        }
                    } 
                    else if(!empty($edit_id)) {
                        $getUniqueID = "";
                        $getUniqueID = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $edit_id, 'id');
                        if(preg_match("/^\d+$/", $getUniqueID)) {
                            $action = "";
                            if(!empty($single_reel_name)) {
                                $action = "Reel Size Updated. Name - " . $obj->encode_decode('decrypt', $single_reel_name);
                            }
    
                            $columns = array(); $values = array();
                            $columns = array('creator_name', 'reel_name');
                            $values = array("'".$creator_name."'", "'".$single_reel_name."'");
                            $reel_update_id = $obj->UpdateSQL($GLOBALS['reel_table'], $getUniqueID, $columns, $values, $action);
                            if(preg_match("/^\d+$/", $reel_update_id)) {
                                $result = array('number' => '1', 'msg' => 'Updated Successfully');
                            } 
                            else {
                                $result = array('number' => '2', 'msg' => $reel_update_id);
                            }
                        }
                    }
                } 
                else {
                    $result = array('number' => '2', 'msg' => $reel_error);
                }
            } 
            else {
                $result = array('number' => '2', 'msg' => 'Invalid IP');
            }
        }
        else {
            if(!empty($valid_reel)) {
                $result = array('number' => '3', 'msg' => $valid_reel);
            }
            if(!empty($reel_name_error)) {
                $result = array('number' => '2', 'msg' => $reel_name_error);		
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
        $total_records_list = $obj->getTableRecords($GLOBALS['reel_table'], '', '','');
    
        if(!empty($search_text)) {
            $search_text = strtolower($search_text);
            $list = array();
            if(!empty($total_records_list)) {
                foreach ($total_records_list as $val) {
                    if((strpos(strtolower(html_entity_decode($obj->encode_decode('decrypt', $val['reel_name']))), $search_text) !== false)) {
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
                        <th>Reel Size</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($show_records_list)) {
                            $count_reel = 0;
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
                                            $reel_name = "";
                                            if(!empty($list['reel_name'])) {
                                                $reel_name = $list['reel_name'];
                                                $reel_name = $obj->encode_decode('decrypt', $reel_name);
                                                echo $reel_name;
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
                                <a href="#" role="button" id="dropdownMenuLink1" class="btn btn-dark show-button py-1 px-2"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                <?php if(empty($edit_access_error)) { 
                                        ?>
                                    <li><a class="dropdown-item" href="Javascript:ShowModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '<?php if(!empty($list['reel_id'])) { echo $list['reel_id']; } ?>');"><i class="fa fa-pencil"></i> &ensp; Edit</a></li>
                                    <?php } 
                                    
                                    if(empty($delete_access_error)) {
                                        $linked_count = 0;
                                        $linked_count = $obj->GetLinkedCount($list['reel_id'], $GLOBALS['product_table'], 'reel_id');
                                        if(!empty($linked_count)) { ?>
                                            <li><a class="dropdown-item text-secondary"><i class="fa fa-trash"></i> &ensp; Delete</a></li>
                                        <?php 
                                        } else {  ?>
                                            <li><a class="dropdown-item" onclick="Javascript:DeleteModalContent('<?php if(!empty($page_title)) { echo $page_title;} ?>', '<?php if(!empty($list['reel_id'])) { echo $list['reel_id']; } ?>');"><i class="fa fa-trash"></i> &ensp; Delete</a></li>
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
    if(isset($_REQUEST['reel_size_row_index'])) {
        $reel_row_index = $_REQUEST['reel_size_row_index'];
        $selected_reel_name = $_REQUEST['selected_reel_size_name'];
        ?>
        <tr class="reel_row" id="reel_row<?php if(!empty($reel_row_index)) { echo $reel_row_index; } ?>">
            <td class="text-center sno"><?php if(!empty($reel_row_index)) { echo $reel_row_index; } ?></td>
            <td class="text-center">
                <?php 
                    /*
                    if(!empty($selected_reel_name)) {
                        $selected_reel_name = str_replace("@@@", "&", $selected_reel_name);
                        echo number_format($selected_reel_name,2);
                    } */

                    if (!empty($selected_reel_name)) {
                        if (strpos($selected_reel_name, "@@@") !== false) {
                            $selected_reel_name = str_replace("@@@", "&", $selected_reel_name);
                            echo number_format((float)$selected_reel_name, 2);
                            $selected_reel_value = number_format((float)$selected_reel_name, 2);
                            $selected_reel_value = htmlspecialchars($selected_reel_name);
                        } else {
                            echo $selected_reel_name;
                            $selected_reel_value = htmlspecialchars($selected_reel_name);
                        }
                    }
                ?>
                <input type="hidden" name="reel_names[]" value='<?php if(!empty($selected_reel_value)) { echo $selected_reel_value; } ?>'>
            </td>
            <td class="text-center product_pad">
                <button class="btn btn-danger align-self-center px-2 py-1" type="button" onclick="Javascript:DeleteCreationRow('reel', '<?php if(!empty($reel_row_index)) { echo $reel_row_index; } ?>');"> <i class="fa fa-trash" aria-hidden="true"></i></button>
            </td>
        </tr>
        <?php
    }  
    if(isset($_REQUEST['delete_reel_size_id'])) {
        $delete_reel_id = $_REQUEST['delete_reel_size_id'];
        $msg = "";
        if(!empty($delete_reel_id)) {
            $reel_unique_id = "";
            $reel_unique_id = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $delete_reel_id, 'id');
            if(preg_match("/^\d+$/", $reel_unique_id)) {
                $reel_name = "";
                $reel_name = $obj->getTableColumnValue($GLOBALS['reel_table'], 'reel_id', $delete_reel_id, 'reel_name');
    
                $action = "";
                if(!empty($reel_name)) {
                    $action = "Reel Size Deleted. Value - " . $obj->encode_decode('decrypt', $reel_name);
                }
                $linked_count = 0;
                // $linked_count = $obj->GetreelLinkedCount($delete_reel_id);
                // if(empty($linked_count)) {
                    $columns = array();
                    $values = array();
                    $columns = array('deleted');
                    $values = array("'1'");
                    $msg = $obj->UpdateSQL($GLOBALS['reel_table'], $reel_unique_id, $columns, $values, $action);
                // }
                // else {
                //     $msg = "This reel is associated with other screens";
                // }
            }
        }
        echo $msg;
        exit;
    }    
    ?>