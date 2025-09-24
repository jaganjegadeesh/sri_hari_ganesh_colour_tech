<?php
include("../include_user_check_and_files.php");
include("../include/number2words.php");


    $filter_party_id = "";
    if(isset($_REQUEST['filter_party_id'])) {
        $filter_party_id = $_REQUEST['filter_party_id'];
    }

    $from_date = "";
    if(isset($_REQUEST['from_date'])) {
        $from_date = $_REQUEST['from_date'];
    }
    
    $to_date = "";
    if(isset($_REQUEST['to_date'])) {
        $to_date = $_REQUEST['to_date'];
    }

    $view_type = "";
    if(isset($_REQUEST['view_type'])){
       $view_type = $_REQUEST['view_type'];
    }
    
    $cancel_bill_btn = "";
    if(isset($_REQUEST['cancel_bill_btn'])){
       $cancel_bill_btn = $_REQUEST['cancel_bill_btn'];
    }

    $pdf_download_name ="";
    $pdf_download_name = "Sales Report PDF -"." (".$from_date ." to ".$to_date .")";

    $total_records_list = array();
    $total_records_list = $obj->getSalesBillReport($GLOBALS['bill_company_id'],$filter_party_id,$from_date, $to_date,$view_type,$cancel_bill_btn);
    
    $from_date = date('d-m-Y',strtotime($from_date));
    $to_date = date('d-m-Y',strtotime($to_date));
    require_once('../fpdf/fpdf.php');
    $pdf = new FPDF('P','mm','A4');
    $pdf->AliasNbPages(); 
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);
    $yaxis = $pdf->GetY();

    $file_name="Sales Report";
    include("rpt_header.php");
    
    $pdf->SetY($header_end);
           
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(0,7,'Sales Report - ('.$from_date.' - '.$to_date.')',0,1,'C',0);

    $current_y = $pdf->GetY();
    $box_y = $pdf->GetY();


    $pdf->SetY($yaxis);
    $pdf->SetX(10);

    $pdf->Cell(190, ($current_y - $yaxis), '', 1, 1, 'L', 0);
    $pdf->SetFont('Arial','B',9);
    $pdf->SetY($box_y);
    $pdf->SetFillColor(101,114,122);
    $pdf->SetTextColor(255,255,255);
    $pdf->SetX(10);
    $pdf->Cell(10,8,'S.No.',1,0,'C',1);
    $pdf->Cell(30,8,'Bill Number',1,0,'C',1);
    $pdf->Cell(30,8,'Date',1,0,'C',1);
    $pdf->Cell(30,8,'Bill Type',1,0,'C',1);
    $pdf->Cell(50,8,'Party Name',1,0,'C',1);
    $pdf->Cell(40,8,'Amount',1,1,'C',1);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('Arial','',8);

    $index = 0;
    if(!empty($total_records_list)) {
        $product_count = 0; $quantity = ""; $grand_amount = 0; $closing_balance = 0; $total_amount = 0;
        foreach($total_records_list as $key => $data) {
            if($pdf->GetY()>250){
                $pdf->SetFont('Arial','I',7);
                $pdf->SetY(-15);
                $pdf->SetX(10);
                $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');
                $closing_balance = $grand_amount;
                $pdf->SetFont('Arial','B',8);
                $pdf->Cell(140,8,'Closing Balance',1,0,'R',0);
                $pdf->Cell(50,8,$obj->numberFormat($closing_balance,2),1,1,'R',0);
                $pdf->AddPage();
                $pdf->SetAutoPageBreak(false);
                $yaxis = $pdf->GetY();

                $file_name="Sales Report";
                include("rpt_header.php");
                
                $pdf->SetY($header_end);
                    
                $pdf->SetFont('Arial','B',10);
                $pdf->Cell(0,5,'Sales Report - ('.$from_date.' - '.$to_date.')',0,1,'C',0);

                $current_y = $pdf->GetY();
                $box_y = $pdf->GetY();


                $pdf->SetY($yaxis);
                $pdf->SetX(10);

                $pdf->Cell(190, ($current_y - $yaxis), '', 1, 1, 'L', 0);
                $pdf->SetFont('Arial','B',9);
                $pdf->SetY($box_y);
                $pdf->SetFillColor(101,114,122);
                $pdf->SetTextColor(255,255,255);
                $pdf->SetX(10);
                $pdf->Cell(10,8,'S.No.',1,0,'C',1);
                $pdf->Cell(30,8,'Bill Number',1,0,'C',1);
                $pdf->Cell(30,8,'Date',1,0,'C',1);
                $pdf->Cell(30,8,'Bill Type',1,0,'C',1);
                $pdf->Cell(50,8,'Party Name',1,0,'C',1);
                $pdf->Cell(40,8,'Amount',1,1,'C',1);
                $pdf->SetTextColor(0,0,0);
                $pdf->SetFont('Arial','',8);
                $pdf->Cell(140,8,'Opening Balance',1,0,'R',0);
                $pdf->Cell(50,8,$obj->numberFormat($closing_balance,2),1,1,'R',0);
                $pdf->SetFont('Arial','',8);
            }              

            $index = $key + 1;
        
            if(!empty($prefix)) { $index = $index + $prefix; }

            $start_y = $pdf->GetY();

            $pdf->SetX(10);
            $pdf->Cell(10,7,$index,0,0,'C',0);
        
            if(!empty($data['bill_number'])) {
                $pdf->SetX(20);
                $pdf->MultiCell(30,4,$data['bill_number'],0,'C',0);
            }
            $pdf->SetTextColor(255,0,0);
            if (($data['cancelled']) == '1') {
                $pdf->SetX(20);
                $pdf->Cell(30,4,'Cancelled',0,1,'C',0);
            } else {
                $pdf->Cell(30,0,'',0,1,'C',0);   
            }
            $pdf->SetTextColor(0,0,0);
            $no_end = $pdf->GetY();

            $pdf->SetY($start_y);   

            if(!empty($data['bill_date'])) {
                $pdf->SetX(50);
                $pdf->MultiCell(30,7,date('d-m-Y',strtotime($data['bill_date'])),0,'C',0);
            }

            $date_end = $pdf->GetY();

            $pdf->SetY($start_y);   

            if(!empty($data['type'])) {
                $pdf->SetX(80);
                $pdf->MultiCell(30,7,$data['type'],0,'C',0);
            }

            $date_end = $pdf->GetY();

            $pdf->SetY($start_y);

            if(!empty($data['party_id'])) {
                $party_name =$obj->getTableColumnValue($GLOBALS['party_table'],'party_id',$data['party_id'],'name_mobile_city');
                $party_name = $obj->encode_decode('decrypt',$party_name);
                $pdf->SetX(110);
                $pdf->MultiCell(50,7,($party_name),0,'C',0);
            }
            
            
            $qty_end =$pdf->GetY();
            $pdf->SetY($start_y); 

            if(!empty($data['amount'])) 
            { 
                $pdf->SetX(160);
                $pdf->MultiCell(40,7,$data['amount'],0,'R',0);
                if($data['cancelled'] == '0'){ 
                    $total_amount = $data['amount'];
                    $total_amount = str_replace('.00','',$total_amount);
                    $total_amount = str_replace(',','',$total_amount);
                    $grand_amount += $total_amount; 
                }
            }
            $amt_end =$pdf->GetY();

            $max_y = max(array($date_end,$amt_end,$qty_end,$no_end));
            $pdf->SetY($start_y);                            
            $pdf->SetX(10);
            $pdf->Cell(10,($max_y-$start_y),'',1,0,'C',0);
            $pdf->Cell(30,($max_y-$start_y),'',1,0,'C',0);
            $pdf->Cell(30,($max_y-$start_y),'',1,0,'C',0);
            $pdf->Cell(30,($max_y-$start_y),'',1,0,'C',0);
            $pdf->Cell(50,($max_y-$start_y),'',1,0,'C',0);
            $pdf->Cell(40,($max_y-$start_y),'',1,1,'C',0);


        }
        $pdf->SetFont('Arial','B',9);
        $pdf->SetX(10);
        $pdf->Cell(150,8,'Total',1,0,'R',0);
        $pdf->Cell(40,8,$obj->numberFormat($grand_amount,2),1,1,'R',0);
    }

    $pdf->SetFont('Arial','I',7);
    $pdf->SetY(-15);
    $pdf->SetX(10);
    $pdf->Cell(190,4,'Page No : '.$pdf->PageNo().' / {nb}',0,0,'R');

    $pdf->Output('I',$pdf_download_name . '.pdf');

?>