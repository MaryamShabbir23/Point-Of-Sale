<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LicenseService;
use Illuminate\Http\Request;
use Session;

/**
 * LicenseController
 *
 * Handles the web UI for license management (info page, activation, regeneration).
 * All routes here require the 'admin' guard but intentionally bypass the
 * license.check middleware so the admin can still access this area when
 * the license is invalid.
 */
class LicenseController extends Controller
{
    public function __construct(private LicenseService $licenseService) {}

    // ------------------------------------------------------------------ //
    // Display current license status                                       //
    // ------------------------------------------------------------------ //

    public function index()
    {
        Session::put('active_tab', 'license');
        Session::put('active_child_tab', 'license');

        $validation = $this->licenseService->validate();
        $info       = $validation['valid'] ? $validation['data'] : null;

        return view('admin.license.index', [
            'validation' => $validation,
            'info'       => $info,
        ]);
    }

    // ------------------------------------------------------------------ //
    // Manual activation                                                    //
    // ------------------------------------------------------------------ //

    /**
     * POST admin/license/activate
     *
     * The admin pastes the 64-char raw token (received from the developer
     * or exported from the original machine).  The system writes a new
     * license file and updates the DB hash.
     *
     * Use case: migrating to a new machine where the DB is also migrated
     * (so the stored hash already exists).  The admin provides the original
     * raw token so the file + DB can be re-synced.
     */
    public function activate(Request $request)
    {
        $request->validate([
            'token'        => ['required', 'regex:/^[0-9a-f]{64}$/'],
            'validity_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
        ], [
            'token.regex' => 'Token must be exactly 64 hexadecimal characters.',
        ]);

        try {
            $days = (int) ($request->validity_days ?? 365);
            $this->licenseService->activate($request->token, $days);

            return redirect('admin/license')->with('success_message', 'License activated successfully.');
        } catch (\InvalidArgumentException $e) {
            return redirect()->back()->with('error_message', $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'Activation failed: ' . $e->getMessage());
        }
    }

    // ------------------------------------------------------------------ //
    // Regenerate (new installation, full reset)                           //
    // ------------------------------------------------------------------ //

    /**
     * POST admin/license/regenerate
     *
     * Wipes the existing license (file + DB) and creates a brand-new one.
     * Use when deploying on a new machine from scratch (not a migration).
     *
     * IMPORTANT: After regeneration the old token is invalidated.
     * The new raw token is shown once in a flash message – save it.
     */
    public function regenerate(Request $request)
    {
        $request->validate([
            'validity_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'confirm'       => ['required', 'accepted'],
        ], [
            'confirm.accepted' => 'You must confirm the regeneration.',
        ]);

        try {
            $days   = (int) ($request->validity_days ?? 365);
            $result = $this->licenseService->regenerate($days);

            // Show the raw token once – the admin must copy it now
            Session::flash('new_token', $result['token']);
            Session::flash('new_expires', $result['expires_at']);

            return redirect('admin/license')->with('success_message',
                'License regenerated successfully. Copy the token shown below – it will not be displayed again.'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'Regeneration failed: ' . $e->getMessage());
        }
    }

    // ------------------------------------------------------------------ //
    // Export token (for migration)                                         //
    // ------------------------------------------------------------------ //

    /**
     * POST admin/license/export-token
     *
     * Decrypts the license file and returns the raw token so it can be
     * used to activate the same license on another machine.
     */
    public function exportToken()
    {
        $token = $this->licenseService->exportToken();

        if (!$token) {
            return redirect('admin/license')->with('error_message', 'Could not read token from license file.');
        }

        Session::flash('export_token', $token);
        return redirect('admin/license')->with('success_message',
            'Token exported. Copy it now for use on the new machine.'
        );
    }
}
