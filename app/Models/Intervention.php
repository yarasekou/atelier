<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['client_id', 'user_id', 'title', 'description', 'intervention_date', 'status'])]
class Intervention extends Model
{
    use HasFactory;

    // Une intervention appartient à un client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Une intervention appartient à un artisan (user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}