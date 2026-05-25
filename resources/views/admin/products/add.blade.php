@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Add Product</h1>
                </div>
                <div class="col-sm-6">
                    <a href="{{ url('admin/products') }}" class="btn btn-secondary float-right">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Products
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">Product Information</h3>
                </div>

                <form class="form" action="{{ url('admin/product/store') }}" method="post" onsubmit="return false;" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">

                            <!-- Product Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter product name" autocomplete="off">
                                </div>
                            </div>

                            <!-- Barcode -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Barcode</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="barcode" name="barcode"
                                            placeholder="Enter manually or auto-generate" autocomplete="off">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary" id="generateBarcodeBtn"
                                                title="Auto-generate barcode">
                                                <i class="fas fa-barcode mr-1"></i> Generate
                                            </button>
                                        </div>
                                    </div>
                                    <small class="text-muted">Leave blank to auto-generate on save, or click Generate for a preview.</small>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Selling Price <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">PKR</span>
                                        </div>
                                        <input type="number" class="form-control" name="price" step="0.01" min="0" placeholder="0.00">
                                    </div>
                                </div>
                            </div>

                            <!-- Cost Price -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Cost Price <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">PKR</span>
                                        </div>
                                        <input type="number" class="form-control" name="cost_price" step="0.01" min="0" placeholder="0.00">
                                    </div>
                                </div>
                            </div>

                            <!-- Stock Quantity -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Initial Stock Quantity <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="stock_quantity" min="0" value="0" placeholder="0">
                                </div>
                            </div>

                            <!-- Low Stock Threshold -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Low Stock Alert Threshold <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="low_stock_threshold" min="0" value="10" placeholder="10">
                                    <small class="text-muted">Alert triggers when stock reaches or falls below this number.</small>
                                </div>
                            </div>

                            <!-- Active Status -->
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" name="is_active" type="checkbox" id="is_active" checked>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Save Product
                        </button>
                        <a href="{{ url('admin/products') }}" class="btn btn-secondary ml-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function () {
    $('#generateBarcodeBtn').on('click', function () {
        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Generating...');

        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'POST',
            url: '{{ url("admin/product/generate-barcode") }}',
            success: function (result) {
                $('#barcode').val(result.barcode);
                btn.prop('disabled', false).html('<i class="fas fa-barcode mr-1"></i> Generate');
            },
            error: function () {
                errorMessage('Failed to generate barcode. Please try again.');
                btn.prop('disabled', false).html('<i class="fas fa-barcode mr-1"></i> Generate');
            }
        });
    });
});
</script>
@endsection
