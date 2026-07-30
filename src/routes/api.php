<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
    ]);
});

Route::prefix('v1')->group(function () {
    require __DIR__.'/api/v1/users.php';
    require __DIR__.'/api/v1/accounts.php';
    require __DIR__.'/api/v1/strategies.php';
    require __DIR__.'/api/v1/scopes.php';
    require __DIR__.'/api/v1/structures.php';
    require __DIR__.'/api/v1/skeletons.php';
    require __DIR__.'/api/v1/surfaces.php';
    require __DIR__.'/api/v1/notes.php';
});
