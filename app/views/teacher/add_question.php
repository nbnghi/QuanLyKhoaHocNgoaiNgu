<?php
$pageTitle = "Tạo câu hỏi mới";
require_once dirname(__DIR__) . '/layouts/header.php';

$langMap = [
    'EN' => 'en-US',
    'ZH' => 'zh-CN',
    'KO' => 'ko-KR',
    'JA' => 'ja-JP',
];
$subjectCode = strtoupper($teacher['ma_mon_hoc'] ?? ($teacher['ma_ngon_ngu'] ?? 'EN'));
$examLangCode = $langMap[$subjectCode] ?? 'en-US';
?>

<div class="w-full max-w-5xl mx-auto space-y-5">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="index.php?action=teacher_questions" class="udemy-back-btn group">
            <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
            <span>Quay lại ngân hàng đề thi</span>
        </a>

        <!-- Live Auto-Draft Status Bar -->
        <div id="draft-status-bar" class="flex items-center gap-2 px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 rounded-full text-xs font-bold text-emerald-800 transition-all">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="draft-status-text">Đang lưu nháp</span>
            <button type="button" onclick="clearQuestionDraft()" title="Xóa dữ liệu nháp đang lưu" class="text-rose-600 hover:text-rose-800 ml-2 font-bold text-xs">
                ✕ Xóa nháp
            </button>
        </div>
    </div>

    <div class="udemy-card-static p-6 sm:p-8">
        <div class="pb-4 mb-6 border-b border-[#d1d7dc] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-extrabold text-[#1c1d1f] flex items-center gap-2">
                    <span>✍️</span> Biên soạn câu hỏi tương tác 4 kỹ năng mới
                </h1>
                <p class="text-xs text-[#6a6f73] mt-0.5">
                    Quy chuẩn đề thi từ 20 đến 50 câu hỏi tùy giảng viên thiết lập • Hỗ trợ 4 định dạng bài tập: Trắc nghiệm, Thu âm phát âm, Sắp xếp từ, Dịch câu
                </p>
            </div>
            <span class="px-3 py-1 bg-[#f3e8ff] text-[#5624d0] font-bold rounded text-xs self-start sm:self-auto">
                <?= htmlspecialchars($teacher['ten_ngon_ngu'] ?? 'Bộ môn') ?>
            </span>
        </div>

        <form id="question-form" action="index.php?action=create_question_post" method="POST" class="space-y-5">
            <?php $selectedTargetLevel = $_GET['target_level'] ?? 'dau_vao'; ?>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Chọn đề thi cần thêm (Khảo sát đầu vào hoặc Thi lên level) *</label>
                    <select name="target_level" id="field-exam" required 
                            class="udemy-input w-full px-4 py-2.5 text-sm font-bold bg-white">
                        <option value="dau_vao" <?= $selectedTargetLevel === 'dau_vao' ? 'selected' : '' ?>>
                            📋 Bài kiểm tra Khảo sát Năng lực Đầu vào (Placement Test)
                        </option>
                        <?php if (!empty($levels)): ?>
                            <?php foreach ($levels as $lvl): ?>
                                <option value="<?= $lvl['id'] ?>" <?= (string)$selectedTargetLevel === (string)$lvl['id'] ? 'selected' : '' ?>>
                                    🎯 Bài thi Tổng kết Cấp độ: <?= htmlspecialchars($lvl['ten_cap_do']) ?> (Để lên level)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <p class="text-[11px] text-[#6a6f73] mt-1.5">
                        💡 Hệ thống sẽ tự động liên kết câu hỏi vào đúng bài kiểm tra chuẩn hóa (Đề đầu vào hoặc Bài thi lên level). Mỗi đề thi quy chuẩn từ <strong class="text-[#1c1d1f]">20 đến 50 câu</strong> tùy giảng viên biên soạn.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Điểm số câu này</label>
                    <input type="number" step="0.5" name="score" id="field-score" value="2.0" min="0.5" max="10" required
                           class="udemy-input w-full px-4 py-2.5 text-sm font-semibold">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Kỹ năng đào tạo *</label>
                    <select name="skill" id="field-skill" onchange="syncFieldVisibility()" required 
                            class="udemy-input w-full px-4 py-2.5 text-sm font-bold">
                        <option value="nghe">🎧 Nghe (Listening)</option>
                        <option value="noi">🗣️ Nói (Speaking)</option>
                        <option value="doc">📖 Đọc (Reading)</option>
                        <option value="viet">✍️ Viết (Writing)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Dạng bài tập tương tác *</label>
                    <select name="question_type" id="field-qtype" onchange="syncFieldVisibility()" required 
                            class="udemy-input w-full px-4 py-2.5 text-sm font-bold bg-[#f3e8ff]/40">
                        <option value="trac_nghiem">1. Trắc nghiệm 4 lựa chọn</option>
                        <option value="thu_am">2. Thu âm phát âm qua Micro (Kỹ năng Nói)</option>
                        <option value="sap_xep">3. Sắp xếp trật tự từ (Kỹ năng Viết)</option>
                        <option value="dich_cau">4. Dịch câu tiếng Việt (Kỹ năng Viết)</option>
                    </select>
                </div>
            </div>

            <!-- Nội dung câu hỏi -->
            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Yêu cầu / nội dung câu hỏi *</label>
                <textarea name="content" id="field-content" rows="3" required
                          placeholder="Ví dụ: Lắng nghe đoạn hội thoại và chọn đáp án chính xác nhất..."
                          class="udemy-input w-full p-4 text-sm leading-relaxed"></textarea>
            </div>

            <!-- Dynamic 1: Dạng ÂM THANH NGHE & PHÁT ÂM NÓI -->
            <div id="field-speech" class="p-5 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl space-y-3">
                <div>
                    <label id="label-speech-title" class="block text-xs font-bold text-[#5624d0] uppercase mb-1.5">
                        🎧 Đoạn âm thanh tiếng nước ngoài phát qua Loa (ẩn khỏi đề thi của học sinh):
                    </label>
                    <div class="flex items-center gap-2">
                        <input type="text" name="sample_speech" id="field-sample-speech" 
                               placeholder="Ví dụ: How are you doing today, Mark?"
                               class="udemy-input flex-1 px-4 py-2.5 text-sm font-bold bg-white">
                        <button type="button" onclick="speakSampleSpeech()" class="udemy-btn-secondary px-3.5 py-2.5 text-xs font-bold shrink-0 flex items-center gap-1">
                            🔊 Nghe thử
                        </button>
                    </div>
                </div>
                <p id="label-speech-desc" class="text-xs text-[#6a6f73]">
                    💡 Đoạn văn bản này sẽ được hệ thống phát âm qua Loa cho học viên nghe khi làm bài. Học viên sẽ KHÔNG nhìn thấy văn bản này trên màn hình làm bài, giúp đảm bảo đúng tính chất kiểm tra Kỹ năng Nghe.
                </p>
            </div>

            <!-- Dynamic 2: Dạng DỊCH CÂU -->
            <div id="field-translation" class="hidden p-5 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl space-y-3">
                <div>
                    <label class="block text-xs font-bold text-[#1c1d1f] uppercase mb-1">
                        🇻🇳 Câu tiếng Việt gợi ý cần dịch:
                    </label>
                    <input type="text" name="vietnamese_sentence" id="field-vn-sentence"
                           placeholder="Ví dụ: Hôm nay tôi rất vui được gặp bạn."
                           class="udemy-input w-full px-4 py-2.5 text-sm font-medium bg-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-emerald-700 uppercase mb-1">
                        ✓ Bản dịch chuẩn ngoại ngữ (Đáp án đúng):
                    </label>
                    <input type="text" name="answers[0][content]" id="field-trans-ans"
                           placeholder="Ví dụ: I am very happy to meet you today."
                           class="udemy-input w-full px-4 py-2.5 text-sm font-bold bg-white">
                </div>
            </div>

            <!-- Dynamic 3: Dạng TRẮC NGHIỆM -->
            <div id="field-multiple-choice" class="space-y-3">
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1">
                    4 lựa chọn đáp án (Tích chọn nút tròn ở đáp án đúng):
                </label>
                <div class="space-y-2.5">
                    <div class="flex items-center gap-3 p-2 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                        <input type="radio" name="correct_index" value="0" checked title="Tích chọn đáp án đúng" class="accent-[#5624d0] w-4 h-4 ml-2">
                        <input type="text" name="answers[0][content]" id="ans-mc-0" placeholder="Đáp án A (Phương án chính xác)" class="udemy-input flex-1 px-3 py-2 text-sm bg-white font-medium">
                    </div>
                    <div class="flex items-center gap-3 p-2 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                        <input type="radio" name="correct_index" value="1" title="Tích chọn đáp án đúng" class="accent-[#5624d0] w-4 h-4 ml-2">
                        <input type="text" name="answers[1][content]" id="ans-mc-1" placeholder="Đáp án B (Phương án nhiễu 1)" class="udemy-input flex-1 px-3 py-2 text-sm bg-white font-medium">
                    </div>
                    <div class="flex items-center gap-3 p-2 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                        <input type="radio" name="correct_index" value="2" title="Tích chọn đáp án đúng" class="accent-[#5624d0] w-4 h-4 ml-2">
                        <input type="text" name="answers[2][content]" id="ans-mc-2" placeholder="Đáp án C (Phương án nhiễu 2)" class="udemy-input flex-1 px-3 py-2 text-sm bg-white font-medium">
                    </div>
                    <div class="flex items-center gap-3 p-2 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                        <input type="radio" name="correct_index" value="3" title="Tích chọn đáp án đúng" class="accent-[#5624d0] w-4 h-4 ml-2">
                        <input type="text" name="answers[3][content]" id="ans-mc-3" placeholder="Đáp án D (Phương án nhiễu 3)" class="udemy-input flex-1 px-3 py-2 text-sm bg-white font-medium">
                    </div>
                </div>
            </div>

            <!-- Dynamic 4: Dạng SẮP XẾP TỪ -->
            <div id="field-reorder" class="hidden p-5 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl space-y-3">
                <label class="block text-xs font-bold text-[#5624d0] uppercase mb-1">
                    🧩 Nhập các khối từ theo đúng thứ tự câu hoàn chỉnh:
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <input type="text" name="answers[0][content]" id="reorder-0" placeholder="Từ 1 (VD: She)" class="udemy-input px-3 py-2 text-sm bg-white font-bold">
                    <input type="text" name="answers[1][content]" id="reorder-1" placeholder="Từ 2 (VD: is)" class="udemy-input px-3 py-2 text-sm bg-white font-bold">
                    <input type="text" name="answers[2][content]" id="reorder-2" placeholder="Từ 3 (VD: a)" class="udemy-input px-3 py-2 text-sm bg-white font-bold">
                    <input type="text" name="answers[3][content]" id="reorder-3" placeholder="Từ 4 (VD: good)" class="udemy-input px-3 py-2 text-sm bg-white font-bold">
                    <input type="text" name="answers[4][content]" id="reorder-4" placeholder="Từ 5 (VD: doctor)" class="udemy-input px-3 py-2 text-sm bg-white font-bold">
                    <input type="text" name="answers[5][content]" id="reorder-5" placeholder="Từ 6 (tùy chọn)" class="udemy-input px-3 py-2 text-sm bg-white font-bold">
                </div>
                <p class="text-xs text-[#6a6f73]">
                    Hệ thống sẽ tự động xáo trộn các khối từ này thành ngân hàng từ ngẫu nhiên để học viên tương tác bấm ghép câu khi làm bài.
                </p>
            </div>

            <!-- Nút Lưu & Thanh Trạng Thái -->
            <div class="pt-4 border-t border-[#d1d7dc] flex flex-col sm:flex-row items-center justify-between gap-3">
                <span class="text-xs text-[#6a6f73] italic">
                    💡 Mọi thay đổi đều được lưu nháp tự động liên tục trên máy của bạn.
                </span>

                <div class="flex items-center gap-2">
                    <a href="index.php?action=teacher_questions" class="udemy-btn-secondary px-5 py-2.5 font-bold text-xs">
                        Hủy bỏ
                    </a>
                    <button type="submit" class="udemy-btn-purple px-7 py-2.5 font-bold text-sm shadow-xs flex items-center gap-2">
                        <span>✓</span> Lưu câu hỏi vào đề thi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
const DRAFT_QUESTION_KEY = 'elearning_question_draft_v1';
let autoSaveTimer = null;

const examSpeechLang = "<?= $examLangCode ?>";

function speakSampleSpeech() {
    const text = document.getElementById('field-sample-speech').value.trim();
    if (!text) {
        alert("Vui lòng nhập câu mẫu hoặc đoạn âm thanh trước khi nghe thử.");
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
    restoreQuestionDraft();
    syncFieldVisibility();

    const form = document.getElementById('question-form');
    form.addEventListener('input', () => scheduleAutoSave());
    form.addEventListener('change', () => scheduleAutoSave());

    form.addEventListener('submit', function() {
        localStorage.removeItem(DRAFT_QUESTION_KEY);
    });
});

function scheduleAutoSave() {
    clearTimeout(autoSaveTimer);
    const statusText = document.getElementById('draft-status-text');
    if (statusText) statusText.innerText = "Đang lưu nháp...";

    autoSaveTimer = setTimeout(() => {
        saveQuestionDraft();
    }, 400);
}

function saveQuestionDraft() {
    const data = {
        exam_id: document.getElementById('field-exam')?.value || '',
        score: document.getElementById('field-score')?.value || '2.0',
        skill: document.getElementById('field-skill')?.value || 'nghe',
        question_type: document.getElementById('field-qtype')?.value || 'trac_nghiem',
        content: document.getElementById('field-content')?.value || '',
        sample_speech: document.getElementById('field-sample-speech')?.value || '',
        vietnamese_sentence: document.getElementById('field-vn-sentence')?.value || '',
        trans_ans: document.getElementById('field-trans-ans')?.value || '',
        mc_0: document.getElementById('ans-mc-0')?.value || '',
        mc_1: document.getElementById('ans-mc-1')?.value || '',
        mc_2: document.getElementById('ans-mc-2')?.value || '',
        mc_3: document.getElementById('ans-mc-3')?.value || '',
        ro_0: document.getElementById('reorder-0')?.value || '',
        ro_1: document.getElementById('reorder-1')?.value || '',
        ro_2: document.getElementById('reorder-2')?.value || '',
        ro_3: document.getElementById('reorder-3')?.value || '',
        ro_4: document.getElementById('reorder-4')?.value || '',
        saved_at: new Date().toLocaleTimeString('vi-VN')
    };

    localStorage.setItem(DRAFT_QUESTION_KEY, JSON.stringify(data));

    const statusText = document.getElementById('draft-status-text');
    if (statusText) {
        statusText.innerText = `Đã lưu nháp lúc ${data.saved_at}`;
    }
}

function restoreQuestionDraft() {
    const saved = localStorage.getItem(DRAFT_QUESTION_KEY);
    if (!saved) return;

    try {
        const data = JSON.parse(saved);
        if (data.content || data.sample_speech || data.mc_0) {
            if (data.exam_id) document.getElementById('field-exam').value = data.exam_id;
            if (data.score) document.getElementById('field-score').value = data.score;
            if (data.skill) document.getElementById('field-skill').value = data.skill;
            if (data.question_type) {
                document.getElementById('field-qtype').value = data.question_type;
                toggleQTypeFields(data.question_type);
            }
            if (data.content) document.getElementById('field-content').value = data.content;
            if (data.sample_speech) document.getElementById('field-sample-speech').value = data.sample_speech;
            if (data.vietnamese_sentence) document.getElementById('field-vn-sentence').value = data.vietnamese_sentence;
            if (data.trans_ans) document.getElementById('field-trans-ans').value = data.trans_ans;
            if (data.mc_0) document.getElementById('ans-mc-0').value = data.mc_0;
            if (data.mc_1) document.getElementById('ans-mc-1').value = data.mc_1;
            if (data.mc_2) document.getElementById('ans-mc-2').value = data.mc_2;
            if (data.mc_3) document.getElementById('ans-mc-3').value = data.mc_3;
            if (data.ro_0) document.getElementById('reorder-0').value = data.ro_0;
            if (data.ro_1) document.getElementById('reorder-1').value = data.ro_1;
            if (data.ro_2) document.getElementById('reorder-2').value = data.ro_2;
            if (data.ro_3) document.getElementById('reorder-3').value = data.ro_3;
            if (data.ro_4) document.getElementById('reorder-4').value = data.ro_4;

            const statusText = document.getElementById('draft-status-text');
            if (statusText) {
                statusText.innerText = `Đã khôi phục bản nháp lưu lúc ${data.saved_at || 'trước đó'}`;
            }
        }
    } catch (e) {
        console.error("Lỗi khôi phục nháp câu hỏi", e);
    }
}

function clearQuestionDraft() {
    if (confirm("Bạn có chắc chắn muốn xóa bản nháp câu hỏi này và quay lại ngân hàng đề thi?")) {
        localStorage.removeItem(DRAFT_QUESTION_KEY);
        window.location.href = "index.php?action=teacher_questions";
    }
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
