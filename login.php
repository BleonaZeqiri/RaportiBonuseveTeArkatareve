<?php
session_start();
$error = "";

$conn = new mysqli("localhost", "root", "", "VivaFresh");
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $stored = trim($user['password']);

        // Accept plain text passwords (insecure)
        if ($password === $stored) {
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Wrong password!";
        }

    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>VivaFresh Bonuset</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <img src="img/viva_logo.png" alt="" class="mb-2 img_header">
                                <h1 class="h4 title_header mb-4">Bonuset e Arkatereve</h1>
                            </div>

                            <?php if ($error): ?>
                                <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
                            <?php endif; ?>
                            <form class="user" action="login.php" method="POST">
                                <div class="form-group">
                                    <input type="text" name="username" class="form-control form-control-user"
                                        placeholder="Enter Username ..." required>
                                </div>
                                <div class="form-group position-relative">
                                    <input type="password" id="password" name="password"
                                        class="form-control form-control-user" placeholder="Password" required>
                                    <span toggle="#password" class="fas fa-eye field-icon toggle-password"
                                        style="position:absolute; top:50%; right:15px; transform:translateY(-50%); cursor:pointer;"></span>
                                </div>

                                <button type="submit" class="btn btn-user btn-block btn_login">Login</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelector('.toggle-password').addEventListener('click', function () {
            const passwordInput = document.querySelector('#password');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    </script>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>