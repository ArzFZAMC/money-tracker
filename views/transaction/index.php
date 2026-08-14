<!DOCTYPE html>
<html lang="id" class="transition-colors duration-300">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<title>Transaksi</title>
</head>

<body class="bg-zinc-900 text-white min-h-screen">

<?php require BASE_PATH . "/views/layout/navbar.php"; ?>

<div class="max-w-6xl mx-auto px-6">

<h1 class="text-2xl font-bold mb-6">Transaksi</h1>

<form method="POST"
      class="bg-zinc-800 p-6 rounded-2xl mb-10 grid md:grid-cols-2 gap-4">

  <select name="wallet_id"
          class="p-3 rounded bg-zinc-900" required>
    <option value="">Pilih Dompet</option>
    <?php while ($w = $wallets->fetch_assoc()): ?>
      <option value="<?= $w['id'] ?>">
        <?= $w['name'] ?>
      </option>
    <?php endwhile; ?>
  </select>

  <select name="type" class="p-3 rounded bg-zinc-900" required>
    <option value="">Jenis</option>
    <option value="income">Pemasukan</option>
    <option value="expense">Pengeluaran</option>
  </select>

  <input type="number" name="amount"
         placeholder="Jumlah"
         class="p-3 rounded bg-zinc-900" required>

  <input type="date" name="date"
         class="p-3 rounded bg-zinc-900" required>

  <textarea name="note"
            placeholder="Catatan (opsional)"
            class="md:col-span-2 p-3 rounded bg-zinc-900"></textarea>

  <button class="md:col-span-2 bg-emerald-600 py-3 rounded-xl hover:bg-emerald-500">
    Simpan Transaksi
  </button>
</form>

<!-- LIST TRANSAKSI -->
<div class="space-y-3">
<?php while ($t = $transactions->fetch_assoc()): ?>
  <div class="bg-zinc-800 p-4 rounded-xl flex justify-between items-center">

    <div>
      <p class="font-semibold"><?= $t['wallet'] ?></p>

      <div class="text-sm text-zinc-400 flex gap-2">
        <span><?= $t['note'] ?: '-' ?></span>
        <span>•</span>
        <span><?= date('d M Y', strtotime($t['date'])) ?></span>
      </div>
    </div>

    <span class="font-semibold <?= $t['type']=='income' ? 'text-emerald-400' : 'text-red-400' ?>">
      <?= $t['type']=='income' ? '+' : '-' ?>
      Rp <?= number_format($t['amount']) ?>
    </span>

  </div>
<?php endwhile; ?>
</div>


</div>
</body>
</html>
