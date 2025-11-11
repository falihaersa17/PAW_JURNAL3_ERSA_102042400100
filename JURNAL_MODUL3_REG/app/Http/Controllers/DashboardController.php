<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $nama = 'Faliha Ersa Fathiana';
        $now = Carbon::now('Asia/Jakarta');
        $jam = $now->format('H');

        if ($jam >= 5 && $jam < 12) {
            $salam = 'Selamat Pagi';
        } elseif ($jam >= 12 && $jam < 15) {
            $salam = 'Selamat Siang';
        } elseif ($jam >= 15 && $jam < 18) {
            $salam = 'Selamat Sore';
        } else {
            $salam = 'Selamat Malam';
        }

        return view('dashboard', [
            'nama' => $nama,
            'salam' => $salam,
            'waktu' => $now->format('H:i:s') . ' WIB',
            'tanggal' => $now->format('d-m-Y')
        ]);
    }
}
