<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});
 
Route::get('/blog', function () {
    $data = [
        'judul' => 'Belajar Coding',
        'Penulis' => 'Rei',
        'Tahun_Terbit' => 2025
    ];
    return view('blogs.index', $data);
});

Route::get('/viewall', function() {
    return view('sections.viewall');
} );
