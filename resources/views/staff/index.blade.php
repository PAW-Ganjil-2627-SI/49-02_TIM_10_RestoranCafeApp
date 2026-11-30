<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff &amp; Pegawai</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.nav')
    <h1>Staff &amp; Pegawai</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <p><a href="{{ route('staff.create') }}" class="tombol-tambah">+ Tambah Staff</a></p>

    <table class="tabel">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($staffs as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->email }}</td>
                <td><span class="badge badge-{{ $s->role }}">{{ ucfirst($s->role) }}</span></td>
                <td>
                    <a href="{{ route('staff.edit', $s) }}" class="tombol-aksi edit">Edit</a>
                    @if ($s->id !== auth()->id())
                        <form action="{{ route('staff.destroy', $s) }}" method="POST" class="form-inline-hapus"
                              onsubmit="return confirm('Yakin hapus staff ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="tombol-aksi hapus">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
