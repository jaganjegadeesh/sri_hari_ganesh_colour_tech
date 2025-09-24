<?php

    include("../include_user_check_and_files.php");
    include("../include/number2words.php"); 


    $party_id = ""; 
    if(isset($_REQUEST['filter_party_id'])) {
        $party_id = $_REQUEST['filter_party_id'];
    }
    else {
        header("Location: ../pending_balance_report.php");
        exit;
    }

    $from_date =""; $to_date ="";
    if(!empty($_REQUEST['from_date'])) {
        $from_date = $_REQUEST['from_date'];
    }
    if(!empty($_REQUEST['to_date'])) {
        $to_date = $_REQUEST['to_date'];
    }
    $bill_company_id =$GLOBALS['bill_company_id'];
    $total_records_list =array();
    if(!empty($party_id)) {
        $total_records_list = $obj->balance_report($bill_company_id,$party_id,$from_date,$to_date);
    }
    else {
        $total_records_list = $obj->balance_report($bill_company_id,'',$from_date,$to_date);
    }

    if(empty($party_id)) {
        require_once('../fpdf/fpdf.php');
        $pdf = new FPDF('P','mm','A4');
        $pdf->AliasNbPages(); 
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(false);
        
        $yaxis = $pdf->GetY();

        $file_name="Pending Balance Report";
        include("rpt_header.php");
        
        $pdf->SetY($header_end);
            
        $current_y = $pdf->GetY();

        $pdf->SetY($yaxis);
        $pdf->SetX(10);

        $pdf->Cell(190, ($current_y - $yaxis), '', 1, 1, 'L', 0);

        $pdf->SetFont('Arial','B',10);
        $pdf->Cell(0,7,'Party Wise Transaction - ('.date('d-m-Y').')',1,1,'C',0);
        $pdf->SetFont('Arial','B',9);
        $pdf->SetX(10);
        $pdf->Cell(15,8,'S.No.',1,0,'C',0);
        $pdf->SetX(25);
        $pdf->Cell(85,8,'Party Name',1,0,'C',0);
        $pdf->SetX(110);
        $pdf->Cell(45,8,'Debit',1,0,'C',0);
        $pdf->SetX(155);
        $pdf->Cell(45,8,'Credit',1,1,'C',0);
        $pdf->SetFont('Arial','',7);

        $index = 0;
        if(!empty($total_records_list)) {
            
            $grand_pending = 0; $debit_amount =0; $debit_total =0; $debit_total_amount =0; $credit =0; $credit_amount =0; $credit_total =0; $credit_total_amount =0; $total = 0; $debit = 0; $grand_debit_total =0 ; $grand_credit_total =0;
            foreach($total_records_list as $key => $data) {
                $credit_total = 0; $debit_total=0;
               
                if($pdf->GetY()>250){
                    $pdf->AddPage();
        
                    $yaxis = $pdf->GetY();
            
                    $file_name="Pending Balance Report";
                    include("rpt_header.php");
                    
                    $pdf->SetY($header_end);

                    $pdf->SetFont('Arial','B',10);

                    $pdf->Cell(0,7,'Party Wise Transaction - ('.date('d-m-Y').')',1,1,'C',0);

                    $current_y = $pdf->GetY();
            
                    $pdf->SetY($yaxis);
                    $pdf->SetX(10);
            
                    $pdf->Cell(190, ($current_y - $yaxis), '', 1, 1, 'L', 0);
                    $pdf->SetFont('Arial','B',9);

                    $pdf->SetX(10);
                    $pdf->Cell(15,8,'S.No.',1,0,'C',0);
                    $pdf->SetX(25);
                    $pdf->Cell(85,8,'Party Name',1,0,'C',0);
                    $pdf->SetX(110);
                    $pdf->Cell(45,8,'Credit',1,0,'C',0);
                    $pdf->SetX(155);
                    $pdf->Cell(45,8,'Debit',1,1,'C',0);
                    $pdf->SetFont('Arial','',7);

                }
                $index = $key + 1;  
                $name = ""; $pending = 0; $index = $key + 1;

                $z = $pdf->GetY();
                $pdf->SetX(10);
                $pdf->Cell(15,6,$index,0,0,'C',0);
                
                $name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $data['party_id'], 'name_mobile_city');
              
                $pdf->SetX(25);
                $pdf->Cell(85,6,html_entity_decode($obj->encode_decode('decrypt',$name),ENT_QUOTES),0,0,'C',0); 
                if(!empty($data['opening_balance']) && (!empty($data['opening_balance_type']) && $data['opening_balance_type'] == 'Credit') ) {
                    $credit_total = $credit_total + $data['opening_balance'];
                    $credit = $credit + $credit_total;
                } 
                if(!empty($data['opening_balance']) && (!empty($data['opening_balance_type']) && $data['opening_balance_type'] == 'Debit') ) {
                    $debit_total = $debit_total + $data['opening_balance'];
                    $debit = $debit + $debit_total;
                }
                
                if(!empty($data['credit'])) {
                    $credit_total = $credit_total + $data['credit'];
                    $credit = $credit + $credit_total;
                }
               
                if(!empty($data['debit'])) {
                    $debit_total = $debit_total + $data['debit'];
                    $debit = $debit + $debit_total;
                }
                
                if($credit_total > $debit_total)
                {
                    $total_amount = $debit_total - $credit_total;
                }   
                else{
                    $total_amount = $credit_total - $debit_total;
                }
                
                if($debit_total > $credit_total){ 
                    $total_amount = $debit_total - $credit_total;
                    $pdf->SetX(110);
                    $pdf->Cell(45,6,$obj->numberFormat(($total_amount),2),0,0,'R',0);
                    $debit_total_amount = $debit_total_amount + $total_amount;
                }else{
                    $pdf->SetX(110);
                    $pdf->Cell(45,6,'-',0,0,'R',0);
                }
                if($credit_total > $debit_total) { 
                    $total_amount = $credit_total  -$debit_total; 
                    $pdf->SetX(155);
                    $pdf->Cell(45,6,$obj->numberFormat(($total_amount),2),0,0,'R',0);
                    $credit_total_amount = $credit_total_amount + $total_amount; 
                }else{
                    $pdf->SetX(155);
                    $pdf->Cell(45,6,'-',0,0,'R',0);
                }
                $pdf->SetY($z);
                $pdf->SetX(10);
                $pdf->Cell(15,8,'',1,0,'C',0);
                $pdf->SetX(25);
                $pdf->Cell(85,8,'',1,0,'C',0);
                $pdf->SetX(110);
                $pdf->Cell(45,8,'',1,0,'C',0);
                $pdf->SetX(155);
                $pdf->Cell(45,8,'',1,1,'C',0);

            }

            $pdf->SetFont('Arial','B',8);

            $pdf->SetX(10);
            $pdf->Cell(100,8,'Total',1,0,'R',0);
            $pdf->SetX(110);
            $pdf->Cell(45,8,$obj->numberFormat($debit_total_amount,2),1,0,'R',0);
            $pdf->SetX(155);
            $pdf->Cell(45,8,$obj->numberFormat($credit_total_amount,2),1,1,'R',0);
            $pdf->SetX(10);
            $pdf->Cell(100,8,'Current Balance',1,0,'R',0);

            if($credit_total_amount < $debit_total_amount)
            {
                $grand_debit_total = $debit_total_amount - $credit_total_amount;
    
            }   
            else{
                $grand_credit_total = $credit_total_amount - $debit_total_amount;
    
            }

            $pdf->SetX(110);
            $pdf->Cell(45,8,$obj->numberFormat($grand_debit_total,2),1,0,'R',0);
        
            $pdf->SetX(155);
            $pdf->Cell(45,8,$obj->numberFormat($grand_credit_total,2),1,1,'R',0);
            
        }
    }
    else{
        require_once('../fpdf/fpdf.php');
        $pdf = new FPDF('P','mm','A4');
        $pdf->AliasNbPages(); 
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(false);
        $pdf->SetTitle('Pending Balance Report');
        $pdf->SetFont('Arial','B',10);

        $yaxis = $pdf->GetY();

        $file_name="Pending Balance Report";
        include("rpt_header.php");
        
        $pdf->SetY($header_end);

        $sy = $pdf->GetY();
        if(!empty($from_date)){
            $pdf->Cell(0,7,'Party Overall Pending -  ('.date('d-m-Y',strtotime($from_date))." - ".date('d-m-Y',strtotime($to_date)).' )',0,1,'C',0);
        }else{
            $pdf->Cell(0,7,'Party Overall Pending - '.date('d-m-Y',strtotime($to_date)),0,1,'C',0);
        }

        $current_y = $pdf->GetY();
        $pdf->SetY($yaxis);
        $pdf->SetX(10);

        $pdf->Cell(190, ($current_y - $yaxis), '', 1, 1, 'L', 0);
        $party_name = "";
        $pdf->SetFont('Arial', 'B', 8);

        $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'name_mobile_city');
        if(!empty($party_name)) { 
            $party_name = $obj->encode_decode('decrypt', $party_name);
            $pdf->SetX(10);
            $pdf->Cell(0,7,'Customer Name - '.html_entity_decode($party_name,ENT_QUOTES),1,1,'C',0); 
        }
        
        $pdf->SetFont('Arial','B',9);

        $pdf->SetX(10);
        $pdf->Cell(15,8,'S.No.',1,0,'C',0);
        $pdf->SetX(25);
        $pdf->Cell(25,8,'Date',1,0,'C',0);
        $pdf->SetX(50);
        $pdf->Cell(40,8,'Bill Number',1,0,'C',0);
        $pdf->SetX(90);
        $pdf->Cell(40,8,'Type',1,0,'C',0);
        $pdf->SetX(130);
        $pdf->Cell(35,8,'Credit',1,0,'C',0);
        $pdf->SetX(165);
        $pdf->Cell(35,8,'Debit',1,1,'C',0);
        $pdf->SetFont('Arial','',8);

        $index = 0;
        

        $credit_amount = 0; $debit_amount = 0;

        $opening_balance_list = array();
        $opening_balance_list = $obj->getOpeningBalance($party_id,$from_date,$to_date,$GLOBALS['bill_company_id']);
        $opening_debit = 0; $opening_credit = 0;
        if(!empty($opening_balance_list)) {
            foreach($opening_balance_list as $data) {
                if(!empty($data['debit'])) {
                    $opening_debit += $data['debit'];
                }

                if(!empty($data['credit'])) {
                    $opening_credit += $data['credit'];
                }
            }
        }

        if(!empty($data['opening_balance']))
        {
            if($data['opening_balance_type'] == 'Credit')
            {
                $opening_credit += $data['opening_balance'];
            }
            if($data['opening_balance_type'] == 'Debit')
            {
                $opening_debit += $data['opening_balance'];
            }
        } 

        if(!empty($opening_debit) || !empty($opening_credit)) {

            $pdf->Cell(120,8,'Opening Balance',1,0,'R',0);
            if($opening_credit > $opening_debit) {
                $credit_amount = $opening_credit - $opening_debit;
                $pdf->Cell(35,8,$obj->numberFormat($credit_amount,2),1,0,'R',0); 
                $pdf->Cell(35,8,'',1,1,'C',0);
            } 
            if($opening_debit > $opening_credit){
                $debit_amount = $opening_debit - $opening_credit;
                $pdf->Cell(35,8,'',1,0,'C',0);
                $pdf->Cell(35,8,$obj->numberFormat($debit_amount,2),1,1,'R',0);  
            }  
        }
        if(!empty($total_records_list)) {
            $sno = 1;
            foreach($total_records_list as $key => $val) {
                if($val['bill_type'] != 'Party Opening Balance'){
                    if($pdf->GetY()>250){
                        $pdf->AddPage();
                        
                        $file_name="Pending Balance Report";
                        include("rpt_header.php");
                        
                        $pdf->SetY($header_end);

                        $current_y = $pdf->GetY();
                        
                        $pdf->SetY($yaxis);
                        $pdf->SetX(10);

                        $pdf->Cell(190, ($current_y - $yaxis), '', 1, 1, 'L', 0);
                
                        // $pdf->SetY($yaxis);
                        // $pdf->SetX(10);
                        $party_name = $obj->getTableColumnValue($GLOBALS['party_table'], 'party_id', $party_id, 'party_name');
                        if(!empty($party_name)) { 
                            $party_name = $obj->encode_decode('decrypt', $party_name);
                            $pdf->SetX(10);
                            $pdf->SetFont('Arial','B',8);
                            $pdf->Cell(0,7,'Customer Name - '.html_entity_decode($party_name,ENT_QUOTES),1,1,'C',0); 
                        }
                        
                        $party_name = "";
                        $pdf->SetFont('Arial', 'B', 10);
                        $pdf->SetX(10);
                        $pdf->Cell(15,8,'S.No.',1,0,'C',0);
                        $pdf->SetX(25);
                        $pdf->Cell(25,8,'Date',1,0,'C',0);
                        $pdf->SetX(50);
                        $pdf->Cell(40,8,'Bill Number',1,0,'C',0);
                        $pdf->SetX(90);
                        $pdf->Cell(40,8,'Type',1,0,'C',0);
                        $pdf->SetX(130);
                        $pdf->Cell(35,8,'Credit',1,0,'C',0);
                        $pdf->SetX(165);
                        $pdf->Cell(35,8,'Debit',1,1,'C',0);
                        $pdf->SetFont('Arial','',8);
                        
                    }
                    
                    
                    $index = $key + 1;
                    // $index = $key + 1;
                    
                    $pdf->SetX(10);
                    $pdf->Cell(15,8,$sno,0,0,'C',0);
                    $pdf->SetX(25);
                    if(!empty($val['bill_date']))
                    {
                        $pdf->SetX(25);
                        $pdf->Cell(25,8,date('d-m-Y',strtotime($val['bill_date'])),0,0,'C',0);
                    }
                    
                    if(!empty($val['bill_number'])) {
                        $pdf->SetX(50);
                        $pdf->Cell(40,8,$val['bill_number'],0,0,'L',0);
                    }
                    if(!empty($val['bill_type'])) {
                        $pdf->SetX(90);
                        $pdf->Cell(40,8,$val['bill_type'],0,0,'L',0);
                    }
                    if(!empty($val['credit']))
                    {
                        $credit_amount+=$val['credit']; 
                        $pdf->SetX(130);
                        $pdf->Cell(35,8,$obj->numberFormat($val['credit'],2),0,0,'R',0);
                        
                    } else{
                          $pdf->SetX(130);
                        $pdf->Cell(35,8,'-',0,0,'R',0);
                    }
                    
                        
                    if(!empty($val['debit']))
                    {
                        $debit_amount+=$val['debit']; 
                        $pdf->SetX(165);
                        $pdf->Cell(35,8,$obj->numberFormat($val['debit'],2),0,0,'R',0);
                        
                    }else{
                           $pdf->SetX(165);
                        $pdf->Cell(35,8,'-',0,0,'R',0);
                    }

                    
                    $pdf->SetX(10);
                    $pdf->Cell(15,8,'',1,0,'C',0);
                    $pdf->SetX(25);
                    $pdf->Cell(25,8,'',1,0,'C',0);
                    $pdf->SetX(50);
                    $pdf->Cell(40,8,'',1,0,'C',0);
                    $pdf->SetX(90);
                    $pdf->Cell(40,8,'',1,0,'C',0);
                    $pdf->SetX(130);
                    $pdf->Cell(35,8,'',1,0,'C',0);
                    $pdf->SetX(165);
                    $pdf->Cell(35,8,'',1,1,'C',0);
                    $sno++;
                }              
                    
            }
            
            $display_status ="";
            $pdf->SetFont('Arial','B',8);

            if($credit_amount < $debit_amount )
            {
                $display_status="Current Balance";
            }   
            else{
                $display_status ="Current Balance";
            }
            $pdf->SetX(10);
            $pdf->Cell(120,8,'Total',1,0,'R',0);
            if(!empty($credit_amount)){ 
                $pdf->SetX(130);
                $pdf->Cell(35,8,$obj->numberFormat($credit_amount,2),0,0,'R',0);
                // $pdf->SetX(165);
                
            } else{
                    $pdf->SetX(130);
                $pdf->Cell(35,8,'-',0,0,'R',0);
            }
            if(!empty($debit_amount)){ 
                // $pdf->SetX(130);
                $pdf->SetX(165);
                $pdf->Cell(35,8,$obj->numberFormat($debit_amount,2),0,0,'R',0);
            }else{
                 $pdf->SetX(165);
                $pdf->Cell(35,8,'-',0,0,'R',0);
            }
            $pdf->SetX(130);
            $pdf->Cell(35,8,'',1,0,'R',0);
            $pdf->SetX(165);
            $pdf->Cell(35,8,'',1,1,'R',0);

            $pdf->SetX(10);
            $pdf->Cell(120,8,$display_status,1,0,'R',0);
            if($credit_amount > $debit_amount) { 
                $pdf->SetX(130);
                $pdf->Cell(35,8,$obj->numberFormat(($credit_amount  -$debit_amount),2),1,0,'R',0); 
                $pdf->SetX(165);
                $pdf->Cell(35,8,'-',1,0,'R',0);
            } 
            if($debit_amount > $credit_amount){ 
                $pdf->SetX(130);
                $pdf->Cell(35,8,'-',1,0,'R',0); 
                $pdf->SetX(165);
                $pdf->Cell(35,8,$obj->numberFormat(($debit_amount - $credit_amount),2),1,1,'R',0);
            }
        }

    }


    $pdf->OutPut();

?>

