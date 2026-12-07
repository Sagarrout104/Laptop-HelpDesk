<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sign in | AssetDesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #14243a, #24538b);
            min-height: 100vh;
            display: grid;
            place-items: center
        }

        .login {
            width: min(430px, 92vw);
            background: white;
            border-radius: 20px;
            padding: 38px;
            box-shadow: 0 25px 80px #07172c66
        }

        .form-control {
            padding: 12px;
            border-radius: 10px
        }
    </style>
</head>

<body>
    <div class="login">
        <div class="text-center mb-4">
            <div class="display-5 text-primary"><i class="bi bi-laptop"></i></div>
            <h3 class="fw-bold">Welcome back</h3>
            <p class="text-secondary">Sign in to Laptop Asset & HelpDesk</p>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login.store') }}">@csrf<div class="mb-3"><label
                    class="form-label">Username</label><input class="form-control" name="username"
                    value="{{ old('username') }}" placeholder="Enter username" autocomplete="username" required
                    autofocus></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control"
                    name="password" autocomplete="current-password" required></div>
            <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember"
                    id="remember"><label class="form-check-label" for="remember">Remember me</label></div><button
                class="btn btn-primary w-100 py-2">Sign in <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
        <p class="small text-secondary text-center mt-4 mb-0">Secure internal support portal</p>
    </div>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</body>

</html>
