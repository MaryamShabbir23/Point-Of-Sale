@extends('admin.layout.layout')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Permissions</h1>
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
                            <h3 class="card-title">Permissions</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="datatable" class="table table-bordered table-striped datatable">
                                <thead>
                                    <tr>
                                        <th>Sr No</th>
                                        <th>Module</th>
                                        <th>Permissions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $counter = 1;
                                    @endphp
                                    @foreach ($modules as $sectionId => $sectionName)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>{{ $sectionName }}</td>
                                        <td>
                                            <!-- Display your permissions dropdown or options here -->
                                            <!-- For example, using a select dropdown -->
                                            <select class="form-control permissions-select" data-section-id="{{ $sectionId }}" style="width: 100%;">
                                                @foreach ($permissionsType as $key => $value)
                                                <option value="{{ $key }}" <?php  echo (isset($adminPermissions[$sectionId]) && $adminPermissions[$sectionId] == $key ? 'selected' : ''); ?>>{{ $value }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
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
<script>
    let admin_id = '{{ $admin->id }}'
</script>
@endsection