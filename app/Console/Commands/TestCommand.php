<?php

namespace App\Console\Commands;

use App\Models\Tender;
use Illuminate\Console\Command;

class TestCommand extends Command
{

    protected $signature = 'app:test';

    public function handle()
    {
        $res = Tender::where('number', '0102200001623001515')->first()->clients;
        print json_encode($res, 256);
    }
}
