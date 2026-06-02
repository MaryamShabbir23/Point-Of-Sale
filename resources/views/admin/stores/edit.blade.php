@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Store</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ url('admin/switch-store/' . $store->id) }}"
                       class="btn btn-outline-primary mr-2">
                        <i class="fas fa-eye mr-1"></i> View Dashboard
                    </a>
                    <a href="{{ url('admin/stores') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Stores
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Quick stats --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Admins</span>
                            <span class="info-box-number">{{ $store->admins()->count() }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-boxes"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Products</span>
                            <span class="info-box-number">{{ $store->products()->count() }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-cash-register"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Sales</span>
                            <span class="info-box-number">{{ $store->sales()->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">Store Information</h3>
                </div>

                <form class="form" action="{{ url('admin/stores/update') }}" method="post"
                      onsubmit="return false;" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $store->id }}">

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Store Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name"
                                           value="{{ $store->name }}" placeholder="e.g. Branch Gulshan">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="text" class="form-control" name="phone"
                                           value="{{ $store->phone }}" placeholder="03XX-XXXXXXX">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email"
                                           value="{{ $store->email }}" placeholder="store@example.com">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" class="form-control" name="address"
                                           value="{{ $store->address }}" placeholder="Full address">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-switch mt-2">
                                        <input type="checkbox" class="custom-control-input" id="is_active"
                                               name="is_active" {{ $store->is_active ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Update Store
                        </button>
                        <a href="{{ url('admin/stores') }}" class="btn btn-secondary ml-2">Cancel</a>
                    </div>
                </form>
            </div>

        </div>
    </section>

</div>

<script>
$('.form').on('submit', function (e) {
    e.preventDefault();
    var form = $(this);
    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        success: function (res) { toastr.success(res.message); },
        error: function (xhr) {
            toastr.error(xhr.responseJSON ? xhr.responseJSON.message : 'An error occurred.');
        }
    });
});
</script>
@endsection
