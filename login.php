<?php
require_once "includes/db.php";

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users(name,email,password) VALUES (?,?,?)");
        $stmt->execute([$_POST['name'], $_POST['email'], $hash]);
        $msg = "Account created. Login now.";
    }

    if (isset($_POST['login'])) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$_POST['email']]);
        $user = $stmt->fetch();

        if ($user && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: index.php");
            exit;
        } else {
            $msg = "Invalid login details";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-6 rounded shadow w-full max-w-md">
<h2 class="text-2xl font-bold mb-4">Login / Register</h2>

<?php if ($msg): ?>
<p class="bg-red-100 text-red-700 p-2 mb-3"><?= $msg ?></p>
<?php endif; ?>

<form method="post" class="space-y-3">
<input name="name" placeholder="Name" class="w-full p-2 border rounded">
<input name="email" type="email" placeholder="Email" class="w-full p-2 border rounded">
<input name="password" type="password" placeholder="Password" class="w-full p-2 border rounded">

<button name="login" class="bg-indigo-600 text-white w-full py-2 rounded">Login</button>
<button name="register" class="bg-gray-600 text-white w-full py-2 rounded">Register</button>
</form>
</div>

</body>
</html>
