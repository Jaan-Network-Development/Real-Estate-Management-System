<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Database\Factories\FacebookAccountFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['page_name', 'follower_count', 'connected'])]
class FacebookAccount extends Model
{
    /** @use HasFactory<FacebookAccountFactory> */
    use BelongsToAgency, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'connected' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return self::query()->firstOrCreate([], ['page_name' => auth()->user()?->agency?->name ?? 'My Agency']);
    }
}
