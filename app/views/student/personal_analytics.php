<?php
$pageTitle = "Báo cáo năng lực cá nhân 4 kỹ năng";
require_once dirname(__DIR__) . '/layouts/header.php';

// Chuẩn bị dữ liệu cho Chart.js
$radarLabels = [];
$radarData = [];
foreach ($competencyRadar as $k => $info) {
    $radarLabels[] = $info['ten'];
    $radarData[] = (float)$info['ti_le'];
}
?>

<div class="w-full space-y-6">
    <!-- Header Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-[#1c1d1f] via-[#2d2f31] to-[#1c1d1f] text-white p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded bg-[#eceb98] text-[#3d3c0a] text-[10px] font-bold uppercase tracking-wider">
                    Phân tích AI
                </span>
                <span class="text-xs text-slate-300">Cập nhật thời gian thực</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight flex items-center gap-2">
                <span>📊</span> Báo cáo năng lực cá nhân 4 kỹ năng
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">
                Hệ thống tự động phân tích điểm mạnh, điểm yếu của học viên: 
                <span class="font-bold text-[#e4d3ff]"><?= htmlspecialchars($studentInfo['ho_ten'] ?? 'Học viên') ?></span>
            </p>
        </div>

        <a href="index.php?action=learning_path" class="udemy-btn-purple px-5 py-2.5 text-xs font-bold shadow-xs shrink-0 flex items-center gap-1.5">
            <span>🗺️</span> Tiếp tục học theo lộ trình ➔
        </a>
    </div>

    <!-- Alert cảnh báo kỹ năng yếu nhất -->
    <?php if (!empty($weakestSkills)): ?>
        <div class="udemy-card-static p-5 bg-white border-rose-300 border-l-4 border-l-rose-600 flex items-start sm:items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-xl shrink-0">⚠️</div>
            <div>
                <h3 class="text-sm font-extrabold text-rose-900">
                    Cảnh báo năng lực: Bạn đang yếu nhất ở kỹ năng <span class="underline decoration-rose-500"><?= implode(' và ', $weakestSkills) ?></span>
                </h3>
                <p class="text-xs text-[#6a6f73] mt-0.5">
                    Hãy xem lại các câu từng làm sai bên dưới và bấm nút <strong class="text-[#1c1d1f]">"Luyện lại câu này"</strong> để khắc phục lỗ hổng kiến thức trước khi thi cấp độ tiếp theo.
                </p>
            </div>
        </div>
    <?php else: ?>
        <div class="udemy-card-static p-5 bg-white border-emerald-300 border-l-4 border-l-emerald-600 flex items-center gap-3.5 text-emerald-900 text-sm font-bold">
            <span class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl shrink-0">🌟</span>
            <div>
                Bạn đang duy trì phong độ rất tốt và đồng đều trên cả 4 Kỹ năng (Nghe, Nói, Đọc, Viết)! Hãy tiếp tục phát huy!
            </div>
        </div>
    <?php endif; ?>

    <!-- Grid: Radar Chart + 4 Skills Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Radar Chart Container (Left 6 cols) -->
        <div class="lg:col-span-6 udemy-card-static p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-extrabold text-[#1c1d1f] mb-1 flex items-center gap-2">
                    <span>🕸️</span> Biểu đồ radar năng lực 4 kỹ năng
                </h2>
                <p class="text-xs text-[#6a6f73] mb-4">Mô phỏng cân bằng 4 kỹ năng Nghe - Nói - Đọc - Viết</p>
            </div>

            <div class="chart-container py-2">
                <canvas id="studentRadarCanvas" height="320"></canvas>
            </div>

            <div class="text-center text-[11px] text-[#6a6f73] mt-2 border-t border-[#d1d7dc] pt-3">
                * Dữ liệu được tính toán thời gian thực từ tất cả bài test và bài kiểm tra bạn đã làm.
            </div>
        </div>

        <!-- 4 Skills Detail Cards (Right 6 cols) -->
        <div class="lg:col-span-6 space-y-3.5">
            <?php 
            $icons = ['nghe' => '🎧', 'noi' => '🗣️', 'doc' => '📖', 'viet' => '✍️'];
            foreach ($competencyRadar as $skillKey => $skill): 
                $rate = (float)$skill['ti_le'];
            ?>
                <div class="udemy-card p-5 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-[#f3e8ff] text-[#5624d0] flex items-center justify-center text-xl font-bold shrink-0">
                            <?= $icons[$skillKey] ?? '📚' ?>
                        </div>
                        <div>
                            <span class="text-sm font-extrabold text-[#1c1d1f] block"><?= $skill['ten'] ?></span>
                            <span class="text-xs text-[#6a6f73]">
                                Đã làm: <strong class="text-[#1c1d1f]"><?= $skill['tong'] ?></strong> câu • Đúng: <strong class="text-[#1c1d1f]"><?= $skill['dung'] ?></strong> câu
                            </span>
                        </div>
                    </div>

                    <div class="text-right min-w-[100px]">
                        <span class="text-xl font-extrabold <?= $rate >= 75 ? 'text-emerald-700' : ($rate >= 50 ? 'text-[#5624d0]' : 'text-rose-600') ?>">
                            <?= $rate ?>%
                        </span>
                        <div class="w-24 h-2 bg-[#e4e8eb] rounded-full overflow-hidden mt-1.5 ml-auto">
                            <div class="h-full <?= $rate >= 75 ? 'bg-emerald-600' : ($rate >= 50 ? 'bg-[#5624d0]' : 'bg-rose-500') ?>" 
                                 style="width: <?= $rate ?>%"></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Danh Sách Câu Hỏi Từng Làm Sai (Mistakes Bank) -->
    <div class="udemy-card-static p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-4 border-b border-[#d1d7dc]">
            <div>
                <h2 class="text-lg font-extrabold text-[#1c1d1f] flex items-center gap-2">
                    <span>💡</span> Ngân hàng lỗi sai cá nhân của bạn
                </h2>
                <p class="text-xs text-[#6a6f73]">Các câu hỏi bạn từng trả lời chưa chính xác. Hãy làm lại để xóa khỏi danh sách điểm yếu!</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 self-start sm:self-auto">
                <?= count($wrongQuestions) ?> câu cần luyện lại
            </span>
        </div>

        <?php if (empty($wrongQuestions)): ?>
            <div class="py-12 text-center">
                <span class="text-4xl block mb-2">🎉</span>
                <p class="text-sm font-bold text-[#1c1d1f]">Tuyệt vời! Hiện tại bạn không có câu hỏi nào bị làm sai.</p>
                <p class="text-xs text-[#6a6f73] mt-1">Hãy tiếp tục học các bài học mới hoặc làm bài kiểm tra cấp độ.</p>
            </div>
        <?php else: ?>
            <div class="space-y-3.5">
                <?php foreach ($wrongQuestions as $idx => $wq): ?>
                    <div class="p-4 rounded-xl border border-[#d1d7dc] bg-white hover:border-[#1c1d1f] transition flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase
                                    <?= $wq['ky_nang'] === 'nghe' ? 'badge-skill-nghe' : ($wq['ky_nang'] === 'noi' ? 'badge-skill-noi' : ($wq['ky_nang'] === 'doc' ? 'badge-skill-doc' : 'badge-skill-viet')) ?>">
                                    <?= ucfirst($wq['ky_nang']) ?>
                                </span>
                                <span class="text-xs text-[#6a6f73] font-medium">
                                    • Đề: <?= htmlspecialchars($wq['tieu_de_bai_test']) ?>
                                </span>
                            </div>
                            <h4 class="text-sm font-bold text-[#1c1d1f]">
                                <?= htmlspecialchars($wq['noi_dung_cau_hoi']) ?>
                            </h4>
                            <?php if (!empty($wq['cau_tieng_viet'])): ?>
                                <p class="text-xs text-[#6a6f73] mt-1 italic">Gợi ý tiếng Việt: <?= htmlspecialchars($wq['cau_tieng_viet']) ?></p>
                            <?php endif; ?>
                            <div class="text-xs text-rose-700 mt-1">
                                Câu trả lời sai trước đây: <span class="font-bold">"<?= htmlspecialchars($wq['cau_tra_loi_hoc_vien'] ?: 'Chưa trả lời') ?>"</span>
                            </div>
                        </div>

                        <a href="index.php?action=redo_question&id=<?= $wq['cau_hoi_id'] ?>" 
                           class="udemy-btn-primary px-4 py-2.5 text-xs font-bold flex items-center gap-1.5 shrink-0">
                            <span>↺</span> Luyện lại câu này
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const labels = <?= json_encode($radarLabels) ?>;
    const data = <?= json_encode($radarData) ?>;
    ChartAnalytics.renderRadarChart('studentRadarCanvas', labels, data);
});
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
