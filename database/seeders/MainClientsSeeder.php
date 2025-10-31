<?php

namespace Database\Seeders;

use App\Models\ClientTender;
use App\Models\Tender;
use App\Models\TenderProduct;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MainClientsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = DB::table('client_tender')
            ->select(['client_id', 'tender_id'])
            ->where('main_client', '=', '1')
            ->get();

        foreach ($clients as $client) {
            $tender = Tender::find($client->tender_id);
            $tender->main_client_id = $client->client_id;
            $tender->save();
        }
    }
}
