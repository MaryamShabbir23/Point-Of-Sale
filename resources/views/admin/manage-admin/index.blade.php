@extends('admin.layout.layout')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Admins</h1>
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
                <h3 class="card-title">Admins</h3>
                @if(getModulePermission(2,'write'))
                <a href="{{ url('admin/manage-admin/add') }}" style="float:right;" class="btn btn-primary">Add New</a>
              @endif
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="datatable" class="table table-bordered table-striped datatable">
                  <thead>
                  <tr>
                    <th>Sr No</th>
                    <th>Name</th>
                    <th>Email</th>
                    @if(getModulePermission(2,'write'))
                    <th>Action</th>
                    @endif
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($admins as $admin)
                  <tr id="row-{{ $admin->id}}">
                    <td>{{ $admin->id }}</td>
                    <td>{{ $admin->name }}</td>
                    <td>{{ $admin->email }}</td>
                    <td>
                      <div class="btn-group btn-group-sm">
                      @if(getModulePermission(2,'write'))
                        <a href="{{ url('admin/manage-admin/edit/'.$admin->id)}}" class="btn btn-info"><i class="fas fa-edit" data-toggle="tooltip" title="Edit"></i></a>
                        @if(!$admin->is_super_admin)
                        <a href="javascript:void(0);" class="btn btn-danger delete" data-module="manage-admin" data-id="{{ $admin->id }}"><i class="fas fa-trash" data-toggle="tooltip" title="Delete"></i></a>
                        <a href="{{ url('admin/permissions/'.$admin->id)}}" class="btn btn-secondary"><i class="fas fa-check-double" data-toggle="tooltip" title="Permission"></i></a>
                        @endif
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