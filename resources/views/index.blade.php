
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List - Task Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-9">

            <!-- Judul -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h1 class="fw-bold">My Task Management</h1>
                    <p class="text-muted">Kelola semua tugasmu dengan mudah.</p>
                </div>

                <form action="/logout" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-danger">
                        Logout
                    </button>
                </form>

            </div>


            <!-- Pesan sukses -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Pesan error validasi -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form tambah task -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">

                    <h4 class="mb-3">Tambah Tugas Baru</h4>

                    <form action="/tasks" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Tugas</label>
                            <input type="text"
                                name="name"
                                class="form-control"
                                placeholder="Masukkan nama tugas"
                                value="{{ old('name') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan deskripsi tugas"
                                required>{{ old('description') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            + Tambah Tugas
                        </button>
                    </form>

                </div>
            </div>

            <!-- Daftar task -->
            <h4 class="mb-3">Daftar Tugas</h4>

            @forelse($tasks as $task)

                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">

                        <div class="d-flex justify-content-between
                            align-items-start flex-wrap gap-3">

                            <div>
                                <h5 class="fw-bold mb-2">
                                    {{ $task->name }}
                                </h5>

                                <p class="text-muted mb-2">
                                    {{ $task->description }}
                                </p>

                                @if($task->status == 'pending')
                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        Completed
                                    </span>
                                @endif
                            </div>

                            <div class="d-flex gap-2">

                                <!-- Tombol edit -->
                                <a href="/tasks/{{ $task->id }}/edit"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- Tombol delete -->
                                <form action="/tasks/{{ $task->id }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>

            @empty

                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <h5 class="text-muted">Belum ada tugas</h5>
                        <p class="text-muted mb-0">
                            Silakan tambahkan tugas pertamamu.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
