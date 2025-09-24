function MaterialType(){
    let product_type = $('#product_type').val();
    if (jQuery('select[name="selected_item_id"]').length > 0) {
        jQuery('select[name="selected_item_id"]').html('<option value="">Select Product</option>');
    }                                    
    if (jQuery('select[name="brand_id"]').length > 0) {
        jQuery('select[name="brand_id"]').html('');
    }                                         
     $('#qty_weight').html('Qty');            
    if(product_type == "1"){
        $('.rawmaterial').removeClass('d-none');
        $('.finishedmaterial').addClass('d-none');        
        $('.brand_cover').addClass('d-none');
    }else if(product_type == "2"){
        $('.rawmaterial').addClass('d-none');
        $('.finishedmaterial').removeClass('d-none');
        $('.brand_cover').removeClass('d-none');    
        $('.reel_cover').addClass('d-none');
        $('.gsm_cover').addClass('d-none');
        $('.size_cover').addClass('d-none');     
        $('#material_type').val('').trigger('change')    
        validateAll();                                
    }    
}

function getBrands(product_type,godown_id){
	var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
                var post_url = "material_transfer_table.php?getstockbrand=1&finished_godown_id=" + godown_id + '&finished_product_id=' + product_type;
                jQuery.ajax({
                    url: post_url, success: function (result) {
                        if (jQuery('select[name="brand_id"]').length > 0) {
                            jQuery('select[name="brand_id"]').html(result);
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

function getBrandProducts(){
    let brand_id = $('#brand_id').val();
    let godown_id = "";
    let product_type = "";
    if ($('select[name="from_godown_id"]').prop('disabled')) {
        godown_id = $('input[name="from_godown"]').val();
    } else {
        godown_id = $('select[name="from_godown_id"]').val();
    }    
    if ($('select[name="product_type"]').prop('disabled')) {
        product_type = $('input[name="product_type"]').val();
    } else {
        product_type = $('select[name="product_type"]').val();
    }

	var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
                var post_url = "material_transfer_table.php?showbrand_products=1&brand_id=" + brand_id + '&godown_id='+godown_id +'&product_type='+product_type;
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

function getproductUnit(){
    let godown_id = "";
    let product_type = "";
    let raw_material_type = "";

    if ($('select[name="product_type"]').prop('disabled')) {
        product_type = $('input[name="product_type"]').val();
    } else {
        product_type = $('select[name="product_type"]').val();
    }

    if ($('select[name="from_godown_id"]').prop('disabled')) {
        godown_id = $('input[name="from_godown"]').val();
    } else {
        godown_id = $('select[name="from_godown_id"]').val();
    }

    if (product_type == "1") {
        if ($('select[name="material_type"]').prop('disabled')) {
            raw_material_type = $('input[name="material_type"]').val();
        } else {
            raw_material_type = $('select[name="material_type"]').val();
        }
    }
    let product_id = $('#selected_item_id').val();
	var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
                var post_url = "material_transfer_table.php?showproduct_id=1&product_id=" + product_id + '&product_type='+ product_type + '&raw_material_types='+ raw_material_type+'&godown_id='+godown_id;
                jQuery.ajax({
                    url: post_url, success: function (result) {
                        if (jQuery('select[name="selected_unit_id"]').length > 0) {
                            jQuery('select[name="selected_unit_id"]').html(result);
                        }       
                        if(product_type == "2"){
                            let brand_id = $('#brand_id').val();
                            $("input[name='selected_quantity']").prop("readonly", true);                       
                            var post_url_bags = "sales_changes.php?GetUnitForProduct=" + product_id + '&godown_id=' + godown_id + '&brand_id=' + brand_id;
                            jQuery.ajax({
                                url: post_url_bags, success: function (resultsbags) {          
                                    resultsbags = resultsbags.trim();
                                    resultsbags = resultsbags.split("$$$");                                                      
                                    if (jQuery('select[name="selected_bags"]').length > 0) {
                                        $("select[name='selected_bags'").empty().html(resultsbags[1]).trigger('change');
                                    }            
                                }
                            });
                        }     
                        if(raw_material_type == "1"){
                            var post_url_reel = "material_transfer_table.php?getreelnumber=" + product_id + '&product_type='+ product_type + '&raw_material_types='+ raw_material_type+'&godown_id='+godown_id;
                            jQuery.ajax({
                                url: post_url_reel, success: function (results) {                            
                                    if (jQuery('select[name="selected_reel_number"]').length > 0) {
                                        jQuery('select[name="selected_reel_number"]').html(results);
                                    }            
                                }
                            });
                        }else{
                            $('#selected_quantity').focus();                                                                 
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

function checkRawMaterialType(){
    let raw_material_type = $('#material_type').val();
    if(raw_material_type == "1"){
        $('.rawmaterial_fields').removeClass('d-none');
        $('#qty_weight').html('Weight');
        $('.reel_cover').removeClass('d-none');
        $('.gsm_cover').removeClass('d-none');
        $('.size_cover').removeClass('d-none');        
        $('.finishedbags').addClass('d-none');      
        $("input[name='selected_quantity']").prop("readonly", false);                  
        validateAll();                                        
    }else{
        $('.rawmaterial_fields').addClass('d-none');
        $('#qty_weight').html('Qty');        
        $('.reel_cover').addClass('d-none');
        $('.gsm_cover').addClass('d-none');
        $('.size_cover').addClass('d-none');                        
        $('.finishedbags').removeClass('d-none');         
        $("input[name='selected_quantity']").prop("readonly", true);                       
        validateAll();                                        
    }
}

function getMaterialProducts(product_type,material_type,godown_id){
    let raw_material_type = material_type;
	var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
                var post_url = "material_transfer_table.php?raw_material_type=" + raw_material_type + '&product_type='+product_type+'&godown_id='+godown_id;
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

function getreelDetails(){
    let id = $('#selected_reel_number').val();
    var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
                var post_url = "stock_adjustment_table.php?getreelnodetails=" + id;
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
                        if (jQuery('select[name="selected_unit_id"]').length > 0) {
                            jQuery('select[name="selected_unit_id"]').html(result[2]);
                        }           
                        $('#selected_quantity').focus();                                     
                    }
                })                
			}
			else {
				window.location.reload();
			}
		}
	});        
}

function AddStockProducts(form_name) {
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

				var from_godown_id = ""; var to_godown_id = "";
				if (jQuery('select[name="from_godown_id"]').is(":visible")) {
					
					if(jQuery('select[name="from_godown_id"]').length > 0) {
						from_godown_id = jQuery('select[name="from_godown_id"]').val();
						from_godown_id = jQuery.trim(from_godown_id);
						if(typeof from_godown_id == "undefined" || from_godown_id == "" || from_godown_id == 0) {
							all_errors_check = 0;
                            throwerrormsg('from_godown_id', 'select', 'From Godown',form_name );                            
						}
					}
				}else{
					if(jQuery('input[name="from_godown"]').length > 0) {
						from_godown_id = jQuery('input[name="from_godown"]').val();
						from_godown_id = jQuery.trim(from_godown_id);
						if(typeof from_godown_id == "undefined" || from_godown_id == "" || from_godown_id == 0) {
							all_errors_check = 0;
						}
					}
				}

				if (jQuery('select[name="to_godown_id"]').is(":visible")) {
					if(jQuery('select[name="to_godown_id"]').length > 0) {
						to_godown_id = jQuery('select[name="to_godown_id"]').val();
						to_godown_id = jQuery.trim(to_godown_id);
						if(typeof to_godown_id == "undefined" || to_godown_id == "" || to_godown_id == 0) {
							all_errors_check = 0;
                            throwerrormsg('to_godown_id', 'select', 'To Godown',form_name );                            
						}
					}
				}else{
					if(jQuery('input[name="to_godown"]').length > 0) {
						to_godown_id = jQuery('input[name="to_godown"]').val();
						to_godown_id = jQuery.trim(to_godown_id);
						if(typeof to_godown_id == "undefined" || to_godown_id == "" || to_godown_id == 0) {
							all_errors_check = 0;
						}
					}
				}

                var product_type = "";
                if(jQuery('select[name="product_type"]').is(":visible")) {
                    if(jQuery('select[name="product_type"]').length > 0) {
                        product_type = jQuery('select[name="product_type"]').val();
                        product_type = jQuery.trim(product_type);
                        if(typeof product_type == "undefined" || product_type == "" || product_type == 0) {
                            all_errors_check = 0;
                            throwerrormsg('product_type', 'select', 'Material Type',form_name );                            
                        }
                    }
                }else{
                    product_type = jQuery('input[name="product_type"]').val();                    
                }
                var material_type = "";
                var selected_reel_number = "";
                var gsm_id = "";
                var reel_id = "";
                if(product_type == "1"){
                    if(jQuery('select[name="material_type"]').is(":visible")) {
                        if(jQuery('select[name="material_type"]').length > 0) {
                            material_type = jQuery('select[name="material_type"]').val();
                            material_type = jQuery.trim(material_type);
                            if(typeof material_type == "undefined" || material_type == "" || material_type == 0) {
                                all_errors_check = 0;
                                throwerrormsg('material_type', 'select', 'Raw Material Type',form_name );                            
                            }
                        }
                    }else{
                        material_type = jQuery('input[name="material_type"]').val();                        
                    }
                    if(jQuery('select[name="selected_reel_number"]').is(":visible")) {
                        if(jQuery('select[name="selected_reel_number"]').length > 0) {
                            selected_reel_number = jQuery('select[name="selected_reel_number"]').val();
                            selected_reel_number = jQuery.trim(selected_reel_number);
                            if(typeof selected_reel_number == "undefined" || selected_reel_number == "" || selected_reel_number == 0) {
                                all_errors_check = 0;
                                throwerrormsg('selected_reel_number', 'select', 'Reel Number',form_name );                            
                            }
                        }
                    }                    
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
                }
                var brand_id=""; var bag_stock_id = "";
                if(product_type == "2"){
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
                    if(jQuery('select[name="selected_bags"]').is(":visible")) {
                        if(jQuery('select[name="selected_bags"]').length > 0) {
                            bag_stock_id = jQuery('select[name="selected_bags"]').val();
                            bag_stock_id = jQuery.trim(bag_stock_id);
                            if(typeof bag_stock_id == "undefined" || bag_stock_id == "" || bag_stock_id == 0) {
                                all_errors_check = 0;
                                throwerrormsg('selected_bags', 'select', 'Bags',form_name );                            
                            }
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
                var selected_unit_id = "";
                
                if(jQuery('select[name="selected_unit_id"]').length > 0) {
                    selected_unit_id = jQuery('select[name="selected_unit_id"]').val();
                    selected_unit_id = jQuery.trim(selected_unit_id);
                    if(typeof selected_unit_id == "undefined" || selected_unit_id == "" || selected_unit_id == 0) {
                        all_errors_check = 0;
                        throwerrormsg('selected_unit_id', 'select', 'Unit',form_name );                        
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

                var total_qty="";
                if (jQuery('input[name="total_qty"]').length > 0) {
                    total_qty = jQuery('input[name="total_qty"]').val();
                    if (typeof total_qty != "undefined") {
                        total_qty = total_qty.replace(/ /g, '');
                        total_qty = total_qty.trim();
                    }
                    else {
                        all_errors_check = 0;
                    }
                }

                var selected_stock_action = "";
                if(jQuery('select[name="selected_stock_action"]').length > 0) {
                    selected_stock_action = jQuery('select[name="selected_stock_action"]').val();
                    selected_stock_action = jQuery.trim(selected_stock_action);
                    if(typeof selected_stock_action == "undefined" || selected_stock_action == "" || selected_stock_action == 0) {
                        all_errors_check = 0;
                            throwerrormsg('selected_stock_action', 'select', 'Action',form_name );                        
                    }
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
                                if(jQuery(this).find('input[name="reel_number_stock_id[]"]').length > 0) {
									var prev_reel_number = jQuery(this).find('input[name="reel_number_stock_id[]"]').val();
								}
								if(jQuery(this).find('input[name="unit_id[]"]').length > 0) {
                                   var prev_unit_id = jQuery(this).find('input[name="unit_id[]"]').val();
                                }                                
                                if(product_type == "1"){
                                    if(material_type == "1"){
                                        if (prev_product_id == selected_product_id &&  prev_reel_number == selected_reel_number ) {
                                            add = 0;
                                        }
                                    }else{
                                        if (prev_product_id == selected_product_id &&  prev_unit_id == selected_unit_id ) {
                                            add = 0;
                                        }                                        
                                    }
                                }else{
                                    if (prev_product_id == selected_product_id &&  prev_brand_id == brand_id ) {
                                        add = 0;
                                    }                                        
                                }
                            });
                        }
                    }
                    if(parseFloat(add) == 1) {
                        var product_count = 0;
                        product_count = jQuery('input[name="product_count"]').val();
                        product_count = parseInt(product_count) + 1;
                        jQuery('input[name="product_count"]').val(product_count);
                        var post_url = "";
                        if(form_name == "stock_adjustment_form"){
                            post_url = "stock_adjustment_table.php?product_row_index="+product_count+"&selected_product_id="+selected_product_id+"&selected_unit_id="+selected_unit_id+"&selected_quantity="+selected_quantity+"&selected_stock_action="+selected_stock_action+"&selected_godown_id="+godown_id+"&product_types="+product_type+"&material_types="+material_type+"&brand_ids="+brand_id+'&selected_reel_number='+selected_reel_number+'&gsm_id='+gsm_id+'&reel_id='+reel_id;
                        }else{
                            post_url = "material_transfer_table.php?product_row_index="+product_count+"&selected_product_id="+selected_product_id+"&selected_unit_id="+selected_unit_id+"&selected_quantity="+selected_quantity+"&selected_stock_action="+selected_stock_action+"&selected_godown_id="+godown_id+"&product_types="+product_type+"&material_types="+material_type+"&brand_ids="+brand_id+'&selected_reel_number='+selected_reel_number+'&gsm_id='+gsm_id+'&reel_id='+reel_id+'&bag_stock_id='+bag_stock_id;
                        }
                        

                        jQuery.ajax({
                            url: post_url, success: function (result) {
                                if (jQuery('.stock_adjustment_table tbody').find('tr').length > 0) {
                                    jQuery('.stock_adjustment_table tbody').find('tr:first').before(result);
                                }
                                else {
                                    jQuery('.stock_adjustment_table tbody').append(result);
                                }
                            
                                if(jQuery('select[name="selected_godown_id"]').length > 0) {
                                    jQuery('select[name="selected_godown_id"]').attr('disabled', true);
                                    if(jQuery('input[name="selected_godown_id"]').length > 0) {
                                        if(godown_id != "") {
                                            jQuery('input[name="selected_godown_id"]').attr('disabled', false);
                                            jQuery('input[name="selected_godown_id"]').val(godown_id);
                                        }
                                    }
                                }
								if(jQuery('select[name="from_godown_id"]').length > 0) {
                                    jQuery('select[name="from_godown_id"]').attr('disabled', true);
                                    if(jQuery('input[name="from_godown"]').length > 0) {
                                        if(from_godown_id != "") {
                                            jQuery('input[name="from_godown"]').val(from_godown_id);
                                        }
                                    }
                                }
								if(jQuery('select[name="to_godown_id"]').length > 0) {
                                    jQuery('select[name="to_godown_id"]').attr('disabled', true);
                                    if(jQuery('input[name="to_godown"]').length > 0) {
                                        if(to_godown_id != "") {
                                            jQuery('input[name="to_godown"]').val(to_godown_id);
                                        }
                                    }
                                }

                                if(jQuery('select[name="product_type"]').length > 0) {
                                    jQuery('select[name="product_type"]').attr('disabled', true);
                                    if(jQuery('input[name="product_type"]').length > 0) {
                                        if(product_type != "") {
                                            jQuery('input[name="product_type"]').val(product_type);
                                        }
                                    }
                                }
                                if(jQuery('select[name="material_type"]').length > 0) {
                                    jQuery('select[name="material_type"]').attr('disabled', true);
                                    if(jQuery('input[name="material_type"]').length > 0) {
                                        if(material_type != "") {
                                            jQuery('input[name="material_type"]').val(material_type);
                                        }
                                    }
                                }
                                if(jQuery('select[name="selected_brand_id"]').length > 0) {
                                    jQuery('select[name="selected_brand_id"]').val('').trigger('change');
                                }
                                // if(jQuery('select[name="selected_godown_id"]').length > 0) {
                                //     jQuery('select[name="selected_godown_id"]').val('').trigger('change');
                                // }
                                if(jQuery('select[name="selected_item_id"]').length > 0) {
                                    jQuery('select[name="selected_item_id"]').val('').trigger('change').select2('open');
                                }
                                if(jQuery('select[name="selected_unit_id"]').length > 0) {
                                    jQuery('select[name="selected_unit_id"]').val('').trigger('change');
                                }
                                if(jQuery('input[name="selected_quantity"]').length > 0) {
                                    jQuery('input[name="selected_quantity"]').val('');
                                }
                                if(jQuery('select[name="selected_reel_number"]').length > 0) {
                                    jQuery('select[name="selected_reel_number"]').val('').trigger('change');
                                }
                                if(jQuery('select[name="gsm_id"]').length > 0) {
                                    jQuery('select[name="gsm_id"]').val('').trigger('change');
                                }
                                if(jQuery('select[name="reel_id"]').length > 0) {
                                    jQuery('select[name="reel_id"]').val('').trigger('change');
                                }                                                                
                                if(jQuery('input[name="total_qty"]').length > 0) {
                                    jQuery('input[name="total_qty"]').val('');
                                }
                                if(jQuery('select[name="selected_stock_action"]').length > 0) {
                                    jQuery('select[name="selected_stock_action"]').val('').trigger('change');
                                }
                                removestock();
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
                        if (jQuery('select[name="from_godown_id"]').length > 0) { 
                            jQuery('select[name="from_godown_id"]').attr('disabled',false);
                        }                                                                                        
                        if (jQuery('select[name="to_godown_id"]').length > 0) { 
                            jQuery('select[name="to_godown_id"]').attr('disabled',false);
                        }                                                                                                                
                        if (jQuery('select[name="product_type"]').length > 0) { 
                            jQuery('select[name="product_type"]').attr('disabled',false);
                        }                                                                                                                                        
                        $("input[name='selected_quantity']").prop("readonly", false);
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
function show_to_godown(from_godown_id) {
	var check_login_session = 1;
	var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
				
				var post_url = "material_transfer_table.php?from_godown_id=" + from_godown_id;
				jQuery.ajax({
					url: post_url, success: function (to_godown_id) {
						if (jQuery('select[name="to_godown_id"]').length > 0) {
							jQuery('select[name="to_godown_id"]').html(to_godown_id);
                            validateAll();
						}
					}
				});
			}
			else {
				window.location.reload();
			}
		}
	});
}


function getStock() {
	if (jQuery('#span_stock').length > 0) {
		jQuery('#span_stock').html('');
	}

    var product_type = "";
    if ($('select[name="product_type"]').prop('disabled')) {
        product_type = $('input[name="product_type"]').val();
    } else {
        product_type = $('select[name="product_type"]').val();
    }    

    var material_type = "";
    if ($('select[name="material_type"]').prop('disabled')) {
        material_type = $('input[name="material_type"]').val();
    } else {
        material_type = $('select[name="material_type"]').val();
    }
    
	var godown_id = "";
    if ($('select[name="from_godown_id"]').prop('disabled')) {
        godown_id = $('input[name="from_godown"]').val();
    } else {
        godown_id = $('select[name="from_godown_id"]').val();
    }    
	// if (jQuery('select[name="selected_godown_id"]').length > 0) {
	// 	godown_id = jQuery('select[name="selected_godown_id"]').val();
	// }

	var brand_id = "";
	if (jQuery('select[name="brand_id"]').length > 0) {
		brand_id = jQuery('select[name="brand_id"]').val();
	}

	var product_id = "";
	if (jQuery('select[name="selected_item_id"]').length > 0) {
		product_id = jQuery('select[name="selected_item_id"]').val();
	}

	var reel_number = "";
	if (jQuery('select[name="selected_reel_number"]').length > 0) {
		reel_number = jQuery('select[name="selected_reel_number"]').val();
	}
	var gsm_id = "";
	if (jQuery('select[name="gsm_id"]').length > 0) {
		gsm_id = jQuery('select[name="gsm_id"]').val();
	}
	var reel_id = "";
	if (jQuery('select[name="reel_id"]').length > 0) {
		reel_id = jQuery('select[name="reel_id"]').val();
	}    
    var unit_id = "";
	if (jQuery('select[name="selected_unit_id"]').length > 0) {
		unit_id = jQuery('select[name="selected_unit_id"]').val();
	}

	if (godown_id != "") {
		var check_login_session = 1;
		var post_url = "dashboard_changes.php?check_login_session=1";
		jQuery.ajax({
			url: post_url, success: function (check_login_session) {
				if (check_login_session == 1) {

					var post_url = "stock_adjustment_table.php?getStock=" + product_id + "&godown_id_stock=" + godown_id +"&brand_id_stock="+brand_id +"&product_type_stock="+product_type+"&unit_id="+unit_id+"&material_type_stock="+material_type+'&reel_number_stock='+reel_number+'&gsm_id_stock='+gsm_id+'&reel_id_stock='+reel_id;
					jQuery.ajax({
						url: post_url, success: function (result) {
							jQuery('#span_stock').removeClass('d-none');
							if (jQuery('#span_stock').length > 0) {
								jQuery('#span_stock').html(result);
							}
						}
					});

				}
				else {
					window.location.reload();
				}
			}
		});
	}
}

function removestock(){
	if (jQuery('#span_stock').length > 0) {
		jQuery('#span_stock').html('');
	}    
}

function GetProductBags() {
    var bag_id = '';
    if (jQuery('select[name="selected_bags"]').length > 0) {
        bag_id = jQuery('select[name="selected_bags"]').val();
    }
    var check_login_session = 1;
    if (bag_id != '') {
        $("input[name='selected_quantity'").val('');
        var post_url = "dashboard_changes.php?check_login_session=1";
        jQuery.ajax({
            url: post_url, success: function (check_login_session) {
                if (check_login_session == 1) {
                    var post_url = "sales_changes.php?GetBagWeightProduct=" + bag_id;
                    jQuery.ajax({
                        url: post_url, success: function (result) {
                            if (result != '') {
                                result = result.trim();
                                console.log(result);
                                let quantity = $("input[name='selected_quantity'").val();
                                let total_weight = quantity + result;
                                $("input[name='selected_quantity'").val(total_weight);
                                $("input[name='selected_quantity']").prop("readonly", true);
                            } else {
                            }
                        }
                    });
                }
            }
        });
    }
}