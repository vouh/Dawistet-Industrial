<?php

// Overrides of Laravel's default messages (the rest come from the framework).
return [
    'password' => [
        'letters' => 'The :attribute must contain at least one letter.',
        'mixed' => 'The :attribute must contain at least one capital and one lowercase letter.',
        'numbers' => 'The :attribute must contain at least one number.',
        'symbols' => 'The :attribute must contain at least one special character, e.g. ! @ # $.',
        'uncompromised' => 'This :attribute has appeared in a data leak. Choose a different one.',
    ],
    'confirmed' => 'The two passwords don’t match.',
];
