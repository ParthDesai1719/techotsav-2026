<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?? 'TECHOTSAV 2026' ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#4f46e5'
          }
        }
      }
    }
  </script>
</head>

<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white min-h-screen">

<div class="max-w-7xl mx-auto p-6">
  <header class="mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold tracking-wide">BMIIT TECHOTSAV 2026</h1>
    <a href="logout.php" class="text-sm text-red-400 hover:underline">Logout</a>
  </header>

  <main>
    <?= $content ?>
  </main>
</div>

</body>
</html>
