<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FaqFeedback extends Model
{
    protected $fillable = ['faq_id', 'vote', 'visitor_token'];

    public function faq(): BelongsTo
    {
        return $this->belongsTo(Faq::class);
    }
}
