<?php
$pageTitle = "Chỉnh sửa bài thi: " . ($exam['tieu_de'] ?? 'Đề thi');
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full max-w-4xl mx-auto space-y-5">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="index.php?action=teacher_questions" class="udemy-back-btn group">
            <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
            <span>Quay lại ngân hàng đề thi</span>
        </a>

        <a href="index.php?action=view_exam&id=<?= $exam['id'] ?>"
           class="udemy-btn-secondary px-3.5 py-2 text-xs font-bold">
            <span>👁️ Xem danh sách câu hỏi của đề này</span> ➔
        </a>
    </div>

    <!-- Edit Form Card -->
    <div class="udemy-card-static p-6 sm:p-8">
        <div class="pb-4 mb-6 border-b border-[#d1d7dc] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-extrabold text-[#1c1d1f] flex items-center gap-2">
                    <span>✏️</span> Chỉnh sửa thông tin bài thi
                </h1>
                <p class="text-xs text-[#6a6f73] mt-0.5">
                    Cập nhật tiêu đề, thời lượng làm bài và điểm số qua môn / mở khóa cấp độ
                </p>
            </div>
            <span class="px-3 py-1 bg-[#f3e8ff] text-[#5624d0] font-bold rounded text-xs self-start sm:self-auto">
                <?= htmlspecialchars($exam['ten_mon_hoc'] ?? 'Ngoại ngữ') ?>
            </span>
        </div>

        <form action="index.php?action=edit_exam_post" method="POST" class="space-y-6">
            <input type="hidden" name="id" value="<?= $exam['id'] ?>">

            <!-- Tiêu đề đề thi -->
            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                    Tiêu đề bài kiểm tra / đề thi *
                </label>
                <input type="text" name="title" required
                       value="<?= htmlspecialchars($exam['tieu_de']) ?>"
                       placeholder="Ví dụ: Bài kiểm tra Đánh giá Năng lực Đầu vào môn Tiếng Anh..."
                       class="udemy-input w-full px-4 py-2.5 text-sm font-bold">
            </div>

            <!-- Loại bài test & Cấp độ -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                        Phân loại bài thi
                    </label>
                    <div class="p-3 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl text-xs font-bold text-[#1c1d1f] flex items-center gap-2">
                        <?php if ($exam['loai_bai_test'] === 'dau_vao'): ?>
                            <span class="text-base">📋</span>
                            <span>Khảo sát Đầu vào (Placement Test môn học)</span>
                        <?php else: ?>
                            <span class="text-base">🎯</span>
                            <span>Bài kiểm tra Tổng kết Cấp độ (Để mở khóa level kế)</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                        Cấp độ đào tạo áp dụng
                    </label>
                    <?php if ($exam['loai_bai_test'] === 'dau_vao'): ?>
                        <div class="p-3 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl text-xs text-[#6a6f73] italic">
                            Áp dụng chung cho toàn bộ tân học viên môn <?= htmlspecialchars($exam['ten_mon_hoc'] ?? '') ?>
                        </div>
                    <?php else: ?>
                        <select name="level_id"
                                class="udemy-input w-full px-4 py-2.5 text-sm font-bold bg-white">
                            <?php foreach ($levels as $lvl): ?>
                                <option value="<?= $lvl['id'] ?>" <?= $exam['cap_do_id'] == $lvl['id'] ? 'selected' : '' ?>>
                                    🎯 <?= htmlspecialchars($lvl['ten_cap_do']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Thời gian & Điểm đạt -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                        Thời gian làm bài (Phút) *
                    </label>
                    <div class="relative">
                        <input type="number" name="duration" min="5" max="180" required
                               value="<?= (int)($exam['thoi_gian_phut'] ?? 15) ?>"
                               class="udemy-input w-full px-4 py-2.5 text-sm font-bold pr-12">
                        <span class="absolute right-3.5 top-2.5 text-xs text-[#6a6f73] font-bold pointer-events-none">phút</span>
                    </div>
                    <p class="text-[11px] text-[#6a6f73] mt-1">Đồng hồ đếm ngược sẽ tự động nộp bài khi hết giờ.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                        Điểm đạt yêu cầu (%) *
                    </label>
                    <div class="relative">
                        <input type="number" step="1" name="passing_score" min="10" max="100" required
                               value="<?= (float)($exam['diem_dat'] ?? 60) ?>"
                               class="udemy-input w-full px-4 py-2.5 text-sm font-bold pr-8">
                        <span class="absolute right-3.5 top-2.5 text-xs text-[#6a6f73] font-bold pointer-events-none">%</span>
                    </div>
                    <p class="text-[11px] text-[#6a6f73] mt-1">Học viên đạt từ ngưỡng % này trở lên sẽ vượt qua bài thi / mở khóa cấp độ.</p>
                </div>
            </div>

            <!-- Submit Button Bar -->
            <div class="pt-4 border-t border-[#d1d7dc] flex items-center justify-end gap-3">
                <a href="index.php?action=teacher_questions"
                   class="udemy-btn-secondary px-5 py-2.5 font-bold text-xs">
                    Hủy bỏ
                </a>
                <button type="submit"
                        class="udemy-btn-purple px-6 py-2.5 font-bold text-xs shadow-xs flex items-center gap-2">
                    <span>✓</span> Lưu thay đổi bài thi
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
