@extends('admin.layout.layout')
@section('content')
<div id="pos-page" class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-cash-register mr-2"></i>POS / Billing</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <span class="text-muted" id="pos-datetime"></span>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Barcode / Search Row --}}
            <div class="card card-primary card-outline mb-3" style="overflow:visible;">
                <div class="card-body py-2" style="overflow:visible;">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div style="position:relative;">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-primary text-white">
                                            <i class="fas fa-barcode"></i>
                                        </span>
                                    </div>
                                    <input type="text" id="barcode-input" class="form-control form-control-lg"
                                        placeholder="Type product name or scan barcode (Enter)..."
                                        autocomplete="off" autofocus>
                                </div>
                                <ul id="pos-autocomplete-dropdown"
                                    style="display:none; position:absolute; top:100%; left:0; right:0; z-index:1050;
                                           background:#fff; border:1px solid #ced4da; border-top:none;
                                           border-radius:0 0 4px 4px; max-height:300px; overflow-y:auto;
                                           padding:0; margin:0; box-shadow:0 4px 8px rgba(0,0,0,0.12);">
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4 text-right">
                            <button id="clear-cart-btn" class="btn btn-outline-danger">
                                <i class="fas fa-trash mr-1"></i> Clear Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cart + Summary --}}
            <div class="row">

                {{-- Cart Table --}}
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-shopping-cart mr-1"></i> Cart
                                <span class="badge badge-primary ml-1" id="cart-count">0</span>
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0" id="cart-table">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="40">#</th>
                                        <th>Product</th>
                                        <th width="90">Price</th>
                                        <th width="160">Quantity</th>
                                        <th width="100">Subtotal</th>
                                        <th width="60"></th>
                                    </tr>
                                </thead>
                                <tbody id="cart-body"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="col-md-4">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-receipt mr-1"></i> Order Summary</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted">Items</td>
                                    <td class="text-right font-weight-bold" id="summary-items">0</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Subtotal</td>
                                    <td class="text-right font-weight-bold" id="summary-subtotal">PKR 0.00</td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="py-1">
                                        <div class="input-group input-group-sm">
                                            <select id="discount-type" class="form-control" style="max-width:100px;">
                                                <option value="fixed">PKR</option>
                                                <option value="percent">%</option>
                                            </select>
                                            <input type="number" id="discount-value" class="form-control"
                                                   placeholder="Discount" min="0" step="0.01"
                                                   style="max-width:120px;">
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary btn-sm" id="clear-discount" title="Clear">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <small class="text-muted">Max discount: PKR 200.00</small>
                                    </td>
                                </tr>
                                <tr id="discount-row" style="display:none;">
                                    <td class="text-danger">Discount</td>
                                    <td class="text-right font-weight-bold text-danger" id="summary-discount">- PKR 0.00</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        Tax
                                    </td>
                                    <td class="text-right font-weight-bold" id="summary-tax">PKR 0.00</td>
                                </tr>
                                <tr class="border-top">
                                    <td><strong style="font-size:1.1em;">Total</strong></td>
                                    <td class="text-right">
                                        <strong style="font-size:1.4em;color:#007bff;" id="cart-total">PKR 0.00</strong>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="card-footer">
                            <button id="pay-btn" class="btn btn-success btn-block btn-lg" disabled>
                                <i class="fas fa-money-bill-wave mr-2"></i> PAY CASH
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

{{-- Payment Modal --}}
<div class="modal fade" id="pay-modal" tabindex="-1" role="dialog" aria-labelledby="payModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="payModalLabel">
                    <i class="fas fa-money-bill-wave mr-2"></i> Cash Payment
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted">Items</td>
                        <td class="text-right font-weight-bold" id="modal-items-count">0</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Subtotal</td>
                        <td class="text-right" id="modal-subtotal">PKR 0.00</td>
                    </tr>
                    <tr id="modal-discount-row" style="display:none;">
                        <td class="text-danger">Discount</td>
                        <td class="text-right text-danger font-weight-bold" id="modal-discount">- PKR 0.00</td>
                    </tr>
                    <tr id="modal-tax-row" style="display:none;">
                        <td class="text-muted">Tax</td>
                        <td class="text-right" id="modal-tax">PKR 0.00</td>
                    </tr>
                    <tr class="border-top">
                        <td><strong>Total Amount</strong></td>
                        <td class="text-right"><strong class="text-primary" id="modal-total">PKR 0.00</strong></td>
                    </tr>
                </table>

                <div class="form-group mt-3">
                    <label><strong>Cash Tendered</strong></label>
                    <div class="input-group input-group-lg">
                        <div class="input-group-prepend">
                            <span class="input-group-text">PKR</span>
                        </div>
                        <input type="number" id="cash-input" class="form-control" step="0.01" min="0"
                            placeholder="0.00" autocomplete="off">
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-1 pos-exact-cash">
                        <i class="fas fa-equals mr-1"></i> Exact Amount
                    </button>
                </div>

                <div class="callout mt-3 mb-0" id="change-callout">
                    <h5 class="mb-1">Change</h5>
                    <h2 class="mb-0 font-weight-bold" id="change-display">—</h2>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" id="confirm-pay-btn" class="btn btn-success" disabled>
                    <i class="fas fa-check mr-1"></i> Complete Sale
                </button>
            </div>
        </div>
    </div>
</div>
<style>
#pos-autocomplete-dropdown li.pos-ac-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 14px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    list-style: none;
    background: #fff;
}
#pos-autocomplete-dropdown li.pos-ac-item:hover {
    background: #e8f0fe;
}
#pos-autocomplete-dropdown li.pos-ac-disabled {
    opacity: 0.55;
    cursor: not-allowed;
}
</style>
<script>
window.posTaxRate      = {{ $taxRate }};
window.posTaxInclusive = {{ $taxInclusive ? 'true' : 'false' }};
</script>
@endsection
