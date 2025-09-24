<?php 
	$page_title = "Product";
	include("include_user_check_and_files.php");
	$page_number = $GLOBALS['page_number']; $page_limit = $GLOBALS['page_limit'];
    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        $company_count = $obj->CompanyCount();
        if(empty($company_count)) {
            header("Location:dashboard.php");
            exit;
        }
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['product_module'];
            include("permission_check.php");
        }
    }

    $material_type=""; $product_type = "";

    $product_list = array();
	$product_list = $obj->getTableRecords($GLOBALS['product_table'], '', '','');

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title> <?php if(!empty($project_title)) { echo $project_title; } ?> - <?php if(!empty($page_title)) { echo $page_title; } ?> </title>
	<?php include "link_style_script.php"; ?>
    <script type="text/javascript" src="include/js/keyboard_control.js"></script>
    <script type="text/javascript" src="include/js/creation_module.js"></script>
    <script type="text/javascript" src="include/js/product.js"></script>

</head>	
<body>
<?php include "header.php"; ?>
<!--Right Content-->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="border card-box d-none add_update_form_content" id="add_update_form_content" ></div>
                        <div class="border card-box" id="table_records_cover">
                            <div class="card-header align-items-center">
                                <form name="table_listing_form" method="post">
                                    <div class="row justify-content-end p-2">   
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="product_type" onchange="Javascript:table_listing_records_filter()">
                                                        <option value="">Select Material Type</option>
                                                        <option value="1">Raw Material</option>
                                                        <option value="2">Finished</option>
                                                    </select>
                                                    <label>Material Type</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="material_type" onchange="Javascript:table_listing_records_filter()">
                                                        <option value="">Select Raw Material Type</option>
                                                        <option value="1">Reel</option>
                                                        <option value="2">Chemical</option>
                                                        <option value="3">Bag</option>
                                                    </select>
                                                    <label>Raw Material Type</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="search_text" style="height:34px;" placeholder="Search By Product Name" aria-label="Search" aria-describedby="basic-addon2" onkeyup="Javascript:table_listing_records_filter();">
                                                <span class="input-group-text" style="height:34px;" id="basic-addon2"><i class="bi bi-search"></i></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-12 text-end">
                                            <?php if(count($product_list) > 0) { ?>
                                                <button class="btn btn-success m-1" style="font-size:11px;" type="button" id="download_products" onClick="ProductDownload();"> <i class="fa fa-download"></i> Download </button>
                                            <?php } ?>
                                            <?php /*
                                            <button class="btn btn-primary m-1" style="font-size:11px;" type="button" onclick="Javascript:ShowModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '');"> <i class="fa fa-upload"></i> Upload </button>
                                            <button class="btn btn-dark m-1" style="font-size:11px;" type="button" onclick="Javascript:ShowModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '');"> <i class="fa fa-file"></i> Template </button>
                                            */ ?>
                                                <?php
                                                    $add_access_error = "";
                                                    if(!empty($login_staff_id)) {
                                                        $permission_action = $add_action;
                                                        include('permission_action.php');
                                                    }
                                                    if(empty($add_access_error)) { 
                                                        ?>
                                                            <button class="btn btn-danger" style="font-size:11px;" type="button" onclick="Javascript:ShowModalContent('<?php if(!empty($page_title)) { echo $page_title; } ?>', '');"> <i class="fa fa-plus-circle"></i> Add </button>   
                                                        <?php 
                                                    }
                                                ?>                                            
                                                </div>
                                        </div>
                                        <div class="col-sm-6 col-xl-8">
                                            <input type="hidden" name="page_number" value="<?php if(!empty($page_number)) { echo $page_number; } ?>">
                                            <input type="hidden" name="page_limit" value="<?php if(!empty($page_limit)) { echo $page_limit; } ?>">
                                            <input type="hidden" name="page_title" value="<?php if(!empty($page_title)) { echo $page_title; } ?>">
                                        </div>	
                                    </div>
                                </form>
                            </div>
                            <div id="table_listing_records"></div>
                        </div>
                    </div>   
                </div>
            </div>  
        </div>
    </div>          
<!--Right Content End-->
<?php include "footer.php"; ?>
<script>
    $(document).ready(function(){
        $("#product").addClass("active");
        table_listing_records_filter();
    });

    function ProductDownload() {
        var search_text = ""; var material_type = ""; var product_type = "";

        if(jQuery('select[name="material_type"]').length > 0){
            material_type = jQuery('select[name="material_type"]').val();
        }

        if(jQuery('select[name="product_type"]').length > 0){
            product_type = jQuery('select[name="product_type"]').val();
        }

        if(jQuery('input[name="search_text"]').length > 0){
            search_text = jQuery('input[name="search_text"]').val();
        }

        var post_url = "product_download.php?material_type="+ material_type + "&product_type="+ product_type + "&search_text=" + search_text;

        if(post_url != "") {
            window.open(post_url, "_self");
        }


    }
</script>