@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1><i class="fas fa-shopping-cart mr-2"></i>Purchases</h1></div>
                <div class="col-sm-6 text-right">
                    @if(getModulePermission(13,'write'))
                    <a href="{{ url('admin/purchase/add') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> New Purchase</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover datatable mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Supplier</th>
                                <th>Reference</th>
                                <th class="text-center">Items</th>
                                <th class="text-right">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchases as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->purchase_date->format('d M Y') }}</td>
                                <td>{{ $p->supplier->name ?? 'Walk-in' }}</td>
                                <td>{{ $p->reference_number ?? '—' }}</td>
                                <td class="text-center"><span class="badge badge-info">{{ $p->items_count }}</span></td>
                                <td class="text-right"><strong>PKR {{ number_format($p->total, 2) }}</strong></td>
                                <td class="text-center">
                                    @php $colors = ['received'=>'success','ordered'=>'warning','partial'=>'info','cancelled'=>'danger']; @endphp
                                    <span class="badge badge-{{ $colors[$p->status] ?? 'secondary' }}">{{ ucfirst($p->status) }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ url('admin/purchase/view/'.$p->id) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i> View</a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">No purchases yet. <a href="{{ url('admin/purchase/add') }}">Record one</a>.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
