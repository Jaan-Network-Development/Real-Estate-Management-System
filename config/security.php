<?php

return [

    // Re-authentication is forced this long after sign-in, however active the user is.
    'absolute_session_minutes' => (int) env('SESSION_ABSOLUTE_LIFETIME', 720),

    // Words a password may not contain.
    'banned_password_words' => ['jaanestates', 'jaan estates', 'propertyagentpro', 'property agent pro', 'realestate', 'password', 'qwerty', '123456'],

];
