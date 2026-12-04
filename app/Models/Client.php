<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'name', 'email', 'phone', 'address'])]
class Client extends Model
{
    use HasFactory;

    // Un client appartient à un seul utilisateur (l'artisan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un client peut avoir plusieurs interventions
    public function interventions()
    {
        return $this->hasMany(Intervention::class);
    }
}