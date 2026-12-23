<?php
$pageTitle = "Ngân hàng đề thi & câu hỏi";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full space-y-6">
    <!-- Header Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-[#1c1d1f] via-[#2d2f31] to-[#1c1d1f] text-white p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded bg-[#eceb98] text-[#3d3c0a] text-[10px] font-bold uppercase tracking-wider">
                    Ngân hàng đề thi
                </span>
                <span class="text-xs text-slate-300"><?= htmlspecialchars($teacher['ten_ngon_ngu'] ?? '') ?></span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight flex items-center gap-2">
                <span>✍️</span> Ngân hàng đề thi & câu hỏi
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">
                Quản lý câu hỏi 4 kỹ năng • Dành cho Khảo sát đầu vào & Thi tổng kết cấp độ (Lên level)
            </p>
        </div>

        <a href="index.php?action=add_question"
           class="udemy-btn-purple px-5 py-2.5 text-xs sm:text-sm font-bold shadow-xs flex items-center gap-2 shrink-0">
            <span>+</span> Tạo câu hỏi mới ➔
        </a>
    </div>

    <!-- Live Pending Question Draft Banner (if any) -->
    <div id="question-draft-banner" class="hidden p-4 rounded-xl bg-amber-50 border border-amber-300 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-2xs transition-all">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-xl shrink-0">
                ✍️
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-amber-200 text-amber-900">Bản nháp câu hỏi đang soạn dở</span>
                    <span class="text-xs text-amber-800">Lưu lúc: <strong id="draft-q-banner-time">--:--</strong></span>
                </div>
                <p class="text-sm font-bold text-[#1c1d1f] mt-0.5">
                    Nội dung: <span id="draft-q-banner-content" class="text-[#5624d0]">...</span>
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
            <button type="button" onclick="discardQuestionDraft()" class="px-3.5 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100 rounded-md transition">
                Xóa nháp
            </button>
            <a href="index.php?action=add_question" class="udemy-btn-purple px-4 py-2 text-xs font-bold flex items-center gap-1.5 shadow-xs">
                Tiếp tục soạn câu hỏi ➔
            </a>
        </div>
    </div>

    <!-- Danh sách Đề thi -->
    <div class="space-y-4">
        <?php foreach ($exams as $ex): ?>
            <?php 
            $examModel = new Exam();
            $questions = $examModel->getQuestionsByExam($ex['id']);
            $qCount = count($questions);
            $skillCounts = ['nghe' => 0, 'noi' => 0, 'doc' => 0, 'viet' => 0];
            foreach ($questions as $qItem) {
                if (isset($skillCounts[$qItem['ky_nang']])) {
                    $skillCounts[$qItem['ky_nang']]++;
                }
            }
            $targetLevelParam = $ex['loai_bai_test'] === 'dau_vao' ? 'dau_vao' : ($ex['cap_do_id'] ?? 1);
            ?>
            <div class="udemy-card p-5 sm:p-6">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                    <!-- Thông tin đề thi -->
                    <div class="space-y-2 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xl">
                                <?= $ex['loai_bai_test'] === 'dau_vao' ? '📋' : '🎯' ?>
                            </span>
                            <h2 class="text-base sm:text-lg font-extrabold text-[#1c1d1f]">
                                <?= htmlspecialchars($ex['tieu_de']) ?>
                            </h2>

                            <?php if ($ex['loai_bai_test'] === 'dau_vao'): ?>
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-[#eceb98] text-[#3d3c0a]">
                                    Khảo sát Đầu vào (Placement Test)
                                </span>
                            <?php else: ?>
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-[#f3e8ff] text-[#5624d0]">
                                    Thi Tổng kết Cấp độ (Lên level)
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Thông số kỹ thuật của đề thi -->
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-[#6a6f73]">
                            <span>⏱️ Thời gian: <strong class="text-[#1c1d1f]"><?= $ex['thoi_gian_phut'] ?> phút</strong></span>
                            <span>🎯 Điểm đạt: <strong class="text-[#1c1d1f]"><?= $ex['diem_dat'] ?>%</strong></span>
                            <span>📝 Số câu: <strong class="text-[#5624d0]"><?= $qCount ?> câu</strong></span>
                            <span class="hidden sm:inline text-[#d1d7dc]">|</span>
                            <span class="text-[#1c1d1f] font-medium">
                                Phân bố: 
                                <span class="text-sky-700 font-bold">🎧 <?= $skillCounts['nghe'] ?> Nghe</span> • 
                                <span class="text-amber-700 font-bold">🗣️ <?= $skillCounts['noi'] ?> Nói</span> • 
                                <span class="text-emerald-700 font-bold">📖 <?= $skillCounts['doc'] ?> Đọc</span> • 
                                <span class="text-[#5624d0] font-bold">✍️ <?= $skillCounts['viet'] ?> Viết</span>
                            </span>
                        </div>
                    </div>

                    <!-- Bộ nút tác vụ: Xem bài thi, Sửa bài thi, Làm thử đề -->
                    <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto justify-end shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-[#d1d7dc]">
                        <a href="index.php?action=view_exam&id=<?= $ex['id'] ?>"
                           class="udemy-btn-purple px-4 py-2 text-xs font-bold flex items-center gap-1.5 whitespace-nowrap">
                            <span>👁️</span> Xem bài thi
                        </a>

                        <a href="index.php?action=edit_exam&id=<?= $ex['id'] ?>"
                           class="px-4 py-2 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-xs rounded-md transition flex items-center gap-1.5 whitespace-nowrap">
                            <span>✏️</span> Sửa bài thi
                        </a>

                        <a href="index.php?action=placement_test&exam_id=<?= $ex['id'] ?>" target="_blank"
                           class="udemy-btn-secondary px-4 py-2 text-xs font-bold flex items-center gap-1.5 whitespace-nowrap"
                           title="Làm thử bài thi như học viên trong tab mới">
                            <span>🎯</span> Làm thử đề ↗
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const DRAFT_QUESTION_KEY = 'elearning_question_draft_v1';
    const saved = localStorage.getItem(DRAFT_QUESTION_KEY);
    if (saved) {
        try {
            const data = JSON.parse(saved);
            if (data && (data.content || data.sample_speech || data.mc_0 || data.trans_ans)) {
                const banner = document.getElementById('question-draft-banner');
                const contentEl = document.getElementById('draft-q-banner-content');
                const timeEl = document.getElementById('draft-q-banner-time');
                if (banner && contentEl) {
                    contentEl.innerText = data.content || data.sample_speech || data.trans_ans || '(Chưa nhập nội dung câu hỏi)';
                    if (timeEl) timeEl.innerText = data.saved_at || 'trước đó';
                    banner.classList.remove('hidden');
                }
            }
        } catch(e) {}
    }
});

function discardQuestionDraft() {
    if (confirm("Bạn có chắc chắn muốn xóa bản nháp câu hỏi này?")) {
        localStorage.removeItem('elearning_question_draft_v1');
        const banner = document.getElementById('question-draft-banner');
        if (banner) banner.remove();
    }
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
