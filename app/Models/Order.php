<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];
    const STATUSES = [
        'pending' => 'Menunggu pembayaran',
        'paid' => 'Sudah dibayar',
        'processing' => 'Sedang dirajut',
        'shipped' => 'Dikirim',
        'done' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    public function items() { return $this->hasMany(OrderItem::class); }
}
