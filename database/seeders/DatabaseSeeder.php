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
                'phone' => '(312) 555-0194',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lexharboresl.example'],
            [
                'name' => 'Fatima Hassan',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0194',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'faculty@lexharboresl.example'],
            [
                'name' => 'Ryan Cole',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0194',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lexharbor ESL Academy',
            'company_phone' => '(312) 555-0194',
            'company_email' => 'hello@lexharboresl.example',
            'whatsapp' => '13125550194',
            'service_area' => 'Chicago, Evanston, Oak Park & Metro Chicago',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Core ESL Term', 'sku' => 'ESL-CORE', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Conversation Club Month', 'sku' => 'ESL-CLUB', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Exam Prep Package', 'sku' => 'ESL-EXAM', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 540, 'stock_qty' => 999],
            ['name' => 'Workplace English Module', 'sku' => 'ESL-WORK', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Placement Testing', 'sku' => 'ESL-PLACE', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'ESL Workbook Set', 'sku' => 'KIT-ESL', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 36, 'stock_qty' => 150],
            ['name' => 'Lab Headset Loaner', 'sku' => 'EQ-HEAD', 'category' => 'equipment', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Private ESL Hour', 'sku' => 'ESL-PRIV', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Yara Mansour', 'email' => 'yara.mansour@example.com', 'phone' => '(312) 555-6601', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '233 S Wacker Dr'],
            ['name' => 'Jin Park', 'email' => 'jin@evanstonadults.org', 'phone' => '(312) 555-6610', 'company' => 'Evanston Adult Learners', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '2100 Ridge Ave'],
            ['name' => 'Marco Silva', 'email' => 'ops@oakparkenglish.org', 'phone' => '(312) 555-6699', 'company' => 'Oak Park English Circle', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60301', 'address' => '123 Madison St'],
            ['name' => 'Amina Diallo', 'email' => 'amina.diallo@example.com', 'phone' => '(312) 555-6188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60647', 'address' => '2000 N Milwaukee Ave'],
            ['name' => 'Chen Wei', 'email' => 'chen@metrochicagojobs.example', 'phone' => '(312) 555-6177', 'company' => 'Metro Chicago Jobs Hub', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60606', 'address' => '233 S Wacker Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Core ESL — Yara Mansour', 'service_type' => 'core', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 780],
            ['customer' => 1, 'title' => 'Conversation club — Park', 'service_type' => 'club', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 2, 'title' => 'Exam prep — Oak Park', 'service_type' => 'exam', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 540],
            ['customer' => 3, 'title' => 'Workplace English — Amina', 'service_type' => 'work', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 360, 'final_amount' => 360],
            ['customer' => 4, 'title' => 'Placement — Metro Jobs Hub', 'service_type' => 'placement', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 65, 'final_amount' => 65],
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
                    'notes' => 'Seeded demo job for Lexharbor ERP.',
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
            ['title' => 'Placement — Yara Mansour'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'placement',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Conversation club — Jin Park'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'club',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Placement Testing: Why Levels Matter',
                'excerpt' => 'Right room, faster progress.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Lexharbor places learners before terms start so classrooms stay coherent.',
            ],
            [
                'title' => 'Conversation Clubs That Transfer to Work',
                'excerpt' => 'Practice the English you need Monday.',
                'cover' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Clubs prioritize meetings, customer talk, and everyday errands.',
            ],
            [
                'title' => 'Exam Prep Without Losing Fluency',
                'excerpt' => 'Scores and speaking both matter.',
                'cover' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80',
                'body' => 'We track section scores while protecting conversation stamina.',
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
            ['category' => 'issues', 'title' => 'Learner placed too high', 'body' => "1. Retest speaking.
2. Move to adjacent level.
3. Update Lexharbor case.
4. Offer a make-up club."],
            ['category' => 'issues', 'title' => 'Missed two core classes', 'body' => "Schedule make-up hours and assign private tutoring if gaps widen."],
            ['category' => 'guides', 'title' => 'Prep for ESL placement', 'body' => "1. Rest well.
2. Bring prior certificates.
3. Arrive early.
4. Expect listening, speaking, writing."],
            ['category' => 'guides', 'title' => 'From placement to certificate', 'body' => "Test.
Enroll.
Attend.
Club.
Progress note.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners.
2. Create enrollments.
3. Schedule classes.
4. Track workbooks.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: enrollments, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Workbook shortage mid-term', 'body' => "Reorder KIT-ESL and loan spare sets from adjacent levels."],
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