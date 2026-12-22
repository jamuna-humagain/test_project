<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/test-minio',function () {
    $uploaded = Storage::disk('s3')->put(
        'test/example.txt',
        'Hello from laravel and MinIo!'
    );
    return response()->json([
        'success'=>$uploaded,
        'message'=>'File uploaded to MinIo successfully',
        'path'=>'test/example.txt',
    ]);
});