@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1><i class="fas fa-truck mr-2"></i>Suppliers</h1></div>
                <div class="col-sm-6 text-right">
                    @if(getModulePermission(12,'write'))
                    <a href="{{ url('admin/supplier/add') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Supplier</a>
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
                                <th>Supplier</th>
                                <th>Contact Person</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th class="text-center">Purchases</th>
                                <th class="text-center">Status</th>
                                @if(getModulePermission(12,'write'))
                                <th class="text-center">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers as $s)
                            <tr id="row-{{ $s->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $s->name }}</strong>@if($s->address)<br><small class="text-muted">{{ $s->address }}</small>@endif</td>
                                <td>{{ $s->contact_person ?? '—' }}</td>
                                <td>{{ $s->phone ?? '—' }}</td>
                                <td>{{ $s->email ?? '—' }}</td>
                                <td class="text-center"><span class="badge badge-info">{{ $s->purchases_count }}</span></td>
                                <td class="text-center">
                                    <span class="badge {{ $s->is_active ? 'badge-success' : 'badge-danger' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span>
                                </td>
                                @if(getModulePermission(12,'write'))
                                <td class="text-center">
                                    <a href="{{ url('admin/supplier/edit/'.$s->id) }}" class="btn btn-xs btn-info mr-1"><i class="fas fa-edit"></i></a>
                                    <button class="btn btn-xs btn-warning mr-1 status-btn" data-id="{{ $s->id }}"><i class="fas fa-toggle-on"></i></button>
                                    <button class="btn btn-xs btn-danger delete-btn" data-id="{{ $s->id }}" data-name="{{ $s->name }}"><i class="fas fa-trash"></i></button>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">No suppliers yet.</td></tr>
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
    $(document).on('click', '.status-btn', function () {
        $.post(base_url + '/admin/supplier/change-status', { id: $(this).data('id'), _token: $('meta[name="csrf-token"]').attr('content') })
            .done(r => { toastr.success(r.message); setTimeout(() => location.reload(), 700); })
            .fail(x => toastr.error(x.responseJSON.message));
    });
    $(document).on('click', '.delete-btn', function () {
        var id = $(this).data('id'), name = $(this).data('name');
        if (!confirm('Delete supplier "' + name + '"?')) return;
        $.post(base_url + '/admin/supplier/delete', { id: id, _token: $('meta[name="csrf-token"]').attr('content') })
            .done(r => { toastr.success(r.message); $('#row-' + id).fadeOut(); })
            .fail(x => toastr.error(x.responseJSON.message));
    });
});
</script>
@endsection
