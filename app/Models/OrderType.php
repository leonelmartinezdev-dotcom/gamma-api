<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

#[Table(timestamps: false)]
#[Fillable(['name', 'description', 'color', 'active'])]
class OrderType extends Model
{

    public const MAINTENANCE = 'mantenimiento';
    public const PURCHASE = 'compra';


    #[Override]
    protected function casts()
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
