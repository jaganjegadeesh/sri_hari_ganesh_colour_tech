<?php 
	$page_title = "Production Report";
	include("include_user_check_and_files.php");
	$page_number = $GLOBALS['page_number']; $page_limit = $GLOBALS['page_limit'];
    $login_staff_id = "";
    if(isset($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id']) && !empty($_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'])) {
        if(!empty($GLOBALS['user_type']) && $GLOBALS['user_type'] != $GLOBALS['admin_user_type']) {
            $login_staff_id = $_SESSION[$GLOBALS['site_name_user_prefix'].'_user_id'];
            $permission_module = $GLOBALS['reports_module'];
            include("permission_check.php");
        }
    }

    $from_date=""; $to_date=""; $product_id = ""; $reel_no = ""; $reel_id = ""; $open_weight = 0; $product_type = '1';  $total_records_list = array();
    
    $from_date = date('Y-m-d', strtotime('-7 days')); $to_date = date('Y-m-d');
    $current_date = date('Y-m-d');

    if(isset($_POST['from_date'])) {
        $from_date = $_POST['from_date'];
    }
    
    if(isset($_POST['to_date'])) {
        $to_date = $_POST['to_date'];
    }

    if(isset($_POST['product_id'])) {
        $product_id = $_POST['product_id'];
    }

    if(isset($_POST['reel_no'])) {
        $reel_no = $_POST['reel_no'];
    }
    if(isset($_POST['reel_id'])) {
        $reel_id = $_POST['reel_id'];
    }
    if(isset($_POST['open_weight'])) {
        $open_weight = $_POST['open_weight'];
    }
    if(isset($_POST['product_type'])) {
        $product_type = $_POST['product_type'];
    }
    $case_contain = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id,'sub_unit_contains');

    $product_list = array(); $report_list = array();
    $product_list = $obj->getProductionProductList($product_id, $from_date, $to_date);
    // print_r($product_list);
    $report_list = $obj->getProductionProductReportList($from_date, $to_date, $product_id, $reel_no);
    $unit_list = array();
    $unit_list = $obj->getUnitTableRecords($GLOBALS['unit_table'], 'bill_company_id', $GLOBALS['bill_company_id']);
    if(empty($product_id) && $product_type == '2') {
        $total_records_list = $obj->getFinishedProductReportList('2',$product_id, $from_date, $to_date);
        $product_list = $obj->getFinishedProductReportList('2','', '','');
    } else if(!empty($product_id) && $product_type == '2'){
        $product_list = $obj->getFinishedProductReportList('2','', '','');
        $total_records_list = $obj->getProductionFinishedReportList($from_date,$to_date,'2',$product_id);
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
                            <form name="production_report_form" method="POST">
                                <div class="card-header align-items-center">
                                    <div class="row justify-content-end p-2">   
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                            <div class="form-group">
                                                <div class="form-label-group in-border mb-0">
                                                    <select class="select2 select2-danger" name="product_type" onchange="Javascript:ProductTypeChange(this.value);" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                                        <option value="1" <?php if(!empty($product_type) && $product_type == '1') { echo 'selected'; } ?>>Raw Material</option>
                                                        <option value="2" <?php if(!empty($product_type) && $product_type == '2') { echo 'selected'; } ?>>Finished</option>
                                                    </select>
                                                    <label>Select Product Type </label>
                                                </div>
                                            </div> 
                                        </div>
                                        <!-- <?php print_r($_POST);?> -->
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <input type="date" id="from_date" name="from_date" value="<?php if(!empty($from_date)) { echo $from_date; } ?>" onchange="checkDateCheck();Javascript:getOverallReport();"class="form-control shadow-none" placeholder="" max="<?php if(!empty($current_date)) { echo $current_date; } ?>">
                                                    <label>From Date</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <input type="date" id="to_date" name="to_date"  value="<?php if(!empty($to_date)) { echo $to_date; } ?>" onchange="checkDateCheck();Javascript:getOverallReport();" class="form-control shadow-none" placeholder="" max="<?php if(!empty($current_date)) { echo $current_date; } ?>">
                                                    <label>To Date</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                            <div class="form-group">
                                                <div class="form-label-group in-border mb-0">
                                                    <select class="select2 select2-danger" name="product_id" onchange="Javascript:getOverallReport(this.value);" data-dropdown-css-class="select2-danger" style="width: 100%;">
                                                        <option value="">Select Product</option>    
                                                        <?php  if(!empty($product_type) && $product_type != '2') {
                                                            if(!empty($product_list)) { 
                                                                $previous_product_id = "";
                                                                foreach($product_list as $data) { 
                                                                    if(!empty($data['product_id']) && $previous_product_id != $data['product_id']) { ?>
                                                                        <option value="<?php if(!empty($data['product_id'])) { echo $data['product_id']; } ?>" <?php if(!empty($product_id) && $product_id == $data['product_id']) { echo "selected"; } ?>><?php if(!empty($data['product_name'])) { echo $obj->encode_decode('decrypt', $data['product_name']); } ?></option>
                                                                <?php } 
                                                                    $previous_product_id = $data['product_id']; 
                                                                } 
                                                            } 
                                                        } else { 
                                                            foreach($product_list as $data) { ?>
                                                                <option value="<?php if(!empty($data['product_id'])) { echo $data['product_id']; } ?>" <?php if(!empty($product_id) && $product_id == $data['product_id']) { echo "selected"; } ?>><?php if(!empty($data['product_name'])) { echo $obj->encode_decode('decrypt', $data['product_name']); } ?></option>
                                                            <?php } 
                                                        } ?>
                                                    </select>
                                                    <label>Select Product </label>
                                                </div>
                                            </div> 
                                        </div> 
                                        <?php if(!empty($product_type) && $product_type != '2') { ?>
                                            <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                                <div class="form-group">
                                                    <div class="form-label-group in-border mb-0">
                                                        <select class="select2 select2-danger" name="reel_no" onchange="ReelChange();"  data-dropdown-css-class="select2-danger" style="width: 100%;">
                                                            <option value="">Select Reel Number</option>    
                                                            <?php if(!empty($product_list)) { 
                                                                $previous_reel_no = "";
                                                                foreach($product_list as $data) { 
                                                                    if(!empty($data['reel_no']) && $previous_reel_no != $data['reel_no']) { ?>
                                                                        <option value="<?php if(!empty($data['reel_no'])) { echo $data['reel_no']; } ?>" data-product_id="<?php if(!empty($data['product_id'])) { echo $data['product_id']; } ?>" data-reel_id="<?php if(!empty($data['reel_id'])) { echo $data['reel_id']; } ?>" data-open_weight="<?php if(!empty($data['total_inward'])) { echo $data['total_inward']; } ?>" <?php if(!empty($reel_no) && $reel_no == $data['reel_no']) { echo "selected"; } ?>><?php if(!empty($data['reel_no'])) { echo  $data['reel_no']; } ?></option>
                                                                <?php } 
                                                                    $previous_reel_no = $data['reel_no']; 
                                                                } ?>
                                                            <?php  } ?>
                                                        </select>
                                                        <label>Select Reel Number </label>
                                                    </div>
                                                </div> 
                                            </div> 
                                        <?php } ?>
                                        <input type="hidden" name="reel_id" value="<?php if(!empty($reel_id)) { echo $reel_id; } ?>">
                                        <input type="hidden" name="open_weight" value="<?php if(!empty($open_weight)) { echo $open_weight; } ?>">
                                        <div class="col-lg-2 col-6 py-2 px-lg-1 text-end">
                                            <button class="btn btn-danger" style="font-size:11px;" type="button" onclick="ExportToExcel();"> <i class="fa fa-download"></i> Excel</button>
                                             <button class="btn btn-success" style="font-size:11px;" type="button" onClick="window.open('reports/rpt_production_report.php?from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>&filter_product_id=<?php if(!empty($product_id)) { echo $product_id; } ?>&filter_product_type=<?php if(!empty($product_type)) { echo $product_type; } ?>&filter_reel_no=<?php if(!empty($reel_no)) { echo $reel_no; } ?>&filter_reel_id=<?php if(!empty($reel_id)) { echo $reel_id; } ?>&filter_open_weight=<?php if(!empty($open_weight)) { echo $open_weight; } ?>&from=')"> <i class="fa fa-print"></i> Print </button>
                                        </div> 
                                        <div>
                                            <input type="hidden" name="page_number" value="<?php if(!empty($page_number)) { echo $page_number; } ?>">
                                            <input type="hidden" name="page_limit" value="<?php if(!empty($page_limit)) { echo $page_limit; } ?>">
                                            <input type="hidden" name="page_title" value="<?php if(!empty($page_title)) { echo $page_title; } ?>">
                                        </div>	
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="table-responsive">
                                        <?php  if(!empty($product_type) && $product_type == '1') {
                                            if(empty($reel_no)) { ?>
                                                <table class="table table-bordered nowrap cursor text-center smallfnt" id="tbl_production_report">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Reel Number</th>
                                                            <th>Weight</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if(!empty($product_list)) { 
                                                            $total = 0; $previous_product_id = "";
                                                            foreach($product_list as $key => $data) { 
                                                                if(!empty($data['product_id']) && $previous_product_id != $data['product_id']) { ?>
                                                                    <tr>
                                                                    <td colspan="3"><?php if(!empty($data['product_name'])) { echo $obj->encode_decode('decrypt', $data['product_name']); } ?> </td> 
                                                                    </tr>
                                                                <?php } ?>
                                                                <tr onclick="Javascript:getOverallReport('<?php if(!empty($data['product_id'])) { echo $data['product_id']; } ?>','<?php if(!empty($data['reel_no'])) { echo $data['reel_no']; } ?>','<?php if(!empty($data['reel_id'])) { echo $data['reel_id']; } ?>','<?php if(!empty($data['total_inward'])) { echo $data['total_inward']; } ?>');">
                                                                    <td><?php echo $key+1; ?></td>
                                                                    <td>
                                                                        <?php if(!empty($data['reel_no'])) { echo $data['reel_no']; } ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php if(!empty($data['total_inward'])) { 
                                                                            echo $data['total_inward']; 
                                                                            $total += $data['total_inward'];
                                                                        } else { 
                                                                            echo '-'; 
                                                                        } ?>
                                                                    </td>
                                                                </tr>
                                                            <?php $previous_product_id = $data['product_id']; } ?>
                                                            <tr>
                                                                <td colspan="2" class="text-end"><strong>Total Weight</strong></td>
                                                                <td><strong><?php echo $total; ?></strong></td>
                                                            </tr>
                                                        <?php } else { ?>
                                                            <tr>
                                                                <td colspan="3">!Oops There is no Record.</td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table> 
                                            <?php } else { 
                                                $total_inward = 0; 
                                                $total_outward = 0;
                                                ?>
                                                <table class="table table-bordered nowrap cursor text-center smallfnt" id="tbl_production_report">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Reel Number</th>
                                                            <th>Process</th>
                                                            <th>Inward</th>
                                                            <th>Outward</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if(!empty($report_list)) { ?>
                                                                <tr>
                                                                    <td colspan="3" class="text-center">
                                                                        <strong>Opening Weight</strong>
                                                                    </td>
                                                                    <td>
                                                                        <?php if(!empty($open_weight)) { 
                                                                            echo $open_weight * (float)$case_contain; 
                                                                            $total_inward += ($open_weight * (float)$case_contain);
                                                                        } else { 
                                                                            echo '-'; 
                                                                        } ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php echo '-'; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php foreach($report_list as $key => $r_list) {
                                                                if($r_list['unit_id'] == $unit_list[0]['unit_id']) {
                                                                    if($r_list['total_inward'] != $GLOBALS['null_value'] && !empty($r_list['total_inward'])) {
                                                                        $r_list['total_inward'] = $r_list['total_inward'] * (float)$case_contain;
                                                                    }
                                                                    if($r_list['total_outward'] != $GLOBALS['null_value'] && !empty($r_list['total_outward'])) {
                                                                        $r_list['total_outward'] = $r_list['total_outward'] * (float)$case_contain;
                                                                    }
                                                                }
                                                                $stock_unit_name = "Kg";
                                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $key+1; ?></td>
                                                                    <td>
                                                                        <?php if(!empty($r_list['reel_no'])) { echo $r_list['reel_no']; } ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php if(!empty($r_list['stock_type'])) { echo $r_list['stock_type']; } ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php if(!empty($r_list['total_inward'])) { 
                                                                            echo $r_list['total_inward']; 
                                                                            $total_inward += $r_list['total_inward'];
                                                                        } else { 
                                                                            echo '-'; 
                                                                        } ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php if(!empty($r_list['total_outward'])) { 
                                                                            echo $r_list['total_outward']; 
                                                                            $total_outward += $r_list['total_outward'];
                                                                        } else { 
                                                                            echo '-'; 
                                                                        } ?>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                            <tr>
                                                                <td colspan="3" class="text-end"><strong>Total</strong></td>
                                                                <td><strong><?php echo $total_inward; ?></strong></td>
                                                                <td><strong><?php echo $total_outward; ?></strong></td>
                                                            </tr>
                                                            <?php $inward_balance = 0; $outward_balance = 0;
                                                            if($total_inward > $total_outward ) { 
                                                                $inward_balance = $total_inward - $total_outward; 
                                                            } else if($total_outward > $total_inward) { 
                                                                $outward_balance = $total_outward - $total_inward; 
                                                            }  ?>    
                                                            <tr>
                                                                <td colspan="3" class="text-end"><strong>Balance</strong></td>
                                                                <td>
                                                                    <strong>
                                                                        <?php if(!empty($inward_balance)) { 
                                                                            echo number_format($inward_balance,2); 
                                                                        } else { 
                                                                            echo '-'; 
                                                                        }
                                                                        ?>
                                                                    </strong>
                                                                </td>
                                                                <td>
                                                                    <strong>
                                                                        <?php if(!empty($outward_balance)) { 
                                                                            echo number_format($outward_balance,2); 
                                                                        } else { 
                                                                            echo '-'; 
                                                                        }
                                                                        ?>
                                                                    </strong>
                                                                </td>
                                                            </tr>
                                                        <?php } else { ?>
                                                            <tr>
                                                                <td colspan="5" class="text-center p-3">
                                                                    <strong>!Oops There is no Record.</strong>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            <?php } 
                                        } ?>

                                        <?php if($product_type == '2' && empty($product_id)) { ?>
                                            <table class="table table-bordered nowrap cursor text-center smallfnt" id="tbl_production_report">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th colspan="4" class="text-center fw-bold">Product Overall Stock <?php if(!empty($from_date)){ echo " ( " .date('d-m-Y',strtotime($from_date )) ." to ". date('d-m-Y',strtotime($to_date )). " )"; }?></th>
                                                    </tr>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Product Name</th>
                                                        <th>Current Stock</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $total_stock = 0; $sno = 1;
                                                        if(!empty($total_records_list)) { 
                                                            foreach($total_records_list as $key => $data) {

                                                                $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'unit_name');
                                                                $unit_name = $obj->encode_decode('decrypt',$unit_name);

                                                                ?>
                                                                <tr>
                                                                    <td><?php echo $sno++; ?></td>
                                                                    <td onclick="Javascript:ShowStockProduct('<?php if(!empty($data['product_id'])) { echo $data['product_id']; } ?>');" style="cursor:pointer!important;">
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
                                                                            echo $data['total_inward'].' '.$unit_name;
                                                                            $total_stock += $data['total_inward'];
                                                                        ?>
                                                                    </td>
                                                                </tr>
                                                                <?php 
                                                            } 
                                                            ?>
                                                            <tr class="fw-bold">
                                                                <th colspan="2" class="text-end">Total</th>
                                                                <th><?php echo $total_stock; ?></th>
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
                                        <?php } else if($product_type == '2' && !empty($product_id)) { ?>
                                            <table class="table table-bordered nowrap cursor text-center smallfnt" id="tbl_production_report">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th colspan="4" class="text-center fw-bold">Product Overall Stock <?php if(!empty($from_date)){ echo " ( " .date('d-m-Y',strtotime($from_date )) ." to ". date('d-m-Y',strtotime($to_date )). " )"; }?></th>
                                                    </tr>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Date</th>
                                                        <th>Remarks</th>
                                                        <th>Inward</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if(!empty($total_records_list)) { 
                                                        $total_stock = 0;
                                                        foreach($total_records_list as $key => $data) { ?>
                                                            <tr>
                                                                <td><?php echo $key+1; ?></td>
                                                                <td style="cursor:pointer!important;">
                                                                    <?php
                                                                        $date = "";
                                                                        if(!empty($data['stock_date']) && $data['stock_date'] != $GLOBALS['null_value']) {
                                                                            $date = date('d-m-Y', strtotime($data['stock_date']));
                                                                            echo $date;
                                                                        }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                        $remarks = "";
                                                                        if(!empty($data['remarks']) && $data['remarks'] != $GLOBALS['null_value']) {
                                                                            $remarks = $data['remarks'];
                                                                            echo $remarks;
                                                                        }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                      echo $data['inward_unit'];
                                                                      $total_stock += $data['inward_unit'];
                                                                    ?>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                        <tr class="fw-bold">
                                                            <th colspan="3" class="text-end">Total</th>
                                                            <th><?php echo number_format($total_stock, 2); ?></th>
                                                        </tr>
                                                        <?php
                                                    } else { ?>
                                                        <tr>
                                                            <td colspan="3" class="text-center">Sorry! No records found</td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table> 
                                        <?php } ?>
                                    </div>
                                </div>
                            </form>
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
        $("#productionreport").addClass("active");
        // table_listing_records_filter();
    });
    function ReelChange() {
        var reel_no = jQuery('select[name="reel_no"] option:selected').val();
        var product_id = jQuery('select[name="reel_no"] option:selected').data('product_id');
        var reel_id = jQuery('select[name="reel_no"] option:selected').data('reel_id');
        var open_weight = jQuery('select[name="reel_no"] option:selected').data('open_weight');
        getOverallReport(product_id, reel_no, reel_id, open_weight);
    }
    function ProductTypeChange(product_type) {
        jQuery('select[name="product_id"]').val('');
        jQuery('select[name="reel_no"]').val('');
        jQuery('input[name="reel_id"]').val('');
        jQuery('input[name="open_weight"]').val('');
        if(jQuery('form[name="production_report_form"]').length > 0){
            jQuery('form[name="production_report_form"]').submit();
        }
    }
    function ShowStockProduct(product_id) {
        jQuery('select[name="product_id"]').val(product_id);
        if(jQuery('form[name="production_report_form"]').length > 0){
            jQuery('form[name="production_report_form"]').submit();
        }
    }
    function getOverallReport(product_id, reel_no = '', reel_id = '', open_weight = 0) {
        jQuery('select[name="product_id"]').val(product_id);
        jQuery('select[name="reel_no"]').val(reel_no);
        jQuery('input[name="reel_id"]').val(reel_id);
        jQuery('input[name="open_weight"]').val(open_weight);
        if(jQuery('form[name="production_report_form"]').length > 0){
            jQuery('form[name="production_report_form"]').submit();
        }
    }
    function ExportToExcel(type, fn, dl) {
        var elt = document.getElementById('tbl_production_report');
        var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
        return dl ?
        XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
        XLSX.writeFile(wb, fn || ('production_report.' + (type || 'xlsx')));
        window.open("production_report.php","_self");
    }
</script>