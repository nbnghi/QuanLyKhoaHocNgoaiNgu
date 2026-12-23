<?php
$pageTitle = "Thống kê điểm yếu học viên toàn hệ thống";
require_once dirname(__DIR__) . '/layouts/header.php';

// Chuẩn bị dữ liệu cho Chart.js Bar Chart
$barLabels = [];
$barData = [];
foreach ($skillFailureRates as $k => $f) {
    $barLabels[] = $f['ten'] . " ({$f['ti_le']}%)";
    $barData[] = (float)$f['ti_le'];
}
?>

<div class="w-full space-y-6">
    <!-- Header Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-[#1c1d1f] via-[#2d2f31] to-[#1c1d1f] text-white p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded bg-[#eceb98] text-[#3d3c0a] text-[10px] font-bold uppercase tracking-wider">
                    Phân tích dữ liệu
                </span>
                <span class="text-xs text-slate-300">Cập nhật theo kết quả bài thi</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight flex items-center gap-2">
                <span>📉</span> Dashboard thống kê điểm yếu học viên
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">
                Phân tích dữ liệu làm bài của toàn bộ học viên để giúp giảng viên phát hiện lỗ hổng và bổ sung bài giảng kịp thời
            </p>
        </div>

        <!-- Bộ Lọc Ngôn Ngữ & Cấp Độ -->
        <form action="index.php" method="GET" class="flex flex-wrap items-center gap-2 shrink-0">
            <input type="hidden" name="action" value="error_analytics">
            
            <select name="language_id" onchange="this.form.submit()" 
                    class="px-3.5 py-2 rounded-lg border border-white/20 text-xs font-bold text-[#1c1d1f] bg-white focus:outline-none">
                <option value="">Tất cả ngôn ngữ</option>
                <?php foreach ($allLanguages as $lang): ?>
                    <option value="<?= $lang['id'] ?>" <?= (isset($_GET['language_id']) && $_GET['language_id'] == $lang['id']) ? 'selected' : '' ?>>
                        <?= $lang['co_quoc_gia'] ?> <?= htmlspecialchars($lang['ten_ngon_ngu']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="level_id" onchange="this.form.submit()"
                    class="px-3.5 py-2 rounded-lg border border-white/20 text-xs font-bold text-[#1c1d1f] bg-white focus:outline-none">
                <option value="">Tất cả cấp độ</option>
                <?php foreach ($allLevels as $lvl): ?>
                    <option value="<?= $lvl['id'] ?>" <?= (isset($_GET['level_id']) && $_GET['level_id'] == $lvl['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($lvl['ten_cap_do']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <!-- 4 Skills Error Rates Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Biểu đồ cột phân bố lỗi sai (7 cols) -->
        <div class="lg:col-span-7 udemy-card-static p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-extrabold text-[#1c1d1f]">Tỷ lệ học sinh làm sai theo 4 kỹ năng</h2>
                    <p class="text-xs text-[#6a6f73]">Tỷ lệ sai (%) càng cao nghĩa là học sinh đang vướng kỹ năng đó càng nhiều</p>
                </div>
            </div>
            <div class="h-64">
                <canvas id="skillErrorBarCanvas"></canvas>
            </div>
        </div>

        <!-- 4 Skills Summary Card (5 cols) -->
        <div class="lg:col-span-5 space-y-3">
            <?php 
            $icons = ['nghe' => '🎧', 'noi' => '🗣️', 'doc' => '📖', 'viet' => '✍️'];
            foreach ($skillFailureRates as $k => $info):
                $failRate = (float)$info['ti_le'];
            ?>
                <div class="udemy-card p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-[#f3e8ff] text-[#5624d0] flex items-center justify-center font-bold text-lg">
                            <?= $icons[$k] ?? '📚' ?>
                        </div>
                        <div>
                            <span class="text-xs sm:text-sm font-extrabold text-[#1c1d1f] block">Kỹ năng <?= $info['ten'] ?></span>
                            <span class="text-[11px] text-[#6a6f73]">Tổng lượt làm: <strong class="text-[#1c1d1f]"><?= $info['tong'] ?></strong> • Lượt sai: <strong class="text-[#1c1d1f]"><?= $info['sai'] ?></strong></span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-lg font-extrabold <?= $failRate >= 50 ? 'text-rose-600' : ($failRate >= 25 ? 'text-[#b4690e]' : 'text-emerald-700') ?>">
                            <?= $failRate ?>%
                        </span>
                        <span class="text-[10px] text-[#6a6f73] block font-semibold">tỷ lệ sai</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bảng TOP 10 Câu Hỏi Bị Học Sinh Làm Sai Nhiều Nhất -->
    <div class="udemy-card-static p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-4 border-b border-[#d1d7dc]">
            <div>
                <h2 class="text-lg font-extrabold text-[#1c1d1f] flex items-center gap-2">
                    <span>🔥</span> Top 10 câu hỏi có tỷ lệ làm sai cao nhất toàn hệ thống
                </h2>
                <p class="text-xs text-[#6a6f73]">Các câu hỏi học sinh hay vướng mắc nhất để giảng viên chuẩn bị chuyên đề ôn tập bổ sung</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#f3e8ff] text-[#5624d0] self-start sm:self-auto">
                Cập nhật tức thời
            </span>
        </div>

        <?php if (empty($topFailedQuestions)): ?>
            <div class="py-12 text-center text-[#6a6f73]">
                <span class="text-3xl block mb-2">🎉</span>
                <p class="text-sm font-semibold text-[#1c1d1f]">Chưa có câu hỏi nào bị làm sai trong phạm vi lọc này.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-[#f7f9fa] text-[#1c1d1f] uppercase tracking-wider border-b border-[#d1d7dc]">
                            <th class="py-3 px-4 font-bold"># ID</th>
                            <th class="py-3 px-4 font-bold">Kỹ năng</th>
                            <th class="py-3 px-4 font-bold">Dạng câu</th>
                            <th class="py-3 px-4 font-bold">Nội dung câu hỏi & Gợi ý</th>
                            <th class="py-3 px-4 font-bold text-center">Tổng lượt</th>
                            <th class="py-3 px-4 font-bold text-center">Lượt sai</th>
                            <th class="py-3 px-4 font-bold text-right">Tỷ lệ sai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#d1d7dc]">
                        <?php foreach ($topFailedQuestions as $index => $q): ?>
                            <tr class="hover:bg-[#f7f9fa] transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-[#1c1d1f]">
                                    #<?= $q['id'] ?>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded text-[11px] font-bold uppercase
                                        <?= $q['ky_nang'] === 'nghe' ? 'badge-skill-nghe' : ($q['ky_nang'] === 'noi' ? 'badge-skill-noi' : ($q['ky_nang'] === 'doc' ? 'badge-skill-doc' : 'badge-skill-viet')) ?>">
                                        <?= ucfirst($q['ky_nang']) ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-[#6a6f73] font-semibold capitalize">
                                    <?= str_replace('_', ' ', $q['loai_cau_hoi']) ?>
                                </td>
                                <td class="py-3.5 px-4 max-w-md">
                                    <span class="font-bold text-[#1c1d1f] block">
                                        <?= htmlspecialchars($q['noi_dung_cau_hoi']) ?>
                                    </span>
                                    <?php if (!empty($q['cau_tieng_viet'])): ?>
                                        <span class="text-[11px] text-[#6a6f73] italic block mt-0.5">
                                            🇻🇳 Tiếng Việt: <?= htmlspecialchars($q['cau_tieng_viet']) ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="text-[10px] text-[#5624d0] font-semibold block mt-0.5">
                                        <?= $q['co_quoc_gia'] ?> Đề thi: <?= htmlspecialchars($q['tieu_de_test']) ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-[#1c1d1f]">
                                    <?= $q['tong_luot_tra_loi'] ?>
                                </td>
                                <td class="py-3.5 px-4 text-center font-extrabold text-rose-600">
                                    <?= $q['so_luot_lam_sai'] ?>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold
                                        <?= $q['ti_le_sai_phan_tram'] >= 50 ? 'bg-rose-100 text-rose-800' : 'bg-[#eceb98] text-[#3d3c0a]' ?>">
                                        <?= $q['ti_le_sai_phan_tram'] ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const labels = <?= json_encode($barLabels) ?>;
    const data = <?= json_encode($barData) ?>;
    ChartAnalytics.renderSkillErrorBarChart('skillErrorBarCanvas', labels, data);
});
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
