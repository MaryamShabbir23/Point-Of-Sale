@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1><i class="fas fa-users mr-2"></i>Customers</h1></div>
                <div class="col-sm-6 text-right">
                    @if(getModulePermission(11,'write'))
                    <a href="{{ url('admin/customer/add') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Customer</a>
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
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th class="text-center">Sales</th>
                                <th class="text-right">Credit Limit</th>
                                <th class="text-center">Status</th>
                                @if(getModulePermission(11,'write'))
                                <th class="text-center">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $c)
                            <tr id="row-{{ $c->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $c->name }}</strong></td>
                                <td>{{ $c->phone ?? '—' }}</td>
                                <td>{{ $c->email ?? '—' }}</td>
                                <td class="text-center"><span class="badge badge-info">{{ $c->sales_count }}</span></td>
                                <td class="text-right">{{ number_format($c->credit_limit, 2) }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $c->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $c->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                @if(getModulePermission(11,'write'))
                                <td class="text-center">
                                    <a href="{{ url('admin/customer/edit/'.$c->id) }}" class="btn btn-xs btn-info mr-1"><i class="fas fa-edit"></i></a>
                                    <button class="btn btn-xs btn-danger delete-btn" data-id="{{ $c->id }}" data-name="{{ $c->name }}"><i class="fas fa-trash"></i></button>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">No customers yet. <a href="{{ url('admin/customer/add') }}">Add one</a>.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
$(function () {
    $(document).on('click', '.delete-btn', function () {
        var id = $(this).data('id'), name = $(this).data('name');
        if (!confirm('Delete customer "' + name + '"?')) return;
        $.post(base_url + '/admin/customer/delete', { id: id, _token: $('meta[name="csrf-token"]').attr('content') })
            .done(r => { toastr.success(r.message); $('#row-' + id).fadeOut(); })
            .fail(x => toastr.error(x.responseJSON.message));
    });
});
</script>
@endsection
