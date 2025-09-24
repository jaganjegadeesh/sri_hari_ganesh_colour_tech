function getBrandProducts(){
    let brand_id = $('#brand_id').val();
	var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
                var post_url = "stock_adjustment_table.php?brand_id=" + brand_id;
                jQuery.ajax({
                    url: post_url, success: function (result) {
                        if (jQuery('select[name="selected_item_id"]').length > 0) {
                            jQuery('select[name="selected_item_id"]').html(result);
                        }                        
                    }
                })

			}
			else {
				window.location.reload();
			}
		}
	});        
}

function getproductDetails(){
    let id = $('#selected_item_id').val();
    var reelunit = $('#selected_item_id option:selected').data('unit');
    var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
                var post_url = "stock_adjustment_table.php?getproductdetails=" + id;
                jQuery.ajax({
                    url: post_url, success: function (result) {
                        result = result.trim();
                        result = result.split("$$$");                        
                        if (jQuery('select[name="gsm_id"]').length > 0) {
                            jQuery('select[name="gsm_id"]').html(result[0]);
                        }                        
                        if (jQuery('select[name="reel_id"]').length > 0) {
                            jQuery('select[name="reel_id"]').html(result[1]);
                        }          
                        $('#selected_quantity').focus(); 
                        if(id != '') {
                            console.log(reelunit);
                            if(jQuery('select[name="unit_name"]').length > 0) {
                               jQuery('select[name="unit_name"]').html('<option value="'+reelunit+'">'+reelunit+'</option>').trigger('change');
                            }
                            // if($(".unit_name").length > 0) {
                            //     $(".unit_name").val(reelunit);
                            // }     
                        }                                                            
                    }
                })                
			}
			else {
				window.location.reload();
			}
		}
	});            
}

function AddDetails(form_name){
    var check_login_session = 1; var all_errors_check = 1;
	var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {

				if (jQuery('.infos').length > 0) {
					jQuery('.infos').each(function() { jQuery(this).remove(); });
				}

                var godown_id = "";
                if(jQuery('select[name="selected_godown_id"]').is(":visible")) {
                    if(jQuery('select[name="selected_godown_id"]').length > 0) {
                        godown_id = jQuery('select[name="selected_godown_id"]').val();
                        godown_id = jQuery.trim(godown_id);
                        if(typeof godown_id == "undefined" || godown_id == "" || godown_id == 0) {
                            all_errors_check = 0;
                            throwerrormsg('selected_godown_id', 'select', 'Godown',form_name );                            
                        }
                    }
                }

                var gsm_id = "";
                var reel_id = "";
                if(jQuery('select[name="gsm_id"]').is(":visible")) {
                    if(jQuery('select[name="gsm_id"]').length > 0) {
                        gsm_id = jQuery('select[name="gsm_id"]').val();
                        gsm_id = jQuery.trim(gsm_id);
                        if(typeof gsm_id == "undefined" || gsm_id == "" || gsm_id == 0) {
                            all_errors_check = 0;
                            throwerrormsg('gsm_id', 'select', 'Gsm',form_name );                            
                        }
                    }
                }                                        
                if(jQuery('select[name="reel_id"]').is(":visible")) {
                    if(jQuery('select[name="reel_id"]').length > 0) {
                        reel_id = jQuery('select[name="reel_id"]').val();
                        reel_id = jQuery.trim(reel_id);
                        if(typeof reel_id == "undefined" || reel_id == "" || reel_id == 0) {
                            all_errors_check = 0;
                            throwerrormsg('reel_id', 'select', 'Reel Size',form_name );                            
                        }
                    }
                }                                                            

                var brand_id="";
                if(jQuery('select[name="brand_id"]').is(":visible")) {
                    if(jQuery('select[name="brand_id"]').length > 0) {
                        brand_id = jQuery('select[name="brand_id"]').val();
                        brand_id = jQuery.trim(brand_id);
                        if(typeof brand_id == "undefined" || brand_id == "" || brand_id == 0) {
                            all_errors_check = 0;
                            throwerrormsg('brand_id', 'select', 'Brand',form_name );                            
                        }
                    }
                }
                var selected_product_id = "";
                if(jQuery('select[name="selected_item_id"]').is(":visible")) {
                    if(jQuery('select[name="selected_item_id"]').length > 0) {
                        selected_product_id = jQuery('select[name="selected_item_id"]').val();
                        selected_product_id = jQuery.trim(selected_product_id);
                        if(typeof selected_product_id == "undefined" || selected_product_id == "" || selected_product_id == 0) {
                            all_errors_check = 0;
                            throwerrormsg('selected_item_id', 'select', 'Item',form_name );                            
                        }
                    }
                }

                var selected_quantity = "";
                if(jQuery('input[name="selected_quantity"]').length > 0) {
                    selected_quantity = jQuery('input[name="selected_quantity"]').val();
                    selected_quantity = jQuery.trim(selected_quantity);
                    if(typeof selected_quantity == "undefined" || selected_quantity == "") {
                        all_errors_check = 0;
                        throwerrormsg('selected_quantity', 'input', 'Qty',form_name );                        
                    }
                    else if(price_regex.test(selected_quantity) == false) {
                        all_errors_check = 0;
                        throwerrormsg('selected_quantity', 'input', 'Qty',form_name );                                                
                    }
                    else if(parseFloat(selected_quantity) > 99999) {
                        all_errors_check = 0;
                        throwerrormsg('selected_quantity', 'input', 'Qty',form_name );                                                
                    }
                }

                var selected_unit_name = "";
                if (jQuery('input[name="unit_name"]').length > 0) {
                    selected_unit_name =jQuery('input[name="unit_name"]').val();
                }

                if(parseFloat(all_errors_check) == 1) {
                    var add = 1;
                    if(selected_product_id != "") {
                        if(jQuery('input[name="product_id[]"]').length > 0) {
                            jQuery('.stock_adjustment_table tbody').find('tr').each(function () {
                                var prev_product_id = ""; var prev_unit_id = "";
                                prev_product_id = jQuery(this).find('input[name="product_id[]"]').val();
                                if(jQuery(this).find('input[name="brand_id[]"]').length > 0) {
                                    var prev_brand_id = jQuery(this).find('input[name="brand_id[]"]').val();
                                }
                                if (prev_product_id == selected_product_id &&  prev_brand_id == brand_id ) {
                                    add = 0;
                                }                                        
                            });
                        }
                    }
                    if(parseFloat(add) == 1) {
                        var product_count = 0;
                        product_count = jQuery('input[name="product_count"]').val();
                        product_count = parseInt(product_count) + 1;
                        jQuery('input[name="product_count"]').val(product_count);

                        var post_url = "finished_production_changes.php?product_row_index="+product_count+"&selected_product_id="+selected_product_id+"&selected_quantity="+selected_quantity+"&brand_ids="+brand_id+'&gsm_id='+gsm_id+'&reel_id='+reel_id+ "&selected_unit_name=" +selected_unit_name;

                        jQuery.ajax({
                            url: post_url, success: function (result) {
                                if (jQuery('.stock_adjustment_table tbody').find('tr').length > 0) {
                                    jQuery('.stock_adjustment_table tbody').find('tr:first').before(result);
                                }
                                else {
                                    jQuery('.stock_adjustment_table tbody').append(result);
                                }
                            
                                if(jQuery('select[name="selected_brand_id"]').length > 0) {
                                    jQuery('select[name="selected_brand_id"]').val('').trigger('change');
                                }
                                if(jQuery('select[name="selected_item_id"]').length > 0) {
                                    jQuery('select[name="selected_item_id"]').val('').trigger('change').select2('open');
                                }
                                if(jQuery('input[name="selected_quantity"]').length > 0) {
                                    jQuery('input[name="selected_quantity"]').val('');
                                }
                                if(jQuery('select[name="gsm_id"]').length > 0) {
                                    jQuery('select[name="gsm_id"]').val('').trigger('change');
                                }
                                if(jQuery('select[name="reel_id"]').length > 0) {
                                    jQuery('select[name="reel_id"]').val('').trigger('change');
                                }                                                                
                                if (jQuery('#span_stock').length > 0) {
									jQuery('#span_stock').addClass('d-none');
								}
                                if (jQuery('input[name="selected_unit_name"]').length > 0) {
                                    jQuery('input[name="selected_unit_name"]').val('');
                                }
                                if($("[id='unit_name']").length > 0) {
                                    $("[id='unit_name']").html("");
                                }
                            }
                        });
                    }
                    else {
                        jQuery('.stock_adjustment_table').before('<span class="infos w-50 text-center mb-3" style="font-size: 15px;">This Product Already Exists</span>');
                    }
                }
                else {
                    jQuery('.stock_adjustment_table').before('<span class="infos w-50 text-center mb-3" style="font-size: 15px;">Check Product Details</span>');
                }
			}
			else {
				window.location.reload();
			}
		}
	});
}
function DeleteRow(row_index, id_name) {
    var check_login_session = 1;
    var post_url = "dashboard_changes.php?check_login_session=1";
    jQuery.ajax({
        url: post_url, success: function (check_login_session) {
            if (check_login_session == 1) {
                if (jQuery('#' + id_name + row_index).length > 0) {
                    jQuery('#' + id_name + row_index).remove();
                }
                if (id_name == 'product_row') {
                    var product_count = 0;
                    product_count = jQuery('input[name="product_count"]').val();
                    product_count = parseInt(product_count) - 1;
                    jQuery('input[name="product_count"]').val(product_count);
                    if(product_count == 0){
                        if (jQuery('select[name="material_type"]').length > 0) {
                            jQuery('select[name="material_type"]').attr('disabled',false);
                        }                                                        
                        if (jQuery('select[name="godown_type"]').length > 0) {
                            jQuery('select[name="godown_type"]').attr('disabled',false);
                        }                                                                                        
                    }
                }
                SnoCalculation();                
            }
            else {
                window.location.reload();
            }
        }
    });
}
function SnoCalculation() {
    if (jQuery('.sno').length > 0) {
        var row_count = 0;
        row_count = jQuery('.sno').length;
        if (typeof row_count != "undefined" && row_count != null && row_count != 0 && row_count != "") {
            var j = 1;
            var sno = document.getElementsByClassName('sno');
            for (var i = row_count - 1; i >= 0; i--) {
                sno[i].innerHTML = j;
                j = parseInt(j) + 1;
            }
        }
    }
}

function CheckBagCounts(id) {
    var product_id = $("#product_id_" + id).val();
    var quantity = $("#quantity_" + id).val();
    $('#bag_row_' + id).html('');
    console.log(id);
    console.log('called');
    if(quantity != '' && quantity != '0'){
        var post_url = "dashboard_changes.php?check_login_session=1";
        jQuery.ajax({
            url: post_url, success: function (check_login_session) {
                if (check_login_session == 1) {
                    var post_url = "sales_changes.php?showbagcount=1&product_id=" + product_id + '&quantity=' + quantity;
                    jQuery.ajax({
                        url: post_url, success: function (result) {
                            result = result.trim();
                            result = result.split("$$$");
                            console.log(id);
                            $('#bag_count_' + id).val(result[0]);
                            $('#packing_material_id_' + id).val(result[1]);
                            $('#bag_row_' + id).html(result[2]);
                        }
                    })
                }
            }
        });
    }else{
        $('#bag_row_' + id).html('');
    }
}