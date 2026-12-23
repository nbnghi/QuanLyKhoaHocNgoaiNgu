<?php
$pageTitle = "Chỉnh sửa giảng viên: " . htmlspecialchars($teacher['ho_ten']);
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full space-y-6">
    <!-- Top Navigation Bar / Breadcrumb -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-4 sm:p-5 rounded-2xl border border-[#d1d7dc] shadow-2xs">
        <div class="flex items-center gap-3">
            <a href="index.php?action=view_teacher&id=<?= $teacher['id'] ?>" class="udemy-back-btn group">
                <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
                <span>Xem chi tiết giảng viên</span>
            </a>
            <div class="hidden sm:block h-5 w-px bg-[#d1d7dc]"></div>
            <nav class="text-xs text-[#6a6f73] flex items-center gap-1.5 font-medium">
                <a href="index.php?action=admin_dashboard" class="hover:text-[#5624d0]">Quản trị</a>
                <span>/</span>
                <a href="index.php?action=create_teacher" class="hover:text-[#5624d0]">Giảng viên</a>
                <span>/</span>
                <span class="text-[#1c1d1f] font-bold">Chỉnh sửa</span>
            </nav>
        </div>

        <a href="index.php?action=create_teacher" class="text-xs font-bold text-[#5624d0] hover:underline self-end sm:self-auto">
            📋 Về danh sách giảng viên
        </a>
    </div>

    <!-- Edit Form Card -->
    <div class="udemy-card-static p-6 sm:p-8">
        <div class="flex items-center justify-between pb-4 mb-6 border-b border-[#d1d7dc]">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-2xl">✏️</span>
                    <h1 class="text-xl font-extrabold text-[#1c1d1f]">Cập nhật thông tin giảng viên</h1>
                </div>
                <p class="text-xs sm:text-sm text-[#6a6f73]">
                    Chỉnh sửa họ tên, email, môn học phụ trách, chuyên môn, tiểu sử hoặc đặt lại mật khẩu mới.
                </p>
            </div>
            <span class="px-3 py-1 bg-[#f3e8ff] text-[#5624d0] font-bold rounded-full text-xs">
                ID: #<?= $teacher['id'] ?>
            </span>
        </div>

        <form action="index.php?action=edit_teacher_post" method="POST" class="space-y-6">
            <input type="hidden" name="user_id" value="<?= $teacher['id'] ?>">
            <input type="hidden" name="return_to" value="view">

            <!-- Section 1: Thông tin cơ bản -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#5624d0] mb-3 pb-1.5 border-b border-[#d1d7dc]">
                    1. Thông tin cá nhân & tài khoản
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                            Họ và tên Giảng viên <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" required value="<?= htmlspecialchars($teacher['ho_ten']) ?>"
                               placeholder="Ví dụ: Trần Anh Tuấn"
                               class="udemy-input w-full px-4 py-2.5 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                            Địa chỉ Email đăng nhập <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" name="email" required value="<?= htmlspecialchars($teacher['email']) ?>"
                               placeholder="teacher@elearning.vn"
                               class="udemy-input w-full px-4 py-2.5 text-sm font-mono">
                    </div>
                </div>
            </div>

            <!-- Section 2: Môn học phụ trách -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#5624d0] mb-3 pb-1.5 border-b border-[#d1d7dc]">
                    2. Phân công môn học / ngôn ngữ
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                            Môn học phụ trách chính
                        </label>
                        <select name="subject_id" id="edit_subject_select" onchange="checkCustomSubject(this.value, 'custom_subject_edit_wrap')"
                                class="udemy-input w-full px-4 py-2.5 text-sm font-semibold">
                            <?php foreach ($languages as $lang): ?>
                                <option value="<?= $lang['id'] ?>" <?= ((int)$teacher['mon_hoc_phu_trach_id'] === (int)$lang['id']) ? 'selected' : '' ?>>
                                    <?= $lang['co_quoc_gia'] ?? ($lang['bieu_tuong'] ?? '📚') ?> <?= htmlspecialchars($lang['ten_ngon_ngu'] ?? $lang['ten_mon_hoc']) ?> (<?= $lang['ma_ngon_ngu'] ?? $lang['ma_mon_hoc'] ?>)
                                </option>
                            <?php endforeach; ?>
                            <option value="custom" class="font-bold text-[#5624d0]">➕ Thêm môn học khác (Toán, Lý, Hóa...)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                            Trình độ chuyên môn / Chứng chỉ
                        </label>
                        <input type="text" name="specialty" value="<?= htmlspecialchars($teacher['chuyen_mon'] ?? '') ?>"
                               placeholder="Ví dụ: Thạc sĩ TESOL, JLPT N1, HSK 6, Cử nhân..."
                               class="udemy-input w-full px-4 py-2.5 text-sm">
                    </div>
                </div>

                <!-- Ô nhập môn học mới khi chọn custom -->
                <div id="custom_subject_edit_wrap" class="hidden mt-4 p-4 bg-[#f3e8ff]/50 rounded-xl border border-[#e9d5ff]">
                    <label class="block text-xs font-bold text-[#5624d0] uppercase mb-1">
                        💡 Nhập tên Môn học mới (Toán, Vật Lý, Hóa Học, Lập Trình...):
                    </label>
                    <input type="text" name="custom_subject" placeholder="Ví dụ: Toán Học, Hóa Học..."
                           class="udemy-input w-full px-4 py-2.5 text-sm font-medium bg-white">
                    <p class="text-xs text-[#6a6f73] mt-1">Hệ thống sẽ tự động gán môn học này cho giảng viên sau khi lưu!</p>
                </div>
            </div>

            <!-- Section 3: Tiểu sử & Giới thiệu -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#5624d0] mb-3 pb-1.5 border-b border-[#d1d7dc]">
                    3. Giới thiệu & kinh nghiệm giảng dạy
                </h3>
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                        Tiểu sử tóm tắt (Học viên sẽ nhìn thấy khi xem thông tin khóa học)
                    </label>
                    <textarea name="bio" rows="4" placeholder="Kinh nghiệm 5+ năm giảng dạy 4 kỹ năng, phương pháp truyền đạt dễ hiểu..."
                              class="udemy-input w-full px-4 py-2.5 text-sm leading-relaxed"><?= htmlspecialchars($teacher['gioi_thieu'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Section 4: Đổi mật khẩu (Tùy chọn) -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#5624d0] mb-3 pb-1.5 border-b border-[#d1d7dc]">
                    4. Bảo mật & đổi mật khẩu (tùy chọn)
                </h3>
                <div class="max-w-md">
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                        Mật khẩu mới
                    </label>
                    <input type="password" name="new_password" placeholder="Bỏ trống nếu muốn giữ nguyên mật khẩu cũ"
                           class="udemy-input w-full px-4 py-2.5 text-sm">
                    <p class="text-xs text-[#6a6f73] mt-1">Chỉ điền vào ô này nếu bạn muốn cấp lại mật khẩu mới cho giảng viên.</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-5 border-t border-[#d1d7dc] flex items-center justify-between">
                <a href="index.php?action=view_teacher&id=<?= $teacher['id'] ?>" 
                   class="udemy-btn-secondary px-5 py-2.5 text-xs font-bold">
                    Hủy bỏ
                </a>
                <button type="submit" class="udemy-btn-purple px-7 py-2.5 text-sm font-bold shadow-xs flex items-center gap-2">
                    <span>✓</span> Lưu Thay Đổi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function checkCustomSubject(val, wrapId) {
    const wrap = document.getElementById(wrapId);
    if (!wrap) return;
    if (val === 'custom') {
        wrap.classList.remove('hidden');
    } else {
        wrap.classList.add('hidden');
    }
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
