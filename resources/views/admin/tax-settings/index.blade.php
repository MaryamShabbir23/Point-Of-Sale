@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1><i class="fas fa-percent mr-2"></i>Tax Settings</h1></div>
                <div class="col-sm-6 text-right">
                    @if(getModulePermission(3,'write') && !$showStore)
                    <a href="{{ url('admin/tax-settings/add') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add Tax
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if(session('error_message'))
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                {{ session('error_message') }}
            </div>
            @endif

            @if($showStore)
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-1"></i>
                You are viewing tax settings for <strong>All Stores</strong>.
                Select a specific store from the sidebar to add or edit tax rates.
            </div>
            @endif

            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover datatable mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                @if($showStore)
                                <th>Store</th>
                                @endif
                                <th>Name</th>
                                <th class="text-right">Rate</th>
                                <th class="text-center">Type</th>
                                <th class="text-center">Default</th>
                                <th class="text-center">Status</th>
                                @if(getModulePermission(3,'write') && !$showStore)
                                <th class="text-center">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($taxSettings as $tax)
                            <tr id="tax-row-{{ $tax->id }}">
                                <td>{{ $loop->iteration }}</td>
                                @if($showStore)
                                <td>
                                    <span class="badge badge-secondary">{{ $tax->store->name ?? '—' }}</span>
                                </td>
                                @endif
                                <td><strong>{{ $tax->name }}</strong></td>
                                <td class="text-right">{{ number_format($tax->rate, 2) }}%</td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $tax->is_inclusive ? 'info' : 'secondary' }}">
                                        {{ $tax->is_inclusive ? 'Inclusive' : 'Exclusive' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($tax->is_default)
                                        <span class="badge badge-success">
                                            <i class="fas fa-star mr-1"></i>Default
                                        </span>
                                    @elseif(!$showStore && getModulePermission(3,'write'))
                                        <button class="btn btn-xs btn-outline-secondary set-default-btn"
                                                data-id="{{ $tax->id }}" data-name="{{ e($tax->name) }}">
                                            Set Default
                                        </button>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $tax->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $tax->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                @if(getModulePermission(3,'write') && !$showStore)
                                <td class="text-center">
                                    <a href="{{ url('admin/tax-settings/edit/'.$tax->id) }}"
                                       class="btn btn-xs btn-info mr-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if(!$tax->is_default)
                                    <button class="btn btn-xs btn-danger delete-btn"
                                            data-id="{{ $tax->id }}" data-name="{{ e($tax->name) }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ $showStore ? 8 : 7 }}" class="text-center text-muted py-4">
                                    No tax rates configured yet.
                                    @if(!$showStore)
                                    <a href="{{ url('admin/tax-settings/add') }}">Add one</a>.
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="callout callout-info">
                <h5><i class="fas fa-info-circle mr-1"></i> How Tax Works</h5>
                <ul class="mb-0">
                    <li><strong>Exclusive</strong> — tax is added on top of the subtotal. Total = Subtotal + Tax.</li>
                    <li><strong>Inclusive</strong> — tax is already included in the price. Total = Subtotal (tax extracted from it).</li>
                    <li>The <strong>Default</strong> tax rate is applied automatically at the POS checkout.</li>
                </ul>
            </div>

        </div>
    </section>
</div>

<script>
$(function () {
    $(document).on('click', '.set-default-btn', function () {
        var btn  = $(this);
        var id   = btn.data('id');
        var name = btn.data('name');
        if (!confirm('Set "' + name + '" as the default tax rate?')) return;
        $.post(base_url + '/admin/tax-settings/set-default', {
            id: id, _token: $('meta[name="csrf-token"]').attr('content')
        })
        .done(function (r) { successMessage(r.message); setTimeout(() => location.reload(), 800); })
        .fail(function (x) { errorMessage(x.responseJSON ? x.responseJSON.message : 'Error'); });
    });

    $(document).on('click', '.delete-btn', function () {
        var id   = $(this).data('id');
        var name = $(this).data('name');
        if (!confirm('Delete tax "' + name + '"?')) return;
        $.post(base_url + '/admin/tax-settings/delete', {
            id: id, _token: $('meta[name="csrf-token"]').attr('content')
        })
        .done(function (r) { successMessage(r.message); $('#tax-row-' + id).fadeOut(); })
        .fail(function (x) { errorMessage(x.responseJSON ? x.responseJSON.message : 'Error'); });
    });
});
</script>
@endsection
