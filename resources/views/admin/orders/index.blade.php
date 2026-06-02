@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Orders</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Orders</h3>

                            {{-- Inline filters --}}
                            <div class="card-tools d-flex align-items-center" style="gap:8px;">
                                <input type="date" id="filter-date-from" class="form-control form-control-sm"
                                       placeholder="From" title="Date From" style="width:145px;">
                                <input type="date" id="filter-date-to" class="form-control form-control-sm"
                                       placeholder="To" title="Date To" style="width:145px;">
                                <select id="filter-payment" class="form-control form-control-sm" style="width:110px;">
                                    <option value="">All</option>
                                    <option value="cash">Cash</option>
                                    <option value="card">Card</option>
                                </select>
                                <button id="filter-clear" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <table id="orders-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Invoice</th>
                                        <th>Cashier</th>
                                        <th>Items</th>
                                        <th>Payment</th>
                                        <th>Subtotal</th>
                                        <th>Tax</th>
                                        <th>Total</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sales as $sale)
                                    <tr>
                                        <td>{{ $sale->id }}</td>
                                        <td>INV-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                                        <td>{{ $sale->cashier->name ?? '—' }}</td>
                                        <td>{{ $sale->items_count }}</td>
                                        <td>{{ ucfirst($sale->payment_method) }}</td>
                                        <td>PKR {{ number_format($sale->subtotal, 2) }}</td>
                                        <td>PKR {{ number_format($sale->tax, 2) }}</td>
                                        <td>PKR {{ number_format($sale->total, 2) }}</td>
                                        {{-- Hidden raw date for filtering, visible formatted date --}}
                                        <td data-order="{{ $sale->created_at->format('Y-m-d H:i:s') }}"
                                            data-date="{{ $sale->created_at->format('Y-m-d') }}">
                                            {{ $sale->created_at->format('d M Y, h:i A') }}
                                        </td>
                                        <td>
                                              @if(getModulePermission(9, 'write'))
                                            <a href="{{ url('admin/pos/receipt/' . $sale->id) }}"
                                               class="btn btn-sm btn-info" target="_blank" title="View Receipt">
                                                <i class="fas fa-receipt"></i>
                                            </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<script>
$(document).ready(function () {

    // ── Init DataTable ────────────────────────────────────────────────────
    var table = $('#orders-table').DataTable({
        order: [[8, 'desc']],   // default sort: Date descending
        columnDefs: [
            { orderable: false, targets: [9] }  // Action column not sortable
        ]
    });

    // ── Custom date-range + payment filter ───────────────────────────────
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (settings.nTable.id !== 'orders-table') return true;

        var dateFrom    = $('#filter-date-from').val();
        var dateTo      = $('#filter-date-to').val();
        var payment     = $('#filter-payment').val().toLowerCase();

        // Raw date stored in data-date attribute of td (col 8)
        var rowDate    = $($('#orders-table').DataTable().row(dataIndex).node())
                            .find('td').eq(8).data('date');  // 'Y-m-d'
        var rowPayment = data[4].toLowerCase();               // Payment column text

        if (dateFrom && rowDate < dateFrom) return false;
        if (dateTo   && rowDate > dateTo)   return false;
        if (payment  && rowPayment !== payment) return false;

        return true;
    });

    // Trigger redraw on filter change
    $('#filter-date-from, #filter-date-to, #filter-payment').on('change', function () {
        table.draw();
    });

    // Clear all filters
    $('#filter-clear').on('click', function () {
        $('#filter-date-from').val('');
        $('#filter-date-to').val('');
        $('#filter-payment').val('');
        table.search('').draw();
    });

});
</script>
@endsection
