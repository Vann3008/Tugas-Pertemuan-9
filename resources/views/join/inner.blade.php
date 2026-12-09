@extends('layouts.app')

@section('content')

<h2>Data Peminjaman - INNER JOIN</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
    </tr>

    @foreach ($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->judul }}</td>
        <td>{{ $d->tanggal_pinjam }}</td>
    </tr>
    @endforeach
</table>

@endsection