<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketComment;
use App\Enums\TicketStatus;
use App\Enums\TicketPriority;
use Illuminate\Database\Seeder;

class DemoTicketsSeeder extends Seeder
{
    public function run(): void
    {
        // Load demo users
        $admin    = User::where('email', 'admin@example.com')->first();
        $manager  = User::where('email', 'manager@example.com')->first();
        $agent1   = User::where('email', 'agent1@example.com')->first();
        $agent2   = User::where('email', 'agent2@example.com')->first();
        $customer = User::where('email', 'customer@example.com')->first();

        if (! $admin || ! $manager || ! $agent1 || ! $agent2 || ! $customer) {
            $this->command->warn('DemoTicketsSeeder: demo users not found. Run RolesAndPermissionsSeeder first.');
            return;
        }

        // ─────────────────────────────────────────
        // 1. TICKET CATEGORIES
        // ─────────────────────────────────────────
        $categories = [
            [
                'name'        => 'General Support',
                'slug'        => 'general-support',
                'description' => 'General enquiries and helpdesk issues.',
            ],
            [
                'name'        => 'Billing',
                'slug'        => 'billing',
                'description' => 'Payment issues, invoices, refunds.',
            ],
            [
                'name'        => 'Technical Issue',
                'slug'        => 'technical-issue',
                'description' => 'Bugs, errors, system failures.',
            ],
            [
                'name'        => 'Feature Request',
                'slug'        => 'feature-request',
                'description' => 'New ideas and improvements.',
            ],
        ];

        $categoryModels = [];

        foreach ($categories as $data) {
            $categoryModels[$data['slug']] = TicketCategory::firstOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        $catGeneral   = $categoryModels['general-support'];
        $catBilling   = $categoryModels['billing'];
        $catTechnical = $categoryModels['technical-issue'];
        $catFeature   = $categoryModels['feature-request'];

        // ─────────────────────────────────────────
        // 2. DEMO TICKETS
        // ─────────────────────────────────────────
        $tickets = [];

        // Ticket 1 — OPEN
        $tickets['login_issue'] = Ticket::create([
            'subject'      => 'Cannot log into my account',
            'description'  => 'I receive an “invalid credentials” error even after resetting my password.',
            'status'       => TicketStatus::Open,
            'priority'     => TicketPriority::High,
            'category_id'  => $catTechnical->id,
            'requester_id' => $customer->id,
            'assignee_id'  => $agent1->id,
        ]);

        // Ticket 2 — IN PROGRESS
        $tickets['billing_double_charge'] = Ticket::create([
            'subject'      => 'I was charged twice this month',
            'description'  => 'My billing shows two identical charges for the same period.',
            'status'       => TicketStatus::InProgress,
            'priority'     => TicketPriority::Medium,
            'category_id'  => $catBilling->id,
            'requester_id' => $customer->id,
            'assignee_id'  => $agent2->id,
        ]);

        // Ticket 3 — CLOSED
        $tickets['dark_mode_request'] = Ticket::create([
            'subject'      => 'Feature request: Add dark mode',
            'description'  => 'A dark mode option would make the UI much easier at night.',
            'status'       => TicketStatus::Closed,
            'priority'     => TicketPriority::Low,
            'category_id'  => $catFeature->id,
            'requester_id' => $customer->id,
            'assignee_id'  => $manager->id,
            'closed_at'    => now()->subHours(5),
        ]);

        // ─────────────────────────────────────────
        // 3. COMMENTS
        // ─────────────────────────────────────────
        // Ticket 1 comments
        TicketComment::create([
            'ticket_id'   => $tickets['login_issue']->id,
            'user_id'     => $customer->id,
            'body'        => 'This started happening today. Tried Chrome & Firefox.',
            'is_internal' => false,
        ]);

        TicketComment::create([
            'ticket_id'   => $tickets['login_issue']->id,
            'user_id'     => $agent1->id,
            'body'        => 'Checking logs. Looks like failed password attempts triggered a lock.',
            'is_internal' => true,
        ]);

        // Ticket 2 comments
        TicketComment::create([
            'ticket_id'   => $tickets['billing_double_charge']->id,
            'user_id'     => $agent2->id,
            'body'        => 'Billing team notified. Waiting for confirmation.',
            'is_internal' => true,
        ]);

        TicketComment::create([
            'ticket_id'   => $tickets['billing_double_charge']->id,
            'user_id'     => $agent2->id,
            'body'        => 'Hi! We’re reviewing your invoice and will update you shortly.',
            'is_internal' => false,
        ]);

        // Ticket 3 comments
        TicketComment::create([
            'ticket_id'   => $tickets['dark_mode_request']->id,
            'user_id'     => $manager->id,
            'body'        => 'Thanks for the suggestion! Dark mode is on our design roadmap.',
            'is_internal' => false,
        ]);

        $this->command->info('Demo tickets, categories & comments seeded successfully.');
    }
}
