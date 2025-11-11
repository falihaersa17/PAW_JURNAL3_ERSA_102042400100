<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nama' => 'Faliha Ersa Fathiana',
            'nim' => '102042400100',
            'email' => 'falihaersa17@gmail.com',
            'jurusan' => 'Sistem Informasi',
            'fakultas' => 'Fakultas Rekayasa Industri',
            'foto' => 'images/ersa.jpg' 
        ];

        return view('profil', compact('mahasiswa'));
    }
}
