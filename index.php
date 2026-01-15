<?php
require_once "includes/db.php";

$products = $pdo->query("
SELECT p.*, u.name seller 
FROM products p JOIN users u ON p.user_id=u.id
WHERE status='active'
ORDER BY p.id DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Marketplace</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<header class="bg-indigo-700 text-white p-4 flex justify-between">
<h1 class="text-xl font-bold">FAHARI COMPLEX</h1>

<div>
<?php if (isset($_SESSION['user'])): ?>
<a href="sell.php" class="mr-3">Sell</a>
<a href="logout.php">Logout</a>
<?php else: ?>
<a href="login.php">Login</a>
<?php endif; ?>
</div>
</header>

<div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
<?php foreach ($products as $p): ?>
<div class="bg-white rounded shadow">
<img src="<?= $p['image'] ?>" class="h-48 w-full object-cover">
<div class="p-4">
<h3 class="font-bold"><?= htmlspecialchars($p['name']) ?></h3>
<p class="text-indigo-600 font-bold">KSh <?= number_format($p['price']) ?></p>
<p class="text-sm text-gray-600"><?= $p['location'] ?></p>

<a href="product.php?id=<?= $p['id'] ?>"
class="block bg-indigo-600 text-white text-center mt-3 py-2 rounded">
View
</a>
</div>
</div>
<?php endforeach; ?>
</div>

</body>
</html>
