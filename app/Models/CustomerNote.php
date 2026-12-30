<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['customer_id', 'user_id', 'kind', 'body'])]
class CustomerNote extends Model
{
    use BelongsToAgency;

    public const KINDS = ['note' => 'Note', 'call' => 'Phone call', 'whatsapp' => 'WhatsApp', 'email' => 'Email', 'meeting' => 'Meeting'];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
