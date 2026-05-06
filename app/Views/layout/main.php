<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SyIAR Gemilang') ?></title>
    
    <!-- Load Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Vite Asset Builder (Development Mode) -->
    <?php if (ENVIRONMENT === 'development'): ?>
        <script type="module" src="http://localhost:5173/@vite/client"></script>
        <script type="module" src="http://localhost:5173/resources/js/app.js"></script>
    <?php else: ?>
        <!-- Production Compiled Assets akan diletakkan di sini -->
    <?php endif; ?>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans">

    <div class="min-h-screen flex flex-col">
        <!-- Navbar Sederhana -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-indigo-600 rounded flex items-center justify-center text-white font-bold">S</div>
                    <h1 class="text-xl font-bold text-gray-900">SyIAR Gemilang</h1>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <!-- Global Flash Messages via Alpine.js -->
            <?php if (session()->getFlashdata('success')): ?>
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" 
                     x-transition.duration.500ms
                     class="mb-6 p-4 rounded-md bg-green-50 border-l-4 border-green-500 flex items-start shadow-sm">
                    <div class="flex-1 text-green-700 text-sm font-medium">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                    <button @click="show = false" class="text-green-500 hover:text-green-700">&times;</button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>

</body>
</html>