<?php

namespace App\Models;

use App\Enums\ContactMessageStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageContact extends Model
{
    use HasFactory;

    protected $table = 'messages_contact';

    protected $fillable = [
        'nom',
        'telephone',
        'email',
        'objet',
        'message',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'statut' => ContactMessageStatus::class,
        ];
    }

    public function scopeNonLu(Builder $query): Builder
    {
        return $query->where('statut', ContactMessageStatus::NonLu->value);
    }
}
