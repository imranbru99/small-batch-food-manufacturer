<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(303) 555-0612',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ridgebatch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0612',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'kitchen@ridgebatch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgebatch Kitchen',
            'company_phone' => '(303) 555-0612',
            'company_email' => 'hello@ridgebatch.example',
            'whatsapp' => '13035550612',
            'service_area' => 'Boulder, Denver metro, Front Range wholesale & specialty markets',
            'tax_rate' => '8.845',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Chili Oil Case (12)', 'sku' => 'RB-OIL-12', 'category' => 'product', 'unit_cost' => 22.0, 'unit_price' => 54.0, 'stock_qty' => 180],
            ['name' => 'Hot Sauce Case (12)', 'sku' => 'RB-HOT-12', 'category' => 'product', 'unit_cost' => 18.0, 'unit_price' => 48.0, 'stock_qty' => 220],
            ['name' => 'Preserve Case (12)', 'sku' => 'RB-PRE-12', 'category' => 'product', 'unit_cost' => 16.0, 'unit_price' => 42.0, 'stock_qty' => 140],
            ['name' => 'Granola Case (12)', 'sku' => 'RB-GRA-12', 'category' => 'product', 'unit_cost' => 14.0, 'unit_price' => 36.0, 'stock_qty' => 160],
            ['name' => 'Private Label Setup', 'sku' => 'RB-PL-SET', 'category' => 'service', 'unit_cost' => 150.0, 'unit_price' => 520.0, 'stock_qty' => 999],
            ['name' => 'Wholesale Mixed Pallet', 'sku' => 'RB-PLT', 'category' => 'service', 'unit_cost' => 320.0, 'unit_price' => 980.0, 'stock_qty' => 999],
            ['name' => 'Jar & Lid Pack', 'sku' => 'SUP-JAR', 'category' => 'supplies', 'unit_cost' => 24.0, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'Spice Blend Kit', 'sku' => 'SUP-SPICE', 'category' => 'supplies', 'unit_cost' => 11.0, 'unit_price' => 0, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(303) 555-7101', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Walnut St'],
            ['name' => 'Jonah Reeves', 'email' => 'jonah@denverpantry.co', 'phone' => '(303) 555-7110', 'company' => 'Denver Pantry Co', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Market St'],
            ['name' => 'Priya Shah', 'email' => 'ops@frontmarkets.example', 'phone' => '(303) 555-7199', 'company' => 'Front Range Markets', 'city' => 'Fort Collins', 'state' => 'CO', 'zip' => '80524', 'address' => '200 Linden St'],
            ['name' => 'Marcus Cole', 'email' => 'marcus.cole@example.com', 'phone' => '(303) 555-7188', 'company' => null, 'city' => 'Longmont', 'state' => 'CO', 'zip' => '80501', 'address' => '400 Main St'],
            ['name' => 'Hannah Ortiz', 'email' => 'hannah@milehighdeli.co', 'phone' => '(303) 555-7177', 'company' => 'Mile High Deli', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2500 Larimer St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Chili oil restock — Vargas market', 'service_type' => 'chili_oil', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 1296],
            ['customer' => 1, 'title' => 'Private label — Denver Pantry', 'service_type' => 'private_label', 'status' => 'in_progress', 'sq_ft' => 150, 'quoted_amount' => 6200],
            ['customer' => 2, 'title' => 'Hot sauce wholesale — Front Markets', 'service_type' => 'hot_sauce', 'status' => 'quoted', 'sq_ft' => 48, 'quoted_amount' => 2304],
            ['customer' => 3, 'title' => 'Granola case — Cole cafe', 'service_type' => 'granola', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 432, 'final_amount' => 432],
            ['customer' => 4, 'title' => 'Mixed pallet — Mile High Deli', 'service_type' => 'wholesale', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 980, 'final_amount' => 980],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Ridgebatch ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.845/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.845/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.845/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Private label tasting — Denver Pantry'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'private_label',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Dock load — Front Markets'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Lot Codes Belong on Sauce Jars',
                'excerpt' => 'Retailers need more than a pretty label.',
                'cover' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgebatch stamps kettle lot, seal date, and heat notes so cooler stock stays traceable.",
            ],
            [
                'title' => 'Keeping Chili Oil Flavor Through Delivery',
                'excerpt' => 'Infusion dies when heat holds drift.',
                'cover' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log pepper grade and pack temps so Front Range routes arrive consistent.",
            ],
            [
                'title' => 'Private Label Without Kitchen Chaos',
                'excerpt' => 'Reserved kettle time beats last-minute co-packs.',
                'cover' => 'https://images.unsplash.com/photo-1490818387583-1baba5e638af?auto=format&fit=crop&w=1200&q=80',
                'body' => "Private-label jobs lock recipes and label proofs before production day.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Jar seals failing spot checks', 'body' => "1. Quarantine the lot.
2. Re-check lid torque logs.
3. Inspect glass lots.
4. Document hold in ERP."],
            ['category' => 'issues', 'title' => 'Buyer reports flat heat on reorder', 'body' => "Review Scoville target and pepper lot for that code; offer swap if QC confirms."],
            ['category' => 'guides', 'title' => 'Ordering wholesale sauce cases', 'body' => "1. Pick SKU mix.
2. Confirm dock hours.
3. Share cooler capacity.
4. Lock route date."],
            ['category' => 'guides', 'title' => 'From kettle to dock', 'body' => "Batch ticket.
Cook.
Fill.
Seal.
Label.
Stage cases.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a lot/order.
3. Schedule production and dock loads.
4. Track jars and spice kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: lots, inventory, invoices, scheduling.
Staff: kitchen and dock updates."],
            ['category' => 'troubleshoot', 'title' => 'Jar pack stock zero mid-week', 'body' => "Return unused packs from completed lots. Adjust after delivery. Check open jobs holding supplies."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
