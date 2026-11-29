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
                'phone' => '(704) 555-0181',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@calibriswellness.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0181',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'care@calibriswellness.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0181',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Calibris Wellness Clinic',
            'company_phone' => '(704) 555-0181',
            'company_email' => 'hello@calibriswellness.example',
            'whatsapp' => '17045550181',
            'service_area' => 'Charlotte, Ballantyne, Concord, Fort Mill & metro Carolinas',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Consult', 'sku' => 'WL-INT', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Program Visit', 'sku' => 'WL-PRG', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Coaching Session', 'sku' => 'WL-COA', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Protein Supplement Pack', 'sku' => 'SUP-PRO', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 58, 'stock_qty' => 80],
            ['name' => 'Fiber Supplement Pack', 'sku' => 'SUP-FIB', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 36, 'stock_qty' => 70],
            ['name' => 'Body Comp Session', 'sku' => 'WL-BOD', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Scale / Metric Kit', 'sku' => 'EQ-MET', 'category' => 'equipment', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Maintenance Visit', 'sku' => 'WL-MNT', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 110, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Brooks', 'email' => 'dana@example.com', 'phone' => '(704) 555-3301', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '200 S Tryon St'],
            ['name' => 'Chris Ortiz', 'email' => 'chris@ballantynehr.com', 'phone' => '(704) 555-3310', 'company' => 'Ballantyne HR Collective', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28277', 'address' => '15000 Ballantyne Corp Pl'],
            ['name' => 'Pat Kim', 'email' => 'ops@concordwell.com', 'phone' => '(704) 555-3399', 'company' => 'Concord Wellness Co-op', 'city' => 'Concord', 'state' => 'NC', 'zip' => '28025', 'address' => '65 Cabarrus Ave'],
            ['name' => 'Sam Rivera', 'email' => 'sam.rivera@example.com', 'phone' => '(803) 555-3188', 'company' => null, 'city' => 'Fort Mill', 'state' => 'SC', 'zip' => '29715', 'address' => '100 Main St'],
            ['name' => 'Alex Ng', 'email' => 'alex@oakandpine.org', 'phone' => '(704) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '1400 S Boulevard'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => '12-week medical program — Brooks', 'service_type' => 'program', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 2340],
            ['customer' => 1, 'title' => 'Coaching + body comp — Ballantyne', 'service_type' => 'coach', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 1000],
            ['customer' => 2, 'title' => 'Maintenance plan — Concord', 'service_type' => 'maintain', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 1320],
            ['customer' => 3, 'title' => 'Intake + labs kickoff', 'service_type' => 'intake', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 250, 'final_amount' => 245],
            ['customer' => 4, 'title' => 'Lab coordination — Rivera', 'service_type' => 'labs', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 90],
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
                    'notes' => 'Seeded demo job for Calibris ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Program check — Brooks week 3'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'program',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Coaching — Ballantyne HR'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'coach',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Plateaus Are Data, Not Failure',
                'excerpt' => 'Adjustments beat willpower speeches.',
                'cover' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Calibris reviews metrics at every checkpoint so plateaus trigger plan changes — not guilt.",
            ],
            [
                'title' => 'Travel Weeks Need a Script',
                'excerpt' => 'Vacations should not erase eight weeks of work.',
                'cover' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Coaching stores travel-week tactics so clients return without a full restart.",
            ],
            [
                'title' => 'Maintenance Is a Phase, Not an Afterthought',
                'excerpt' => 'Goals need a lighter structure afterward.',
                'cover' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule maintenance visits before the intensive program ends so momentum continues.",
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
            ['category' => 'issues', 'title' => 'Weight stalled for two weeks', 'body' => "1. Review metric chart.
2. Check travel/stress notes.
3. Adjust coaching focus.
4. Schedule body-comp check."],
            ['category' => 'issues', 'title' => 'Missed two coaching visits', 'body' => "Rebook within 7 days. Note barriers on the plan. Consider shorter sessions."],
            ['category' => 'guides', 'title' => 'Prep for intake consult', 'body' => "1. Bring medication list.
2. Note prior programs.
3. Wear light clothes for metrics.
4. List weekly schedule constraints."],
            ['category' => 'guides', 'title' => 'From intake to maintenance', 'body' => "Intake.
Labs.
Program kicks off.
Checkpoints.
Goal review.
Maintenance."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a program job.
3. Schedule visits.
4. Track supplements.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: programs, inventory, invoices, scheduling.
Staff: visit-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Supplement stock zero mid-program', 'body' => "Confirm supplier order. Adjust inventory. Hold packs against active plans."],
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
