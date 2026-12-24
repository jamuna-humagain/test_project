<?php

use App\Jobs\SendTestEmailJob;
use App\Mail\TestEmail;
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

Route::get('/test-email',function() {
    Mail::raw('THis is a test email from laravel using MailHug.',function($message){
        $message->to('receiver@example.com')
        ->subject('Laravel MailHug Test');
    });

    return response()->json([
        'success'=>true,
        'message'=>'Test email sent successfully!'
    ]);
});

// Route::get('/test-mailable',function(){
//     Mail::to('receiver@example.com')
//     ->queue(new TestEmail('John','ORD-1001',5000.00));

//     return"Email has been added to queue";
// });

Route::get('/test-mailable',function(){
    SendTestEmailJob::dispatch(
        1,
        'receivers@example.com',
        'John',
        'ORD-1002',
        '5000.00'
    );

    return "Email job has been added to the queue!.";

});