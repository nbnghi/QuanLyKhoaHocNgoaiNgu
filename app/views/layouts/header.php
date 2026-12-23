<?php
$sessDir = dirname(__DIR__, 2) . '/sessions';
if (!is_dir($sessDir)) {
    @mkdir($sessDir, 0777, true);
}
if (is_dir($sessDir)) {
    @session_save_path($sessDir);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentUser = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>E-Learning</title>
    
    <!-- Google Fonts: Hỗ trợ tiếng Việt và chữ tượng hình Châu Á -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&family=Noto+Sans+KR:wght@400;500;700&family=Noto+Sans+SC:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pastel: {
                            ocean: '#5E9CAE',
                            'ocean-dark': '#4C8597',
                            light: '#E6F4F7',
                            soft: '#D9EEF2',
                            mint: '#A8DADC',
                            bg: '#F7FAFC',
                            dark: '#1E293B',
                            muted: '#475569',
                            success: '#B7E4C7',
                            danger: '#FFCCD5'
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', '"Noto Sans SC"', '"Noto Sans JP"', '"Noto Sans KR"', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <!-- Custom Pastel Theme CSS -->
    <link rel="stylesheet" href="public/css/pastel.css">
    <!-- Udemy Theme CSS -->
    <link rel="stylesheet" href="public/css/udemy_theme.css">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Interactive Scripts -->
    <script src="public/js/speech_check.js"></script>
    <script src="public/js/word_reorder.js"></script>
    <script src="public/js/chart_analytics.js"></script>
</head>
<body class="bg-[#f7f9fa] text-[#1c1d1f] flex flex-col min-h-screen">
    <?php require_once __DIR__ . '/navbar.php'; ?>
    <main class="flex-grow w-full max-w-[1600px] mx-auto px-3 sm:px-6 py-4 sm:py-6">
        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="mb-5 p-4 rounded-xl bg-white border border-emerald-300 border-l-4 border-l-emerald-600 text-[#1c1d1f] text-sm font-semibold flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold shrink-0">✓</span>
                    <span><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-[#6a6f73] hover:text-[#1c1d1f] font-bold px-2">✕</button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="mb-5 p-4 rounded-xl bg-white border border-rose-300 border-l-4 border-l-rose-600 text-[#1c1d1f] text-sm font-semibold flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-sm font-bold shrink-0">!</span>
                    <span><?= htmlspecialchars($_SESSION['flash_error']) ?></span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-[#6a6f73] hover:text-[#1c1d1f] font-bold px-2">✕</button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>
