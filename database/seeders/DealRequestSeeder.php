<?php

namespace Database\Seeders;

use App\Models\DealRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class DealRequestSeeder extends Seeder
{
    public function run(): void
    {
        $buyer = User::where('role_id', 3)->first();
        if (!$buyer) return;

        $requests = [
            [
                'title'       => 'Looking for a budget laptop for school',
                'description' => 'Need a reliable laptop for university work. Should handle Office suite and light browsing. Prefer new but open to refurbished.',
                'budget'      => 35000,
                'deadline'    => now()->addDays(14)->toDateString(),
                'category_id' => 1,
                'status'      => 'open',
            ],
            [
                'title'       => 'Need a graphic designer for logo',
                'description' => 'Starting a small business and need a clean, modern logo. Will provide brief. Need 3 concepts to choose from.',
                'budget'      => 5000,
                'deadline'    => now()->addDays(7)->toDateString(),
                'category_id' => 8,
                'status'      => 'open',
            ],
            [
                'title'       => 'Wholesale cooking oil supplier',
                'description' => 'Looking for a supplier of 20L cooking oil tins for a small restaurant. Need consistent supply monthly.',
                'budget'      => 15000,
                'deadline'    => now()->addDays(5)->toDateString(),
                'category_id' => 4,
                'status'      => 'open',
            ],
        ];

        foreach ($requests as $data) {
            DealRequest::create(array_merge($data, ['user_id' => $buyer->id]));
        }
    }
}
