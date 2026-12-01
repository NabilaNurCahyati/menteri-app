@extends('layouts.app')

@section('title', 'Data Menteri')

@section('content')

<h3>Data Menteri Indonesia</h3>

<a href="{{ route('menteri.create') }}" class="btn btn-primary mb-3">
    + Tambah Menteri
</a>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menteris as $m)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->tanggal_lahir->format('d-m-Y') }}</td>
                    <td>{{ $m->jabatan }}</td>
                    <td>
                        <a href="{{ route('menteri.edit', $m) }}"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('menteri.destroy', $m) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection