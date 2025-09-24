function getReelDtls(selectElement) {
    var check_login_session = 1;
    var post_url = "dashboard_changes.php?check_login_session=1";
    jQuery.ajax({
        url: post_url, success: function (check_login_session) {
            if (check_login_session == 1) {
                var reelNumber = selectElement.value;
                var productId = selectElement.options[selectElement.selectedIndex].getAttribute('data-product-id');
                var gsmId = selectElement.options[selectElement.selectedIndex].getAttribute('data-gsm-id');
                var reelId = selectElement.options[selectElement.selectedIndex].getAttribute('data-reel-id');
                var reelWeight = selectElement.options[selectElement.selectedIndex].getAttribute('data-reel-weight');
                var reelunit = selectElement.options[selectElement.selectedIndex].getAttribute('data-unit-id');

                if (reelNumber != "") {
                    var post_url = "rolling_cutting_changes.php?getreeldtls=1" + "&selected_reel_number=" + reelNumber + "&selected_product_id=" + productId + "&selected_gsm_id=" + gsmId + "&selected_reel_id=" + reelId + "&selected_reel_weight=" + reelWeight+ "&reelunit="+reelunit;
                    jQuery.ajax({
                        url: post_url, success: function (result) {
                            result = result.split("$$$");
                            if ($(".div_gsm").length > 0) {
                                $(".div_gsm").html(result[0]);
                            }
                            if ($(".div_reel_size").length > 0) {
                                $(".div_reel_size").html(result[1]);
                            }
                            // if ($("#reel_weight").length > 0) {
                            //     $("#reel_weight").val(result[2]);
                            // }

                            if($("[id='unit_name']").length > 0) {
                                $("[id='unit_name']").empty().html("<option value='' selected>" + result[3] + "</option>");
                            }
                            if($(".unit_name").length > 0) {
                                $(".unit_name").val(result[3]);
                            }
                        }
                    });
                }
            }
        }
    });
}

function AddDetails() {
    var check_login_session = 1; var all_errors_check = 1; var form_name = "rolling_cutting_form";
    var post_url = "dashboard_changes.php?check_login_session=1";
    jQuery.ajax({
        url: post_url, success: function (check_login_session) {
            if (check_login_session == 1) {

                if (jQuery('.infos').length > 0) {
                    jQuery('.infos').each(function () { jQuery(this).remove(); });
                }

                var selected_prod_reel_number = "";
                if (jQuery('select[name="selected_prod_reel_number"]').length > 0) {
                    selected_prod_reel_number = jQuery('select[name="selected_prod_reel_number"]').val();
                    selected_prod_reel_number = jQuery.trim(selected_prod_reel_number);
                    if (typeof selected_prod_reel_number == "undefined" || selected_prod_reel_number == "" || selected_prod_reel_number == 0) {
                        all_errors_check = 0;
                        throwerrormsg('selected_prod_reel_number', 'select', 'Prod.Reel Number', form_name);
                    }
                }

                var reelno = jQuery('select[name="selected_prod_reel_number"] option:selected').data('reelno');

                console.log("reelno: " + reelno);
                var selected_gsm_id = "";
                if (jQuery('select[name="selected_gsm_id"]').length > 0) {
                    selected_gsm_id = jQuery('select[name="selected_gsm_id"]').val();
                    selected_gsm_id = jQuery.trim(selected_gsm_id);
                    if (typeof selected_gsm_id == "undefined" || selected_gsm_id == "" || selected_gsm_id == 0) {
                        all_errors_check = 0;
                        throwerrormsg('selected_gsm_id', 'select', 'GSM', form_name);
                    }
                }

                var selected_reel_size_id = "";
                if (jQuery('select[name="selected_reel_size_id"]').length > 0) {
                    selected_reel_size_id = jQuery('select[name="selected_reel_size_id"]').val();
                    selected_reel_size_id = jQuery.trim(selected_reel_size_id);
                    if (typeof selected_reel_size_id == "undefined" || selected_reel_size_id == "" || selected_reel_size_id == 0) {
                        all_errors_check = 0;
                        throwerrormsg('selected_reel_size_id', 'select', 'Reel Size', form_name);
                    }
                }

                var selected_reel_weight = "";
                if (jQuery('input[name="selected_reel_weight"]').length > 0) {
                    selected_reel_weight = jQuery('input[name="selected_reel_weight"]').val();
                    selected_reel_weight = jQuery.trim(selected_reel_weight);
                    if (typeof selected_reel_weight == "undefined" || selected_reel_weight == "" || selected_reel_weight == 0) {
                        all_errors_check = 0;
                        throwerrormsg('selected_reel_weight', 'input', 'Reel Weight', form_name);
                    }
                }
                var current_reel_weight = 0;
                if ($("#current_reel_weight").length > 0) {
                    current_reel_weight = $("#current_reel_weight").val();
                    console.log(current_reel_weight,selected_reel_weight);
                    if((parseFloat(current_reel_weight) < parseFloat(selected_reel_weight))) {
                        all_errors_check = 0;
                        throwerrormsg('selected_reel_weight', 'input', 'Correct Weight', form_name);
                    }
                }
                var selected_unit_name = "";
                if (jQuery('input[name="unit_name"]').length > 0) {
                    selected_unit_name =jQuery('input[name="unit_name"]').val();
                }

                if (parseFloat(all_errors_check) == 1) {
                    var add = 1;
                    if (reelno != "") {
                        if (jQuery('input[name="reel_no[]"]').length > 0) {
                            jQuery('.rolling_cutting_table tbody').find('tr').each(function () {
                                var prev_prod_reel_number = "";
                                prev_prod_reel_number = jQuery(this).find('input[name="reel_no[]"]').val();
                                if (prev_prod_reel_number == reelno) {
                                    add = 0;
                                }
                            });
                            jQuery('.production_waste_table tbody').find('tr').each(function () {
                                var prev_prod_reel_number = "";
                                prev_prod_reel_number = jQuery(this).find('input[name="reel_no[]"]').val();
                                if (prev_prod_reel_number == reelno) {
                                    add = 0;
                                }
                            });
                        }
                    }
                    if (parseFloat(add) == 1) {
                        var product_count = 0;
                        product_count = jQuery('input[name="product_count"]').val();
                        product_count = parseInt(product_count) + 1;
                        jQuery('input[name="product_count"]').val(product_count);

                        var post_url = "rolling_cutting_changes.php?product_row_index=" + product_count + "&selected_prod_reel_number=" + selected_prod_reel_number + "&selected_gsm_id=" + selected_gsm_id + "&selected_reel_size_id=" + selected_reel_size_id + "&selected_reel_weight=" + selected_reel_weight + "&reelno=" + reelno + "&selected_unit_name=" +selected_unit_name;

                        jQuery.ajax({
                            url: post_url, success: function (result) {
                                console.log(result);
                                if (jQuery('.rolling_cutting_table tbody').find('tr').length > 0) {
                                    jQuery('.rolling_cutting_table tbody').find('tr:first').before(result);
                                }
                                else {
                                    jQuery('.rolling_cutting_table tbody').append(result);
                                }
                                if (jQuery('.production_waste_table tbody').find('tr').length > 0) {
                                    jQuery('.production_waste_table tbody').find('tr:first').before(result);
                                }
                                else {
                                    jQuery('.production_waste_table tbody').append(result);
                                }
                                if (jQuery('select[name="selected_prod_reel_number"]').length > 0) {
                                    jQuery('select[name="selected_prod_reel_number"]').val("").trigger('change');
                                }
                                if (jQuery('.div_gsm').length > 0) {
                                    jQuery('.div_gsm').html("");
                                }
                                if (jQuery('.div_reel_size').length > 0) {
                                    jQuery('.div_reel_size').html("");
                                }
                                if (jQuery('input[name="selected_reel_weight"]').length > 0) {
                                    jQuery('input[name="selected_reel_weight"]').val('');
                                }
                                if (jQuery('input[name="selected_unit_name"]').length > 0) {
                                    jQuery('input[name="selected_unit_name"]').val('');
                                }
                                if($("[id='unit_name']").length > 0) {
                                    $("[id='unit_name']").html("");
                                }
                                removestock();
                                CalculateTotalWeight();
                            }
                        });
                    }
                    else {
                        jQuery('.rolling_cutting_table').before('<span class="infos w-100 text-center mb-3" style="font-size: 15px;">This Reel Number Already Exist</span>');
                        jQuery('.production_waste_table').before('<span class="infos w-100 text-center mb-3" style="font-size: 15px;">This Reel Number Already Exist</span>');
                    }
                }
                else {
                    jQuery('.production_waste_table').before('<span class="infos w-100 text-center mb-3" style="font-size: 15px;">Check All Details</span>');
                    jQuery('.rolling_cutting_table').before('<span class="infos w-100 text-center mb-3" style="font-size: 15px;">Check All Details</span>');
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
                    CalculateTotalWeight();
                }
                if (id_name == 'product_row') {
                    var product_count = 0;
                    product_count = jQuery('input[name="product_count"]').val();
                    product_count = parseInt(product_count) - 1;
                    jQuery('input[name="product_count"]').val(product_count);
                }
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

	var reel_number = "";
	if (jQuery('select[name="selected_prod_reel_number"]').length > 0) {
	    reel_number = $('#selected_prod_reel_number option:selected').data('reelno');
	}
    console.log(reel_number);
	if (reel_number != "" && reel_number != undefined) {
		var check_login_session = 1;
		var post_url = "dashboard_changes.php?check_login_session=1";
		jQuery.ajax({
			url: post_url, success: function (check_login_session) {
				if (check_login_session == 1) {

					var post_url = "rolling_cutting_changes.php?getStock=" + reel_number;
					jQuery.ajax({
						url: post_url, success: function (result) {
							jQuery('#span_stock').removeClass('d-none');
							if (jQuery('#span_stock').length > 0) {
								jQuery('#span_stock').html("current Stock : " + result);
							}
                            if (jQuery('input[name="selected_reel_weight"]').length > 0) {
                                jQuery('input[name="selected_reel_weight"]').val(result);
                            }
                            if (jQuery('input[name="current_reel_weight"]').length > 0) {
                                jQuery('input[name="current_reel_weight"]').val(result);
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
function CalculateTotalWeight() {
    var total_weight = 0;
    jQuery('.rolling_cutting_table tbody').find('tr').each(function () {
        var weight = jQuery(this).find('input[name="reel_weight[]"]').val();
        if(weight != undefined) {
            total_weight += parseFloat(weight);
        }
    });

    jQuery(".total_weight").html(total_weight);
}

function viewData(reel,reel_weights,parent_reel) {
    console.log(reel,reel_weights);
    var post_url = "rolling_cutting_changes.php?view_details="+reel+"&weight="+reel_weights+"&parent_reel="+parent_reel;
	jQuery.ajax({
		url: post_url, success: function (result) {
			result = result.trim();
			if(jQuery('.details_modal_button').length > 0) {
				jQuery('.details_modal_button').trigger('click');
			}
			if(jQuery('#ViewDetailsModal').length > 0) {
				if(jQuery('#ViewDetailsModal').find('.modal-title').length > 0) {
					jQuery('#ViewDetailsModal').find('.modal-title').html('Details');
				}
				if(jQuery('#ViewDetailsModal').find('.modal-body').length > 0) {
					jQuery('#ViewDetailsModal').find('.modal-body').html(result);
				}
			}
		}
	});
}