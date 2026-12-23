<?php
$pageTitle = $exam['tieu_de'] ?? "Bài kiểm tra đánh giá năng lực";
require_once dirname(__DIR__) . '/layouts/header.php';

// Xác định mã ngôn ngữ speech recognition
$langCode = 'en-US';
$subjectCode = $exam['ma_mon_hoc'] ?? ($exam['ma_ngon_ngu'] ?? '');
if (!empty($subjectCode)) {
    switch ($subjectCode) {
        case 'ZH': $langCode = 'zh-CN'; break;
        case 'KO': $langCode = 'ko-KR'; break;
        case 'JA': $langCode = 'ja-JP'; break;
        default: $langCode = 'en-US'; break;
    }
}
?>

<div class="w-full max-w-5xl mx-auto space-y-5">
    <!-- Exam Header Banner (Udemy Dark Billboard Strip) -->
    <div class="rounded-2xl bg-gradient-to-r from-[#1c1d1f] via-[#2d2f31] to-[#1c1d1f] text-white p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 shadow-sm">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="text-2xl"><?= $exam['co_quoc_gia'] ?? '🌐' ?></span>
                <span class="px-2.5 py-0.5 rounded bg-[#f3e8ff] text-[#5624d0] text-xs font-bold uppercase">
                    <?= htmlspecialchars($exam['ten_ngon_ngu'] ?? 'Ngoại ngữ') ?>
                </span>
                <span class="px-2.5 py-0.5 rounded bg-[#eceb98] text-[#3d3c0a] text-xs font-bold">
                    <?= $exam['loai_bai_test'] === 'dau_vao' ? 'Placement Test (Đầu vào)' : ($exam['loai_bai_test'] === 'cap_do' ? 'Kiểm tra cấp độ' : 'Bài kiểm tra') ?>
                </span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight"><?= htmlspecialchars($exam['tieu_de']) ?></h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">Đánh giá toàn diện 4 kỹ năng (Nghe, Nói, Đọc, Viết) • Điểm qua môn: <strong class="text-emerald-300"><?= $exam['diem_dat'] ?>%</strong></p>
        </div>

        <!-- Đồng hồ đếm ngược -->
        <div class="flex items-center gap-3 bg-white/10 backdrop-blur-sm px-5 py-3 rounded-xl border border-white/20 shrink-0">
            <span class="text-2xl">⏱️</span>
            <div>
                <span class="text-[11px] text-slate-300 uppercase block font-bold tracking-wider">Thời gian làm bài</span>
                <span id="exam-timer" class="text-xl font-extrabold text-[#eceb98] font-mono"><?= $exam['thoi_gian_phut'] ?>:00</span>
            </div>
        </div>
    </div>

    <!-- Exam Form -->
    <form id="exam-form" action="index.php?action=submit_exam_post" method="POST" class="space-y-5">
        <input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">
        <input type="hidden" name="duration_seconds" id="duration_seconds" value="0">

        <?php if (empty($questions)): ?>
            <div class="udemy-card-static p-10 text-center">
                <span class="text-4xl mb-3 block">📭</span>
                <p class="text-[#6a6f73] font-semibold">Hiện tại chưa có câu hỏi nào trong đề thi này.</p>
            </div>
        <?php else: ?>
            <?php foreach ($questions as $index => $q): ?>
                <div class="udemy-card-static p-6 hover:border-[#9da3a8] transition">
                    <!-- Question Top Bar -->
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-[#d1d7dc]">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-[#1c1d1f] text-white text-xs font-extrabold flex items-center justify-center">
                                <?= $index + 1 ?>
                            </span>
                            <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded
                                <?= $q['ky_nang'] === 'nghe' ? 'badge-skill-nghe' : ($q['ky_nang'] === 'noi' ? 'badge-skill-noi' : ($q['ky_nang'] === 'doc' ? 'badge-skill-doc' : 'badge-skill-viet')) ?>">
                                Kỹ năng: <?= ucfirst($q['ky_nang']) ?>
                            </span>
                            <span class="text-xs text-[#6a6f73] font-semibold">
                                (<?= $q['diem'] ?> điểm)
                            </span>
                        </div>
                        <span class="text-xs text-[#6a6f73] font-semibold capitalize">
                            <?= str_replace('_', ' ', $q['loai_cau_hoi']) ?>
                        </span>
                    </div>

                    <!-- Question Content -->
                    <div class="mb-4">
                        <h3 class="text-base font-bold text-[#1c1d1f] leading-relaxed">
                            <?= nl2br(htmlspecialchars($q['noi_dung_cau_hoi'])) ?>
                        </h3>

                        <!-- KHU VỰC PHÁT ÂM THANH CHO KỸ NĂNG NGHE -->
                        <?php if ($q['ky_nang'] === 'nghe'): ?>
                            <div class="mt-3.5 p-4 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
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
                                            <p class="text-xs text-[#6a6f73] mt-0.5">Bấm nút loa để nghe đoạn âm thanh bản xứ (có thể bấm nghe lại nhiều lần)</p>
                                        </div>
                                    </div>

                                    <?php if (!empty($q['file_audio_cau_hoi'])): ?>
                                        <audio controls class="w-full sm:w-64 h-9">
                                            <source src="public/uploads/audio/<?= htmlspecialchars($q['file_audio_cau_hoi']) ?>" type="audio/mpeg">
                                            Trình duyệt không hỗ trợ audio.
                                        </audio>
                                    <?php elseif (!empty($q['van_ban_mau_phat_am'])): ?>
                                        <button type="button" 
                                                id="btn-play-audio-<?= $q['id'] ?>"
                                                onclick="playListeningQuestion(<?= $q['id'] ?>, '<?= addslashes($q['van_ban_mau_phat_am']) ?>', '<?= $langCode ?>')"
                                                class="udemy-btn-purple px-5 py-2.5 text-sm font-bold flex items-center justify-center gap-2 shadow-xs shrink-0">
                                            <span class="text-base" id="icon-play-<?= $q['id'] ?>">🔊</span>
                                            <span id="label-play-<?= $q['id'] ?>">Bấm để Nghe đoạn âm thanh</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php elseif (!empty($q['file_audio_cau_hoi'])): ?>
                            <div class="mt-3 p-3 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl flex items-center gap-3">
                                <span>🎧</span>
                                <audio controls class="w-full h-8">
                                    <source src="public/uploads/audio/<?= htmlspecialchars($q['file_audio_cau_hoi']) ?>" type="audio/mpeg">
                                    Trình duyệt không hỗ trợ audio.
                                </audio>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- TYPE 1: TRẮC NGHIỆM -->
                    <?php if ($q['loai_cau_hoi'] === 'trac_nghiem'): ?>
                        <div class="space-y-2.5">
                            <?php foreach ($q['dap_an'] as $da): ?>
                                <label class="flex items-center gap-3 p-3.5 rounded-xl border border-[#d1d7dc] hover:border-[#1c1d1f] hover:bg-[#f7f9fa] cursor-pointer transition has-[:checked]:border-[#5624d0] has-[:checked]:bg-[#f3e8ff]/40">
                                    <input type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $da['id'] ?>" class="accent-[#5624d0]">
                                    <span class="text-sm text-[#1c1d1f] font-semibold"><?= htmlspecialchars($da['noi_dung_dap_an']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>

                    <!-- TYPE 2: THU ÂM & PHÁT ÂM (NÓI) -->
                    <?php elseif ($q['loai_cau_hoi'] === 'thu_am'): ?>
                        <div class="p-4 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                            <input type="hidden" name="answers[<?= $q['id'] ?>]" id="input-ans-<?= $q['id'] ?>" value="">

                            <div class="mb-3">
                                <span class="text-xs font-bold text-[#6a6f73] uppercase block mb-1">Mẫu câu cần phát âm:</span>
                                <div class="p-3.5 bg-white rounded-xl border border-[#d1d7dc] text-base font-extrabold text-[#5624d0] flex items-center justify-between">
                                    <span>"<?= htmlspecialchars($q['van_ban_mau_phat_am']) ?>"</span>
                                    <button type="button" onclick="speechChecker.playNativeAudio('<?= addslashes($q['van_ban_mau_phat_am']) ?>', '<?= $langCode ?>')"
                                            class="udemy-btn-secondary px-3 py-1.5 text-xs font-bold flex items-center gap-1">
                                        🔊 Nghe mẫu
                                    </button>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center gap-4 mt-4">
                                <button type="button" id="btn-mic-<?= $q['id'] ?>"
                                        onclick="speechChecker.startListening(<?= $q['id'] ?>, '<?= addslashes($q['van_ban_mau_phat_am']) ?>', '<?= $langCode ?>')"
                                        class="udemy-btn-purple px-5 py-3 font-bold text-sm flex items-center gap-2 shadow-xs">
                                    <span>🎙️</span>
                                    <span>Bấm để Thu âm Phát âm</span>
                                </button>
                                <span id="speech-status-<?= $q['id'] ?>" class="text-xs text-[#6a6f73] italic">
                                    Bấm micro và đọc to câu trên vào micro của bạn.
                                </span>
                            </div>

                            <div class="mt-3 p-3 bg-white rounded-xl border border-[#d1d7dc] min-h-[48px] flex items-center">
                                <span class="text-xs font-bold text-[#6a6f73] mr-2">Bạn đã nói:</span>
                                <span id="speech-transcript-<?= $q['id'] ?>" class="text-sm font-bold text-[#1c1d1f]">...</span>
                            </div>

                            <div id="speech-feedback-<?= $q['id'] ?>"></div>
                        </div>

                    <!-- TYPE 3: SẮP XẾP TỪ (VIẾT) -->
                    <?php elseif ($q['loai_cau_hoi'] === 'sap_xep'): ?>
                        <div class="p-4 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc]">
                            <input type="hidden" name="answers[<?= $q['id'] ?>]" id="input-ans-<?= $q['id'] ?>" value="">

                            <div class="mb-4">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-xs font-bold text-[#6a6f73] uppercase">Câu của bạn ghép được:</span>
                                    <button type="button" onclick="wordReorder.reset(<?= $q['id'] ?>)" class="text-xs font-bold text-rose-600 hover:underline">
                                        Làm lại ↺
                                    </button>
                                </div>
                                <div id="word-answer-container-<?= $q['id'] ?>" 
                                     class="p-4 bg-white rounded-xl border border-[#d1d7dc] min-h-[58px] flex flex-wrap items-center gap-2">
                                    <span class="text-[#6a6f73] text-sm italic">Bấm vào các khối từ bên dưới theo thứ tự để ghép thành câu...</span>
                                </div>
                            </div>

                            <div>
                                <span class="text-xs font-bold text-[#6a6f73] uppercase block mb-2">Kho từ (Bấm chọn từ):</span>
                                <div class="flex flex-wrap gap-2">
                                    <?php if (!empty($q['tu_xao_tron'])): ?>
                                        <?php foreach ($q['tu_xao_tron'] as $w): ?>
                                            <button type="button" onclick="wordReorder.addWord(<?= $q['id'] ?>, '<?= addslashes($w['word']) ?>', this)"
                                                    class="word-chip">
                                                <?= htmlspecialchars($w['word']) ?>
                                            </button>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    <!-- TYPE 4: DỊCH CÂU (VIẾT) -->
                    <?php elseif ($q['loai_cau_hoi'] === 'dich_cau'): ?>
                        <div class="p-4 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc] space-y-3">
                            <div>
                                <span class="text-xs font-bold text-[#6a6f73] uppercase block mb-1">Câu Tiếng Việt gốc:</span>
                                <div class="p-3.5 bg-white rounded-xl border border-[#d1d7dc] text-sm font-bold text-[#1c1d1f]">
                                    🇻🇳 <?= htmlspecialchars($q['cau_tieng_viet']) ?>
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-[#6a6f73] uppercase block mb-1">Nhập bản dịch bằng tiếng nước ngoài:</label>
                                <input type="text" name="answers[<?= $q['id'] ?>]" id="input-ans-<?= $q['id'] ?>"
                                       placeholder="Nhập câu dịch chính xác vào đây..."
                                       class="udemy-input w-full px-4 py-3 text-sm bg-white font-semibold">
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <!-- Submit Button Bar -->
            <div class="udemy-card-static p-5 flex flex-col sm:flex-row items-center justify-between gap-3">
                <span class="text-xs text-[#6a6f73] font-medium">
                    Vui lòng kiểm tra kỹ tất cả câu trả lời trước khi nộp bài.
                </span>
                <button type="submit" onclick="return confirm('Bạn có chắc chắn muốn nộp bài làm này?')"
                        class="udemy-btn-purple w-full sm:w-auto px-8 py-3.5 text-sm font-bold shadow-xs">
                    Nộp bài kiểm tra ➔
                </button>
            </div>
        <?php endif; ?>
    </form>
</div>

<script>
// Timer Logic
let totalSeconds = <?= (int)($exam['thoi_gian_phut'] ?? 15) * 60 ?>;
let secondsElapsed = 0;
const timerEl = document.getElementById('exam-timer');
const durationInput = document.getElementById('duration_seconds');

const timerInterval = setInterval(() => {
    if (totalSeconds <= 0) {
        clearInterval(timerInterval);
        alert("Đã hết thời gian làm bài! Hệ thống sẽ tự động nộp bài của bạn.");
        document.getElementById('exam-form').submit();
        return;
    }
    totalSeconds--;
    secondsElapsed++;
    if (durationInput) durationInput.value = secondsElapsed;

    const m = Math.floor(totalSeconds / 60);
    const s = totalSeconds % 60;
    if (timerEl) {
        timerEl.innerText = `${m < 10 ? '0' : ''}${m}:${s < 10 ? '0' : ''}${s}`;
    }
}, 1000);
// Phát âm thanh câu hỏi Kỹ năng Nghe
function playListeningQuestion(qid, text, langCode) {
    const btn = document.getElementById(`btn-play-audio-${qid}`);
    const label = document.getElementById(`label-play-${qid}`);
    const icon = document.getElementById(`icon-play-${qid}`);

    if (label && icon) {
        label.innerText = "Đang phát qua loa...";
        icon.innerText = "🔊";
        if (btn) btn.classList.add('ring-4', 'ring-[#5624d0]/30');
    }

    const resetUI = () => {
        if (label && icon) {
            label.innerText = "Nghe lại âm thanh ↺";
            icon.innerText = "🔊";
            if (btn) btn.classList.remove('ring-4', 'ring-[#5624d0]/30');
        }
    };

    if (typeof speechChecker !== 'undefined' && speechChecker && typeof speechChecker.playNativeAudio === 'function') {
        speechChecker.playNativeAudio(text, langCode, resetUI);
    } else if (window.speechChecker && typeof window.speechChecker.playNativeAudio === 'function') {
        window.speechChecker.playNativeAudio(text, langCode, resetUI);
    } else if ('speechSynthesis' in window) {
        if (window.speechSynthesis.paused) window.speechSynthesis.resume();
        window.speechSynthesis.cancel();
        setTimeout(() => {
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = langCode || 'en-US';
            utterance.rate = 0.88;

            const voices = window.speechSynthesis.getVoices();
            if (voices && voices.length > 0) {
                const langPrefix = utterance.lang.split('-')[0].toLowerCase();
                const matchedVoice = voices.find(v => v.lang.toLowerCase().replace('_', '-').startsWith(utterance.lang.toLowerCase())) ||
                                     voices.find(v => v.lang.toLowerCase().startsWith(langPrefix));
                if (matchedVoice) {
                    utterance.voice = matchedVoice;
                }
            }

            utterance.onend = resetUI;
            utterance.onerror = resetUI;
            window.__listeningUtterance = utterance;
            window.speechSynthesis.speak(utterance);
        }, 50);
    } else {
        alert("Trình duyệt của bạn chưa hỗ trợ Web Speech Synthesis.");
        resetUI();
    }
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
