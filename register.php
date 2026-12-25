
<?php

include 'config.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];
    $role = $_POST['role'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    if (!in_array($role, ['admin', 'student'])) {
        $msg = '<div class="alert alert-danger">Invalid role!</div>';
    } else {

        try {

            $sql = "INSERT INTO users (username, password, role)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $username,
                $hashed_password,
                $role
            ]);

            $msg = '<div class="alert alert-success">
                    Registration successful!
                    <a href="login.php">Login here</a>
                    </div>';

        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {
                $msg = '<div class="alert alert-danger">
                        Username already exists!
                        </div>';
            } else {
                $msg = '<div class="alert alert-danger">
                        Registration failed!
                        </div>';
            }

        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-5 mx-auto">

        <div class="card shadow p-4">

            <h2 class="text-center mb-4">Register</h2>

            <?php echo $msg; ?>

            <form method="POST">

                <label>Username</label>
                <input type="text" name="username"
                       class="form-control mb-3" required>

                <label>Password</label>
                <input type="password" name="password"
                       class="form-control mb-3" required>

                <label>Role</label>
                <select name="role" class="form-control mb-3">
                    <option value="student">Student</option>
                    <option value="admin">Admin</option>
                </select>

                <button type="submit"
                        class="btn btn-success w-100">
                    Register
                </button>

            </form>

            <p class="text-center mt-3">
                Already have an account?
                <a href="login.php">Login</a>
            </p>

        </div>

    </div>
</div>

</body>
</html>