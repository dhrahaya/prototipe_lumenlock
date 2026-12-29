<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];
    protected $casts = ['expires_at' => 'datetime'];
    public function photo() { return $this->belongsTo(Photo::class); }
    public function tx(): string { return sprintf('TX-2026-%04d', $this->id); }
}
