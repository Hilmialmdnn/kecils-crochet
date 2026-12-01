<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CustomRequest extends Model
{
    protected $guarded = [];
    const STATUSES = ['baru' => 'Baru', 'dibahas' => 'Sedang dibahas', 'deal' => 'Deal', 'selesai' => 'Selesai', 'batal' => 'Batal'];
}
