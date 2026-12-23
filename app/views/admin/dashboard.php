<?php
$pageTitle = "Quản trị hệ thống";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full space-y-6">
    <!-- Header Banner (Udemy Dark Accent Card) -->
    <div class="rounded-2xl bg-gradient-to-r from-[#1c1d1f] via-[#2d2f31] to-[#1c1d1f] text-white p-6 sm:p-7 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <div class="flex items-center gap-2.5 mb-1.5">
                <span class="px-2.5 py-0.5 rounded bg-[#eceb98] text-[#3d3c0a] text-[11px] font-bold uppercase tracking-wider">
                    Quản trị hệ thống
                </span>
                <span class="text-xs text-slate-300 font-medium">Toàn quyền điều phối</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight flex items-center gap-2.5">
                <span>🛡️</span> Bảng điều khiển quản trị viên
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">
                Giám sát toàn bộ hoạt động đào tạo 4 kỹ năng (Anh – Trung – Hàn – Nhật) và quản lý đội ngũ giảng viên
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="index.php?action=create_teacher" class="udemy-btn-purple px-4 py-2.5 text-xs font-bold shadow-xs">
                + Cấp tài khoản giảng viên
            </a>
            <a href="index.php?action=error_analytics" class="px-4 py-2.5 rounded-md bg-white/10 hover:bg-white/20 text-white border border-white/20 font-bold text-xs transition">
                📉 Xem điểm yếu toàn hệ thống
            </a>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="udemy-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#f3e8ff] text-[#5624d0] flex items-center justify-center text-2xl font-bold shrink-0">
                🎓
            </div>
            <div>
                <span class="text-[11px] text-[#6a6f73] uppercase font-bold tracking-wider block">Tổng học viên</span>
                <span class="text-2xl font-extrabold text-[#1c1d1f]"><?= $stats['total_students'] ?? 0 ?></span>
            </div>
        </div>

        <div class="udemy-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#1c1d1f] text-white flex items-center justify-center text-2xl font-bold shrink-0">
                👨‍🏫
            </div>
            <div>
                <span class="text-[11px] text-[#6a6f73] uppercase font-bold tracking-wider block">Tổng giảng viên</span>
                <span class="text-2xl font-extrabold text-[#1c1d1f]"><?= $stats['total_teachers'] ?? 0 ?></span>
            </div>
        </div>

        <div class="udemy-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#eceb98] text-[#3d3c0a] flex items-center justify-center text-2xl font-bold shrink-0">
                📝
            </div>
            <div>
                <span class="text-[11px] text-[#6a6f73] uppercase font-bold tracking-wider block">Lượt làm bài test</span>
                <span class="text-2xl font-extrabold text-[#1c1d1f]"><?= $stats['total_exams_taken'] ?? 0 ?></span>
            </div>
        </div>

        <div class="udemy-card p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-2xl font-bold shrink-0">
                🏆
            </div>
            <div>
                <span class="text-[11px] text-[#6a6f73] uppercase font-bold tracking-wider block">Tỷ lệ đạt trung bình</span>
                <span class="text-2xl font-extrabold text-emerald-700"><?= $stats['pass_rate'] ?? 0 ?>%</span>
            </div>
        </div>
    </div>

    <!-- 2 Tables: Teachers List & Languages -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Teachers (7 cols) -->
        <div class="lg:col-span-7 udemy-card-static p-6">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#d1d7dc]">
                <h3 class="text-base font-extrabold text-[#1c1d1f] flex items-center gap-2">
                    <span>👨‍🏫</span> Danh sách giảng viên được cấp quyền
                </h3>
                <a href="index.php?action=create_teacher" class="text-xs font-bold text-[#5624d0] hover:underline">+ Quản lý & Thêm mới ➔</a>
            </div>

            <div class="space-y-2.5">
                <?php foreach ($teachers as $t): ?>
                    <a href="index.php?action=view_teacher&id=<?= $t['id'] ?>" 
                       class="p-3.5 rounded-xl border border-[#d1d7dc] flex items-center justify-between hover:border-[#1c1d1f] hover:bg-[#f7f9fa] transition group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#1c1d1f] group-hover:bg-[#5624d0] text-white font-bold flex items-center justify-center text-sm transition-colors">
                                <?= mb_substr($t['ho_ten'], 0, 1) ?>
                            </div>
                            <div>
                                <span class="text-xs sm:text-sm font-bold text-[#1c1d1f] group-hover:text-[#5624d0] block transition-colors"><?= htmlspecialchars($t['ho_ten']) ?></span>
                                <span class="text-[11px] text-[#6a6f73]"><?= htmlspecialchars($t['email']) ?></span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-2.5 py-1 rounded text-[11px] font-bold bg-[#f3e8ff] text-[#5624d0] inline-block">
                                <?= $t['co_quoc_gia'] ?> <?= htmlspecialchars($t['ten_ngon_ngu']) ?>
                            </span>
                            <span class="block text-[10px] text-[#6a6f73] mt-1"><?= htmlspecialchars($t['chuyen_mon'] ?? '') ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Languages & Roadmaps (5 cols) -->
        <div class="lg:col-span-5 udemy-card-static p-6">
            <div class="pb-3 mb-4 border-b border-[#d1d7dc]">
                <h3 class="text-base font-extrabold text-[#1c1d1f] flex items-center gap-2">
                    <span>🌐</span> Các môn ngoại ngữ chuẩn hóa
                </h3>
                <p class="text-xs text-[#6a6f73] mt-0.5">Mỗi ngôn ngữ gồm 4 cấp độ lộ trình từ Cơ bản đến Nâng cao</p>
            </div>

            <div class="space-y-3">
                <?php foreach ($languages as $lang): ?>
                    <div class="p-3.5 rounded-xl border border-[#d1d7dc] bg-[#f7f9fa] flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl"><?= $lang['co_quoc_gia'] ?></span>
                            <div>
                                <span class="text-xs sm:text-sm font-bold text-[#1c1d1f] block"><?= htmlspecialchars($lang['ten_ngon_ngu']) ?> (<?= $lang['ma_ngon_ngu'] ?>)</span>
                                <span class="text-[11px] text-[#6a6f73]"><?= htmlspecialchars($lang['mo_ta']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
