@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Settings</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Update Admin Details</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
 <!-- Main content -->
 <section class="content">
      <div class="container">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- general form elements -->
            <div class="card card-default">
              <div class="card-header">
                <h3 class="card-title">Update Admin Details</h3>
              </div>
              
              <!-- form start -->
              <form class="form" action="{{ url('admin/update-admin-details') }}" method="post" onsubmit="return false;" enctype="multipart/form-data">@csrf
                <div class="card-body">
                  <div class="form-group">
                    <label for="admin_email">Email address</label>
                    <input value="{{ Auth::guard('admin')->user()->email }}" class="form-control" id="admin_email" style="background-color: #d0b9b9;" readonly>
                  </div>
                  <div class="form-group">
                    <label for="name">Name</label>
                    <input value="{{ Auth::guard('admin')->user()->name }}" type="text" name="name" class="form-control" id="name" placeholder="Name">
                  </div>

                  <div class="form-group">
                    <label for="name">Mobile</label>
                    <input value="{{ Auth::guard('admin')->user()->mobile }}" type="text" name="mobile" class="form-control" id="name" placeholder="Mobile">
                  </div>

                 
                  
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
            <!-- /.card -->

          
          </div>
          <!--/.col (left) -->
         
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
    @endsection  