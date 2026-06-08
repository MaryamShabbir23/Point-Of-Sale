@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1><i class="fas fa-tags mr-2"></i>Categories</h1></div>
                <div class="col-sm-6 text-right">
                    @if(getModulePermission(10,'write'))
                    <a href="{{ url('admin/category/add') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add Category
                    </a>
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
                                <th class="text-center">Products</th>
                                <th class="text-center">Status</th>
                                @if(getModulePermission(10,'write'))
                                <th class="text-center">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $cat)
                            <tr id="row-{{ $cat->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $cat->name }}</strong></td>
                                <td class="text-center"><span class="badge badge-info">{{ $cat->products_count }}</span></td>
                                <td class="text-center">
                                    <span class="badge {{ $cat->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                @if(getModulePermission(10,'write'))
                                <td class="text-center">
                                    <a href="{{ url('admin/category/edit/'.$cat->id) }}" class="btn btn-xs btn-info mr-1"><i class="fas fa-edit"></i></a>
                                    <button class="btn btn-xs btn-warning mr-1 status-btn" data-id="{{ $cat->id }}" title="Toggle Status"><i class="fas fa-toggle-on"></i></button>
                                    <button class="btn btn-xs btn-danger delete-btn" data-id="{{ $cat->id }}" data-name="{{ $cat->name }}"><i class="fas fa-trash"></i></button>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No categories found. <a href="{{ url('admin/category/add') }}">Add one</a>.</td></tr>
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
        var id = $(this).data('id');
        $.post(base_url + '/admin/category/change-status', { id: id, _token: $('meta[name="csrf-token"]').attr('content') })
            .done(r => { toastr.success(r.message); setTimeout(() => location.reload(), 700); })
            .fail(x => toastr.error(x.responseJSON.message));
    });

    $(document).on('click', '.delete-btn', function () {
        var id = $(this).data('id'), name = $(this).data('name');
        if (!confirm('Delete category "' + name + '"?')) return;
        $.post(base_url + '/admin/category/delete', { id: id, _token: $('meta[name="csrf-token"]').attr('content') })
            .done(r => { toastr.success(r.message); $('#row-' + id).fadeOut(); })
            .fail(x => toastr.error(x.responseJSON.message));
    });
});
</script>
@endsection
