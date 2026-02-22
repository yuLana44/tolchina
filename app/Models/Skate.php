<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skate extends Model
{
    protected $fillable = ['skate_model_id', 'size', 'quantity'];

    public function model(): BelongsTo
    {
        return $this->belongsTo(SkateModel::class, 'skate_model_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'skate_id');
    }
}
