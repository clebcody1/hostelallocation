<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hostel extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'location', 'type'];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
    public function allocations()
{
    return $this->hasMany(Allocation::class);
}

}
