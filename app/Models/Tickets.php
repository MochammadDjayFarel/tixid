<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use User;

class Tickets extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'schedules_id', 'promo_id', 'rows_of_seates', 'quantity', 'total_price', 'actived', 'service_fee', 'hour',
    ];

    protected function casts(): array
    {
        return[
            'rows_of_seates' => 'array'
        ];
    }

    public function ticketPayment()
    {
        return $this->hasOne(TicketPayment::class, 'ticket_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedules_id');
    }
    public function promo()
    {
        return $this->belongsTo(Promo::class, 'promo_id');
    }

}
