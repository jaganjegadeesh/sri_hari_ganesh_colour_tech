<?php 
	$page_title = "Sales Stock Report";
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
    $product_id ="";
    if(isset($_POST['filter_product_id'])) {
        $product_id = $_POST['filter_product_id'];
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

    $product_list = array();
    $product_list = $obj->getTableRecords($GLOBALS['product_table'], 'product_type','2', '');
    $brand_list = array();
    $brand_list = $obj->getTableRecords($GLOBALS['brand_table'], '','', '');
    $godown_list = array();
    $godown_list = $obj->getTableRecords($GLOBALS['godown_table'], '','', '');
    $reel_list = array();
    $reel_list = $obj->getTableRecords($GLOBALS['reel_table'], '','', '');
    $gsm_list = array();
    $gsm_list = $obj->getTableRecords($GLOBALS['gsm_table'], '','', '');
    
    $total_records_list = array();

    if(empty($product_id)) {
        $total_records_list = $obj->getSalesProductList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date);
    }
    else if(!empty($product_id)) {
        $total_records_list = $obj->getProductwiseSalesStockReportList($product_id,$gsm_id,$brand_id,$godown_id,$reel_id,$from_date,$to_date);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title> <?php if(!empty($project_title)) { echo $project_title; } ?> - <?php if(!empty($page_title)) { echo $page_title; } ?> </title>
	<?php 
	include "link_style_script.php"; ?>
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
                            <form name="sales_report_form" method="post">
                                <div class="card-header align-items-center">
                                    <div class="row justify-content-end p-2">   
                                        <div class="col-lg-2 col-md-3 col-6">
                                            <div class="form-group pb-1">
                                                <div class="form-label-group in-border pb-1">
                                                    <input type="date" id="from_date" name="from_date" value="<?php if(!empty($from_date)) { echo $from_date; } ?>" onchange="Javascript:ShowStockProduct('','','','','','','',this.value,'');checkDateCheck();" class="form-control shadow-none" placeholder="" required max="<?php if(!empty($current_date)) { echo $current_date; } ?>">
                                                    <label>From Date</label>
                                                </div>
                                            </div> 
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-6">
                                            <div class="form-group pb-1">
                                                <div class="form-label-group in-border pb-1">
                                                    <input type="date" id="to_date" name="to_date" value="<?php if(!empty($to_date)) { echo $to_date; } ?>" onchange="Javascript:ShowStockProduct('','','','','','','','',this.value);checkDateCheck();" class="form-control shadow-none" placeholder="" required max="<?php if(!empty($current_date)) { echo $current_date; } ?>">
                                                    <label>To Date</label>
                                                </div>
                                            </div> 
                                        </div>
                                        
                                        <div class="col-lg-2 col-md-4 col-6">
                                            <div class="form-group mb-2">
                                                <div class="form-label-group in-border mb-0">
                                                    <select name="filter_brand_id" class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width:100%!important;" onchange="Javascript:ShowStockProduct('','',this.value,'','','','');">
                                                        <option value="">Select</option>
                                                        <?php
                                                            if(!empty($brand_list)) {
                                                                foreach($brand_list as $data) {
                                                                    if(!empty($data['brand_id']) && $data['brand_id'] != $GLOBALS['null_value']) {
                                                                        ?>
                                                                        <option value="<?php echo $data['brand_id']; ?>" <?php if(!empty($brand_id) && $brand_id == $data['brand_id']) { ?>selected<?php } ?>>
                                                                            <?php
                                                                                if(!empty($data['brand_name']) && $data['brand_name'] != $GLOBALS['null_value']) {
                                                                                    echo $obj->encode_decode('decrypt', $data['brand_name']);
                                                                                }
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
                                        
                                        <div class="col-lg-2 col-md-4 col-6">
                                            <div class="form-group mb-2">
                                                <div class="form-label-group in-border mb-0">
                                                    <select name="filter_godown_id" class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width:100%!important;" onchange="Javascript:ShowStockProduct('','','',this.value,'','','');">
                                                        <option value="">Select</option>
                                                        <?php
                                                            if(!empty($godown_list)) {
                                                                foreach($godown_list as $data) {
                                                                    if(!empty($data['godown_id']) && $data['godown_id'] != $GLOBALS['null_value']) {
                                                                        ?>
                                                                        <option value="<?php echo $data['godown_id']; ?>" <?php if(!empty($godown_id) && $godown_id == $data['godown_id']) { ?>selected<?php } ?>>
                                                                            <?php
                                                                                if(!empty($data['godown_name']) && $data['godown_name'] != $GLOBALS['null_value']) {
                                                                                    echo $obj->encode_decode('decrypt', $data['godown_name']);
                                                                                }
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
                                        <div class="col-lg-2 col-md-4 col-6">
                                            <div class="form-group mb-2">
                                                <div class="form-label-group in-border mb-0">
                                                    <select name="filter_product_id" class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width:100%!important;" onchange="Javascript:ShowStockProduct(this.value,'','','','','','');">
                                                        <option value="">Select</option>
                                                        <?php
                                                            if(!empty($product_list)) {
                                                                foreach($product_list as $data) {
                                                                    if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                                                                        ?>
                                                                        <option value="<?php echo $data['product_id']; ?>" <?php if(!empty($product_id) && $product_id == $data['product_id']) { ?>selected<?php } ?>>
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
                                         <div class="col-lg-2 col-md-4 col-6  px-lg-1 ">
                                            <div class="form-group">
                                                <div class="form-label-group in-border">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" onchange="Javascript:ShowStockProduct('',this.value,'','','','','');" name="filter_gsm_id" id="filter_gsm_id">
                                                        <option value="">Select GSM</option>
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
                                        <div class="col-lg-2 col-md-4 col-6">
                                            <div class="form-group mb-2">
                                                <div class="form-label-group in-border mb-0">
                                                    <select class="select2 select2-danger" data-dropdown-css-class="select2-danger" style="width: 100%;" name="filter_reel_id" onchange="Javascript:ShowStockProduct('','','','',this.value,'','');" id="filter_reel_id">
                                                        <option value="">Select reel</option>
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
                                                    <label>Select Reel</label>
                                                </div>
                                            </div> 
                                        </div>
                                            <div class="col-lg-3 col-md-3 col-6">
                                                <button class="btn btn-danger float-end" style="font-size:11px;" type="button" onclick="ExportToExcel();"> <i class="fa fa-download"></i> Excel</button>

                                                <button class="btn btn-success " style="font-size:11px;" type="button" onClick="window.open('reports/rpt_sales_stock_report.php?from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>&filter_product_id=<?php if(!empty($product_id)) { echo $product_id; } ?>&filter_reel_id=<?php if(!empty($reel_id)) { echo $reel_id; } ?>&filter_brand_id=<?php if(!empty($brand_id)) { echo $brand_id; } ?>&filter_gsm_id=<?php if(!empty($gsm_id)) { echo $gsm_id; } ?>&filter_godown_id=<?php if(!empty($godown_id)) { echo $godown_id; } ?>&from=')"> <i class="fa fa-print"></i> Print </button>
                                            </div>
                                            <?php if(!empty($product_id)) { ?>
                                                <div class="col-lg-2 col-md-3 col-6">
                                                    <button class="btn btn-dark float-end" style="font-size:11px;" type="button" onclick="window.open('sales_stock_report.php','_self')"> <i class="fa fa-arrow-circle-o-left"></i> Back </button>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <form name="table_listing_form" method="post">
                                            <div class="col-sm-6 col-xl-8">
                                                <input type="hidden" name="page_number" value="<?php if(!empty($page_number)) { echo $page_number; } ?>">
                                                <input type="hidden" name="page_limit" value="<?php if(!empty($page_limit)) { echo $page_limit; } ?>">
                                                <input type="hidden" name="page_title" value="<?php if(!empty($page_title)) { echo $page_title; } ?>">
                                            </div>	
                                        </form>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="table-responsive">
                                        <?php if(empty($product_id)) { ?>
                                            <table class="table table-bordered nowrap cursor text-center smallfnt">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th colspan="4" class="text-center fw-bold">Product Overall Sales - <?php if(!empty($from_date)){ echo " ( " .date('d-m-Y',strtotime($from_date )) ." to ". date('d-m-Y',strtotime($to_date )). " )"; }?></th>
                                                    </tr>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Product Name</th>
                                                        <th>Quantity</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $total_stock = 0; $sno = 1;
                                                        if(!empty($total_records_list)) { 
                                                            foreach($total_records_list as $key => $data) {
                                                                $inward_unit = 0; $outward_unit = 0;
                                                                $outward_unit = $obj->getSalesProductOutwardQty($data['product_id'],'');
                                                                
                                                                $current_stock_unit = 0;
                                                                $current_stock_unit = $outward_unit;
                                                                $current_stock_unit = number_format($current_stock_unit, 2);
                                                                $current_stock_unit = str_replace(",", "", $current_stock_unit);

                                                                $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'unit_name');
                                                                $unit_name = $obj->encode_decode('decrypt',$unit_name);

                                                                ?>
                                                                <tr>
                                                                    <th><?php echo $sno++; ?></th>
                                                                    <th onclick="Javascript:ShowStockProduct('<?php echo $data['product_id'];?>','','','','','','');" style="cursor:pointer!important;">
                                                                        <?php
                                                                            $product_name = "";
                                                                            if(!empty($data['product_id']) && $data['product_id'] != $GLOBALS['null_value']) {
                                                                                $product_name = $obj->getTableColumnValue($GLOBALS['product_table'],'product_id',$data['product_id'],'product_name');
                                                                                echo $obj->encode_decode('decrypt', $product_name);
                                                                            }
                                                                        ?>
                                                                    </th>
                                                                    <th>
                                                                        <?php
                                                                            echo $current_stock_unit.' '.$unit_name;
                                                                            $total_stock += $current_stock_unit;
                                                                        ?>
                                                                    </th>
                                                                </tr>
                                                            <?php 
                                                            } 
                                                            ?>
                                                            <tr>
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
                                        <?php } else if(!empty($product_id)) { ?>
                                            <table class="table table-bordered nowrap text-center smallfnt" id="tbl_sales_report">
                                                <thead style="font-size:13px!important;font-weight:bold!important;">
                                                    <tr style="vertical-align:middle!important;">
                                                        <th colspan="11" style="font-size:18px;">
                                                            <?php
                                                                $inward_unit = 0; $outward_unit = 0;
                                                                
                                                                $outward_unit = $obj->getSalesProductOutwardQty($product_id,'');
                                                                
                                                                $current_stock_unit = 0;
                                                                $current_stock_unit = $outward_unit;
                                                                $current_stock_unit = number_format($current_stock_unit, 2);
                                                                $current_stock_unit = str_replace(",", "", $current_stock_unit);
                                                                $current_stock = 0; $unit_name = ""; $stock_unit_name = "";
                                                                $current_stock = $current_stock_unit;
                                                                $unit_name = $obj->getTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'unit_name');
                                                                if($unit_name != $GLOBALS['null_value']) {
                                                                    $stock_unit_name = $obj->encode_decode('decrypt', $unit_name);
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
                                                                if(!empty($product_id)) {
                                                                    $product_name = "";
                                                                    $product_name = $obj->GetTableColumnValue($GLOBALS['product_table'], 'product_id', $product_id, 'product_name');
                                                                    echo 'Product - '.$obj->encode_decode('decrypt', $product_name);
                                                                }
                                                            ?>
                                                            <?php if(empty($stock_type)) { ?>
                                                            <span class="ms-auto" style="font-size:13px;">(Total Quantity : <?php echo $current_stock." ".$stock_unit_name; ?><br><?php echo "GSM ".$gsm_name." Reel  ".$reel_name; ?>)</span>
                                                            <?php } ?>
                                                        </th>
                                                    </tr>
                                                    <tr class="bg-success" style="vertical-align:middle!important;">
                                                        <th>S.No</th>
                                                        <th>Date</th>
                                                        <th>Type</th>
                                                        <th>Bill Number</th>
                                                        <th>Party</th>
                                                        <th>Quantity ( <?php echo $stock_unit_name; ?> ) </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $total_inward = 0; $total_outward = 0; $sno=0;
                                                        if(!empty($total_records_list)) { 
                                                            foreach($total_records_list as $key => $data) {
                                                                if(!empty($data['outward_unit']))
                                                                {
                                                                    ?>
                                                                        <tr>
                                                                            <th><?php echo $sno+1; ?></th>
                                                                            <th>
                                                                                <?php 
                                                                                    if(!empty($data['stock_date'])) {
                                                                                        echo date('d-m-Y', strtotime($data['stock_date']));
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
                                                                                    if(!empty($data['remarks'])){
                                                                                        echo $data['remarks'];
                                                                                    }   
                                                                                ?>
                                                                            </th>
                                                                            <th>
                                                                                <?php
                                                                                    if(!empty($data['party_id']) && $data['party_id'] != $GLOBALS['null_value']) {
                                                                                        $party_name = "";
                                                                                        $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $data['party_id'], 'name_mobile_city');
                                                                                        
                                                                                        if(!empty($party_name) && $party_name != $GLOBALS['null_value']) {
                                                                                            echo $obj->encode_decode('decrypt', $party_name);
                                                                                        }
                                                                                        else {
                                                                                            echo 'Counter Sales';
                                                                                        }
                                                                                    }
                                                                                    else {
                                                                                        echo '-';
                                                                                    }
                                                                                ?>
                                                                            </th>
                                                                            <th>
                                                                                <?php
                                                                                    if($data['outward_unit'] != $GLOBALS['null_value']) {
                                                                                        $total_outward += $data['outward_unit'];
                                                                                        echo $data['outward_unit'];
                                                                                    }
                                                                                ?>
                                                                            </th>
                                                                        </tr>
                                                                    <?php 
                                                                    $sno++;
                                                                }    
                                                            }
                                                            ?>
                                                            <tr>
                                                                <th colspan="5" class="text-end">Total &ensp;</th>
                                                                <th><?php echo $total_outward; ?></th>
                                                            </tr>
                                                            <?php
                                                        } 
                                                        else {
                                                    ?>
                                                            <tr>
                                                                <td colspan="5" class="text-center">Sorry! No records found</td>
                                                            </tr>
                                                    <?php 
                                                        } 
                                                    ?>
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
        $("#salesstockreport").addClass("active");
        table_listing_records_filter();
    });
</script>


<script type="text/javascript">
    function getReport() {
        if(jQuery('form[name="sales_report_form"]').length > 0) {
            jQuery('form[name="sales_report_form"]').submit();
        }
    }
    function ShowStockProduct(product_id,gsm_id,brand_id,godown_id,reel_id,from_date,to_date) {
        if(product_id != '')
        {
            if(jQuery('select[name="filter_product_id"]').length > 0) {
                jQuery('select[name="filter_product_id"]').val(product_id);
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
        if(godown_id != '')
        {
            if(jQuery('select[name="filter_godown_id"]').length > 0) {
                jQuery('select[name="filter_godown_id"]').val(godown_id);
            }   
        }
        if(reel_id != '')
        {
            if(jQuery('select[name="filter_reel_id"]').length > 0) {
                jQuery('select[name="filter_reel_id"]').val(reel_id);
            }   
        }
        if(from_date != ''){
            if(jQuery('input[name="from_date"]').length > 0)
            {
                jQuery('input[name="from_date"]').val(form_date);
            }
        }
        if(to_date != ''){
            if(jQuery('input[name="to_date"]').length > 0)
            {
                jQuery('input[name="to_date"]').val(to_date);
            }
        }
        getReport();
    }

    
</script>

<script>
    function ExportToExcel(type, fn, dl) {
        var elt = document.getElementById('tbl_sales_report');
        var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
        return dl ?
        XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
        XLSX.writeFile(wb, fn || ('sales_report.' + (type || 'xlsx')));
        window.open("sales_report.php","_self");
    }
</script>