<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debtor extends Model
{
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn () => "{$this->fname} {$this->lname}");
    }

    protected function address(): Attribute
    {
        return Attribute::get(
            fn () => "{$this->barangay}, {$this->town}, {$this->province}"
        );
    }
}