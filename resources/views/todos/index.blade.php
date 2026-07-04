<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table th {
            vertical-align: middle;
        }

        .table td {
            vertical-align: middle;
        }

        .page-title {
            font-weight: bold;
        }

        .btn i {
            margin-right: 4px;
        }
    </style>

</head>

<body>

    <div class="container py-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                <h3 class="page-title mb-0">
                    Todo Management
                </h3>

                <div class="d-flex align-items-center gap-3">
                    <span class="fw-semibold">
                        <i class="bi bi-person-circle"></i>
                        {{ auth()->user()->name }}
                    </span>
                    <a href="{{ route('todos.create') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-plus-circle"></i>
                        Add Todo
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline mt-0 mb-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>
                </div>

            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row mb-3">

                    <div class="col-md-4">

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Search Todo...">

                    </div>

                </div>

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th width="80">S.No</th>

                            <th>Title</th>

                            <th>Description</th>

                            <th width="180">Action</th>

                        </tr>

                    </thead>

                    <tbody>

    @forelse($todos as $todo)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $todo->title }}</td>

            <td>{{ $todo->description }}</td>

            <td>

                <a href="{{ route('todos.edit', $todo->id) }}"
                    class="btn btn-warning btn-sm">

                    <i class="bi bi-pencil-square"></i>

                    Edit

                </a>

                <form action="{{ route('todos.destroy', $todo->id) }}"
                    method="POST"
                    class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">

                        <i class="bi bi-trash"></i>

                        Delete

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="4" class="text-center text-danger">

                No Todo Found

            </td>

        </tr>

    @endforelse

</tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Add Todo Modal -->

   
    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>