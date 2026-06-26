<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalTwin extends Model
{
    protected $fillable = [

        'organisation_id',

        'risk_score',

        'compliance_score',

        'behaviour_score',

        'forecast_score',

        'readiness_score'
    ];
}