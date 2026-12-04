<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Database\Factories\FacebookPostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['property_id', 'caption', 'hashtags', 'image_paths', 'status', 'scheduled_at', 'published_at', 'reach'])]
class FacebookPost extends Model
{
    /** @use HasFactory<FacebookPostFactory> */
    use BelongsToAgency, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'image_paths' => 'array',
            'scheduled_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * @return array<int, string>
     */
    public function hashtagsArray(): array
    {
        return $this->hashtags
            ? array_filter(array_map('trim', explode(',', $this->hashtags)))
            : [];
    }

    public function captionSnippet(int $length = 60): string
    {
        return Str::limit($this->caption, $length);
    }

    public function statusColor(): array
    {
        return match ($this->status) {
            'published' => ['bg' => '#E7F3EC', 'text' => '#157347'],
            'scheduled' => ['bg' => '#FDF3E2', 'text' => '#B4780D'],
            'failed' => ['bg' => '#FDECEA', 'text' => '#B42318'],
            default => ['bg' => '#F0F2F1', 'text' => '#808B86'],
        };
    }
}
