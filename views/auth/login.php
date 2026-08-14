<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-zinc-900 text-white">

<form method="POST" class="bg-zinc-800 p-8 rounded-2xl w-full max-w-md space-y-4">
<h1 class="text-2xl font-bold text-center">Login</h1>
<input name="email" type="email" placeholder="Email" class="w-full p-3 bg-zinc-700 rounded-xl">
<input name="password" type="password" placeholder="Password" class="w-full p-3 bg-zinc-700 rounded-xl">
<button name="login" class="w-full py-3 bg-emerald-500 rounded-xl">Masuk</button>
<a href="index.php?page=register" class="block text-center text-sm text-zinc-400">Daftar</a>
</form>

</body>
</html>
