<!DOCTYPE html>
<html lang="id" class="transition-colors duration-300">
<head>
<meta charset="UTF-8">
<script src="https://cdn.tailwindcss.com"></script>
<title>Wallet</title>
</head>

<body class="bg-zinc-900 text-white min-h-screen">

<?php require BASE_PATH . "/views/layout/navbar.php"; ?>

<div class="max-w-6xl mx-auto px-6">

<h1 class="text-2xl font-bold mb-6">Dompet</h1>

<form method="POST" class="bg-zinc-800 p-6 rounded-xl mb-8 max-w-md">
  <input name="name" placeholder="Nama Dompet"
         class="w-full p-3 mb-3 rounded bg-zinc-900" required>
  <input name="balance" type="number" placeholder="Saldo Awal"
         class="w-full p-3 mb-3 rounded bg-zinc-900" required>
  <button class="w-full bg-cyan-600 py-2 rounded">Tambah</button>
</form>

<div class="grid md:grid-cols-2 gap-4">
<?php while ($w = $wallets->fetch_assoc()): ?>
  <div class="bg-zinc-800 p-4 rounded-xl flex justify-between items-center">
    <div>
      <p class="font-semibold"><?= $w['name'] ?></p>
      <p class="text-cyan-400">
        Rp <?= number_format($w['balance']) ?>
      </p>
    </div>

    <a href="index.php?page=wallet&delete=<?= $w['id'] ?>"
       onclick="return confirm('Yakin hapus dompet ini?')"
       class="text-red-400 hover:text-red-500 text-sm">
       Hapus
    </a>
  </div>
<?php endwhile; ?>
</div>

</div>
</body>
</html>
