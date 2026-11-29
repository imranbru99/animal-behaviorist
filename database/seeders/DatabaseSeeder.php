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
                'phone' => '(303) 555-0148',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@calmtrailbehavior.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0148',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coaches@calmtrailbehavior.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0148',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Calmtrail Behavior Studio',
            'company_phone' => '(303) 555-0148',
            'company_email' => 'hello@calmtrailbehavior.example',
            'whatsapp' => '13035550148',
            'service_area' => 'Boulder, Denver, Longmont, Louisville & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Behavior Consult Hour', 'sku' => 'BHV-CONSULT', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Follow-Up Session', 'sku' => 'BHV-FU', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Virtual Progress Check', 'sku' => 'BHV-VIRT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Clicker & Treat Kit', 'sku' => 'SUP-CLK', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 60],
            ['name' => 'Muzzle Fit Loaner', 'sku' => 'EQ-MUZ', 'category' => 'equipment', 'unit_cost' => 5, 'unit_price' => 18, 'stock_qty' => 20],
            ['name' => 'Camera Review Pack', 'sku' => 'SUP-CAM', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Homework Print Pack', 'sku' => 'DOC-HW', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Puppy Enrichment Bundle', 'sku' => 'SUP-PUP', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 48, 'stock_qty' => 35],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Morales', 'email' => 'ava@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1400 Pearl St'],
            ['name' => 'Jonah Reed', 'email' => 'jonah@flatironpets.com', 'phone' => '(303) 555-3310', 'company' => 'Flatiron Pets Daycare', 'city' => 'Louisville', 'state' => 'CO', 'zip' => '80027', 'address' => '800 Main St'],
            ['name' => 'Priya Chen', 'email' => 'ops@denverdogwalk.co', 'phone' => '(303) 555-3399', 'company' => 'Denver Dog Walk Co', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2500 Larimer St'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Longmont', 'state' => 'CO', 'zip' => '80501', 'address' => '400 Main St'],
            ['name' => 'Grace Kim', 'email' => 'grace@peakvet.org', 'phone' => '(303) 555-3177', 'company' => 'Peak Valley Vet', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80304', 'address' => '2900 Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Reactivity — leash lunging on Pearl', 'service_type' => 'reactivity', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 740],
            ['customer' => 1, 'title' => 'Puppy plan — Flatiron daycare clients', 'service_type' => 'puppy', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Feline litter — multi-cat home', 'service_type' => 'feline', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 520],
            ['customer' => 3, 'title' => 'Separation — camera protocol', 'service_type' => 'separation', 'status' => 'completed', 'sq_ft' => 5, 'quoted_amount' => 860, 'final_amount' => 840],
            ['customer' => 4, 'title' => 'Multi-pet — dog/cat conflict', 'service_type' => 'multipet', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 720, 'final_amount' => 700],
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
                    'notes' => 'Seeded demo job for Calmtrail ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Consult — Ava Morales reactivity'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Follow-up — Flatiron puppy plan'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'follow_up',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Management Comes Before Fancy Cues',
                'excerpt' => 'Distance and setup beat hero moments.',
                'cover' => 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Calmtrail starts with reducing rehearsals of the problem so training has a chance to stick.",
            ],
            [
                'title' => 'Reading Reactivity Without Labeling Dogs Bad',
                'excerpt' => 'Triggers are information, not moral failure.',
                'cover' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We map threshold distances and body language so owners stop waiting for a blow-up to act.",
            ],
            [
                'title' => 'When to Loop In Your Veterinarian',
                'excerpt' => 'Pain and medical issues masquerade as behavior.',
                'cover' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every Calmtrail intake asks for recent exams — we will not train through untreated discomfort.",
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
            ['category' => 'issues', 'title' => 'Walks still explode after week one', 'body' => "1. Review distance goals in the homework pack.
2. Shorten routes temporarily.
3. Send a fresh video clip.
4. Book a virtual progress check."],
            ['category' => 'issues', 'title' => 'Cat litter regression overnight', 'body' => "Confirm litter cleanliness, medical visit, and recent household changes. Revisit the environment map before adding new litter boxes."],
            ['category' => 'guides', 'title' => 'Owner prep for first behavior consult', 'body' => "1. Film two short clips of the issue.
2. List current management already tried.
3. Note other pets and schedules.
4. Clear a calm room for coaching."],
            ['category' => 'guides', 'title' => 'From intake to fade-out', 'body' => "Video intake.
Consult.
Homework week.
Progress check.
Fade supports.
Close case notes."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a behavior case.
3. Schedule consults and follow-ups.
4. Track kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Muzzle loaner still checked out', 'body' => "Return gear on completed cases. Adjust stock after count. Close open equipment holds."],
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
