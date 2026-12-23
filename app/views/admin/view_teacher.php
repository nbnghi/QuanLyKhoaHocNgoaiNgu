<?php
$pageTitle = "Chi tiết giảng viên: " . htmlspecialchars($teacher['ho_ten']);
require_once dirname(__DIR__) . '/layouts/header.php';
$isLocked = isset($teacher['trang_thai']) && (int)$teacher['trang_thai'] === 0;
?>

<div class="w-full space-y-6">
    <!-- Top Navigation Bar / Breadcrumb -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-4 sm:p-5 rounded-2xl border border-[#d1d7dc] shadow-2xs">
        <div class="flex items-center gap-3">
            <a href="index.php?action=create_teacher" class="udemy-back-btn group">
                <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
                <span>Quay lại danh sách</span>
            </a>
            <div class="hidden sm:block h-5 w-px bg-[#d1d7dc]"></div>
            <nav class="text-xs text-[#6a6f73] flex items-center gap-1.5 font-medium">
                <a href="index.php?action=admin_dashboard" class="hover:text-[#5624d0]">Quản trị</a>
                <span>/</span>
                <a href="index.php?action=create_teacher" class="hover:text-[#5624d0]">Giảng viên</a>
                <span>/</span>
                <span class="text-[#1c1d1f] font-bold truncate max-w-[200px]"><?= htmlspecialchars($teacher['ho_ten']) ?></span>
            </nav>
        </div>

        <div class="flex flex-wrap items-center gap-2 self-end sm:self-auto">
            <a href="index.php?action=edit_teacher&id=<?= $teacher['id'] ?>" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-amber-50 text-amber-800 hover:bg-amber-100 font-bold text-xs transition border border-amber-200">
                <span>✏️</span>
                <span>Chỉnh sửa</span>
            </a>

            <a href="index.php?action=toggle_teacher_status&id=<?= $teacher['id'] ?>&return_to=view" 
               onclick="return confirm('Bạn có chắc muốn <?= $isLocked ? 'mở khóa' : 'tạm khóa' ?> tài khoản này?')"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md <?= $isLocked ? 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200' : 'bg-[#f7f9fa] text-[#1c1d1f] hover:bg-slate-200 border border-[#d1d7dc]' ?> font-bold text-xs transition">
                <span><?= $isLocked ? '🔓' : '🔒' ?></span>
                <span><?= $isLocked ? 'Mở khóa' : 'Khóa tài khoản' ?></span>
            </a>

            <a href="index.php?action=delete_teacher&id=<?= $teacher['id'] ?>" 
               onclick="return confirm('CẢNH BÁO NGUY HIỂM: Bạn có chắc chắn muốn xóa vĩnh viễn tài khoản giảng viên <?= htmlspecialchars(addslashes($teacher['ho_ten'])) ?>?')"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-rose-50 text-rose-700 hover:bg-rose-100 font-bold text-xs transition border border-rose-200">
                <span>🗑️</span>
                <span>Xóa</span>
            </a>
        </div>
    </div>

    <!-- Teacher Hero Banner Card -->
    <div class="udemy-card-static p-6 sm:p-8">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-[#1c1d1f] text-white font-extrabold text-3xl sm:text-4xl flex items-center justify-center shadow-sm shrink-0">
                    <?= mb_substr($teacher['ho_ten'], 0, 1) ?>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1c1d1f] tracking-tight">
                            <?= htmlspecialchars($teacher['ho_ten']) ?>
                        </h1>
                        <?php if ($isLocked): ?>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                🔒 Tài khoản đang bị khóa
                            </span>
                        <?php else: ?>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                ✓ Đang hoạt động
                            </span>
                        <?php endif; ?>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#f3e8ff] text-[#5624d0]">
                            👨‍🏫 Giảng viên chuyên môn
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-y-2 gap-x-4 text-xs text-[#6a6f73]">
                        <div class="flex items-center gap-1.5">
                            <span>📧</span>
                            <span class="font-mono text-[#1c1d1f] font-semibold"><?= htmlspecialchars($teacher['email']) ?></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span>📅</span>
                            <span>Tham gia từ: <strong class="text-[#1c1d1f]"><?= date('d/m/Y', strtotime($teacher['ngay_tao'])) ?></strong></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span>🆔</span>
                            <span>Mã GV: <strong class="text-[#1c1d1f]">#GV<?= str_pad($teacher['giang_vien_id'], 4, '0', STR_PAD_LEFT) ?></strong></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row md:flex-col items-start md:items-end gap-2 shrink-0 w-full md:w-auto pt-4 md:pt-0 border-t md:border-t-0 border-[#d1d7dc]">
                <span class="text-[11px] text-[#6a6f73] uppercase font-bold tracking-wider">Môn học phụ trách chính</span>
                <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-[#f7f9fa] border border-[#d1d7dc]">
                    <span class="text-xl"><?= $teacher['co_quoc_gia'] ?? ($teacher['bieu_tuong'] ?? '📚') ?></span>
                    <div>
                        <div class="font-bold text-sm text-[#1c1d1f]">
                            <?= htmlspecialchars($teacher['ten_mon_hoc'] ?? ($teacher['ten_ngon_ngu'] ?? 'Chưa phân công')) ?>
                        </div>
                        <div class="text-[10px] text-[#5624d0] font-bold">
                            Mã: <?= htmlspecialchars($teacher['ma_mon_hoc'] ?? ($teacher['ma_ngon_ngu'] ?? 'N/A')) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI / Statistics Cards Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="udemy-card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] text-[#6a6f73] font-bold uppercase tracking-wider">Bài học phụ trách</span>
                <span class="text-xl">📖</span>
            </div>
            <div class="text-2xl font-extrabold text-[#1c1d1f]">
                <?= number_format($stats['lesson_count']) ?>
            </div>
            <div class="text-[11px] text-[#5624d0] font-semibold mt-1">4 Kỹ năng chuẩn hóa</div>
        </div>

        <div class="udemy-card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] text-[#6a6f73] font-bold uppercase tracking-wider">Ngân hàng câu hỏi</span>
                <span class="text-xl">❓</span>
            </div>
            <div class="text-2xl font-extrabold text-[#1c1d1f]">
                <?= number_format($stats['question_count']) ?>
            </div>
            <div class="text-[11px] text-[#5624d0] font-semibold mt-1">Đa dạng tương tác</div>
        </div>

        <div class="udemy-card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] text-[#6a6f73] font-bold uppercase tracking-wider">Bài kiểm tra & thi</span>
                <span class="text-xl">📝</span>
            </div>
            <div class="text-2xl font-extrabold text-[#1c1d1f]">
                <?= number_format($stats['exam_count']) ?>
            </div>
            <div class="text-[11px] text-[#5624d0] font-semibold mt-1">Đầu vào & cấp độ</div>
        </div>

        <div class="udemy-card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] text-[#6a6f73] font-bold uppercase tracking-wider">Học viên theo học</span>
                <span class="text-xl">👥</span>
            </div>
            <div class="text-2xl font-extrabold text-[#1c1d1f]">
                <?= number_format($stats['student_count']) ?>
            </div>
            <div class="text-[11px] text-[#5624d0] font-semibold mt-1">Đang hoạt động</div>
        </div>

        <div class="udemy-card p-4 sm:p-5 col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] text-[#6a6f73] font-bold uppercase tracking-wider">Đánh giá môn học</span>
                <span class="text-xl">⭐</span>
            </div>
            <div class="text-2xl font-extrabold text-[#b4690e] flex items-center gap-1">
                <span><?= number_format($stats['avg_rating'], 1) ?></span>
                <span class="text-xs text-[#6a6f73] font-normal">/ 5.0</span>
            </div>
            <div class="text-[11px] text-[#5624d0] font-semibold mt-1"><?= $stats['total_reviews'] ?> lượt đánh giá</div>
        </div>
    </div>

    <!-- 2-Column Detailed Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Cột Trái (2 phần): Môn học phân công & Đánh giá học viên -->
        <div class="lg:col-span-2 space-y-6">
            <div class="udemy-card-static p-6">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#d1d7dc]">
                    <h3 class="text-base font-extrabold text-[#1c1d1f] flex items-center gap-2">
                        <span>📚</span> Danh sách môn học được phân công
                    </h3>
                    <span class="text-xs font-bold text-[#5624d0] bg-[#f3e8ff] px-2.5 py-1 rounded-full">
                        <?= count($assignedSubjects) ?> môn học
                    </span>
                </div>

                <?php if (!empty($assignedSubjects)): ?>
                    <div class="space-y-3">
                        <?php foreach ($assignedSubjects as $subj): 
                            $isMain = ($subj['vai_tro_giang_day'] ?? '') === 'chinh';
                        ?>
                            <div class="flex items-center justify-between p-3.5 rounded-xl border border-[#d1d7dc] hover:border-[#1c1d1f] transition bg-[#f7f9fa]">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-[#d1d7dc] flex items-center justify-center text-xl shrink-0">
                                        <?= $subj['bieu_tuong'] ?? ($subj['co_quoc_gia'] ?? '📚') ?>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-sm text-[#1c1d1f]">
                                                <?= htmlspecialchars($subj['ten_mon_hoc'] ?? $subj['ten_ngon_ngu']) ?>
                                            </span>
                                            <span class="font-mono text-xs text-[#6a6f73]">(<?= htmlspecialchars($subj['ma_mon_hoc'] ?? $subj['ma_ngon_ngu']) ?>)</span>
                                            <?php if ($isMain): ?>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#f3e8ff] text-[#5624d0]">
                                                    Giảng viên chính
                                                </span>
                                            <?php else: ?>
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#e4e8eb] text-[#1c1d1f]">
                                                    Trợ giảng
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-xs text-[#6a6f73] mt-0.5 line-clamp-1">
                                            <?= htmlspecialchars($subj['mo_ta'] ?? 'Khóa học chuẩn hóa theo lộ trình') ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right text-xs text-[#6a6f73] shrink-0 pl-2">
                                    <span class="block text-[11px]">Phân công:</span>
                                    <span class="font-bold text-[#1c1d1f]">
                                        <?= !empty($subj['ngay_phan_cong']) ? date('d/m/Y', strtotime($subj['ngay_phan_cong'])) : 'Mặc định' ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-[#6a6f73] italic py-4 text-center">Chưa có môn học nào được phân công.</p>
                <?php endif; ?>
            </div>

            <!-- Đánh Giá Gần Đây Từ Học Viên -->
            <div class="udemy-card-static p-6">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#d1d7dc]">
                    <h3 class="text-base font-extrabold text-[#1c1d1f] flex items-center gap-2">
                        <span>💬</span> Đánh giá gần đây của học viên
                    </h3>
                    <span class="text-xs text-[#6a6f73] font-medium">Tổng cộng <?= $stats['total_reviews'] ?> lượt</span>
                </div>

                <?php if (!empty($stats['recent_reviews'])): ?>
                    <div class="space-y-3.5">
                        <?php foreach ($stats['recent_reviews'] as $rev): ?>
                            <div class="p-4 rounded-xl border border-[#d1d7dc] bg-white hover:bg-[#f7f9fa] transition">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-[#1c1d1f] text-white font-bold flex items-center justify-center text-xs">
                                            <?= mb_substr($rev['ho_ten'] ?? 'H', 0, 1) ?>
                                        </div>
                                        <div>
                                            <span class="font-bold text-xs text-[#1c1d1f]"><?= htmlspecialchars($rev['ho_ten'] ?? 'Học viên') ?></span>
                                            <span class="text-[10px] text-[#6a6f73] ml-1.5">• <?= htmlspecialchars($rev['ten_lo_trinh'] ?? '') ?></span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <div class="text-[#e59819] text-xs font-bold">
                                            <?= str_repeat('★', (int)$rev['so_sao']) ?><?= str_repeat('☆', 5 - (int)$rev['so_sao']) ?>
                                        </div>
                                        <span class="text-[10px] text-[#6a6f73] ml-1"><?= date('d/m/Y', strtotime($rev['ngay_danh_gia'])) ?></span>
                                    </div>
                                </div>
                                <p class="text-xs text-[#1c1d1f] bg-[#f7f9fa] p-3 rounded-lg border border-[#d1d7dc] leading-relaxed italic">
                                    "<?= htmlspecialchars($rev['noi_dung'] ?? 'Bài học rất bổ ích và dễ hiểu!') ?>"
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="py-6 text-center text-xs text-[#6a6f73]">
                        <span class="text-2xl block mb-1">🌟</span>
                        Chưa có đánh giá nào cho môn học của giảng viên này.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cột Phải (1 phần): Chuyên môn, Tiểu sử, Thông tin tài khoản -->
        <div class="space-y-6">
            <div class="udemy-card-static p-6">
                <h3 class="text-base font-extrabold text-[#1c1d1f] flex items-center gap-2 pb-3 mb-4 border-b border-[#d1d7dc]">
                    <span>🎓</span> Chuyên môn & bằng cấp
                </h3>

                <div class="space-y-4 text-xs">
                    <div>
                        <span class="text-[11px] text-[#6a6f73] uppercase font-bold block mb-1">Trình độ / Chứng chỉ:</span>
                        <div class="p-3 rounded-xl bg-[#f3e8ff]/50 border border-[#e9d5ff] text-[#1c1d1f] font-bold leading-relaxed">
                            <?= htmlspecialchars($teacher['chuyen_mon'] ?: 'Chưa cập nhật thông tin bằng cấp/chứng chỉ.') ?>
                        </div>
                    </div>

                    <div>
                        <span class="text-[11px] text-[#6a6f73] uppercase font-bold block mb-1">Tiểu sử & Kinh nghiệm giảng dạy:</span>
                        <div class="p-3.5 rounded-xl bg-[#f7f9fa] text-[#1c1d1f] leading-relaxed border border-[#d1d7dc] whitespace-pre-line">
                            <?= nl2br(htmlspecialchars($teacher['gioi_thieu'] ?: 'Chưa có thông tin giới thiệu chi tiết.')) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="udemy-card-static p-6">
                <h3 class="text-base font-extrabold text-[#1c1d1f] flex items-center gap-2 pb-3 mb-4 border-b border-[#d1d7dc]">
                    <span>⚙️</span> Thông tin hệ thống
                </h3>

                <dl class="divide-y divide-[#d1d7dc] text-xs">
                    <div class="py-2.5 flex justify-between items-center">
                        <dt class="text-[#6a6f73]">User ID</dt>
                        <dd class="font-mono font-bold text-[#1c1d1f]">#<?= $teacher['id'] ?></dd>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <dt class="text-[#6a6f73]">Mã giảng viên</dt>
                        <dd class="font-mono font-bold text-[#1c1d1f]">#<?= $teacher['giang_vien_id'] ?></dd>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <dt class="text-[#6a6f73]">Vai trò hệ thống</dt>
                        <dd class="font-bold text-[#5624d0]">Giảng viên (giang_vien)</dd>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <dt class="text-[#6a6f73]">Trạng thái đăng nhập</dt>
                        <dd>
                            <?php if ($isLocked): ?>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800">🔒 Bị khóa</span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">✓ Cho phép</span>
                            <?php endif; ?>
                        </dd>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <dt class="text-[#6a6f73]">Ngày tạo tài khoản</dt>
                        <dd class="text-[#1c1d1f] font-semibold"><?= date('H:i d/m/Y', strtotime($teacher['ngay_tao'])) ?></dd>
                    </div>
                </dl>

                <div class="mt-5 pt-4 border-t border-[#d1d7dc] flex flex-col gap-2">
                    <a href="index.php?action=edit_teacher&id=<?= $teacher['id'] ?>" 
                       class="udemy-btn-purple w-full py-2.5 text-center text-xs font-bold shadow-xs">
                        ✏️ Cập nhật thông tin giảng viên
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
