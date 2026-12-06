<!DOCTYPE html>
<html>
<head>
    <title>Login | Sistem Penggajian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#4e73df,#1cc88a);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .card-login{
            width:400px;
            border:none;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="card card-login">
    <div class="card-header bg-primary text-white text-center">
        <h3>Sistem Penggajian</h3>
    </div>

    <div class="card-body">
        <form action="cek_login.php" method="POST">

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>

        </form>

        <hr>

        <p class="text-center">
            Akun Awal <br>
            <b>admin / admin123</b>
        </p>
    </div>
</div>

</body>
</html>