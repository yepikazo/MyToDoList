<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - MyToDoList</title>
    <link rel="stylesheet" href="css/edit.css">

</head>

<body>

    <div class="container">
        <div class="header">
            <svg class="icon-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            <h1>Edit Tugas</h1>
        </div>

        <form action="{{ route('tugas.update', $tugas) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label>Judul Tugas</label>
                <input type="text" name="judul" value="{{ $tugas->judul }}" required>
            </div>

            <div class="form-group">
                <label>Jenis Tugas</label>
                <select name="jenis" required>
                    <option value="Umum" {{ $tugas->jenis == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="Pekerjaan" {{ $tugas->jenis == 'Pekerjaan' ? 'selected' : '' }}>Pekerjaan</option>
                    <option value="Pribadi" {{ $tugas->jenis == 'Pribadi' ? 'selected' : '' }}>Pribadi</option>
                    <option value="Belajar" {{ $tugas->jenis == 'Belajar' ? 'selected' : '' }}>Belajar</option>
                </select>
            </div>

            <div class="form-group">
                <label>Batas Waktu (Deadline)</label>
                <input type="date" name="deadline" value="{{ $tugas->deadline ? \Carbon\Carbon::parse($tugas->deadline)->format('Y-m-d') : '' }}">
            </div>

            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
            <a href="{{ route('tugas.index') }}" class="btn-batal">← Batal dan Kembali</a>
        </form>
    </div>

</body>

</html>