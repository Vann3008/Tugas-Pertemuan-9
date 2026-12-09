@extends('layouts.app')

@section('content')

<h2>Data Anggota - LEFT JOIN</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Tanggal Pinjam</th>
    </tr>

    @foreach ($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->tanggal_pinjam ?? 'Belum Meminjam' }}</td>
    </tr>
    @endforeach
</table>

@endsection