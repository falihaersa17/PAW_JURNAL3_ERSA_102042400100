@extends('layouts.app')

@section('title', 'Profil Mahasiswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Profil Mahasiswa</h3>
    </div>
    <div class="card-body">
        
        <div class="mb-4">
            <img 
                src="{{ asset('images/ersa.jpg') }}" 
                alt="Foto Profil" 
                class="img-thumbnail rounded-circle shadow" 
                style="width: 150px; height: 150px; object-fit: cover;"
            >
        </div>
        
        <div class="clearfix">
            <table 
                class="table table-bordered" 
                {{-- Gunakan width: 90% dan margin negatif agar rata kiri --}}
                style="width: 90% !important; margin-left: -20px !important; margin-right: auto;"
            >
                <tr>
                    {{-- <th> sekarang menggunakan width: 25% agar lebih lebar --}}
                    <th style="width: 50%;">Nama</th>
                    <td>{{ $mahasiswa['nama'] }}</td>
                </tr>
                <tr>
                    <th style="width: 50%;">NIM</th>
                    <td>{{ $mahasiswa['nim'] }}</td>
                </tr>
                <tr>
                    <th style="width: 50%;">Email</th>
                    <td>{{ $mahasiswa['email'] }}</td>
                </tr>
                <tr>
                    <th style="width: 50%;">Jurusan</th>
                    <td>{{ $mahasiswa['jurusan'] }}</td>
                </tr>
                <tr>
                    <th style="width: 5-0%;">Fakultas</th>
                    <td>{{ $mahasiswa['fakultas'] }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection