<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Product;
use App\Models\Roles;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PosTestSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Role ──────────────────────────────────────────────────────────
        $role = Roles::firstOrCreate(
            ['title' => 'Cashier'],
            ['description' => 'POS cashier role', 'is_active' => 1]
        );

        // ── 2. Cashier admin ─────────────────────────────────────────────────
        $cashier = Admin::firstOrCreate(
            ['email' => 'cashier@pos.test'],
            [
                'name'     => 'Test Cashier',
                'password' => Hash::make('password'),
                'roles_id' => $role->id,
                'mobile'   => '0501234567',
            ]
        );

        // ── 3. Products ──────────────────────────────────────────────────────
        $products = [
            ['name' => 'Coca-Cola 330ml',      'barcode' => '5000112637922', 'price' => 2.50,  'cost_price' => 1.20,  'stock_quantity' => 200, 'low_stock_threshold' => 20],
            ['name' => 'Pepsi 330ml',           'barcode' => '4002359001284', 'price' => 2.50,  'cost_price' => 1.20,  'stock_quantity' => 150, 'low_stock_threshold' => 20],
            ['name' => 'Water Bottle 500ml',    'barcode' => '6281006531426', 'price' => 1.00,  'cost_price' => 0.40,  'stock_quantity' => 300, 'low_stock_threshold' => 50],
            ['name' => 'Lays Classic Chips',    'barcode' => '4890008100031', 'price' => 3.75,  'cost_price' => 1.80,  'stock_quantity' => 120, 'low_stock_threshold' => 15],
            ['name' => 'Snickers Bar',          'barcode' => '5000159461122', 'price' => 2.25,  'cost_price' => 1.00,  'stock_quantity' => 180, 'low_stock_threshold' => 20],
            ['name' => 'Kit Kat 4-Finger',      'barcode' => '8001720053559', 'price' => 2.00,  'cost_price' => 0.90,  'stock_quantity' => 160, 'low_stock_threshold' => 20],
            ['name' => 'Whole Milk 1L',         'barcode' => '6221155200013', 'price' => 4.50,  'cost_price' => 2.80,  'stock_quantity' => 80,  'low_stock_threshold' => 10],
            ['name' => 'White Bread Loaf',      'barcode' => '6225000132018', 'price' => 3.00,  'cost_price' => 1.50,  'stock_quantity' => 60,  'low_stock_threshold' => 10],
            ['name' => 'Eggs (12-pack)',         'barcode' => '6224001216407', 'price' => 8.00,  'cost_price' => 5.50,  'stock_quantity' => 50,  'low_stock_threshold' => 5],
            ['name' => 'Orange Juice 1L',       'barcode' => '5449000131805', 'price' => 5.50,  'cost_price' => 3.20,  'stock_quantity' => 90,  'low_stock_threshold' => 10],
            ['name' => 'Instant Noodles',       'barcode' => '8850987001047', 'price' => 1.50,  'cost_price' => 0.70,  'stock_quantity' => 250, 'low_stock_threshold' => 30],
            ['name' => 'Paracetamol 500mg x10', 'barcode' => '6223001456781', 'price' => 3.50,  'cost_price' => 1.80,  'stock_quantity' => 100, 'low_stock_threshold' => 15],
            ['name' => 'Hand Sanitizer 100ml',  'barcode' => '6291100400138', 'price' => 4.00,  'cost_price' => 1.90,  'stock_quantity' => 75,  'low_stock_threshold' => 10],
            ['name' => 'Tissue Box 200-sheet',  'barcode' => '6223001991234', 'price' => 6.00,  'cost_price' => 3.50,  'stock_quantity' => 110, 'low_stock_threshold' => 10],
            ['name' => 'AA Batteries x4',       'barcode' => '4977317080570', 'price' => 5.00,  'cost_price' => 2.50,  'stock_quantity' => 130, 'low_stock_threshold' => 20],
        ];

        $createdProducts = [];
        foreach ($products as $data) {
            $createdProducts[] = Product::firstOrCreate(
                ['barcode' => $data['barcode']],
                array_merge($data, ['is_active' => true])
            );
        }

        // ── 4. Sales + SaleItems ─────────────────────────────────────────────
        $taxRate = 0.15; // 15% VAT

        $orders = [
            // sale 1 – small cash purchase
            [
                'payment_method' => 'cash',
                'cash_tendered'  => 10.00,
                'created_at'     => Carbon::now()->subDays(7),
                'items' => [
                    ['product' => 0, 'qty' => 2],  // 2x Coca-Cola
                    ['product' => 3, 'qty' => 1],  // 1x Lays
                ],
            ],
            // sale 2 – card purchase
            [
                'payment_method' => 'card',
                'cash_tendered'  => 0,
                'created_at'     => Carbon::now()->subDays(6),
                'items' => [
                    ['product' => 6, 'qty' => 1],  // Milk
                    ['product' => 7, 'qty' => 1],  // Bread
                    ['product' => 8, 'qty' => 1],  // Eggs
                    ['product' => 9, 'qty' => 1],  // OJ
                ],
            ],
            // sale 3 – mixed snacks, cash
            [
                'payment_method' => 'cash',
                'cash_tendered'  => 20.00,
                'created_at'     => Carbon::now()->subDays(5),
                'items' => [
                    ['product' => 4, 'qty' => 3],  // 3x Snickers
                    ['product' => 5, 'qty' => 2],  // 2x Kit Kat
                    ['product' => 2, 'qty' => 4],  // 4x Water
                ],
            ],
            // sale 4 – groceries, card
            [
                'payment_method' => 'card',
                'cash_tendered'  => 0,
                'created_at'     => Carbon::now()->subDays(4),
                'items' => [
                    ['product' => 6, 'qty' => 2],  // 2x Milk
                    ['product' => 10, 'qty' => 5], // 5x Noodles
                    ['product' => 7, 'qty' => 1],  // Bread
                ],
            ],
            // sale 5 – pharmacy/household
            [
                'payment_method' => 'cash',
                'cash_tendered'  => 50.00,
                'created_at'     => Carbon::now()->subDays(3),
                'items' => [
                    ['product' => 11, 'qty' => 2], // Paracetamol
                    ['product' => 12, 'qty' => 1], // Sanitizer
                    ['product' => 13, 'qty' => 2], // Tissue
                    ['product' => 14, 'qty' => 1], // Batteries
                ],
            ],
            // sale 6 – today, cash
            [
                'payment_method' => 'cash',
                'cash_tendered'  => 15.00,
                'created_at'     => Carbon::now()->subHours(3),
                'items' => [
                    ['product' => 0, 'qty' => 1],  // Coca-Cola
                    ['product' => 1, 'qty' => 1],  // Pepsi
                    ['product' => 3, 'qty' => 1],  // Lays
                    ['product' => 2, 'qty' => 2],  // Water
                ],
            ],
            // sale 7 – today, card
            [
                'payment_method' => 'card',
                'cash_tendered'  => 0,
                'created_at'     => Carbon::now()->subHours(1),
                'items' => [
                    ['product' => 8, 'qty' => 2],  // 2x Eggs
                    ['product' => 9, 'qty' => 1],  // OJ
                    ['product' => 5, 'qty' => 3],  // Kit Kat
                ],
            ],
        ];

        foreach ($orders as $order) {
            $subtotal = 0;
            $lineItems = [];

            foreach ($order['items'] as $line) {
                $product  = $createdProducts[$line['product']];
                $qty      = $line['qty'];
                $lineSub  = round($product->price * $qty, 2);
                $subtotal += $lineSub;

                $lineItems[] = [
                    'product'      => $product,
                    'qty'          => $qty,
                    'line_subtotal' => $lineSub,
                ];
            }

            $tax    = round($subtotal * $taxRate, 2);
            $total  = round($subtotal + $tax, 2);
            $change = $order['payment_method'] === 'cash'
                ? round($order['cash_tendered'] - $total, 2)
                : 0;

            $sale = Sale::create([
                'cashier_id'     => $cashier->id,
                'subtotal'       => $subtotal,
                'tax'            => $tax,
                'total'          => $total,
                'payment_method' => $order['payment_method'],
                'cash_tendered'  => $order['cash_tendered'],
                'change_amount'  => max(0, $change),
                'created_at'     => $order['created_at'],
                'updated_at'     => $order['created_at'],
            ]);

            foreach ($lineItems as $line) {
                SaleItem::create([
                    'sale_id'      => $sale->id,
                    'product_id'   => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'barcode'      => $line['product']->barcode,
                    'quantity'     => $line['qty'],
                    'unit_price'   => $line['product']->price,
                    'cost_price'   => $line['product']->cost_price,
                    'subtotal'     => $line['line_subtotal'],
                    'created_at'   => $sale->created_at,
                    'updated_at'   => $sale->created_at,
                ]);
            }
        }

        $this->command->info('POS test data seeded:');
        $this->command->info('  Products : ' . count($createdProducts));
        $this->command->info('  Sales    : ' . count($orders));
        $this->command->info('  Cashier  : cashier@pos.test / password');
    }
}
