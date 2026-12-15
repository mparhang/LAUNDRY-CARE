<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - LaundryCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F6F1EA;
            color: #2B2B2B;
            font-family: 'Segoe UI', sans-serif;
        }
        .panel-kiri {
            background-color: #23372C;
            color: #FFFFFF;
        }
        .panel-kanan {
            background-color: #FAF7F2;
        }
        .btn-sage {
            background-color: #5C7C6B;
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
        }
        .btn-sage:hover {
            background-color: #4A6657;
            color: #FFFFFF;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="container">
        <div class="row shadow-lg rounded-4 overflow-hidden mx-auto" style="max-width: 900px;">
            <div class="col-md-5 panel-kiri p-5 d-flex flex-column justify-content-center align-items-center text-center">
                <h2 class="fw-bold mb-1">LaundryCare</h2>
                <p class="small text-light opacity-75 mb-4">Bersih, Rapi, dan Cepat!</p>
                <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.08);">
                    <span style="font-size: 4rem;">🧺</span>
                </div>
            </div>
            <div class="col-md-7 panel-kanan p-5 d-flex flex-column justify-content-center">
                <h3 class="fw-bold text-center mb-1">Login Admin</h3>
                <p class="text-muted text-center small mb-4">Masuk untuk mengelola sistem</p>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger py-2 small">Username atau password salah!</div>
                <?php endif; ?>

                <form action="index.php?page=auth_login" method="POST">
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control py-2" placeholder="Username" required>
                    </div>
                    <div class="mb-4">
                        <input type="password" name="password" class="form-control py-2" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-sage w-100 py-2 fw-semibold">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>