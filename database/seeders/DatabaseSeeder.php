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
                'phone' => '(503) 555-0942',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tendorahand.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0942',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@tendorahand.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0942',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Tendora Hand Therapy',
            'company_phone' => '(503) 555-0942',
            'company_email' => 'hello@tendorahand.example',
            'whatsapp' => '15035550942',
            'service_area' => 'Portland, Beaverton, Lake Oswego & Greater Portland',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Hand Therapy Evaluation', 'sku' => 'TD-EVAL', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Follow-Up Hand Session', 'sku' => 'TD-FUP', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 118, 'stock_qty' => 999],
            ['name' => 'Custom Splint Fabrication', 'sku' => 'TD-SPLINT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 245, 'stock_qty' => 999],
            ['name' => 'Tendon Rehab Session', 'sku' => 'TD-TEND', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 130, 'stock_qty' => 999],
            ['name' => 'Work Conditioning Visit', 'sku' => 'TD-WORK', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Edema Wrap Kit', 'sku' => 'TD-EDEMA', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Therapy Putty Set', 'sku' => 'TD-PUTTY', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 0, 'stock_qty' => 95],
            ['name' => 'Splint Strap Pack', 'sku' => 'TD-STRAP', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 130],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97210', 'address' => '2230 NW Pettygrove St'],
            ['name' => 'Jonah Blake', 'email' => 'referrals@westsidesurg.example', 'phone' => '(503) 555-3310', 'company' => 'Westside Hand Surgery', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '1500 NW Bethany Blvd'],
            ['name' => 'Priya Singh', 'email' => 'ops@rosecitydesign.example', 'phone' => '(503) 555-3399', 'company' => 'Rose City Design Lab', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1125 NW Couch St'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '10 State St'],
            ['name' => 'Grace Kim', 'email' => 'case@bridgepointortho.example', 'phone' => '(503) 555-3177', 'company' => 'Bridgepoint Ortho', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97225', 'address' => '9155 SW Barnes Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Post-op rehab - Ortiz flexor repair', 'service_type' => 'post_op', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 1416],
            ['customer' => 1, 'title' => 'Custom splints - Westside Hand Surgery', 'service_type' => 'splint', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 1470],
            ['customer' => 2, 'title' => 'RSI recovery - Rose City Design', 'service_type' => 'rsi', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 1180],
            ['customer' => 3, 'title' => 'Fracture recovery - Navarro', 'service_type' => 'fracture', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 944, 'final_amount' => 944],
            ['customer' => 4, 'title' => 'Work conditioning - Bridgepoint Ortho', 'service_type' => 'work', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 870, 'final_amount' => 870],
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
                    'notes' => 'Seeded demo job for Tendora ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Eval - Ortiz tendon repair'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'post_op',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Splint fit - Westside'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'splint',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Splint Wear Schedules Cannot Live on Sticky Notes',
                'excerpt' => 'A perfect fit still fails if the schedule gets lost.',
                'cover' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tendora attaches wear times, skin checks, and fit updates to the patient plan so every follow-up starts informed.",
            ],
            [
                'title' => 'Tendon Rehab Needs Honest Phase Gates',
                'excerpt' => 'Loading too soon costs weeks.',
                'cover' => 'https://images.unsplash.com/photo-1584516150901-31f5a3ea4d56?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track protection phases and next strengthening dates on one board clinicians and patients can both follow.",
            ],
            [
                'title' => 'Repetitive-Strain Care That Includes the Job',
                'excerpt' => 'Keyboard pain rarely stops at the clinic door.',
                'cover' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our work-conditioning files combine tolerance goals and ergonomic notes so recovery matches actual tasks.",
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
            ['category' => 'issues', 'title' => 'Splint rubbing at pressure point', 'body' => "1. Pause wear if skin is open.
2. Refit the orthosis.
3. Update wear schedule.
4. Recheck within 48 hours if needed."],
            ['category' => 'issues', 'title' => 'Post-op phase unclear after referral', 'body' => "Review surgeon protocol, attach it to the plan, and lock the next ROM gate before treatment."],
            ['category' => 'guides', 'title' => 'First hand therapy visit checklist', 'body' => "1. Bring surgical notes if you have them.
2. Wear or bring your brace.
3. List daily tasks that hurt.
4. Arrive 10 minutes early."],
            ['category' => 'guides', 'title' => 'From splint fit to discharge', 'body' => "Evaluation.
Protection phase.
ROM progression.
Strength return.
Work tolerance.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients and referrers.
2. Create rehab plans.
3. Schedule visits and splint fits.
4. Track orthosis materials and kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: plans, inventory, invoices, scheduling.
Staff: front-desk and therapy-flow status updates."],
            ['category' => 'troubleshoot', 'title' => 'Splint strap stock shows zero', 'body' => "Check open plans still holding strap packs. Restock after count and adjust inventory."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
