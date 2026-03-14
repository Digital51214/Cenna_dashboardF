<?php 

include 'db.php'; 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>

    <title>Cenna Admin Panel</title>
</head>
<body>
    <body class="flex h-screen overflow-hidden bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-blue-900/20 via-[#050810] to-[#050810]">

    <aside class="w-72 glass-sidebar border-r border-white/5 flex flex-col p-6 shadow-2xl">
        <div class="mb-10 flex items-center gap-3 px-2">
            <div class="p-2 bg-blue-600/20 rounded-lg border border-blue-500/30">
                <i data-lucide="layout-dashboard" class="text-blue-400"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold tracking-wider uppercase">Cenna</h2>
                <p class="text-[10px] text-blue-300 uppercase tracking-widest font-bold">Admin Panel</p>
            </div>
        </div>
</body>
</html>