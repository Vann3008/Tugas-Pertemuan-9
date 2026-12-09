@extends('layouts.app')

@section('content')

<h2>Data Peminjaman - Relasi Eloquent</h2>

<table border="1" cellpadding="8">    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
    </tr>

    @foreach ($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->anggota->nama }}</td>
        <td>{{ $d->buku->judul }}</td>
        <td>{{ $d->tanggal_pinjam }}</td>
    </tr>
    @endforeach
</table>

@endsection