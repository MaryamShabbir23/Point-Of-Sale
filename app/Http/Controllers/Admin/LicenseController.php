<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Services\LicenseService;
use App\Services\StoreLicenseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Session;

/**
 * LicenseController — Super Admin only.
 *
 * Routes bypass license.check so the super admin can access this page
 * even when the installation license is invalid.
 */
class LicenseController extends Controller
{
    public function __construct(
        private LicenseService      $licenseService,
        private StoreLicenseService $storeLicenseService,
    ) {}

    // ── Installation license status ──────────────────────────────────────

    public function index()
    {

        Session::put('active_tab', 'license');
        Session::put('active_child_tab', 'license');

        $validation = $this->licenseService->validate();
        $info       = $validation['valid'] ? $validation['data'] : null;

        $stores = Store::orderBy('name')->get(['id', 'name', 'license_key', 'is_active', 'is_default']);

        return view('admin.license.index', compact('validation', 'info', 'stores'));
    }

    // ── Manual activation ────────────────────────────────────────────────

    public function activate(Request $request)
    {


        $request->validate([
            'token'         => ['required', 'regex:/^[0-9a-f]{64}$/'],
            'validity_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
        ], ['token.regex' => 'Token must be exactly 64 hexadecimal characters.']);

        try {
            $this->licenseService->activate($request->token, (int) ($request->validity_days ?? 365));
            return redirect('admin/license')->with('success_message', 'License activated successfully.');
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error_message', $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'Activation failed: ' . $e->getMessage());
        }
    }

    // ── Regenerate ───────────────────────────────────────────────────────

    public function regenerate(Request $request)
    {


        $request->validate([
            'validity_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'confirm'       => ['required', 'accepted'],
        ], ['confirm.accepted' => 'You must confirm the regeneration.']);

        try {
            $days   = (int) ($request->validity_days ?? 365);
            $result = $this->licenseService->regenerate($days);
            Session::flash('new_token', $result['token']);
            Session::flash('new_expires', $result['expires_at']);
            return redirect('admin/license')->with('success_message',
                'License regenerated. Copy the token below — it will not be shown again.'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'Regeneration failed: ' . $e->getMessage());
        }
    }

    // ── Export token ─────────────────────────────────────────────────────

    public function exportToken()
    {


        $token = $this->licenseService->exportToken();
        if (!$token) {
            return redirect('admin/license')->with('error_message', 'Could not read token from license file.');
        }

        Session::flash('export_token', $token);
        return redirect('admin/license')->with('success_message', 'Token exported. Copy it now.');
    }

    // ── Per-store license key generation (AJAX) ──────────────────────────

    public function generateStoreKey(Request $request): JsonResponse
    {


        $request->validate(['store_id' => 'required|integer|exists:stores,id']);

        $store = Store::findOrFail($request->store_id);
        $key   = $this->storeLicenseService->assignLicenseKey($store);

        return response()->json([
            'message'    => "License key generated for {$store->name}.",
            'key'        => $key,
            'store_id'   => $store->id,
            'store_name' => $store->name,
        ]);
    }
}
