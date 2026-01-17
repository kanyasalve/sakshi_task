<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="col-md-3">
    <div class="card login-card p-4">
        <h3 class="text-center mb-3">Login</h3>

        <div id="msg"></div>

        <form id="loginForm">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const res = await fetch("{{ route('login.submit') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: new FormData(this)
    });

    const data = await res.json();

    if (data.status) {
        document.getElementById('msg').innerHTML =
            `<div class="alert alert-success">${data.message}</div>`;
        setTimeout(() => window.location.href = "/dashboard", 1000);
    } else {
        document.getElementById('msg').innerHTML =
            `<div class="alert alert-danger">${data.message}</div>`;
    }
});
</script>

</body>
</html>
