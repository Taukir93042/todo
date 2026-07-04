<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Todo</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f4f6f9;">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                        <h4 class="mb-0">
                            Add New Todo
                        </h4>

                        <a href="{{ route('todos.index') }}" class="btn btn-light btn-sm">
                            Back
                        </a>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('todos.store') }}" method="POST">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label fw-bold">
                                    Title
                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}"
                                    placeholder="Enter Todo Title">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label class="form-label fw-bold">
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    class="form-control @error('description') is-invalid @enderror"
                                    rows="5"
                                    placeholder="Enter Todo Description">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <button type="submit" class="btn btn-primary">

                                Save Todo

                            </button>

                            <a href="{{ route('todos.index') }}" class="btn btn-secondary">

                                Cancel

                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>