@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-store mr-2"></i>Stores</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ url('admin/stores/add') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add Store
                    </a>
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
                                <th>Store Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th class="text-center">Admins</th>
                                <th class="text-center">Products</th>
                                <th class="text-center">Sales</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stores as $store)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $store->name }}</strong>
                                    @if($store->address)
                                    <br><small class="text-muted">{{ $store->address }}</small>
                                    @endif
                                </td>
                                <td>{{ $store->phone ?? '—' }}</td>
                                <td>{{ $store->email ?? '—' }}</td>
                                <td class="text-center">
                                    <span class="badge badge-secondary">{{ $store->admins_count }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info">{{ $store->products_count }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-success">{{ $store->sales_count }}</span>
                                </td>
                                <td class="text-center">
                                    @if($store->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-center" style="white-space:nowrap;">
                                    <a href="{{ url('admin/switch-store/' . $store->id) }}"
                                       class="btn btn-xs btn-outline-primary mr-1"
                                       title="View this store">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="{{ url('admin/stores/edit/' . $store->id) }}"
                                       class="btn btn-xs btn-info mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-xs btn-warning mr-1 store-status-btn"
                                            data-id="{{ $store->id }}">
                                        <i class="fas fa-toggle-on"></i>
                                    </button>
                                    <button class="btn btn-xs btn-danger store-delete-btn"
                                            data-id="{{ $store->id }}" data-name="{{ $store->name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
$(function () {

    // Toggle status
    $(document).on('click', '.store-status-btn', function () {
        var id  = $(this).data('id');
        $.ajax({
            url: base_url + '/admin/stores/change-status',
            type: 'POST',
            data: { id: id, _token: $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                toastr.success(res.message);
                setTimeout(() => location.reload(), 800);
            },
            error: function (xhr) { toastr.error(xhr.responseJSON.message); }
        });
    });

    // Delete
    $(document).on('click', '.store-delete-btn', function () {
        var id   = $(this).data('id');
        var name = $(this).data('name');
        if (!confirm('Delete store "' + name + '"? This cannot be undone.')) return;
        $.ajax({
            url: base_url + '/admin/stores/delete',
            type: 'POST',
            data: { id: id, _token: $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                toastr.success(res.message);
                setTimeout(() => location.reload(), 800);
            },
            error: function (xhr) { toastr.error(xhr.responseJSON.message); }
        });
    });

});
</script>
@endsection
