---
name: project-architecture
description: Current architecture state after 8-phase refactoring of the Laravel 12 POS system
metadata:
  type: project
---

Full 8-phase refactoring completed on 2026-06-05. Laravel 12 / PHP 8.2 / MySQL / XAMPP.

**Why:** User requested offline-first multi-store POS system with sync, UUID support, API layer, repository pattern, license system, and conflict resolution.

**How to apply:** Reference this when continuing any work on the POS project — all new features should follow the established patterns.

## Architecture Summary
- **Multi-store:** stores table, store_id on all transactional tables (NOT NULL), super admin via is_super_admin boolean
- **UUID:** All transactional tables (admins, stores, products, sales, sale_items) have uuid column
- **Sync:** sync_status + last_synced_at on products/sales/sale_items/customers/purchases/expenses
- **Soft Deletes:** admins, stores, products, sales, sale_items
- **Repository Pattern:** Contracts in app/Repositories/Contracts/, Eloquent impls in app/Repositories/Eloquent/
- **Service Layer:** SaleService, ProductService, InventoryService, CustomerService, StoreContextService, SyncManagerService, SyncQueueService, ConflictResolverService, LicenseService, StoreLicenseService, DeviceFingerprintService
- **Events:** SaleCompleted, StockLow, SyncRequired, ProductUpdated
- **Jobs:** ProcessSyncQueue, RetryFailedSync
- **API Routes:** routes/api.php → /api/v1/* (Auth, Products, Sales, Sync)
- **Sync config:** config/sync.php — strategy: latest_wins, server_url from env

## New Tables (created 2026-06-05)
categories, customers, suppliers, purchases, purchase_items, stock_movements, expenses, tax_settings, sync_queue, sync_logs

## Pending (manual action required)
- Install laravel/sanctum: `php C:/path/to/composer.phar require laravel/sanctum` — needed for API token auth
- Admin model uses conditional HasApiTokens check so app works without Sanctum installed
