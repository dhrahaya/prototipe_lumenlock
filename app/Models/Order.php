<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];
    public function photo() { return $this->belongsTo(Photo::class); }
    public function buyer() { return $this->belongsTo(User::class, 'buyer_id'); }
}
