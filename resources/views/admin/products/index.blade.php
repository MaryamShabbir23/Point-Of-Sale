@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Inventory Management</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if($lowStockCount > 0)
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <strong>Low Stock Alert:</strong>
                {{ $lowStockCount }} product (@foreach($lowStockItems as $item)
                    <strong>{{ $item->name }}</strong>@if(!$loop->last), @endif
                @endforeach) are running low on stock. Please restock soon to avoid shortages.
                
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Products</h3>
                            @if(getModulePermission(7, 'write'))
                            <a href="{{ url('admin/product/add') }}" style="float:right;" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Add Product
                            </a>
                            @endif
                        </div>
                        <div class="card-body">
                            <table id="datatable" class="table table-bordered table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Product Name</th>
                                        <th>Image</th>
                                        <th>Barcode</th>
                                        <th>Price</th>
                                        <th>Cost Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        @if(getModulePermission(7, 'write'))
                                        <th>Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                    <tr id="row-{{ $product->id }}">
                                        <td>{{ $product->id }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td style="width:60px;">
                                            @if($product->primaryImage)
                                                <img src="{{ asset($product->primaryImage->image_path) }}"
                                                     style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
                                            @else
                                                <div style="width:50px;height:50px;background:#f4f6f9;border-radius:4px;display:flex;align-items:center;justify-content:center;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary" style="font-size:0.85em;letter-spacing:1px;">
                                                {{ $product->barcode }}
                                            </span>
                                        </td>
                                        <td>PKR {{ number_format($product->price, 2) }}</td>
                                        <td>PKR {{ number_format($product->cost_price, 2) }}</td>
                                        <td>
                                            @if($product->isLowStock())
                                                <span class="badge badge-danger">
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>{{ $product->stock_quantity }}
                                                </span>
                                            @else
                                                <span class="badge badge-success">{{ $product->stock_quantity }}</span>
                                            @endif
                                            <small class="text-muted ml-1">/ {{ $product->low_stock_threshold }} min</small>
                                        </td>
                                        <td>
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="status-{{ $product->id }}"
                                                    onclick="changeStatus({{ $product->id }}, 'product');"
                                                    {{ $product->is_active ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="status-{{ $product->id }}">&nbsp;</label>
                                            </div>
                                        </td>
                                        @if(getModulePermission(7, 'write'))
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ url('admin/product/edit/' . $product->id) }}" class="btn btn-info" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="javascript:void(0);" class="btn btn-danger delete"
                                                    data-module="product" data-id="{{ $product->id }}" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
