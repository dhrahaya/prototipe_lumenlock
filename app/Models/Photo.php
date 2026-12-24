<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $guarded = [];
    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
}
