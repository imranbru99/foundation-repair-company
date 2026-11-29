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
                'phone' => '(704) 555-0261',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pierstead.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@pierstead.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0261',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pierstead Foundation Repair',
            'company_phone' => '(704) 555-0261',
            'company_email' => 'hello@pierstead.example',
            'whatsapp' => '17045550261',
            'service_area' => 'Charlotte, Concord, Gastonia & Mecklenburg County',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Helical Pier Kit (residential)', 'sku' => 'PIER-HEL-1', 'category' => 'supplies', 'unit_cost' => 420, 'unit_price' => 0, 'stock_qty' => 48],
            ['name' => 'Assessment Visit', 'sku' => 'FND-ASSESS-1', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Poly Lift Allowance (sq ft)', 'sku' => 'SLAB-POLY-1', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Crawl Support Jack', 'sku' => 'CRAWL-JK-1', 'category' => 'equipment', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 36],
            ['name' => 'Vapor Barrier Roll', 'sku' => 'CRAWL-VB-1', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Drainage Trench Kit', 'sku' => 'DRN-KT-1', 'category' => 'supplies', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 22],
            ['name' => 'Warranty Inspection Visit', 'sku' => 'WAR-INSP-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Laser Level Kit (crew)', 'sku' => 'EQ-LVL-1', 'category' => 'equipment', 'unit_cost' => 220, 'unit_price' => 0, 'stock_qty' => 8],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Brooks', 'email' => 'elena@example.com', 'phone' => '(704) 555-3301', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '2100 South Blvd'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@piedmontrealty.example', 'phone' => '(704) 555-3310', 'company' => 'Piedmont Realty', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28205', 'address' => '1400 Central Ave'],
            ['name' => 'Priya Shah', 'email' => 'ops@concordflats.example', 'phone' => '(704) 555-3399', 'company' => 'Concord Flats PM', 'city' => 'Concord', 'state' => 'NC', 'zip' => '28025', 'address' => '50 Cabarrus Ave'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(704) 555-3188', 'company' => null, 'city' => 'Gastonia', 'state' => 'NC', 'zip' => '28052', 'address' => '300 W Main Ave'],
            ['name' => 'Grace Kim', 'email' => 'grace@oakpine.example', 'phone' => '(704) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Matthews', 'state' => 'NC', 'zip' => '28105', 'address' => '900 Matthews Township'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Helical piers — South Blvd ranch', 'service_type' => 'pier', 'status' => 'scheduled', 'sq_ft' => 1400, 'quoted_amount' => 28500],
            ['customer' => 1, 'title' => 'Slab lift — Piedmont listing', 'service_type' => 'slab', 'status' => 'in_progress', 'sq_ft' => 900, 'quoted_amount' => 12400],
            ['customer' => 2, 'title' => 'Assessment — Concord Flats unit', 'service_type' => 'assess', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 225],
            ['customer' => 3, 'title' => 'Crawl + drainage — Gastonia', 'service_type' => 'crawl', 'status' => 'completed', 'sq_ft' => 1100, 'quoted_amount' => 18600, 'final_amount' => 18200],
            ['customer' => 4, 'title' => 'Warranty inspect — Matthews', 'service_type' => 'warranty', 'status' => 'invoiced', 'sq_ft' => 1200, 'quoted_amount' => 125, 'final_amount' => 125],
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
                    'notes' => 'Seeded demo job for Pierstead ERP.',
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
            ['title' => 'Assessment — Brooks ranch'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'assess',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pier day — Piedmont Realty'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'site',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When Door Sticking Means Settlement',
                'excerpt' => 'Sticky doors and cracked drywall are early signals.',
                'cover' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pierstead maps elevations before recommending piers so Cosmetics are not mistaken for structure.",
            ],
            [
                'title' => 'Helical Piers vs Slab Lift: Choosing the Right Fix',
                'excerpt' => 'Not every dip needs steel.',
                'cover' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80',
                'body' => "Soil type, load path, and crack pattern decide the scope — we document both options when they apply.",
            ],
            [
                'title' => 'How Charlotte Clay Soils Move Seasonally',
                'excerpt' => 'Wet winters and dry summers stress footings.',
                'cover' => 'https://images.unsplash.com/photo-1590496793929-36417d311cb4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Moisture control and drainage often ride alongside pier work for lasting results.",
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
            ['category' => 'issues', 'title' => 'New crack after heavy rain', 'body' => "Photograph the crack with a date. Check gutters and grading. Schedule an elevation check before panic repairs."],
            ['category' => 'issues', 'title' => 'Realtor needs pier documentation', 'body' => "Export pier logs and photos from the job record in the ERP for the closing packet."],
            ['category' => 'guides', 'title' => 'Homeowner checklist before assessment', 'body' => "Clear crawl access. Note sticky doors. Share prior soil reports if any. Unlock gate codes."],
            ['category' => 'guides', 'title' => 'From assessment to warranty', 'body' => "Week 0: Assessment.
Quote + pier plan.
Install day.
Lift verification.
Warranty inspection."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a foundation job.
3. Schedule assessments and pier days.
4. Track pier kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Pier kit stock zero but yard has steel', 'body' => "Adjust stock_qty after physical count. Check open jobs holding allocations."],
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
