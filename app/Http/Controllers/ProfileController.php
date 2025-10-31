<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){
        $nama = "Rafi";
        $email = "zexman789@gmail.com";
        $nim = "2023150082";
        $bio = "Saya adalah programer pemula";
        return view('profile', compact('nama', 'email', 'bio', 'nim'));

    }
}
