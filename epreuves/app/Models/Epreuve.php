<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Epreuve extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'matiere',
        'filiere',
        'niveau',
        'annee',
        'file_path',
        'file_size',
        'downloads',
        'is_public',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'annee' => 'integer',
            'file_size' => 'integer',
            'downloads' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function favoredByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'epreuve_user_favorites')
            ->withTimestamps();
    }
}
