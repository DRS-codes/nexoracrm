<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Lead;

class LeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leads = [
            [
                'owner_id' => 1,
                'source_id' => 1,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'company_name' => 'Acme Corp',
                'email' => 'john.doe@acmecorp.com',
                'phone' => '1234567890',
                'title' => 'CEO',
                'website' => 'https://www.acmecorp.com',
                'industry' => 'Technology',
                'company_size' => 500,
                'budget' => 100000.00,
                'score' => 80,
                'status' => 'new',
                'notes' => 'Interested in our enterprise solutions.',
                'metadata' => ['preferred_contact_time' => 'afternoon', 'source_details' => 'Referred by a partner'],
            ],
            [
                'owner_id' => 1,
                'source_id' => 1,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'company_name' => 'Acme Corp',
                'email' => 'john1.doe@acmecorp.com',
                'phone' => '1234567890',
                'title' => 'CEO',
                'website' => 'https://www.acmecorp.com',
                'industry' => 'Technology',
                'company_size' => 500,
                'budget' => 100000.00,
                'score' => 80,
                'status' => 'new',
                'notes' => 'Interested in our enterprise solutions.',
                'metadata' => ['preferred_contact_time' => 'afternoon', 'source_details' => 'Referred by a partner'],
            ],
            [
                'owner_id' => 1,
                'source_id' => 1,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'company_name' => 'Acme Corp',
                'email' => 'john3.doe@acmecorp.com',
                'phone' => '1234567890',
                'title' => 'CEO',
                'website' => 'https://www.acmecorp.com',
                'industry' => 'Technology',
                'company_size' => 500,
                'budget' => 100000.00,
                'score' => 80,
                'status' => 'new',
                'notes' => 'Interested in our enterprise solutions.',
                'metadata' => ['preferred_contact_time' => 'afternoon', 'source_details' => 'Referred by a partner'],
            ],
            
        ];

        foreach ($leads as $lead) {
            Lead::create($lead);
        }
    }
}
