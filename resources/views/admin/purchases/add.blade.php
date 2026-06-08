@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>New Purchase</h1></div>
                <div class="col-sm-6 text-right"><a href="{{ url('admin/purchases') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Back</a></div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card card-default">
                <div class="card-header"><h3 class="card-title">Purchase Details</h3></div>
                <form id="purchase-form" onsubmit="return false;">
                    @csrf
                    <div class="card-body">
                        {{-- Store selector: only shown to super admin when no store is pre-selected --}}
                        @if($stores->isNotEmpty())
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            You are viewing <strong>All Stores</strong>. Select a store to assign this purchase to before saving.
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Assign to Store <span class="text-danger">*</span></label>
                                    <select class="form-control" name="store_id" required>
                                        <option value="">— Select store —</option>
                                        @foreach($stores as $store)
                                        <option value="{{ $store->id }}">{{ $store->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        @else
                        <input type="hidden" name="store_id" value="{{ $storeId }}">
                        @endif

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Supplier</label>
                                    <select class="form-control" name="supplier_id">
                                        <option value="">— Walk-in / No supplier —</option>
                                        @foreach($suppliers as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Purchase Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="purchase_date" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Reference / Invoice #</label>
                                    <input type="text" class="form-control" name="reference_number" placeholder="Supplier invoice number">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Note</label>
                                    <input type="text" class="form-control" name="note" placeholder="Optional note">
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h5 class="mb-3">Items <button type="button" class="btn btn-sm btn-outline-primary ml-2" id="add-row"><i class="fas fa-plus"></i> Add Item</button></h5>

                        <table class="table table-bordered" id="items-table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Product</th>
                                    <th style="width:120px;">Qty</th>
                                    <th style="width:150px;">Unit Cost (PKR)</th>
                                    <th style="width:130px;" class="text-right">Subtotal</th>
                                    <th style="width:50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="items-body">
                                {{-- First row is built by JS after products array is ready --}}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                                    <td class="text-right"><strong id="grand-total">0.00</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Record Purchase & Update Stock</button>
                        <a href="{{ url('admin/purchases') }}" class="btn btn-secondary ml-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
var rowIndex = 0;
var products = {!! $productsJson !!};

function buildOptions(selectedId) {
    var html = '<option value="">— Select product —</option>';
    products.forEach(function(p) {
        html += '<option value="' + p.id + '" data-cost="' + p.cost + '" ' + (p.id == selectedId ? 'selected' : '') + '>' + p.name + ' (' + p.barcode + ')</option>';
    });
    return html;
}

function recalcRow(row) {
    var qty  = parseFloat($(row).find('.qty-input').val()) || 0;
    var cost = parseFloat($(row).find('.cost-input').val()) || 0;
    var sub  = (qty * cost).toFixed(2);
    $(row).find('.subtotal-cell').text(sub);
    recalcTotal();
}

function recalcTotal() {
    var total = 0;
    $('.subtotal-cell').each(function() { total += parseFloat($(this).text()) || 0; });
    $('#grand-total').text(total.toFixed(2));
}

$(document).on('change', '.product-select', function() {
    var cost = $(this).find(':selected').data('cost') || 0;
    $(this).closest('tr').find('.cost-input').val(cost);
    recalcRow($(this).closest('tr'));
});

$(document).on('input', '.qty-input, .cost-input', function() { recalcRow($(this).closest('tr')); });

function addRow() {
    var html = '<tr class="item-row">' +
        '<td><select class="form-control product-select" name="items[' + rowIndex + '][product_id]" required>' + buildOptions(null) + '</select></td>' +
        '<td><input type="number" class="form-control qty-input" name="items[' + rowIndex + '][quantity]" value="1" min="1" required></td>' +
        '<td><input type="number" class="form-control cost-input" name="items[' + rowIndex + '][unit_cost]" value="0" min="0" step="0.01" required></td>' +
        '<td class="text-right align-middle subtotal-cell">0.00</td>' +
        '<td class="text-center align-middle"><button type="button" class="btn btn-xs btn-danger remove-row"><i class="fas fa-times"></i></button></td></tr>';
    $('#items-body').append(html);
    rowIndex++;
}

// Add first row on page load
addRow();

$('#add-row').on('click', addRow);

$(document).on('click', '.remove-row', function() {
    if ($('.item-row').length === 1) { toastr.warning('At least one item is required.'); return; }
    $(this).closest('tr').remove();
    recalcTotal();
});

$('#purchase-form').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: base_url + '/admin/purchase/store',
        type: 'POST',
        data: $(this).serialize(),
        success: function(r) {
            toastr.success(r.message);
            if (r.redirect) setTimeout(() => window.location = base_url + '/admin/' + r.redirect, 800);
        },
        error: function(x) { toastr.error(x.responseJSON ? x.responseJSON.message : 'Error'); }
    });
});
</script>
@endsection
