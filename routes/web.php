<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('index');
});

Route::get('/comentarios', function () {
    return view('comentarios.index');
});

Route::get('/comentarios/agregar', function () {
    return view('comentarios.form');
});
//
Route::get('/registro', function () {
    return view('registro.index');
});

Route::get('/registro/agregar', function () {
    return view('registro.form');

});

Route::get('/mensajes', function () {
    return view('mensajes.index');
});
Route::get('/mensajes/agregar', function () {
    return view('mensajes.form');
});

Route::get('/inmuebles', function () {
    return view('inmuebles.index');
});
Route::get('/inmuebles/agregar', function () {
    return view('inmuebles.form');
});

Route::get('/acerca', function () {
    return view('acerca.index');
});
Route::get('/acerca/persona1', function () {
    return view('acerca.persona1');
});



