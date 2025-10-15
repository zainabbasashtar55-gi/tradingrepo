<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1 class="mb-4">Add Teacher</h1>

    {{-- Show validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teachers.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Teacher Name</label>
            <input type="text" name="name" id="name"
                   value="{{ old('name') }}"
                   class="form-control" placeholder="Enter teacher name" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description"
                      class="form-control" rows="3"
                      placeholder="Enter description">{{ old('description') }}</textarea>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-success">Save Teacher</button>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
