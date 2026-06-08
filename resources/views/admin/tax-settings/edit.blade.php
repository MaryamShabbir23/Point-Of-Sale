@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Edit Tax Rate</h1></div>
                <div class="col-sm-6 text-right">
                    <a href="{{ url('admin/tax-settings') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="card card-default">
                <div class="card-header"><h3 class="card-title">{{ $tax->name }}</h3></div>
                <form class="form" action="{{ url('admin/tax-settings/update') }}" method="post" onsubmit="return false;">
                    @csrf
                    <input type="hidden" name="id" value="{{ $tax->id }}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tax Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" value="{{ $tax->name }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Rate (%) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="rate"
                                               value="{{ $tax->rate }}" min="0" max="100" step="0.01">
                                        <div class="input-group-append">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_inclusive"
                                               name="is_inclusive" {{ $tax->is_inclusive ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_inclusive">
                                            Tax Inclusive <small class="text-muted">(included in price)</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_default"
                                               name="is_default" {{ $tax->is_default ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_default">
                                            Set as Default <small class="text-muted">(used at POS)</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_active"
                                               name="is_active" {{ $tax->is_active ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Update
                        </button>
                        <a href="{{ url('admin/tax-settings') }}" class="btn btn-secondary ml-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
