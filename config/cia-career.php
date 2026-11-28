<?php

return [
    'groq_api_key' => env('GROQ_API_KEY', ''),
    'groq_model'   => env('GROQ_MODEL', 'llama-3.3-70b-versatile'),
    'route_prefix' => env('CIA_CAREER_PREFIX', 'career-intelligence'),
];
