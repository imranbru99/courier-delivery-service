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
                'phone' => '(206) 555-0614',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@swiftpocketcourier.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0614',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@swiftpocketcourier.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0614',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftpocket Courier',
            'company_phone' => '(206) 555-0614',
            'company_email' => 'hello@swiftpocketcourier.example',
            'whatsapp' => '12065550614',
            'service_area' => 'Seattle, Bellevue, Redmond, Tacoma & Eastside corridors',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Same-Day Run — Base', 'sku' => 'CR-SD', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Scheduled Loop — Weekly', 'sku' => 'CR-LOOP', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Medical Specimen Run', 'sku' => 'CR-MED', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Legal Drop — Priority', 'sku' => 'CR-LEG', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Courier Bag Kit', 'sku' => 'SUP-BAG', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Scanner Day Credit', 'sku' => 'EQ-SCN', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Cooler Pack Credit', 'sku' => 'SUP-COL', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Multi-Stop Block (5)', 'sku' => 'CR-MS', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Park', 'email' => 'lena@example.com', 'phone' => '(206) 555-7401', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98104', 'address' => '100 Yesler Way'],
            ['name' => 'Omar Hassan', 'email' => 'omar@nwclinics.example', 'phone' => '(206) 555-7410', 'company' => 'NW Clinics Lab', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 108th Ave'],
            ['name' => 'Julia Reed', 'email' => 'ops@pikelegal.org', 'phone' => '(206) 555-7499', 'company' => 'Pike Legal LLP', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '1201 3rd Ave'],
            ['name' => 'Theo Miles', 'email' => 'theo.miles@example.com', 'phone' => '(206) 555-7488', 'company' => null, 'city' => 'Redmond', 'state' => 'WA', 'zip' => '98052', 'address' => '16000 NE 36th'],
            ['name' => 'Sara Cho', 'email' => 'sara@eastsideoffices.example', 'phone' => '(425) 555-7477', 'company' => 'Eastside Offices Co', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98005', 'address' => '3000 148th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Same-day — Park documents', 'service_type' => 'sameday', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 45],
            ['customer' => 1, 'title' => 'Medical specimen — NW Clinics', 'service_type' => 'medical', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 65],
            ['customer' => 2, 'title' => 'Legal drop — Pike Legal', 'service_type' => 'legal', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 55],
            ['customer' => 3, 'title' => 'Multi-stop — Eastside Offices', 'service_type' => 'multistop', 'status' => 'completed', 'sq_ft' => 5, 'quoted_amount' => 120, 'final_amount' => 120],
            ['customer' => 4, 'title' => 'Scheduled loop — Miles packets', 'service_type' => 'scheduled', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 220, 'final_amount' => 220],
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
                    'notes' => 'Seeded demo job for Swiftpocket ERP.',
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
            ['title' => 'Pickup — Lena Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Lab drop — NW Clinics'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Chain-of-Custody Is Not Optional for Specimens',
                'excerpt' => 'Signatures beat screenshots alone.',
                'cover' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1200&q=80',
                'body' => "Swiftpocket logs pickup time, cooler status, and lab receipt on every medical run.",
            ],
            [
                'title' => 'Eastside Multi-Stops Need Stop-Level POD',
                'excerpt' => 'One blurry photo for five stops fails audits.',
                'cover' => 'https://images.unsplash.com/photo-1580674285054-bed31e145f59?auto=format&fit=crop&w=1200&q=80',
                'body' => "We capture per-stop signatures so Bellevue routes stay defensible.",
            ],
            [
                'title' => 'Scheduled Loops Protect Weekly Packets',
                'excerpt' => 'Reserve the rider.',
                'cover' => 'https://images.unsplash.com/photo-1578574577315-52ac1753fb67?auto=format&fit=crop&w=1200&q=80',
                'body' => "Loops lock capacity so recurring office drops are not bumped by last-minute rushes.",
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
            ['category' => 'issues', 'title' => 'Recipient unavailable at drop', 'body' => "1. Attempt recontact.
2. Photo door tag.
3. Reschedule stop.
4. Update invoice if wait exceeds free time."],
            ['category' => 'issues', 'title' => 'Cooler temp note missing on medical run', 'body' => "Hold lab handoff, check pack integrity, log temperature, and escalate to manager."],
            ['category' => 'guides', 'title' => 'Prep a legal document courier drop', 'body' => "1. Seal the envelope.
2. Name the recipient.
3. Share suite access.
4. Confirm court deadlines."],
            ['category' => 'guides', 'title' => 'From booking to POD close', 'body' => "Book.
Pickup signature.
Transit.
Delivery photo.
Invoice.
Payment."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create courier jobs.
3. Schedule pickups.
4. Track bags and scanners.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: runs, inventory, invoices, scheduling.
Staff: route updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Scanner inventory shows none mid-route', 'body' => "Check units checked out to open runs. Return idle scanners. Reorder if under threshold."],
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
