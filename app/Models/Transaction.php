<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Transaction extends Model
{
    use HasFactory;

    // Campos que podem ser preenchidos via mass assignment
    protected $fillable = [
        'description',
        'category_id',
        'type',
        'amount',
        'date',
    ];

    // Casts para que campos sejam tratados corretamente
    protected $casts = [
        'date' => 'date', // garante que o campo 'date' seja convertido em Carbon
        'amount' => 'float',
    ];

    /**
     * Relacionamento com a categoria
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
