<?php
$pageTitle = "Kết quả bài kiểm tra";
require_once dirname(__DIR__) . '/layouts/header.php';
$isPassed = !empty($result['trang_thai_dat']);
?>

<div class="w-full max-w-4xl mx-auto space-y-6">
    <!-- Result Summary Card -->
    <div class="udemy-card-static p-6 sm:p-8 text-center">
        <div class="w-20 h-20 rounded-2xl mx-auto mb-4 flex items-center justify-center text-4xl shadow-xs
                    <?= $isPassed ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-rose-100 text-rose-700 border border-rose-200' ?>">
            <?= $isPassed ? '🏆' : '💪' ?>
        </div>

        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1c1d1f] tracking-tight mb-1">
            <?= $isPassed ? 'Chúc mừng! Bạn đã đạt bài kiểm tra' : 'Rất tiếc! Bạn chưa đạt điểm yêu cầu' ?>
        </h1>
        <p class="text-xs sm:text-sm text-[#6a6f73] mb-6"><?= htmlspecialchars($exam['tieu_de'] ?? 'Bài kiểm tra') ?></p>

        <!-- Stats Counter -->
        <div class="grid grid-cols-3 gap-4 max-w-lg mx-auto p-4 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc] mb-6">
            <div>
                <span class="block text-[11px] text-[#6a6f73] uppercase font-bold tracking-wider">Điểm đạt được</span>
                <span class="text-2xl font-extrabold text-[#5624d0]"><?= $result['diem_dat_duoc'] ?></span>
                <span class="text-xs text-[#6a6f73]">/ <?= $result['tong_diem'] ?></span>
            </div>
            <div>
                <span class="block text-[11px] text-[#6a6f73] uppercase font-bold tracking-wider">Tỷ lệ chính xác</span>
                <span class="text-2xl font-extrabold <?= $isPassed ? 'text-emerald-700' : 'text-rose-600' ?>">
                    <?= round(($result['diem_dat_duoc'] / max(1, $result['tong_diem'])) * 100, 1) ?>%
                </span>
                <span class="text-xs text-[#6a6f73] block">Yêu cầu: <?= $exam['diem_dat'] ?>%</span>
            </div>
            <div>
                <span class="block text-[11px] text-[#6a6f73] uppercase font-bold tracking-wider">Thời gian làm</span>
                <span class="text-2xl font-extrabold text-[#1c1d1f]">
                    <?= floor(($result['thoi_gian_lam_giay'] ?? 0) / 60) ?>m
                </span>
                <span class="text-xs text-[#6a6f73]"><?= ($result['thoi_gian_lam_giay'] ?? 0) % 60 ?>s</span>
            </div>
        </div>

        <?php if ($isPassed && $exam['loai_bai_test'] === 'cap_do'): ?>
            <div class="p-4 bg-[#f3e8ff] border border-[#e9d5ff] rounded-xl text-[#5624d0] text-sm font-bold mb-6 flex items-center justify-center gap-2">
                <span>🔓</span> Cấp độ tiếp theo trong lộ trình của bạn đã được tự động MỞ KHÓA thành công!
            </div>
        <?php endif; ?>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="index.php?action=personal_analytics" class="udemy-btn-purple w-full sm:w-auto px-6 py-3 text-sm font-bold shadow-xs">
                📊 Xem báo cáo năng lực cá nhân
            </a>
            <a href="index.php?action=learning_path" class="udemy-btn-secondary w-full sm:w-auto px-6 py-3 text-sm font-bold">
                🗺️ Quay lại lộ trình học
            </a>
        </div>
    </div>

    <!-- Detailed Question Breakdown -->
    <div class="udemy-card-static p-6">
        <h2 class="text-lg font-extrabold text-[#1c1d1f] mb-4 pb-3 border-b border-[#d1d7dc] flex items-center gap-2">
            <span>📝</span> Chi tiết bài làm của bạn
        </h2>

        <div class="space-y-4">
            <?php foreach ($details as $idx => $d): ?>
                <div class="p-4 rounded-xl border <?= $d['ket_qua_dung_sai'] == 1 ? 'border-emerald-300 bg-emerald-50/30' : 'border-rose-300 bg-rose-50/30' ?>">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded <?= $d['ket_qua_dung_sai'] == 1 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' ?>">
                                Câu <?= $idx + 1 ?>: <?= $d['ket_qua_dung_sai'] == 1 ? 'ĐÚNG (+ ' . $d['diem_dat_duoc'] . 'đ)' : 'SAI (0đ)' ?>
                            </span>
                            <span class="text-xs font-bold text-[#5624d0] uppercase tracking-wider">
                                Kỹ năng <?= ucfirst($d['ky_nang']) ?>
                            </span>
                        </div>
                        <?php if ($d['ket_qua_dung_sai'] == 0): ?>
                            <a href="index.php?action=redo_question&id=<?= $d['cau_hoi_id'] ?>" 
                               class="text-xs font-bold text-rose-700 hover:text-rose-900 bg-rose-100 px-3 py-1 rounded-md transition">
                                ↺ Luyện lại câu này
                            </a>
                        <?php endif; ?>
                    </div>

                    <p class="text-sm font-bold text-[#1c1d1f] mb-2"><?= htmlspecialchars($d['noi_dung_cau_hoi']) ?></p>

                    <div class="text-xs space-y-1">
                        <div>
                            <span class="text-[#6a6f73]">Câu trả lời của bạn:</span>
                            <span class="font-bold <?= $d['ket_qua_dung_sai'] == 1 ? 'text-emerald-700' : 'text-rose-700' ?>">
                                <?= htmlspecialchars($d['cau_tra_loi_hoc_vien'] ?: '(Chưa có câu trả lời)') ?>
                            </span>
                        </div>
                        <?php if ($d['ket_qua_dung_sai'] == 0 && !empty($d['dap_an_list'])): ?>
                            <div>
                                <span class="text-[#6a6f73]">Đáp án chính xác:</span>
                                <span class="text-emerald-700 font-bold">
                                    <?php 
                                    $corrects = [];
                                    foreach ($d['dap_an_list'] as $ans) {
                                        if ($ans['la_dap_an_dung'] == 1) {
                                            $corrects[] = $ans['noi_dung_dap_an'];
                                        }
                                    }
                                    echo htmlspecialchars(implode(' | ', $corrects));
                                    ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
