<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {
        // Aquí podrías traer publicaciones de la base de datos más adelante
        return view('dashboard'); 
    }
}
