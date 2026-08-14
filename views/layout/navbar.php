<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="bg-zinc-900 dark:bg-zinc-900 border-b border-zinc-800 px-6 py-4 flex justify-between items-center">

    <!-- LEFT -->
    <div class="flex items-center gap-6">
        <span class="text-lg font-bold text-cyan-400">
            Financial Tracker
        </span>

        <?php if (isset($_SESSION['uid'])): ?>
            <a href="index.php?page=dashboard" class="text-sm hover:text-cyan-400">Dashboard</a>
            <a href="index.php?page=wallet" class="text-sm hover:text-cyan-400">Dompet</a>
            <a href="index.php?page=transaction" class="text-sm hover:text-cyan-400">Transaksi</a>
        <?php endif; ?>
    </div>

    <!-- RIGHT -->
    <div class="flex items-center gap-4">

        <?php if (isset($_SESSION['uid'])): ?>
            <a href="index.php?page=logout"
               class="bg-red-600/20 text-red-400 px-4 py-2 rounded-lg text-sm hover:bg-red-600/30 transition">
                Logout
            </a>
        <?php endif; ?>
    </div>

</nav>
