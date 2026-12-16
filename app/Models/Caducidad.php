<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Caducidad extends Model
{
    use HasFactory;

    protected $table = 'caducidades';

    protected $fillable = [
        'producto_id',
        'fecha_caducidad',
        'cantidad',
    ];

    protected function casts(): array
    {
        return [
            'fecha_caducidad' => 'date',
            'cantidad' => 'integer',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}