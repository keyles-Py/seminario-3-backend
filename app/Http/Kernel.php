<?php

protected $routeMiddleware = [
    // ...
    'auth.jwt' => \App\Http\Middleware\JwtMiddleware::class,
];
