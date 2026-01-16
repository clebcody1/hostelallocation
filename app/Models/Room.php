<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['hostel_id', 'room_number', 'capacity'];

    public function hostel()
    {
        return $this->belongsTo(Hostel::class);
    }
    public function allocations()
{
    return $this->hasMany(Allocation::class);
}

}
