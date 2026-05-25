@extends('admin.layout.layout')

@section('content')

{{-- ============================================================ --}}
{{-- License Management Page                                       --}}
{{-- ============================================================ --}}

<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">License Management</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item active">License</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<section class="content">
<div class="container-fluid">

  {{-- Alert messages --}}
  @if(session('success_message'))
    <div class="alert alert-success alert-dismissible">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <i class="fas fa-check-circle"></i> {{ session('success_message') }}
    </div>
  @endif
  @if(session('error_message'))
    <div class="alert alert-danger alert-dismissible">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <i class="fas fa-exclamation-circle"></i> {{ session('error_message') }}
    </div>
  @endif

  {{-- Exported token (shown once) --}}
  @if(session('export_token'))
    <div class="alert alert-warning alert-dismissible">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong><i class="fas fa-key"></i> Raw Token (copy now – will not be shown again):</strong><br>
      <code class="d-block mt-2 p-2" style="background:#222;color:#2ecc71;font-size:13px;word-break:break-all;">
        {{ session('export_token') }}
      </code>
    </div>
  @endif

  {{-- Newly generated token (shown once after regenerate) --}}
  @if(session('new_token'))
    <div class="alert alert-success alert-dismissible">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong><i class="fas fa-key"></i> New Raw Token (copy now – will not be shown again):</strong><br>
      <code class="d-block mt-2 p-2" style="background:#222;color:#2ecc71;font-size:13px;word-break:break-all;">
        {{ session('new_token') }}
      </code>
      <small class="text-muted">Expires: {{ session('new_expires') }}</small>
    </div>
  @endif

  <div class="row">

    {{-- =================== LICENSE STATUS CARD =================== --}}
    <div class="col-md-5">
      <div class="card card-{{ $validation['valid'] ? 'success' : 'danger' }} card-outline">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-shield-alt mr-1"></i> License Status
          </h3>
        </div>
        <div class="card-body">
          @if($validation['valid'] && $info)
            <dl class="row mb-0">
              <dt class="col-sm-5">Status</dt>
              <dd class="col-sm-7">
                <span class="badge badge-success"><i class="fas fa-check"></i> Active</span>
              </dd>
              <dt class="col-sm-5">Installed</dt>
              <dd class="col-sm-7">{{ \Carbon\Carbon::parse($info['installed_at'])->format('Y-m-d H:i') }}</dd>
              <dt class="col-sm-5">Expires</dt>
              <dd class="col-sm-7">{{ \Carbon\Carbon::parse($info['expires_at'])->format('Y-m-d H:i') }}</dd>
              <dt class="col-sm-5">Days Left</dt>
              <dd class="col-sm-7">
                @php $daysLeft = (int) now()->diffInDays(\Carbon\Carbon::parse($info['expires_at']), false); @endphp
                @if($daysLeft <= 30)
                  <span class="badge badge-warning">{{ $daysLeft }} day(s)</span>
                @else
                  <span class="text-success font-weight-bold">{{ $daysLeft }} day(s)</span>
                @endif
              </dd>
            </dl>
          @else
            <div class="text-danger">
              <i class="fas fa-times-circle fa-2x mb-2"></i><br>
              <strong>License Invalid</strong><br>
              <small>{{ $validation['message'] ?? 'Unknown error' }}</small><br>
              <code class="d-inline-block mt-1" style="font-size:11px;">{{ $validation['error'] ?? '' }}</code>
            </div>
          @endif
        </div>
        @if($validation['valid'])
        <div class="card-footer">
          {{-- Export token for migration --}}
          <form method="POST" action="{{ url('admin/license/export-token') }}"
                onsubmit="return confirm('This will display the raw token. Continue?')">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary">
              <i class="fas fa-file-export"></i> Export Token (for migration)
            </button>
          </form>
        </div>
        @endif
      </div>
    </div>

    {{-- =================== ACTIVATE CARD =================== --}}
    <div class="col-md-7">
      <div class="card card-warning card-outline">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-key mr-1"></i> Manual Activation</h3>
        </div>
        <div class="card-body">
          <p class="text-muted small mb-3">
            Use this when migrating from another machine. Paste the raw token from the old machine.
          </p>
          <form method="POST" action="{{ url('admin/license/activate') }}">
            @csrf
            @if($errors->has('token'))
              <div class="text-danger small mb-2">{{ $errors->first('token') }}</div>
            @endif
            <div class="form-group">
              <label>License Token <span class="text-danger">*</span></label>
              <input type="text"
                     name="token"
                     class="form-control font-monospace @error('token') is-invalid @enderror"
                     placeholder="64-character hex token"
                     maxlength="64"
                     pattern="[0-9a-f]{64}"
                     autocomplete="off"
                     value="{{ old('token') }}"
                     required>
              <small class="text-muted">Must be exactly 64 lowercase hexadecimal characters.</small>
            </div>
            <div class="form-group">
              <label>Validity Period (days)</label>
              <input type="number" name="validity_days" class="form-control"
                     value="{{ old('validity_days', 365) }}" min="1" max="3650">
            </div>
            <button type="submit" class="btn btn-warning">
              <i class="fas fa-bolt"></i> Activate License
            </button>
          </form>
        </div>
      </div>
    </div>

  </div>{{-- /row --}}

  {{-- =================== REGENERATE CARD =================== --}}
  <div class="row">
    <div class="col-md-12">
      <div class="card card-danger card-outline">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-redo mr-1"></i> Regenerate License</h3>
        </div>
        <div class="card-body">
          <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Danger Zone:</strong> Regenerating the license creates a completely new token,
            invalidating any previous tokens. Use only for a clean new installation.
          </div>
          <form method="POST" action="{{ url('admin/license/regenerate') }}"
                onsubmit="return confirm('This will permanently invalidate the current license. Are you sure?')">
            @csrf
            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <label>Validity Period (days)</label>
                  <input type="number" name="validity_days" class="form-control"
                         value="365" min="1" max="3650">
                </div>
              </div>
              <div class="col-md-5 d-flex align-items-center">
                <div class="form-check mt-2">
                  <input type="checkbox" name="confirm" value="1"
                         class="form-check-input" id="confirmRegen" required>
                  <label class="form-check-label" for="confirmRegen">
                    I understand this will invalidate the current license
                  </label>
                </div>
              </div>
              <div class="col-md-4 d-flex align-items-center">
                <button type="submit" class="btn btn-danger mt-2">
                  <i class="fas fa-sync-alt"></i> Regenerate License
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- =================== HELP CARD =================== --}}
  <div class="row">
    <div class="col-md-12">
      <div class="card card-info card-outline">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> How It Works</h3>
          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
              <i class="fas fa-minus"></i>
            </button>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4">
              <h6><i class="fas fa-lock text-primary"></i> Encryption</h6>
              <p class="text-muted small">
                The license file is AES-256-CBC encrypted using Laravel's Crypt façade
                (tied to your <code>APP_KEY</code>). The file is unreadable without the
                application key.
              </p>
            </div>
            <div class="col-md-4">
              <h6><i class="fas fa-fingerprint text-warning"></i> Token Binding</h6>
              <p class="text-muted small">
                The database stores a SHA-256 hash of the token — never the raw token.
                If someone copies the license file to another machine, the DB hash on that
                machine won't match, blocking access immediately.
              </p>
            </div>
            <div class="col-md-4">
              <h6><i class="fas fa-check-double text-success"></i> Tamper Detection</h6>
              <p class="text-muted small">
                An HMAC-SHA256 checksum inside the file covers all fields. Any manual
                modification (even after decryption) invalidates the checksum and blocks
                access with "license tampered" error.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>{{-- /container-fluid --}}
</section>

@endsection
