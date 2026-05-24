<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;
use App\Models\User;
use Faker\Factory as Faker;

class LeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $statuses = array_keys(Lead::STATUS_LABELS);
        $kebutuhan = [
            'Ekskavator PC200', 'Bulldozer D85', 'Dump Truck 10 Roda', 
            'Genset 100KVA', 'Genset 500KVA', 'Crane 25 Ton', 
            'Wheel Loader WA380', 'Mobil Operasional 4x4', 'Forklift 5 Ton'
        ];
        $sumber = ['Facebook Ads', 'Google Ads', 'Referensi', 'Website Form', 'Direct Call', 'Pameran'];

        // Get users to assign as creators (admins and agents)
        $users = User::whereIn('role', ['admin', 'agent'])->get();

        for ($i = 0; $i < 50; $i++) {
            $user = $users->random();
            
            Lead::create([
                'name' => $faker->name,
                'whatsapp' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
                'instansi' => $faker->company,
                'domisili' => $faker->city,
                'kebutuhan' => $faker->randomElement($kebutuhan),
                'status' => $faker->randomElement($statuses),
                'sumber' => $faker->randomElement($sumber),
                'division_id' => $user->division_id,
                'created_by' => $user->id,
                'created_at' => $faker->dateTimeBetween('-3 months', 'now'),
            ]);
        }

        // Ensure we have some 'hot' leads for deals
        $hotUsers = User::whereIn('role', ['admin', 'agent'])->get();
        for ($i = 0; $i < 20; $i++) {
            $user = $hotUsers->random();
            
            Lead::create([
                'name' => $faker->name . ' (Hot Prospect)',
                'whatsapp' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
                'instansi' => $faker->company,
                'domisili' => $faker->city,
                'kebutuhan' => $faker->randomElement($kebutuhan),
                'status' => 'hot',
                'sumber' => $faker->randomElement($sumber),
                'division_id' => $user->division_id,
                'created_by' => $user->id,
                'created_at' => $faker->dateTimeBetween('-3 months', 'now'),
            ]);
        }
    }
}
