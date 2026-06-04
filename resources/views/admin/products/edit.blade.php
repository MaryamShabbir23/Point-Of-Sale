@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Product</h1>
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

            <div class="alert alert-warning" id="low-stock-alert" style="{{ $product->isLowStock() ? '' : 'display:none;' }}">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <strong>Low Stock:</strong> This product only has <strong id="alert-stock-qty">{{ $product->stock_quantity }}</strong> units left
                (threshold: <span id="alert-threshold">{{ $product->low_stock_threshold }}</span>).
            </div>

            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">Product Information</h3>
                </div>

                <form class="form" action="{{ url('admin/product/update') }}" method="post" onsubmit="return false;" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product->id }}">

                    <div class="card-body">
                        <div class="row">

                            <!-- Product Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" value="{{ $product->name }}" placeholder="Enter product name">
                                </div>
                            </div>

                            <!-- Barcode -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Barcode</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="barcode" name="barcode"
                                            value="{{ $product->barcode }}" placeholder="Enter manually or auto-generate">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary" id="generateBarcodeBtn"
                                                title="Auto-generate new barcode">
                                                <i class="fas fa-barcode mr-1"></i> Generate New
                                            </button>
                                        </div>
                                    </div>
                                    <small class="text-muted">Leave blank to keep the current barcode.</small>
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
                                        <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="{{ $product->price }}">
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
                                        <input type="number" class="form-control" id="cost_price" name="cost_price" step="0.01" min="0" value="{{ $product->cost_price }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Stock Quantity -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Stock Quantity <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0" value="{{ $product->stock_quantity }}">
                                    <small class="text-muted">This updates automatically after each sale.</small>
                                </div>
                            </div>

                            <!-- Low Stock Threshold -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Low Stock Alert Threshold <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="low_stock_threshold" name="low_stock_threshold" min="0" value="{{ $product->low_stock_threshold }}">
                                    <small class="text-muted">Alert triggers when stock reaches or falls below this number.</small>
                                </div>
                            </div>

                            <!-- Profit Margin (live) -->
                            <div class="col-md-12">
                                <div class="callout" id="margin-callout">
                                    <h6>Profit Margin</h6>
                                    <p class="mb-0">
                                        Margin: <strong id="margin-amount"></strong>
                                        &nbsp;<span id="margin-percent" class="text-muted"></span>
                                    </p>
                                </div>
                            </div>

                            <!-- Existing Images -->
                            @if($product->images->count())
                            <div class="col-md-12 mb-2">
                                <label>Current Images</label>
                                <div class="row" id="existing-images-grid">
                                    @foreach($product->images as $img)
                                    <div class="col-4 col-md-2 mb-2 text-center" id="img-wrap-{{ $img->id }}">
                                        <div style="position:relative;">
                                            <img src="{{ asset($img->image_path) }}"
                                                 class="img-thumbnail"
                                                 style="height:90px;width:100%;object-fit:cover;">
                                            @if($img->is_primary)
                                            <span class="badge badge-primary"
                                                  style="position:absolute;top:4px;left:4px;font-size:0.65em;">Primary</span>
                                            @endif
                                            <button type="button"
                                                    class="btn btn-danger btn-xs delete-img-btn"
                                                    data-id="{{ $img->id }}"
                                                    style="position:absolute;top:4px;right:4px;padding:1px 5px;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <!-- Add More Images -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{{ $product->images->count() ? 'Add More Images' : 'Product Images' }} <small class="text-muted">(Optional — you can select multiple)</small></label>
                                    <div class="custom-file mb-2">
                                        <input type="file" class="custom-file-input" id="images" name="images[]"
                                               multiple accept="image/jpeg,image/png,image/webp,image/gif">
                                        <label class="custom-file-label" for="images">Choose images…</label>
                                    </div>
                                    <div id="image-preview-grid" class="row mt-2"></div>
                                </div>
                            </div>

                            <!-- Active Status -->
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" name="is_active" type="checkbox" id="is_active"
                                        {{ $product->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Update Product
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

    function updateMargin() {
        var price     = parseFloat($('#price').val()) || 0;
        var costPrice = parseFloat($('#cost_price').val()) || 0;
        var margin    = price - costPrice;

        $('#margin-amount').text('PKR ' + margin.toFixed(2));

        if (costPrice > 0) {
            var pct = ((margin / costPrice) * 100).toFixed(1);
            $('#margin-percent').text('(' + pct + '%)');
        } else {
            $('#margin-percent').text('');
        }

        if (margin >= 0) {
            $('#margin-callout').removeClass('callout-danger').addClass('callout-info');
        } else {
            $('#margin-callout').removeClass('callout-info').addClass('callout-danger');
        }
    }

    function checkLowStock() {
        var qty       = parseInt($('#stock_quantity').val()) || 0;
        var threshold = parseInt($('#low_stock_threshold').val()) || 0;

        if (qty <= threshold) {
            $('#alert-stock-qty').text(qty);
            $('#alert-threshold').text(threshold);
            $('#low-stock-alert').slideDown(200);
        } else {
            $('#low-stock-alert').slideUp(200);
        }
    }

    // Run on load and on every keystroke/change
    updateMargin();
    checkLowStock();
    $('#price, #cost_price').on('input change', updateMargin);
    $('#stock_quantity, #low_stock_threshold').on('input change', checkLowStock);

    $('#generateBarcodeBtn').on('click', function () {
        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Generating...');
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'POST',
            url: '{{ url("admin/product/generate-barcode") }}',
            success: function (result) {
                $('#barcode').val(result.barcode);
                btn.prop('disabled', false).html('<i class="fas fa-barcode mr-1"></i> Generate New');
            },
            error: function () {
                toastr.error('Failed to generate barcode.');
                btn.prop('disabled', false).html('<i class="fas fa-barcode mr-1"></i> Generate New');
            }
        });
    });

    // New image preview
    $('#images').on('change', function () {
        var label = $(this).next('.custom-file-label');
        var files = this.files;
        label.text(files.length > 1 ? files.length + ' images selected' : (files[0] ? files[0].name : 'Choose images…'));
        var grid = $('#image-preview-grid').empty();
        $.each(files, function (i, file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                grid.append(
                    '<div class="col-4 col-md-2 mb-2">' +
                    '<img src="' + e.target.result + '" class="img-thumbnail" style="height:90px;width:100%;object-fit:cover;">' +
                    '</div>'
                );
            };
            reader.readAsDataURL(file);
        });
    });

    // Delete existing image
    $(document).on('click', '.delete-img-btn', function () {
        var btn = $(this);
        var id  = btn.data('id');
        if (!confirm('Remove this image?')) return;
        btn.prop('disabled', true);
        $.ajax({
            url: base_url + '/admin/product/delete-image',
            type: 'POST',
            data: { id: id, _token: $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                toastr.success(res.message);
                $('#img-wrap-' + id).fadeOut(300, function () { $(this).remove(); });
            },
            error: function (xhr) {
                toastr.error(xhr.responseJSON ? xhr.responseJSON.message : 'Failed to delete image.');
                btn.prop('disabled', false);
            }
        });
    });

});
</script>
@endsection
