<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\Tender;
use App\Models\TenderProduct;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FilamentPricePlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //to calculate filament prices. do not forget to change column type from string to decimal
//        Tender::chunk(2000, function ($tenders) {
//            foreach($tenders as $tender){
//                $tender->filament_price_plan = $tender->price_plan * $tender->from_total_price_plan / 100;
//                $tender->filament_price_fact = (double)$tender->price_fact * $tender->from_total_price_fact / 100;
//                $tender->save();
//            }
//        });


//        Tender::chunk(2000, function ($tenders) {
//            foreach ($tenders as $tender) {
//                if ($tender->unit_quantity_plan)
//                    $tender->unit_price_plan = (double)($tender->filament_price_plan / $tender->unit_quantity_plan);
//
//                if ($tender->unit_quantity_fact)
//                    $tender->unit_price_fact = (double)($tender->filament_price_fact / $tender->unit_quantity_fact);
//
//                $tender->save();
//            }
//        });

        Tender::chunk(2000, function ($tenders) {
            foreach ($tenders as $tender) {
                $tender->unit_quantity_plan = $this->getUnitQuantityPlan($tender);
                $tender->unit_quantity_fact = $this->getUnitQuantityFact($tender);
                $tender->save();


            }
        });
    }

    public function getUnitQuantityPlan($tender)
    {
        $tenderProducts = $tender->tenderProducts()->get();
        $quantity = 0;

        foreach ($tenderProducts as $item) {
            if ($item->unit === 'Штука') {
                $quantity += $item->quantity;
            }
        }

        return $quantity;
    }

    public function getUnitQuantityFact($tender)
    {
        $closedTenderProducts = $tender->closedProducts()->get();
        $quantity = 0;

        foreach ($closedTenderProducts as $item) {
            $quantity += $item->quantity;
        }
        //filament_unit_count_plan

        return $quantity;
    }
}
