$(document).ready(function () {
    // let initialSection = $('#sectionTemplate').clone(); // Clone the template
    // initialSection.removeAttr('id'); // Remove the template ID
    // initialSection.css('display', 'block'); // Make it visible
    // $('#section_container').append(initialSection); // Add to container
    $(".form").submit(function (e) {
        e.preventDefault(); // Prevent the default form submission
        var formData = new FormData(this); // Use FormData to capture all form data including files
        var form = $(this);
        var actionUrl = form.attr("action");

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "POST",
            url: actionUrl,
            data: formData, // Send the FormData object
            contentType: false, // Set content type to false for FormData
            processData: false, // Prevent jQuery from automatically transforming the data into a query string
            Accept: "application/json",
            success: function (result) {
                successMessage(result.message);
                if (result.redirect) {
                    redirectTo(result.redirect);
                }
            },
            error: function (result) {
                var errors = result.responseJSON;
                if (errors && errors.message) {
                    errorMessage(errors.message);
                } else {
                    errorMessage("An error occurred. Please try again.");
                }
            },
        });
    });
    $("#current_password").on("blur", function () {
        var current_password = $("#current_password").val();
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "post",
            url: "/admin/check-current-password",
            data: { current_password: current_password },
            success: function (result) {},
            error: function (result) {
                var errors = result.responseJSON;
                errorMessage(errors.message);
            },
        });
    });

    $(".delete").on("click", function () {
        if (confirm("Are you sure?")) {
            let module = $(this).attr("data-module");
            let id = $(this).attr("data-id");
            $.ajax({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                type: "post",
                url: "/admin/" + module + "/delete",
                data: { id: id },
                success: function (result) {
                    $("#row-" + id).remove();
                    successMessage(result.message);
                },
                error: function (result) {
                    var errors = result.responseJSON;
                    errorMessage(errors.message);
                },
            });
        }
    });

    $(".permissions-select").change(function () {
        var sectionId = $(this).data("section-id");
        var selectedPermission = $(this).val();

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "post",
            url: "/admin/permissions/update-permissions",
            data: {
                section_id: sectionId,
                admin_id: admin_id,
                permission_type: selectedPermission,
            },
            success: function (result) {
                // $('#row-'+id).remove();
                successMessage(result.message);
            },
            error: function (result) {
                var errors = result.responseJSON;
                errorMessage(errors.message);
            },
        });
        // Make an AJAX request to update the permissions
    });
});
function changeStatus(id, url) {
    $.ajax({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        type: "post",
        url: "/admin/" + url + "/change-status",
        data: { id: id },
        success: function (result) {},
        error: function (result) {},
    });
}

function successMessage(message) {
    toastr.success(message);
}

function errorMessage(message) {
    toastr.error(message);
}

function redirectTo(url) {
    window.location.href = base_url + "/admin/" + url;
}

// =====================================================================
// POS MODULE
// All functions are guarded — only active when #pos-page is on screen
// =====================================================================

var posCart = [];

function posAddToCart(product) {
    var existing = posCart.find(function (i) { return i.product_id == product.id; });

    if (existing) {
        if (existing.quantity >= existing.stock) {
            errorMessage('Only ' + existing.stock + ' unit(s) of "' + existing.name + '" available.');
            return;
        }
        existing.quantity++;
        existing.subtotal = parseFloat((existing.quantity * existing.price).toFixed(2));
    } else {
        posCart.push({
            product_id : product.id,
            name       : product.name,
            barcode    : product.barcode || '',
            price      : parseFloat(product.price),
            quantity   : 1,
            subtotal   : parseFloat(product.price),
            stock      : product.stock_quantity
        });
    }

    posRenderCart();
    successMessage('"' + product.name + '" added to cart.');
}

function posRemoveFromCart(productId) {
    posCart = posCart.filter(function (i) { return i.product_id != productId; });
    posRenderCart();
}

function posUpdateQty(productId, qty) {
    qty = parseInt(qty);
    if (isNaN(qty) || qty <= 0) {
        posRemoveFromCart(productId);
        return;
    }
    var item = posCart.find(function (i) { return i.product_id == productId; });
    if (!item) return;
    if (qty > item.stock) {
        errorMessage('Only ' + item.stock + ' unit(s) of "' + item.name + '" available.');
        qty = item.stock;
    }
    item.quantity = qty;
    item.subtotal = parseFloat((qty * item.price).toFixed(2));
    posRenderCart();
}

var POS_MAX_DISCOUNT = 20000;

function posCalculateSubtotal() {
    return posCart.reduce(function (sum, item) { return sum + item.subtotal; }, 0);
}

function posGetDiscount(subtotal) {
    var type  = $('#discount-type').val() || 'fixed';
    var value = parseFloat($('#discount-value').val()) || 0;
    var amount = 0;

    if (type === 'percent') {
        amount = subtotal * value / 100;
    } else {
        amount = value;
    }

    // cap at max discount and at subtotal
    amount = Math.min(amount, POS_MAX_DISCOUNT, subtotal);
    return parseFloat(amount.toFixed(2));
}

function posCalculateTax(base) {
    var rate      = (typeof window.posTaxRate      !== 'undefined') ? window.posTaxRate      : 0;
    var inclusive = (typeof window.posTaxInclusive !== 'undefined') ? window.posTaxInclusive : false;

    if (rate === 0) return 0;

    if (inclusive) {
        // Tax is already baked into the price — extract it
        // tax = base × rate / (100 + rate)
        return parseFloat((base * rate / (100 + rate)).toFixed(2));
    } else {
        // Exclusive — tax is added on top
        return parseFloat((base * rate / 100).toFixed(2));
    }
}

function posCalculateTotal() {
    var sub       = posCalculateSubtotal();
    var discount  = posGetDiscount(sub);
    var taxBase   = parseFloat((sub - discount).toFixed(2));
    var inclusive = (typeof window.posTaxInclusive !== 'undefined') ? window.posTaxInclusive : false;

    if (inclusive) {
        // For inclusive tax the total does NOT change — tax is already inside
        return taxBase;
    }

    var tax = posCalculateTax(taxBase);
    return parseFloat((taxBase + tax).toFixed(2));
}

function posRenderCart() {
    var tbody = $('#cart-body');
    tbody.empty();

    if (posCart.length === 0) {
        tbody.append(
            '<tr><td colspan="6" class="text-center text-muted py-5">' +
            '<i class="fas fa-shopping-cart fa-2x mb-2 d-block"></i>' +
            'Cart is empty — scan a barcode or search a product.' +
            '</td></tr>'
        );
        $('#cart-count').text(0);
        $('#summary-items').text(0);
        $('#summary-subtotal').text('PKR 0.00');
        $('#summary-discount').text('- PKR 0.00');
        $('#discount-row').hide();
        $('#summary-tax').text('PKR 0.00');
        $('#cart-total').text('PKR 0.00');
        $('#pay-btn').prop('disabled', true);
        return;
    }

    posCart.forEach(function (item, index) {
        var row =
            '<tr>' +
            '<td>' + (index + 1) + '</td>' +
            '<td>' +
                '<strong>' + item.name + '</strong>' +
                (item.barcode ? '<br><small class="text-muted">' + item.barcode + '</small>' : '') +
            '</td>' +
            '<td>PKR ' + item.price.toFixed(2) + '</td>' +
            '<td>' +
                '<div class="input-group input-group-sm" style="width:130px;">' +
                    '<div class="input-group-prepend">' +
                        '<button class="btn btn-outline-secondary pos-qty-minus" data-id="' + item.product_id + '">&#8722;</button>' +
                    '</div>' +
                    '<input type="number" class="form-control text-center pos-qty-input" ' +
                        'value="' + item.quantity + '" min="1" max="' + item.stock + '" ' +
                        'data-id="' + item.product_id + '" style="padding:0.25rem;">' +
                    '<div class="input-group-append">' +
                        '<button class="btn btn-outline-secondary pos-qty-plus" data-id="' + item.product_id + '">&#43;</button>' +
                    '</div>' +
                '</div>' +
            '</td>' +
            '<td><strong>PKR ' + item.subtotal.toFixed(2) + '</strong></td>' +
            '<td>' +
                '<button class="btn btn-sm btn-danger pos-remove" data-id="' + item.product_id + '">' +
                    '<i class="fas fa-times"></i>' +
                '</button>' +
            '</td>' +
            '</tr>';
        tbody.append(row);
    });

    var subtotal   = posCalculateSubtotal();
    var discount   = posGetDiscount(subtotal);
    var taxBase    = parseFloat((subtotal - discount).toFixed(2));
    var inclusive  = (typeof window.posTaxInclusive !== 'undefined') ? window.posTaxInclusive : false;
    var tax        = posCalculateTax(taxBase);
    var total      = inclusive ? taxBase : parseFloat((taxBase + tax).toFixed(2));
    var totalItems = posCart.reduce(function (s, i) { return s + i.quantity; }, 0);

    $('#cart-count').text(totalItems);
    $('#summary-items').text(totalItems);
    $('#summary-subtotal').text('PKR ' + subtotal.toFixed(2));
    $('#summary-discount').text('- PKR ' + discount.toFixed(2));
    $('#discount-row').toggle(discount > 0);
    $('#summary-tax').text('PKR ' + tax.toFixed(2));
    $('#cart-total').text('PKR ' + total.toFixed(2));
    $('#pay-btn').prop('disabled', false);

    posUpdateChangeCalc();
}

function posUpdateChangeCalc() {
    var total = posCalculateTotal();
    var cash  = parseFloat($('#cash-input').val()) || 0;
    var change = cash - total;

    $('#modal-total').text('PKR ' + total.toFixed(2));

    if (cash > 0) {
        if (change >= 0) {
            $('#change-display').text('PKR ' + change.toFixed(2));
            $('#change-callout').removeClass('callout-danger').addClass('callout-success');
            $('#confirm-pay-btn').prop('disabled', false);
        } else {
            $('#change-display').text('Insufficient (PKR ' + Math.abs(change).toFixed(2) + ' short)');
            $('#change-callout').removeClass('callout-success').addClass('callout-danger');
            $('#confirm-pay-btn').prop('disabled', true);
        }
    } else {
        $('#change-display').text('—');
        $('#change-callout').removeClass('callout-success callout-danger');
        $('#confirm-pay-btn').prop('disabled', true);
    }
}

function posUpdateClock() {
    var now = new Date();
    var options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric',
                    hour: '2-digit', minute: '2-digit', second: '2-digit',
                    timeZone: 'Asia/Karachi' };
    $('#pos-datetime').text(now.toLocaleString('en-PK', options));
}

// ---- POS Event Handlers (run only on the POS page) ----
$(document).ready(function () {
    if (!$('#pos-page').length) return;

    // Live clock
    posUpdateClock();
    setInterval(posUpdateClock, 1000);

    // Initial empty cart render
    posRenderCart();

    // Keep barcode input focused unless modal is open or user interacts with form controls
    $(document).on('click', function (e) {
        if ($('#pay-modal').hasClass('show')) return;
        if (!$(e.target).closest('input, button, select, textarea, .modal').length) {
            $('#barcode-input').focus();
        }
    });

    var posSearchTimer = null;
    var posAcProducts  = [];

    // Live autocomplete — fires on each keystroke (300 ms debounce)
    $('#barcode-input').on('input', function () {
        clearTimeout(posSearchTimer);
        var query = $(this).val().trim();
        if (query.length < 2) {
            posCloseDropdown();
            return;
        }
        posSearchTimer = setTimeout(function () {
            posDoAutocomplete(query);
        }, 300);
    });

    // Enter = barcode scanner mode: exact match, add directly without dropdown
    $('#barcode-input').on('keydown', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            clearTimeout(posSearchTimer);
            posCloseDropdown();
            posDoSearch();
        }
        if (e.which === 27) {
            posCloseDropdown();
        }
    });

    // Click outside the input/dropdown closes the dropdown
    $(document).on('click.pos-autocomplete', function (e) {
        if (!$(e.target).closest('#barcode-input, #pos-autocomplete-dropdown').length) {
            posCloseDropdown();
        }
    });

    function posDoAutocomplete(query) {
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'GET',
            url: base_url + '/admin/pos/autocomplete',
            data: { query: query },
            success: function (products) {
                posShowDropdown(products);
            },
            error: function () {
                posCloseDropdown();
            }
        });
    }

    function posEscapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function posShowDropdown(products) {
        posAcProducts = products || [];
        var dropdown  = $('#pos-autocomplete-dropdown');

        if (posAcProducts.length === 0) {
            dropdown.html(
                '<li style="padding:10px 14px; color:#6c757d; font-style:italic; list-style:none;">' +
                'No products found.</li>'
            ).show();
            return;
        }

        var html = '';
        posAcProducts.forEach(function (p, idx) {
            var stockBadge = p.stock_quantity > 0
                ? '<span class="badge badge-success" style="font-size:0.72em;">' +
                  parseInt(p.stock_quantity) + ' in stock</span>'
                : '<span class="badge badge-danger" style="font-size:0.72em;">Out of stock</span>';
            var barcodePart = p.barcode
                ? ' <small class="text-muted">| ' + posEscapeHtml(p.barcode) + '</small>'
                : '';
            var disabled = p.stock_quantity <= 0 ? ' pos-ac-disabled' : '';

            html += '<li class="pos-ac-item' + disabled + '" data-index="' + idx + '">' +
                '<div><strong>' + posEscapeHtml(p.name) + '</strong> ' + stockBadge + barcodePart + '</div>' +
                '<strong class="text-primary" style="white-space:nowrap; margin-left:12px;">PKR ' +
                parseFloat(p.price).toFixed(2) + '</strong>' +
                '</li>';
        });

        dropdown.html(html).show();
    }

    function posCloseDropdown() {
        $('#pos-autocomplete-dropdown').hide().empty();
        posAcProducts = [];
        clearTimeout(posSearchTimer);
    }

    // Keep input focused when user mousedowns on a dropdown item
    $(document).on('mousedown', '#pos-autocomplete-dropdown .pos-ac-item', function (e) {
        e.preventDefault();
    });

    // Add to cart when item is clicked
    $(document).on('click', '#pos-autocomplete-dropdown .pos-ac-item:not(.pos-ac-disabled)', function () {
        var index   = parseInt($(this).data('index'));
        var product = posAcProducts[index];
        if (product) {
            posAddToCart(product);
            $('#barcode-input').val('').focus();
            posCloseDropdown();
        }
    });

    function posDoSearch() {
        var query = $('#barcode-input').val().trim();
        if (!query) { $('#barcode-input').focus(); return; }

        $.ajax({
            headers : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type    : 'POST',
            url     : base_url + '/admin/pos/find-product',
            data    : { query: query },
            success : function (product) {
                posAddToCart(product);
                $('#barcode-input').val('').focus();
            },
            error   : function (result) {
                var msg = (result.responseJSON && result.responseJSON.message)
                    ? result.responseJSON.message : 'Product not found.';
                errorMessage(msg);
                $('#barcode-input').select().focus();
            }
        });
    }

    // Qty minus
    $(document).on('click', '.pos-qty-minus', function () {
        var id   = $(this).data('id');
        var item = posCart.find(function (i) { return i.product_id == id; });
        if (item) posUpdateQty(id, item.quantity - 1);
    });

    // Qty plus
    $(document).on('click', '.pos-qty-plus', function () {
        var id   = $(this).data('id');
        var item = posCart.find(function (i) { return i.product_id == id; });
        if (item) posUpdateQty(id, item.quantity + 1);
    });

    // Qty direct input
    $(document).on('change blur', '.pos-qty-input', function () {
        posUpdateQty($(this).data('id'), $(this).val());
    });

    // Remove item
    $(document).on('click', '.pos-remove', function () {
        posRemoveFromCart($(this).data('id'));
    });

    // Clear entire cart
    $('#clear-cart-btn').on('click', function () {
        if (posCart.length === 0) return;
        if (confirm('Clear all items from the cart?')) {
            posCart = [];
            posRenderCart();
            $('#barcode-input').focus();
        }
    });

    // Recalculate when discount inputs change
    $(document).on('input change', '#discount-type, #discount-value', function () {
        var value = parseFloat($('#discount-value').val()) || 0;
        // Enforce max on percent (max 100%) and fixed (max 20000)
        if ($('#discount-type').val() === 'fixed' && value > POS_MAX_DISCOUNT) {
            $('#discount-value').val(POS_MAX_DISCOUNT);
        }
        if ($('#discount-type').val() === 'percent' && value > 100) {
            $('#discount-value').val(100);
        }
        if (posCart.length > 0) posRenderCart();
    });

    $('#clear-discount').on('click', function () {
        $('#discount-value').val('');
        if (posCart.length > 0) posRenderCart();
    });

    // Open payment modal
    $('#pay-btn').on('click', function () {
        if (posCart.length === 0) return;

        var subtotal   = posCalculateSubtotal();
        var discount   = posGetDiscount(subtotal);
        var taxBase    = parseFloat((subtotal - discount).toFixed(2));
        var inclusive  = (typeof window.posTaxInclusive !== 'undefined') ? window.posTaxInclusive : false;
        var tax        = posCalculateTax(taxBase);
        var total      = inclusive ? taxBase : parseFloat((taxBase + tax).toFixed(2));
        var totalItems = posCart.reduce(function (s, i) { return s + i.quantity; }, 0);

        $('#modal-items-count').text(totalItems);
        $('#modal-subtotal').text('PKR ' + subtotal.toFixed(2));
        $('#modal-discount').text('- PKR ' + discount.toFixed(2));
        $('#modal-discount-row').toggle(discount > 0);
        $('#modal-tax').text(inclusive ? 'PKR ' + tax.toFixed(2) + ' (incl.)' : 'PKR ' + tax.toFixed(2));
        $('#modal-tax-row').toggle(tax > 0);
        $('#modal-total').text('PKR ' + total.toFixed(2));
        $('#cash-input').val('');
        $('#change-display').text('—');
        $('#change-callout').removeClass('callout-success callout-danger');
        $('#confirm-pay-btn').prop('disabled', true);
        $('#pay-modal').modal('show');
    });

    // Auto-focus cash input when modal opens
    $('#pay-modal').on('shown.bs.modal', function () {
        $('#cash-input').focus();
    });

    // Live change calculation
    $('#cash-input').on('input', function () {
        posUpdateChangeCalc();
    });

    // Exact-amount shortcut
    $(document).on('click', '.pos-exact-cash', function () {
        $('#cash-input').val(posCalculateTotal().toFixed(2));
        posUpdateChangeCalc();
    });

    // Confirm sale
    $('#confirm-pay-btn').on('click', function () {
        var cash  = parseFloat($('#cash-input').val()) || 0;
        var total = posCalculateTotal();

        if (cash < total) {
            errorMessage('Cash amount is less than total!');
            return;
        }

        var subtotal       = posCalculateSubtotal();
        var discountAmount = posGetDiscount(subtotal);
        var discountType   = $('#discount-type').val();

        var items = posCart.map(function (item) {
            return { product_id: item.product_id, quantity: item.quantity };
        });

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Processing...');

        $.ajax({
            headers     : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type        : 'POST',
            url         : base_url + '/admin/pos/checkout',
            data        : JSON.stringify({
                items           : items,
                cash_tendered   : cash,
                discount_type   : discountAmount > 0 ? discountType : null,
                discount_amount : discountAmount,
            }),
            contentType : 'application/json',
            success     : function (result) {
                $('#pay-modal').modal('hide');
                successMessage(result.message);

                // Open receipt in new tab
                window.open(base_url + '/admin/pos/receipt/' + result.sale_id, '_blank');

                // Reset cart and discount
                posCart = [];
                $('#discount-value').val('');
                posRenderCart();
                $('#barcode-input').focus();

                btn.prop('disabled', false)
                   .html('<i class="fas fa-check mr-1"></i> Complete Sale');
            },
            error       : function (result) {
                var msg = (result.responseJSON && result.responseJSON.message)
                    ? result.responseJSON.message : 'Checkout failed. Please try again.';
                errorMessage(msg);
                btn.prop('disabled', false)
                   .html('<i class="fas fa-check mr-1"></i> Complete Sale');
            }
        });
    });
});
