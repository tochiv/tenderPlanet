<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Tender extends Model
{
    protected $fillable = [
        'number',
        'created_at',
        'price_plan',
        'date_start',
        'date_end',
        'date_final',
        'status_id',
        'lot_id',
        'by_price_selection',
        'by_quantity_selection',
        'from_total_price',
        'from_total_quantity',
        'region',
        'dealer_flag',
        'dealer_id',
        'source_id',
        'state_id',
        'xml_id',
        'portal_status',
        'cron_flag',
        'count_filament',
        'short_number',
        'closed',
        'winner_id',
        'cron_winner',
        'price_fact',
        'ended',
        'cron_status',
        'filament_price_fact',
        'filament_price_plan'
    ];

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'client_tender')
            ->withPivot('main_client');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'tender_product')
            ->withPivot('unit', 'quantity', 'unit_price', 'total_price', 'feature', 'company_product_id', 'id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function tempProducts()
    {
        return $this->hasMany(TempProduct::class);
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class, 'dealer_id');
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function features()
    {
        return $this->hasMany(Feature::class);
    }

    public function tenderProducts()
    {
        return $this->hasMany(TenderProduct::class);
    }

    public function closedProducts()
    {
        return $this->hasMany(ClosedTenderProducts::class);
    }

    public function winner()
    {
        return $this->belongsTo(Client::class, 'winner_id');
    }

    public function counteragent()
    {
        return $this->belongsTo(Client::class, 'main_client_id');
    }

    public function scopeStatusName(Builder $query, $value)
    {
        return $query->whereHas('status', function (Builder $query) use ($value) {
            $query->where('name', $value);
        });
    }

    public function scopeTest(Builder $query, $value)
    {
        return $query->whereHas('status', function (Builder $query) use ($value) {
            $query->where('name', $value);
        });
    }

    public function scopeCreatedAtBetween(Builder $query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }
}
