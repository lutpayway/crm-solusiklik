<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClientDeal;
use App\Models\Lead;
use App\Models\User;
use Faker\Factory as Faker;

class ClientDealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        // Get hot leads that don't have deals
        $hotLeads = Lead::where('status', 'hot')->get();
        
        // Group leads by division
        $leadsByDivision = $hotLeads->groupBy('division_id');
        
        foreach ($leadsByDivision as $divisionId => $leads) {
            // Get sales users for this division
            $salesUsers = User::where('division_id', $divisionId)
                              ->whereIn('role', ['admin', 'agent'])
                              ->get();
            
            if ($salesUsers->isEmpty()) continue;
            
            // Create deals for about 70% of hot leads
            $leadsToConvert = $leads->random(max(1, intval($leads->count() * 0.7)));
            
            foreach ($leadsToConvert as $lead) {
                $sales = $salesUsers->random();
                
                // Base omzet 50jt - 2M
                $omzet = $faker->numberBetween(50, 2000) * 1000000;
                
                ClientDeal::create([
                    'lead_id' => $lead->id,
                    'pembelian_barang' => $lead->kebutuhan ?? 'Ekskavator',
                    'nominal_omzet' => $omzet,
                    'metode_pembayaran' => $faker->randomElement(['full_payment', 'termin', 'termin']),
                    'tanggal_transaksi' => $faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
                    'sales_id' => $sales->id,
                    'division_id' => $divisionId,
                ]);
            }
        }
    }
}
