<?php
$pageTitle = "Chỉnh sửa câu hỏi #" . $question['id'];
require_once dirname(__DIR__) . '/layouts/header.php';

// Xác định mã ngôn ngữ speech synthesis cho đề thi
$examLangCode = 'en-US';
$subjectCode = $question['ma_mon_hoc'] ?? ($exam['ma_mon_hoc'] ?? '');
if (!empty($subjectCode)) {
    switch (strtoupper($subjectCode)) {
        case 'ZH': $examLangCode = 'zh-CN'; break;
        case 'KO': $examLangCode = 'ko-KR'; break;
        case 'JA': $examLangCode = 'ja-JP'; break;
        default: $examLangCode = 'en-US'; break;
    }
}

// Chuẩn bị dữ liệu đáp án theo từng loại
$qAnswers = $question['dap_an'] ?? [];
$correctIdx = 0;
foreach ($qAnswers as $idx => $ans) {
    if ($ans['la_dap_an_dung'] == 1) {
        $correctIdx = $idx;
        break;
    }
}
?>

<div class="w-full max-w-4xl mx-auto space-y-5">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="index.php?action=view_exam&id=<?= $question['bai_kiem_tra_id'] ?>" class="udemy-back-btn group">
            <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
            <span>Quay lại bài thi: <?= htmlspecialchars($exam['tieu_de'] ?? 'Đề thi') ?></span>
        </a>

        <span class="px-3 py-1 bg-[#f3e8ff] text-[#5624d0] font-bold rounded text-xs">
            <?= htmlspecialchars($teacher['ten_ngon_ngu'] ?? 'Bộ môn') ?>
        </span>
    </div>

    <!-- Edit Form Card -->
    <div class="udemy-card-static p-6 sm:p-8">
        <div class="pb-4 mb-6 border-b border-[#d1d7dc] flex items-center justify-between">
            <div>
                <h1 class="text-xl font-extrabold text-[#1c1d1f] flex items-center gap-2">
                    <span>✏️</span> Chỉnh sửa câu hỏi bài thi
                </h1>
                <p class="text-xs text-[#6a6f73] mt-0.5">
                    Thuộc đề: <strong class="text-[#1c1d1f]"><?= htmlspecialchars($exam['tieu_de'] ?? '') ?></strong>
                </p>
            </div>
            <span class="px-3 py-1 rounded text-xs font-bold uppercase
                <?= $question['ky_nang'] === 'nghe' ? 'badge-skill-nghe' : ($question['ky_nang'] === 'noi' ? 'badge-skill-noi' : ($question['ky_nang'] === 'doc' ? 'badge-skill-doc' : 'badge-skill-viet')) ?>">
                <?= ucfirst($question['ky_nang']) ?>
            </span>
        </div>

        <form action="index.php?action=edit_question_post" method="POST" class="space-y-5">
            <input type="hidden" name="id" value="<?= $question['id'] ?>">
            <input type="hidden" name="exam_id" value="<?= $question['bai_kiem_tra_id'] ?>">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Kỹ năng kiểm tra *</label>
                    <select name="skill" id="field-skill" onchange="syncFieldVisibility()" required 
                            class="udemy-input w-full px-4 py-2.5 text-sm font-bold bg-white">
                        <option value="nghe" <?= $question['ky_nang'] === 'nghe' ? 'selected' : '' ?>>🎧 Nghe (Listening)</option>
                        <option value="noi" <?= $question['ky_nang'] === 'noi' ? 'selected' : '' ?>>🗣️ Nói (Speaking)</option>
                        <option value="doc" <?= $question['ky_nang'] === 'doc' ? 'selected' : '' ?>>📖 Đọc (Reading)</option>
                        <option value="viet" <?= $question['ky_nang'] === 'viet' ? 'selected' : '' ?>>✍️ Viết (Writing)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Dạng câu hỏi tương tác *</label>
                    <select name="question_type" id="field-qtype" onchange="syncFieldVisibility()" required 
                            class="udemy-input w-full px-4 py-2.5 text-sm font-bold bg-[#f3e8ff]/40">
                        <option value="trac_nghiem" <?= $question['loai_cau_hoi'] === 'trac_nghiem' ? 'selected' : '' ?>>1. Trắc nghiệm 4 lựa chọn</option>
                        <option value="thu_am" <?= $question['loai_cau_hoi'] === 'thu_am' ? 'selected' : '' ?>>2. Thu âm phát âm qua Micro (Kỹ năng Nói)</option>
                        <option value="sap_xep" <?= $question['loai_cau_hoi'] === 'sap_xep' ? 'selected' : '' ?>>3. Sắp xếp trật tự từ (Kỹ năng Viết)</option>
                        <option value="dich_cau" <?= $question['loai_cau_hoi'] === 'dich_cau' ? 'selected' : '' ?>>4. Dịch câu tiếng Việt (Kỹ năng Viết)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Điểm số câu này</label>
                    <input type="number" step="0.5" name="score" id="field-score" value="<?= (float)($question['diem'] ?? 2.0) ?>" min="0.5" max="10" required
                           class="udemy-input w-full px-4 py-2.5 text-sm font-bold bg-white">
                </div>
            </div>

            <!-- Nội dung câu hỏi -->
            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Yêu cầu / nội dung câu hỏi *</label>
                <textarea name="content" id="field-content" rows="3" required
                          placeholder="Ví dụ: Lắng nghe đoạn hội thoại và chọn đáp án chính xác nhất..."
                          class="udemy-input w-full p-4 text-sm leading-relaxed"><?= htmlspecialchars($question['noi_dung_cau_hoi']) ?></textarea>
            </div>

            <!-- Dynamic 1: Dạng ÂM THANH NGHE & THU ÂM NÓI -->
            <div id="field-speech" class="<?= ($question['ky_nang'] === 'nghe' || $question['loai_cau_hoi'] === 'thu_am') ? '' : 'hidden' ?> p-5 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl space-y-3">
                <div>
                    <label id="label-speech-title" class="block text-xs font-bold text-[#5624d0] uppercase mb-1.5">
                        <?= $question['ky_nang'] === 'nghe' ? '🎧 Đoạn âm thanh tiếng nước ngoài phát qua Loa (ẩn khỏi đề thi của học sinh):' : '🗣️ Mẫu câu tiếng nước ngoài học viên cần phát âm vào micro:' ?>
                    </label>
                    <div class="flex items-center gap-2">
                        <input type="text" name="sample_speech" id="field-sample-speech" 
                               value="<?= htmlspecialchars($question['van_ban_mau_phat_am'] ?? '') ?>"
                               placeholder="Ví dụ: How are you doing today, Mark?"
                               class="udemy-input flex-1 px-4 py-2.5 text-sm font-bold bg-white">
                        <button type="button" onclick="speakSampleSpeech()" class="udemy-btn-secondary px-3.5 py-2.5 text-xs font-bold shrink-0 flex items-center gap-1">
                            🔊 Nghe thử
                        </button>
                    </div>
                </div>
                <p id="label-speech-desc" class="text-xs text-[#6a6f73]">
                    <?= $question['ky_nang'] === 'nghe' ? '💡 Đoạn văn bản này sẽ được hệ thống phát âm qua Loa cho học viên nghe khi làm bài. Học viên sẽ KHÔNG nhìn thấy văn bản này trên màn hình làm bài, giúp đảm bảo đúng tính chất kiểm tra Kỹ năng Nghe.' : '💡 Học viên khi làm bài sẽ bấm micro để đọc to câu này. Hệ thống sẽ phân tích độ tương đồng âm tiết (Levenshtein Distance) để chấm điểm chính xác.' ?>
                </p>
            </div>

            <!-- Dynamic 2: Dạng DỊCH CÂU -->
            <div id="field-translation" class="<?= $question['loai_cau_hoi'] === 'dich_cau' ? '' : 'hidden' ?> p-5 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl space-y-3">
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] uppercase mb-1">
                        🇻🇳 Câu tiếng Việt gợi ý cần dịch:
                    </label>
                    <input type="text" name="vietnamese_sentence" id="field-vn-sentence"
                           value="<?= htmlspecialchars($question['cau_tieng_viet'] ?? '') ?>"
                           placeholder="Ví dụ: Hôm nay tôi rất vui được gặp bạn."
                           class="udemy-input w-full px-4 py-2.5 text-sm font-medium bg-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-emerald-700 uppercase mb-1">
                        ✓ Bản dịch chuẩn ngoại ngữ (Đáp án đúng):
                    </label>
                    <input type="text" name="answers[0][content]" id="field-trans-ans"
                           value="<?= htmlspecialchars($qAnswers[0]['noi_dung_dap_an'] ?? '') ?>"
                           placeholder="Ví dụ: I am very happy to meet you today."
                           class="udemy-input w-full px-4 py-2.5 text-sm font-bold bg-white">
                </div>
            </div>

            <!-- Dynamic 3: Dạng TRẮC NGHIỆM -->
            <div id="field-multiple-choice" class="<?= $question['loai_cau_hoi'] === 'trac_nghiem' ? '' : 'hidden' ?> space-y-3">
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1">
                    4 lựa chọn đáp án (Tích chọn nút tròn ở đáp án đúng):
                </label>
                <div class="space-y-2.5">
                    <?php for ($i = 0; $i < 4; $i++): ?>
                        <?php 
                        $ansItem = $qAnswers[$i] ?? null;
                        $isAnsCorrect = $ansItem ? ($ansItem['la_dap_an_dung'] == 1) : ($i === 0);
                        ?>
                        <div class="flex items-center gap-3 p-2 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                            <input type="radio" name="correct_index" value="<?= $i ?>" <?= $isAnsCorrect ? 'checked' : '' ?>
                                   title="Tích chọn đáp án đúng" class="accent-[#5624d0] w-4 h-4 ml-2">
                            <input type="text" name="answers[<?= $i ?>][content]"
                                   value="<?= htmlspecialchars($ansItem['noi_dung_dap_an'] ?? '') ?>"
                                   placeholder="Đáp án <?= chr(65 + $i) ?>"
                                   class="udemy-input flex-1 px-3 py-2 text-sm bg-white font-medium">
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Dynamic 4: Dạng SẮP XẾP TỪ -->
            <div id="field-reorder" class="<?= $question['loai_cau_hoi'] === 'sap_xep' ? '' : 'hidden' ?> p-5 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl space-y-3">
                <label class="block text-xs font-bold text-[#5624d0] uppercase mb-1">
                    🧩 Nhập các khối từ theo đúng thứ tự câu hoàn chỉnh:
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <?php for ($i = 0; $i < 6; $i++): ?>
                        <?php $wordItem = $qAnswers[$i] ?? null; ?>
                        <input type="text" name="answers[<?= $i ?>][content]"
                               value="<?= htmlspecialchars($wordItem['noi_dung_dap_an'] ?? '') ?>"
                               placeholder="Từ <?= $i + 1 ?>"
                               class="udemy-input px-3 py-2 text-sm bg-white font-bold">
                    <?php endfor; ?>
                </div>
                <p class="text-xs text-[#6a6f73]">
                    Hệ thống sẽ tự động xáo trộn các khối từ này thành ngân hàng từ ngẫu nhiên để học viên tương tác bấm ghép câu khi làm bài.
                </p>
            </div>

            <!-- Submit Button Bar -->
            <div class="pt-4 border-t border-[#d1d7dc] flex items-center justify-end gap-3">
                <a href="index.php?action=view_exam&id=<?= $question['bai_kiem_tra_id'] ?>"
                   class="udemy-btn-secondary px-5 py-2.5 font-bold text-xs">
                    Hủy bỏ
                </a>
                <button type="submit"
                        class="udemy-btn-purple px-6 py-2.5 font-bold text-xs shadow-xs flex items-center gap-2">
                    <span>✓</span> Cập nhật câu hỏi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const examSpeechLang = "<?= $examLangCode ?>";

function speakSampleSpeech() {
    const text = document.getElementById('field-sample-speech').value.trim();
    if (!text) {
        alert("Vui lòng nhập câu mẫu trước khi nghe thử.");
        return;
    }
    if (!window.speechSynthesis) {
        alert("Trình duyệt không hỗ trợ Text-to-Speech.");
        return;
    }
    window.speechSynthesis.cancel();
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = examSpeechLang;
    utterance.rate = 0.85;

    const voices = window.speechSynthesis.getVoices();
    if (voices && voices.length > 0) {
        const langPrefix = examSpeechLang.split('-')[0].toLowerCase();
        const matchedVoice = voices.find(v => v.lang.toLowerCase().replace('_', '-').startsWith(examSpeechLang.toLowerCase())) ||
                             voices.find(v => v.lang.toLowerCase().startsWith(langPrefix));
        if (matchedVoice) {
            utterance.voice = matchedVoice;
        }
    }

    window.speechSynthesis.speak(utterance);
}

function syncFieldVisibility() {
    const skill = document.getElementById('field-skill')?.value || 'nghe';
    const qType = document.getElementById('field-qtype')?.value || 'trac_nghiem';

    const fSpeech = document.getElementById('field-speech');
    const speechTitle = document.getElementById('label-speech-title');
    const speechDesc = document.getElementById('label-speech-desc');
    const speechInput = document.getElementById('field-sample-speech');

    const fTrans = document.getElementById('field-translation');
    const fMC = document.getElementById('field-multiple-choice');
    const fReorder = document.getElementById('field-reorder');

    fSpeech.classList.add('hidden');
    fTrans.classList.add('hidden');
    fMC.classList.add('hidden');
    fReorder.classList.add('hidden');

    if (skill === 'nghe') {
        fSpeech.classList.remove('hidden');
        if (speechTitle) speechTitle.innerHTML = '🎧 Đoạn âm thanh tiếng nước ngoài phát qua Loa (ẩn khỏi đề thi của học sinh):';
        if (speechDesc) speechDesc.innerHTML = '💡 Đoạn văn bản này sẽ được hệ thống phát âm qua Loa cho học viên nghe khi làm bài. Học viên sẽ KHÔNG nhìn thấy văn bản này trên màn hình làm bài, giúp đảm bảo đúng tính chất kiểm tra Kỹ năng Nghe.';
        if (speechInput) speechInput.placeholder = 'Ví dụ: How are you doing today, Mark?';
    } else if (qType === 'thu_am') {
        fSpeech.classList.remove('hidden');
        if (speechTitle) speechTitle.innerHTML = '🗣️ Mẫu câu tiếng nước ngoài học viên cần phát âm vào micro:';
        if (speechDesc) speechDesc.innerHTML = '💡 Học viên khi làm bài sẽ bấm micro để đọc to câu này. Hệ thống sẽ phân tích độ tương đồng âm tiết (Levenshtein Distance) để chấm điểm chính xác.';
        if (speechInput) speechInput.placeholder = 'Ví dụ: Hello, my name is David and I am an English teacher.';
    }

    if (qType === 'dich_cau') {
        fTrans.classList.remove('hidden');
    } else if (qType === 'sap_xep') {
        fReorder.classList.remove('hidden');
    } else if (qType === 'trac_nghiem') {
        fMC.classList.remove('hidden');
    }
}

function toggleQTypeFields(type) {
    syncFieldVisibility();
}

document.addEventListener("DOMContentLoaded", function() {
    syncFieldVisibility();
});
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
