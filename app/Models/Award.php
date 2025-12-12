<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'organization',
        'type',
        'awarded_at',
        'location',
        'image',
        'url',
        'order',
        'is_featured',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'awarded_at' => 'date',
        'is_featured' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Scope pour obtenir les distinctions en vedette
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope pour trier par ordre personnalisé
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('awarded_at', 'desc');
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Obtenir le libellé du type
     */
    public function getTypeLabel()
    {
        $labels = [
            'hackathon' => 'Hackathon',
            'competition' => 'Compétition',
            'certification' => 'Certification',
            'prize' => 'Prix',
            'other' => 'Autre',
        ];

        return $labels[$this->type] ?? 'Autre';
    }
}
