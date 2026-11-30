<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['marca_id', 'modelo', 'combustivel', 'quilometros', 'preco', 'data_matricula', 'descricao'])]
class Viatura extends Model
{
    protected function casts(): array
    {
        return ['data_matricula' => 'date'];
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }
}
