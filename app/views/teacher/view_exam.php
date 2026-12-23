<?php
$pageTitle = "Chi tiết bài thi: " . ($exam['tieu_de'] ?? 'Đề thi');
require_once dirname(__DIR__) . '/layouts/header.php';

$qCount = count($questions);
$targetLevelParam = $exam['loai_bai_test'] === 'dau_vao' ? 'dau_vao' : ($exam['cap_do_id'] ?? 1);

// Xác định mã ngôn ngữ chuẩn cho Speech Synthesis phát âm
$examLangCode = 'en-US';
$subjectCode = $exam['ma_mon_hoc'] ?? ($exam['ma_ngon_ngu'] ?? '');
if (!empty($subjectCode)) {
    switch (strtoupper($subjectCode)) {
        case 'ZH': $examLangCode = 'zh-CN'; break;
        case 'KO': $examLangCode = 'ko-KR'; break;
        case 'JA': $examLangCode = 'ja-JP'; break;
        default: $examLangCode = 'en-US'; break;
    }
}
?>

<div class="w-full space-y-5">
    <!-- Top Bar: Back & Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
        <a href="index.php?action=teacher_questions" class="udemy-back-btn group">
            <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
            <span>Quay lại ngân hàng đề thi</span>
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <a href="index.php?action=edit_exam&id=<?= $exam['id'] ?>"
               class="px-3.5 py-2 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-xs rounded-md transition flex items-center gap-1.5">
                <span>✏️</span> Sửa bài thi
            </a>

            <a href="index.php?action=add_question&target_level=<?= $targetLevelParam ?>"
               class="udemy-btn-purple px-4 py-2 font-bold text-xs flex items-center gap-1.5 shadow-xs">
                <span>+</span> Thêm câu hỏi vào đề này
            </a>

            <a href="index.php?action=placement_test&exam_id=<?= $exam['id'] ?>" target="_blank"
               class="udemy-btn-secondary px-3.5 py-2 font-bold text-xs flex items-center gap-1.5">
                <span>🎯</span> Làm thử đề thi ↗
            </a>
        </div>
    </div>

    <!-- Exam Overview Card -->
    <div class="udemy-card-static p-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 pb-4 border-b border-[#d1d7dc]">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <span class="text-2xl"><?= $exam['loai_bai_test'] === 'dau_vao' ? '📋' : '🎯' ?></span>
                    <h1 class="text-xl font-extrabold text-[#1c1d1f]">
                        <?= htmlspecialchars($exam['tieu_de']) ?>
                    </h1>

                    <?php if ($exam['loai_bai_test'] === 'dau_vao'): ?>
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#eceb98] text-[#3d3c0a]">
                            Khảo sát Đầu vào (Placement Test)
                        </span>
                    <?php else: ?>
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-[#f3e8ff] text-[#5624d0]">
                            Thi Tổng kết Cấp độ: <?= htmlspecialchars($exam['ten_cap_do'] ?? 'Lên level') ?>
                        </span>
                    <?php endif; ?>
                </div>
                <p class="text-xs text-[#6a6f73]">
                    <?= htmlspecialchars($exam['ten_mon_hoc'] ?? 'Ngoại ngữ') ?> • Bộ câu hỏi đánh giá năng lực 4 kỹ năng chuẩn hóa (Nghe • Nói • Đọc • Viết)
                </p>
            </div>

            <!-- Stats badges -->
            <div class="flex items-center gap-3">
                <div class="px-4 py-2.5 rounded-xl bg-[#f7f9fa] border border-[#d1d7dc] text-center">
                    <span class="text-[10px] text-[#6a6f73] uppercase block font-bold">Thời gian</span>
                    <span class="text-sm font-extrabold text-[#1c1d1f]"><?= $exam['thoi_gian_phut'] ?> phút</span>
                </div>
                <div class="px-4 py-2.5 rounded-xl bg-[#f7f9fa] border border-[#d1d7dc] text-center">
                    <span class="text-[10px] text-[#6a6f73] uppercase block font-bold">Điểm qua môn</span>
                    <span class="text-sm font-extrabold text-emerald-700"><?= $exam['diem_dat'] ?>%</span>
                </div>
                <div class="px-4 py-2.5 rounded-xl bg-[#f7f9fa] border border-[#d1d7dc] text-center">
                    <span class="text-[10px] text-[#6a6f73] uppercase block font-bold">Tổng số câu</span>
                    <span class="text-sm font-extrabold text-[#5624d0]"><?= $qCount ?> câu</span>
                </div>
            </div>
        </div>

        <!-- 4 Skills Distribution Bar & Filter -->
        <div class="pt-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-[#6a6f73] mr-1">Lọc kỹ năng:</span>
                <button type="button" onclick="filterSkill('all')" id="tab-skill-all"
                        class="skill-filter-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#1c1d1f] text-white transition">
                    Tất cả (<?= $qCount ?>)
                </button>
                <button type="button" onclick="filterSkill('nghe')" id="tab-skill-nghe"
                        class="skill-filter-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#f7f9fa] border border-[#d1d7dc] hover:border-[#1c1d1f] text-[#1c1d1f] transition">
                    🎧 Nghe (<?= $skillCounts['nghe'] ?>)
                </button>
                <button type="button" onclick="filterSkill('noi')" id="tab-skill-noi"
                        class="skill-filter-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#f7f9fa] border border-[#d1d7dc] hover:border-[#1c1d1f] text-[#1c1d1f] transition">
                    🗣️ Nói (<?= $skillCounts['noi'] ?>)
                </button>
                <button type="button" onclick="filterSkill('doc')" id="tab-skill-doc"
                        class="skill-filter-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#f7f9fa] border border-[#d1d7dc] hover:border-[#1c1d1f] text-[#1c1d1f] transition">
                    📖 Đọc (<?= $skillCounts['doc'] ?>)
                </button>
                <button type="button" onclick="filterSkill('viet')" id="tab-skill-viet"
                        class="skill-filter-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#f7f9fa] border border-[#d1d7dc] hover:border-[#1c1d1f] text-[#1c1d1f] transition">
                    ✍️ Viết (<?= $skillCounts['viet'] ?>)
                </button>
            </div>

            <span class="text-xs text-[#6a6f73] italic">
                Quy chuẩn: 20 – 50 câu / đề tùy GV
            </span>
        </div>
    </div>

    <!-- Questions List in this Exam -->
    <div class="space-y-3.5" id="questions-container">
        <?php if (empty($questions)): ?>
            <div class="udemy-card-static p-10 text-center">
                <span class="text-4xl block mb-2">📭</span>
                <h3 class="text-base font-extrabold text-[#1c1d1f]">Đề thi này hiện chưa có câu hỏi nào</h3>
                <p class="text-xs text-[#6a6f73] mt-1 mb-4">Hãy bắt đầu tạo câu hỏi để bổ sung vào ngân hàng đề thi chuẩn 20 - 50 câu.</p>
                <a href="index.php?action=add_question&target_level=<?= $targetLevelParam ?>"
                   class="udemy-btn-purple inline-flex items-center gap-1.5 px-5 py-2.5 font-bold text-xs shadow-xs">
                    <span>+</span> Thêm câu hỏi đầu tiên
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($questions as $qIndex => $q): ?>
                <div class="question-row udemy-card p-5"
                     data-skill="<?= $q['ky_nang'] ?>">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <!-- Question meta line -->
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="w-6 h-6 rounded-md bg-[#1c1d1f] text-white text-xs font-bold flex items-center justify-center">
                                    <?= $qIndex + 1 ?>
                                </span>
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold uppercase
                                    <?= $q['ky_nang'] === 'nghe' ? 'badge-skill-nghe' : ($q['ky_nang'] === 'noi' ? 'badge-skill-noi' : ($q['ky_nang'] === 'doc' ? 'badge-skill-doc' : 'badge-skill-viet')) ?>">
                                    Kỹ năng: <?= ucfirst($q['ky_nang']) ?>
                                </span>
                                <span class="text-xs text-[#6a6f73] capitalize">
                                    • Dạng bài: <strong class="text-[#1c1d1f]"><?= str_replace('_', ' ', $q['loai_cau_hoi']) ?></strong>
                                </span>
                                <span class="text-xs text-[#6a6f73] font-semibold">
                                    (<?= $q['diem'] ?> điểm)
                                </span>
                            </div>

                            <!-- Question Content -->
                            <h3 class="text-sm font-bold text-[#1c1d1f] leading-snug">
                                <?= htmlspecialchars($q['noi_dung_cau_hoi']) ?>
                            </h3>

                            <!-- Format-specific preview details -->
                            <?php if ($q['ky_nang'] === 'nghe'): ?>
                                <div class="mt-2.5 p-3 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl text-xs flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex-1 min-w-[200px]">
                                        <span class="text-[#5624d0] font-bold uppercase text-[10px] flex items-center gap-1">
                                            <span>🎧 Đoạn âm thanh phát qua Loa (ẩn khỏi đề thi của học viên):</span>
                                        </span>
                                        <?php if (!empty($q['van_ban_mau_phat_am'])): ?>
                                            <span class="font-bold text-[#1c1d1f] text-sm mt-0.5 block">"<?= htmlspecialchars($q['van_ban_mau_phat_am']) ?>"</span>
                                        <?php elseif (!empty($q['file_audio_cau_hoi'])): ?>
                                            <span class="text-xs text-[#5624d0] italic mt-0.5 block">File âm thanh tải lên: <?= htmlspecialchars($q['file_audio_cau_hoi']) ?></span>
                                        <?php else: ?>
                                            <span class="text-xs text-rose-600 italic mt-0.5 block">Chưa có nội dung phát âm</span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($q['van_ban_mau_phat_am'])): ?>
                                        <button type="button" onclick="speakTextNative('<?= addslashes($q['van_ban_mau_phat_am']) ?>')"
                                                class="udemy-btn-secondary px-3 py-1.5 text-xs font-bold flex items-center gap-1.5 shrink-0">
                                            <span>🔊</span> Nghe thử qua Loa
                                        </button>
                                    <?php elseif (!empty($q['file_audio_cau_hoi'])): ?>
                                        <audio controls class="h-8 max-w-xs">
                                            <source src="public/uploads/audio/<?= htmlspecialchars($q['file_audio_cau_hoi']) ?>" type="audio/mpeg">
                                        </audio>
                                    <?php endif; ?>
                                </div>
                            <?php elseif ($q['loai_cau_hoi'] === 'thu_am'): ?>
                                <div class="mt-2 p-3 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl text-xs flex items-center justify-between">
                                    <div>
                                        <span class="text-[#b4690e] font-bold uppercase text-[10px] block">Mẫu phát âm qua micro:</span>
                                        <span class="font-bold text-[#5624d0] text-sm">"<?= htmlspecialchars($q['van_ban_mau_phat_am']) ?>"</span>
                                    </div>
                                    <button type="button" onclick="speakTextNative('<?= addslashes($q['van_ban_mau_phat_am']) ?>')"
                                            class="udemy-btn-secondary px-2.5 py-1 text-xs font-bold flex items-center gap-1">
                                        🔊 Nghe thử
                                    </button>
                                </div>
                            <?php elseif ($q['loai_cau_hoi'] === 'dich_cau'): ?>
                                <p class="text-xs text-[#1c1d1f] mt-2 bg-[#f7f9fa] p-2.5 rounded-xl border border-[#d1d7dc]">
                                    🇻🇳 Gợi ý câu gốc: <strong>"<?= htmlspecialchars($q['cau_tieng_viet']) ?>"</strong>
                                </p>
                            <?php endif; ?>

                            <!-- Answer Options -->
                            <?php if (!empty($q['dap_an'])): ?>
                                <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                    <?php foreach ($q['dap_an'] as $da): ?>
                                        <span class="px-2.5 py-1 rounded-md border text-xs font-medium <?= $da['la_dap_an_dung'] == 1 ? 'border-emerald-300 bg-emerald-50 text-emerald-800 font-bold' : 'border-[#d1d7dc] bg-[#f7f9fa] text-[#6a6f73]' ?>">
                                            <?= htmlspecialchars($da['noi_dung_dap_an']) ?>
                                            <?= $da['thu_tu_tu'] !== null ? " (#{$da['thu_tu_tu']})" : '' ?>
                                            <?= $da['la_dap_an_dung'] == 1 ? ' <strong class="text-emerald-700 ml-1">✓ (Đáp án đúng)</strong>' : '' ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Action: Sửa & Xóa câu hỏi khỏi đề -->
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="index.php?action=edit_question&id=<?= $q['id'] ?>"
                               class="px-3 py-1.5 text-xs text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-md font-bold transition flex items-center gap-1">
                                <span>✏️</span> Sửa
                            </a>
                            <a href="index.php?action=delete_question&id=<?= $q['id'] ?>&exam_id=<?= $exam['id'] ?>"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa câu hỏi #<?= $qIndex + 1 ?> khỏi đề thi này?')"
                               class="px-3 py-1.5 text-xs text-rose-700 hover:text-white hover:bg-rose-600 border border-rose-200 rounded-md font-bold transition flex items-center gap-1">
                                <span>🗑️</span> Xóa
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
// Filter by skill
function filterSkill(skill) {
    const rows = document.querySelectorAll('.question-row');
    const buttons = document.querySelectorAll('.skill-filter-btn');

    // Update active tab style
    buttons.forEach(btn => {
        btn.className = "skill-filter-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#f7f9fa] border border-[#d1d7dc] hover:border-[#1c1d1f] text-[#1c1d1f] transition";
    });
    const activeBtn = document.getElementById(`tab-skill-${skill}`);
    if (activeBtn) {
        activeBtn.className = "skill-filter-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#1c1d1f] text-white transition";
    }

    rows.forEach(r => {
        if (skill === 'all' || r.getAttribute('data-skill') === skill) {
            r.classList.remove('hidden');
        } else {
            r.classList.add('hidden');
        }
    });
}

const examSpeechLang = "<?= $examLangCode ?>";

function speakTextNative(text, lang = examSpeechLang) {
    if (!window.speechSynthesis) {
        alert("Trình duyệt không hỗ trợ Text-to-Speech.");
        return;
    }
    window.speechSynthesis.cancel();
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = lang;
    utterance.rate = 0.85;

    const voices = window.speechSynthesis.getVoices();
    if (voices && voices.length > 0) {
        const langPrefix = lang.split('-')[0].toLowerCase();
        const matchedVoice = voices.find(v => v.lang.toLowerCase().replace('_', '-').startsWith(lang.toLowerCase())) ||
                             voices.find(v => v.lang.toLowerCase().startsWith(langPrefix));
        if (matchedVoice) {
            utterance.voice = matchedVoice;
        }
    }

    window.speechSynthesis.speak(utterance);
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
