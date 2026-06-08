@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1><i class="fas fa-money-bill-wave mr-2"></i>Expenses</h1></div>
                <div class="col-sm-6 text-right">
                    @if(getModulePermission(14,'write'))
                    <a href="{{ url('admin/expense/add') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Expense</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">

            <div class="info-box mb-3">
                <span class="info-box-icon bg-danger"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Expenses (filtered)</span>
                    <span class="info-box-number">PKR {{ number_format($totalAmount, 2) }}</span>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover datatable mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Recorded By</th>
                                <th class="text-right">Amount</th>
                                @if(getModulePermission(14,'write'))
                                <th class="text-center">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expenses as $exp)
                            <tr id="row-{{ $exp->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $exp->expense_date->format('d M Y') }}</td>
                                <td><span class="badge badge-secondary">{{ $exp->category }}</span></td>
                                <td>
                                    <strong>{{ $exp->title }}</strong>
                                    @if($exp->description)<br><small class="text-muted">{{ $exp->description }}</small>@endif
                                </td>
                                <td>{{ $exp->recorder->name ?? '—' }}</td>
                                <td class="text-right"><strong>PKR {{ number_format($exp->amount, 2) }}</strong></td>
                                @if(getModulePermission(14,'write'))
                                <td class="text-center">
                                    <a href="{{ url('admin/expense/edit/'.$exp->id) }}" class="btn btn-xs btn-info mr-1"><i class="fas fa-edit"></i></a>
                                    <button class="btn btn-xs btn-danger delete-btn" data-id="{{ $exp->id }}" data-name="{{ $exp->title }}"><i class="fas fa-trash"></i></button>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">No expenses recorded yet.</td></tr>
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
        if (!confirm('Delete expense "' + name + '"?')) return;
        $.post(base_url + '/admin/expense/delete', { id: id, _token: $('meta[name="csrf-token"]').attr('content') })
            .done(r => { toastr.success(r.message); $('#row-' + id).fadeOut(); })
            .fail(x => toastr.error(x.responseJSON.message));
    });
});
</script>
@endsection
