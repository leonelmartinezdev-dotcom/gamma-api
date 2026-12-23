<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

#[Table(timestamps: false)]
#[Fillable(['name', 'color', 'active'])]
class OrderStatus extends Model
{

    public const PENDING = 'pendiente';
    public const APPROVED = 'aprobado';
    public const REJECTED = 'rechazado';

    #[Override]
    protected function casts(): array
    {
        return [
            'active' => 'boolean'
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
