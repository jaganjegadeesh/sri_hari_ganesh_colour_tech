<?php 
	$page_title = "Current Stock Report";
	include("include_user_check_and_files.php");
	$page_number = $GLOBALS['page_number']; $page_limit = $GLOBALS['page_limit'];

    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        $company_count = $obj->CompanyCount();
        if($company_count == '0') {
            header("Location:dashboard.php");
            exit;
        }
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['reports_module'];
            include("permission_check.php");
        }
    }

    $from_date=""; $to_date="";
    $from_date = date('Y-m-d', strtotime('-7 days')); $to_date = date('Y-m-d'); $current_date = date('Y-m-d');

    if(isset($_POST['from_date'])) {
        $from_date = $_POST['from_date'];
    }
    if(isset($_POST['to_date'])) {
        $to_date = $_POST['to_date'];
    }

    $product_type ="";
    if(isset($_POST['filter_product_type'])) {
        $product_type = $_POST['filter_product_type'];
    }

    $product_id ="";
    if(isset($_POST['filter_product_id'])) {
        $product_id = $_POST['filter_product_id'];
        if(!empty($product_id))
        {
            $product_type = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'product_type');
            
        }
    }
    $material_type ="";
    if(isset($_POST['filter_material_type'])) {
        $material_type = $_POST['filter_material_type'];
    }

    $gsm_id ="";
    if(isset($_POST['filter_gsm_id'])) {
        $gsm_id = $_POST['filter_gsm_id'];
    }

    $brand_id ="";
    if(isset($_POST['filter_brand_id'])) {
        $brand_id = $_POST['filter_brand_id'];
    }

    $godown_id ="";
    if(isset($_POST['filter_godown_id'])) {
        $godown_id = $_POST['filter_godown_id'];
    }

    $reel_id ="";
    if(isset($_POST['filter_reel_id'])) {
        $reel_id = $_POST['filter_reel_id'];
    }
    $parent_reel ="";
    if(isset($_POST['filter_parent_reel'])) {
        $parent_reel = $_POST['filter_parent_reel'];
    }

    $godown_list = array();
    $godown_list = $obj->getTableRecords($GLOBALS['godown_table'], '','', '');
    $product_list = array();
    $product_list = $obj->getTableRecords($GLOBALS['product_table'], '','', '');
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


    $total_records_list = array();

    if(empty($product_id)) {
        $total_records_list = $obj->getStockProductList($product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id);
    }
    else if(!empty($product_id)) {
        $total_records_list = $obj->getStockReportList($from_date,$to_date,$product_type,$material_type,$product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$parent_reel);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title> <?php if(!empty($project_title)) { echo $project_title; } ?> - <?php if(!empty($page_title)) { echo $page_title; } ?> </title>
	<?php 
	include "link_style_script.php"; ?>
    <script type="text/javascript" src="include/js/xlsx.full.min.js"></script>
</head>	
<body>
<?php include "header.php"; ?>
<!--Right Content-->
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="border card-box d-none add_update_form_content" id="add_update_form_content" ></div>
                        <div class="border card-box" id="table_records_cover">
                            <div class="card-header align-items-center">
                                <form name="stock_report_form" method="post">
                                    <div class="row justify-content-end p-2">   
                                        <?php if(!empty($product_id)){ ?>
                                            <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                                <div class="form-group">
                                                    <div class="form-label-group in-border">
                                                        <input type="date" id="from_date" name="from_date" value="<?php if(!empty($from_date)) { echo $from_date; } ?>" onchange="Javascript:ShowStockProduct('','','','','','','',this.value,'');checkDateCheck();" class="form-control shadow-none" placeholder="" required max="<?php if(!empty($current_date)) { echo $current_date; } ?>">
                                                        <label>From Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                                <div class="form-group">
                                                    <div class="form-label-group in-border">
                                                        <input type="date" id="to_date" name="to_date" value="<?php if(!empty($to_date)) { echo $to_date; } ?>" onchange="Javascript:ShowStockProduct('','','','','','','','',this.value);checkDateCheck();" class="form-control shadow-none" placeholder="" required max="<?php if(!empty($current_date)) { echo $current_date; } ?>">
                                                        <label>To Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        } ?>
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" id="filter_product_type" name="filter_product_type" onchange="Javascript:ShowStockProduct(this.value,'','','','','','','','');">
                                                        <option value="">Select</option>
                                                        <option value="1" <?php if($product_type == '1'){ echo "selected"; } ?>>Raw Material</option>
                                                        <option value="2" <?php if($product_type == '2'){ echo "selected"; } ?>> Finished</option>
                                                    </select>
                                                    <label>Select Product Type</label>
                                                </div>
                                            </div>    
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 raw_material_type" >
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="filter_material_type" id="filter_material_type" onchange="Javascript:ShowStockProduct('',this.value,'','','','','','','');">
                                                        <option value="">Select</option>
                                                        <option value="1" <?php if($material_type == "1"){ echo "selected"; } ?>>Reel</option>
                                                        <option value="2" <?php if($material_type == "2"){ echo "selected"; } ?>>Chemical</option>
                                                        <option value="3" <?php if($material_type == "3"){ echo "selected"; } ?>>Bag</option>
                                                    </select>
                                                    <label>Raw Material Type</label>
                                                </div>
                                            </div>    
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 brand">
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="filter_brand_id" id="filter_brand_id" onchange="Javascript:ShowStockProduct('','','','',this.value,'','','','');">
                                                        <option value="">Select </option>
                                                        <?php
                                                            if (!empty($brand_list)) {
                                                                foreach ($brand_list as $data) {
                                                                    if (!empty($data['brand_id'])) {
                                                                        ?>
                                                                        <option value="<?php echo $data['brand_id']; ?>" <?php if (!empty($brand_id) && $data['brand_id'] == $brand_id) { ?>selected<?php } ?>>
                                                                            <?php if (!empty($data['brand_name'])) { echo  $obj->encode_decode('decrypt', $data['brand_name']); }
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
                                        
                                        <div class="col-lg-2 col-md-4 col-6 godown py-2 px-lg-1">
                                            <div class="form-group mb-2">
                                                <div class="form-label-group in-border mb-0">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="filter_godown_id" onchange="Javascript:ShowStockProduct('','','','','',this.value,'','','');" id="filter_godown_id">
                                                        <option value="">Select </option>
                                                        <?php
                                                            if (!empty($godown_list)) {
                                                                foreach ($godown_list as $data) {
                                                                    if (!empty($data['godown_id'])) {
                                                                        ?>
                                                                        <option value="<?php echo $data['godown_id']; ?>" <?php if (!empty($godown_id) && $data['godown_id'] == $godown_id) { ?>selected<?php } ?>>
                                                                            <?php if (!empty($data['godown_name'])) { echo  $obj->encode_decode('decrypt', $data['godown_name']); }
                                                                            ?>
                                                                        </option>
                                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                        ?>
                                                    </select>
                                                    <label>Select Godown</label>
                                                </div>
                                            </div> 
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 product">
                                            <div class="form-group mb-2">
                                                <div class="form-label-group in-border mb-0">
                                                    <select name="filter_product_id" class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width:100%!important;" onchange="Javascript:ShowStockProduct('','',this.value,'','','','','','');">
                                                        <option value="">Select</option>
                                                        <?php
                                                            if(!empty($product_list)) {
                                                                foreach($product_list as $data) {
                                                                    if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                                                                        ?>
                                                                        <option value="<?php echo $data['product_id']; ?>" data-material_type="<?php echo $data['material_type']; ?>" <?php if(!empty($product_id) && $product_id == $data['product_id']) { ?>selected<?php } ?>>
                                                                            <?php
                                                                                if(!empty($data['product_name']) && $data['product_name'] != $GLOBALS['null_value']) {
                                                                                    echo $obj->encode_decode('decrypt', $data['product_name']);
                                                                                }
                                                                            ?>
                                                                        </option>
                                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                        ?>
                                                    </select>
                                                    <label>Select Product</label>
                                                </div>
                                            </div> 
                                        </div> 
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 gsm">
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="Javascript:ShowStockProduct('','','',this.value,'','','','','');" name="filter_gsm_id" id="filter_gsm_id">
                                                        <option value="">Select </option>
                                                        <?php
                                                            if (!empty($gsm_list)) {
                                                                foreach ($gsm_list as $data) {
                                                                    if (!empty($data['gsm_id'])) {
                                                                        ?>
                                                                        <option value="<?php echo $data['gsm_id']; ?>" <?php if (!empty($gsm_id) && $data['gsm_id'] == $gsm_id) { ?>selected<?php } ?>>
                                                                            <?php if (!empty($data['gsm_name'])) { echo  $obj->encode_decode('decrypt', $data['gsm_name']); }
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
                                       
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1 reel">
                                            <div class="form-group mb-2">
                                                <div class="form-label-group in-border mb-0">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="filter_reel_id" onchange="Javascript:ShowStockProduct('','','','','','',this.value,'','');" id="filter_reel_id">
                                                        <option value="">Select </option>
                                                        <?php
                                                            if (!empty($reel_list)) {
                                                                foreach ($reel_list as $data) {
                                                                    if (!empty($data['reel_id'])) {
                                                                        ?>
                                                                        <option value="<?php echo $data['reel_id']; ?>" <?php if (!empty($reel_id) && $data['reel_id'] == $reel_id) { ?>selected<?php } ?>>
                                                                            <?php if (!empty($data['reel_name'])) { echo  $obj->encode_decode('decrypt', $data['reel_name']); }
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

                                        <input type="hidden" name="filter_parent_reel">
                                        <div class="col-lg-3 col-md-3 col-6 py-2 px-lg-1">
                                            <button class="btn btn-danger float-end" style="font-size:11px;" type="button" onclick="ExportToExcel();"> <i class="fa fa-download"></i> Excel</button>
                                            <?php /* if($material_type == '1' && !empty($parent_reel)) { } else { */?>
                                                <button class="btn btn-success " style="font-size:11px;" type="button" onClick="window.open('reports/rpt_current_stock_report.php?from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>&filter_product_id=<?php if(!empty($product_id)) { echo $product_id; } ?>&filter_product_type=<?php if(!empty($product_type)) { echo $product_type; } ?>&filter_material_type=<?php if(!empty($material_type)) { echo $material_type; } ?>&filter_reel_id=<?php if(!empty($reel_id)) { echo $reel_id; } ?>&filter_brand_id=<?php if(!empty($brand_id)) { echo $brand_id; } ?>&filter_gsm_id=<?php if(!empty($gsm_id)) { echo $gsm_id; } ?>&filter_godown_id=<?php if(!empty($godown_id)) { echo $godown_id; } ?>&filter_parent_reel=<?php if(!empty($parent_reel)) { echo $parent_reel; } ?>&from=')"> <i class="fa fa-print"></i> Print </button>
                                            <?php /* } */ ?>
                                        </div>
                                        <?php if(!empty($product_id)) { ?>
                                            <div class="col-lg-2 col-md-3 col-6 py-2 px-lg-1">
                                                <?php
                                                    if(!empty($product_id) && empty($parent_reel)) {
                                                ?>
                                                <button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('current_stock_report.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> Back </button>
                                                <?php } ?>
                                                <?php
                                                    if(!empty($parent_reel)) {
                                                ?>
                                                <button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="Javascript:ShowStockProduct('1','1','<?php if(!empty($product_id)) { echo $product_id; } ?>','','','','','','');"> <i class="fa fa-arrow-circle-o-left"></i> Backs </button>
                                                <?php } ?>                                                
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div>
                                        <input type="hidden" name="page_number" value="<?php if(!empty($page_number)) { echo $page_number; } ?>">
                                        <input type="hidden" name="page_limit" value="<?php if(!empty($page_limit)) { echo $page_limit; } ?>">
                                        <input type="hidden" name="page_title" value="<?php if(!empty($page_title)) { echo $page_title; } ?>">
                                    </div>	
                                </form>
                            </div>
                            <div class="row">
                                <div class="table-responsive">
                                    <?php if(empty($product_id)) { ?>
                                        <table class="table table-bordered nowrap cursor text-center smallfnt" id="tbl_stock_report">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th colspan="4" class="text-center fw-bold">Product Overall Stock <?php if(!empty($from_date)){ echo " ( " .date('d-m-Y',strtotime($from_date )) ." to ". date('d-m-Y',strtotime($to_date )). " )"; }?></th>
                                                </tr>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Brand</th>
                                                    <th>Product Name</th>
                                                    <th>Current Stock</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $total_stock = 0; $sno = 1;
                                                    if(!empty($total_records_list)) { 
                                                        foreach($total_records_list as $key => $data) {
                                                            $inward_unit = 0; $outward_unit = 0;
                                                            $inward_unit = $obj->getInwardQtyStock('',$godown_id,$data['product_id'],'',$gsm_id,$reel_id,'',$brand_id,$material_type,$product_type);

                                                            $outward_unit = $obj->getOutwardQtyStock('',$godown_id,$data['product_id'],'',$gsm_id,$reel_id,'',$brand_id,$material_type,$product_type);
                                                            
                                                            $current_stock_unit = 0; $current_stock_subunit = 0;
                                                            $current_stock_unit = $inward_unit - $outward_unit;
                                                            $current_stock_unit = number_format($current_stock_unit, 2);
                                                            $current_stock_unit = str_replace(",", "", $current_stock_unit);

                                                            $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'unit_name');
                                                            $unit_name = $obj->encode_decode('decrypt',$unit_name);
                                                            // $material_type = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'material_type');                                                            
                                                            // $unit_contains = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'sub_unit_contains');
                                                            // if($material_type == "1"){
                                                            //      $current_stock_unit = $current_stock_unit / $unit_contains;   
                                                            // }
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $sno++; ?></td>
                                                                <td>
                                                                    <?php
                                                                        $brand_name = "";
                                                                        if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                                                                            $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'],'brand_id',$data['brand_id'],'brand_name');
                                                                            echo $obj->encode_decode('decrypt', $brand_name);
                                                                        } else { 
                                                                            echo "-";
                                                                        }
                                                                    ?>
                                                                </td>
                                                                <td onclick="Javascript:ShowStockProduct('<?php echo $data['product_type']; ?>','<?php echo $data['material_type']; ?>','<?php if(!empty($data['product_id'])) { echo $data['product_id']; } ?>','','','','','','');" style="cursor:pointer!important;">
                                                                    <?php
                                                                        $product_name = "";
                                                                        if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                                                                            $product_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'product_name');
                                                                            echo $obj->encode_decode('decrypt', $product_name);
                                                                        }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                        echo $current_stock_unit.' '.$unit_name;
                                                                        $total_stock += $current_stock_unit;
                                                                    ?>
                                                                </td>
                                                            </tr>
                                                            <?php 
                                                        } 
                                                        ?>
                                                        <tr class="fw-bold">
                                                            <th colspan="3" class="text-end">Total</th>
                                                            <th><?php echo $total_stock; ?> Units</th>
                                                        </tr>
                                                        <?php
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
                                    <?php } 
                                    else
                                    {   ?>
                                            <table class="table table-bordered nowrap text-center smallfnt" id="tbl_stock_report">
                                                <thead style="font-size:13px!important;font-weight:bold!important;">
                                                    <tr style="vertical-align:middle!important;">
                                                        <th colspan="11" style="font-size:18px;">
                                                            <?php
                                                                $inward_unit = 0; $outward_unit = 0;
                                                                
                                                                $inward_unit = $obj->getInwardQty('','',$product_id,'','','','','','','');
                                                                $outward_unit = $obj->getOutwardQty('','',$product_id,'','','','','','','');
                                                               
                                                                $current_stock_unit = 0;
                                                                $current_stock_unit = $inward_unit - $outward_unit;
                                                                $current_stock_unit = number_format($current_stock_unit, 2);
                                                                $current_stock_unit = str_replace(",", "", $current_stock_unit);
                                                                $current_stock = 0; $unit_name = ""; $stock_unit_name = "";
                                                                $current_stock = $current_stock_unit;
                                                                $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'unit_name');
                                                                if($unit_name != $GLOBALS['null_value']) {
                                                                    $unit_name = $obj->encode_decode('decrypt', $unit_name);
                                                                }
                                                                $gsm_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'gsm_name');
                                                                if(!empty($gsm_name))
                                                                {
                                                                    $gsm_name = $obj->encode_decode("decrypt",$gsm_name);
                                                                }
                                                                $reel_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'reel_name');
                                                                if(!empty($reel_name))
                                                                {
                                                                    $reel_name = $obj->encode_decode("decrypt",$reel_name);
                                                                }
                                                                $case_contain = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$product_id,'sub_unit_contains');
                                                                if(empty($case_contain) || $case_contain == $GLOBALS['null_value']) {
                                                                    $case_contain = 1;
                                                                }
                                                                
                                                                if(!empty($product_id)) {
                                                                    $product_name = "";
                                                                    $product_name = $obj->GetTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'product_name');
                                                                    echo 'Product - '.$obj->encode_decode('decrypt', $product_name);
                                                                }
                                                            ?>
                                                            <?php if(empty($stock_type)) { ?>
                                                            <span class="ms-auto" style="font-size:13px;"><?php echo $product_type == '2' ? " (GSM  : ".$gsm_name." Reel  : ".$reel_name.")" : ''; ?></span>
                                                            <?php } ?>
                                                        </th>
                                                    </tr>
                                                    <tr class="bg-success" style="vertical-align:middle!important;">
                                                        <th>S.No</th>
                                                        <th>Date / Bill no</th>
                                                        <th>Type</th>
                                                        <th>Godown</th>
                                                        <?php if($product_type == '1') { ?>
                                                            <th>Reel</th>
                                                            <th>GSM</th>
                                                            <th>Size</th>
                                                        <?php } else if($product_type == '2') { ?>
                                                            <th>Brand</th>
                                                        <?php } ?>
                                                        <th>Party</th>
                                                        <?php if(($product_type == '1' && $material_type == '1') && empty($parent_reel)) { ?>
                                                            <th>Current Stock</th>
                                                        <?php } else { ?>
                                                            <th>Inward Unit</th>
                                                            <th>Outward Unit</th>
                                                        <?php } ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $total_inward = 0; $total_outward = 0;
                                                        $total_product_stock = 0;
                                                        if(!empty($total_records_list)) { 
                                                            // print_r($total_records_list);
                                                            foreach($total_records_list as $key => $data) {
                                                                $stock_unit_name = $obj->GetTableColumnValue($GLOBALS['unit_table'],'unit_id',$data['unit_id'],'unit_name');
                                                                $stock_unit_name = $obj->encode_decode("decrypt", $stock_unit_name);
                                                                $product_unit_id = $obj->GetTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'unit_id');
                                                                $product_subunit_id = $obj->GetTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'sub_unit_id');
                                                                $unit_contains = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'sub_unit_contains');
                                                                $reel_current_weight = $obj->ParentReelNoCurrentWeight($data['reel_no'],'','');
                                                                if($product_unit_id == $data['unit_id']){
                                                                    $total_product_stock += $reel_current_weight; 
                                                                }else if($product_subunit_id == $data['unit_id']){
                                                                    $total_product_stock += $reel_current_weight / $unit_contains; 
                                                                }
                                                                // if($material_type == "1"){
                                                                //      $current_stock_unit = $current_stock_unit / $unit_contains;   
                                                                // }                                                                
                                                                if(($product_type == '1' && $material_type == '1') && empty($parent_reel)) { ?>
                                                                    <tr>
                                                                        <th><?php echo $key+1; ?></th>
                                                                        <th>
                                                                            <?php 
                                                                                if(!empty($data['stock_date'])) {
                                                                                    echo date('d-m-Y', strtotime($data['stock_date']));
                                                                                    if(!empty($data['remarks']) && $data['remarks'] != $GLOBALS['null_value']) {
                                                                                    echo "<br>".$data['remarks'];
                                                                                    }
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                        <th>
                                                                            <?php 
                                                                                if(!empty($data['stock_type'])) {
                                                                                    echo $data['stock_type'];
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                        <th>
                                                                            <?php
                                                                                if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                                                                                    $godown_name = "";
                                                                                    $godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'],'godown_id',$data['godown_id'],'godown_name');
                                                                                    $godown_name = $obj->encode_decode('decrypt',$godown_name);
                                                                                    echo $godown_name;
                                                                                }
                                                                                else {
                                                                                    echo '-';
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                        <?php if($product_type == '1') { ?>
                                                                            <th <?php if(($data['stock_type'] == 'Purchase Entry' || $data['stock_type'] == 'Grinding') && $data['material_type'] == '1') { ?> onclick="setParentReelFilter('<?php if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) { echo $data['reel_no']; } ?>')" <?php } ?>>
                                                                                <?php if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) {
                                                                                    echo $data['reel_no'];
                                                                                }  else {
                                                                                    echo '-';
                                                                                }  ?>
                                                                            </th>
                                                                            <th>
                                                                                <?php $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'],'gsm_id',$data['gsm_id'],'gsm_name');
                                                                                if(!empty($gsm_name)) {
                                                                                    echo $obj->encode_decode("decrypt",$gsm_name);
                                                                                } else {
                                                                                    echo '-';
                                                                                } ?>
                                                                            </th>
                                                                            <th>
                                                                                <?php $size_name = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$data['reel_id'],'reel_name');
                                                                                if(!empty($size_name)) {
                                                                                    echo $obj->encode_decode("decrypt",$size_name);
                                                                                } else {
                                                                                    echo '-';
                                                                                }  ?>
                                                                            </th>
                                                                        <?php } ?>
                                                                        <?php if($product_type == '2') {  ?>
                                                                            <th>
                                                                                <?php if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                                                                                    $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'],'brand_id',$data['brand_id'],'brand_name');
                                                                                    echo $obj->encode_decode('decrypt', $brand_name);
                                                                                } else { 
                                                                                    echo "-";
                                                                                } ?>
                                                                            </th>
                                                                        <?php } ?>
                                                                        <th>
                                                                            <?php
                                                                                if(!empty($data['party_id']) && $data['party_id'] != $GLOBALS['null_value']) {
                                                                                    $party_name = "";
                                                                                    $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $data['party_id'], 'name_mobile_city');
                                                                                    
                                                                                    if(!empty($party_name) && $party_name != $GLOBALS['null_value']) {
                                                                                        echo $obj->encode_decode('decrypt', $party_name);
                                                                                    }
                                                                                    else {
                                                                                        echo '-';
                                                                                    }
                                                                                }
                                                                                else {
                                                                                    echo '-';
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                        <th>
                                                                            <?php 
                                                                                echo $reel_current_weight;
                                                                                if($data['stock_type'] == 'Purchase Entry' && $data['material_type'] == '1') { 
                                                                                    echo "Ton";
                                                                                }else{
                                                                                    echo "Kg";
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                    </tr>

                                                                <?php } else {
                                                                    if($data['material_type'] == '1') {
                                                                        if(!empty($unit_list)){
                                                                            if($data['unit_id'] == $unit_list[0]['unit_id']) {
                                                                                if($data['inward_unit'] != $GLOBALS['null_value'] && !empty($data['inward_unit'])) {
                                                                                    $data['inward_unit'] = $data['inward_unit'] * (float)$case_contain;
                                                                                }
                                                                                if($data['outward_unit'] != $GLOBALS['null_value'] && !empty($data['outward_unit'])) {
                                                                                    $data['outward_unit'] = $data['outward_unit'] * (float)$case_contain;
                                                                                }
                                                                            }
                                                                            
                                                                        }
                                                                        $stock_unit_name = "Kg";
                                                                        
                                                                    }

                                                                ?>
                                                                    <tr>
                                                                        <th><?php echo $key+1; ?></th>
                                                                        <th>
                                                                            <?php 
                                                                                if(!empty($data['stock_date'])) {
                                                                                    echo date('d-m-Y', strtotime($data['stock_date']));
                                                                                    if(!empty($data['remarks']) && $data['remarks'] != $GLOBALS['null_value']) {
                                                                                    echo "<br>".$data['remarks'];
                                                                                    }
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                        <th>
                                                                            <?php 
                                                                                if(!empty($data['stock_type'])) {
                                                                                    echo $data['stock_type'];
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                        <th>
                                                                            <?php
                                                                                if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                                                                                    $godown_name = "";
                                                                                    $godown_name = $obj->getTableColumnValue($GLOBALS['godown_table'],'godown_id',$data['godown_id'],'godown_name');
                                                                                    $godown_name = $obj->encode_decode('decrypt',$godown_name);
                                                                                    echo $godown_name;
                                                                                }
                                                                                else {
                                                                                    echo '-';
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                        <?php if($product_type == '1') { ?>
                                                                            <th <?php if($data['stock_type'] == 'Purchase Entry' && $data['material_type'] == '1') { ?> onclick="setParentReelFilter('<?php if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) { echo $data['reel_no']; } ?>')" <?php } ?>>
                                                                                <?php if(!empty($data['reel_no']) && $data['reel_no'] != $GLOBALS['null_value']) {
                                                                                    echo $data['reel_no'];
                                                                                }  else {
                                                                                    echo '-';
                                                                                }  ?>
                                                                            </th>
                                                                            <th>
                                                                                <?php $gsm_name = $obj->getTableColumnValue($GLOBALS['gsm_table'],'gsm_id',$data['gsm_id'],'gsm_name');
                                                                                if(!empty($gsm_name)) {
                                                                                    echo $obj->encode_decode("decrypt",$gsm_name);
                                                                                } else {
                                                                                    echo '-';
                                                                                } ?>
                                                                            </th>
                                                                            <th>
                                                                                <?php $size_name = $obj->getTableColumnValue($GLOBALS['reel_table'],'reel_id',$data['reel_id'],'reel_name');
                                                                                if(!empty($size_name)) {
                                                                                    echo $obj->encode_decode("decrypt",$size_name);
                                                                                } else {
                                                                                    echo '-';
                                                                                }  ?>
                                                                            </th>
                                                                        <?php } ?>
                                                                        <?php if($product_type == '2') {  ?>
                                                                            <th>
                                                                                <?php if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                                                                                    $brand_name = $obj->getTableColumnValue($GLOBALS['brand_table'],'brand_id',$data['brand_id'],'brand_name');
                                                                                    echo $obj->encode_decode('decrypt', $brand_name);
                                                                                } else { 
                                                                                    echo "-";
                                                                                } ?>
                                                                            </th>
                                                                        <?php } ?>
                                                                        <th>
                                                                            <?php
                                                                                if(!empty($data['party_id']) && $data['party_id'] != $GLOBALS['null_value']) {
                                                                                    $party_name = "";
                                                                                    $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $data['party_id'], 'name_mobile_city');
                                                                                    
                                                                                    if(!empty($party_name) && $party_name != $GLOBALS['null_value']) {
                                                                                        echo $obj->encode_decode('decrypt', $party_name);
                                                                                    }
                                                                                    else {
                                                                                        echo '-';
                                                                                    }
                                                                                }
                                                                                else {
                                                                                    echo '-';
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                        <th>
                                                                            <?php
                                                                                if($data['inward_unit'] != $GLOBALS['null_value'] && !empty($data['inward_unit'])) {
                                                                                    $total_inward += $data['inward_unit'];
                                                                                    echo $data['inward_unit'] . " ".$stock_unit_name;
                                                                                } else {
                                                                                    echo '-';
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                        <th>
                                                                            <?php
                                                                                if($data['outward_unit'] != $GLOBALS['null_value'] && !empty($data['outward_unit'])) {
                                                                                    $total_outward += $data['outward_unit'];
                                                                                    echo $data['outward_unit']. " ".$stock_unit_name;
                                                                                } else {
                                                                                    echo '-';
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                    </tr>
                                                                <?php }
                                                            } 
                                                            ?>
                                                            <?php if(($product_type == '1' && $material_type == '1') && empty($parent_reel)) { 
                                                                ?>
                                                                <tr>
                                                                    <th colspan="<?php echo $product_type == '1' ? '7' : '6'; ?>" class="text-end">Current Stock &ensp;</th>
                                                                    <th>-
                                                                    </th>
                                                                    <th>
                                                                        <?php echo $total_product_stock ?> Ton
                                                                    </th>
                                                                </tr>
                                                            <?php
                                                            } else { ?>
                                                                <tr>
                                                                    <th colspan="<?php echo $product_type == '1' ? '8' : '6'; ?>" class="text-end">Total &ensp;</th>
                                                                    <th><?php if(!empty($total_inward)){ echo number_format($total_inward,2); } ?></th>
                                                                    <th><?php if(!empty($total_outward)){ echo number_format($total_outward,2); } else { echo '-';  } ?></th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="<?php echo $product_type == '1' ? '8' : '6'; ?>" class="text-end">Current Stock &ensp;</th>
                                                                    <th>
                                                                        <?php
                                                                            if($total_inward > $total_outward)
                                                                            {
                                                                                $total_stock = $total_inward - $total_outward;
                                                                                if(!empty($total_stock))
                                                                                {
                                                                                    echo number_format($total_stock,2). " ".$stock_unit_name;
                                                                                } 
                                                                            } else {
                                                                                    echo '-';
                                                                                }
                                                                        ?>
                                                                    </th>
                                                                    <th>
                                                                        <?php
                                                                            if($total_outward > $total_inward)
                                                                            {
                                                                                $total_stock =  $total_outward - $total_inward;
                                                                                if(!empty($total_stock))
                                                                                {
                                                                                    echo number_format($total_stock,2). " ".$stock_unit_name;
                                                                                } 
                                                                            } else {
                                                                                    echo '-';
                                                                                }
                                                                        ?>
                                                                    </th>
                                                                </tr>
                                                            <?php }
                                                        } 
                                                        else {
                                                    ?>
                                                            <tr>
                                                                <td colspan="8" class="text-center">Sorry! No records found</td>
                                                            </tr>
                                                    <?php 
                                                        } 
                                                    ?>
                                                </tbody>
                                            </table>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>          
<!--Right Content End-->
<?php include "footer.php"; ?>
<script src="include/select2/js/select2.min.js"></script>
<script src="include/select2/js/select.js"></script>
<script>
    $(document).ready(function(){
        $("#currentstockreport").addClass("active");
        table_listing_records_filter();
    });
</script>


<script type="text/javascript">
    function getReport() {
        if(jQuery('form[name="stock_report_form"]').length > 0) {
            jQuery('form[name="stock_report_form"]').submit();
        }
    }
    function setParentReelFilter(parent_reel) {
        if(jQuery('input[name="filter_parent_reel"]').length > 0) {
            jQuery('input[name="filter_parent_reel"]').val(parent_reel);
        }   

        getReport();
    }
    function ShowStockProduct(product_type,material_type,product_id,gsm_id,brand_id,godown_id,reel_id,from_date,to_date) {
        if(product_type != '')
        {
            if(jQuery('select[name="filter_product_type"]').length > 0) {
                jQuery('select[name="filter_product_type"]').val(product_type);
            }   
        }
        if(material_type != '')
        {
            if(jQuery('select[name="filter_material_type"]').length > 0) {
                jQuery('select[name="filter_material_type"]').val(material_type);
            }   
        }

        if(gsm_id != '')
        {
            if(jQuery('select[name="filter_gsm_id"]').length > 0) {
                jQuery('select[name="filter_gsm_id"]').val(gsm_id);
            }   
        }
        
        if(brand_id != '')
        {
            if(jQuery('select[name="filter_brand_id"]').length > 0) {
                jQuery('select[name="filter_brand_id"]').val(brand_id);
            }
        }
        
        if(godown_id !='')
        {
            if(jQuery('select[name="filter_godown_id"]').length > 0) {
                jQuery('select[name="filter_godown_id"]').val(godown_id);
            }   
        }
        
        if(reel_id !='')
        {
            if(jQuery('select[name="filter_reel_id"]').length > 0) {
                jQuery('select[name="filter_reel_id"]').val(reel_id);
            }   
        }
        if(product_id !='')
        {
            if(jQuery('select[name="filter_product_id"]').length > 0) {
                jQuery('select[name="filter_product_id"]').val(product_id);
                var material = jQuery('select[name="filter_product_id"] option:selected').attr('data-material_type');
                jQuery('select[name="filter_material_type"]').val(material);

            }   
        }
        
        if(from_date != '')
        {
            if(jQuery('input[name="filter_from_date"]').length > 0) {
                jQuery('input[name="filter_from_date"]').val(from_date);
            }   
        }
        
        if(to_date != '')
        {
            if(jQuery('input[name="filter_to_date"]').length > 0) {
                jQuery('input[name="filter_to_date"]').val(to_date);
            }   
        }
        getReport();
    }
    $(document).ready(function(){

        var product_type =""; var material_type =""; var gstm_id =""; var reel_id ="";
        if(jQuery('select[name="filter_product_type"]').length > 0) {
            product_type = jQuery('select[name="filter_product_type"]').val();
        }   
    
        if(jQuery('select[name="filter_material_type"]').length > 0) {
            material_type = jQuery('select[name="filter_material_type"]').val();
        } 
        if(jQuery('select[name="filter_reel_id"]').length > 0) {
            reel_id = jQuery('select[name="filter_reel_id"]').val();
        } 
        if(jQuery('select[name="filter_gsm_id"]').length > 0) {
            gsm_id = jQuery('select[name="filter_gsm_id"]').val();
        } 
        if(product_type == '1')
        {
            jQuery('.brand').addClass('d-none');
            jQuery('.raw_material_type').removeClass('d-none');
            if(material_type == '1')
            {
                jQuery('.reel').removeClass('d-none');
                jQuery('.gsm').removeClass('d-none');
            }
            else
            {
                jQuery('.reel').addClass('d-none');
                jQuery('.gsm').addClass('d-none');
                if(reel_id != '')
                {
                    if(jQuery('select[name="filter_reel_id"]').length > 0) {
                        jQuery('select[name="filter_reel_id"]').val('').trigger('change');
                    }   
                }
                if(gsm_id !='')
                {
                    if(jQuery('select[name="filter_gsm_id"]').length > 0) {
                        jQuery('select[name="filter_gsm_id"]').val('').trigger('change');
                    }   
                }
            }
        }
        else
        {
            if(material_type !='')
            {
                if(jQuery('select[name="filter_material_type"]').length > 0) {
                    jQuery('select[name="filter_material_type"]').val('').trigger('change');
                }
                
            } 
            jQuery('.raw_material_type').addClass('d-none');
            jQuery('.brand').removeClass('d-none');
            jQuery('.reel').removeClass('d-none');
            jQuery('.gsm').removeClass('d-none');
        }
    });
</script>

<script>
    function ExportToExcel(type, fn, dl) {
        var elt = document.getElementById('tbl_stock_report');
        var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
        return dl ?
        XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
        XLSX.writeFile(wb, fn || ('stock_report.' + (type || 'xlsx')));
        window.open("stock_report.php","_self");
    }
</script>