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
                'phone' => '(615) 555-0963',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@coreharbor.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0963',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@coreharbor.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0963',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'CoreHarbor Pelvic Floor Therapy',
            'company_phone' => '(615) 555-0963',
            'company_email' => 'hello@coreharbor.example',
            'whatsapp' => '16155550963',
            'service_area' => 'Nashville, Franklin, Brentwood & Middle Tennessee',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Pelvic Floor Evaluation', 'sku' => 'CH-EVAL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Postpartum Recovery Visit', 'sku' => 'CH-POST', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Bladder & Bowel Coaching', 'sku' => 'CH-BBC', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 138, 'stock_qty' => 999],
            ['name' => 'Pelvic Pain Support Visit', 'sku' => 'CH-PAIN', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Return-to-Function Visit', 'sku' => 'CH-RTF', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Resistance Loop Set', 'sku' => 'CH-LOOP', 'category' => 'supplies', 'unit_cost' => 10, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Breathwork Support Kit', 'sku' => 'CH-BREATH', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 140],
            ['name' => 'Self-Care Education Pack', 'sku' => 'CH-EDU', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(615) 555-3301', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '2000 Church St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@franklinwomens.example', 'phone' => '(615) 555-3310', 'company' => 'Franklin Women\'s Partners', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '100 2nd Ave N'],
            ['name' => 'Priya Singh', 'email' => 'ops@brentwoodbirth.example', 'phone' => '(615) 555-3399', 'company' => 'Brentwood Birth Collective', 'city' => 'Brentwood', 'state' => 'TN', 'zip' => '37027', 'address' => '5007 Virginia Way'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(615) 555-3188', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37212', 'address' => '1808 West End Ave'],
            ['name' => 'Grace Kim', 'email' => 'care@midtnpelvic.example', 'phone' => '(615) 555-3177', 'company' => 'Mid-TN Pelvic Health Group', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37205', 'address' => '4220 Harding Pike'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Pelvic eval - Ortiz', 'service_type' => 'eval', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 195],
            ['customer' => 1, 'title' => 'Postpartum recovery - Franklin Women\'s', 'service_type' => 'postpartum', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 1160],
            ['customer' => 2, 'title' => 'Bladder coaching - Brentwood Birth', 'service_type' => 'bladder', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 828],
            ['customer' => 3, 'title' => 'Pelvic pain support - Navarro', 'service_type' => 'pain', 'status' => 'completed', 'sq_ft' => 7, 'quoted_amount' => 1050, 'final_amount' => 1050],
            ['customer' => 4, 'title' => 'Return-to-function - Mid-TN Pelvic', 'service_type' => 'return', 'status' => 'invoiced', 'sq_ft' => 5, 'quoted_amount' => 725, 'final_amount' => 725],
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
                    'notes' => 'Seeded demo job for CoreHarbor ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Eval - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'eval',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Postpartum recheck - Franklin'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'postpartum',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Pelvic Rehab Needs Better Progress Boards',
                'excerpt' => 'Patients deserve clarity, not guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1666214282417-3a8549e9c8f5?auto=format&fit=crop&w=1200&q=80',
                'body' => "CoreHarbor ties symptoms, goals, and next-stage progressions to one care plan.",
            ],
            [
                'title' => 'Postpartum Recovery Works Better With Real Milestones',
                'excerpt' => 'Healing and confidence both need tracking.',
                'cover' => 'https://images.unsplash.com/photo-1588776814546-1b1e8e5d6b8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish return-to-lift and return-to-run checkpoints before the next visit.",
            ],
            [
                'title' => 'Bladder Coaching Should Feel Practical, Not Embarrassing',
                'excerpt' => 'Daily routines matter more than jargon.',
                'cover' => 'https://images.unsplash.com/photo-1638202993928-7267aad84c31?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our plans connect strategies to real schedules patients can keep.",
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
            ['category' => 'issues', 'title' => 'Symptoms flare after exercise progression', 'body' => "1. Review the last progression.
2. Reduce the load or impact level.
3. Update home cues.
4. Recheck before advancing again."],
            ['category' => 'issues', 'title' => 'Home routine feels too hard to maintain', 'body' => "Open the care plan, simplify the next steps, and tie the program to one realistic daily anchor."],
            ['category' => 'guides', 'title' => 'First pelvic floor therapy visit checklist', 'body' => "1. Bring birth, surgery, or referral notes if you have them.
2. Wear comfortable clothes.
3. List your top symptom goals.
4. Ask about home-program pacing."],
            ['category' => 'guides', 'title' => 'From evaluation to confident return-to-function', 'body' => "Evaluation.
Targeted rehab.
Home practice.
Progression.
Confidence return.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients and referrers.
2. Create therapy plans.
3. Schedule visits.
4. Track loops and education kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: plans, inventory, invoices, scheduling.
Staff: front-desk and therapy-flow updates."],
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
