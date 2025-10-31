<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'short_name',
        'INN',
        'KPP',
        'OGRN',
        'address',
        'director_name',
        'director_post',
        'xml_id',
        'dealer_flag'
    ];

    public function tenders()
    {
        return $this->belongsToMany(Tender::class, 'client_tender')
            ->withPivot('main_client');
    }

    public function contacts()
    {
        return 'Здесь будут контакты';
    }
}
