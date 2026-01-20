<?php
session_start();

include 'config/app.php';

//check apakah login ditekan
if (isset($_POST['login'])) {
    //ambil inputan username dan password dari form
    $username = mysqli_real_escape_string($db, $_POST['username']); 
    $password = mysqli_real_escape_string($db, $_POST['password']);

    //check username
    $result = mysqli_query($db, "SELECT * FROM akun WHERE username = '$username'");

    //jika ada usernya
    if (mysqli_num_rows($result) === 1) {
        //check password
       $hasil = mysqli_fetch_assoc($result);

       if (password_verify($password, $hasil['password'])) {
            //set session
            $_SESSION['login'] = true;
            $_SESSION['id_akun'] = $hasil['id_akun'];
            $_SESSION['nama'] = $hasil['nama'];
            $_SESSION['username'] = $hasil['username'];
            $_SESSION['email'] = $hasil['email'];
            $_SESSION['level'] = $hasil['level'];

            //jika login benar arahkan ke file index.php
            header('Location: index.php');
            exit;
       }
    }
    //jika username / password salah
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="sign-in.css">

    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            user-select: none;
        }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem;
            }
        }

        .btn-bd-primary {
            --bs-btn-font-weight: 600;
            --bs-btn-color: #fff;
            --bs-btn-bg: #712cf9;
            --bs-btn-border-color: #712cf9;
            --bs-btn-hover-bg: #6528e0;
            --bs-btn-hover-border-color: #6528e0;
        }

        .bd-mode-toggle {
            z-index: 1500;
        }
    </style>
</head>

<body class="d-flex align-items-center py-4 bg-body-tertiary">

    <!-- Theme Toggle -->
    <div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
       
    </div>

    <!-- Login Form -->
    <main class="form-signin w-100 m-auto" style="max-width: 330px;">
        <form action="" method="post">
            <div class="text-center mb-4">
                <img
                    src="https://getbootstrap.com/docs/5.3/assets/brand/bootstrap-logo.svg"
                    alt="Bootstrap"
                    width="72"
                    height="57"
                >
            </div>

            <h1 class="h3 mb-3 fw-normal text-center">Admin Login</h1>
       <?php if (isset($error)): ?>
                   <div class="alert alert-danger text-center">
                <b>Username/Password salah</b>
               <?php endif; ?>     
            </div>

            <div class="form-floating mb-2">
                <input
                    type="text"
                    class="form-control"
                    id="floatingInput"
                    name="username"
                    placeholder="Username"
                >
                <label for="floatingInput">Username</label>
            </div>

            <div class="form-floating mb-3">
                <input
                    type="password"
                    class="form-control"
                    id="floatingPassword"
                    name="password"
                    placeholder="Password"
                >
                <label for="floatingPassword">Password</label>
            </div>

            <button class="btn btn-primary w-100 py-2" type="submit" name="login">Login </button>

        </form>
    </main>

    <!-- Bootstrap JS -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
    </script>
</body>
</html>
