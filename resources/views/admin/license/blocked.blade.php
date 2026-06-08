<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>License Error – POS System</title>
  <link rel="stylesheet" href="{{ url('admin/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ url('admin/plugins/fontawesome-free/css/all.min.css') }}">
  <style>
    body { background: #1a1a2e; color: #eee; font-family: 'Source Sans Pro', sans-serif; }
    .license-card {
      max-width: 600px;
      margin: 80px auto;
      background: #16213e;
      border: 1px solid #e74c3c;
      border-radius: 8px;
      padding: 40px;
      text-align: center;
      box-shadow: 0 0 30px rgba(231,76,60,.4);
    }
    .license-card .icon { font-size: 60px; color: #e74c3c; margin-bottom: 20px; }
    .license-card h1 { font-size: 24px; color: #e74c3c; margin-bottom: 10px; }
    .license-card p  { color: #bbb; line-height: 1.7; }
    .error-code {
      display: inline-block;
      background: #0f3460;
      color: #e94560;
      padding: 4px 12px;
      border-radius: 4px;
      font-family: monospace;
      font-size: 13px;
      margin-top: 12px;
    }
    .action-box {
      margin-top: 30px;
      background: #0f3460;
      border-radius: 6px;
      padding: 20px;
      text-align: left;
    }
    .action-box h4 { color: #e2b96f; margin-bottom: 12px; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
    .action-box code {
      display: block;
      background: #1a1a2e;
      color: #58d68d;
      padding: 8px 12px;
      border-radius: 4px;
      font-size: 13px;
      margin-bottom: 6px;
    }
    a.btn-license {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 28px;
      background: #e74c3c;
      color: #fff;
      border-radius: 5px;
      text-decoration: none;
      font-weight: 600;
    }
    a.btn-license:hover { background: #c0392b; color:#fff; }
  </style>
</head>
<body>
<div class="license-card">
  <div class="icon"><i class="fas fa-shield-alt"></i></div>

  <h1>
    @if($errorCode === 'license_mismatch')
      Unauthorized Installation Detected
    @elseif($errorCode === 'license_expired')
      License Expired
    @elseif($errorCode === 'license_missing')
      License File Not Found
    @else
      License Validation Failed
    @endif
  </h1>

  <p>{{ $message }}</p>
  <span class="error-code">Error: {{ $errorCode }}</span>

  <div class="action-box">
    <h4><i class="fas fa-terminal"></i> &nbsp;How to fix</h4>

    @if($errorCode === 'license_missing')
      <p style="color:#bbb; font-size:13px;">Run this command on the server to generate a new license:</p>
      <code>php artisan license:generate</code>
    @elseif($errorCode === 'license_mismatch')
      <p style="color:#bbb; font-size:13px;">The license file does not belong to this installation. Options:</p>
      <code>php artisan license:activate --token=&lt;your_token&gt;</code>
      <p style="color:#999; font-size:12px; margin-top:4px;">Or visit the License Management page if you can still log in.</p>
    @elseif($errorCode === 'license_expired')
      <p style="color:#bbb; font-size:13px;">Contact your system administrator to renew the license.</p>
      <code>php artisan license:generate --days=365</code>
    @elseif($errorCode === 'license_corrupted' || $errorCode === 'license_tampered')
      <p style="color:#bbb; font-size:13px;">The license file is damaged. Regenerate it:</p>
      <code>php artisan license:generate --force</code>
    @else
      <code>php artisan license:info</code>
    @endif
  </div>

  <a class="btn-license" href="{{ url('admin/license') }}" style="background:#2ecc71; margin-right:10px;">
    <i class="fas fa-shield-alt"></i> &nbsp;Manage License
  </a>
  <a class="btn-license" href="{{ url('admin/login') }}" style="background:#e74c3c;">
    <i class="fas fa-sign-in-alt"></i> &nbsp;Back to Login
  </a>
</div>
</body>
</html>
