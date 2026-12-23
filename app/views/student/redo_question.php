<?php
$pageTitle = "Ôn tập & luyện lại câu hỏi";
require_once dirname(__DIR__) . '/layouts/header.php';

$langCode = 'en-US';
$subjectCode = $question['ma_mon_hoc'] ?? ($question['ma_ngon_ngu'] ?? '');
if (!empty($subjectCode)) {
    switch ($subjectCode) {
        case 'ZH': $langCode = 'zh-CN'; break;
        case 'KO': $langCode = 'ko-KR'; break;
        case 'JA': $langCode = 'ja-JP'; break;
        default: $langCode = 'en-US'; break;
    }
}
?>

<div class="w-full max-w-4xl mx-auto space-y-5">
    <!-- Top Back button -->
    <div class="flex items-center justify-between">
        <a href="index.php?action=personal_analytics" class="udemy-back-btn group">
            <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
            <span>Quay lại báo cáo năng lực</span>
        </a>
        <span class="px-2.5 py-1 rounded bg-[#eceb98] text-[#3d3c0a] text-xs font-bold">Ôn tập điểm yếu</span>
    </div>

    <div class="udemy-card-static p-6 sm:p-8">
        <div class="flex items-center justify-between pb-4 mb-6 border-b border-[#d1d7dc]">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-[#1c1d1f] text-white flex items-center justify-center font-bold text-lg">↺</span>
                <div>
                    <h1 class="text-lg font-extrabold text-[#1c1d1f]">Luyện lại câu sai</h1>
                    <span class="text-xs text-[#6a6f73]">Kỹ năng: <strong class="text-[#5624d0]"><?= ucfirst($question['ky_nang']) ?></strong> • <?= htmlspecialchars($question['tieu_de_test']) ?></span>
                </div>
            </div>
            <a href="index.php?action=personal_analytics" class="text-xs font-bold text-[#6a6f73] hover:text-[#1c1d1f] transition">
                ✕ Đóng
            </a>
        </div>

        <form action="index.php?action=redo_question_post" method="POST" class="space-y-6">
            <input type="hidden" name="question_id" value="<?= $question['id'] ?>">

            <div>
                <h3 class="text-base font-bold text-[#1c1d1f] mb-3">
                    <?= nl2br(htmlspecialchars($question['noi_dung_cau_hoi'])) ?>
                </h3>

                <!-- KHU VỰC PHÁT ÂM THANH CHO KỸ NĂNG NGHE -->
                <?php if ($question['ky_nang'] === 'nghe'): ?>
                    <div class="mb-4 p-4 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#5624d0] text-white flex items-center justify-center text-xl shrink-0">
                                    🎧
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-[#5624d0] uppercase tracking-wider flex items-center gap-1.5">
                                        <span>Bài nghe âm thanh</span>
                                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    </p>
                                    <p class="text-xs text-[#6a6f73] mt-0.5">Bấm nút loa để nghe câu hỏi bản xứ</p>
                                </div>
                            </div>

                            <?php if (!empty($question['file_audio_cau_hoi'])): ?>
                                <audio controls class="w-full sm:w-64 h-9">
                                    <source src="public/uploads/audio/<?= htmlspecialchars($question['file_audio_cau_hoi']) ?>" type="audio/mpeg">
                                    Trình duyệt không hỗ trợ audio.
                                </audio>
                            <?php elseif (!empty($question['van_ban_mau_phat_am'])): ?>
                                <button type="button" 
                                        onclick="speechChecker.playNativeAudio('<?= addslashes($question['van_ban_mau_phat_am']) ?>', '<?= $langCode ?>')"
                                        class="udemy-btn-purple px-5 py-2.5 text-sm font-bold flex items-center justify-center gap-2 shadow-xs shrink-0">
                                    <span class="text-base">🔊</span>
                                    <span>Bấm để Nghe đoạn âm thanh</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php elseif (!empty($question['file_audio_cau_hoi'])): ?>
                    <div class="mb-4 p-3 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl flex items-center gap-3">
                        <span>🎧</span>
                        <audio controls class="w-full h-8">
                            <source src="public/uploads/audio/<?= htmlspecialchars($question['file_audio_cau_hoi']) ?>" type="audio/mpeg">
                            Trình duyệt không hỗ trợ audio.
                        </audio>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TYPE 1: TRẮC NGHIỆM -->
            <?php if ($question['loai_cau_hoi'] === 'trac_nghiem'): ?>
                <div class="space-y-2.5">
                    <?php foreach ($question['dap_an'] as $da): ?>
                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-[#d1d7dc] hover:border-[#1c1d1f] hover:bg-[#f7f9fa] cursor-pointer transition has-[:checked]:border-[#5624d0] has-[:checked]:bg-[#f3e8ff]/40">
                            <input type="radio" name="answer" value="<?= $da['id'] ?>" required class="accent-[#5624d0]">
                            <span class="text-sm font-semibold text-[#1c1d1f]"><?= htmlspecialchars($da['noi_dung_dap_an']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

            <!-- TYPE 2: THU ÂM (NÓI) -->
            <?php elseif ($question['loai_cau_hoi'] === 'thu_am'): ?>
                <div class="p-5 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                    <input type="hidden" name="answer" id="input-ans-<?= $question['id'] ?>" required>

                    <div class="mb-3">
                        <span class="text-xs font-bold text-[#6a6f73] uppercase block mb-1">Mẫu phát âm:</span>
                        <div class="p-3.5 bg-white rounded-xl border border-[#d1d7dc] text-base font-extrabold text-[#5624d0] flex items-center justify-between">
                            <span>"<?= htmlspecialchars($question['van_ban_mau_phat_am']) ?>"</span>
                            <button type="button" onclick="speechChecker.playNativeAudio('<?= addslashes($question['van_ban_mau_phat_am']) ?>', '<?= $langCode ?>')"
                                    class="udemy-btn-secondary px-3 py-1.5 text-xs font-bold">
                                🔊 Nghe mẫu
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 mt-4">
                        <button type="button" id="btn-mic-<?= $question['id'] ?>"
                                onclick="speechChecker.startListening(<?= $question['id'] ?>, '<?= addslashes($question['van_ban_mau_phat_am']) ?>', '<?= $langCode ?>')"
                                class="udemy-btn-purple px-5 py-3 font-bold text-sm flex items-center gap-2 shadow-xs">
                            <span>🎙️</span> Bấm để Thu Âm Nói
                        </button>
                        <span id="speech-status-<?= $question['id'] ?>" class="text-xs text-[#6a6f73] italic">Đọc to câu trên vào micro</span>
                    </div>

                    <div class="mt-3 p-3 bg-white rounded-xl border border-[#d1d7dc] min-h-[44px]">
                        <span class="text-xs text-[#6a6f73] font-bold">Bạn đã nói:</span>
                        <span id="speech-transcript-<?= $question['id'] ?>" class="text-sm font-bold text-[#1c1d1f] ml-2">...</span>
                    </div>
                    <div id="speech-feedback-<?= $question['id'] ?>"></div>
                </div>

            <!-- TYPE 3: SẮP XẾP TỪ (VIẾT) -->
            <?php elseif ($question['loai_cau_hoi'] === 'sap_xep'): ?>
                <div class="p-5 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                    <input type="hidden" name="answer" id="input-ans-<?= $question['id'] ?>" required>

                    <div class="mb-3">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-bold text-[#6a6f73] uppercase">Câu của bạn:</span>
                            <button type="button" onclick="wordReorder.reset(<?= $question['id'] ?>)" class="text-xs font-bold text-rose-600 hover:underline">
                                Làm lại ↺
                            </button>
                        </div>
                        <div id="word-answer-container-<?= $question['id'] ?>" 
                             class="p-4 bg-white rounded-xl border border-[#d1d7dc] min-h-[54px] flex flex-wrap items-center gap-2">
                            <span class="text-[#6a6f73] text-xs italic">Bấm chọn các từ bên dưới...</span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-[#6a6f73] uppercase block mb-2">Kho từ:</span>
                        <div class="flex flex-wrap gap-2">
                            <?php 
                            $words = $question['dap_an'];
                            shuffle($words);
                            foreach ($words as $w):
                            ?>
                                <button type="button" onclick="wordReorder.addWord(<?= $question['id'] ?>, '<?= addslashes($w['noi_dung_dap_an']) ?>', this)"
                                        class="word-chip">
                                    <?= htmlspecialchars($w['noi_dung_dap_an']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

            <!-- TYPE 4: DỊCH CÂU (VIẾT) -->
            <?php elseif ($question['loai_cau_hoi'] === 'dich_cau'): ?>
                <div class="p-5 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc] space-y-3">
                    <div class="p-3.5 bg-white rounded-xl border border-[#d1d7dc] text-sm font-bold text-[#1c1d1f]">
                        🇻🇳 <?= htmlspecialchars($question['cau_tieng_viet']) ?>
                    </div>
                    <input type="text" name="answer" placeholder="Nhập bản dịch chuẩn vào đây..." required
                           class="udemy-input w-full px-4 py-3 text-sm font-semibold bg-white">
                </div>
            <?php endif; ?>

            <div class="pt-4 border-t border-[#d1d7dc] flex items-center justify-between">
                <a href="index.php?action=personal_analytics" class="text-xs font-bold text-[#6a6f73] hover:text-[#1c1d1f] hover:underline">
                    ← Quay lại báo cáo
                </a>
                <button type="submit" class="udemy-btn-purple px-6 py-3 text-sm font-bold shadow-xs">
                    Kiểm Tra Câu Trả Lời ➔
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
