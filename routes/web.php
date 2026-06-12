<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//basic
Route::get('/greeting', function () {
    return 'Hello World';
});

//requied parameters
Route::get('/book/{id}', function (string $id) {
    return 'Book Id:' .$id;
});

//optional parameters
Route::get('/book-title/{title}', function (?string $title = 'Bumi
    Manusia') {
    return 'Book title:' .$title;
});

// Named Routes
Route::get('/book-profile', function (){
    return 'Book Profile Page';
})->name ('book-profile');

//Route Prefixes
Route::prefix('admin')->group(function(){

    Route::get('/books', function(){
        //sama dengan "/admin/books" URL
        return 'Semua buku dari halaman admin';
    });
    Route::get('/authors', function(){
        //sama dengan "/admin/author" URL
        return 'Semua author dari halaman admin';
    });


});
