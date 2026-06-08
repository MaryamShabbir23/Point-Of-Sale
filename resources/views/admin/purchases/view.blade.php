@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Purchase #{{ $purchase->id }}</h1></div>
                <div class="col-sm-6 text-right"><a href="{{ url('admin/purchases') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Back</a></div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Purchase Info</h3></div>
                        <div class="card-body">
                            <table class="table table-sm table-borderless">
                                <tr><th>Date</th><td>{{ $purchase->purchase_date->format('d M Y') }}</td></tr>
                                <tr><th>Supplier</th><td>{{ $purchase->supplier->name ?? 'Walk-in' }}</td></tr>
                                <tr><th>Reference</th><td>{{ $purchase->reference_number ?? '—' }}</td></tr>
                                <tr><th>Received By</th><td>{{ $purchase->receiver->name ?? '—' }}</td></tr>
                                <tr><th>Status</th><td><span class="badge badge-success">{{ ucfirst($purchase->status) }}</span></td></tr>
                                <tr><th>Note</th><td>{{ $purchase->note ?? '—' }}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Items</h3></div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
                                        <th class="text-center">Ordered</th>
                                        <th class="text-center">Received</th>
                                        <th class="text-right">Unit Cost</th>
                                        <th class="text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchase->items as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->product_name }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-center">{{ $item->quantity_received }}</td>
                                        <td class="text-right">PKR {{ number_format($item->unit_cost, 2) }}</td>
                                        <td class="text-right">PKR {{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-light">
                                        <th colspan="5" class="text-right">Total</th>
                                        <th class="text-right">PKR {{ number_format($purchase->total, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
