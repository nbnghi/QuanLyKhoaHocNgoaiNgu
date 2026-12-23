<?php
$pageTitle = "E-Learning - Học ngoại ngữ trực tuyến & cá nhân hóa chu trình 4 kỹ năng";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full space-y-12 pb-6">

    <!-- 1. HERO SPLIT EDITORIAL SECTION (OPTION C - NỀN SÁNG THOÁNG + BỘ ẢNH THỰC TẾ 4 QUỐC GIA) -->
    <?php
    $topMain = $mostStudiedSubject ?? ($subjects[0] ?? null);
    $heroPhotos = [
        'EN' => ['id' => 1, 'name' => 'Tiếng Anh',   'std' => 'CEFR A1–B2', 'img' => 'public/uploads/images/course_en.jpg'],
        'ZH' => ['id' => 2, 'name' => 'Tiếng Trung', 'std' => 'HSK 1–4',    'img' => 'public/uploads/images/course_zh.jpg'],
        'KO' => ['id' => 3, 'name' => 'Tiếng Hàn',   'std' => 'TOPIK 1–4',  'img' => 'public/uploads/images/course_ko.jpg'],
        'JA' => ['id' => 4, 'name' => 'Tiếng Nhật',  'std' => 'JLPT N5–N2', 'img' => 'public/uploads/images/course_ja.jpg'],
    ];
    foreach ($subjects as $sItem) {
        $c = $sItem['ma_mon_hoc'] ?? '';
        if (isset($heroPhotos[$c])) {
            $heroPhotos[$c]['id'] = $sItem['id'];
            $heroPhotos[$c]['name'] = $sItem['ten_mon_hoc'];
        }
    }
    $getImgSrc = function($relPath) {
        $full = dirname(__DIR__, 3) . '/' . $relPath;
        return file_exists($full) ? $relPath . '?v=' . @filemtime($full) : $relPath;
    };
    ?>
    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-white via-[#faf8ff] to-[#f3e8ff]/80 border border-[#d1d7dc] p-6 sm:p-10 lg:p-12 shadow-xs">
        <!-- Subtle ambient pastel-purple / sky glows -->
        <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-[#5624d0]/10 blur-3xl pointer-events-none"></div>
        <div class="absolute left-1/3 -bottom-24 w-72 h-72 rounded-full bg-cyan-400/10 blur-3xl pointer-events-none"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center relative z-10">
            <!-- Left Column: Direct-on-Canvas Editorial Typography -->
            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#f3e8ff] text-[#5624d0] text-xs font-bold tracking-wide border border-[#e9d5ff]">
                    <span>✨</span> HỆ THỐNG ĐÀO TẠO NGOẠI NGỮ 4 KỸ NĂNG • LỘ TRÌNH CÁ NHÂN HÓA
                </div>

                <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-[2.55rem] font-extrabold text-[#1c1d1f] tracking-tight leading-[1.18]">
                    Học tập để dẫn đầu tương lai.<br>
                    Làm chủ ngoại ngữ với <span class="text-[#5624d0]">lộ trình 4 kỹ năng</span>.
                </h1>

                <p class="text-xs sm:text-sm md:text-base text-[#6a6f73] leading-relaxed max-w-xl">
                    Tự do khám phá và học tập song song 4 ngoại ngữ chuẩn hóa: Tiếng Anh, Tiếng Trung, Tiếng Hàn và Tiếng Nhật. Rèn luyện tuần tự chu trình Nghe – Nói – Đọc – Viết với công nghệ Web Speech AI nhận diện phát âm bản xứ và mở khóa cấp độ theo năng lực thực tế.
                </p>

                <!-- Dual Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#danh-muc-khoa-hoc" class="udemy-btn-purple px-6 py-3.5 text-xs sm:text-sm font-bold flex items-center gap-2 shadow-sm">
                        <span>📚</span> Khám phá lộ trình học ➔
                    </a>
                    <a href="index.php?action=placement_test" class="udemy-btn-secondary bg-white px-6 py-3.5 text-xs sm:text-sm font-bold flex items-center gap-2">
                        <span>📝</span> Làm bài test đầu vào
                    </a>
                </div>

                <!-- Trust Checklist Row -->
                <div class="pt-4 border-t border-[#d1d7dc] flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-[#1c1d1f] font-semibold">
                    <span class="flex items-center gap-1.5">
                        <span class="text-emerald-600 font-bold">✓</span> 4 Ngôn ngữ quốc tế
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="text-[#5624d0] font-bold">✓</span> AI Speech chấm phát âm
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="text-emerald-600 font-bold">✓</span> Tự động dò điểm yếu
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="text-[#5624d0] font-bold">✓</span> Mở khóa cấp độ theo năng lực
                    </span>
                </div>
            </div>

            <!-- Right Column: Asymmetric 4-Country Photo Collage + Floating #1 Glass Badge -->
            <div class="lg:col-span-6 relative">
                <div class="grid grid-cols-12 gap-3 sm:gap-3.5 relative">
                    <!-- Left Sub-Column: EN (Top Large) + KO (Bottom Wide) -->
                    <div class="col-span-7 flex flex-col gap-3 sm:gap-3.5">
                        <!-- English Photo -->
                        <a href="index.php?action=enroll_subject&id=<?= $heroPhotos['EN']['id'] ?>"
                           class="relative h-44 sm:h-56 rounded-2xl overflow-hidden shadow-md border border-[#d1d7dc] group block">
                            <img src="<?= htmlspecialchars($getImgSrc($heroPhotos['EN']['img'])) ?>"
                                 alt="<?= htmlspecialchars($heroPhotos['EN']['name']) ?>"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-white/90 text-[#1c1d1f] text-[10px] font-extrabold shadow-xs">
                                <?= htmlspecialchars($heroPhotos['EN']['name']) ?>
                            </span>
                        </a>

                        <!-- Korean Photo -->
                        <a href="index.php?action=enroll_subject&id=<?= $heroPhotos['KO']['id'] ?>"
                           class="relative h-28 sm:h-36 rounded-2xl overflow-hidden shadow-md border border-[#d1d7dc] group block">
                            <img src="<?= htmlspecialchars($getImgSrc($heroPhotos['KO']['img'])) ?>"
                                 alt="<?= htmlspecialchars($heroPhotos['KO']['name']) ?>"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            <span class="absolute top-2.5 left-3 px-2.5 py-0.5 rounded-full bg-white/90 text-[#1c1d1f] text-[10px] font-extrabold shadow-xs">
                                <?= htmlspecialchars($heroPhotos['KO']['name']) ?>
                            </span>
                        </a>
                    </div>

                    <!-- Right Sub-Column: ZH (Top) + JA (Bottom Tall) -->
                    <div class="col-span-5 flex flex-col gap-3 sm:gap-3.5">
                        <!-- Chinese Photo -->
                        <a href="index.php?action=enroll_subject&id=<?= $heroPhotos['ZH']['id'] ?>"
                           class="relative h-28 sm:h-36 rounded-2xl overflow-hidden shadow-md border border-[#d1d7dc] group block">
                            <img src="<?= htmlspecialchars($getImgSrc($heroPhotos['ZH']['img'])) ?>"
                                 alt="<?= htmlspecialchars($heroPhotos['ZH']['name']) ?>"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            <span class="absolute top-2.5 left-3 px-2.5 py-0.5 rounded-full bg-white/90 text-[#1c1d1f] text-[10px] font-extrabold shadow-xs">
                                <?= htmlspecialchars($heroPhotos['ZH']['name']) ?>
                            </span>
                        </a>

                        <!-- Japanese Photo -->
                        <a href="index.php?action=enroll_subject&id=<?= $heroPhotos['JA']['id'] ?>"
                           class="relative h-44 sm:h-56 rounded-2xl overflow-hidden shadow-md border border-[#d1d7dc] group block">
                            <img src="<?= htmlspecialchars($getImgSrc($heroPhotos['JA']['img'])) ?>"
                                 alt="<?= htmlspecialchars($heroPhotos['JA']['name']) ?>"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-white/90 text-[#1c1d1f] text-[10px] font-extrabold shadow-xs">
                                <?= htmlspecialchars($heroPhotos['JA']['name']) ?>
                            </span>
                        </a>
                    </div>

                    <!-- Floating Glass Pill for #1 Most Studied Subject -->
                    <?php if ($topMain): ?>
                        <a href="index.php?action=enroll_subject&id=<?= $topMain['id'] ?>"
                           class="absolute bottom-3.5 left-3.5 right-3.5 sm:right-auto sm:min-w-[300px] bg-white/95 hover:bg-white backdrop-blur-md border border-[#d1d7dc] hover:border-[#5624d0] rounded-xl px-4 py-3 shadow-xl flex items-center justify-between gap-3 transition-all group z-20">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-8 h-8 rounded-lg bg-[#eceb98] text-[#3d3c0a] flex items-center justify-center text-sm shrink-0">🔥</span>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#5624d0] block">
                                        Được học nhiều nhất hệ thống
                                    </span>
                                    <span class="text-xs sm:text-sm font-extrabold text-[#1c1d1f] truncate block">
                                        #1 <?= htmlspecialchars($topMain['ten_mon_hoc']) ?> • <?= (int)($topMain['learner_count'] ?? 0) ?> học viên
                                    </span>
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-[#5624d0] group-hover:translate-x-1 transition-transform shrink-0">➔</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. SMART CONTINUE LEARNING BAR (UDEMY STYLE: "HÃY TIẾP TỤC HỌC TỪ NƠI BẠN DỪNG LẠI") -->
    <?php if ($currentUser): ?>
        <?php if ($currentUser['vai_tro'] === 'hoc_vien'): ?>
            <div class="bg-white border border-[#d1d7dc] rounded-2xl p-6 shadow-xs">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-[#f7f9fa] border border-[#d1d7dc] flex items-center justify-center text-3xl font-bold shrink-0">
                            <?= $activeSubject['bieu_tuong'] ?? '📚' ?>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-[#eceb98] text-[#3d3c0a]">
                                    Môn học đang theo học
                                </span>
                                <?php if ($currentLevel): ?>
                                    <span class="text-xs text-[#6a6f73]">Cấp độ: <strong><?= htmlspecialchars($currentLevel['ten_cap_do']) ?></strong></span>
                                <?php endif; ?>
                            </div>
                            <h2 class="text-xl font-extrabold text-[#1c1d1f] mt-1">
                                <?= htmlspecialchars($activeSubject['ten_mon_hoc'] ?? 'Môn học') ?>: Chu trình 4 kỹ năng
                            </h2>
                            <p class="text-xs text-[#6a6f73] line-clamp-1 mt-0.5">
                                <?= htmlspecialchars($activeSubject['mo_ta'] ?? 'Tiếp tục rèn luyện phản xạ ngôn ngữ bản xứ.') ?>
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 w-full md:w-auto shrink-0">
                        <?php if ($currentLevel): ?>
                            <div class="w-full sm:w-44">
                                <div class="flex justify-between text-xs font-bold mb-1">
                                    <span class="text-[#6a6f73]">Tiến độ cấp độ:</span>
                                    <span class="text-[#5624d0]"><?= $currentLevel['phan_tram_hoan_thanh'] ?>%</span>
                                </div>
                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-[#5624d0] transition-all duration-500" style="width: <?= $currentLevel['phan_tram_hoan_thanh'] ?>%"></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <a href="index.php?action=learning_path" class="udemy-btn-purple px-6 py-3 text-xs sm:text-sm font-bold flex items-center justify-center gap-2 w-full sm:w-auto shadow-sm">
                            <span>➔</span> Tiếp tục học ngay
                        </a>
                    </div>
                </div>

                <!-- Daily Goal & Learning Streak Bar -->
                <?php if (!empty($dailyGoalStats)): ?>
                    <div class="mt-4 pt-4 border-t border-[#d1d7dc] grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                        <!-- Daily Goal Progress -->
                        <div class="lg:col-span-7 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl p-3.5 sm:p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-base" aria-hidden="true">🎯</span>
                                    <span class="text-xs sm:text-sm font-bold text-[#1c1d1f]">
                                        Hôm nay đã hoàn thành <?= (int)$dailyGoalStats['completed_today'] ?>/<?= (int)$dailyGoalStats['goal_lessons'] ?> bài học
                                    </span>
                                    <?php if ($dailyGoalStats['goal_reached']): ?>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                            ✓ Đạt mục tiêu
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="px-2 py-0.5 rounded bg-white border border-[#d1d7dc] font-semibold text-[#1c1d1f]">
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
                            <div class="mt-2 flex items-center justify-between text-[11px] text-[#6a6f73]">
                                <?php if ($dailyGoalStats['goal_reached']): ?>
                                    <span class="text-emerald-700 font-semibold">Tuyệt vời! Bạn đã hoàn thành chỉ tiêu học tập hôm nay.</span>
                                <?php else: ?>
                                    <span>Còn <?= (int)$dailyGoalStats['remaining_lessons'] ?> bài học nữa để hoàn thành mục tiêu hôm nay.</span>
                                <?php endif; ?>
                                <span class="font-bold text-[#1c1d1f]"><?= (int)$dailyGoalStats['goal_percent'] ?>%</span>
                            </div>
                        </div>

                        <!-- Learning Streak & 7-Day Activity Strip -->
                        <div class="lg:col-span-5 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl p-3.5 sm:p-4 flex flex-col sm:flex-row lg:flex-col xl:flex-row sm:items-center lg:items-stretch xl:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-extrabold <?= $dailyGoalStats['streak'] > 0 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-white text-[#1c1d1f] border border-[#d1d7dc]' ?>">
                                        🔥 <?= (int)$dailyGoalStats['streak'] ?> ngày liên tiếp
                                    </span>
                                    <?php if ($dailyGoalStats['longest_streak'] > 0): ?>
                                        <span class="text-[11px] font-semibold text-[#6a6f73]">
                                            Kỷ lục: <?= (int)$dailyGoalStats['longest_streak'] ?> ngày
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-[11px] mt-1.5 <?= $dailyGoalStats['studied_today'] ? 'text-emerald-700 font-semibold' : 'text-[#6a6f73]' ?>">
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
                                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold transition <?= $day['is_active'] ? 'bg-[#5624d0] text-white shadow-xs' : ($day['is_today'] ? 'bg-white border-2 border-dashed border-[#5624d0] text-[#5624d0]' : 'bg-white border border-[#d1d7dc] text-[#9ca3af]') ?>">
                                            <?= $day['is_active'] ? '✓' : '·' ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Multi-enrolled switch pills (Udemy My Courses strip) -->
                <?php if (!empty($enrolledSubjects) && count($enrolledSubjects) > 1): ?>
                    <div class="mt-4 pt-4 border-t border-[#d1d7dc] flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold text-[#1c1d1f]">Các môn đã đăng ký:</span>
                        <?php foreach ($enrolledSubjects as $es): ?>
                            <?php $isActive = ($es['id'] == ($activeSubject['id'] ?? 0)); ?>
                            <a href="index.php?action=enroll_subject&id=<?= $es['id'] ?>" 
                               class="px-3 py-1 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 <?= $isActive ? 'bg-[#1c1d1f] text-white font-bold' : 'bg-[#f7f9fa] border border-[#d1d7dc] text-[#1c1d1f] hover:border-[#1c1d1f]' ?>">
                                <span><?= $es['bieu_tuong'] ?></span>
                                <span><?= htmlspecialchars($es['ten_mon_hoc']) ?></span>
                                <?= $isActive ? '<span class="text-[10px] ml-1 text-emerald-400">●</span>' : '' ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        <?php elseif ($currentUser['vai_tro'] === 'giang_vien'): ?>
            <!-- Teacher Quick Bar -->
            <div class="bg-white border border-[#d1d7dc] rounded-2xl p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-[#f3e8ff] text-[#5624d0] flex items-center justify-center text-3xl font-bold shrink-0">
                        👨‍🏫
                    </div>
                    <div>
                        <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-[#f3e8ff] text-[#5624d0]">
                            Bàn làm việc Giảng viên
                        </span>
                        <h2 class="text-lg font-extrabold text-[#1c1d1f] mt-1">
                            Kính chào <?= htmlspecialchars($currentUser['ho_ten']) ?>!
                        </h2>
                        <p class="text-xs text-[#6a6f73]">
                            Phụ trách môn: <strong class="text-[#1c1d1f]"><?= htmlspecialchars($teacherDetails['ten_mon_hoc'] ?? 'Bộ môn') ?></strong> • Học vị: <?= htmlspecialchars($teacherDetails['chuyen_mon'] ?? 'Giảng viên') ?>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <a href="index.php?action=teacher_lessons" class="udemy-btn-secondary px-4 py-2.5 text-xs font-bold">
                        📚 Soạn bài 4 kỹ năng
                    </a>
                    <a href="index.php?action=teacher_questions" class="udemy-btn-secondary px-4 py-2.5 text-xs font-bold">
                        ✍️ Ngân hàng đề thi
                    </a>
                    <a href="index.php?action=error_analytics" class="udemy-btn-primary px-4 py-2.5 text-xs font-bold shadow-xs">
                        📉 Thống kê điểm yếu học sinh
                    </a>
                </div>
            </div>

        <?php elseif ($currentUser['vai_tro'] === 'admin'): ?>
            <!-- Admin Quick Bar -->
            <div class="bg-white border border-[#d1d7dc] rounded-2xl p-6 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-3xl font-bold shrink-0">
                        ⚡
                    </div>
                    <div>
                        <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800">
                            Bảng điều khiển Quản trị viên
                        </span>
                        <h2 class="text-lg font-extrabold text-[#1c1d1f] mt-1">
                            Xin chào Quản trị viên!
                        </h2>
                        <p class="text-xs text-[#6a6f73]">
                            Học viên: <strong><?= $overviewStats['total_students'] ?? 0 ?></strong> • Giảng viên: <strong><?= $overviewStats['total_teachers'] ?? 0 ?></strong> • Lượt làm bài: <strong><?= $overviewStats['total_exams_taken'] ?? 0 ?></strong>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="index.php?action=admin_dashboard" class="udemy-btn-primary px-5 py-2.5 text-xs font-bold shadow-sm">
                        📊 Mở Dashboard Quản trị ➔
                    </a>
                    <a href="index.php?action=create_teacher" class="udemy-btn-secondary px-4 py-2.5 text-xs font-bold">
                        👨‍🏫 Cấp tài khoản GV
                    </a>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- 3. LỘ TRÌNH ĐÀO TẠO NGOẠI NGỮ THEO CẤP ĐỘ -->
    <div id="danh-muc-khoa-hoc" class="space-y-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1c1d1f] tracking-tight">
                Lộ trình đào tạo ngoại ngữ theo cấp độ
            </h2>
            <p class="text-sm text-[#6a6f73] mt-1">
                Mỗi môn học được xây dựng theo lộ trình chuẩn hóa từ Cơ bản đến Nâng cao. Học viên rèn luyện chu trình 4 kỹ năng và làm bài kiểm tra để mở khóa cấp độ tiếp theo.
            </p>
        </div>

        <!-- Category Tabs (Udemy Style Underline Tabs) -->
        <div class="border-b border-[#d1d7dc] flex items-center gap-2 overflow-x-auto no-scrollbar">
            <button type="button" onclick="selectCategoryTab('all', this)" class="udemy-tab-btn active">
                Tất cả lộ trình ngoại ngữ
            </button>
            <button type="button" onclick="selectCategoryTab('EN', this)" class="udemy-tab-btn">
                🇬🇧 Tiếng Anh
            </button>
            <button type="button" onclick="selectCategoryTab('ZH', this)" class="udemy-tab-btn">
                🇨🇳 Tiếng Trung
            </button>
            <button type="button" onclick="selectCategoryTab('KO', this)" class="udemy-tab-btn">
                🇰🇷 Tiếng Hàn
            </button>
            <button type="button" onclick="selectCategoryTab('JA', this)" class="udemy-tab-btn">
                🇯🇵 Tiếng Nhật
            </button>
        </div>

        <!-- Category Callout Box (Udemy Feature Header) -->
        <div class="p-6 rounded-2xl border border-[#d1d7dc] bg-gradient-to-r from-[#f7f9fa] to-white">
            <div class="category-callout" data-lang="all">
                <h3 class="text-lg font-extrabold text-[#1c1d1f]">Khám phá trọn bộ các lộ trình ngôn ngữ chuẩn hóa</h3>
                <p class="text-xs text-[#6a6f73] mt-1 max-w-3xl">
                    Học viên bắt đầu từ Cấp độ 1 hoặc làm bài khảo sát năng lực đầu vào để được xếp lớp phù hợp. Hoàn thành đầy đủ các bài học 4 kỹ năng và vượt qua bài kiểm tra cuối cấp để tự động mở khóa cấp độ kế tiếp.
                </p>
            </div>
            <div class="category-callout hidden" data-lang="EN">
                <h3 class="text-lg font-extrabold text-[#1c1d1f]">🇬🇧 Lộ trình Tiếng Anh: Chuẩn CEFR từ A1 đến B2</h3>
                <p class="text-xs text-[#6a6f73] mt-1 max-w-3xl">
                    Giảng viên David Wilson (Thạc sĩ TESOL) phụ trách. Bao gồm 4 cấp độ hoàn chỉnh: Cơ bản (A1), Sơ cấp (A2), Trung cấp (B1) và Nâng cao (B2) với chu trình 4 kỹ năng và bài kiểm tra mở khóa cấp độ.
                </p>
            </div>
            <div class="category-callout hidden" data-lang="ZH">
                <h3 class="text-lg font-extrabold text-[#1c1d1f]">🇨🇳 Lộ trình Tiếng Trung: Chuẩn HSK Cấp 1 đến Cấp 4</h3>
                <p class="text-xs text-[#6a6f73] mt-1 max-w-3xl">
                    Giảng viên Lý Lệ Hoa (HSK Cấp 6, Cử nhân ĐH Bắc Kinh) phụ trách. Giảng dạy chuẩn Pinyin, cấu trúc chữ Hán, luyện khẩu ngữ với AI và bài kiểm tra chuẩn hóa HSK.
                </p>
            </div>
            <div class="category-callout hidden" data-lang="KO">
                <h3 class="text-lg font-extrabold text-[#1c1d1f]">🇰🇷 Lộ trình Tiếng Hàn: Chuẩn TOPIK Cấp 1 đến Cấp 4</h3>
                <p class="text-xs text-[#6a6f73] mt-1 max-w-3xl">
                    Giảng viên Park Min-soo (TOPIK Cấp 6) phụ trách. Đào tạo từ bảng chữ cái Hangul, quy tắc phát âm, đàm thoại đời sống và bài kiểm tra tiến độ theo chuẩn TOPIK.
                </p>
            </div>
            <div class="category-callout hidden" data-lang="JA">
                <h3 class="text-lg font-extrabold text-[#1c1d1f]">🇯🇵 Lộ trình Tiếng Nhật: Chuẩn JLPT N5 đến N2</h3>
                <p class="text-xs text-[#6a6f73] mt-1 max-w-3xl">
                    Giảng viên Tanaka Yoko (JLPT N1) phụ trách. Đào tạo bảng chữ Hiragana, Katakana, chữ Hán tự Kanji và kiểm tra mở khóa cấp độ theo chuẩn JLPT.
                </p>
            </div>
        </div>

        <!-- Course Cards Grid (Phong cách Thẻ Khóa Học Udemy) -->
        <div id="course-cards-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            <?php foreach ($subjects as $index => $subj): 
                $isCurrentlyActive = ($currentUser && !empty($activeSubject) && $activeSubject['id'] == $subj['id']);
                $isEnrolled = ($currentUser && in_array($subj['id'], $enrolledSubjectIds));
                $teacherName = $subj['teacher']['ho_ten'] ?? 'Đội ngũ Giảng viên Chuyên môn';
                $teacherTitle = $subj['teacher']['chuyen_mon'] ?? 'Chuyên môn sư phạm';
                
                // Theme gradient & hình ảnh minh họa theo từng ngôn ngữ
                $thumbGradient = 'from-indigo-600 via-sky-600 to-cyan-500';
                $thumbImage = 'public/uploads/images/course_en.jpg';
                $standardCode = 'CEFR A1–B2';
                if ($subj['ma_mon_hoc'] === 'ZH') {
                    $thumbGradient = 'from-rose-600 via-red-600 to-amber-500';
                    $thumbImage = 'public/uploads/images/course_zh.jpg';
                    $standardCode = 'HSK 1–4';
                } elseif ($subj['ma_mon_hoc'] === 'KO') {
                    $thumbGradient = 'from-blue-600 via-indigo-600 to-pink-500';
                    $thumbImage = 'public/uploads/images/course_ko.jpg';
                    $standardCode = 'TOPIK 1–4';
                } elseif ($subj['ma_mon_hoc'] === 'JA') {
                    $thumbGradient = 'from-rose-500 via-purple-600 to-indigo-700';
                    $thumbImage = 'public/uploads/images/course_ja.jpg';
                    $standardCode = 'JLPT N5–N2';
                } elseif ($subj['ma_mon_hoc'] !== 'EN') {
                    $thumbImage = '';
                }
                $fullThumbPath = !empty($thumbImage) ? dirname(__DIR__, 3) . '/' . $thumbImage : '';
                $hasThumbImage = !empty($fullThumbPath) && file_exists($fullThumbPath);
                $thumbVer = $hasThumbImage ? @filemtime($fullThumbPath) : '';
            ?>
                <div class="course-card-item udemy-course-card group rounded-xl overflow-hidden <?= $isCurrentlyActive ? 'ring-2 ring-[#5624d0]' : '' ?>" 
                     data-lang="<?= htmlspecialchars($subj['ma_mon_hoc']) ?>">
                    
                    <!-- Course Thumbnail (16:9 Aspect Ratio) -->
                    <div class="udemy-thumbnail bg-gradient-to-br <?= $thumbGradient ?> relative overflow-hidden">
                        <?php if ($hasThumbImage): ?>
                            <img src="<?= htmlspecialchars($thumbImage) ?>?v=<?= $thumbVer ?>" 
                                 alt="<?= htmlspecialchars($subj['ten_mon_hoc']) ?>"
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                            <!-- Subtle bottom-left scrim so overlay text stays crisp -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent pointer-events-none"></div>
                        <?php endif; ?>

                        <div class="udemy-thumbnail-inner p-3.5 text-white flex flex-col justify-between z-10">
                            <div class="w-full flex items-center justify-end">
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-black/50 backdrop-blur-md uppercase text-white tracking-wider border border-white/25">
                                    <?= $standardCode ?>
                                </span>
                            </div>
                            <div class="w-full">
                                <span class="text-[11px] font-bold text-white uppercase tracking-wider block drop-shadow-xs">Chu trình 4 kỹ năng</span>
                                <div class="flex items-center gap-2 text-xs font-bold mt-0.5 text-white drop-shadow-xs">
                                    <span>🎧</span><span>🗣️</span><span>📖</span><span>✍️</span>
                                </div>
                            </div>
                        </div>

                        <!-- Top-Left Badge: Standard Level Badge -->
                        <div class="absolute top-2.5 left-2.5 z-10">
                            <?php if ($isCurrentlyActive): ?>
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-900 shadow-xs border border-emerald-300">
                                    ✓ Đang theo học
                                </span>
                            <?php elseif ($subj['ma_mon_hoc'] === 'EN'): ?>
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-[#eceb98] text-[#3d3c0a] shadow-xs">
                                    Chuẩn CEFR Châu Âu
                                </span>
                            <?php elseif ($subj['ma_mon_hoc'] === 'ZH'): ?>
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-[#f3ca8c] text-[#593d00] shadow-xs">
                                    Chuẩn Quốc Tế HSK
                                </span>
                            <?php elseif ($subj['ma_mon_hoc'] === 'KO'): ?>
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-sky-100 text-sky-900 shadow-xs">
                                    Chuẩn Quốc Tế TOPIK
                                </span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-rose-100 text-rose-900 shadow-xs">
                                    Chuẩn JLPT Nhật Bản
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Course Card Body -->
                    <div class="p-4 flex flex-col justify-between flex-1 space-y-3">
                        <div>
                            <!-- Course Title (2-Line Clamp) -->
                            <h3 class="text-sm sm:text-base font-extrabold text-[#1c1d1f] line-clamp-2-custom leading-snug hover:text-[#5624d0] transition">
                                <?= htmlspecialchars($subj['ten_mon_hoc']) ?>
                            </h3>

                            <!-- Instructor Name -->
                            <p class="text-xs text-[#6a6f73] mt-1 font-medium truncate">
                                <?= htmlspecialchars($teacherName) ?>
                            </p>

                            <!-- Star Rating (Udemy signature rating line) -->
                            <div class="flex items-center gap-1.5 mt-1.5">
                                <span class="udemy-star-score">4.9</span>
                                <span class="udemy-stars">★★★★★</span>
                                <span class="text-xs text-[#6a6f73] font-medium">(1.<?= rand(100, 450) ?>)</span>
                            </div>

                            <!-- Course Metadata -->
                            <div class="mt-2 text-xs text-[#6a6f73] flex flex-wrap items-center gap-1.5 font-medium">
                                <span><?= $subj['total_levels'] ?> Cấp độ</span>
                                <span>•</span>
                                <span><?= $subj['total_lessons'] > 0 ? $subj['total_lessons'] . ' Bài học' : 'Nhiều chủ đề' ?></span>
                                <span>•</span>
                                <span class="text-[#1c1d1f] font-semibold">Tất cả cấp độ</span>
                            </div>

                            <!-- Levels Pills (A1, A2...) -->
                            <div class="mt-2 flex flex-wrap gap-1">
                                <?php foreach ($subj['levels'] as $lvl): ?>
                                    <span class="udemy-badge-level text-[10px]">
                                        <?= htmlspecialchars($lvl['ten_cap_do']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- CTA Action -->
                        <div class="pt-3 border-t border-[#d1d7dc]">
                            <?php if ($isCurrentlyActive): ?>
                                <a href="index.php?action=learning_path" 
                                   class="w-full py-2.5 udemy-btn-purple text-xs font-bold text-center block shadow-xs">
                                    ➔ Tiếp tục lộ trình cấp độ
                                </a>
                            <?php elseif ($isEnrolled): ?>
                                <a href="index.php?action=enroll_subject&id=<?= $subj['id'] ?>" 
                                   class="w-full py-2.5 udemy-btn-secondary text-xs font-bold text-center block">
                                    Chuyển sang môn này ➔
                                </a>
                            <?php else: ?>
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="index.php?action=enroll_subject&id=<?= $subj['id'] ?>" 
                                       class="py-2.5 udemy-btn-primary text-xs font-bold text-center block"
                                       title="Bắt đầu học từ Cấp độ 1">
                                        + Bắt đầu học
                                    </a>
                                    <a href="index.php?action=placement_test&subject_id=<?= $subj['id'] ?>&language_id=<?= $subj['id'] ?>" 
                                       class="py-2.5 udemy-btn-secondary text-xs font-bold text-center block"
                                       title="Làm bài kiểm tra để xếp lớp nếu đã có nền tảng">
                                        📝 Khảo sát
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 4. INTERNATIONAL STANDARDS STRIP (KHUNG THAM CHIẾU & TIÊU CHUẨN CHẤT LƯỢNG) -->
    <div class="bg-[#f7f9fa] border border-[#d1d7dc] rounded-2xl p-6">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <span class="text-xs font-bold uppercase tracking-wider text-[#6a6f73]">
                Khung tham chiếu & Tiêu chuẩn chất lượng
            </span>
            <h3 class="text-base font-extrabold text-[#1c1d1f] mt-1">
                Được chuẩn hóa theo các kỳ thi năng lực ngôn ngữ quốc tế
            </h3>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-[#d1d7dc] text-center shadow-2xs hover:border-[#1c1d1f] transition">
                <span class="text-2xl block mb-1">🇬🇧</span>
                <span class="text-xs font-extrabold text-[#1c1d1f] block">Khung CEFR</span>
                <span class="text-[11px] text-[#6a6f73]">Trình độ Châu Âu A1 – B2</span>
            </div>
            <div class="bg-white p-4 rounded-xl border border-[#d1d7dc] text-center shadow-2xs hover:border-[#1c1d1f] transition">
                <span class="text-2xl block mb-1">🇨🇳</span>
                <span class="text-xs font-extrabold text-[#1c1d1f] block">Chuẩn HSK</span>
                <span class="text-[11px] text-[#6a6f73]">Hán ngữ HSK Cấp 1 – 4</span>
            </div>
            <div class="bg-white p-4 rounded-xl border border-[#d1d7dc] text-center shadow-2xs hover:border-[#1c1d1f] transition">
                <span class="text-2xl block mb-1">🇰🇷</span>
                <span class="text-xs font-extrabold text-[#1c1d1f] block">Kỳ thi TOPIK</span>
                <span class="text-[11px] text-[#6a6f73]">Năng lực Hàn ngữ TOPIK 1 – 4</span>
            </div>
            <div class="bg-white p-4 rounded-xl border border-[#d1d7dc] text-center shadow-2xs hover:border-[#1c1d1f] transition">
                <span class="text-2xl block mb-1">🇯🇵</span>
                <span class="text-xs font-extrabold text-[#1c1d1f] block">Kỳ thi JLPT</span>
                <span class="text-[11px] text-[#6a6f73]">Năng lực Nhật ngữ N5 – N2</span>
            </div>
        </div>
    </div>

    <!-- 5. PEDAGOGICAL 4-SKILL METHODOLOGY (UDEMY VALUE PROPS: "TẠI SAO CHỌN HỌC TẠI ĐÂY?") -->
    <div class="bg-white border border-[#d1d7dc] rounded-2xl p-8 sm:p-10 shadow-xs">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="inline-block px-3 py-1 bg-[#f3e8ff] text-[#5624d0] rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                Phương pháp sư phạm độc quyền
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1c1d1f]">
                Chu trình 4 kỹ năng tuần tự
            </h2>
            <p class="text-xs sm:text-sm text-[#6a6f73] mt-1">
                Dẫn dắt người học từ tiếp nhận thụ động đến phản xạ chủ động tự nhiên trong từng bài học
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Bước 1: Nghe -->
            <div class="p-5 rounded-xl border border-[#d1d7dc] bg-[#f7f9fa] flex flex-col justify-between hover:border-[#1c1d1f] hover:bg-white transition group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-2xl mb-3 shadow-2xs">
                        🎧
                    </div>
                    <span class="text-[11px] font-bold text-amber-800 uppercase tracking-wider">Bước 1: Tiếp nhận âm</span>
                    <h3 class="text-base font-extrabold text-[#1c1d1f] mt-1 mb-2">Nghe (Listening)</h3>
                    <p class="text-xs text-[#6a6f73] leading-relaxed">
                        Luyện nghe hội thoại và từ vựng chuẩn giọng người bản xứ với tốc độ tự nhiên. Nghe đi nghe lại và làm quen ngữ điệu ngữ cảnh.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[#d1d7dc] text-xs font-bold text-[#5624d0]">
                    Audio bản xứ chuẩn ➔
                </div>
            </div>

            <!-- Bước 2: Nói -->
            <div class="p-5 rounded-xl border border-[#d1d7dc] bg-[#f7f9fa] flex flex-col justify-between hover:border-[#1c1d1f] hover:bg-white transition group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-2xl mb-3 shadow-2xs">
                        🗣️
                    </div>
                    <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider">Bước 2: Phản xạ âm</span>
                    <h3 class="text-base font-extrabold text-[#1c1d1f] mt-1 mb-2">Nói (Speaking)</h3>
                    <p class="text-xs text-[#6a6f73] leading-relaxed">
                        Thu âm trực tiếp qua Micro trình duyệt. Web Speech AI đối chiếu chuẩn âm tiết theo thuật toán Levenshtein Distance tức thời.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[#d1d7dc] text-xs font-bold text-[#5624d0]">
                    Web Speech AI chấm điểm ➔
                </div>
            </div>

            <!-- Bước 3: Đọc -->
            <div class="p-5 rounded-xl border border-[#d1d7dc] bg-[#f7f9fa] flex flex-col justify-between hover:border-[#1c1d1f] hover:bg-white transition group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-800 flex items-center justify-center text-2xl mb-3 shadow-2xs">
                        📖
                    </div>
                    <span class="text-[11px] font-bold text-sky-800 uppercase tracking-wider">Bước 3: Ngữ cảnh hóa</span>
                    <h3 class="text-base font-extrabold text-[#1c1d1f] mt-1 mb-2">Đọc (Reading)</h3>
                    <p class="text-xs text-[#6a6f73] leading-relaxed">
                        Đọc hiểu câu chuyện và đàm thoại thực tế. Củng cố từ vựng nòng cốt và khắc sâu cấu trúc ngữ pháp trong tình huống cụ thể.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[#d1d7dc] text-xs font-bold text-[#5624d0]">
                    Đọc hiểu đa ngữ cảnh ➔
                </div>
            </div>

            <!-- Bước 4: Viết -->
            <div class="p-5 rounded-xl border border-[#d1d7dc] bg-[#f7f9fa] flex flex-col justify-between hover:border-[#1c1d1f] hover:bg-white transition group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center text-2xl mb-3 shadow-2xs">
                        ✍️
                    </div>
                    <span class="text-[11px] font-bold text-purple-800 uppercase tracking-wider">Bước 4: Tạo lập ngôn ngữ</span>
                    <h3 class="text-base font-extrabold text-[#1c1d1f] mt-1 mb-2">Viết (Writing)</h3>
                    <p class="text-xs text-[#6a6f73] leading-relaxed">
                        Tương tác sắp xếp các khối từ vựng xáo trộn và dịch câu từ tiếng Việt sang ngoại ngữ. Tự động kiểm tra và giải thích chi tiết.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-[#d1d7dc] text-xs font-bold text-[#5624d0]">
                    Tương tác ghép từ & dịch câu ➔
                </div>
            </div>
        </div>
    </div>

    <!-- 6. STUDENT REVIEWS / TESTIMONIALS (UDEMY HALLMARK: "HỌC VIÊN CỦA CHÚNG TÔI NÓI GÌ") -->
    <?php if (!empty($reviews)): ?>
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-[#d1d7dc] pb-3">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#5624d0]">Trải nghiệm thực tế</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1c1d1f] mt-0.5">
                        Học viên của chúng tôi nói gì
                    </h2>
                </div>
                <span class="text-xs text-[#6a6f73]">Đánh giá xác thực từ người học</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($reviews as $rev): ?>
                    <div class="p-5 rounded-2xl bg-white border border-[#d1d7dc] flex flex-col justify-between shadow-2xs hover:shadow-md transition">
                        <div class="space-y-3">
                            <!-- Star Rating Row -->
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1">
                                    <span class="udemy-stars">★★★★★</span>
                                    <span class="text-xs font-bold text-[#1c1d1f] ml-1"><?= (int)$rev['so_sao'] ?>.0</span>
                                </div>
                                <span class="text-[10px] font-semibold text-[#6a6f73] bg-[#f7f9fa] px-2 py-0.5 rounded border border-[#e4e8eb] truncate max-w-[120px]">
                                    <?= htmlspecialchars($rev['ten_cap_do'] ?? '') ?>
                                </span>
                            </div>

                            <!-- Review Text -->
                            <p class="text-xs sm:text-sm text-[#1c1d1f] leading-relaxed italic">
                                "<?= htmlspecialchars($rev['noi_dung']) ?>"
                            </p>
                        </div>

                        <div class="pt-4 border-t border-[#d1d7dc] mt-4 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-full bg-[#1c1d1f] text-white font-bold flex items-center justify-center text-xs shrink-0">
                                    <?= mb_substr($rev['ho_ten'] ?? 'H', 0, 1) ?>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-xs font-bold text-[#1c1d1f] block truncate"><?= htmlspecialchars($rev['ho_ten']) ?></span>
                                    <span class="text-[10px] text-[#6a6f73] block">Học viên chính thức</span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded bg-[#f3e8ff] text-[10px] font-bold text-[#5624d0] shrink-0">
                                <?= $rev['bieu_tuong'] ?> <?= htmlspecialchars($rev['ten_mon_hoc']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- 7. TOP INSTRUCTORS SHOWCASE (ĐỘI NGŨ GIẢNG VIÊN TIÊU BIỂU - UDEMY STYLE) -->
    <div id="giang-vien" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-[#d1d7dc] pb-3">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#5624d0]">Đội ngũ giảng dạy</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1c1d1f] mt-0.5">
                    Giảng viên & Cố vấn đồng hành
                </h2>
                <p class="text-xs text-[#6a6f73] mt-1">
                    Các thầy cô trực tiếp biên soạn giáo án 4 kỹ năng, hệ thống đề thi và theo sát điểm yếu của học viên.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($teachers as $tc): ?>
                <div class="p-6 rounded-2xl bg-white border border-[#d1d7dc] flex flex-col justify-between hover:shadow-md hover:border-[#1c1d1f] transition group">
                    <div>
                        <!-- Avatar & Info -->
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-14 h-14 rounded-2xl bg-[#1c1d1f] text-white font-bold flex items-center justify-center text-xl shadow-xs group-hover:bg-[#5624d0] transition">
                                <?= mb_substr($tc['ho_ten'], 0, 1) ?>
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-[#1c1d1f] group-hover:text-[#5624d0] transition">
                                    <?= htmlspecialchars($tc['ho_ten']) ?>
                                </h3>
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-[#f3e8ff] text-[#5624d0] mt-1">
                                    <?= $tc['co_quoc_gia'] ?? '🌐' ?> <?= htmlspecialchars($tc['ten_mon_hoc'] ?? 'Bộ môn') ?>
                                </span>
                            </div>
                        </div>

                        <!-- Bio & Specialty -->
                        <div class="space-y-2 text-xs">
                            <p class="text-[#1c1d1f] font-semibold text-xs flex items-center gap-1.5">
                                <span>🎓</span> <?= htmlspecialchars($tc['chuyen_mon'] ?? 'Chuyên môn sư phạm') ?>
                            </p>
                            <p class="text-[#6a6f73] text-[11px] line-clamp-3 leading-relaxed italic">
                                "<?= htmlspecialchars($tc['gioi_thieu'] ?? 'Đam mê truyền cảm hứng học tập và đồng hành cùng học viên chinh phục 4 kỹ năng.') ?>"
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#d1d7dc] flex items-center justify-between text-xs text-[#6a6f73]">
                        <span class="flex items-center gap-1">
                            <span class="text-[#e59819]">★</span> 4.9 Đánh giá
                        </span>
                        <span class="font-bold text-[#1c1d1f]">1.200+ học viên</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<!-- Interactive JS for Udemy Tabs and Search Filter -->
<script>
function selectCategoryTab(langCode, btn) {
    // 1. Update active tab style
    document.querySelectorAll('.udemy-tab-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    // 2. Filter course cards in grid
    document.querySelectorAll('.course-card-item').forEach(card => {
        const cardLang = card.getAttribute('data-lang');
        if (langCode === 'all' || cardLang === langCode) {
            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');
        }
    });

    // 3. Update active callout banner
    document.querySelectorAll('.category-callout').forEach(c => {
        if (c.getAttribute('data-lang') === langCode) {
            c.classList.remove('hidden');
        } else {
            c.classList.add('hidden');
        }
    });
}

// Global search filter handler
window.filterCoursesByKeyword = function(keyword) {
    keyword = (keyword || '').trim().toLowerCase();
    const cards = document.querySelectorAll('.course-card-item');
    let matchCount = 0;

    cards.forEach(card => {
        const text = card.innerText.toLowerCase();
        if (!keyword || text.includes(keyword)) {
            card.classList.remove('hidden');
            matchCount++;
        } else {
            card.classList.add('hidden');
        }
    });

    // If search keyword provided, set tab to 'all' to show cross-category matches
    if (keyword) {
        document.querySelectorAll('.udemy-tab-btn').forEach(b => b.classList.remove('active'));
        const allTab = document.querySelector('.udemy-tab-btn');
        if (allTab) allTab.classList.add('active');
    }
};
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
