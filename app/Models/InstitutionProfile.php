<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionProfile extends Model
{
    protected $fillable = [
        'name', 'tagline', 'rector_name', 'rector_title', 'rector_quote',
        'vision_title', 'vision_text', 'mission_items', 'address', 'email',
        'phone', 'whatsapp', 'hours_weekday', 'hours_saturday', 'accreditation',
    ];

    protected function casts(): array
    {
        return ['mission_items' => 'array'];
    }
}
