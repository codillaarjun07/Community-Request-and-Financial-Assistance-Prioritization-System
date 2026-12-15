<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterList extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'monthly_income' => 'decimal:2',
            'socio_economic_score' => 'decimal:2',
            'ai_priority_score' => 'decimal:2',
        ];
    }

    public function application()
    {
        return $this->belongsTo(BeneficiaryApplication::class, 'beneficiary_application_id');
    }

    public function classification()
    {
        return $this->belongsTo(Classification::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function beneficiaries()
    {
        return $this->hasMany(Beneficiary::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
