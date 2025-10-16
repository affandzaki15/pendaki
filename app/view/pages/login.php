<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Rental Pendaki</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .bg-glass {
      background: rgba(20, 40, 20, 0.45);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn {
      animation: fadeIn 0.8s ease-out forwards;
    }
  </style>
</head>

<body class="relative min-h-screen flex items-center justify-center overflow-hidden text-gray-100">

  <!-- Background foto pegunungan -->
  <div class="absolute inset-0 z-0">
    <img src="app/assets/img/kawah.jpg" 
         alt="Gunung Background" 
         class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-br from-green-950/80 via-green-900/60 to-gray-900/70"></div>
  </div>

  <!-- Card login -->
  <div class="relative z-10 bg-glass p-8 rounded-3xl shadow-2xl w-full max-w-md animate-fadeIn border border-green-700/30">
    <div class="text-center mb-6">
      <h1 class="text-3xl font-extrabold text-green-400 tracking-wide">Rental Pendaki</h1>
      <p class="text-green-200 text-sm mt-1">Login Admin</p>
    </div>

    <?php if (isset($error)): ?>
      <p class="bg-red-700/70 text-red-100 text-sm p-2 rounded mb-3 text-center shadow"><?= $error ?></p>
    <?php endif; ?>

    <form action="?page=auth&action=doLogin" method="POST" class="space-y-4">
      <div>
        <input type="text" name="username" placeholder="Username" required
               class="w-full px-4 py-3 rounded-lg bg-green-950/60 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 transition shadow-inner">
      </div>
      <div>
        <input type="password" name="password" placeholder="Password" required
               class="w-full px-4 py-3 rounded-lg bg-green-950/60 text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 transition shadow-inner">
      </div>
      <button type="submit"
              class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg shadow-md transition transform hover:-translate-y-1 hover:shadow-green-900/40">
        Masuk
      </button>
    </form>

    <p class="text-center text-sm text-green-300 mt-6">
      © <?= date('Y') ?> Rental Pendaki. Semua Hak Dilindungi.
    </p>
  </div>

</body>
</html>
