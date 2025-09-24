function GetProductUnit() {
    var product_id = $("select[name = 'selected_product']").val();
    var godown_type = "";
    if (jQuery('select[name="godown_type"]').length > 0) {
        godown_type = jQuery('select[name="godown_type"]').val();
    }
    var godown_id = '';
    if (godown_type == '1') {
        if (jQuery('select[name="overall_godown_id"]').length > 0) {
            godown_id = jQuery('select[name="overall_godown_id"]').val();
        }
    }
    else if (godown_type == '2') {
        if (jQuery('select[name="indv_godown_id"]').length > 0) {
            godown_id = jQuery('select[name="indv_godown_id"]').val();
        }
    }
    var brand_id = "";
    if (jQuery('select[name="selected_brand"]').length > 0) {
        brand_id = jQuery('select[name="selected_brand"]').val();
    }

    var check_login_session = 1;
    var post_url = "dashboard_changes.php?check_login_session=1";
    jQuery.ajax({
        url: post_url, success: function (check_login_session) {
            if (check_login_session == 1) {
                var post_url = "sales_changes.php?GetUnitForProduct=" + product_id + '&godown_id=' + godown_id + '&brand_id=' + brand_id;
                jQuery.ajax({
                    url: post_url, success: function (result) {
                        if (result != '') {
                            console.log(result);
                            result = result.trim();
                            result = result.split("$$$");
                            $("select[name='selected_unit'").empty().html(result[0]).trigger('change');
                            $("select[name='selected_bags'").empty().html(result[1]).trigger('change');
                            $("input[name='selected_quantity'").focus();
                        } else {
                            $("select[name='selected_bags'").empty().html("<option value=''>Select Bags</option>").trigger('change');
                            $("select[name='selected_unit'").empty().html("<option value=''>Select Unit</option>").trigger('change');
                        }
                    }
                });
            }
        }
    });
}
function CalculateAmount() {
    var quantity = $('input[name="selected_quantity"]').val() || 0;
    var rate = $('input[name="selected_rate"]').val() || 0;
    var amount = parseFloat(quantity) * parseFloat(rate);
    $('input[name="selected_amount"]').val(amount);
}

function AppendProduct() {
    var title = $("input[name='page_title']").val();
    title = title.toLowerCase();
    var all_errors_check = 1;

    var post_url = "dashboard_changes.php?check_login_session=1";

    jQuery.ajax({

        url: post_url, success: function (check_login_session) {

            if (check_login_session == 1) {

                if (jQuery('.infos').length > 0) {

                    jQuery('.infos').each(function () { jQuery(this).remove(); });

                }

                var selected_product = "";

                if (jQuery('select[name="selected_product"]').is(":visible")) {

                    if (jQuery('select[name="selected_product"]').length > 0) {

                        selected_product = jQuery('select[name="selected_product"]').val();

                        selected_product = jQuery.trim(selected_product);

                        if (typeof selected_product == "undefined" || selected_product == "" || selected_product == 0) {

                            all_errors_check = 0;

                        }

                    }

                }

                var selected_unit = "";

                if (jQuery('select[name="selected_unit"]').is(":visible")) {

                    if (jQuery('select[name="selected_unit"]').length > 0) {

                        selected_unit = jQuery('select[name="selected_unit"]').val();

                        selected_unit = jQuery.trim(selected_unit);

                        if (typeof selected_unit == "undefined" || selected_unit == "" || selected_unit == 0) {

                            all_errors_check = 0;

                        }

                    }

                }

                var selected_quantity = "";

                if (jQuery('input[name="selected_quantity"]').length > 0) {

                    selected_quantity = jQuery('input[name="selected_quantity"]').val();

                    selected_quantity = jQuery.trim(selected_quantity);

                    if (typeof selected_quantity == "undefined" || selected_quantity == "" || selected_quantity == 0) {

                        all_errors_check = 0;

                    }

                    else if (price_regex.test(selected_quantity) == false) {

                        all_errors_check = 0;

                    }

                    else if (parseFloat(selected_quantity) > 99999) {

                        all_errors_check = 0;

                    }

                }

                var selected_rate = 0;

                if (jQuery('input[name="selected_rate"]').length > 0) {

                    selected_rate = jQuery('input[name="selected_rate"]').val();

                    selected_rate = jQuery.trim(selected_rate);

                    if (typeof selected_rate == "undefined" || selected_rate == "") {

                        all_errors_check = 0;

                    }

                    else if (price_regex.test(selected_rate) == false) {

                        all_errors_check = 0;

                    }

                    else if (parseFloat(selected_rate) > 99999) {

                        all_errors_check = 0;

                    }

                }

                var selected_amount = "";

                if (jQuery('input[name="selected_amount"]').length > 0) {

                    selected_amount = jQuery('input[name="selected_amount"]').val();

                    selected_amount = jQuery.trim(selected_amount);

                }

                var selected_price = "";

                if (jQuery('input[name="selected_price"]').length > 0) {

                    selected_price = jQuery('input[name="selected_price"]').val();

                    selected_price = jQuery.trim(selected_price);

                }

                if (parseFloat(all_errors_check) == 1) {

                    var add = 1;

                    if (selected_product != "") {

                        if (jQuery('input[name="product_id[]"]').length > 0) {

                            jQuery('.' + title + '_table tbody').find('tr').each(function () {

                                var prev_product_id = "";

                                prev_product_id = jQuery(this).find('input[name="product_id[]"]').val();

                                if (prev_product_id == selected_product) {

                                    add = 0;

                                }

                            });

                        }

                    }
                    var tax = jQuery('input[name="taxcheck"]').val();

                    var tax_type = jQuery('select[name="tax_type"]').val();

                    if (parseFloat(add) == 1) {

                        var product_count = 0;

                        product_count = jQuery('input[name="product_count"]').val();

                        product_count = parseInt(product_count) + 1;

                        jQuery('input[name="product_count"]').val(product_count);



                        var post_url = "sales_changes.php?product_row_index=" + product_count + "&selected_product=" + selected_product + "&selected_unit=" + selected_unit + "&selected_quantity=" + selected_quantity + "&selected_amount=" + selected_amount + "&selected_rate=" + selected_rate + "&selected_price=" + selected_price + "&tax=" + tax + "&tax_type=" + tax_type;

                        jQuery.ajax({

                            url: post_url, success: function (result) {

                                console.log(result);
                                if (jQuery('.' + title + '_table tbody').find('tr').length > 0) {

                                    jQuery('.' + title + '_table tbody').find('tr:first').before(result);

                                }

                                else {

                                    jQuery('.' + title + '_table tbody').append(result);

                                }
                                console.log('.' + title + '_table', "ASDFSADGFEG");

                                if (jQuery('input[name="selected_quantity"]').length > 0) {

                                    jQuery('input[name="selected_quantity"]').val('');

                                }

                                if (jQuery('select[name="selected_product"]').length > 0) {

                                    jQuery('select[name="selected_product"]').val('').trigger('change');

                                }

                                if (jQuery('input[name="selected_rate"]').length > 0) {

                                    jQuery('input[name="selected_rate"]').val('');

                                }

                                if (jQuery('input[name="selected_price"]').length > 0) {

                                    jQuery('input[name="selected_price"]').val('');

                                }


                                if (jQuery('input[name="selected_amount"]').length > 0) {

                                    jQuery('input[name="selected_amount"]').val('');

                                }

                                if (jQuery('select[name="selected_unit"]').length > 0) {

                                    jQuery('select[name="selected_unit"]').val('').trigger('change');

                                }
                                RecalculateAll();

                            }

                        });

                    }

                    else {

                        jQuery('.' + title + '_table').before('<span class="infos w-50 text-center mb-3" style="font-size: 15px;">This Product Already Exists</span>');

                    }

                }

                else {

                    if (all_errors_check == 0) {

                        jQuery('.' + title + '_table').before('<span class="infos w-50 text-center mb-3" style="font-size: 15px;">Check Product & Qty Details</span>');

                    }

                }

            }
        }
    });
}

function DeleteRow(id_name, row_index) {

    var check_login_session = 1;

    var post_url = "dashboard_changes.php?check_login_session=1";

    jQuery.ajax({

        url: post_url, success: function (check_login_session) {

            if (check_login_session == 1) {

                if (jQuery('#' + id_name + '_row' + row_index).length > 0) {

                    jQuery('#' + id_name + '_row' + row_index).remove();

                }
                if (jQuery('.invoice_table tbody').find('tr').length == 0) {
                    console.log("No Rows");
                    if (jQuery('.godown_div').length > 0) {
                        jQuery('.godown_div').attr('style', 'pointer-events: "";');
                    }
                }
                CalculateSubtotal();


            }

            else {

                window.location.reload();

            }

        }

    });

}

function CalcProductRowAmount(id) {

    console.log(id, "<<<<<");

    var quantity = $("#quantity_" + id).val();

    var rate = $("#rate_" + id).val();

    var tax = jQuery('input[name="taxcheck"]').val();

    var tax_type = jQuery('select[name="tax_type"]').val();

    var tax_option = jQuery('select[name="tax_option"]').val();

    var overall_tax = jQuery('select[name="tax_value"]').val();

    var tax_value = $("#tax_" + id).val();

    var final_rate = 0; var price = 0; var amount = 0;



    if (price_regex.test(quantity) == false) {

        quantity = 0;

    }

    if (price_regex.test(rate) == false) {

        rate = 0;

    }

    var tax_percentage = '';

    if (tax == 1 && tax_type == 2) {
        if (typeof tax_value === 'string' && tax_value.includes('%')) {
            tax_percentage = tax_value.replace('%', '');
        } else {
            tax_percentage = tax_value;
        }

        // tax_percentage = tax_percentage.trim();

        if (tax_option == '2') {

            if (tax_percentage != 0 && tax_percentage != '') {

                price = (parseFloat(rate) * Number(tax_percentage)) / (100 + Number(tax_percentage));

                final_rate = parseFloat(rate) - parseFloat(price.toFixed(2));

                if (quantity != '' && final_rate != '') {

                    amount = parseFloat(quantity) * parseFloat(final_rate);

                }
                $(".final_rate_span_" + id).html("Final Rate : " + final_rate.toFixed(2));
            }
        } else {
            if (tax_percentage != 0 && tax_percentage != '') {

                price = (parseFloat(rate) * Number(tax_percentage)) / 100;

                final_rate = parseFloat(rate) - parseFloat(price.toFixed(2));

                if (quantity != '' && final_rate != '') {

                    amount = parseFloat(quantity) * parseFloat(rate);

                }
                $(".final_rate_span_" + id).html("");

            }
        }



    } else if (tax == 1 && tax_type == 1) {

        if (typeof overall_tax === 'string' && overall_tax.includes('%')) {
            tax_percentage = overall_tax.replace('%', '');
        } else {
            tax_percentage = overall_tax;
        }

        tax_percentage = tax_percentage.trim();

        if (tax_option == '2') {

            if (tax_percentage != 0 && tax_percentage != '') {

                price = (parseFloat(rate) * Number(tax_percentage)) / (100 + Number(tax_percentage));

                final_rate = parseFloat(rate) - parseFloat(price.toFixed(2));

                if (quantity != '' && final_rate != '') {

                    amount = parseFloat(quantity) * parseFloat(final_rate);

                }
                $(".final_rate_span_" + id).html("Final Rate : " + final_rate.toFixed(2));
            }
        } else {
            if (tax_percentage != 0 && tax_percentage != '') {

                price = (parseFloat(rate) * Number(tax_percentage)) / 100;

                final_rate = parseFloat(rate) - parseFloat(price.toFixed(2));

                if (quantity != '' && final_rate != '') {

                    amount = parseFloat(quantity) * parseFloat(rate);

                }

                $(".final_rate_span_" + id).html('');
            }
        }




    } else {

        if (quantity != '' && rate != '') {

            amount = parseFloat(quantity) * parseFloat(rate);

        }

    }

    jQuery("#quantity_" + id).val(parseFloat(quantity));

    jQuery("#rate_" + id).val(parseFloat(rate));

    jQuery("#tax_rate_" + id).val(parseFloat(price));

    $("#price_" + id).val(final_rate);

    $(".price_" + id).html(final_rate.toFixed(2));

    $("#amount_" + id).val(amount);

    $(".amount_" + id).html(amount.toFixed(2));

    console.log(quantity, 'Q<', rate, "<<P", price, "<<<R", final_rate, "<<<<F");
    CalculateSubtotal();

}

function CalculateSubtotal() {

    var total = 0;

    $('input[name="amount[]"]').each(function () {

        var val = parseFloat($(this).val());

        console.log(val);

        if (!isNaN(val)) {

            total = total + val;

        }

    });

    console.log(total, '<>><');

    jQuery('input[name="sub_total"]').val(total.toFixed(2));

    jQuery('.sub_total').html(total.toFixed(2));

    CalculateDiscount();

}

function CalculateDiscount() {
    var sub_total = jQuery('input[name="sub_total"]').val() || 0;
    var discount = jQuery('input[name="discount"]').val();
    var discount_amount = 0;

    if (discount != '' && discount != 0) {
        if (typeof discount === 'string' && discount.includes('%')) {

            discount = discount.replace('%', '');

            discount_amount = (parseFloat(sub_total) * parseFloat(discount)) / 100;

        } else {

            discount_amount = discount;

        }

    }


    var after_discount = parseFloat(sub_total) - parseFloat(discount_amount);



    jQuery('input[name="after_discount"]').val(after_discount.toFixed(2));

    jQuery('.after_discount').html(after_discount.toFixed(2));

    jQuery('.discount_amount').html(parseFloat(discount_amount).toFixed(2));

    CalculateCharges();
}

function CalculateCharges() {

    var charge = jQuery('input[name="charges"]').val().trim();

    var after_discount = jQuery('input[name="after_discount"]').val().trim();

    var charge_amount = 0;

    if (charge != '' && charge != 0) {

        if (typeof charge === 'string' && charge.includes('%')) {

            charge = charge.replace('%', '');

            charge_amount = (parseFloat(after_discount) * parseFloat(charge)) / 100;

        } else {

            charge_amount = charge;

        }

    }



    var after_charge = parseFloat(after_discount) + parseFloat(charge_amount);

    console.log(charge_amount);

    jQuery('input[name="after_charge"]').val(after_charge.toFixed(2));
    jQuery('input[name="charge_amount"]').val(parseFloat(charge_amount).toFixed(2));

    jQuery('.after_charge').html(after_charge.toFixed(2));

    jQuery('.charge_amount').html(parseFloat(charge_amount).toFixed(2));



    calculateTax();

}

function calculateTax() {
    var title = $("input[name='page_title']").val();
    title = title.toLowerCase();

    var tax = jQuery('input[name="taxcheck"]').val();

    var after_charge = jQuery('input[name="after_charge"]').val();

    var charge_amount = jQuery('input[name="charge_amount"]').val();

    var company_state = jQuery('input[name="company_state"]').val();

    var party_state = jQuery('input[name="party_state"]').val();

    var tax_value = jQuery('select[name="tax_value"]').val();

    var tax_type = jQuery('select[name="tax_type"]').val();

    var tax_option = jQuery('select[name="tax_option"]').val();

    var sub_total = jQuery('input[name="sub_total"]').val() || 0;


    var tax_amount = 0;
    console.log(charge_amount, " CHARGES Amont");
    console.log(jQuery('select[name="tax_value"]').val(), "ABCD   ", jQuery('select[name="tax_type"]').val());
    if (tax == 1) {

        if (tax_type == 2) {

            jQuery('.' + title + '_table tbody').find('tr').each(function () {
                discount_price = 0;
                var quantity = ""; var price = ""; var rate = ""; var product_tax = '';

                var discount = jQuery('input[name="discount"]').val();

                rate = jQuery(this).find('input[name="rate[]"]').val();

                price = jQuery(this).find('input[name="price[]"]').val();

                quantity = jQuery(this).find('input[name="quantity[]"]').val();

                tax = jQuery(this).find('select[name="product_tax[]"]').val();

                if (discount != '' && discount != 0) {
                    if (typeof discount === 'string' && discount.includes('%')) {
                        discount = discount.replace('%', '');
                        discount = parseFloat(discount);
                        discount_price = (parseFloat(rate) * discount) / 100;
                    } else {
                        discount_percentage = (discount / sub_total) * 100;
                        discount_price = (parseFloat(rate) * discount_percentage) / 100;
                    }
                }

                var after_discount = parseFloat(rate) - parseFloat(discount_price);

                console.log(after_discount, "After Discount for rate" + rate);
                console.log(product_tax, "PRODUCT TAX");
                if (typeof tax === 'string' && tax.includes('%')) {
                    product_tax = tax.replace('%', '');
                }
                product_tax_rate = 0;
                if (tax_option == '1') {
                    product_tax = parseFloat(product_tax);
                    product_tax_rate = (parseFloat(after_discount) * product_tax) / 100;
                } else if (tax_option == '2') {
                    product_tax = parseFloat(product_tax);
                    product_tax_rate = (parseFloat(after_discount) * product_tax) / (100 + product_tax);
                }

                console.log(discount_price, "DISCOUNT PRICE");
                console.log(product_tax_rate, "product_rate");

                // tax_rate = parseFloat(rate) - parseFloat(price);


                tax_amount += parseFloat(product_tax_rate) * parseFloat(quantity);



                console.log(tax_amount, "<TA<br>", rate, "<R<br>", price, "<P<br>", product_tax_rate);
            });
            let product_tax_array = [];

            jQuery('.' + title + '_table tbody').find('tr').each(function () {
                let taxes = jQuery(this).find('select[name="product_tax[]"]').val();
                let numericTax = parseFloat((taxes || '').replace('%', '')) || 0;
                product_tax_array.push(numericTax);
            });

            let max_tax = Math.max(...product_tax_array);
            var charge_tax = 0;
            if (tax_option == '1') {
                charge_tax = (charge_amount * max_tax) / 100;
            } else if (tax_option == '2') {
                charge_tax = (charge_amount * max_tax) / (100 + max_tax);
            }

            tax_amount += charge_tax;

            console.log("Maximum Tax:", max_tax, "char tax:", charge_tax);
        } else {

            tax_percentage = tax_value.replace('%', '');

            tax_percentage = tax_percentage.trim();



            if (tax_percentage != 0 && tax_percentage != '') {

                tax_amount = (parseFloat(after_charge) * Number(tax_percentage)) / 100;

            }



        }

    }

    var after_tax = parseFloat(after_charge) + parseFloat(tax_amount);

    if (company_state == party_state) {

        $(".tax_divid").html("<span> CGST : " + (tax_amount / 2).toFixed(2) + "</span><br><span> SGST : " + (tax_amount / 2).toFixed(2) + "</span>");

    } else {

        $(".tax_divid").html("IGST : " + tax_amount.toFixed(2) + "</span>");

    }



    console.log(tax_value, "<br>", tax_amount, "<br>", after_tax);

    $(".tax_amount").html(tax_amount.toFixed(2));

    $(".after_tax").html(after_tax.toFixed(2));



    CalculateGrandTotal(after_tax);

}

function CalculateGrandTotal(total) {

    if (price_regex.test(total) == true) {

        total = parseFloat(total.toFixed(2));

        var decimal = ""; var round_off = '';

        var numbers = total.toString().split('.');

        if (typeof numbers[1] != 'undefined') {

            decimal = numbers[1];

        }


        if (decimal != "" && decimal != 00) {

            if (decimal.length == 1) {

                decimal = decimal + '0';

            }

            if (parseFloat(decimal) >= 50) {

                var round_off = 0;

                round_off = 100 - parseFloat(decimal);



                if (typeof round_off != 'undefined' && round_off != '' && round_off != 0) {

                    if (round_off.toString().length == 1) {

                        round_off = "0.0" + round_off;

                    }

                    else {

                        round_off = "0." + round_off;

                    }

                    jQuery('.round_off').html(round_off);

                    total = parseFloat(total) + parseFloat(round_off);

                }

            }

            else {

                decimal_show = "0." + decimal;

                jQuery('.round_off').html('- ' + decimal_show);

                total = parseFloat(total) - parseFloat(decimal_show);

            }

            total = total.toFixed(2);

        }

        else {

            total = total.toFixed(2);

            jQuery('.round_off').html('0.00');

        }

        $(".grand_total").html(total);

    }

}


function GetState(value) {

    $("input[name = 'party_state'").val('');

    var check_login_session = 1;

    var post_url = "dashboard_changes.php?check_login_session=1";

    jQuery.ajax({

        url: post_url, success: function (check_login_session) {

            if (check_login_session == 1) {

                post_url = "sales_changes.php?GetStateFor=party&value=" + value;

                jQuery.ajax({

                    url: post_url, success: function (result) {

                        console.log(result);
                        result = result.trim();

                        if (result != '') {

                            $("input[name = 'party_state'").val(result);

                        }

                        calculateTax();

                    }

                });

            }

        }

    });

}

function GST(obj) {

    var check_login_session = 1;

    var post_url = "dashboard_changes.php?check_login_session=1";

    jQuery.ajax({

        url: post_url, success: function (check_login_session) {

            if (check_login_session == 1) {

                var option = 1;

                if (jQuery('#FormSelectDefault').prop('checked') == false) {

                    option = 0;

                }

                if (jQuery(obj).parent().find('input[name="taxcheck"]').length > 0) {

                    jQuery(obj).parent().find('input[name="taxcheck"]').val(option);

                }

                if (option == 1) {

                    $(".tax_row").removeClass('d-none');

                } else {

                    $(".tax_row").addClass('d-none');

                    console.log($(".tax_row").length);
                }

                jQuery('select[name="tax_value"]').val('').trigger('change');



                GSTTypeChange(jQuery('select[name="tax_type"]').val());



            }

        }

    });

}

function GSTTypeChange(value) {


    var check_login_session = 1;

    var tax = jQuery('input[name="taxcheck"]').val();

    var post_url = "dashboard_changes.php?check_login_session=1";
    console.log(value, "<<<>>>", tax);

    jQuery.ajax({

        url: post_url, success: function (check_login_session) {

            if (check_login_session == 1) {

                if (value == 2 && tax == 1) {

                    $(".tax_type_row").removeClass('d-none');

                    $(".sub_total_row").attr("colspan", 6);

                    $(".charges_row").attr("colspan", 5);

                    $(".discount_row").attr("colspan", 5);

                    $(".after_charge_row").attr("colspan", 6);

                    $(".after_discount_row").attr("colspan", 6);

                    $(".tax_charge_row").attr("colspan", 5);

                    $(".after_tax_row").attr("colspan", 6);

                    $(".total_rows").attr("colspan", 6);

                    $(".tax_cover2").addClass('d-none');

                } else {

                    $(".total_rows").attr("colspan", 5);

                    $(".after_tax_row").attr("colspan", 5);

                    $(".after_discount_row").attr("colspan", 5);

                    $(".tax_charge_row").attr("colspan", 4);

                    $(".after_charge_row").attr("colspan", 5);

                    $(".discount_row").attr("colspan", 4);

                    $(".charges_row").attr("colspan", 4);

                    $(".sub_total_row").attr("colspan", 5);

                    $(".tax_type_row").addClass('d-none');

                    if (tax == 1) {

                        $(".tax_cover2").removeClass('d-none');
                    }

                }

                RecalculateAll();



            }

        }

    });

}

function RecalculateAll() {
    var title = $("input[name='page_title']").val();
    title = title.toLowerCase();

    var edit_id = jQuery('input[name="edit_id"]').val();

    var id = 0;

    console.log(edit_id);

    if (edit_id != '') {

        id = 1;

    } else {

        id = 0;

    }

    for (i = 1; i <= jQuery('.' + title + '_table tbody').find('tr').length; i++) {

        CalcProductRowAmount(i - id);

    }

}

function assign_bill_value() {
    if (jQuery("#show_bill").val() == "0") {
        jQuery("#show_bill").val("1");
        jQuery("#show_button").html("Show Active Bill");
        table_listing_records_filter();
    }
    else {
        jQuery("#show_bill").val("0");
        jQuery("#show_button").html("Show Inactive Bill")
        table_listing_records_filter();
    }
}

function GetPartyAddress() {
    var party_id = $("select[name='party']").val();
    check = $("#flexCheckDefault").is(":checked");
    if (check) {
        console.log(party_id, "Party ID");
        var check_login_session = 1;
        var post_url = "dashboard_changes.php?check_login_session=1";
        jQuery.ajax({
            url: post_url, success: function (check_login_session) {
                if (check_login_session == 1) {
                    post_url = "sales_changes.php?GetPartyAdderss=" + party_id;
                    jQuery.ajax({
                        url: post_url, success: function (result) {
                            result = result.trim();
                            if (result != '') {
                                console.log(result);
                                $("textarea[name='address']").val(result);
                                $(".party_address").attr("style", "pointer-events: none");
                            } else {
                                $("textarea[name='address']").val('');
                                $(".party_address").attr("style", "pointer-events: ''");
                            }
                        }
                    })
                }
            }
        });
    } else {
        $("textarea[name='address']").val('');
        $(".party_address").attr("style", "pointer-events: ''");
    }
}

function getGodownType() {
    var godown_type = "";
    if (jQuery('select[name="godown_type"]').length > 0) {
        godown_type = jQuery('select[name="godown_type"]').val();
    }

    if (godown_type == '1') {
        jQuery('.godown_cover1').removeClass('d-none');
        jQuery('.godown_cover2').addClass('d-none');
        jQuery('.godown_cover3').addClass('d-none');
        jQuery('.godown_data').addClass('d-none');
        jQuery('.godown_row').addClass('d-none');
    }
    else if (godown_type == '2') {
        jQuery('.godown_cover1').addClass('d-none');
        jQuery('.godown_row').removeClass('d-none');
        jQuery('.godown_cover2').removeClass('d-none');
        jQuery('.godown_cover3').removeClass('d-none');
        jQuery('.godown_data').removeClass('d-none');
    }
}
function GetGodownBrand() {
    var godown_type = $("select[name='godown_type']").val();
    var godown_id = "";
    if (godown_type == '1') {
        godown_id = $("select[name='overall_godown_id']").val();
    } else if (godown_type == '2') {
        godown_id = $("select[name='indv_godown_id']").val();
    }
    var check_login_session = 1;
    var post_url = "dashboard_changes.php?check_login_session=1";
    jQuery.ajax({
        url: post_url, success: function (check_login_session) {
            if (check_login_session == 1) {
                var post_url = "sales_changes.php?GetGodownBrand=" + godown_id;
                jQuery.ajax({
                    url: post_url, success: function (result) {
                        if (result != '') {
                            console.log(result);
                            $("select[name='selected_brand']").empty().html(result).trigger('change');
                            GetBrandProduct();
                        } else {
                            $("select[name='selected_brand']").empty().html("<option value=''>Select brand</option>").trigger('change');
                        }
                    }
                });
            }
        }
    });
}
function GetBrandProduct() {
    var brand_id = $("select[name='selected_brand']").val();
    var check_login_session = 1;
    var post_url = "dashboard_changes.php?check_login_session=1";
    jQuery.ajax({
        url: post_url, success: function (check_login_session) {
            if (check_login_session == 1) {
                var post_url = "sales_changes.php?GetBrandProduct=" + brand_id;
                jQuery.ajax({
                    url: post_url, success: function (result) {
                        if (result != '') {
                            console.log(result);
                            $("select[name='selected_product']").empty().html(result).trigger('change');
                            GetProductUnit();
                        } else {
                            $("select[name='selected_product']").empty().html("<option value=''>Select Product</option>").trigger('change');
                        }
                    }
                });
            }
        }
    });
}

function AppendInvoiceProduct() {
    var title = $("input[name='page_title']").val();
    title = title.toLowerCase();
    var all_errors_check = 1;
    var post_url = "dashboard_changes.php?check_login_session=1";
    jQuery.ajax({
        url: post_url, success: function (check_login_session) {
            if (check_login_session == 1) {
                if (jQuery('.infos').length > 0) {
                    jQuery('.infos').each(function () { jQuery(this).remove(); });
                }
                var selected_godown = ""; var godown_type = "";
                if (jQuery('select[name="godown_type"]').is(":visible")) {
                    if (jQuery('select[name="godown_type"]').length > 0) {
                        godown_type = jQuery('select[name="godown_type"]').val();
                        godown_type = jQuery.trim(godown_type);
                    }
                }
                if (godown_type == '1') {
                    if (jQuery('select[name="overall_godown_id"]').is(":visible")) {
                        if (jQuery('select[name="overall_godown_id"]').length > 0) {
                            selected_godown = jQuery('select[name="overall_godown_id"]').val();
                            selected_godown = jQuery.trim(selected_godown);
                        }
                    }
                } else if (godown_type == '2') {
                    if (jQuery('select[name="indv_godown_id"]').is(":visible")) {
                        if (jQuery('select[name="indv_godown_id"]').length > 0) {
                            selected_godown = jQuery('select[name="indv_godown_id"]').val();
                            selected_godown = jQuery.trim(selected_godown);
                        }
                    }
                }
                if (typeof selected_godown == "undefined" || selected_godown == "" || selected_godown == 0) {
                    all_errors_check = 0;
                }
                var selected_brand = "";
                if (jQuery('select[name="selected_brand"]').is(":visible")) {
                    if (jQuery('select[name="selected_brand"]').length > 0) {
                        selected_brand = jQuery('select[name="selected_brand"]').val();
                        selected_brand = jQuery.trim(selected_brand);
                        if (typeof selected_brand == "undefined" || selected_brand == "" || selected_brand == 0) {
                            all_errors_check = 0;
                        }
                    }
                }
                var selected_product = "";
                if (jQuery('select[name="selected_product"]').is(":visible")) {
                    if (jQuery('select[name="selected_product"]').length > 0) {
                        selected_product = jQuery('select[name="selected_product"]').val();
                        selected_product = jQuery.trim(selected_product);
                        if (typeof selected_product == "undefined" || selected_product == "" || selected_product == 0) {
                            all_errors_check = 0;
                        }
                    }
                }
                var selected_unit = "";
                if (jQuery('select[name="selected_unit"]').is(":visible")) {
                    if (jQuery('select[name="selected_unit"]').length > 0) {
                        selected_unit = jQuery('select[name="selected_unit"]').val();
                        selected_unit = jQuery.trim(selected_unit);
                        if (typeof selected_unit == "undefined" || selected_unit == "" || selected_unit == 0) {
                            all_errors_check = 0;
                        }
                    }
                }
                var selected_quantity = "";
                if (jQuery('input[name="selected_quantity"]').length > 0) {
                    selected_quantity = jQuery('input[name="selected_quantity"]').val();
                    selected_quantity = jQuery.trim(selected_quantity);
                    if (typeof selected_quantity == "undefined" || selected_quantity == "" || selected_quantity == 0) {
                        all_errors_check = 0;
                    }
                    else if (price_regex.test(selected_quantity) == false) {
                        all_errors_check = 0;
                    }
                    else if (parseFloat(selected_quantity) > 99999) {
                        all_errors_check = 0;
                    }
                }
                var selected_rate = 0;
                // if (jQuery('input[name="selected_rate"]').length > 0) {
                //     selected_rate = jQuery('input[name="selected_rate"]').val();
                //     selected_rate = jQuery.trim(selected_rate);
                //     if (typeof selected_rate == "undefined" || selected_rate == "") {
                //         all_errors_check = 0;
                //     }
                //     else if (price_regex.test(selected_rate) == false) {
                //         all_errors_check = 0;
                //     }
                //     else if (parseFloat(selected_rate) > 99999) {
                //         all_errors_check = 0;
                //     }
                // }
                var selected_amount = "";
                if (jQuery('input[name="selected_amount"]').length > 0) {
                    selected_amount = jQuery('input[name="selected_amount"]').val();
                    selected_amount = jQuery.trim(selected_amount);
                }
                var selected_price = "";
                if (jQuery('input[name="selected_price"]').length > 0) {
                    selected_price = jQuery('input[name="selected_price"]').val();
                    selected_price = jQuery.trim(selected_price);
                }
                var selected_bags = "";
                if (jQuery('select[name="selected_bags"]').is(":visible")) {
                    if (jQuery('select[name="selected_bags"]').length > 0) {
                        selected_bags = jQuery('select[name="selected_bags"]').val();
                        selected_bags = jQuery.trim(selected_bags);
                        if (typeof selected_bags == "undefined" || selected_bags == "" || selected_bags == 0) {
                            all_errors_check = 0;
                        }
                    }
                }
                let selected_bags_text = jQuery('select[name="selected_bags"]').find("option:selected").text();


                if (parseFloat(all_errors_check) == 1) {
                    var add = 1;
                    if (selected_product != "") {
                        if (jQuery('input[name="product_id[]"]').length > 0) {
                            let total = 0;
                            jQuery('.' + title + '_table tbody').find('tr').each(function () {
                                var prev_product_id = ""; var prev_brand_id = ""; var prev_godown_id = ""; var prev_bag_number = "";
                                prev_product_id = jQuery(this).find('input[name="product_id[]"]').val();
                                prev_brand_id = jQuery(this).find('input[name="brand_id[]"]').val();
                                prev_godown_id = jQuery(this).find('input[name="godown_id[]"]').val();
                                prev_bag_number = jQuery(this).find('input[name="bag_number[]"]').val();
                                if (prev_product_id == selected_product && prev_brand_id == selected_brand && prev_godown_id == selected_godown) {
                                    let bagExists = false;

                                    jQuery(this).find('input[name="bag_number[]"]').each(function () {
                                        if (jQuery(this).val() == selected_bags_text) {
                                            bagExists = true;
                                            return false;
                                        }
                                    });

                                    if (bagExists) {
                                        add = 2;
                                        alert("Selected bag already exists.");
                                        return false;
                                    }
                                    console.log(bagExists);
                                    var post_url = "sales_changes.php?selectedbags=" + selected_bags + '&product_id=' + selected_product + '&brand_id=' + selected_brand;
                                    jQuery.ajax({
                                        url: post_url, success: function (result) {
                                            $('#bag_row_' + prev_product_id + '_' + prev_brand_id).append(result);
                                            if (selected_product != "") {
                                                if (jQuery('input[name="product_id[]"]').length > 0) {
                                                    jQuery('.' + title + '_table tbody').find('tr').each(function () {
                                                        let row = jQuery(this);
                                                        let total = 0;
                                                        row.find('input[name="bag_weight[]"]').each(function () {
                                                            total += parseFloat(jQuery(this).val()) || 0;
                                                        });
                                                        row.find('input[name="quantity[]"]').val(total.toFixed(2));
                                                    });
                                                }
                                            }
                                        }
                                    })
                                    add = 2;
                                }
                            });
                        }
                    }

                    // if (selected_product != "") {
                    //     if (jQuery('input[name="product_id[]"]').length > 0) {
                    //         let total = 0;
                    //         jQuery('.' + title + '_table tbody').find('tr').each(function () {
                    //             var prev_product_id = ""; var prev_brand_id = ""; var prev_godown_id = "";var prev_bag_number = "";
                    //             prev_product_id = jQuery(this).find('input[name="product_id[]"]').val();
                    //             prev_brand_id = jQuery(this).find('input[name="brand_id[]"]').val();
                    //             prev_godown_id = jQuery(this).find('input[name="godown_id[]"]').val();
                    //             prev_bag_number = jQuery(this).find('input[name="bag_number[]"]').val();
                    //             jQuery('input[name="bag_weight[]"]').each(function () {
                    //                 total += parseFloat(jQuery(this).val()) || 0;
                    //             });

                    //             jQuery('input[name="quantity[]"]').each(function () {
                    //                 jQuery(this).val(total);
                    //             });
                    //         });
                    //     }
                    // }

                    var tax = jQuery('input[name="taxcheck"]').val();
                    var tax_type = jQuery('select[name="tax_type"]').val();
                    if (parseFloat(add) == 1) {
                        var product_count = 0;
                        product_count = jQuery('input[name="product_count"]').val();
                        product_count = parseInt(product_count) + 1;
                        jQuery('input[name="product_count"]').val(product_count);
                        var post_url = "sales_changes.php?invoice_product_row_index=" + product_count + "&selected_product=" + selected_product + "&selected_godown=" + selected_godown + "&selected_brand=" + selected_brand + "&selected_unit=" + selected_unit + "&selected_quantity=" + selected_quantity + "&selected_amount=" + selected_amount + "&selected_rate=" + selected_rate + "&selected_price=" + selected_price + "&tax=" + tax + "&tax_type=" + tax_type + "&godown_type=" + godown_type + '&selected_bags=' + selected_bags;
                        jQuery.ajax({
                            url: post_url, success: function (result) {
                                console.log(result);
                                if (jQuery('.' + title + '_table tbody').find('tr').length > 0) {
                                    jQuery('.' + title + '_table tbody').find('tr:first').before(result);
                                }
                                else {
                                    jQuery('.' + title + '_table tbody').append(result);
                                }
                                console.log('.' + title + '_table', "ASDFSADGFEG");
                                if (jQuery('input[name="selected_quantity"]').length > 0) {
                                    jQuery('input[name="selected_quantity"]').val('');
                                }
                                if (jQuery('select[name="selected_product"]').length > 0) {
                                    jQuery('select[name="selected_product"]').val('').trigger('change');
                                }
                                if (jQuery('input[name="selected_rate"]').length > 0) {
                                    jQuery('input[name="selected_rate"]').val('');
                                }
                                if (jQuery('input[name="selected_price"]').length > 0) {
                                    jQuery('input[name="selected_price"]').val('');
                                }
                                if (jQuery('input[name="selected_amount"]').length > 0) {
                                    jQuery('input[name="selected_amount"]').val('');
                                }
                                if (jQuery('select[name="selected_unit"]').length > 0) {
                                    jQuery('select[name="selected_unit"]').val('').trigger('change');
                                }
                                if (jQuery('select[name="selected_brand"]').length > 0) {
                                    jQuery('select[name="selected_brand"]').val('').trigger('change');
                                }
                                if (godown_type == '2') {
                                    if (jQuery('select[name="indv_godown_id"]').length > 0) {
                                        jQuery('select[name="indv_godown_id"]').val('').trigger('change');
                                    }
                                }
                                if (jQuery('.godown_div').length > 0) {
                                    jQuery('.godown_div').attr('style', 'pointer-events: none;');
                                }
                                RecalculateAll();
                            }
                        });
                    }
                    else {
                        jQuery('.' + title + '_table').before('<span class="infos w-50 text-center mb-3" style="font-size: 15px;">This Combination Already Exists</span>');
                    }
                }
                else {
                    if (all_errors_check == 0) {
                        jQuery('.' + title + '_table').before('<span class="infos w-50 text-center mb-3" style="font-size: 15px;">Check Godown, Brand, Product & Qty Details</span>');
                    }
                }
            }
        }
    });
}

function InvoiceGST(obj) {

    var check_login_session = 1;

    var edit_id = jQuery('input[name="edit_id"]').val();

    var post_url = "dashboard_changes.php?check_login_session=1";

    jQuery.ajax({

        url: post_url, success: function (check_login_session) {

            if (check_login_session == 1) {

                var option = 1;

                if (jQuery('#FormSelectDefault').prop('checked') == false) {

                    option = 0;

                }

                if (jQuery(obj).parent().find('input[name="taxcheck"]').length > 0) {

                    jQuery(obj).parent().find('input[name="taxcheck"]').val(option);

                }

                if (option == 1) {

                    $(".tax_row").removeClass('d-none');

                } else {

                    $(".tax_row").addClass('d-none');

                    console.log($(".tax_row").length);
                }

                if (edit_id == '') {
                    jQuery('select[name="tax_value"]').val('').trigger('change');
                }



                InvoiceGSTTypeChange(jQuery('select[name="tax_type"]').val());



            }

        }

    });

}

function InvoiceGSTTypeChange(value) {


    var check_login_session = 1;
    var plus = 0;
    var tax = jQuery('input[name="taxcheck"]').val();
    var godown_type = jQuery('select[name="godown_type"]').val();

    var post_url = "dashboard_changes.php?check_login_session=1";
    console.log(value, "<<<>>>", tax);

    jQuery.ajax({

        url: post_url, success: function (check_login_session) {

            if (check_login_session == 1) {
                if (godown_type == '2') {
                    plus = 1;
                }

                if (value == 2 && tax == 1) {

                    $(".tax_type_row").removeClass('d-none');

                    $(".sub_total_row").attr("colspan", 7 + plus);

                    $(".charges_row").attr("colspan", 6 + plus);

                    $(".discount_row").attr("colspan", 6 + plus);

                    $(".after_charge_row").attr("colspan", 7 + plus);

                    $(".after_discount_row").attr("colspan", 7 + plus);

                    $(".tax_charge_row").attr("colspan", 6 + plus);

                    $(".after_tax_row").attr("colspan", 7 + plus);

                    $(".total_rows").attr("colspan", 7 + plus);

                    $(".tax_cover2").addClass('d-none');

                } else {

                    $(".total_rows").attr("colspan", 6 + plus);

                    $(".after_tax_row").attr("colspan", 6 + plus);

                    $(".after_discount_row").attr("colspan", 6 + plus);

                    $(".tax_charge_row").attr("colspan", 5 + plus);

                    $(".after_charge_row").attr("colspan", 6 + plus);

                    $(".discount_row").attr("colspan", 5 + plus);

                    $(".charges_row").attr("colspan", 5 + plus);

                    $(".sub_total_row").attr("colspan", 6 + plus);

                    $(".tax_type_row").addClass('d-none');

                    if (tax == 1) {

                        $(".tax_cover2").removeClass('d-none');
                    }

                }

                RecalculateAll();



            }

        }

    });

}

function CheckBagCounts(id) {
    var product_id = $("#product_id_" + id).val();
    var quantity = $("#quantity_" + id).val();

    console.log(id);
    console.log('called');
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
                            } else {
                            }
                        }
                    });
                }
            }
        });
    }
}