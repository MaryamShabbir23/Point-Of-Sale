@extends('admin.layout.layout')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Roles</h1>
          </div><!-- /.col -->
         
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Roles</h3>
                @if(getModulePermission(6,'write'))
                <a href="{{ url('admin/roles/add') }}" style="float:right;" class="btn btn-primary">Add New</a>
              @endif
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="datatable" class="table table-bordered table-striped datatable">
                  <thead>
                  <tr>
                    <th>Sr No</th>
                    <th>Title</th>
                    <th>Status</th>
                    @if(getModulePermission(6,'write'))
                    <th>Action</th>
                    @endif
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($roles as $role)
                  <tr id="row-{{ $role->id}}">
                    <td>{{ $role->id }}</td>
                    <td>{{ $role->title }}</td>
                    <td>
                        <div class="form-group">
                          <div class="custom-control custom-switch">
                            <input type="checkbox"  class="custom-control-input" id="{{ $role->id }}" onclick="changeStatus({{ $role->id }},'roles');" {{ $role->is_active ? 'checked':'' }}>
                            <label class="custom-control-label" for="{{ $role->id }}">&nbsp;</label>
                          </div>
                      </div>
                   </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                      @if(getModulePermission(6,'write'))
                        <a href="{{ url('admin/roles/edit/'.$role->id)}}" class="btn btn-info"><i class="fas fa-edit" data-toggle="tooltip" title="Edit"></i></a>
                      
                        <a href="javascript:void(0);" class="btn btn-danger delete" data-module="roles" data-id="{{ $role->id }}"><i class="fas fa-trash" data-toggle="tooltip" title="Delete"></i></a>
                      @endif
                      </div>
                    </td>
                  </tr>
                  @endforeach
                  
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
  <!-- /.content-wrapper -->
@endsection  