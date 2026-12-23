<?php
$pageTitle = "Lộ trình học tập cấp độ";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full space-y-6">

    <!-- 1. Top Header & Quick Language Switcher Bar (Udemy Dark Banner Accent) -->
    <div class="rounded-2xl bg-gradient-to-r from-[#1c1d1f] via-[#2d2f31] to-[#1c1d1f] text-white p-5 sm:p-6 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 shadow-sm">
        <div class="flex flex-wrap items-center gap-3 sm:gap-4">
            <div class="flex items-center gap-3.5">
                <span class="text-3xl w-14 h-14 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                    <?= $currentLanguage['co_quoc_gia'] ?? ($currentLanguage['bieu_tuong'] ?? '🌐') ?>
                </span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                            Lộ trình: <?= htmlspecialchars($currentLanguage['ten_ngon_ngu'] ?? ($currentLanguage['ten_mon_hoc'] ?? 'Ngoại ngữ')) ?>
                        </h1>
                        <span class="px-2.5 py-0.5 rounded bg-[#eceb98] text-[#3d3c0a] text-[10px] font-bold uppercase tracking-wider">
                            <?= $currentLanguage['ma_mon_hoc'] ?? ($currentLanguage['ma_ngon_ngu'] ?? '') ?>
                        </span>
                    </div>
                    <p class="text-xs text-slate-300 mt-1">
                        Chu trình sư phạm chuẩn hóa: 
                        <span class="font-bold text-[#e4d3ff]">Nghe ➔ Nói ➔ Đọc ➔ Viết</span> tuần tự theo từng cấp độ
                    </p>
                </div>
            </div>
        </div>

        <!-- 1-Click Interactive Subject Switcher -->
        <?php if (!empty($allLanguages) && count($allLanguages) > 1): ?>
            <div class="w-full lg:w-auto flex flex-col sm:flex-row items-start sm:items-center gap-2 pt-3 lg:pt-0 border-t lg:border-t-0 border-white/15">
                <span class="text-xs font-semibold text-slate-300 shrink-0 hidden xl:inline">Đổi môn học:</span>
                <div class="flex flex-wrap items-center gap-1.5 w-full sm:w-auto">
                    <?php foreach ($allLanguages as $lang): 
                        $isActive = ($lang['id'] == $currentLanguage['id']);
                    ?>
                        <form action="index.php?action=switch_language" method="POST" class="inline">
                            <input type="hidden" name="language_id" value="<?= $lang['id'] ?>">
                            <button type="submit" 
                                    class="px-3.5 py-2 rounded-lg text-xs font-bold transition flex items-center gap-1.5 <?= $isActive ? 'bg-[#5624d0] text-white shadow-xs ring-1 ring-white/30' : 'bg-white/10 hover:bg-white/20 text-slate-200 border border-white/15' ?>">
                                <span><?= $lang['bieu_tuong'] ?? ($lang['co_quoc_gia'] ?? '🌐') ?></span>
                                <span><?= htmlspecialchars($lang['ten_mon_hoc'] ?? ($lang['ten_ngon_ngu'] ?? '')) ?></span>
                                <?= $isActive ? '<span class="text-[9px] text-emerald-300">●</span>' : '' ?>
                            </button>
                        </form>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="w-full lg:w-auto flex items-center justify-end pt-3 lg:pt-0 border-t lg:border-t-0 border-white/15">
                <a href="index.php?action=home#danh-muc-khoa-hoc" 
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-bold text-white bg-[#5624d0] hover:bg-[#401b9c] transition shadow-xs">
                    <span>➕</span>
                    <span>Học thêm môn khác</span>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Daily Goal & Learning Streak Bar -->
    <?php if (!empty($dailyGoalStats)): ?>
        <div class="bg-white border border-[#d1d7dc] rounded-xl p-4 sm:p-5 mb-6 shadow-xs">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-7">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div class="flex items-center gap-2">
                            <span class="text-base" aria-hidden="true">🎯</span>
                            <span class="text-sm font-extrabold text-[#1c1d1f]">
                                Hôm nay đã hoàn thành <?= (int)$dailyGoalStats['completed_today'] ?>/<?= (int)$dailyGoalStats['goal_lessons'] ?> bài học
                            </span>
                            <?php if ($dailyGoalStats['goal_reached']): ?>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                    ✓ Đạt mục tiêu
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded bg-[#f7f9fa] border border-[#d1d7dc] font-semibold text-[#1c1d1f]">
                                ⏱ <?= htmlspecialchars($dailyGoalStats['goal_label']) ?>
                            </span>
                            <a href="index.php?action=survey" class="font-bold text-[#5624d0] hover:underline">
                                Đổi mục tiêu
                            </a>
                        </div>
                    </div>
                    <div class="w-full h-2.5 bg-[#e4e8eb] rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 <?= $dailyGoalStats['goal_reached'] ? 'bg-emerald-600' : 'bg-[#5624d0]' ?>"
                             style="width: <?= (int)$dailyGoalStats['goal_percent'] ?>%"></div>
                    </div>
                    <div class="mt-1.5 flex items-center justify-between text-xs text-[#6a6f73]">
                        <?php if ($dailyGoalStats['goal_reached']): ?>
                            <span class="text-emerald-700 font-semibold">Bạn đã hoàn thành mục tiêu học tập hôm nay!</span>
                        <?php else: ?>
                            <span>Còn <?= (int)$dailyGoalStats['remaining_lessons'] ?> bài học nữa để hoàn thành mục tiêu hôm nay.</span>
                        <?php endif; ?>
                        <span class="font-bold text-[#1c1d1f]"><?= (int)$dailyGoalStats['goal_percent'] ?>%</span>
                    </div>
                </div>

                <div class="lg:col-span-5 lg:border-l lg:border-[#d1d7dc] lg:pl-5 flex flex-col sm:flex-row lg:flex-col xl:flex-row sm:items-center lg:items-stretch xl:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-extrabold <?= $dailyGoalStats['streak'] > 0 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-[#f7f9fa] text-[#1c1d1f] border border-[#d1d7dc]' ?>">
                                🔥 <?= (int)$dailyGoalStats['streak'] ?> ngày liên tiếp
                            </span>
                            <?php if ($dailyGoalStats['longest_streak'] > 0): ?>
                                <span class="text-xs font-semibold text-[#6a6f73]">
                                    Kỷ lục: <?= (int)$dailyGoalStats['longest_streak'] ?> ngày
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-xs mt-1.5 <?= $dailyGoalStats['studied_today'] ? 'text-emerald-700 font-semibold' : 'text-[#6a6f73]' ?>">
                            <?php if ($dailyGoalStats['studied_today']): ?>
                                ✓ Đã duy trì chuỗi học tập hôm nay
                            <?php elseif ($dailyGoalStats['streak'] > 0): ?>
                                Hoàn thành 1 bài hôm nay để giữ chuỗi!
                            <?php else: ?>
                                Hoàn thành 1 bài hôm nay để bắt đầu chuỗi mới
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0" aria-label="Hoạt động 7 ngày gần nhất">
                        <?php foreach ($dailyGoalStats['recent_7_days'] as $day): ?>
                            <div class="flex flex-col items-center gap-1" title="<?= htmlspecialchars($day['date']) ?>">
                                <span class="text-[10px] font-bold <?= $day['is_today'] ? 'text-[#5624d0]' : 'text-[#6a6f73]' ?>">
                                    <?= htmlspecialchars($day['label']) ?>
                                </span>
                                <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold <?= $day['is_active'] ? 'bg-[#5624d0] text-white' : ($day['is_today'] ? 'bg-white border-2 border-dashed border-[#5624d0] text-[#5624d0]' : 'bg-[#f7f9fa] border border-[#d1d7dc] text-[#9ca3af]') ?>">
                                    <?= $day['is_active'] ? '✓' : '·' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- 2. Levels Chain -->
    <div class="space-y-5">
        <?php foreach ($levels as $lvlIndex => $lvl): ?>
            <?php 
            $isUnlocked = $lvl['trang_thai_khoa'] === 'mo_khoa' || $lvl['trang_thai_khoa'] === 'hoan_thanh';
            $isCompleted = $lvl['trang_thai_khoa'] === 'hoan_thanh';
            ?>
            <div class="udemy-card-static p-5 sm:p-6 transition-all <?= $isUnlocked ? 'border-[#d1d7dc]' : 'border-[#d1d7dc] opacity-70 bg-[#f7f9fa]' ?>">
                
                <!-- Level Top Header Bar -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-4 mb-4 border-b border-[#d1d7dc]">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center text-lg font-extrabold shrink-0
                                    <?= $isCompleted ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : ($isUnlocked ? 'bg-[#1c1d1f] text-white' : 'bg-[#e4e8eb] text-[#6a6f73]') ?>">
                            <?= $isCompleted ? '✓' : ($isUnlocked ? ($lvlIndex + 1) : '🔒') ?>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-base sm:text-lg font-extrabold text-[#1c1d1f]"><?= htmlspecialchars($lvl['ten_cap_do']) ?></h2>
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold
                                            <?= $isCompleted ? 'bg-emerald-100 text-emerald-800' : ($isUnlocked ? 'bg-[#f3e8ff] text-[#5624d0]' : 'bg-[#e4e8eb] text-[#6a6f73]') ?>">
                                    <?= $isCompleted ? 'Đã hoàn thành' : ($isUnlocked ? 'Đang mở khóa' : 'Đang khóa') ?>
                                </span>
                            </div>
                            <p class="text-xs text-[#6a6f73] mt-0.5"><?= htmlspecialchars($lvl['mo_ta']) ?></p>
                        </div>
                    </div>

                    <!-- Tiến độ thanh bar -->
                    <?php if ($isUnlocked): ?>
                        <div class="w-full sm:w-56 text-right">
                            <div class="flex justify-between text-xs font-bold mb-1.5">
                                <span class="text-[#6a6f73]">Tiến độ cấp độ:</span>
                                <span class="text-[#5624d0]"><?= $lvl['phan_tram_hoan_thanh'] ?>%</span>
                            </div>
                            <div class="w-full h-2.5 bg-[#e4e8eb] rounded-full overflow-hidden">
                                <div class="h-full bg-[#5624d0] transition-all duration-500" style="width: <?= $lvl['phan_tram_hoan_thanh'] ?>%"></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-xs text-[#6a6f73] font-semibold flex items-center gap-1.5 bg-white border border-[#d1d7dc] px-3.5 py-2 rounded-lg">
                            <span>🔒</span> Hoàn thành bài thi Cấp độ trước để mở khóa
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Lộ trình & 4 Kỹ năng của Level này -->
                <?php if ($isUnlocked): ?>
                    <?php if (!empty($lvl['lo_trinh'])): ?>
                        <?php foreach ($lvl['lo_trinh'] as $lt): ?>
                            <div class="mb-5 last:mb-0">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-sm font-extrabold text-[#1c1d1f] flex items-center gap-2">
                                        <span>📖</span> <?= htmlspecialchars($lt['ten_lo_trinh']) ?>
                                    </h3>
                                    <span class="text-xs text-[#6a6f73] font-medium hidden sm:inline">Chu trình tuần tự: Nghe → Nói → Đọc → Viết</span>
                                </div>

                                <?php 
                                $lessonModel = new Lesson();
                                $lessons = $lessonModel->getLessonsByRoadmapWithProgress($lt['id'], $currentUser['hoc_vien_id'] ?? 0);
                                ?>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                                    <?php 
                                    foreach ($lessons as $l):
                                        $isLessonDone = $l['trang_thai_hoc'] === 'hoan_thanh';
                                    ?>
                                        <a href="index.php?action=lesson_view&id=<?= $l['id'] ?>" 
                                           class="p-4 rounded-xl border transition-all duration-200 group flex flex-col justify-between min-h-[100px]
                                                  <?= $isLessonDone ? 'border-emerald-300 bg-emerald-50/30 hover:border-emerald-600' : 'border-[#d1d7dc] bg-white hover:border-[#1c1d1f] hover:shadow-sm' ?>">
                                            <div>
                                                <div class="flex items-center justify-between mb-1.5">
                                                    <span class="text-[11px] font-bold text-[#6a6f73]">Bài <?= $l['thu_tu'] ?></span>
                                                    <?php if ($isLessonDone): ?>
                                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">✓ Đã xong</span>
                                                    <?php endif; ?>
                                                </div>
                                                <h4 class="text-xs sm:text-sm font-extrabold text-[#1c1d1f] group-hover:text-[#5624d0] leading-snug line-clamp-2 transition-colors">
                                                    <?= htmlspecialchars($l['ten_bai_hoc']) ?>
                                                </h4>
                                            </div>
                                            <div class="mt-3 pt-2.5 border-t border-[#d1d7dc] flex items-center justify-between text-[11px]">
                                                <span class="font-medium text-[#6a6f73]">4 kỹ năng</span>
                                                <span class="text-[#5624d0] font-bold flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                                    <?= $isLessonDone ? 'Ôn lại' : 'Vào học' ?> ➔
                                                </span>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-xs text-[#6a6f73] py-2">Chưa có bài học nào được tạo trong cấp độ này.</p>
                    <?php endif; ?>

                    <!-- End of Level Exam Button -->
                    <div class="mt-5 pt-4 border-t border-[#d1d7dc] flex flex-col sm:flex-row items-center justify-between gap-3 bg-[#f7f9fa] border border-[#d1d7dc] p-4 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl w-11 h-11 rounded-xl bg-white border border-[#d1d7dc] flex items-center justify-center shrink-0">🎯</span>
                            <div>
                                <span class="text-xs sm:text-sm font-extrabold text-[#1c1d1f] block">Bài kiểm tra tổng kết cấp độ <?= htmlspecialchars($lvl['ten_cap_do']) ?></span>
                                <span class="text-xs text-[#6a6f73]">Làm bài đạt trên 70% để mở khóa cấp độ kế tiếp và kiểm tra lỗ hổng kiến thức</span>
                            </div>
                        </div>
                        <?php 
                        $examModel = new Exam();
                        $levelExams = array_filter($examModel->getExamsByLanguage($currentLanguage['id']), function($e) use ($lvl) {
                            return $e['loai_bai_test'] === 'cap_do' && $e['cap_do_id'] == $lvl['id'];
                        });
                        $targetExam = !empty($levelExams) ? reset($levelExams) : null;
                        ?>
                        <?php if ($targetExam): ?>
                            <a href="index.php?action=placement_test&exam_id=<?= $targetExam['id'] ?>" 
                               class="udemy-btn-purple w-full sm:w-auto px-5 py-2.5 text-xs font-bold shadow-xs text-center flex items-center justify-center gap-1.5 shrink-0">
                                <span>Bắt đầu thi cấp độ</span> <span>➔</span>
                            </a>
                        <?php else: ?>
                            <span class="text-xs text-[#6a6f73] italic">Đang cập nhật đề thi cấp độ</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
