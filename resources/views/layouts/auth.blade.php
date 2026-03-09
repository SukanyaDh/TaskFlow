<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — TaskFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1E1B4B 0%, #312E81 50%, #4338CA 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .auth-card {
            background: #fff; border-radius: 1rem;
            padding: 2.5rem; width: 100%; max-width: 420px;
            box-shadow: 0 25px 50px rgba(0,0,0,.25);
        }
        .auth-brand { font-size: 2rem; font-weight: 800; color: #1E1B4B; }
        .auth-brand span { color: #4F46E5; }
        .form-control:focus { border-color: #4F46E5; box-shadow: 0 0 0 .2rem rgba(79,70,229,.2); }
        .btn-primary { background: #4F46E5; border-color: #4F46E5; }
        .btn-primary:hover { background: #4338CA; border-color: #4338CA; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="auth-brand">Task<span>Flow</span></div>
            <p class="text-muted mt-1">@yield('subtitle')</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
