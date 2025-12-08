<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'description',
        'content',
        'category_id',
        'program_type',
        'budget',
        'target_beneficiaries',
        'current_beneficiaries',
        'start_date',
        'end_date',
        'registration_link',
        'requirements',
        'documents_needed',
        'contact_person',
        'contact_phone',
        'contact_email',
        'location',
        'status',
        'featured_image',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'meta'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'meta' => 'array',
        'budget' => 'decimal:2',
        'target_beneficiaries' => 'integer',
        'current_beneficiaries' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->title);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
