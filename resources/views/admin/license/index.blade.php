@extends('admin.layout.layout')
@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-shield-alt mr-2"></i>License Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">License</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Flash messages --}}
            @if(session('success_message'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-check-circle mr-1"></i> {!! session('success_message') !!}
            </div>
            @endif
            @if(session('error_message'))
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error_message') }}
            </div>
            @endif

            {{-- Exported installation token --}}
            @if(session('export_token'))
            <div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong><i class="fas fa-key mr-1"></i> Raw Token — copy now, will not be shown again:</strong>
                <div class="input-group mt-2">
                    <input type="text" id="exportTokenInput" class="form-control font-monospace"
                           value="{{ session('export_token') }}" readonly style="font-size:13px;">
                    <div class="input-group-append">
                        <button class="btn btn-warning" onclick="copyText('exportTokenInput')">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                </div>
            </div>
            @endif

            @if(session('new_token'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong><i class="fas fa-key mr-1"></i> New Raw Token — copy now, will not be shown again:</strong>
                <div class="input-group mt-2">
                    <input type="text" id="newTokenInput" class="form-control font-monospace"
                           value="{{ session('new_token') }}" readonly style="font-size:13px;">
                    <div class="input-group-append">
                        <button class="btn btn-success" onclick="copyText('newTokenInput')">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                </div>
                <small class="text-muted d-block mt-1">Expires: {{ session('new_expires') }}</small>
            </div>
            @endif

            {{-- ═══════════════════════════════════════════════════════════
                 FIRST-TIME SETUP — shown only when no license exists
            ════════════════════════════════════════════════════════════ --}}
            @if(!$validation['valid'])
            @php
                $errCode = $validation['error'] ?? '';
                $errLabels = [
                    'license_missing'   => ['title' => 'Generate Your First License',   'color' => 'primary',  'icon' => 'fa-magic'],
                    'license_mismatch'  => ['title' => 'License Mismatch — Regenerate', 'color' => 'warning',  'icon' => 'fa-exclamation-triangle'],
                    'license_expired'   => ['title' => 'License Expired — Regenerate',  'color' => 'warning',  'icon' => 'fa-clock'],
                    'license_corrupted' => ['title' => 'License Corrupted — Recreate',  'color' => 'danger',   'icon' => 'fa-times-circle'],
                    'license_tampered'  => ['title' => 'License Tampered — Recreate',   'color' => 'danger',   'icon' => 'fa-shield-alt'],
                    'license_inactive'  => ['title' => 'License Inactive — Regenerate', 'color' => 'secondary','icon' => 'fa-ban'],
                ];
                $label = $errLabels[$errCode] ?? ['title' => 'Fix License', 'color' => 'primary', 'icon' => 'fa-key'];
            @endphp
            <div class="card card-{{ $label['color'] }} card-outline mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas {{ $label['icon'] }} mr-1"></i> {{ $label['title'] }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-{{ $label['color'] === 'primary' ? 'info' : $label['color'] }} mb-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>{{ $validation['message'] ?? 'License is invalid.' }}</strong>
                        @if($errCode === 'license_mismatch')
                            <br><small>This happens when the database was restored or moved. Generating a new license will fix it.</small>
                        @elseif($errCode === 'license_missing')
                            <br><small>No license exists yet. Generate one now — the raw token will be shown once. Save it securely.</small>
                        @endif
                    </div>
                    <form method="POST" action="{{ url('admin/license/regenerate') }}">
                        @csrf
                        <input type="hidden" name="confirm" value="1">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Validity (days)</label>
                                    <input type="number" name="validity_days" class="form-control" value="365" min="1" max="3650">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-{{ $label['color'] === 'secondary' ? 'secondary' : 'primary' }} btn-lg">
                                        <i class="fas fa-key mr-1"></i> Generate License Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            {{-- ═══════════════════════════════════════════════════════════
                 SECTION 1 — INSTALLATION LICENSE
            ════════════════════════════════════════════════════════════ --}}
            <h5 class="mb-3"><i class="fas fa-server mr-1 text-secondary"></i> Installation License</h5>

            <div class="row">

                {{-- LICENSE STATUS --}}
                <div class="col-md-5">
                    <div class="card card-{{ $validation['valid'] ? 'success' : 'danger' }} card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-shield-alt mr-1"></i> License Status</h3>
                        </div>
                        <div class="card-body">
                            @if($validation['valid'] && $info)
                                <dl class="row mb-0">
                                    <dt class="col-sm-5">Status</dt>
                                    <dd class="col-sm-7">
                                        <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Active</span>
                                    </dd>
                                    <dt class="col-sm-5">Installed</dt>
                                    <dd class="col-sm-7">{{ \Carbon\Carbon::parse($info['installed_at'])->format('d M Y H:i') }}</dd>
                                    <dt class="col-sm-5">Expires</dt>
                                    <dd class="col-sm-7">{{ \Carbon\Carbon::parse($info['expires_at'])->format('d M Y H:i') }}</dd>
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
                            <form method="POST" action="{{ url('admin/license/export-token') }}"
                                  onsubmit="return confirm('This will display the raw token once. Continue?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-file-export mr-1"></i> Export Token (for migration)
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- MANUAL ACTIVATION --}}
                <div class="col-md-7">
                    <div class="card card-warning card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-key mr-1"></i> Manual Activation</h3>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small mb-3">
                                Use this when migrating from another machine. Paste the raw token exported from the old machine.
                            </p>
                            <form method="POST" action="{{ url('admin/license/activate') }}">
                                @csrf
                                @error('token')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                                <div class="form-group">
                                    <label>License Token <span class="text-danger">*</span></label>
                                    <input type="text" name="token"
                                           class="form-control @error('token') is-invalid @enderror"
                                           style="font-family:monospace;"
                                           placeholder="64-character hex token"
                                           maxlength="64" pattern="[0-9a-f]{64}"
                                           autocomplete="off" value="{{ old('token') }}" required>
                                    <small class="text-muted">Exactly 64 lowercase hexadecimal characters.</small>
                                </div>
                                <div class="form-group">
                                    <label>Validity (days)</label>
                                    <input type="number" name="validity_days" class="form-control"
                                           value="{{ old('validity_days', 365) }}" min="1" max="3650">
                                </div>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-bolt mr-1"></i> Activate License
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>{{-- /row --}}

            {{-- REGENERATE — always available, collapsed by default --}}
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-danger card-outline collapsed-card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-redo mr-1"></i> Regenerate Installation License</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-danger mb-3">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                <strong>Danger Zone:</strong> Regenerating creates a completely new token and
                                invalidates any previous tokens. Use only for a clean new installation.
                            </div>
                            <form method="POST" action="{{ url('admin/license/regenerate') }}"
                                  onsubmit="return confirm('This will permanently invalidate the current license. Are you sure?')">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Validity (days)</label>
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
                                            <i class="fas fa-sync-alt mr-1"></i> Regenerate License
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════
                 SECTION 2 — PER-STORE LICENSE KEYS
            ════════════════════════════════════════════════════════════ --}}
            <h5 class="mb-3 mt-2"><i class="fas fa-store mr-1 text-secondary"></i> Store License Keys</h5>

            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Store Name</th>
                                <th>Status</th>
                                <th>License Key</th>
                                <th class="text-center" style="width:150px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stores as $store)
                            <tr id="store-row-{{ $store->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $store->name }}</strong>
                                    @if($store->is_default)
                                        <span class="badge badge-secondary ml-1">Default</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $store->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $store->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <span id="key-display-{{ $store->id }}">
                                        @if($store->license_key)
                                            <div class="input-group input-group-sm" style="max-width:380px;">
                                                <input type="text" id="storeKey{{ $store->id }}"
                                                       class="form-control font-monospace"
                                                       value="{{ $store->license_key }}"
                                                       readonly style="font-size:12px;">
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-sm"
                                                            onclick="copyText('storeKey{{ $store->id }}')"
                                                            title="Copy key">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted"><i class="fas fa-minus-circle mr-1"></i>Not generated</span>
                                        @endif
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm {{ $store->license_key ? 'btn-outline-warning' : 'btn-primary' }} gen-key-btn"
                                            data-store-id="{{ $store->id }}"
                                            data-store-name="{{ e($store->name) }}"
                                            data-has-key="{{ $store->license_key ? '1' : '0' }}">
                                        <i class="fas {{ $store->license_key ? 'fa-sync-alt' : 'fa-key' }} mr-1"></i>
                                        {{ $store->license_key ? 'Regenerate' : 'Generate Key' }}
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- HOW IT WORKS --}}
            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="card card-info card-outline collapsed-card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> How It Works</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <h6><i class="fas fa-lock text-primary mr-1"></i> Installation License</h6>
                                    <p class="text-muted small">
                                        One AES-256-CBC encrypted license file per server installation.
                                        Tied to <code>APP_KEY</code>. Contains HMAC checksum to prevent tampering.
                                        Token hash stored in DB — file cannot be copied to another machine.
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <h6><i class="fas fa-store text-warning mr-1"></i> Store License Keys</h6>
                                    <p class="text-muted small">
                                        Each store gets its own unique license key stored in the database.
                                        Keys are in the format <code>STORE-XXXX-XXXX-XXXX-XXXX</code>.
                                        Give this key to the store operator — it identifies their store
                                        when syncing with the central server.
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <h6><i class="fas fa-sync-alt text-success mr-1"></i> Sync & Remote Control</h6>
                                    <p class="text-muted small">
                                        When <code>SYNC_SERVER_URL</code> is configured, the license is
                                        validated remotely every hour. A 24-hour grace period applies
                                        when the server is offline.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>{{-- /container-fluid --}}
    </section>

</div>{{-- /content-wrapper --}}

<script>
function copyText(elementId) {
    var el = document.getElementById(elementId);
    el.select();
    el.setSelectionRange(0, 99999);
    document.execCommand('copy');
    toastr.success('Copied to clipboard!');
}

$(function () {
    $(document).on('click', '.gen-key-btn', function () {
        var btn       = $(this);
        var storeId   = btn.data('store-id');
        var storeName = btn.data('store-name');
        var hasKey    = btn.data('has-key') === '1' || btn.data('has-key') === 1;

        if (hasKey && !confirm('Regenerate key for "' + storeName + '"?\nThe old key will be invalidated.')) {
            return;
        }

        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Generating...');

        $.ajax({
            type : 'POST',
            url  : base_url + '/admin/license/store-key',
            data : {
                store_id : storeId,
                _token   : $('meta[name="csrf-token"]').attr('content'),
            },
            success : function (r) {
                successMessage(r.message);

                var inputId = 'storeKey' + storeId;
                $('#key-display-' + storeId).html(
                    '<div class="input-group input-group-sm" style="max-width:380px;">' +
                        '<input type="text" id="' + inputId + '" class="form-control font-monospace"' +
                               ' value="' + r.key + '" readonly style="font-size:12px;">' +
                        '<div class="input-group-append">' +
                            '<button class="btn btn-outline-secondary btn-sm"' +
                                    ' onclick="copyText(\'' + inputId + '\')" title="Copy key">' +
                                '<i class="fas fa-copy"></i>' +
                            '</button>' +
                        '</div>' +
                    '</div>'
                );

                btn.prop('disabled', false)
                   .data('has-key', '1')
                   .removeClass('btn-primary').addClass('btn-outline-warning')
                   .html('<i class="fas fa-sync-alt mr-1"></i> Regenerate');
            },
            error : function (xhr) {
                errorMessage(xhr.responseJSON ? xhr.responseJSON.message : 'Failed to generate key.');
                btn.prop('disabled', false)
                   .html(hasKey
                       ? '<i class="fas fa-sync-alt mr-1"></i> Regenerate'
                       : '<i class="fas fa-key mr-1"></i> Generate Key');
            }
        });
    });
});
</script>
@endsection
