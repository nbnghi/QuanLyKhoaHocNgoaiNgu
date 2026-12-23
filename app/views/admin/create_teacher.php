<?php
$pageTitle = "Quản lý giảng viên & phân công môn học";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full space-y-6">
    <!-- Form Khởi Tạo & Cấp Tài Khoản Giảng Viên -->
    <div class="udemy-card-static p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 mb-6 border-b border-[#d1d7dc]">
            <div>
                <div class="flex items-center gap-2.5 mb-1">
                    <span class="text-2xl">👨‍🏫</span>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-[#1c1d1f] tracking-tight">Khởi tạo & cấp tài khoản giảng viên mới</h1>
                </div>
                <p class="text-xs sm:text-sm text-[#6a6f73]">
                    Phân công môn học phụ trách. Đóng đăng ký tự do từ ngoài; chỉ Quản trị viên mới có quyền cấp tài khoản.
                </p>
            </div>
            <a href="index.php?action=admin_dashboard" class="udemy-back-btn shrink-0 group">
                <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
                <span>Dashboard Quản trị</span>
            </a>
        </div>

        <form action="index.php?action=create_teacher_post" method="POST" class="space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Họ và tên Giảng viên</label>
                    <input type="text" name="name" required placeholder="Ví dụ: Trần Anh Tuấn"
                           class="udemy-input w-full px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Địa chỉ Email đăng nhập</label>
                    <input type="email" name="email" required placeholder="teacher.tuan@elearning.vn"
                           class="udemy-input w-full px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Mật khẩu khởi tạo</label>
                    <input type="password" name="password" required placeholder="Tối thiểu 6 ký tự"
                           class="udemy-input w-full px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                        Phân công Môn học phụ trách
                    </label>
                    <select name="subject_id" id="create_subject_select" onchange="checkCustomSubject(this.value, 'custom_subject_create_wrap')"
                            class="udemy-input w-full px-4 py-2.5 text-sm font-semibold">
                        <?php foreach ($languages as $lang): ?>
                            <option value="<?= $lang['id'] ?>">
                                <?= $lang['co_quoc_gia'] ?> <?= htmlspecialchars($lang['ten_ngon_ngu']) ?> (<?= $lang['ma_ngon_ngu'] ?>)
                            </option>
                        <?php endforeach; ?>
                        <option value="custom" class="font-bold text-[#5624d0]">➕ Thêm môn học khác (Toán, Lý, Hóa...)</option>
                    </select>
                </div>
            </div>

            <!-- Ô tự gõ môn học mới nếu muốn -->
            <div id="custom_subject_create_wrap" class="hidden p-4 bg-[#f3e8ff]/50 rounded-xl border border-[#e9d5ff]">
                <label class="block text-xs font-bold text-[#5624d0] uppercase mb-1">
                    💡 Nhập tên Môn học mới (Toán, Vật Lý, Hóa Học, Lập Trình, Sinh Học...):
                </label>
                <input type="text" name="custom_subject" id="custom_subject_input" placeholder="Ví dụ: Toán Học, Hóa Học..."
                       class="udemy-input w-full px-4 py-2.5 text-sm font-medium bg-white">
                <p class="text-xs text-[#6a6f73] mt-1">Hệ thống sẽ tự động tạo môn học và lộ trình chuẩn hóa tương ứng!</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Trình độ chuyên môn / Chứng chỉ</label>
                    <input type="text" name="specialty" placeholder="Ví dụ: Thạc sĩ Sư phạm / TESOL / HSK 6 / Cử nhân Chuyên Toán"
                           class="udemy-input w-full px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Giới thiệu ngắn / Kinh nghiệm</label>
                    <input type="text" name="bio" placeholder="Kinh nghiệm 5 năm giảng dạy..."
                           class="udemy-input w-full px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="pt-4 border-t border-[#d1d7dc] flex justify-end">
                <button type="submit" class="udemy-btn-purple px-7 py-3 text-sm font-bold shadow-xs flex items-center gap-2">
                    <span>✓</span> Cấp tài khoản giảng viên mới
                </button>
            </div>
        </form>
    </div>

    <!-- Danh sách giảng viên đang hoạt động -->
    <div class="udemy-card-static p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-4 border-b border-[#d1d7dc]">
            <div>
                <h3 class="text-lg font-extrabold text-[#1c1d1f] flex items-center gap-2">
                    <span>👥</span> Danh sách giảng viên trong hệ thống
                </h3>
                <p class="text-xs text-[#6a6f73]">Xem chi tiết, sửa thông tin, khóa tài khoản hoặc xóa giảng viên</p>
            </div>
            <span class="px-3 py-1 bg-[#f3e8ff] text-[#5624d0] font-bold rounded-full text-xs self-start sm:self-auto">
                Tổng cộng: <?= count($teachers) ?> giảng viên
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm table-auto">
                <thead>
                    <tr class="bg-[#f7f9fa] text-[#1c1d1f] uppercase tracking-wider text-xs border-b border-[#d1d7dc]">
                        <th class="py-3 px-3 font-bold w-[28%]">Giảng viên</th>
                        <th class="py-3 px-3 font-bold w-[26%]">Email</th>
                        <th class="py-3 px-3 font-bold w-[18%]">Môn phụ trách</th>
                        <th class="py-3 px-3 font-bold text-center w-[12%]">Trạng thái</th>
                        <th class="py-3 px-3 font-bold text-right w-[16%]">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#d1d7dc]">
                    <?php foreach ($teachers as $t): 
                        $isLocked = isset($t['trang_thai']) && (int)$t['trang_thai'] === 0;
                    ?>
                        <tr class="hover:bg-[#f7f9fa] transition">
                            <td class="py-3.5 px-3 font-semibold text-[#1c1d1f]">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-[#1c1d1f] text-white font-bold flex items-center justify-center text-xs shrink-0">
                                        <?= mb_substr($t['ho_ten'], 0, 1) ?>
                                    </div>
                                    <span class="font-bold text-xs sm:text-sm text-[#1c1d1f] truncate block max-w-[180px]" title="<?= htmlspecialchars($t['ho_ten']) ?>">
                                        <?= htmlspecialchars($t['ho_ten']) ?>
                                    </span>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-xs text-[#6a6f73] font-mono">
                                <span class="truncate block max-w-[200px]" title="<?= htmlspecialchars($t['email']) ?>">
                                    <?= htmlspecialchars($t['email']) ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-xs font-bold text-[#1c1d1f] whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#f3e8ff] text-[#5624d0] text-xs font-bold">
                                    <span><?= $t['co_quoc_gia'] ?? ($t['bieu_tuong'] ?? '📚') ?></span>
                                    <span><?= htmlspecialchars($t['ten_ngon_ngu'] ?? ($t['ten_mon_hoc'] ?? '')) ?></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                <?php if ($isLocked): ?>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800">
                                        🔒 Khóa
                                    </span>
                                <?php else: ?>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                        ✓ Hoạt động
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="index.php?action=view_teacher&id=<?= $t['id'] ?>" 
                                       title="Xem hồ sơ chi tiết"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-white text-[#1c1d1f] hover:bg-[#f7f9fa] hover:border-[#1c1d1f] text-xs font-bold transition border border-[#d1d7dc]">
                                        <span>👁️</span>
                                        <span>Xem</span>
                                    </a>

                                    <a href="index.php?action=edit_teacher&id=<?= $t['id'] ?>" 
                                       title="Chỉnh sửa thông tin"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-amber-50 text-amber-800 hover:bg-amber-100 text-xs font-bold transition border border-amber-200">
                                        <span>✏️</span>
                                        <span>Sửa</span>
                                    </a>

                                    <a href="index.php?action=toggle_teacher_status&id=<?= $t['id'] ?>" 
                                       title="<?= $isLocked ? 'Mở khóa tài khoản' : 'Tạm khóa tài khoản' ?>"
                                       onclick="return confirm('Bạn có chắc muốn <?= $isLocked ? 'mở khóa' : 'tạm khóa' ?> tài khoản này?')"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md <?= $isLocked ? 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200' : 'bg-[#f7f9fa] text-[#1c1d1f] hover:bg-slate-200 border border-[#d1d7dc]' ?> text-xs font-bold transition">
                                        <span><?= $isLocked ? '🔓' : '🔒' ?></span>
                                        <span><?= $isLocked ? 'Mở' : 'Khóa' ?></span>
                                    </a>

                                    <a href="index.php?action=delete_teacher&id=<?= $t['id'] ?>" 
                                       title="Xóa vĩnh viễn"
                                       onclick="return confirm('CẢNH BÁO: Bạn có chắc chắn muốn xóa vĩnh viễn tài khoản giảng viên <?= htmlspecialchars(addslashes($t['ho_ten'])) ?>?')"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 text-xs font-bold transition">
                                        <span>🗑️</span>
                                        <span>Xóa</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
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
