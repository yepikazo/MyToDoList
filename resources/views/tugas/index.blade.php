<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyToDoList</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="container">
        <h1>MyToDoList</h1>

        <div class="card-form">
            <form action="{{ route('tugas.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <input type="text" name="judul" placeholder="Apa yang ingin kamu kerjakan?" required>
                </div>
                <div class="form-row">
                    <select name="jenis" required>
                        <option value="Umum">Umum</option>
                        <option value="Pekerjaan">Pekerjaan</option>
                        <option value="Pribadi">Pribadi</option>
                        <option value="Belajar">Belajar</option>
                    </select>
                    <input type="date" name="deadline" title="Pilih Tenggat Waktu">
                </div>
                <button type="submit" class="btn-tambah">Tambah Tugas Baru</button>
            </form>
        </div>

        <div class="task-list">
            @foreach($daftar_tugas as $tugas)
            <div class="task-item {{ $tugas->sudah_selesai ? 'completed' : '' }}">

                <div class="task-kiri">
                    <form action="{{ route('tugas.update', $tugas) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-check {{ $tugas->sudah_selesai ? 'completed' : '' }}">
                            @if($tugas->sudah_selesai)
                            <svg class="icon-md" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                            </svg>
                            @endif
                        </button>
                    </form>

                    <div class="task-info">
                        <span class="task-judul {{ $tugas->sudah_selesai ? 'completed' : '' }}">
                            {{ $tugas->judul }}
                        </span>
                        <div class="task-meta">
                            <span class="badge badge-jenis">
                                <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                {{ $tugas->jenis }}
                            </span>
                            @if($tugas->deadline)
                            <span class="badge badge-deadline">
                                <svg class="icon-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y') }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="task-aksi">
                    <a href="{{ route('tugas.edit', $tugas) }}" class="btn-icon edit" title="Edit">
                        <svg class="icon-md" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </a>

                    <form action="{{ route('tugas.destroy', $tugas) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-icon delete" title="Hapus">
                            <svg class="icon-md" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                </div>

            </div>
            @endforeach

            @if($daftar_tugas->isEmpty())
            <p class="pesan-kosong">Belum ada tugas. Silakan tambahkan tugas baru.</p>
            @endif
        </div>
    </div>

</body>

</html>