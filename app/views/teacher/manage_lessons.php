<?php
$pageTitle = "Quản lý bài học 4 kỹ năng";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full space-y-6">
    <!-- Header Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-[#1c1d1f] via-[#2d2f31] to-[#1c1d1f] text-white p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded bg-[#eceb98] text-[#3d3c0a] text-[10px] font-bold uppercase tracking-wider">
                    Giáo án giảng viên
                </span>
                <span class="text-xs text-slate-300"><?= htmlspecialchars($teacher['ten_ngon_ngu'] ?? 'Ngoại ngữ') ?></span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight flex items-center gap-2">
                <span>📚</span> Soạn bài học 4 kỹ năng
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">
                Phụ trách môn: <strong class="text-[#e4d3ff]"><?= htmlspecialchars($teacher['ten_ngon_ngu'] ?? 'Ngoại ngữ') ?></strong> • Giảng viên: <?= htmlspecialchars($currentUser['ho_ten']) ?>
            </p>
        </div>

        <a href="index.php?action=add_lesson"
           class="udemy-btn-purple px-5 py-2.5 text-xs sm:text-sm font-bold shadow-xs flex items-center gap-2 shrink-0">
            <span>+</span> Soạn bài học mới ➔
        </a>
    </div>

    <!-- Live Pending Draft Banner (if any) -->
    <div id="lesson-draft-banner" class="hidden p-4 rounded-xl bg-amber-50 border border-amber-300 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-2xs transition-all">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-xl shrink-0">
                📝
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-amber-200 text-amber-900">Bản nháp đang soạn dở</span>
                    <span class="text-xs text-amber-800">Lưu lúc: <strong id="draft-banner-time">--:--</strong></span>
                </div>
                <p class="text-sm font-bold text-[#1c1d1f] mt-0.5">
                    Bài học: <span id="draft-banner-title" class="text-[#5624d0]">...</span>
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
            <button type="button" onclick="discardLessonDraft()" class="px-3.5 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100 rounded-md transition">
                Xóa nháp
            </button>
            <a href="index.php?action=add_lesson" class="udemy-btn-purple px-4 py-2 text-xs font-bold flex items-center gap-1.5 shadow-xs">
                Tiếp tục soạn thảo ➔
            </a>
        </div>
    </div>

    <!-- Roadmap & Lessons List -->
    <div class="space-y-6">
        <?php foreach ($roadmaps as $rm): ?>
            <div class="udemy-card-static p-6">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#d1d7dc]">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-[#1c1d1f]">
                            <?= htmlspecialchars($rm['ten_lo_trinh']) ?>
                        </h2>
                        <span class="text-xs text-[#6a6f73] font-medium">Cấp độ: <strong class="text-[#5624d0]"><?= htmlspecialchars($rm['ten_cap_do'] ?? '') ?></strong></span>
                    </div>
                </div>

                <?php 
                $lessonModel = new Lesson();
                $lessons = $lessonModel->getLessonsByRoadmap($rm['id']);
                ?>

                <?php if (empty($lessons)): ?>
                    <p class="text-xs text-[#6a6f73] italic py-3">Chưa có bài học nào trong lộ trình này.</p>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                        <?php foreach ($lessons as $l): ?>
                            <div class="p-4 rounded-xl border border-[#d1d7dc] bg-[#f7f9fa] hover:bg-white hover:border-[#1c1d1f] transition flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <?php if ($l['ky_nang'] === 'chu_de' || $l['ky_nang'] === 'tong_hop'): ?>
                                            <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase bg-[#f3e8ff] text-[#5624d0]">
                                                🌟 4 Kỹ năng
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase
                                                <?= $l['ky_nang'] === 'nghe' ? 'badge-skill-nghe' : ($l['ky_nang'] === 'noi' ? 'badge-skill-noi' : ($l['ky_nang'] === 'doc' ? 'badge-skill-doc' : 'badge-skill-viet')) ?>">
                                                <?= ucfirst($l['ky_nang']) ?>
                                            </span>
                                        <?php endif; ?>
                                        <span class="text-xs text-[#6a6f73] font-semibold">Bài <?= $l['thu_tu'] ?></span>
                                    </div>
                                    <h4 class="text-xs sm:text-sm font-extrabold text-[#1c1d1f] line-clamp-2 mb-2">
                                        <?= htmlspecialchars($l['ten_bai_hoc']) ?>
                                    </h4>
                                    <?php 
                                    $vCount = count($lessonModel->getVocabulariesByLessonId($l['id']));
                                    if ($vCount > 0): 
                                    ?>
                                        <span class="inline-block text-[11px] font-bold text-[#1c1d1f] bg-[#e4e8eb] px-2 py-0.5 rounded mb-2">
                                            📖 <?= $vCount ?> từ vựng nòng cốt
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="pt-2.5 border-t border-[#d1d7dc] flex items-center justify-between text-xs gap-1">
                                    <a href="index.php?action=lesson_view&id=<?= $l['id'] ?>" class="text-[#5624d0] hover:text-[#401b9c] font-bold inline-flex items-center gap-1 hover:underline">
                                        <span>👁️</span> Xem
                                    </a>
                                    <div class="flex items-center gap-1.5">
                                        <a href="index.php?action=edit_lesson&id=<?= $l['id'] ?>" class="px-2.5 py-1 rounded-md bg-white hover:bg-[#f3e8ff] text-[#1c1d1f] hover:text-[#5624d0] font-bold border border-[#d1d7dc] transition inline-flex items-center gap-1">
                                            <span>✏️</span> Sửa
                                        </a>
                                        <a href="index.php?action=delete_lesson&id=<?= $l['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa bài học này? Mọi dữ liệu từ vựng của bài sẽ bị xóa.')" class="px-2 py-1 rounded-md text-rose-600 hover:bg-rose-50 hover:text-rose-800 font-bold transition">
                                            Xóa
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const DRAFT_KEY = 'elearning_lesson_draft_v1';
    const saved = localStorage.getItem(DRAFT_KEY);
    if (saved) {
        try {
            const data = JSON.parse(saved);
            if (data && (data.title || data.content)) {
                const banner = document.getElementById('lesson-draft-banner');
                const titleEl = document.getElementById('draft-banner-title');
                const timeEl = document.getElementById('draft-banner-time');
                if (banner && titleEl) {
                    titleEl.innerText = data.title || '(Chưa đặt tiêu đề bài học)';
                    if (timeEl) timeEl.innerText = data.saved_at || 'trước đó';
                    banner.classList.remove('hidden');
                }
            }
        } catch(e) {}
    }
});

function discardLessonDraft() {
    if (confirm("Bạn có chắc chắn muốn xóa bản nháp bài học này?")) {
        localStorage.removeItem('elearning_lesson_draft_v1');
        const banner = document.getElementById('lesson-draft-banner');
        if (banner) banner.remove();
    }
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
