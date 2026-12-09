@extends('layouts.app')

@section('content')

<h2>Daftar Anggota Aktif</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
    </tr>

    @foreach ($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama }}</td>
    </tr>
    @endforeach
</table>

@endsection