@php $isEdit = isset($staff); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isEdit ? 'Edit Staff' : 'Tambah Staff' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.nav')
    <h1>{{ $isEdit ? 'Formulir Edit Staff' : 'Formulir Tambah Staff' }}</h1>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('staff.update', $staff) : route('staff.store') }}" method="POST">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <label for="name">Nama:</label>
        <input type="text" id="name" name="name" value="{{ old('name', $staff->name ?? '') }}" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ old('email', $staff->email ?? '') }}" required>

        <label for="password">Password{{ $isEdit ? ' (kosongkan jika tidak diganti)' : '' }}:</label>
        <input type="password" id="password" name="password" {{ $isEdit ? '' : 'required' }}>

        <label for="role">Role:</label>
        <select id="role" name="role">
            @foreach (['admin', 'pegawai'] as $r)
                <option value="{{ $r }}" @selected(old('role', $staff->role ?? 'pegawai') === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>

        <input type="submit" value="{{ $isEdit ? 'Update' : 'Simpan' }}">
    </form>

    <p><a href="{{ route('staff.index') }}">Kembali ke Daftar Staff</a></p>
</body>
</html>
