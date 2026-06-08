<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Backfill admin_permissions rows for sections added after initial setup:
 *   10 → CATEGORIES
 *   11 → CUSTOMERS
 *   12 → SUPPLIERS
 *   13 → PURCHASES
 *   14 → EXPENSES
 *   15 → LICENSE
 *
 * Existing admins only get rows for the modules that were active when they
 * were created. This migration inserts the missing rows with privilege 1
 * (Read Only) so nothing breaks and admins can be granted Write access
 * via the Permissions UI.
 */
return new class extends Migration
{
    private array $newSections = [10, 11, 12, 13, 14, 15];

    public function up(): void
    {
        $admins = DB::table('admins')->whereNull('deleted_at')->pluck('id');

        foreach ($admins as $adminId) {
            // Find which sections this admin is already missing
            $existing = DB::table('admin_permissions')
                ->where('admin_id', $adminId)
                ->whereIn('section_id', $this->newSections)
                ->pluck('section_id')
                ->toArray();

            $missing = array_diff($this->newSections, $existing);

            if (empty($missing)) continue;

            $rows = [];
            $now  = now();
            foreach ($missing as $sectionId) {
                $rows[] = [
                    'section_id'  => $sectionId,
                    'admin_id'    => $adminId,
                    'admin_value' => 1,  // Read Only by default
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
            }

            DB::table('admin_permissions')->insert($rows);
        }
    }

    public function down(): void
    {
        DB::table('admin_permissions')
            ->whereIn('section_id', $this->newSections)
            ->delete();
    }
};
