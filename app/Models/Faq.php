<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Faq extends Model
{
    protected $fillable = [
        'faq_category_id', 'question', 'slug', 'answer', 'status',
        'sort_order', 'view_count', 'helpful_yes', 'helpful_no',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'view_count' => 'integer',
            'helpful_yes' => 'integer',
            'helpful_no' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $faq) {
            if (empty($faq->slug)) {
                $base = Str::slug($faq->question);
                $slug = $base ?: 'faq';
                $i = 1;
                while (static::where('slug', $slug)->where('id', '!=', $faq->id)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $faq->slug = $slug;
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(FaqCategory::class, 'faq_category_id');
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(FaqFeedback::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
