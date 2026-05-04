<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Activity;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activities = [
            [
                'lead_id' => 1,
                'deal_id' => 1,
                'user_id' => 1,
                'type' => 'call',
                'subject' => 'Follow up call with lead',
                'description' => 'Discussed product features and pricing.',
                'status' => 'done',
                'due_at' => now()->addDays(2),
                'completed_at' => now(),
            ],
            [
                'lead_id' => 2,
                'deal_id' => null,
                'user_id' => 2,
                'type' => 'email',
                'subject' => 'Send proposal to lead',
                'description' => 'Sent proposal for software development services.',
                'status' => 'open',
                'due_at' => now()->addDays(5),
            ],
            [
                'lead_id' => 3,
                'deal_id' => 2,
                'user_id' => 3,
                'type' => 'meeting',
                'subject' => 'Product demo with lead',
                'description' => 'Scheduled a demo to showcase product features.',
                'status' => 'open',
                'due_at' => now()->addDays(3),
            ],
        ];

        foreach ($activities as $activity) {
            Activity::create($activity);
        }
    }
}
