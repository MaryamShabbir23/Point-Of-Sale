@extends('admin.layout.layout')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Users</h1>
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
                <h3 class="card-title">Users</h3>
                @if(getModulePermission(5,'write'))
                <a href="{{ url('admin/user/add') }}" style="float:right;"class="btn btn-primary" data-toggle="tooltip" title="Add">Add User</a>
              @endif
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="datatable" class="table table-bordered table-striped datatable">
                  <thead>
                  <tr>
                    <th>Id</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>   
                    <th>Phone No</th>  
                    <th>Status</th>
                    @if(getModulePermission(5,'write'))
                    <th>Action</th>
                    @endif
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($users as $user)
                  <tr id="row-{{ $user->id }}">
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->firstname }}</td>
                    <td>{{ $user->lastname }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone_no }}</td>
                    <td>
                        <div class="form-group">
                          <div class="custom-control custom-switch">
                            <input type="checkbox"  class="custom-control-input" id="{{ $user->id }}" onclick="changeStatus({{ $user->id }},'user');" {{ $user->is_active ? 'checked':'' }}>
                            <label class="custom-control-label" for="{{ $user->id }}">&nbsp;</label>
                          </div>
                      </div>
                   </td>
                    <td>
                      <div class="btn-group btn-group-sm">
                      @if(getModulePermission(5,'write'))
                        <a href="{{ url('admin/user/edit/'.$user->id)}}" class="btn btn-info" data-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                        <a href="javascript:void(0);" class="btn btn-danger delete" data-module="user" data-id="{{ $user->id }}" data-toggle="tooltip" title="Delete"><i class="fas fa-trash"></i></a>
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