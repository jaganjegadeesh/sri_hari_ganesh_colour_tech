function productType(){
    let product_type = $('#product_type').val();
    if(product_type == "1"){
        $('.rawmaterial').removeClass('d-none');
        $('.finishedmaterial').addClass('d-none');
        $('#product_name_finished').attr('disabled',true);
        $('#product_name_raw').attr('disabled',false);        
        $('#unit_id_finished').attr('disabled',true);
        $('#unit_id_raw').attr('disabled',false);                
    }else if(product_type == "2"){
        $('.rawmaterial').addClass('d-none');
        $('.finishedmaterial').removeClass('d-none');
        $('#product_name_finished').attr('disabled',false);
        $('#product_name_raw').attr('disabled',true);                
        $('#unit_id_finished').attr('disabled',false);
        $('#unit_id_raw').attr('disabled',true);                        
    }
}

function show_sub_unit_contains(raw_material_type) {
    if (raw_material_type == "3") {
        if ($(".subunit").length > 0) {
            $(".subunit").addClass("d-none")
        }
        if ($(".subunitcontains").length > 0) {
            $(".subunitcontains").addClass("d-none")
        }
    }
    else {
        if ($(".subunit").length > 0) {
            $(".subunit").removeClass("d-none")
        }
        if ($(".subunitcontains").length > 0) {
            $(".subunitcontains").removeClass("d-none")
        }
    }
}

function ReelUnits(type, unit_list) {
    console.log(unit_list[1]['unit_name']);
    if(type == '1') {
        if ($('select[name="unit_id"]').length > 0) {
            $('select[name="unit_id"]').empty().html("<option value='" + unit_list[0]['unit_id'] + "' selected>" + unit_list[0]['unit_name'] + "</option>");
        }
        if ($('select[name="sub_unit_id"]').length > 0) {
            $('select[name="sub_unit_id"]').empty().html("<option value='" + unit_list[1]['unit_id'] + "' selected>" + unit_list[1]['unit_name'] + "</option>");
        }
        if($('input[name="sub_unit_contains"]').length > 0) {
            $('input[name="sub_unit_contains"]').val('1000');
        }
    } else {
        var options = "";
        for(i=0; i<unit_list.length; i++) {
            options = options + " <option value='" + unit_list[i]['unit_id'] + "' selected>" + unit_list[i]['unit_name'] + "</option>";
        }
        if ($('select[name="unit_id"]').length > 0) {
            $('select[name="unit_id"]').empty().html("<option value = '' selected>Select Unit</option>" + options)
            $('select[name="unit_id"]').val('').trigger('change');
        }
        if ($('select[name="sub_unit_id"]').length > 0) {
            $('select[name="sub_unit_id"]').empty().html("<option value = '' selected>Select Sub Unit</option>" + options)
            $('select[name="sub_unit_id"]').val('').trigger('change');
        }
        if($('input[name="sub_unit_contains"]').length > 0) {
            $('input[name="sub_unit_contains"]').val('');
        }
    }
}

function AddProductBags(){
	var check_login_session = 1; var all_errors_check = 1; let form_name = "product_form";
	var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
				if (jQuery('.infos').length > 0) {
					jQuery('.infos').each(function() { jQuery(this).remove(); });
				}

                var output_weight = "";
                if(jQuery('input[name="output_weight"]').is(":visible")) {
                    if(jQuery('input[name="output_weight"]').length > 0) {
                        output_weight = jQuery('input[name="output_weight"]').val();
                        output_weight = jQuery.trim(output_weight);
                        if(typeof output_weight == "undefined" || output_weight == "" || output_weight == 0) {
                            all_errors_check = 0;
                             showerrormsg('output_weight', 'input', 'Output Weight',form_name);
                        }
                    }
                }
                var packing_material = "";
                if(jQuery('select[name="packing_material"]').is(":visible")) {
                    if(jQuery('select[name="packing_material"]').length > 0) {
                        packing_material = jQuery('select[name="packing_material"]').val();
                        packing_material = jQuery.trim(packing_material);
                        if(typeof packing_material == "undefined" || packing_material == "" || packing_material == 0) {
                            all_errors_check = 0;
                            showerrormsg('packing_material', 'select', 'Packing Material',form_name);
                        }
                    }
                }
                var bag_count = "";
                if(jQuery('input[name="bag_count"]').is(":visible")) {
                    if(jQuery('input[name="bag_count"]').length > 0) {
                        bag_count = jQuery('input[name="bag_count"]').val();
                        bag_count = jQuery.trim(bag_count);
                        if(typeof bag_count == "undefined" || bag_count == "" || bag_count == 0) {
                            all_errors_check = 0;
                            showerrormsg('bag_count', 'input', 'Bag Count',form_name);
                        }
                    }
                }                
                if(parseFloat(all_errors_check) == 1) {
                    var add = 1;
                    if (jQuery('input[name="output_weight"]').length > 0) {
                        if (jQuery('select[name="packing_material"]').length > 0) {
                            if (jQuery('input[name="bag_count"]').length > 0) {
                                jQuery('.product_stock_table tbody').find('tr').each(function () {
                                    var prev_output_weights = jQuery(this).find('input[name="output_weights[]"]').val();
                                    var prev_packing_materials = jQuery(this).find('input[name="packing_materials[]"]').val();
                                    var prev_bag_counts = jQuery(this).find('input[name="bag_counts[]"]').val();
                                    var current_output_weight = output_weight;
                                    var current_packing_material = packing_material;
                                    var current_bag_count = bag_count;
                                    // if (prev_output_weights == current_output_weight && prev_packing_materials == current_packing_material &&prev_bag_counts == current_bag_count ) {
                                    if (prev_output_weights == current_output_weight && prev_packing_materials == current_packing_material) {                                    
                                        add = 0;
                                    }
                                });
                            }
                        }
                    }
                    
                    if(parseFloat(add) == 1) {
                        var location_count = 0;
                        location_count = jQuery('input[name="location_count"]').val();
                        location_count = parseInt(location_count) + 1;
                        jQuery('input[name="location_count"]').val(location_count);
                        var post_url = "product_changes.php?product_row_index="+location_count+"&output_weight="+output_weight+"&packing_material="+packing_material+"&bag_count="+bag_count;
                        jQuery.ajax({
                            url: post_url, success: function (result) {
                                if (jQuery('.product_stock_table tbody').find('tr').length > 0) {
                                    jQuery('.product_stock_table tbody').find('tr:first').before(result);
                                }
                                else {
                                    jQuery('.product_stock_table tbody').append(result);
                                }
																
								if(jQuery('input[name="output_weight"]').length > 0) {
                                    jQuery('input[name="output_weight"]').val('');
                                }
								if(jQuery('input[name="packing_material"]').length > 0) {
                                    jQuery('input[name="packing_material"]').val('');
                                }
								if(jQuery('input[name="bag_count"]').length > 0) {
                                    jQuery('input[name="bag_count"]').val('');
                                }
								
								SnoCalculation();
                            }
                        });
                    }
                    else {
                        jQuery('.product_stock_table').before('<span class="infos w-50 text-center mb-3" style="font-size: 15px;">This Packing Material Already Exists</span>');
                    }

                }
            }
        }
    })
}

function AddProductStock() {
	var check_login_session = 1; var all_errors_check = 1;
	var post_url = "dashboard_changes.php?check_login_session=1";
	jQuery.ajax({
		url: post_url, success: function (check_login_session) {
			if (check_login_session == 1) {
				if (jQuery('.infos').length > 0) {
					jQuery('.infos').each(function() { jQuery(this).remove(); });
				}
				
                var selected_location_id = "";
                if(jQuery('select[name="selected_location_id"]').is(":visible")) {
                    if(jQuery('select[name="selected_location_id"]').length > 0) {
                        selected_location_id = jQuery('select[name="selected_location_id"]').val();
                        selected_location_id = jQuery.trim(selected_location_id);
                        if(typeof selected_location_id == "undefined" || selected_location_id == "" || selected_location_id == 0) {
                            all_errors_check = 0;
                        }
                    }
                }

				// alert(all_errors_check);
				var selected_stock_date = "";
                if(jQuery('input[name="product_stock_date"]').is(":visible")) {
                    if(jQuery('input[name="product_stock_date"]').length > 0) {
                        selected_stock_date = jQuery('input[name="product_stock_date"]').val();
                        selected_stock_date = jQuery.trim(selected_stock_date);
                        if(typeof selected_stock_date == "undefined" || selected_stock_date == "" || selected_stock_date == 0) {
                            all_errors_check = 0;
                        }
                    }
                }
				
					var selected_unit_type = "";
                if(jQuery('select[name="product_unit_type"]').is(":visible")) {
                    if(jQuery('select[name="product_unit_type"]').length > 0) {
                        selected_unit_type = jQuery('select[name="product_unit_type"]').val();
                        selected_unit_type = jQuery.trim(selected_unit_type);
                        if(typeof selected_unit_type == "undefined" || selected_unit_type == "" || selected_unit_type == 0) {
                            all_errors_check = 0;
                        }
                    }
                }
				
				var selected_unit_id = "";
				if(selected_unit_type == '1')
				{
					if(jQuery('select[name="unit_id"]').is(":visible")) {
						if(jQuery('select[name="unit_id"]').length > 0) {
							selected_unit_id = jQuery('select[name="unit_id"]').val();
							selected_unit_id = jQuery.trim(selected_unit_id);
							if(typeof selected_unit_id == "undefined" || selected_unit_id == "" || selected_unit_id == 0) {
								all_errors_check = 0;
							}
						}
					}
				}
				else if(selected_unit_type == '2')
				{
					if(jQuery('select[name="subunit_id"]').is(":visible")) {
						if(jQuery('select[name="subunit_id"]').length > 0) {
							selected_unit_id = jQuery('select[name="subunit_id"]').val();
							selected_unit_id = jQuery.trim(selected_unit_id);
							if(typeof selected_unit_id == "undefined" || selected_unit_id == "" || selected_unit_id == 0) {
								all_errors_check = 0;
							}
						}
					}
				}
	
				var subunit_need = "";
				if(jQuery('input[name="subunit_need"]').length > 0) {
					subunit_need = jQuery('input[name="subunit_need"]').val();
					subunit_need = jQuery.trim(subunit_need);
				}
                var opening_stock = "";
                if(jQuery('input[name="selected_opening_stock"]').length > 0) {
                    opening_stock = jQuery('input[name="selected_opening_stock"]').val();
                    opening_stock = jQuery.trim(opening_stock);
                    if(typeof opening_stock == "undefined" || opening_stock == "") {
                        all_errors_check = 0;
                    }
                    else if(price_regex.test(opening_stock) == false) {
                        all_errors_check = 0;
                    }
                    else if(parseFloat(opening_stock) > 99999) {
                        all_errors_check = 0;
                    }
                }

				var subunit_contains = "";
				if(subunit_need == '1')
				{
					if(jQuery('input[name="subunit_contains"]').length > 0) {
						subunit_contains = jQuery('input[name="subunit_contains"]').val();
						subunit_contains = jQuery.trim(subunit_contains);
						if(typeof subunit_contains == "undefined" || subunit_contains == "" || subunit_contains == 0) {
							all_errors_check = 0;
						}
						else if(price_regex.test(subunit_contains) == false) {
							all_errors_check = 0;
						}
						else if(parseFloat(subunit_contains) > 99999) {
							all_errors_check = 0;
						}
					}
				}
                if(parseFloat(all_errors_check) == 1) {
                    var add = 1;
					if(subunit_need =='1')
					{
						if(selected_location_id != "") {
							if(jQuery('input[name="location_id[]"]').length > 0) {
								jQuery('.product_stock_table tbody').find('tr').each(function () {
									var prev_location_id = "";
									prev_location_id = jQuery(this).find('input[name="location_id[]"]').val();
									prev_subunit_contains = jQuery(this).find('input[name="subunit_contains[]"]').val();
									prev_unit_type = jQuery(this).find('input[name="unit_type[]"]').val();
									if (prev_location_id == selected_location_id && prev_unit_type == selected_unit_type && prev_subunit_contains == subunit_contains ) {
										add = 0;
									}
								});
							}
						}
					}
					else
					{
						if(selected_location_id != "") {
							if(jQuery('input[name="location_id[]"]').length > 0) {
								jQuery('.product_stock_table tbody').find('tr').each(function () {
									var prev_location_id = "";
									prev_location_id = jQuery(this).find('input[name="location_id[]"]').val();
									prev_unit_type = jQuery(this).find('input[name="unit_type[]"]').val();
									if (prev_location_id == selected_location_id && prev_unit_type == selected_unit_type) {
										add = 0;
									}
								});
							}
						}
					}
                    if(parseFloat(add) == 1) {
                        var location_count = 0;
                        location_count = jQuery('input[name="location_count"]').val();
                        location_count = parseInt(location_count) + 1;
                        jQuery('input[name="location_count"]').val(location_count);
                        var post_url = "item_changes.php?product_row_index="+location_count+"&selected_location_id="+selected_location_id+"&selected_opening_stock="+opening_stock+"&selected_subunit_contains="+subunit_contains+"&subunit_need="+subunit_need+"&selected_stock_date="+selected_stock_date+"&selected_unit_type="+selected_unit_type+"&unit_id="+selected_unit_id;
                        jQuery.ajax({
                            url: post_url, success: function (result) {
                                if (jQuery('.product_stock_table tbody').find('tr').length > 0) {
                                    jQuery('.product_stock_table tbody').find('tr:first').before(result);
                                }
                                else {
                                    jQuery('.product_stock_table tbody').append(result);
                                }
								
								if(selected_location_id != "") {
									if(jQuery('select[name="selected_location_id"]').length > 0) {
										jQuery('select[name="selected_location_id"]').val('').trigger('change');
									}
								}
								
								if(jQuery('input[name="selected_opening_stock"]').length > 0) {
                                    jQuery('input[name="selected_opening_stock"]').val('');
                                }
								if(jQuery('input[name="selected_subunit_contains"]').length > 0) {
                                    jQuery('input[name="selected_subunit_contains"]').val('');
                                }
								if(jQuery('input[name="selected_total_qty"]').length > 0) {
                                    jQuery('input[name="selected_total_qty"]').val('');
                                }
								
								SnoCalculation();
                            }
                        });
                    }
                    else {
                        jQuery('.product_stock_table').before('<span class="infos w-50 text-center mb-3" style="font-size: 15px;">This Godown Already Exists</span>');
                    }
                }
                else {
                    jQuery('.product_stock_table').before('<span class="infos w-50 text-center mb-3" style="font-size: 15px;">Check Godown & Qty Details</span>');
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
				if (jQuery('#'+id_name+row_index).length > 0) {
					jQuery('#'+id_name+row_index).remove();
				}
				SnoCalculation();
			}
			else {
				window.location.reload();
			}
		}
	});
}

