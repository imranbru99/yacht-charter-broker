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
                'phone' => '(954) 555-1404',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@azurekeelyachts.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(954) 555-1404',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@azurekeelyachts.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(954) 555-1404',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Azurekeel Yacht Brokers',
            'company_phone' => '(954) 555-1404',
            'company_email' => 'hello@azurekeelyachts.example',
            'whatsapp' => '19545551404',
            'service_area' => 'Fort Lauderdale, South Florida yacht clients & US charter clubs',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Charter Brief', 'sku' => 'AK-BRIEF', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Marina Desk', 'sku' => 'AK-MAR', 'category' => 'service', 'unit_cost' => 130, 'unit_price' => 720, 'stock_qty' => 999],
            ['name' => 'Crew Stack', 'sku' => 'AK-CREW', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Charter Itinerary', 'sku' => 'AK-PLAN', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Provisioning Routing', 'sku' => 'AK-PROV', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Galley Credit Pack', 'sku' => 'AK-GAL', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 32],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'AK-INS', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Charter-Week Support Day', 'sku' => 'AK-SUP', 'category' => 'service', 'unit_cost' => 38, 'unit_price' => 180, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Victoria Hale', 'email' => 'victoria@example.com', 'phone' => '(954) 555-3701', 'company' => null, 'city' => 'Fort Lauderdale', 'state' => 'FL', 'zip' => '33301', 'address' => '401 E Las Olas Blvd'],
            ['name' => 'James Ortega', 'email' => 'james@soflayacht.example', 'phone' => '(954) 555-3710', 'company' => 'SoFla Yacht Club Friends', 'city' => 'Hollywood', 'state' => 'FL', 'zip' => '33019', 'address' => '300 Hollywood Blvd'],
            ['name' => 'Nina Patel', 'email' => 'ops@marinanet.example', 'phone' => '(561) 555-3799', 'company' => 'Marina Travel Net', 'city' => 'Boca Raton', 'state' => 'FL', 'zip' => '33432', 'address' => '225 NE Mizner Blvd'],
            ['name' => 'Chris Donovan', 'email' => 'chris.donovan@example.com', 'phone' => '(954) 555-3788', 'company' => null, 'city' => 'Fort Lauderdale', 'state' => 'FL', 'zip' => '33316', 'address' => '801 Seabreeze Blvd'],
            ['name' => 'Amelia Ruiz', 'email' => 'amelia@crewvoyage.example', 'phone' => '(305) 555-3777', 'company' => 'Crew Voyage League', 'city' => 'Miami', 'state' => 'FL', 'zip' => '33131', 'address' => '1001 Brickell Bay Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 10, 'quoted_amount' => 480],
            ['customer' => 1, 'title' => 'Marina - SoFla Yacht', 'service_type' => 'marina', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Itinerary - Marina Net', 'service_type' => 'itinerary', 'status' => 'quoted', 'sq_ft' => 7, 'quoted_amount' => 520],
            ['customer' => 3, 'title' => 'Crew - Donovan', 'service_type' => 'crew', 'status' => 'completed', 'sq_ft' => 9, 'quoted_amount' => 980, 'final_amount' => 980],
            ['customer' => 4, 'title' => 'Provision - Crew Voyage', 'service_type' => 'provision', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 220, 'final_amount' => 220],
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
                    'notes' => 'Seeded demo job for Azurekeel ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Marina - SoFla Yacht'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'marina',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Charter Briefs Need Marina Windows on Day One',
                'excerpt' => 'A vague vessel list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1599799177230-4f0f5f4d8d0e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Azurekeel keeps slip slots and crew holds on one Fort Lauderdale board.",
            ],
            [
                'title' => 'Charter Itineraries Fail Without Weather Buffer Times',
                'excerpt' => 'An island name alone is not a yacht plan.',
                'cover' => 'https://images.unsplash.com/photo-1606914501449-5a96b6afe5b0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Itinerary jobs attach meal windows before marina legs.",
            ],
            [
                'title' => 'Provisioning Kits Need Hand-Off Calendars',
                'excerpt' => 'Group chats lose galley counts.',
                'cover' => 'https://images.unsplash.com/photo-1516714435131-44d6b64dc6a2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Provision jobs publish pickup windows per charter day.",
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
            ['category' => 'issues', 'title' => 'Crew hold expired after flights booked', 'body' => "Open the crew stack, rebook the captain brief, then rebalance marina legs."],
            ['category' => 'issues', 'title' => 'LOA note missing mid-planning', 'body' => "Pull the marina desk, republish dock contacts, then update crew call times."],
            ['category' => 'guides', 'title' => 'First yacht charter brief checklist', 'body' => "1. List vessel class and season.
2. Note party size.
3. Share crew priorities.
4. Flag provisioning budget band."],
            ['category' => 'guides', 'title' => 'From brief to cast-off dawn', 'body' => "Brief.
Marina desk.
Crew stack.
Charter itinerary.
Provisioning.
Charter-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create charters.
3. Schedule briefs.
4. Track galley packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: charters, inventory, invoices, scheduling.
Staff: booking status and client updates."],
            ['category' => 'troubleshoot', 'title' => 'Galley inventory shows zero mid-season', 'body' => "Reconcile issued packs against open charters, restock, and pause add-ons until counts match."],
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
