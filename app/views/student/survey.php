<?php
$pageTitle = "Khảo sát mục tiêu học tập";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="max-w-4xl mx-auto space-y-5 my-2">
    <div class="udemy-card-static p-6 sm:p-8">
        <div class="text-center mb-8 pb-5 border-b border-[#d1d7dc]">
            <span class="inline-block px-3 py-1 bg-[#f3e8ff] text-[#5624d0] rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                Bước 1: Khởi động lộ trình
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1c1d1f] tracking-tight">Khảo sát cá nhân hóa lộ trình</h1>
            <p class="text-xs sm:text-sm text-[#6a6f73] mt-1">Chọn ngôn ngữ mục tiêu và thời gian học mỗi ngày để hệ thống đề xuất lộ trình tối ưu</p>
        </div>

        <form action="index.php?action=survey_post" method="POST" class="space-y-6">
            <!-- 1. Chọn Ngôn Ngữ -->
            <div>
                <label class="block text-sm font-extrabold text-[#1c1d1f] mb-3">1. Bạn muốn bắt đầu học ngôn ngữ nào?</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <?php foreach ($languages as $lang): 
                        $surveyId = $currentSurvey['mon_hoc_id'] ?? ($currentSurvey['ngon_ngu_id'] ?? null);
                        $isChecked = (!empty($surveyId) && $surveyId == $lang['id']) || (empty($surveyId) && in_array($lang['ma_mon_hoc'] ?? ($lang['ma_ngon_ngu'] ?? ''), ['EN', 'TIENG_ANH']));
                    ?>
                        <label class="relative flex flex-col items-center justify-center p-4 rounded-xl border border-[#d1d7dc] hover:border-[#1c1d1f] cursor-pointer transition has-[:checked]:border-[#5624d0] has-[:checked]:ring-2 has-[:checked]:ring-[#5624d0]/20 has-[:checked]:bg-[#f3e8ff]/40 group">
                            <input type="radio" name="language_id" value="<?= $lang['id'] ?>" class="sr-only" required <?= $isChecked ? 'checked' : '' ?>>
                            <span class="text-3xl mb-2"><?= $lang['bieu_tuong'] ?? ($lang['co_quoc_gia'] ?? '📚') ?></span>
                            <span class="font-extrabold text-sm text-[#1c1d1f] group-hover:text-[#5624d0]"><?= htmlspecialchars($lang['ten_mon_hoc'] ?? ($lang['ten_ngon_ngu'] ?? '')) ?></span>
                            <span class="text-[11px] text-[#6a6f73] font-medium mt-0.5"><?= $lang['ma_mon_hoc'] ?? ($lang['ma_ngon_ngu'] ?? '') ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 2. Mục Tiêu Học Tập -->
            <div>
                <label class="block text-sm font-extrabold text-[#1c1d1f] mb-3">2. Mục tiêu trọng tâm của bạn là gì?</label>
                <div class="space-y-2.5">
                    <?php 
                    $targets = [
                        'Giao tiếp đời sống và phản xạ tự nhiên 4 kỹ năng',
                        'Phục vụ công việc, phỏng vấn và thăng tiến nghề nghiệp',
                        'Luyện thi chứng chỉ quốc tế (IELTS/HSK/TOPIK/JLPT)',
                        'Du học, định cư hoặc yêu thích văn hóa ngôn ngữ'
                    ];
                    $savedTarget = $currentSurvey['muc_tieu_hoc'] ?? '';
                    $selectedTarget = in_array($savedTarget, $targets, true) ? $savedTarget : $targets[0];
                    foreach ($targets as $t):
                    ?>
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-[#d1d7dc] hover:border-[#1c1d1f] hover:bg-[#f7f9fa] cursor-pointer transition has-[:checked]:border-[#5624d0] has-[:checked]:bg-[#f3e8ff]/40">
                            <input type="radio" name="target" value="<?= htmlspecialchars($t) ?>" class="accent-[#5624d0]" <?= $selectedTarget === $t ? 'checked' : '' ?>>
                            <span class="text-sm font-semibold text-[#1c1d1f]"><?= $t ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 3. Thời Gian Học Mỗi Ngày -->
            <div>
                <label class="block text-sm font-extrabold text-[#1c1d1f] mb-3">3. Bạn có thể dành bao nhiêu thời gian mỗi ngày?</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    <?php 
                    $times = ['15 phút/ngày', '30 phút/ngày', '1 giờ/ngày', '2 giờ/ngày'];
                    $savedTime = $currentSurvey['thoi_gian_moi_ngay'] ?? '';
                    $selectedTime = in_array($savedTime, $times, true) ? $savedTime : '30 phút/ngày';
                    foreach ($times as $tm):
                    ?>
                        <label class="p-3 rounded-xl border border-[#d1d7dc] text-center cursor-pointer hover:border-[#1c1d1f] has-[:checked]:border-[#5624d0] has-[:checked]:bg-[#5624d0] has-[:checked]:text-white transition">
                            <input type="radio" name="time_per_day" value="<?= $tm ?>" class="sr-only" <?= $selectedTime === $tm ? 'checked' : '' ?>>
                            <span class="text-xs font-bold block"><?= $tm ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="pt-5 border-t border-[#d1d7dc] flex flex-col sm:flex-row gap-3">
                <button type="submit" name="submit_action" value="test" class="udemy-btn-purple flex-1 py-3.5 text-sm font-bold shadow-xs text-center flex items-center justify-center gap-2">
                    <span>🎯</span> Lưu Khảo Sát & Làm Test Đầu Vào Ngay (Khuyên dùng)
                </button>
                <button type="submit" name="submit_action" value="path" class="udemy-btn-secondary py-3.5 px-6 text-sm font-bold text-center flex items-center justify-center gap-2">
                    <span>🗺️</span> Lưu & Vào Lộ Trình Học
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
