@props(['title' => 'Student Management'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Student Management</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="topbar py-3 mb-3 mb-md-4">
        <div class="container px-3 px-md-0">
            <a class="topbar-brand d-inline-block" href="{{ route('students.index') }}">Student Management System</a>
        </div>
    </nav>

    <main class="container px-3 px-md-0 mb-5">
        <x-alert type="success" :message="session('success')" />
        <x-alert type="danger" :message="session('error')" />

        {{ $slot }}
    </main>
</body>
</html>
