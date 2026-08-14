<!DOCTYPE html>
<html lang="id" class="transition-colors duration-300">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<script src="assets/js/theme.js" defer></script>
<title>Dashboard</title>
</head>

<body class="bg-zinc-100 dark:bg-zinc-900 text-zinc-900 dark:text-white min-h-screen">

<?php require_once "views/layout/navbar.php"; ?>

<div class="max-w-7xl mx-auto p-6">

  <!-- SUMMARY -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">

    <div class="bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 p-6 rounded-2xl">
      <p class="text-sm text-zinc-500 mb-1">Total Saldo</p>
      <h2 class="text-2xl font-bold text-cyan-500">
        Rp <?= number_format($totalBalance) ?>
      </h2>
    </div>

    <div class="bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 p-6 rounded-2xl">
      <p class="text-sm text-zinc-500 mb-1">Pemasukan</p>
      <h2 class="text-2xl font-bold text-emerald-500">
        Rp <?= number_format($income) ?>
      </h2>
    </div>

    <div class="bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 p-6 rounded-2xl">
      <p class="text-sm text-zinc-500 mb-1">Pengeluaran</p>
      <h2 class="text-2xl font-bold text-red-500">
        Rp <?= number_format($expense) ?>
      </h2>
    </div>

  </div>

  <!-- WALLET -->
  <div class="mb-12">
    <h2 class="text-xl font-semibold mb-4">Dompet</h2>

    <?php if ($wallets->num_rows == 0): ?>
      <div class="bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 p-6 rounded-xl text-zinc-500">
        Belum ada dompet.
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php while ($w = $wallets->fetch_assoc()): ?>
          <div class="bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 p-4 rounded-xl flex justify-between">
            <span class="font-medium"><?= $w['name'] ?></span>
            <span class="font-semibold text-cyan-500">
              Rp <?= number_format($w['balance']) ?>
            </span>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>

</div>

</body>
</html>
