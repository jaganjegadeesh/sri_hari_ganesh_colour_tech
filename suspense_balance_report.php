<?php 
	$page_title = "suspense Balance Report";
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
    
    $filter_party_id =""; 
    $bill_company_id =$GLOBALS['bill_company_id'];

    $to_date = date('Y-m-d');  $current_date = date('Y-m-d');

    $from_date = date('Y-m-d', strtotime('-30 days', strtotime($to_date)));
    if(isset($_POST['from_date'])) {
        $from_date = $_POST['from_date'];
    }

    if(isset($_POST['to_date'])) {
        $to_date = $_POST['to_date'];
    }

    if(isset($_POST['filter_party_id'])) {
        $filter_party_id = $_POST['filter_party_id'];
    }

    $party_list = array();
    $party_list = $obj->getTableRecords($GLOBALS['suspense_party_table'],'','','');

    $sales_list =array(); $total_records_list =array();
    if(!empty($filter_party_id))
    {
        $total_records_list = $obj->GetSuspensePendingBalanceList($from_date,$to_date,$filter_party_id,);
    }
    else
    {
        $total_records_list = $obj->GetSuspensePendingBalanceList('','','');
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
                        <div class="card">
                            <div class="border card-box d-none add_update_form_content" id="add_update_form_content" ></div>
                            <div class="border card-box bg-white" id="table_records_cover">
                                <form name="pending_balance_report_form" method="POST">
                                    <div class="row px-2 my-3">
                                        <div class="col-lg-2 col-md-4 col-12 py-2 px-lg-1">
                                            <div class="form-group">
                                                <div class="form-label-group in-border mb-0">
                                                    <select class="select2 select2-danger" name="filter_party_id" data-dropdown-css-class="select2-danger"  style="width: 100%;" onchange="Javascript:getReport();">
                                                        <option value="">Select</option>
                                                        <?php
                                                            if(!empty($party_list)) {
                                                                foreach($party_list as $data) {
                                                                    ?>
                                                                    <option value="<?php if(!empty($data['suspense_party_id'])) { echo $data['suspense_party_id']; } ?>" <?php if(!empty($filter_party_id)){ if($filter_party_id == $data['suspense_party_id']){ echo "selected"; } } ?>>
                                                                        <?php
                                                                            if(!empty($data['suspense_party_name'])) {
                                                                                $data['suspense_party_name'] = $obj->encode_decode('decrypt', $data['suspense_party_name']);
                                                                                echo $data['suspense_party_name'];
                                                                                if(!empty($data['city']) && $data['city'] != $GLOBALS['null_value']) {
                                                                                    $data['city'] = $obj->encode_decode('decrypt', $data['city']);
                                                                                    echo " - ".$data['city'];
                                                                                }
                                                                            }
                                                                        ?>
                                                                    </option>
                                                                        <?php
                                                                }
                                                            }
                                                        ?>
                                                    </select>
                                                    <label>Party Name</label>
                                                </div>
                                            </div>        
                                        </div>
                                        <?php if(!empty($filter_party_id)){ ?>
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                            <div class="form-group">
                                                <div class="form-label-group in-border pb-2">
                                                    <input type="date" id="from_date" name="from_date" class="form-control shadow-none" onchange="Javascript:getReport();checkDateCheck();" value="<?php if(!empty($from_date)){ echo $from_date; }?>" placeholder="" required="" max="<?php if(!empty($current_date)){ echo $current_date; }?>">
                                                    <label>From Date</label>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-2 col-md-4 col-6 py-2 px-lg-1">
                                            <div class="form-group">
                                                <div class="form-label-group in-border pb-2">
                                                    <input type="date" id="to_date" name="to_date" class="form-control shadow-none"  onchange="Javascript:getReport();checkDateCheck();"  value="<?php if(!empty($to_date)){ echo $to_date; }?>" placeholder="" required="" max="<?php if(!empty($current_date)){ echo $current_date; }?>">
                                                    <label>To Date</label>
                                                </div>
                                            </div>
                                        </div>
                                        <?php  } ?>
                                        <div class="col-lg-3 col-md-4 col-12 py-2 px-lg-1 text-end">
                                            <button class="btn btn-danger py-2" style="font-size:12px; width:70px;" type="button" onclick="window.open('reports/rpt_suspense_balance_report.php?filter_from_date=<?php if(!empty($from_date)) { echo $from_date; } ?>&filter_to_date=<?php if(!empty($to_date)) { echo $to_date; } ?>&filter_suspense_party_id=<?php if(!empty($filter_party_id)) { echo $filter_party_id; } ?>')"> <i class="fa fa-print"></i> PDF </button>
                                            <button class="btn btn-primary py-2" style="font-size:12px; width:75px;" type="button" onclick="window.open('reports/rpt_suspense_balance_report.php?filter_from_date=<?php if(!empty($from_date)) { echo $from_date; } ?>&filter_to_date=<?php if(!empty($to_date)) { echo $to_date; } ?>&filter_suspense_party_id=<?php if(!empty($filter_party_id)) { echo $filter_party_id; } ?>&from=D')"> <i class="fa fa-download"></i> Print </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="row m-0">
                                <div class="table-responsive">
                                    <?php if(!empty($filter_party_id)) { ?>
                                        <table cellpadding="0" cellspacing="0" class="table display report_table no_number_Format" style="width: 100%; border:solid 1px black;margin: 0 2px;">
                                            <thead class="smallfnt">
                                                <tr>
                                                    <th colspan="7" style="border-top: 1px solid #000!important; border-left: 1px solid #000; border-bottom: 1px solid #000; border-right: 1px solid #000; text-align: center; padding: 3px; font-size: 13px;">
                                                        Suspense Payment Overall - <?php echo "( ".date('d-m-Y', strtotime($from_date)) ." - " .date('d-m-Y', strtotime($to_date))." )"; ?> <br>
                                                        <?php
                                                            $party_name = "";
                                                            if(!empty($filter_party_id)) {
                                                            
                                                                $party_name = $obj->getTableColumnValue($GLOBALS['suspense_party_table'], 'suspense_party_id', $filter_party_id, 'suspense_party_name');
                                                                
                                                                
                                                                if(!empty($party_name)) { 
                                                                    $party_name = $obj->encode_decode('decrypt', $party_name);
                                                                    echo $party_name; 
                                                                }            
                                                            }
                                                        ?>
                                                    </th>
                                                </tr>
                                                <tr >
                                                    <th style="border-top: 1px solid #000!important; border-left: 1px solid #000!important; border-bottom: 1px solid #000!important; border-right: 1px solid #000!important; text-align: center; padding: 3px; font-size: 13px;">S.No</th>
                                                    <th style="border-left: 1px solid #000; border-top: 1px solid #000!important; border-bottom: 1px solid #000; border-right: 1px solid #000; text-align: center; padding: 2px 10px; font-size: 13px; vertical-align: middle; height: 30px;">Date</th>
                                                    <th style="border-left: 1px solid #000; border-top: 1px solid #000!important; border-bottom: 1px solid #000; border-right: 1px solid #000; text-align: center; padding: 2px 10px; font-size: 13px; vertical-align: middle; height: 30px;">Bill No</th>
                                                    <th style="border-left: 1px solid #000; border-top: 1px solid #000!important; border-bottom: 1px solid #000; border-right: 1px solid #000; text-align: center; padding: 2px 10px; font-size: 13px; vertical-align: middle; height: 30px;">Credit</th>
                                                    <th style="border-left: 1px solid #000; border-top: 1px solid #000!important; border-bottom: 1px solid #000; border-right: 1px solid #000; text-align: center; padding: 2px 10px; font-size: 13px; vertical-align: middle; height: 30px;">Debit</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                        <?php
                                                            $index = 1; $total_credit = 0; $total_debit = 0;
                                                            $balance_credit = 0; $balance_debit = 0;
                                                            $opening_credit = 0; $opening_debit = 0;
                                                            $opening_balance_list = array();
                                                            $opening_balance_list = $obj->getSuspensePartyOpeningBalance($from_date, $to_date, $filter_party_id);
                                                            if(!empty($opening_balance_list)) {
                                                                foreach($opening_balance_list as $data) {
                                                                    if(!empty($data['opening_credit']) && $data['opening_credit'] != $GLOBALS['null_value']) {
                                                                        $balance_credit = $data['opening_credit'];
                                                                    }
                                                                    if(!empty($data['opening_debit']) && $data['opening_debit'] != $GLOBALS['null_value']) {
                                                                        $balance_debit = $data['opening_debit'];
                                                                    }
                                                                }
                                                                if(!empty($balance_credit) || !empty($balance_debit)) {
                                                                    if($balance_credit > $balance_debit) {
                                                                        $opening_credit = $balance_credit - $balance_debit;
                                                                    }
                                                                    else {
                                                                        $opening_debit = $balance_debit - $balance_credit;
                                                                    }
                                                                }
                                                            }
                                                            if(!empty($opening_credit) || !empty($opening_debit)) {
                                                                ?>
                                                                <tr>
                                                                    <td colspan="3" class="text-end" style="border: 1px solid #000!important;">Opening Balance</td>
                                                                    <td class="text-end text-success px-2 py-2" style="border: 1px solid #000!important;">
                                                                        <?php 
                                                                            if(!empty($opening_credit)) { 
                                                                                echo $obj->numberFormat($opening_credit,2); 
                                                                                $total_credit += $opening_credit; 
                                                                            }
                                                                            else {
                                                                                echo '0.00';
                                                                            } 
                                                                        ?>
                                                                    </td>
                                                                    <td class="text-end text-danger px-2 py-2" style="border: 1px solid #000!important;">
                                                                        <?php 
                                                                            if(!empty($opening_debit)) { 
                                                                                echo $obj->numberFormat($opening_debit,2); 
                                                                                $total_debit += $opening_debit; 
                                                                            }
                                                                            else {
                                                                                echo '0.00';
                                                                            } 
                                                                        ?>
                                                                    </td>
                                                                </tr>
                                                                <?php
                                                            }
                                                            if(!empty($total_records_list)) {
                                                                foreach($total_records_list as $data) { 
                                                                    ?>
                                                                    <tr>
                                                                        <td class="text-center px-2 py-2" style="border: 1px solid #000!important;"><?php echo $index; ?></td>
                                                                        <td class="text-center px-2 py-2" style="border: 1px solid #000!important;">
                                                                            <?php 
                                                                                if(!empty($data['bill_date']) && $data['bill_date'] != "0000-00-00") {
                                                                                    echo date('d-m-Y',strtotime($data['bill_date']));
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                        <td class="text-center px-2 py-2" style="border: 1px solid #000!important;">
                                                                            <?php 
                                                                                if(!empty($data['bill_number']) && $data['bill_number'] != $GLOBALS['null_value']) {
                                                                                    echo $data['bill_number'];
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                        <?php /*
                                                                        <td>
                                                                            <?php 
                                                                                if(!empty($data['bill_type']) && $data['bill_type'] != $GLOBALS['null_value']) {
                                                                                    echo $data['bill_type'];
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                        */ ?>
                                                                        <td class="text-end text-success fw-bold px-2 py-2" style="border: 1px solid #000!important;">
                                                                            <?php 
                                                                                if(!empty($data['credit'])) { 
                                                                                    echo $obj->numberFormat($data['credit'],2); 
                                                                                    $total_credit += $data['credit']; 
                                                                                }
                                                                                else {
                                                                                    echo '0.00';
                                                                                } 
                                                                            ?>
                                                                        </td>
                                                                        <td class="text-end text-danger fw-bold px-2 py-2" style="border: 1px solid #000!important;">
                                                                            <?php 
                                                                                if(!empty($data['debit'])) { 
                                                                                    echo $obj->numberFormat($data['debit'],2); 
                                                                                    $total_debit += $data['debit'];
                                                                                } 
                                                                                else {
                                                                                    echo '0.00';
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                    </tr>
                                                                    <?php
                                                                    $index++;
                                                                } 
                                                            }
                                                            if(!empty($opening_credit) || !empty($opening_debit) || !empty($total_records_list)) {
                                                                ?>
                                                                <tr>
                                                                    <th class="text-end" colspan="3" style="border: 1px solid #000!important;">Total</th>
                                                                    <th class="text-end text-success mr-5" style="margin: 30px 40px;border: 1px solid #000!important;"><?php echo $obj->numberFormat($total_credit,2); ?></th>
                                                                    <th class="text-end text-danger mr-5" style="margin: 30px 40px;border: 1px solid #000!important;"><?php echo $obj->numberFormat($total_debit,2); ?></th>
                                                                </tr>
                                                                <tr>
                                                                    <th class="text-end" colspan="3" style="border: 1px solid #000!important;">Current Balance</th>
                                                                    <th class="text-end text-success mr-5" style="margin: 30px 40px;border: 1px solid #000!important;">
                                                                        <?php 
                                                                            if($total_credit > $total_debit) {
                                                                                $total = $total_credit - $total_debit;
                                                                                echo $obj->numberFormat($total,2); 
                                                                            }
                                                                        ?>
                                                                    </th>
                                                                    <th class="text-end text-danger mr-5" style="margin: 30px 40px;border: 1px solid #000!important;">
                                                                        <?php 
                                                                            if($total_debit > $total_credit) {
                                                                                $total = $total_debit - $total_credit;
                                                                                echo $obj->numberFormat($total,2); 
                                                                            }
                                                                        ?>
                                                                    </th>
                                                                </tr>
                                                                <?php 
                                                            }
                                                            else {
                                                                ?>
                                                                <tr>
                                                                    <td colspan="5" class="text-center" style="border: 1px solid #000!important;">Sorry! No records found</td>
                                                                </tr>								
                                                                <?php 
                                                            } 
                                                        ?>
                                                    </tbody>
                                        </table>
                                    <?php } 
                                    else {  ?>
                                        <table cellpadding="0" cellspacing="0" class="table display report_table no_$obj->numberFormat" style="width: 100%; border:solid 1px black;margin: 0 2px;">
                                            <thead>
                                                <tr>
                                                    <th colspan="4" style="border-left: 1px solid #000; border-top: 1px solid #000!important; border-bottom: 1px solid #000; border-right: 1px solid #000; text-align: center; padding: 2px 10px; font-size: 13px; vertical-align: middle; height: 30px;"> Suspense Party Balance Report </th>
                                                </tr>
                                                <tr>
                                                    <th style="border-left: 1px solid #000; border-top: 1px solid #000; border-bottom: 1px solid #000; border-right: 1px solid #000; width: 43px; text-align: center; padding: 2px 10px; font-size: 13px; vertical-align: middle; height: 30px;">S.No</th>
                                                    <th style="border-left: 1px solid #000; border-top: 1px solid #000; border-bottom: 1px solid #000; border-right: 1px solid #000; text-align: center; padding: 2px 10px; font-size: 13px; vertical-align: middle; height: 30px;">Party Name</th>
                                                    <th style="border-left: 1px solid #000; border-top: 1px solid #000; border-bottom: 1px solid #000; border-right: 1px solid #000; width: 100px; text-align: center; padding: 2px 10px; font-size: 13px; vertical-align: middle; height: 30px;">Debit</th>
                                                    <th style="border-left: 1px solid #000; border-top: 1px solid #000; border-bottom: 1px solid #000; border-right: 1px solid #000; width: 100px; text-align: center; padding: 2px 10px; font-size: 13px; vertical-align: middle; height: 30px;">Credit</th>
                                                </tr>
                                            </thead>
                                            <?php if(!empty($total_records_list)) {
                                                ?>
                                             <tbody>
                                                        <?php
                                                            $index = 1; $total_credit = 0; $total_debit = 0;
                                                            if(!empty($total_records_list)) {
                                                                foreach($total_records_list as $data) { 
                                                                    $credit = 0; $debit = 0;
                                                                    if(!empty($data['credit']) && !empty($data['debit'])) {
                                                                        if($data['credit'] > $data['debit']) {
                                                                            $credit = $data['credit'] - $data['debit'];
                                                                        }
                                                                        else {
                                                                            $debit = $data['debit'] - $data['credit'];
                                                                        }
                                                                    }
                                                                    else if(!empty($data['credit'])) {
                                                                        $credit = $data['credit'];
                                                                    }
                                                                    else if(!empty($data['debit'])) {
                                                                        $debit = $data['debit'];
                                                                    }
                                                                    ?>
                                                                    <tr onclick="Javascript:showpartyList('<?php echo $data['party_id']; ?>');" style="cursor:pointer;">
                                                                        <th style="border: 1px solid #000!important;"><?php echo $index; ?></th>
                                                                        <?php /*
                                                                        <th class="text-center">
                                                                            <?php
                                                                                if(!empty($data['party_type']) && $data['party_type'] != $GLOBALS['null_value']) {
                                                                                    echo $data['party_type'];
                                                                                }
                                                                            ?>
                                                                        </th>
                                                                         */ ?>
                                                                        <td style="border: 1px solid #000!important;"onclick="Javascript:ShowPartyBalance('<?php if(!empty($data['party_id'])) { echo $data['party_id']; } ?>', '<?php if(!empty($data['party_type'])) { echo $data['party_type']; } ?>');" style="cursor:pointer!important;border: 1px solid #000!important;">
                                                                            <?php
                                                                                $party_name = "";
                                                                                if(!empty($data['party_type']) && !empty($data['party_id'])) {
                                                                                    if($data['party_type'] == 'Suspense Party') {
                                                                                        $party_name = $obj->getTableColumnValue($GLOBALS['suspense_party_table'], 'suspense_party_id', $data['party_id'], 'name_mobile_city');
                                                                                    }
                                                                                   
                                                                                    if(!empty($party_name) && $party_name != $GLOBALS['null_value']) {
                                                                                        echo $obj->encode_decode('decrypt', $party_name);
                                                                                    }
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                        <td class="text-end" style="border: 1px solid #000!important;">
                                                                            <?php
                                                                                if(!empty($credit)) {
                                                                                    echo $obj->numberFormat($credit, 2);
                                                                                    $total_credit += $credit;
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                        <td class="text-end" style="border: 1px solid #000!important;">
                                                                            <?php
                                                                                if(!empty($debit)) {
                                                                                    echo $obj->numberFormat($debit, 2);
                                                                                    $total_debit += $debit;
                                                                                }
                                                                            ?>
                                                                        </td>
                                                                    </tr>
                                                                    <?php
                                                                    $index++;
                                                                } 
                                                                ?>
                                                                <tr>
                                                                    <th class="text-end" colspan="2" style="border: 1px solid #000!important;">Total</th>
                                                                    <th class="text-end text-success mr-5" style="margin: 30px 40px;border: 1px solid #000!important;"><?php echo $obj->numberFormat($total_credit,2); ?></th>
                                                                    <th class="text-end text-danger mr-5" style="margin: 30px 40px;border: 1px solid #000!important;"><?php echo $obj->numberFormat($total_debit,2); ?></th>
                                                                </tr>
                                                                <tr>
                                                                    <th class="text-end" colspan="2" style="border: 1px solid #000!important;">Current Balance</th>
                                                                    <th class="text-end text-success mr-5" style="margin: 30px 40px;border: 1px solid #000!important;">
                                                                        <?php 
                                                                            if($total_credit > $total_debit) {
                                                                                $total = $total_credit - $total_debit;
                                                                                echo $obj->numberFormat($total,2); 
                                                                            }
                                                                        ?>
                                                                    </th>
                                                                    <th class="text-end text-danger mr-5" style="margin: 30px 40px;border: 1px solid #000!important;">
                                                                        <?php 
                                                                            if($total_debit > $total_credit) {
                                                                                $total = $total_debit - $total_credit;
                                                                                echo $obj->numberFormat($total,2); 
                                                                            }
                                                                        ?>
                                                                    </th>
                                                                </tr>
                                                                <?php 
                                                            }
                                                            else {
                                                                ?>
                                                                <tr>
                                                                    <td colspan="4" class="text-center" style="border: 1px solid #000!important;">Sorry! No records found</td>
                                                                </tr>								
                                                                <?php 
                                                            } 
                                                        ?>
                                                    </tbody>
                                            
                                            <?php } else { ?>
                                                <tr>
                                                    <td colspan="4" style="border: 1px solid #000!important; padding: 2px 5px; text-align: center;">
                                                        No Records Found
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
    </div>
           
    <?php include "footer.php"; ?>       
<!--Right Content End-->
<?php include "footer.php"; ?>
<script>
    $(document).ready(function(){
        $("#suspensebalancereport").addClass("has-active");
        $("#report").addClass("has-active");
        table_listing_records_filter();
    });
    function getReport(){
        if(jQuery('form[name="pending_balance_report_form"]').length > 0){
            jQuery('form[name="pending_balance_report_form"]').submit();
        } 
    }
    function showpartyList(party_id) {
        if(jQuery('select[name="filter_party_id"]').length > 0) {
            jQuery('select[name="filter_party_id"]').val(party_id);
        }
        getReport();
    }
</script>