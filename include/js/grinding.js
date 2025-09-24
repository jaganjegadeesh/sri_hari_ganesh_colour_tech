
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
                var case_contain = selectElement.options[selectElement.selectedIndex].getAttribute('data-case-contain');
                // console.log(selectElement);

                if (reelNumber != "") {
                    var post_url = "grinding_changes.php?getreeldtls=1" + "&selected_reel_number=" + reelNumber + "&selected_product_id=" + productId + "&selected_gsm_id=" + gsmId + "&selected_reel_id=" + reelId + "&selected_reel_weight=" + reelWeight + "&reelunit="+reelunit;
                    jQuery.ajax({
                        url: post_url, success: function (result) {
                            console.log(result);
                            result = result.split("$$$");
                            if ($(".div_gsm").length > 0) {
                                $(".div_gsm").html(result[0]);
                            }
                            if ($(".div_reel_size").length > 0) {
                                $(".div_reel_size").html(result[1]);
                            }
                            var in_kg = parseFloat(result[2]) * parseFloat(case_contain);
                            if ($(".current_reel_weight").length > 0) {
                                $(".current_reel_weight").html("Current Weight : " + in_kg + " Kg");
                            }
                            var edit_id = $('input[name="edit_id"]').val();
                            if(jQuery('input[name="parent_current_weight"]').length > 0 && edit_id == "") {
                                jQuery('input[name="parent_current_weight"]').val(in_kg);
                            }
                            if ($("#current_reel_weight").length > 0) {
                                $("#current_reel_weight").val(result[2]);
                            }

                            if($("[id='unit_name']").length > 0) {
                                $("[id='unit_name']").empty().html("<option value='' selected>" + result[3] + "</option>");
                            }
                            if($("[id='unit_name_span']").length > 0) {
                                $("[id='unit_name_span']").empty().html(result[3]);
                            }
                            if(jQuery('input[name="case_contain"]').length > 0) {
                                jQuery('input[name="case_contain"]').val(case_contain);
                            }

                        }
                    });
                }
            }
        }
    });
}

function AddDetails() {
    var check_login_session = 1; var all_errors_check = 1; var form_name = "grinding_form";
    var post_url = "dashboard_changes.php?check_login_session=1";
    jQuery.ajax({
        url: post_url, success: function (check_login_session) {
            if (check_login_session == 1) {

                if (jQuery('.infos').length > 0) {
                    jQuery('.infos').each(function () { jQuery(this).remove(); });
                }
                var number_regex = /^\d+(\.\d+)?$/;

                var selected_prod_reel_number = "";
                if (jQuery('input[name="selected_prod_reel_number"]').length > 0) {
                    selected_prod_reel_number = jQuery('input[name="selected_prod_reel_number"]').val();
                    selected_prod_reel_number = jQuery.trim(selected_prod_reel_number);
                    if (typeof selected_prod_reel_number == "undefined" || selected_prod_reel_number == "" || selected_prod_reel_number == 0 || number_regex.test(selected_prod_reel_number) === false) {
                        all_errors_check = 0;
                        throwerrormsg('selected_prod_reel_number', 'input', 'Prod.Reel Number', form_name);
                    }
                }
                var selected_prod_reel_weight = "";
                if (jQuery('input[name="selected_prod_reel_weight"]').length > 0) {
                    selected_prod_reel_weight = jQuery('input[name="selected_prod_reel_weight"]').val();
                    selected_prod_reel_weight = jQuery.trim(selected_prod_reel_weight);
                    if (typeof selected_prod_reel_weight == "undefined" || selected_prod_reel_weight == "" || selected_prod_reel_weight == 0 || number_regex.test(selected_prod_reel_weight) === false) {
                        all_errors_check = 0;
                        throwerrormsg('selected_prod_reel_weight', 'input', 'Prod.Reel Weight', form_name);
                    }
                }
                    console.log("selected_prod_reel_weight ===="+selected_prod_reel_weight);

                var reel_number = "";
                if (jQuery('select[name="reel_number"]').length > 0) {
                    reel_number = jQuery('select[name="reel_number"]').val();
                    reel_number = jQuery.trim(reel_number);
                    if (typeof reel_number == "undefined" || reel_number == "" || reel_number == 0 || number_regex.test(reel_number) === false) {
                        all_errors_check = 0;
                        throwerrormsg('reel_number', 'select', 'Reel Number', form_name);
                    }
                }
                var parent_weight = $('input[name="reel_weight"]').val() || 0;
                // if (typeof parent_weight == "undefined" || parent_weight == "" || parent_weight == 0 || number_regex.test(parent_weight) === false) {
                //         all_errors_check = 0;
                //         throwerrormsg('reel_weight', 'input', 'Reel Weight', form_name);
                // }
                var edit_id = $('input[name="edit_id"]').val();
                var selected_unit_name = $('select[name="selected_unit_name"]').val();
                var case_contain = jQuery('input[name="case_contain"]').val();

                
                var selected_prod_reel_weight_kg = 0;
                if(selected_unit_name == 1) {
                    selected_prod_reel_weight_kg = parseFloat(selected_prod_reel_weight)*parseFloat(case_contain);
                } else {
                    selected_prod_reel_weight_kg = selected_prod_reel_weight;
                }

                var current_reel_weight = 0;
                if ($("#current_reel_weight").length > 0) {
                    current_reel_weight = $("#current_reel_weight").val();
                    current_reel_weight = current_reel_weight == '' ? 0 : current_reel_weight;
                    var parent_weight_ton = (parseFloat(parent_weight) + parseFloat(selected_prod_reel_weight_kg)) / parseFloat(case_contain);

                    console.log("current_reel_weight ===="+current_reel_weight,"<br>"+parent_weight_ton);
                    if((parseFloat(current_reel_weight) < parseFloat(parent_weight_ton)) && edit_id == "") {
                        all_errors_check = 0;
                        throwerrormsg('selected_prod_reel_weight', 'input', 'Weight Less than Current weight', form_name);
                    } else {
                        var current_reel_weight_kg = parseFloat(current_reel_weight) * parseFloat(case_contain);
                        if((parseFloat(current_reel_weight_kg) < parseFloat(selected_prod_reel_weight_kg))) {
                            all_errors_check = 0;
                            throwerrormsg('selected_prod_reel_weight', 'input', 'Weight Less than Current weight', form_name);
                        }
                    }
                }

                var total_prod_reel_weight = 0;
                if (parseFloat(all_errors_check) == 1) {
                    var add = 1; var plus = 1;
                    if (selected_prod_reel_number != "" && selected_prod_reel_weight != "") {
                        if (jQuery('input[name="prod_reel_number[]"]').length > 0) {
                            if (jQuery('input[name="prod_reel_weight[]"]').length > 0) {
                                jQuery('.grinding_table tbody').find('tr').each(function () {
                                    var prev_prod_reel_number = "";
                                    if(jQuery(this).find('input[name="prod_reel_weight[]"]').length > 0) {
                                        total_prod_reel_weight +=  parseFloat(jQuery(this).find('input[name="prod_reel_weight[]"]').val());
                                        // console.log("row total"+total_prod_reel_weight,"<br>");
                                    }
                                    prev_prod_reel_number = jQuery(this).find('input[name="prod_reel_number[]"]').val();
                                    if (prev_prod_reel_number == selected_prod_reel_number) {
                                        add = 0;
                                    }
                                });
                            }
                        }
                    }
                    // var parent_weight_kg = 0;
                    // parent_weight_kg = parseFloat(parent_weight)*parseFloat(case_contain);
                    
                    // if((parseFloat(total_prod_reel_weight) + parseFloat(selected_prod_reel_weight_kg)) > parseFloat(parent_weight_kg)) {
                    //     plus = 0;
                    // }
                    // console.log("parent wg:"+parent_weight_kg,"<br>totoa:"+total_prod_reel_weight);
                    if (parseFloat(add) == 1 && parseFloat(plus) == 1) {
                        var product_count = 0;
                        product_count = jQuery('input[name="product_count"]').val();
                        product_count = parseInt(product_count) + 1;
                        jQuery('input[name="product_count"]').val(product_count);

                        var post_url = "grinding_changes.php?product_row_index=" + product_count + "&selected_prod_reel_number=" + selected_prod_reel_number + "&selected_prod_reel_weight=" + selected_prod_reel_weight_kg;

                        jQuery.ajax({
                            url: post_url, success: function (result) {
                                if (jQuery('.grinding_table tbody').find('tr').length > 0) {
                                    jQuery('.grinding_table tbody').find('tr:first').before(result);
                                }
                                else {
                                    jQuery('.grinding_table tbody').append(result);
                                }
                                if (jQuery('input[name="selected_prod_reel_number"]').length > 0) {
                                    jQuery('input[name="selected_prod_reel_number"]').val('');
                                }
                                if (jQuery('input[name="selected_prod_reel_weight"]').length > 0) {
                                    jQuery('input[name="selected_prod_reel_weight"]').val('');
                                }
                                if (jQuery('#span_stock').length > 0) {
                                    jQuery('#span_stock').addClass('d-none');
                                }
                                if ($(".parent_reel_div").length > 0) {
                                    $(".parent_reel_div").css("pointer-events", "none");
                                }

                                if ($('select[name="reel_number"]').length > 0) {
                                    $('.parent_reel_div .select2-selection').prop('tabIndex', 1);
                                }

                                if ($('input[name="reel_weight"]').length > 0) {
                                    $('#reel_weight').prop('tabIndex', 1);
                                }
                                
                                CalculateTotalWeight();
                            }
                        });
                    }
                    else {
                        if(parseFloat(add) == 0) {
                            jQuery('.grinding_table').before('<span class="infos w-100 text-center mb-3" style="font-size: 15px;">This Reel Number Already Exist</span>');
                        }
                        if(parseFloat(plus) == 0) {
                            jQuery('.grinding_table').before('<span class="infos w-100 text-center mb-3" style="font-size: 15px;">Total Production Weight Must be Less than Parent Reel Weight</span>');
                        }
                    }
                }
                else {
                    jQuery('.grinding_table').before('<span class="infos w-100 text-center mb-3" style="font-size: 15px;">Check All Details</span>');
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
                if ($(".parent_reel_div").length > 0) {
                    $(".parent_reel_div").css("pointer-events", "auto");
                }

                if ($('select[name="reel_number"]').length > 0) {
                    $('.parent_reel_div .select2-selection').prop('tabIndex', 0);
                }

                if ($('input[name="reel_weight"]').length > 0) {
                    $('#reel_weight').prop('tabIndex', 0);
                }
            }
            else {
                window.location.reload();
            }
        }
    });
}

function CalculateTotalWeight() {
    var total_weight = 0;
    jQuery('.grinding_table tbody').find('tr').each(function () {
        var weight = jQuery(this).find('input[name="prod_reel_weight[]"]').val();
        if(weight != undefined) {
            total_weight += parseFloat(weight);
        }
    });
    jQuery(".total_production").html(total_weight);

    var paper_waste = jQuery("#paper_waste").val() || 0;
    var dust_waste = jQuery("#dust_waste").val() || 0;
    total_weight += parseFloat(paper_waste);
    total_weight += parseFloat(dust_waste);
    jQuery(".total_waste").html(parseFloat(paper_waste) + parseFloat(dust_waste));

    jQuery(".total_weight").html(total_weight);

    if (jQuery('input[name="reel_weight"]').length > 0) {
        jQuery('input[name="reel_weight"]').val(total_weight);
    }
}