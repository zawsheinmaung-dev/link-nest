<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class Experience extends Model
{
    /** @use HasFactory<\Database\Factories\ExperienceFactory> */
    use HasFactory;
    protected $fillable = [
        'company_name',
        'start_date',
        'end_date',
        'description',
    ];

    #[Override]
    protected function casts()
    {
        return[
            'start_date'=>'date:Y-m-d',
            'end_date'=>'date:Y-m-d',
        ];
    }
}
