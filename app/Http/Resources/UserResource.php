<?php

namespace App\Http\Resources;

use App\Models\User;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'designation' => $this->designation,
            'initials' => $this->initials(),
            'agency' => $this->agency?->name,
            'permissions' => collect(array_keys(Permissions::AGENT_DEFAULTS))
                ->mapWithKeys(fn (string $key) => [$key => $this->hasPermission($key)])
                ->all(),
        ];
    }
}
