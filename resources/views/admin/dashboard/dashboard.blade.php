@extends('admin.layout.layout')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('admin/dashboard')}}">Home</a></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-wallet"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Revenue</span>
                <span class="info-box-number">PKR {{ number_format($totalRevenue, 2) }}</span>
              </div>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-cash-register"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Sales</span>
                <span class="info-box-number">{{ $totalSales }}</span>
              </div>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-sun"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Today's Revenue</span>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                <span class="info-box-number">PKR {{ number_format($todayRevenue, 2) }}</span>
                <span class="info-box-text">{{ $todaySales }} sale{{ $todaySales != 1 ? 's' : '' }} today</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-boxes"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Total Products</span>
                <span class="info-box-number">{{ $totalProducts }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Low stock + quick link -->
        <div class="row mb-3">
          <div class="col-12 col-sm-6 col-md-3">
            <a href="{{ url('admin/products') }}" style="text-decoration:none;">
              <div class="info-box mb-0 {{ $lowStockProducts->count() > 0 ? 'bg-danger' : 'bg-success' }}">
                <span class="info-box-icon elevation-1"><i class="fas fa-exclamation-triangle"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Low Stock Items</span>
                  <span class="info-box-number">{{ $lowStockProducts->count() }}</span>
                </div>
              </div>
            </a>
          </div>
        </div>

        <!-- Low Stock Alert Table -->
        @if($lowStockProducts->count() > 0)
        <div class="row">
          <div class="col-12">
            <div class="card card-warning">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Low Stock Alert</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body p-0">
                <table class="table table-striped table-sm mb-0">
                  <thead>
                    <tr>
                      <th>Product</th>
                      <th>Barcode</th>
                      <th>Stock</th>
                      <th>Threshold</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($lowStockProducts as $p)
                    <tr>
                      <td>{{ $p->name }}</td>
                      <td><code>{{ $p->barcode }}</code></td>
                      <td><span class="badge badge-danger">{{ $p->stock_quantity }}</span></td>
                      <td>{{ $p->low_stock_threshold }}</td>
                      <td>
                        <a href="{{ url('admin/product/edit/' . $p->id) }}" class="btn btn-xs btn-info">
                          <i class="fas fa-edit"></i> Update Stock
                        </a>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        @endif

        <!-- Sales Chart + Recent Sales -->
        <div class="row">

          <!-- 7-day Chart -->
          <div class="col-md-7">
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Sales – Last 7 Days</h3>
              </div>
              <div class="card-body">
                <canvas id="weeklySalesChart" height="120"></canvas>
              </div>
            </div>
          </div>

          <!-- Today's snapshot -->
          <div class="col-md-5">
            <div class="card card-success card-outline">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Today's Snapshot</h3>
              </div>
              <div class="card-body p-0">
                <table class="table table-sm table-borderless mb-0">
                  <tr class="border-bottom">
                    <td class="text-muted pl-3">Transactions</td>
                    <td class="text-right pr-3 font-weight-bold">{{ $todaySales }}</td>
                  </tr>
                  <tr class="border-bottom">
                    <td class="text-muted pl-3">Revenue</td>
                    <td class="text-right pr-3 font-weight-bold text-success">PKR {{ number_format($todayRevenue, 2) }}</td>
                  </tr>
                  <tr class="border-bottom">
                    <td class="text-muted pl-3">All-time Sales</td>
                    <td class="text-right pr-3 font-weight-bold">{{ $totalSales }}</td>
                  </tr>
                  <tr>
                    <td class="text-muted pl-3">All-time Revenue</td>
                    <td class="text-right pr-3 font-weight-bold text-primary">PKR {{ number_format($totalRevenue, 2) }}</td>
                  </tr>
                </table>
              </div>
            </div>
          </div>

        </div>

        <!-- Recent Sales Table -->
        <div class="row">
          <div class="col-12">
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-receipt mr-1"></i> Recent Sales</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body p-0">
                @if($recentSales->count() > 0)
                <table class="table table-hover table-sm mb-0">
                  <thead class="thead-light">
                    <tr>
                      <th>Invoice</th>
                      <th>Cashier</th>
                      <th>Items</th>
                      <th>Payment</th>
                      <th class="text-right">Total</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($recentSales as $sale)
                    <tr>
                      <td><code>INV-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</code></td>
                      <td>{{ $sale->cashier->name ?? '—' }}</td>
                      <td><span class="badge badge-secondary">{{ $sale->items_count }}</span></td>
                      <td>
                        @if($sale->payment_method === 'cash')
                          <span class="badge badge-success">Cash</span>
                        @else
                          <span class="badge badge-info">Card</span>
                        @endif
                      </td>
                      <td class="text-right font-weight-bold">PKR {{ number_format($sale->total, 2) }}</td>
                      <td class="text-muted">{{ $sale->created_at->format('d M y, h:i A') }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
                @else
                  <p class="text-muted text-center py-3 mb-0">No sales recorded yet.</p>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- Chart.js script -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
        <script>
        (function () {
            var labels   = @json($weeklySales->pluck('label'));
            var revenues = @json($weeklySales->pluck('revenue'));
            var counts   = @json($weeklySales->pluck('count'));

            var ctx = document.getElementById('weeklySalesChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Revenue (PKR)',
                            data: revenues,
                            backgroundColor: 'rgba(60,141,188,0.7)',
                            borderColor: 'rgba(60,141,188,1)',
                            borderWidth: 1,
                            yAxisID: 'yRevenue',
                        },
                        {
                            label: 'Transactions',
                            data: counts,
                            type: 'line',
                            borderColor: 'rgba(40,167,69,1)',
                            backgroundColor: 'rgba(40,167,69,0.1)',
                            borderWidth: 2,
                            pointRadius: 4,
                            yAxisID: 'yCount',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { position: 'top' } },
                    scales: {
                        yRevenue: { type: 'linear', position: 'left',  beginAtZero: true, title: { display: true, text: 'PKR' } },
                        yCount:   { type: 'linear', position: 'right', beginAtZero: true, title: { display: true, text: 'Txns' }, grid: { drawOnChartArea: false } }
                    }
                }
            });
        })();
        </script>

      </div><!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>
  <!-- /.content-wrapper -->
@endsection  