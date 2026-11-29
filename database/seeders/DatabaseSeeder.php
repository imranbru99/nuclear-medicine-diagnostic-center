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
                'phone' => '(602) 555-0413',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tracerwellnm.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0413',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@tracerwellnm.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0413',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Tracerwell Nuclear Medicine',
            'company_phone' => '(602) 555-0413',
            'company_email' => 'hello@tracerwellnm.example',
            'whatsapp' => '16025550413',
            'service_area' => 'Phoenix, Scottsdale, Tempe & Valley of the Sun',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'PET/CT Study', 'sku' => 'NM-PET', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 2100, 'stock_qty' => 999],
            ['name' => 'Bone Scan Study', 'sku' => 'NM-BONE', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Thyroid Uptake/Scan', 'sku' => 'NM-THY', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Renal MAG3 Study', 'sku' => 'NM-REN', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 560, 'stock_qty' => 999],
            ['name' => 'Gastric Emptying Study', 'sku' => 'NM-GAS', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 490, 'stock_qty' => 999],
            ['name' => 'Therapy Coordination Visit', 'sku' => 'NM-THR', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'FDG Dose Reservation', 'sku' => 'ISO-FDG', 'category' => 'inventory', 'unit_cost' => 350, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Lead Syringe Shield', 'sku' => 'SUP-SHD', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dr. Owen Blake', 'email' => 'owen@desertonco.example', 'phone' => '(602) 555-3301', 'company' => 'Desert Oncology', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85013', 'address' => '500 W Thomas'],
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(602) 555-3310', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7373 E Indian School'],
            ['name' => 'Luis Ortega', 'email' => 'ops@tempeendo.org', 'phone' => '(602) 555-3399', 'company' => 'Tempe Endocrine Clinic', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '200 E 5th St'],
            ['name' => 'Hannah Price', 'email' => 'hannah.price@example.com', 'phone' => '(602) 555-3188', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '4747 N 7th St'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan@valleyrefer.example', 'phone' => '(602) 555-3177', 'company' => 'Valley Referral Desk', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '1 N Central Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'PET/CT staging — Desert Oncology', 'service_type' => 'pet_ct', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 6300],
            ['customer' => 1, 'title' => 'Bone scan — Maya Chen', 'service_type' => 'bone_scan', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 520],
            ['customer' => 2, 'title' => 'Thyroid uptake block — Tempe Endocrine', 'service_type' => 'thyroid', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 2880],
            ['customer' => 3, 'title' => 'Gastric emptying — Hannah Price', 'service_type' => 'gastric', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 490, 'final_amount' => 490],
            ['customer' => 4, 'title' => 'Therapy coord — Valley Referral', 'service_type' => 'therapy_coord', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 175, 'final_amount' => 175],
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
                    'notes' => 'Seeded demo job for Tracerwell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'PET/CT — Desert Oncology'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pet',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Bone scan injection — Maya Chen'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'injection',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Isotope Windows Are the Real Schedule',
                'excerpt' => 'Camera time without dose arrival is fiction.',
                'cover' => 'https://images.unsplash.com/photo-1530497610245-94d3c16cda28?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tracerwell ties radiopharmacy ETAs to the study job so Phoenix slots stay honest.",
            ],
            [
                'title' => 'FDG Prep Without Mixed Messages',
                'excerpt' => 'Conflicting fasting notes create wasted doses.',
                'cover' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1200&q=80',
                'body' => "Prep instructions and reminders share one text from the ERP.",
            ],
            [
                'title' => 'Delayed Imaging Needs a Linked Appointment',
                'excerpt' => 'Bone scans fail when return times are oral only.',
                'cover' => 'https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=1200&q=80',
                'body' => "Injection and delayed imaging sit on the same job card.",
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
            ['category' => 'issues', 'title' => 'Dose delayed by radiopharmacy', 'body' => "1. Update ETA on the job.
2. Notify the patient.
3. Protect camera buffer.
4. Document waste risk if cancelled."],
            ['category' => 'issues', 'title' => 'Patient non-fasting for FDG PET', 'body' => "Do not inject. Reschedule with reinforced prep. Note the no-go on the study job."],
            ['category' => 'guides', 'title' => 'First PET/CT at Tracerwell', 'body' => "1. Follow FDG fasting and hydration.
2. Arrive for dose window.
3. Rest quietly after injection.
4. Ask about report timing."],
            ['category' => 'guides', 'title' => 'From order to camera time', 'body' => "Order.
Auth.
Isotope reserve.
Prep.
Injection.
Imaging.
Report.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add referring clinics/patients.
2. Create nuclear studies.
3. Schedule dose and camera windows.
4. Track isotope and shields.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: studies, inventory, invoices, scheduling.
Staff: front-desk appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'FDG reservation shows zero but a dose is inbound', 'body' => "Confirm open PET jobs holding reservations. Sync after radiopharmacy confirmation. Adjust inventory."],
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
