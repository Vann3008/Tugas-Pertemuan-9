@extends('layouts.app')

@section('content')

<h2>Jumlah Peminjaman Setiap Anggota</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Jumlah Peminjaman</th>
    </tr>

    @foreach ($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->peminjaman_count }}</td>
    </tr>
    @endforeach
</table>

@endsection