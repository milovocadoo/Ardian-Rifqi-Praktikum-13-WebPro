
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Task - Task Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card shadow-sm border-0">

                <div class="card-body p-4">

                    <h3 class="fw-bold mb-4">Edit Tugas</h3>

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

                    <!-- Form edit -->
                    <form action="/tasks/{{ $task->id }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Tugas</label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $task->name) }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Tugas</label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="4"
                                required>{{ old('description', $task->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status Tugas</label>

                            <select name="status" class="form-select" required>

                                <option value="pending"
                                    {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="completed"
                                    {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                            </select>
                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a href="/" class="btn btn-secondary">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
