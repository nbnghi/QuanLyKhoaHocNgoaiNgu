<header class="bg-white border-b border-[#d1d7dc] sticky top-0 z-50 shadow-xs">
    <!-- Main Navigation Bar -->
    <div class="w-full max-w-[1600px] mx-auto px-3 sm:px-6">
        <div class="flex items-center justify-between h-18 py-2.5 gap-3 lg:gap-5">
            
            <!-- Left: Brand Logo & Categories Dropdown -->
            <div class="flex items-center gap-4 shrink-0">
                <!-- Brand Logo (Udemy Wordmark Style) -->
                <a href="index.php" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-[#1c1d1f] text-white flex items-center justify-center text-xl font-bold shadow-xs group-hover:bg-[#5624d0] transition-colors">
                        🌐
                    </div>
                    <div>
                        <span class="text-xl font-extrabold text-[#1c1d1f] tracking-tight block leading-none font-sans">
                            E-Learning<span class="text-[#5624d0]">.</span>
                        </span>
                        <span class="text-[10px] text-[#6a6f73] font-semibold tracking-wider uppercase block mt-0.5">
                            4 Kỹ Năng Ngoại Ngữ
                        </span>
                    </div>
                </a>

                <!-- Categories Dropdown (Khám phá - Udemy Style) -->
                <div class="relative group hidden md:block">
                    <button type="button" class="flex items-center gap-1.5 px-3.5 py-2 text-sm font-semibold text-[#1c1d1f] hover:text-[#5624d0] transition">
                        <svg class="w-4 h-4 text-[#1c1d1f] group-hover:text-[#5624d0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <span>Khám phá</span>
                    </button>
                    <!-- Dropdown Menu -->
                    <div class="absolute left-0 top-full pt-2 w-64 hidden group-hover:block z-50 animate-fadeIn">
                        <div class="bg-white rounded-xl shadow-xl border border-[#d1d7dc] py-2 text-sm">
                            <div class="px-4 py-1.5 text-[11px] font-bold uppercase text-[#6a6f73] tracking-wider">
                                Ngôn ngữ đào tạo
                            </div>
                            <a href="index.php?action=enroll_subject&id=1" class="flex items-center justify-between px-4 py-2.5 text-[#1c1d1f] hover:bg-[#f7f9fa] hover:text-[#5624d0] transition font-medium">
                                <span class="flex items-center gap-2"><span>🇬🇧</span> Tiếng Anh (CEFR)</span>
                                <span class="text-[11px] text-[#6a6f73]">A1 - B2</span>
                            </a>
                            <a href="index.php?action=enroll_subject&id=2" class="flex items-center justify-between px-4 py-2.5 text-[#1c1d1f] hover:bg-[#f7f9fa] hover:text-[#5624d0] transition font-medium">
                                <span class="flex items-center gap-2"><span>🇨🇳</span> Tiếng Trung (HSK)</span>
                                <span class="text-[11px] text-[#6a6f73]">HSK 1 - 4</span>
                            </a>
                            <a href="index.php?action=enroll_subject&id=3" class="flex items-center justify-between px-4 py-2.5 text-[#1c1d1f] hover:bg-[#f7f9fa] hover:text-[#5624d0] transition font-medium">
                                <span class="flex items-center gap-2"><span>🇰🇷</span> Tiếng Hàn (TOPIK)</span>
                                <span class="text-[11px] text-[#6a6f73]">TOPIK 1 - 4</span>
                            </a>
                            <a href="index.php?action=enroll_subject&id=4" class="flex items-center justify-between px-4 py-2.5 text-[#1c1d1f] hover:bg-[#f7f9fa] hover:text-[#5624d0] transition font-medium">
                                <span class="flex items-center gap-2"><span>🇯🇵</span> Tiếng Nhật (JLPT)</span>
                                <span class="text-[11px] text-[#6a6f73]">N5 - N2</span>
                            </a>
                            <div class="border-t border-[#d1d7dc] my-1.5"></div>
                            <div class="px-4 py-1.5 text-[11px] font-bold uppercase text-[#6a6f73] tracking-wider">
                                Tính năng cốt lõi
                            </div>
                            <a href="index.php?action=about" class="flex items-center gap-2 px-4 py-2 text-[#1c1d1f] hover:bg-[#f7f9fa] hover:text-[#5624d0] transition font-medium">
                                <span>🔄</span> Chu trình 4 kỹ năng tuần tự
                            </a>
                            <a href="index.php?action=placement_test" class="flex items-center gap-2 px-4 py-2 text-[#1c1d1f] hover:bg-[#f7f9fa] hover:text-[#5624d0] transition font-medium">
                                <span>🎯</span> Khảo sát & Test đầu vào
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center: Udemy-Style Search Bar -->
            <div class="flex-1 max-w-xl mx-2 hidden sm:block">
                <form action="index.php#danh-muc-khoa-hoc" method="GET" class="relative" onsubmit="event.preventDefault(); handleNavSearch(this);">
                    <div class="relative flex items-center">
                        <button type="submit" class="absolute left-3.5 text-[#6a6f73] hover:text-[#1c1d1f] transition" title="Tìm kiếm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                        <input type="text" id="navbar-search-input" 
                               placeholder="Bạn muốn học gì? Tìm kiếm ngoại ngữ, lộ trình, kỹ năng..." 
                               class="udemy-search-input w-full pl-10 pr-4 py-2.5 text-xs md:text-sm font-medium text-[#1c1d1f] placeholder-[#6a6f73] focus:bg-white">
                    </div>
                </form>
            </div>

            <!-- Navigation Links (Context-Aware by User Role) -->
            <nav class="hidden xl:flex items-center gap-1 text-sm font-semibold text-[#1c1d1f]">
                <?php 
                $act = $_GET['action'] ?? 'home';
                $navCls = function($items) use ($act) {
                    if (!is_array($items)) $items = [$items];
                    if (in_array($act, $items)) {
                        return 'px-3 py-2 text-[#5624d0] font-bold border-b-2 border-[#5624d0] transition';
                    }
                    return 'px-3 py-2 text-[#1c1d1f] hover:text-[#5624d0] transition font-medium';
                };
                ?>

                <?php if ($currentUser): ?>
                    <a href="index.php?action=home" class="<?= $navCls(['home', '']) ?>">Trang chủ</a>

                    <?php if ($currentUser['vai_tro'] === 'hoc_vien'): ?>
                        <a href="index.php?action=learning_path" class="<?= $navCls(['learning_path', 'lesson_view']) ?>">Lộ trình học</a>
                        <a href="index.php?action=survey" class="<?= $navCls(['survey']) ?>">Khảo sát</a>
                        <a href="index.php?action=personal_analytics" class="<?= $navCls(['personal_analytics', 'redo_question']) ?>">Báo cáo năng lực</a>
                    <?php elseif ($currentUser['vai_tro'] === 'giang_vien'): ?>
                        <a href="index.php?action=teacher_lessons" class="<?= $navCls(['teacher_lessons', 'add_lesson']) ?>">Soạn bài 4 kỹ năng</a>
                        <a href="index.php?action=teacher_questions" class="<?= $navCls(['teacher_questions', 'add_question']) ?>">Ngân hàng đề thi</a>
                        <a href="index.php?action=error_analytics" class="<?= $navCls(['error_analytics']) ?>">Thống kê điểm yếu</a>
                    <?php elseif ($currentUser['vai_tro'] === 'admin'): ?>
                        <a href="index.php?action=admin_dashboard" class="<?= $navCls(['admin_dashboard']) ?>">Quản trị Dashboard</a>
                        <a href="index.php?action=create_teacher" class="<?= $navCls(['create_teacher']) ?>">Cấp tài khoản GV</a>
                        <a href="index.php?action=error_analytics" class="<?= $navCls(['error_analytics']) ?>">Thống kê điểm yếu</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="index.php?action=home" class="<?= $navCls(['home', '']) ?>">Trang chủ</a>
                    <a href="index.php?action=about" class="<?= $navCls(['about']) ?>">Chu trình 4 kỹ năng</a>
                    <a href="index.php?action=placement_test" class="<?= $navCls(['placement_test']) ?>">Test đầu vào</a>
                <?php endif; ?>
            </nav>

            <!-- Right: User Auth Actions (Udemy Style Buttons) -->
            <div class="flex items-center gap-2.5 shrink-0">
                <?php if ($currentUser): ?>
                    <!-- Student Quick Link to My Learning -->
                    <?php if ($currentUser['vai_tro'] === 'hoc_vien'): ?>
                        <a href="index.php?action=learning_path" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-bold text-[#1c1d1f] hover:text-[#5624d0] hover:bg-slate-100 transition">
                            <span>📚</span> Lộ trình của tôi
                        </a>
                    <?php endif; ?>

                    <!-- User Profile Badge & Logout -->
                    <div class="flex items-center gap-2 pl-2 border-l border-[#d1d7dc]">
                        <div class="text-right hidden md:block">
                            <span class="block text-xs font-bold text-[#1c1d1f] leading-tight">
                                <?= htmlspecialchars($currentUser['ho_ten'] ?? 'Người dùng') ?>
                            </span>
                            <span class="inline-block text-[10px] font-bold text-[#5624d0] bg-purple-50 px-1.5 py-0.2 rounded mt-0.5">
                                <?= ($currentUser['vai_tro'] ?? '') === 'admin' ? 'Quản trị viên' : (($currentUser['vai_tro'] ?? '') === 'giang_vien' ? 'Giảng viên' : 'Học viên') ?>
                            </span>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-[#1c1d1f] text-white font-bold flex items-center justify-center text-xs shadow-xs" title="<?= htmlspecialchars($currentUser['ho_ten'] ?? '') ?>">
                            <?= mb_substr($currentUser['ho_ten'] ?? 'U', 0, 1) ?>
                        </div>
                        <a href="index.php?action=logout" title="Đăng xuất" class="p-2 rounded-lg text-[#6a6f73] hover:text-rose-600 hover:bg-rose-50 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </a>
                    </div>
                <?php else: ?>
                    <a href="index.php?action=login" class="udemy-btn-secondary px-4 py-2 text-xs md:text-sm font-bold">
                        Đăng nhập
                    </a>
                    <a href="index.php?action=register" class="udemy-btn-primary px-4 py-2 text-xs md:text-sm font-bold">
                        Đăng ký
                    </a>
                    <div class="p-2 border border-[#1c1d1f] rounded-lg text-[#1c1d1f] hover:bg-slate-50 transition cursor-pointer hidden sm:block" title="Ngôn ngữ: Tiếng Việt">
                        <span class="text-sm">🌐</span>
                    </div>
                <?php endif; ?>

                <!-- Mobile Hamburger Toggle -->
                <button type="button" onclick="toggleMobileNav()" class="p-2 text-[#1c1d1f] hover:bg-slate-100 rounded-lg md:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Search Row -->
        <div class="pb-3 sm:hidden">
            <input type="text" placeholder="Tìm kiếm ngoại ngữ, khóa học..." 
                   class="udemy-search-input w-full px-4 py-2 text-xs font-medium text-[#1c1d1f]"
                   onkeyup="if(event.key === 'Enter') handleNavSearch(this);">
        </div>
    </div>

    <!-- Mobile Slide Drawer -->
    <div id="mobile-nav-drawer" class="hidden md:hidden border-t border-[#d1d7dc] bg-white px-4 py-4 space-y-3">
        <div class="text-xs font-bold uppercase text-[#6a6f73] tracking-wider mb-1">
            Khóa học theo ngôn ngữ
        </div>
        <div class="grid grid-cols-2 gap-2 text-xs font-semibold">
            <a href="index.php?action=enroll_subject&id=1" class="p-2 rounded bg-slate-50 flex items-center gap-1.5"><span>🇬🇧</span> Tiếng Anh</a>
            <a href="index.php?action=enroll_subject&id=2" class="p-2 rounded bg-slate-50 flex items-center gap-1.5"><span>🇨🇳</span> Tiếng Trung</a>
            <a href="index.php?action=enroll_subject&id=3" class="p-2 rounded bg-slate-50 flex items-center gap-1.5"><span>🇰🇷</span> Tiếng Hàn</a>
            <a href="index.php?action=enroll_subject&id=4" class="p-2 rounded bg-slate-50 flex items-center gap-1.5"><span>🇯🇵</span> Tiếng Nhật</a>
        </div>

        <div class="border-t border-[#d1d7dc] pt-2 space-y-1 text-sm font-semibold">
            <a href="index.php?action=home" class="block py-2 text-[#1c1d1f]">🏠 Trang chủ</a>
            <?php if ($currentUser): ?>
                <?php if ($currentUser['vai_tro'] === 'hoc_vien'): ?>
                    <a href="index.php?action=learning_path" class="block py-2 text-[#1c1d1f]">🗺️ Lộ trình cấp độ</a>
                    <a href="index.php?action=survey" class="block py-2 text-[#1c1d1f]">🎯 Khảo sát</a>
                    <a href="index.php?action=personal_analytics" class="block py-2 text-[#1c1d1f]">📊 Báo cáo năng lực</a>
                <?php elseif ($currentUser['vai_tro'] === 'giang_vien'): ?>
                    <a href="index.php?action=teacher_lessons" class="block py-2 text-[#1c1d1f]">📚 Soạn bài 4 kỹ năng</a>
                    <a href="index.php?action=teacher_questions" class="block py-2 text-[#1c1d1f]">✍️ Ngân hàng đề thi</a>
                    <a href="index.php?action=error_analytics" class="block py-2 text-[#1c1d1f]">📉 Thống kê điểm yếu</a>
                <?php elseif ($currentUser['vai_tro'] === 'admin'): ?>
                    <a href="index.php?action=admin_dashboard" class="block py-2 text-[#1c1d1f]">📈 Quản trị Dashboard</a>
                    <a href="index.php?action=create_teacher" class="block py-2 text-[#1c1d1f]">👨‍🏫 Cấp tài khoản GV</a>
                <?php endif; ?>
                <a href="index.php?action=logout" class="block py-2 text-rose-600 font-bold">✕ Đăng xuất</a>
            <?php else: ?>
                <a href="index.php?action=about" class="block py-2 text-[#1c1d1f]">Chu trình 4 kỹ năng</a>
                <a href="index.php?action=placement_test" class="block py-2 text-[#1c1d1f]">Test đánh giá đầu vào</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<script>
function toggleMobileNav() {
    const el = document.getElementById('mobile-nav-drawer');
    if (el) el.classList.toggle('hidden');
}

function handleNavSearch(formOrInput) {
    let q = '';
    if (formOrInput.tagName === 'INPUT') {
        q = formOrInput.value.trim().toLowerCase();
    } else {
        const input = formOrInput.querySelector('input');
        if (input) q = input.value.trim().toLowerCase();
    }

    const targetSection = document.getElementById('danh-muc-khoa-hoc');
    if (targetSection) {
        targetSection.scrollIntoView({ behavior: 'smooth' });
    }

    if (window.filterCoursesByKeyword) {
        window.filterCoursesByKeyword(q);
    }
}
</script>
