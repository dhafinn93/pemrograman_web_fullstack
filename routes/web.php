<?php

use App\Models\Book;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Route::get('/', function () {
//     return view('welcome');
// });

// //basic
// Route::get('/greeting', function () {
//     return 'Hello World';
// });

// //requied parameters
// Route::get('/book/{id}', function (string $id) {
//     return 'Book Id:' .$id;
// });

// //optional parameters
// Route::get('/book-title/{title}', function (?string $title = 'Bumi
//     Manusia') {
//     return 'Book title:' .$title;
// });

// // Named Routes
// Route::get('/book-profile', function (){
//     return 'Book Profile Page';
// })->name ('book-profile');

// //Route Prefixes
// Route::prefix('admin')->group(function(){

//     Route::get('/books', function(){
//         //sama dengan "/admin/books" URL
//         return 'Semua buku dari halaman admin';
//     });
//     Route::get('/authors', function(){
//         //sama dengan "/admin/author" URL
//         return 'Semua author dari halaman admin';
//     });

// });

// Route::get('book-simple', function (){
//     return view('book_simple', ['title' => 'Bumi Manusia']);
// });

//route untuk menampilkan index view dengan data buku
Route::get('/books', function() {
    $books = Book::all();
    return view('books.index', ['books' => $books]);
})->name('books.index');

//route untuk menampilkan form tambah buku
Route::get('/books/create', function() {
    return view('books.create');
})->name('books.create');

//route untuk menyimpan data buku yang baru ditambahkan
Route::post('/books', function(Request $request) {
    $validatedData = $request->validate([
        'title' => 'required',
        'author' => 'required',
        'year' => 'required|numeric',
    ]);

    $book = new Book();
    $book->title = $validatedData['title'];
    $book->author = $validatedData['author'];
    $book->year = $validatedData['year'];
    $book->save();

    return redirect()->route('books.index');
})->name('books.store');

//route untuk menampilkan form edit buku
Route::get('/books/{id}/edit', function($id) {
    $books = Book::findOrFail($id);
    return view('books.edit', ['book' => $books]);
})->name('books.edit');

//route untuk menyimpan data buku yang telah diubah
Route::put('/books/{id}', function(Request $request, $id) {
    $validatedData = $request->validate([
        'title' => 'required',
        'author' => 'required',
        'year' => 'required|numeric',
    ]);

    $book = Book::findOrFail($id);
    $book->title = $validatedData['title'];
    $book->author = $validatedData['author'];
    $book->year = $validatedData['year'];
    $book->save();

    return redirect()->route('books.index');
})->name('books.update');
    
//route untuk menghapus data buku
Route::delete('/books/{id}', function($id) {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index');
})->name('books.destroy');