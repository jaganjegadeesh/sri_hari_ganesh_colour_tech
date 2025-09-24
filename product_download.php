<?php 
    include("include_user_check_and_files.php");
?>
    
    <script type="text/javascript" src="include/js/xlsx.full.min.js"></script>
    <table id="tbl_product_list" class="data-table table nowrap tablefont" style="margin: auto; width: 900px;display:none;">
        <thead class="thead-dark">
            <tr>
                <th style="text-align: center; width: 50px;">S.No</th>
                <th style="text-align: center; width: 125px;">Product Type</th>
                <th style="text-align: center; width: 125px;">Material Type</th>
                <th style="text-align: center; width: 125px;">Product Name</th>
                <th style="text-align: center; width: 125px;">Unit</th>               
            </tr>
        </thead>
        
        <tbody>
            <?php 
                $search_text = "";
                if(isset($_REQUEST['search_text'])) {
                    $search_text = $_REQUEST['search_text'];
                    $search_text = trim($search_text);
                }

                $product_type = "";
                if(isset($_REQUEST['product_type'])) {
                    $product_type = $_REQUEST['product_type'];
                    $product_type = trim($product_type);
                }

                $material_type = "";
                if(isset($_REQUEST['material_type'])) {
                    $material_type = $_REQUEST['material_type'];
                    $material_type = trim($material_type);
                }
                $total_records_list = array();        
                $total_records_list = $obj->GetProductList($product_type, $material_type);

                if(!empty($search_text)) {
                    $search_text = strtolower($search_text);
                    $list = array();
                    if(!empty($total_records_list)) {
                        foreach ($total_records_list as $val) {
                            if((strpos(strtolower(html_entity_decode($obj->encode_decode('decrypt', $val['product_name']))), $search_text) !== false)) {
                                $list[] = $val;
                            }
                        }
                    }
                    $total_records_list = $list;
                }

                $show_records_list = array();
                if(!empty($total_records_list)) {
                    foreach($total_records_list as $key => $val) {
                        $show_records_list[] = $val;
                    }
                }

                if(!empty($show_records_list)) {
                    $sno = 1;
                    foreach($show_records_list as $key => $list) {
                        $index = $key + 1; ?>
                        <tr>
                            <td class="text-center px-2 py-2"><?php echo $sno; ?></td>
                            <td class="text-center">
                                <?php
                                    if(!empty($list['product_type'])){
                                        if($list['product_type'] == "1"){
                                            echo "Raw Material";
                                        }else if($list['product_type'] == "2"){
                                            echo "Finished";
                                        }
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    if(!empty($list['material_type'])){
                                        if($list['material_type'] == "1"){
                                            echo "Reel";
                                        }else if($list['material_type'] == "2"){
                                            echo "Chemical";
                                        }else if($list['material_type'] == "3"){
                                            echo "Bag";
                                        }
                                    }else{
                                        echo "-";
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    if(!empty($list['product_name'])){
                                        echo $obj->encode_decode('decrypt',$list['product_name']);
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    if(!empty($list['unit_name'])){
                                        echo $obj->encode_decode('decrypt',$list['unit_name']);
                                    }
                                ?>
                            </td>
                        </tr>
                        <?php 
                        $sno++;
                    }
                } 
            ?>
        </tbody>
    </table>
    
    <script>
        ExportToExcel('xlsx');
        function ExportToExcel(type, fn, dl) {
            var elt = document.getElementById('tbl_product_list');
            var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
            return dl ?
            XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
            XLSX.writeFile(wb, fn || ('product_list.' + (type || 'xlsx')));
        }
        window.open("product.php","_self");
    </script>