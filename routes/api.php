<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Lanche;
use App\Models\Refrigerante;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/lanches', function () {
    return response()->json(Lanche::all());
});

Route::get('/refrigerantes', function () {
    return response()->json(Refrigerante::all());
});