<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/greeting', function () {
    return 'Hello World';
});

Route::get('/book/{id}', function (string $id) {
    return 'Book Id:' .$id;
});

Route::get('/book-title/{title}', function (?string $title = 'Bumi
    Manusia') {
    return 'Book title:' .$title;
});

