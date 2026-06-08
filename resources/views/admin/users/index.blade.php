@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Users</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Users</h3>
                @if(getModulePermission(5,'write'))
                <a href="{{ url('admin/user/add') }}" style="float:right;" class="btn btn-primary">Add User</a>
                @endif
              </div>
              <div class="card-body">
                <table id="datatable" class="table table-bordered table-striped datatable">
                  <thead>
                  <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Verified</th>
                    @if(getModulePermission(5,'write'))
                    <th>Action</th>
                    @endif
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($users as $user)
                  <tr id="row-{{ $user->id }}">
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->email_verified_at ? 'badge-success' : 'badge-secondary' }}">
                            {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                        </span>
                    </td>
                    @if(getModulePermission(5,'write'))
                    <td>
                      <div class="btn-group btn-group-sm">
                        <a href="{{ url('admin/user/edit/'.$user->id) }}" class="btn btn-info" title="Edit"><i class="fas fa-edit"></i></a>
                        <a href="javascript:void(0);" class="btn btn-danger delete" data-module="user" data-id="{{ $user->id }}" title="Delete"><i class="fas fa-trash"></i></a>
                      </div>
                    </td>
                    @endif
                  </tr>
                  @endforeach
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
@endsection
