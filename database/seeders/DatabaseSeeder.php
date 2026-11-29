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
                'phone' => '(206) 555-0254',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@nourishspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0254',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@nourishspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0254',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nourishspan Nutrition',
            'company_phone' => '(206) 555-0254',
            'company_email' => 'hello@nourishspan.example',
            'whatsapp' => '12065550254',
            'service_area' => 'Seattle, Bellevue, Tacoma & Puget Sound (telehealth WA)',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Initial MNT Visit (60m)', 'sku' => 'RD-INIT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Follow-Up Visit (30m)', 'sku' => 'RD-FU', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Sports Nutrition Package (4)', 'sku' => 'RD-SP4', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'GI Coaching Package (4)', 'sku' => 'RD-GI4', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Corporate Workshop (60m)', 'sku' => 'RD-WS', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Meal Framework Print Kit', 'sku' => 'KIT-MF', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 60],
            ['name' => 'Grocery List Card Pack', 'sku' => 'KIT-GL', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 14, 'stock_qty' => 100],
            ['name' => 'Telehealth Follow-Up', 'sku' => 'RD-TH', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 85, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Lee', 'email' => 'jordan@example.com', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '100 Mercer St'],
            ['name' => 'Ava Chen', 'email' => 'ava@bellevuetech.example', 'phone' => '(425) 555-3310', 'company' => 'Bellevue Tech Wellness', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 108th Ave'],
            ['name' => 'Sam Ortiz', 'email' => 'ops@tacomarunning.org', 'phone' => '(253) 555-3399', 'company' => 'Tacoma Running Club', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '900 Pacific Ave'],
            ['name' => 'Riley Brooks', 'email' => 'riley.brooks@example.com', 'phone' => '(206) 555-3188', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98115', 'address' => '6500 25th Ave NE'],
            ['name' => 'Morgan Patel', 'email' => 'morgan@pikeplaceteam.example', 'phone' => '(206) 555-3177', 'company' => 'Pike Place Team Ops', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '85 Pike St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Initial MNT — Jordan Lee', 'service_type' => 'mnt', 'status' => 'scheduled', 'sq_ft' => 60, 'quoted_amount' => 165],
            ['customer' => 1, 'title' => 'Sports package — Bellevue Tech', 'service_type' => 'sports', 'status' => 'in_progress', 'sq_ft' => 240, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'GI package — Tacoma Running', 'service_type' => 'gi', 'status' => 'quoted', 'sq_ft' => 240, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'Weight-inclusive series — Brooks', 'service_type' => 'weight', 'status' => 'completed', 'sq_ft' => 120, 'quoted_amount' => 285, 'final_amount' => 285],
            ['customer' => 4, 'title' => 'Workshop — Pike Place Team', 'service_type' => 'workshop', 'status' => 'invoiced', 'sq_ft' => 60, 'quoted_amount' => 650, 'final_amount' => 650],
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
                    'notes' => 'Seeded demo job for Nourishspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Initial MNT — Jordan Lee'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'mnt',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Sports follow-up — Bellevue Tech'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'sports',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Meal Frameworks Beat Perfect Meal Plans',
                'excerpt' => 'Rigid plans collapse on busy Seattle weeks.',
                'cover' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nourishspan builds frameworks — protein anchors, produce defaults, and backup meals — so clients still eat well when meetings overrun.",
            ],
            [
                'title' => 'What to Bring to an MNT Visit',
                'excerpt' => 'Labs, meds list, and a honest week of eating notes.',
                'cover' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Better inputs mean better counseling. We store what you share so the next visit builds forward.",
            ],
            [
                'title' => 'Telehealth Follow-Ups That Actually Stick',
                'excerpt' => 'Video visits work when goals are already documented.',
                'cover' => 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP notes keep barriers and wins visible between in-person sessions across Puget Sound.",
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
            ['category' => 'issues', 'title' => 'Client overwhelmed by meal plan detail', 'body' => "Switch to a framework: 3 anchors per day, one backup meal, and a grocery shortlist. Document the change on the visit."],
            ['category' => 'issues', 'title' => 'Sports client under-fueling mid-block', 'body' => "Review training load, add carb timing around key sessions, and schedule a closer follow-up."],
            ['category' => 'guides', 'title' => 'First week after an initial MNT visit', 'body' => "1. Pick two habit goals.
2. Use the grocery shortlist.
3. Log barriers.
4. Book the follow-up before leaving."],
            ['category' => 'guides', 'title' => 'From consult to steady follow-ups', 'body' => "Intake.
MNT plan.
Handouts.
Follow-up cadence.
Package or workshop if relevant.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create plan jobs.
3. Schedule visits.
4. Track kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: clients, inventory, invoices, scheduling.
Staff: front-desk appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Workshop kit stock shows zero', 'body' => "Check open workshop jobs holding kits. Adjust after physical count. Close completed events."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
