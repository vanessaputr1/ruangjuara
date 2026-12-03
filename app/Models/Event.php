<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organizer_id',
        'admin_id',
        'category_id',
        'event_type_id',
        'title',
        'slug',
        'description',
        'poster',
        'fee_type',
        'registration_fee',
        'total_prize',
        'deadline',
        'registration_link',
        'guidebook_link',
        'requirements',
        'contact',
        'publication_status',
        'is_featured',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'registration_fee' => 'decimal:2',
            'is_featured' => 'boolean',
        ];
    }

    // Scope untuk kegiatan yang tayang di halaman publik
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('publication_status', 'published');
    }

    public function getIsClosedAttribute(): bool
    {
        return $this->deadline->isPast();
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class, 'organizer_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class, 'event_type_id');
    }

    public function educationLevels(): BelongsToMany
    {
        return $this->belongsToMany(EducationLevel::class, 'event_education_levels', 'event_id', 'education_level_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'event_tag', 'event_id', 'tag_id');
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(EventTimeline::class, 'event_id')->orderBy('start_date');
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class, 'event_id');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class, 'event_id')->latestOfMany();
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'event_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'event_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(EventStatusHistory::class, 'event_id')->latest();
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(EventClick::class, 'event_id');
    }
}