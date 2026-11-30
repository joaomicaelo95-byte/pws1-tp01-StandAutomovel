<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'slug', 'pais', 'descricao'])]
class Marca extends Model
{
    public function viaturas(): HasMany
    {
        return $this->hasMany(Viatura::class);
    }
}
