<?php
use Illuminate\Support\Facades\Route;
Route::middleware('auth:sanctum')->get('/v1/me', fn (\Illuminate\Http\Request $request) => $request->user());
