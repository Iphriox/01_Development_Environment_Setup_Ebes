<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return "Successfully Installed Laravel, Ebes, Peniel!";
});

Route::get('/about', function () {
    return "This is the about page. Created by Peniel.";
});

Route::get('/insert-user', function () {
   return User::create([
       'name' => 'Ebes, Peniel Craux' . rand(1, 1000000),
       'email' => 'peniel.ebes' . rand(1, 1000000) . '@example.com',
       'password' => Hash::make('123456'),
   ]);
});

Route::get('/users', function () {
    return User::all();
});

Route::get('/test-email', function () {
    $user = User::all()->shuffle()->first();
    Mail::raw("Kamusta $user->name!", function ($message) use ($user) {
        $message->to($user->email)->subject('Hello World from Laravel Mail!');
    });
});