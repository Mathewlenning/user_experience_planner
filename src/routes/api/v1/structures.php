<?php

use Illuminate\Support\Facades\Route;

Route::prefix('structures')->group(function () {
    Route::get('/', function () {
        return response()->json(
            collect(range(1, 10))->map(fn (int $id) => ['id' => $id])->all()
        );
    });

    Route::post('/', function () {
        return response()->json(['id' => 1], 201);
    });

    Route::get('/{id}', function (string $id) {
        return response()->json(['id' => (int) $id]);
    });

    Route::patch('/{id}', function (string $id) {
        return response()->json(['id' => (int) $id]);
    });

    Route::delete('/{id}', function (string $id) {
        return response()->json(['id' => (int) $id]);
    });
});
