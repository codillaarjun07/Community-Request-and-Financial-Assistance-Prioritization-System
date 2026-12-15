<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'share_amount' => 'decimal:2',
            'priority_score' => 'decimal:2',
        ];
    }

    public function allotment()
    {
        return $this->belongsTo(Allotment::class);
    }

    public function masterList()
    {
        return $this->belongsTo(MasterList::class);
    }

    public function application()
    {
        return $this->belongsTo(BeneficiaryApplication::class, 'beneficiary_application_id');
    }

    public function distribution()
    {
        return $this->hasOne(Distribution::class);
    }
}
