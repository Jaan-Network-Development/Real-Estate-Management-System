<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Sign in as a user who has already completed multi-factor authentication.
     */
    protected function actingAsVerified(User $user): static
    {
        return $this->actingAs($user)->withSession(['auth.mfa_user_id' => $user->id]);
    }
}
