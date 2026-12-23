<?php

$list = fn (string $value) => array_values(array_filter(array_map('trim', explode(',', $value))));

return [
    // Tries in this order: Groq first, then Gemini, then Quick mode
    'providers' => [
        'groq' => [
            'url' => 'https://api.groq.com/openai/v1/chat/completions',
            'key' => env('GROQ_API_KEY'),
            'models' => $list(env('GROQ_MODELS', 'openai/gpt-oss-120b,llama-3.3-70b-versatile')),
        ],
        'gemini' => [
            'url' => 'https://generativelanguage.googleapis.com/v1beta/openai/chat/completions',
            'key' => env('GEMINI_API_KEY'),
            'models' => $list(env('GEMINI_MODELS', 'gemini-2.5-flash,gemini-2.5-flash-lite')),
        ],
    ],

    'timeout' => 15,
    'per_minute' => 8,
    'per_day' => 80,
];
