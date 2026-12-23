<?php
$pageTitle = $lesson['ten_bai_hoc'] ?? "Bài học chủ đề 4 kỹ năng";
require_once dirname(__DIR__) . '/layouts/header.php';

$isTeacher = ($currentUser['vai_tro'] ?? '') === 'giang_vien';
$monMa = strtoupper($lesson['ma_mon_hoc'] ?? 'EN');
$langSpeechCode = 'en-US';
if ($monMa === 'KO') $langSpeechCode = 'ko-KR';
elseif ($monMa === 'ZH') $langSpeechCode = 'zh-CN';
elseif ($monMa === 'JA') $langSpeechCode = 'ja-JP';

// Nếu chưa có từ vựng trong DB, cung cấp fallback để bài học luôn sinh động
if (empty($vocabularies)) {
    $vocabularies = [
        ['id' => 1, 'tu_vung' => 'Hello', 'phien_am' => '/həˈloʊ/', 'nghia_tieng_viet' => 'Xin chào', 'file_audio' => null],
        ['id' => 2, 'tu_vung' => 'Good morning', 'phien_am' => '/ɡʊd ˈmɔːrnɪŋ/', 'nghia_tieng_viet' => 'Chào buổi sáng', 'file_audio' => null],
        ['id' => 3, 'tu_vung' => 'Goodbye', 'phien_am' => '/ɡʊdˈbaɪ/', 'nghia_tieng_viet' => 'Tạm biệt', 'file_audio' => null],
        ['id' => 4, 'tu_vung' => 'Thank you', 'phien_am' => '/θæŋk juː/', 'nghia_tieng_viet' => 'Cảm ơn bạn', 'file_audio' => null],
        ['id' => 5, 'tu_vung' => 'Teacher', 'phien_am' => '/ˈtiːtʃər/', 'nghia_tieng_viet' => 'Thầy cô giáo', 'file_audio' => null],
    ];
}
?>

<div class="w-full space-y-5 pb-12">
    <!-- Top Action & Navigation Bar -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 bg-white p-3.5 sm:p-4 rounded-xl border border-[#d1d7dc] shadow-2xs">
        <?php if ($isTeacher): ?>
            <a href="index.php?action=teacher_lessons" 
               class="udemy-back-btn whitespace-nowrap shrink-0 group">
                <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
                <span class="whitespace-nowrap">Quay lại danh sách bài học</span>
            </a>
        <?php else: ?>
            <a href="index.php?action=learning_path" 
               class="udemy-back-btn whitespace-nowrap shrink-0 group">
                <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
                <span class="whitespace-nowrap">Quay lại lộ trình học</span>
            </a>
        <?php endif; ?>

        <!-- Right Side: Breadcrumbs + Teacher Preview Badge & Edit button -->
        <div class="flex flex-wrap items-center gap-2 sm:gap-3 justify-end w-full md:w-auto">
            <?php if ($isTeacher): ?>
                <span class="px-2.5 py-1 bg-[#eceb98] text-[#3d3c0a] rounded text-xs font-bold flex items-center gap-1 whitespace-nowrap shrink-0">
                    <span>👁️</span> Chế độ xem trước của Giảng viên
                </span>
                <a href="index.php?action=edit_lesson&id=<?= $lesson['id'] ?>" class="udemy-btn-purple px-3.5 py-1.5 text-xs font-bold flex items-center gap-1 whitespace-nowrap shrink-0">
                    <span>✏️</span> Sửa bài học
                </a>
            <?php endif; ?>

            <!-- Breadcrumb vị trí bài học -->
            <div class="flex items-center gap-1.5 text-xs text-[#6a6f73]">
                <span class="text-base"><?= $lesson['co_quoc_gia'] ?? '🌐' ?></span>
                <span class="font-semibold whitespace-nowrap"><?= htmlspecialchars($lesson['ten_ngon_ngu']) ?></span>
                <span>›</span>
                <span class="whitespace-nowrap"><?= htmlspecialchars($lesson['ten_cap_do']) ?></span>
                <span>›</span>
                <span class="text-[#1c1d1f] font-extrabold truncate max-w-[200px] sm:max-w-xs md:max-w-md"><?= htmlspecialchars($lesson['ten_bai_hoc']) ?></span>
            </div>
        </div>
    </div>

    <!-- Main Header Card -->
    <div class="udemy-card-static p-6 sm:p-8">
        <div class="pb-5 border-b border-[#d1d7dc]">
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded text-xs font-bold uppercase tracking-wider bg-[#f3e8ff] text-[#5624d0]">
                    🌟 Chu trình 4 Kỹ năng (Nghe - Nói - Đọc - Viết)
                </span>
                <span class="text-xs text-[#6a6f73]">
                    • Cấp độ: <strong class="text-[#1c1d1f]"><?= htmlspecialchars($lesson['ten_cap_do']) ?></strong>
                </span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#1c1d1f] tracking-tight">
                <?= htmlspecialchars($lesson['ten_bai_hoc']) ?>
            </h1>
            <?php if (!empty($lesson['noi_dung'])): ?>
                <p class="text-xs sm:text-sm text-[#6a6f73] mt-1.5 leading-relaxed">
                    <?= htmlspecialchars($lesson['noi_dung']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- 1. BẢNG TỪ VỰNG CHỦ ĐỀ & FLASHCARDS -->
        <div class="mt-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-extrabold text-[#1c1d1f] flex items-center gap-2">
                    <span>📚</span> 1. Từ vựng & Mẫu câu nòng cốt của Chủ đề (<?= count($vocabularies) ?> từ)
                </h3>
                <span class="text-xs text-[#6a6f73] italic">Click loa 🔊 để nghe phát âm mẫu</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <?php foreach ($vocabularies as $idx => $v): ?>
                    <div class="p-3.5 bg-[#f7f9fa] rounded-xl border border-[#d1d7dc] hover:border-[#1c1d1f] hover:bg-white transition-all group flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#6a6f73]"><?= $idx + 1 ?>.</span>
                                <h4 class="text-sm font-extrabold text-[#1c1d1f] group-hover:text-[#5624d0] truncate transition-colors">
                                    <?= htmlspecialchars($v['tu_vung']) ?>
                                </h4>
                            </div>
                            <?php if (!empty($v['phien_am'])): ?>
                                <span class="text-[11px] text-[#6a6f73] font-mono block pl-4"><?= htmlspecialchars($v['phien_am']) ?></span>
                            <?php endif; ?>
                            <span class="text-xs text-emerald-700 font-bold block pl-4 mt-0.5"><?= htmlspecialchars($v['nghia_tieng_viet']) ?></span>
                        </div>

                        <button type="button" onclick="speakText('<?= addslashes($v['tu_vung']) ?>', '<?= $langSpeechCode ?>')" 
                                title="Bấm nghe phát âm"
                                class="w-10 h-10 rounded-xl bg-white hover:bg-[#5624d0] hover:text-white text-[#1c1d1f] border border-[#d1d7dc] font-bold transition flex items-center justify-center shrink-0 text-base active:scale-95">
                            🔊
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 2. ĐẤU TRƯỜNG THỰC HÀNH 4 KỸ NĂNG (4-SKILL INTERACTIVE PIPELINE) -->
    <div id="practice-arena" class="udemy-card-static p-6 sm:p-8">
        <!-- Progress Steps Indicator -->
        <div class="mb-6 pb-5 border-b border-[#d1d7dc]">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-extrabold text-[#1c1d1f] uppercase tracking-wider">
                    🎯 Tiến trình 4 Kỹ năng của bạn:
                </span>
                <span id="arena-current-step-label" class="text-xs font-extrabold text-[#5624d0]">
                    Vòng 1 / 4: 🎧 Kỹ năng Nghe
                </span>
            </div>

            <!-- 4-Pill Step Bar -->
            <div class="grid grid-cols-4 gap-2">
                <div id="step-pill-1" class="h-2 rounded-full bg-[#5624d0] transition-all"></div>
                <div id="step-pill-2" class="h-2 rounded-full bg-[#e4e8eb] transition-all"></div>
                <div id="step-pill-3" class="h-2 rounded-full bg-[#e4e8eb] transition-all"></div>
                <div id="step-pill-4" class="h-2 rounded-full bg-[#e4e8eb] transition-all"></div>
            </div>
        </div>

        <!-- Live Lesson Progress Resume Banner (If user left and returned) -->
        <div id="lesson-resume-banner" class="hidden mb-5 p-3.5 bg-[#f3e8ff]/60 border border-[#e9d5ff] rounded-xl flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#1c1d1f] transition-all">
            <div class="flex items-center gap-2.5">
                <span class="text-base">🔄</span>
                <span id="lesson-resume-text">Hệ thống đã tự động khôi phục bài học dở của bạn.</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="resetProgressToStart()" class="udemy-btn-secondary px-3 py-1.5 text-xs font-bold">
                    Học lại từ đầu ↺
                </button>
                <button type="button" onclick="document.getElementById('lesson-resume-banner').remove()" class="text-[#6a6f73] hover:text-[#1c1d1f] px-1 font-bold">
                    ✕
                </button>
            </div>
        </div>

        <!-- ==================== VÒNG 1: KỸ NĂNG NGHE (PHƯƠNG ÁN 1) ==================== -->
        <div id="stage-listening" class="space-y-6">
            <div class="text-center max-w-lg mx-auto">
                <span class="px-3 py-1 rounded text-xs font-bold bg-[#f3e8ff] text-[#5624d0]">
                    🎧 VÒNG 1: LUYỆN TAI NGHE BẢN XỨ (AUDIO QUIZ)
                </span>
                <h3 class="text-lg font-extrabold text-[#1c1d1f] mt-2">Bấm nghe âm thanh và chọn từ đúng</h3>
                <p class="text-xs text-[#6a6f73]">Rèn luyện phản xạ nhận diện âm thanh của từ vựng vừa học.</p>
            </div>

            <div class="max-w-md mx-auto p-6 bg-[#f7f9fa] rounded-2xl border border-[#d1d7dc] text-center space-y-5">
                <div>
                    <button type="button" id="btn-play-listening" onclick="playCurrentListeningWord()" 
                            class="w-20 h-20 rounded-2xl bg-[#5624d0] hover:bg-[#401b9c] text-white text-3xl font-bold transition shadow-md active:scale-95 inline-flex items-center justify-center animate-pulse">
                        🔊
                    </button>
                    <span class="block text-xs text-[#5624d0] font-bold mt-2">Bấm để nghe âm thanh</span>
                    <span id="listen-counter" class="text-[11px] text-[#6a6f73] block mt-0.5">Câu 1 / <?= count($vocabularies) ?></span>
                </div>

                <!-- 4 Thẻ phương án lựa chọn -->
                <div id="listen-options-grid" class="grid grid-cols-2 gap-2.5 pt-2">
                    <!-- Sẽ được sinh động bằng JS -->
                </div>

                <div id="listen-feedback" class="text-xs font-bold min-h-[20px] transition-all"></div>
            </div>
        </div>

        <!-- ==================== VÒNG 2: KỸ NĂNG NÓI (MICRO AI) ==================== -->
        <div id="stage-speaking" class="hidden space-y-6">
            <div class="text-center max-w-lg mx-auto">
                <span class="px-3 py-1 rounded text-xs font-bold bg-[#eceb98] text-[#3d3c0a]">
                    🗣️ VÒNG 2: THỰC HÀNH PHÁT ÂM QUA MICRO (AI SPEECH)
                </span>
                <h3 class="text-lg font-extrabold text-[#1c1d1f] mt-2">Nghe mẫu rồi bấm Micro phát âm</h3>
                <p class="text-xs text-[#6a6f73]">Hệ thống AI sẽ nhận diện giọng nói và chấm điểm độ chính xác.</p>
            </div>

            <div class="max-w-md mx-auto p-6 bg-[#f7f9fa] rounded-2xl border border-[#d1d7dc] text-center space-y-5">
                <div>
                    <span id="speaking-counter" class="text-[11px] text-[#6a6f73] block mb-1">Từ 1 / <?= count($vocabularies) ?></span>
                    <h2 id="speaking-target-word" class="text-2xl font-extrabold text-[#1c1d1f]">Hello</h2>
                    <p id="speaking-target-ipa" class="text-xs text-[#6a6f73] font-mono mt-0.5">/həˈloʊ/</p>
                    <p id="speaking-target-mean" class="text-xs text-emerald-700 font-bold mt-1">Xin chào</p>
                </div>

                <div class="flex items-center justify-center gap-3">
                    <button type="button" onclick="speakCurrentSpeakingWord()" class="udemy-btn-secondary px-4 py-2 text-xs font-bold flex items-center gap-1.5">
                        <span>🔊</span> Nghe mẫu
                    </button>
                    <button type="button" id="btn-mic" onclick="toggleMicrophone()" class="px-6 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-md transition shadow-sm flex items-center gap-2 active:scale-95">
                        <span id="mic-icon">🎙️</span> <span id="mic-label">Bấm Micro để nói</span>
                    </button>
                </div>

                <div id="speaking-result" class="p-3 bg-white rounded-xl border border-[#d1d7dc] text-xs text-[#6a6f73] min-h-[44px] flex items-center justify-center">
                    Bấm nút Micro màu đỏ và đọc to từ trên.
                </div>

                <button type="button" id="btn-next-speaking" onclick="nextSpeakingWord()" class="hidden udemy-btn-purple px-6 py-2.5 text-xs font-bold">
                    Từ tiếp theo ➔
                </button>
            </div>
        </div>

        <!-- ==================== VÒNG 3: KỸ NĂNG ĐỌC (MINI-GAME GHÉP TỪ 2 CỘT) ==================== -->
        <div id="stage-reading" class="hidden space-y-6">
            <div class="text-center max-w-lg mx-auto">
                <span class="px-3 py-1 rounded text-xs font-bold bg-[#f3e8ff] text-[#5624d0]">
                    📖 VÒNG 3: MINI-GAME GHÉP THẺ TỪ 2 CỘT (MATCHING GAME)
                </span>
                <h3 class="text-lg font-extrabold text-[#1c1d1f] mt-2">Ghép từ Ngoại ngữ với nghĩa Tiếng Việt</h3>
                <p class="text-xs text-[#6a6f73]">Chọn 1 thẻ ngoại ngữ rồi chọn nghĩa tiếng Việt tương ứng. Nếu đúng 2 thẻ sẽ mờ đi!</p>
            </div>

            <div class="max-w-2xl mx-auto p-6 bg-[#f7f9fa] rounded-2xl border border-[#d1d7dc]">
                <div class="grid grid-cols-2 gap-4 sm:gap-6">
                    <!-- Cột Ngoại Ngữ -->
                    <div>
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-[#5624d0] mb-2 text-center">
                            🌐 Từ Ngoại Ngữ
                        </span>
                        <div id="reading-col-en" class="space-y-2"></div>
                    </div>

                    <!-- Cột Tiếng Việt -->
                    <div>
                        <span class="block text-xs font-extrabold uppercase tracking-wider text-emerald-700 mb-2 text-center">
                            🇻🇳 Nghĩa Tiếng Việt
                        </span>
                        <div id="reading-col-vi" class="space-y-2"></div>
                    </div>
                </div>

                <div id="reading-feedback" class="text-center text-xs font-bold mt-4 min-h-[24px]"></div>
            </div>
        </div>

        <!-- ==================== VÒNG 4: KỸ NĂNG VIẾT (NHẬP TỪ THEO NGHĨA VIỆT) ==================== -->
        <div id="stage-writing" class="hidden space-y-6">
            <div class="text-center max-w-lg mx-auto">
                <span class="px-3 py-1 rounded text-xs font-bold bg-emerald-100 text-emerald-800">
                    ✍️ VÒNG 4: THỬ THÁCH VIẾT CHÍNH TẢ & GHI NHỚ
                </span>
                <h3 class="text-lg font-extrabold text-[#1c1d1f] mt-2">Nhìn nghĩa Tiếng Việt và gõ từ Ngoại ngữ</h3>
                <p class="text-xs text-[#6a6f73]">Khắc sâu trí nhớ chính tả và mặt chữ ngoại ngữ.</p>
            </div>

            <div class="max-w-md mx-auto p-6 bg-[#f7f9fa] rounded-2xl border border-[#d1d7dc] text-center space-y-4">
                <span id="writing-counter" class="text-[11px] text-[#6a6f73] block">Câu 1 / <?= count($vocabularies) ?></span>
                
                <div class="p-4 bg-white rounded-xl border border-[#d1d7dc]">
                    <span class="text-xs text-[#6a6f73] uppercase block font-bold mb-1">Nghĩa Tiếng Việt:</span>
                    <h2 id="writing-prompt-mean" class="text-xl font-extrabold text-[#1c1d1f]">Xin chào</h2>
                </div>

                <div class="space-y-2.5">
                    <input type="text" id="writing-input" autocomplete="off"
                           placeholder="Gõ từ ngoại ngữ tương ứng tại đây..."
                           class="udemy-input w-full px-4 py-2.5 text-sm font-bold text-center">
                    <div class="flex items-center justify-between gap-2">
                        <button type="button" onclick="giveWritingHint()" class="text-xs text-[#b4690e] font-bold hover:underline">
                            💡 Gợi ý chữ cái đầu
                        </button>
                        <button type="button" onclick="checkWritingAnswer()" class="udemy-btn-purple px-6 py-2 font-bold text-xs">
                            Kiểm tra ➔
                        </button>
                    </div>
                </div>

                <div id="writing-feedback" class="text-xs font-bold min-h-[22px]"></div>
            </div>
        </div>

        <!-- ==================== VÒNG 5: TỔNG KẾT & HOÀN THÀNH ==================== -->
        <div id="stage-completed" class="hidden text-center space-y-6 py-4">
            <div class="w-20 h-20 bg-emerald-100 text-emerald-700 rounded-2xl flex items-center justify-center text-4xl mx-auto border border-emerald-200">
                🎉
            </div>
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700 block mb-1">XUẤT SẮC!</span>
                <h2 class="text-2xl font-extrabold text-[#1c1d1f]">Bạn đã hoàn thành trọn vẹn 4 Kỹ năng!</h2>
                <p class="text-xs text-[#6a6f73] mt-1 max-w-md mx-auto">
                    Bạn đã vượt qua chu trình Nghe, Nói, Đọc, Viết của chủ đề <strong class="text-[#1c1d1f]">"<?= htmlspecialchars($lesson['ten_bai_hoc']) ?>"</strong>.
                </p>
            </div>

            <!-- 4 Skill Badges summary -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-lg mx-auto">
                <div class="p-3 bg-white rounded-xl border border-emerald-300">
                    <span class="text-lg block">🎧</span>
                    <span class="text-xs font-bold text-[#1c1d1f] block">Nghe hiểu</span>
                    <span class="text-[11px] text-emerald-700 font-bold">Hoàn thành ✓</span>
                </div>
                <div class="p-3 bg-white rounded-xl border border-emerald-300">
                    <span class="text-lg block">🗣️</span>
                    <span class="text-xs font-bold text-[#1c1d1f] block">Phát âm</span>
                    <span class="text-[11px] text-emerald-700 font-bold">Chuẩn âm ✓</span>
                </div>
                <div class="p-3 bg-white rounded-xl border border-emerald-300">
                    <span class="text-lg block">📖</span>
                    <span class="text-xs font-bold text-[#1c1d1f] block">Đọc ghép từ</span>
                    <span class="text-[11px] text-emerald-700 font-bold">Khớp 100% ✓</span>
                </div>
                <div class="p-3 bg-white rounded-xl border border-emerald-300">
                    <span class="text-lg block">✍️</span>
                    <span class="text-xs font-bold text-[#1c1d1f] block">Viết chính tả</span>
                    <span class="text-[11px] text-emerald-700 font-bold">Chính xác ✓</span>
                </div>
            </div>

            <?php if ($isTeacher): ?>
                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="index.php?action=edit_lesson&id=<?= $lesson['id'] ?>" class="udemy-btn-purple px-6 py-2.5 font-bold text-xs inline-flex items-center gap-1.5">
                        <span>✏️</span> Chỉnh sửa bài học này
                    </a>
                    <a href="index.php?action=teacher_lessons" class="udemy-btn-secondary px-5 py-2.5 font-bold text-xs">
                        ← Quay lại danh sách bài học
                    </a>
                </div>
            <?php else: ?>
                <!-- Complete and Return Button -->
                <form action="index.php?action=complete_lesson" method="POST" onsubmit="clearLessonProgress()" class="pt-4">
                    <input type="hidden" name="lesson_id" value="<?= $lesson['id'] ?>">
                    <button type="submit" class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-sm transition shadow-sm inline-flex items-center gap-2">
                        <span>✓</span> Hoàn thành bài học & Cập nhật tiến độ
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Dữ liệu từ vựng chủ đề truyền từ backend
const rawVocabs = <?= json_encode($vocabularies, JSON_UNESCAPED_UNICODE) ?>;
const speechLang = "<?= $langSpeechCode ?>";
const LESSON_ID = <?= (int)$lesson['id'] ?>;
const USER_ID = <?= (int)($currentUser['id'] ?? 0) ?>;
const PROGRESS_KEY = `elearning_lesson_progress_${LESSON_ID}_${USER_ID}`;

// State
let currentStage = 1; // 1: Nghe, 2: Nói, 3: Đọc, 4: Viết, 5: Xong

// 1. Phục vụ Kỹ năng Nghe
let listenIndex = 0;
let currentListenTarget = null;

// 2. Phục vụ Kỹ năng Nói
let speakIndex = 0;
let recognition = null;
let isRecording = false;

// 3. Phục vụ Kỹ năng Đọc (Matching)
let selectedEnCard = null;
let selectedViCard = null;
let matchedCount = 0;

// 4. Phục vụ Kỹ năng Viết
let writeIndex = 0;

// ================= GHI NHỚ TIẾN TRÌNH HỌC TẬP (AUTO-RESUME KHI OUT RA VÀO LẠI) =================
function saveLessonProgress(stage, data = {}) {
    try {
        const payload = {
            stage: stage,
            listenIndex: typeof data.listenIndex !== 'undefined' ? data.listenIndex : listenIndex,
            speakIndex: typeof data.speakIndex !== 'undefined' ? data.speakIndex : speakIndex,
            writeIndex: typeof data.writeIndex !== 'undefined' ? data.writeIndex : writeIndex,
            savedAt: new Date().toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' })
        };
        localStorage.setItem(PROGRESS_KEY, JSON.stringify(payload));
    } catch (e) {}
}

function clearLessonProgress() {
    try {
        localStorage.removeItem(PROGRESS_KEY);
    } catch (e) {}
}

function showStage(stageNum) {
    currentStage = stageNum;
    const stages = ['listening', 'speaking', 'reading', 'writing', 'completed'];
    stages.forEach((name, idx) => {
        const el = document.getElementById(`stage-${name}`);
        if (el) {
            if (idx + 1 === stageNum) {
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        }
    });

    const labels = {
        1: "Vòng 1 / 4: 🎧 Kỹ năng Nghe",
        2: "Vòng 2 / 4: 🗣️ Kỹ năng Nói",
        3: "Vòng 3 / 4: 📖 Kỹ năng Đọc (Mini-game Ghép 2 cột)",
        4: "Vòng 4 / 4: ✍️ Kỹ năng Viết (Chính tả)",
        5: "🎉 Hoàn thành xuất sắc 4 Kỹ năng!"
    };
    updateStepBar(stageNum, labels[stageNum] || "");
}

function restoreLessonProgress() {
    try {
        const savedRaw = localStorage.getItem(PROGRESS_KEY);
        if (!savedRaw) return false;
        const saved = JSON.parse(savedRaw);
        if (!saved || !saved.stage) return false;

        if (saved.stage === 2) {
            speakIndex = Math.min(saved.speakIndex || 0, rawVocabs.length - 1);
            showStage(2);
            initSpeakingStage(speakIndex);
            showResumeBanner("🗣️ Kỹ năng Nói", speakIndex + 1, rawVocabs.length);
            return true;
        } else if (saved.stage === 3) {
            showStage(3);
            initReadingStage();
            showResumeBanner("📖 Kỹ năng Đọc (Mini-game)", 1, 1);
            return true;
        } else if (saved.stage === 4) {
            writeIndex = Math.min(saved.writeIndex || 0, rawVocabs.length - 1);
            showStage(4);
            initWritingStage(writeIndex);
            showResumeBanner("✍️ Kỹ năng Viết", writeIndex + 1, rawVocabs.length);
            return true;
        } else if (saved.stage === 5) {
            showStage(5);
            return true;
        } else if (saved.stage === 1 && saved.listenIndex > 0) {
            listenIndex = Math.min(saved.listenIndex, rawVocabs.length - 1);
            showStage(1);
            initListeningStage(listenIndex);
            showResumeBanner("🎧 Kỹ năng Nghe", listenIndex + 1, rawVocabs.length);
            return true;
        }
    } catch (e) {
        console.error("Lỗi khôi phục tiến trình:", e);
    }
    return false;
}

function showResumeBanner(skillLabel, cur, total) {
    const banner = document.getElementById('lesson-resume-banner');
    const textEl = document.getElementById('lesson-resume-text');
    if (banner && textEl) {
        textEl.innerHTML = `Hệ thống đã tự động ghi nhớ và khôi phục bài học của bạn tại <strong>${skillLabel} (Từ ${cur}/${total})</strong>.`;
        banner.classList.remove('hidden');
    }
}

function resetProgressToStart() {
    clearLessonProgress();
    listenIndex = 0;
    speakIndex = 0;
    writeIndex = 0;
    const banner = document.getElementById('lesson-resume-banner');
    if (banner) banner.classList.add('hidden');
    showStage(1);
    initListeningStage(0);
}

document.addEventListener("DOMContentLoaded", function() {
    const resumed = restoreLessonProgress();
    if (!resumed) {
        initListeningStage(0);
    }
});

function scrollToPractice() {
    document.getElementById('practice-arena').scrollIntoView({ behavior: 'smooth' });
}

// ================= NATIVE TEXT-TO-SPEECH (LOA PHÁT ÂM) =================
function speakText(text, lang = speechLang) {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = lang;
        utterance.rate = 0.85; // Tốc độ chuẩn sư phạm
        window.speechSynthesis.speak(utterance);
    } else {
        alert("Trình duyệt không hỗ trợ Web Speech Synthesis.");
    }
}

// ================= STAGE 1: NGHE (PHƯƠNG ÁN 1) =================
function initListeningStage(startIndex = 0) {
    if (!rawVocabs || rawVocabs.length === 0) return;
    listenIndex = startIndex || 0;
    loadListeningQuestion();
}

function loadListeningQuestion() {
    if (listenIndex >= rawVocabs.length) {
        // Hoàn thành vòng Nghe -> Chuyển sang Nói
        finishStage1();
        return;
    }

    currentListenTarget = rawVocabs[listenIndex];
    document.getElementById('listen-counter').innerText = `Câu ${listenIndex + 1} / ${rawVocabs.length}`;
    document.getElementById('listen-feedback').innerText = '';

    // Tự động phát âm lần đầu cho học viên nghe
    setTimeout(() => {
        playCurrentListeningWord();
    }, 300);

    // Chuẩn bị 4 phương án (1 đúng + 3 sai ngẫu nhiên)
    const options = [currentListenTarget.tu_vung];
    const otherWords = rawVocabs.filter(v => v.tu_vung !== currentListenTarget.tu_vung).map(v => v.tu_vung);
    shuffleArray(otherWords);

    for (let i = 0; i < Math.min(3, otherWords.length); i++) {
        options.push(otherWords[i]);
    }
    // Nếu chưa đủ 4 phương án thì lấy từ kho phụ
    const fallbackWords = ['Friend', 'Family', 'Country', 'Number', 'Color', 'Apple'];
    for (let f of fallbackWords) {
        if (options.length >= 4) break;
        if (!options.includes(f)) options.push(f);
    }
    shuffleArray(options);

    const grid = document.getElementById('listen-options-grid');
    grid.innerHTML = '';
    options.forEach(opt => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = "p-3 bg-white hover:bg-[#5624d0] hover:text-white text-[#1c1d1f] font-bold rounded-xl border border-[#d1d7dc] transition text-xs active:scale-95 text-center truncate";
        btn.innerText = opt;
        btn.onclick = () => checkListeningAnswer(opt, btn);
        grid.appendChild(btn);
    });
}

function playCurrentListeningWord() {
    if (currentListenTarget) {
        speakText(currentListenTarget.tu_vung, speechLang);
    }
}

function checkListeningAnswer(selectedWord, btnEl) {
    const fb = document.getElementById('listen-feedback');
    if (selectedWord === currentListenTarget.tu_vung) {
        btnEl.className = "p-3 bg-emerald-600 text-white font-bold rounded-xl border border-emerald-600 shadow-sm text-xs text-center scale-105 transition-transform";
        fb.innerHTML = `<span class="text-emerald-700">✓ Chính xác! "${currentListenTarget.tu_vung}" nghĩa là "${currentListenTarget.nghia_tieng_viet}".</span>`;
        // Khóa các nút
        document.querySelectorAll('#listen-options-grid button').forEach(b => b.disabled = true);
        setTimeout(() => {
            listenIndex++;
            saveLessonProgress(1, { listenIndex: listenIndex });
            loadListeningQuestion();
        }, 800);
    } else {
        btnEl.className = "p-3 bg-rose-50 text-rose-700 font-bold rounded-xl border border-rose-300 text-xs text-center";
        fb.innerHTML = `<span class="text-rose-600">✕ Chưa chính xác! Hãy bấm loa nghe lại nhé.</span>`;
        setTimeout(() => {
            btnEl.className = "p-3 bg-white hover:bg-[#5624d0] hover:text-white text-[#1c1d1f] font-bold rounded-xl border border-[#d1d7dc] transition text-xs text-center";
        }, 1000);
    }
}

function finishStage1() {
    // Chuyển sang Stage 2: Nói
    saveLessonProgress(2, { speakIndex: 0 });
    showStage(2);
    initSpeakingStage(0);
}

// ================= STAGE 2: NÓI (MICRO AI PHÂN TÍCH PHÁT ÂM) =================
let speakAttempts = 0;

function initSpeakingStage(startIndex = 0) {
    speakIndex = startIndex || 0;
    speakAttempts = 0;
    loadSpeakingWord();
}

function loadSpeakingWord() {
    if (speakIndex >= rawVocabs.length) {
        finishStage2();
        return;
    }
    speakAttempts = 0;
    const current = rawVocabs[speakIndex];
    document.getElementById('speaking-counter').innerText = `Từ ${speakIndex + 1} / ${rawVocabs.length}`;
    document.getElementById('speaking-target-word').innerText = current.tu_vung;
    document.getElementById('speaking-target-ipa').innerText = current.phien_am || '';
    document.getElementById('speaking-target-mean').innerText = current.nghia_tieng_viet;
    document.getElementById('speaking-result').innerHTML = `
        <div class="text-slate-500 text-xs">
            Bấm nút <strong class="text-rose-500 font-bold">Bấm Micro để nói</strong> màu đỏ và đọc to từ trên.
        </div>
    `;
    document.getElementById('btn-next-speaking').classList.add('hidden');
    updateMicButtonUI(false);
}

function speakCurrentSpeakingWord() {
    const current = rawVocabs[speakIndex];
    if (current) speakText(current.tu_vung, speechLang);
}

function updateMicButtonUI(recording) {
    const btn = document.getElementById('btn-mic');
    const label = document.getElementById('mic-label');
    const icon = document.getElementById('mic-icon');
    if (!btn || !label) return;

    if (recording) {
        btn.className = "px-6 py-2.5 bg-rose-600 text-white font-bold text-xs rounded-xl transition shadow-md flex items-center gap-2 animate-pulse ring-4 ring-rose-300";
        label.innerText = "Đang thu âm...";
        if (icon) icon.innerText = "🔴";
    } else {
        btn.className = "px-6 py-2.5 bg-rose-500 hover:bg-rose-600 text-white font-bold text-xs rounded-xl transition shadow-sm flex items-center gap-2 active:scale-95";
        label.innerText = "Bấm Micro để nói";
        if (icon) icon.innerText = "🎙️";
    }
}

function toggleMicrophone() {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) {
        document.getElementById('speaking-result').innerHTML = `
            <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-center text-xs text-amber-800">
                Trình duyệt hiện tại chưa hỗ trợ nhận diện giọng nói Web Speech. Bạn nên sử dụng trình duyệt <strong>Google Chrome</strong> hoặc <strong>Microsoft Edge</strong>.
                <div class="mt-2">
                    <button type="button" onclick="allowSkipSpeaking()" class="underline font-bold text-pastel-ocean">Bỏ qua để tiếp tục</button>
                </div>
            </div>
        `;
        return;
    }

    if (isRecording) {
        if (recognition) {
            try { recognition.stop(); } catch(e) {}
        }
        isRecording = false;
        updateMicButtonUI(false);
        return;
    }

    try {
        recognition = new SpeechRecognition();
        recognition.lang = speechLang;
        recognition.interimResults = false;
        recognition.maxAlternatives = 1;

        recognition.onstart = function() {
            isRecording = true;
            updateMicButtonUI(true);
            document.getElementById('speaking-result').innerHTML = `
                <div class="p-3 bg-sky-50 border border-sky-200 rounded-xl text-center text-xs text-sky-800 animate-pulse flex items-center justify-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-500 animate-ping"></span>
                    <span>Đang lắng nghe... Hãy đọc to và rõ ràng vào Micro ngay bây giờ!</span>
                </div>
            `;
        };

        recognition.onresult = function(event) {
            if (event.results && event.results[0] && event.results[0][0]) {
                const transcript = event.results[0][0].transcript;
                evaluateSpeech(transcript);
            }
        };

        recognition.onerror = function(event) {
            isRecording = false;
            updateMicButtonUI(false);
            if (event.error === 'not-allowed') {
                document.getElementById('speaking-result').innerHTML = `
                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-center text-xs text-rose-700">
                        🚫 Quyền truy cập Micro bị chặn. Vui lòng bấm biểu tượng ổ khóa hoặc camera trên thanh địa chỉ của trình duyệt để cấp quyền Microphone.
                    </div>
                `;
            } else if (event.error === 'no-speech') {
                document.getElementById('speaking-result').innerHTML = `
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-center text-xs text-amber-800">
                        🔇 Chưa nghe thấy giọng nói. Hãy bấm Micro và đọc to, rõ ràng hơn nhé!
                    </div>
                `;
            } else {
                document.getElementById('speaking-result').innerHTML = `
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-center text-xs text-amber-800">
                        Chưa thu được âm thanh (${event.error}). Vui lòng bấm Micro để đọc lại.
                    </div>
                `;
            }
        };

        recognition.onend = function() {
            isRecording = false;
            updateMicButtonUI(false);
        };

        recognition.start();
    } catch (e) {
        console.error(e);
        isRecording = false;
        updateMicButtonUI(false);
    }
}

// Thuật toán đo khoảng cách Levenshtein giữa 2 chuỗi
function levenshteinDistance(a, b) {
    const matrix = [];
    for (let i = 0; i <= b.length; i++) matrix[i] = [i];
    for (let j = 0; j <= a.length; j++) matrix[0][j] = j;
    for (let i = 1; i <= b.length; i++) {
        for (let j = 1; j <= a.length; j++) {
            if (b.charAt(i - 1) === a.charAt(j - 1)) {
                matrix[i][j] = matrix[i - 1][j - 1];
            } else {
                matrix[i][j] = Math.min(
                    matrix[i - 1][j - 1] + 1, // thay thế
                    matrix[i][j - 1] + 1,     // chèn
                    matrix[i - 1][j] + 1      // xóa
                );
            }
        }
    }
    return matrix[b.length][a.length];
}

function normalizeSpeechText(text) {
    if (!text) return '';
    return text.toLowerCase()
        .replace(/[.,\/#!$%\^&\*;:{}=\-_`~()?"'–—]/g, '')
        .replace(/\s+/g, ' ')
        .trim();
}

function calculateSpeechScore(targetRaw, spokenRaw) {
    const target = normalizeSpeechText(targetRaw);
    const spoken = normalizeSpeechText(spokenRaw);

    if (!spoken || !target) return 0;
    if (spoken === target) return 100;

    // So khớp trực tiếp khi bỏ toàn bộ dấu cách (phục vụ tiếng Trung, Nhật, Hàn hoặc từ ghép)
    const targetNoSpace = target.replace(/\s+/g, '');
    const spokenNoSpace = spoken.replace(/\s+/g, '');
    if (targetNoSpace === spokenNoSpace) return 100;

    // 1. Tính độ tương đồng trên toàn chuỗi
    const maxLen = Math.max(target.length, spoken.length);
    const dist = levenshteinDistance(target, spoken);
    const fullSim = maxLen > 0 ? Math.max(0, Math.round(((maxLen - dist) / maxLen) * 100)) : 0;

    // 2. Phân tích theo từng từ đơn (token)
    const targetTokens = target.split(' ').filter(Boolean);
    const spokenTokens = spoken.split(' ').filter(Boolean);

    if (targetTokens.length === 1) {
        let bestTokenSim = 0;
        spokenTokens.forEach(st => {
            const tLen = Math.max(st.length, targetTokens[0].length);
            const tDist = levenshteinDistance(st, targetTokens[0]);
            const sim = Math.max(0, Math.round(((tLen - tDist) / tLen) * 100));
            if (sim > bestTokenSim) bestTokenSim = sim;
        });

        let penalty = 0;
        if (spokenTokens.length > 2) {
            penalty = Math.min(20, (spokenTokens.length - 1) * 5);
        }
        return Math.max(0, Math.max(fullSim, bestTokenSim - penalty));
    } else {
        let totalTokenScore = 0;
        targetTokens.forEach(tt => {
            let bestMatch = 0;
            spokenTokens.forEach(st => {
                const tLen = Math.max(st.length, tt.length);
                const tDist = levenshteinDistance(st, tt);
                const sim = Math.max(0, Math.round(((tLen - tDist) / tLen) * 100));
                if (sim > bestMatch) bestMatch = sim;
            });
            totalTokenScore += bestMatch;
        });
        const tokenAvg = Math.round(totalTokenScore / targetTokens.length);
        return Math.max(fullSim, tokenAvg);
    }
}

function escapeHtml(text) {
    if (!text) return '';
    return text.toString()
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function evaluateSpeech(spokenText) {
    const current = rawVocabs[speakIndex];
    const targetWord = current.tu_vung;
    const score = calculateSpeechScore(targetWord, spokenText);
    const resultBox = document.getElementById('speaking-result');
    const nextBtn = document.getElementById('btn-next-speaking');

    speakAttempts++;

    if (score >= 75) {
        // ĐẠT CHUẨN (75% - 100%)
        resultBox.innerHTML = `
            <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-center space-y-1 transition-all">
                <span class="text-emerald-700 font-bold block text-sm">🎉 Xuất sắc! Phát âm chuẩn xác (${score}%)</span>
                <span class="text-[11px] text-emerald-800 block">
                    Bạn vừa phát âm: "<strong>${escapeHtml(spokenText)}</strong>"
                </span>
                <span class="text-[11px] text-emerald-600 font-medium block">
                    ✓ Độ chuẩn xác âm tiết đạt yêu cầu. Hãy tiếp tục!
                </span>
            </div>
        `;
        nextBtn.classList.remove('hidden');
        nextBtn.focus();
    } else if (score >= 50) {
        // GẦN ĐÚNG (50% - 74%) -> CẦN LUYỆN LẠI
        resultBox.innerHTML = `
            <div class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-center space-y-1 transition-all">
                <span class="text-amber-800 font-bold block text-sm">⚠️ Gần đúng (${score}%) - Hãy thử lại!</span>
                <span class="text-[11px] text-amber-900 block">
                    Hệ thống nhận diện bạn đọc: "<strong>${escapeHtml(spokenText)}</strong>"
                </span>
                <span class="text-[11px] text-amber-700 block">
                    Chưa chuẩn xác âm của từ "<strong>${escapeHtml(targetWord)}</strong>" (${escapeHtml(current.phien_am || '')}).
                </span>
                <span class="text-[11px] text-slate-500 block mt-1">
                    💡 Hãy bấm nút <strong>🔊 Nghe mẫu</strong> bên trên để nghe lại rồi đọc to vào Micro nhé!
                </span>
                ${speakAttempts >= 3 ? `
                    <div class="pt-2 border-t border-amber-200 mt-2">
                        <button type="button" onclick="allowSkipSpeaking()" class="text-xs text-amber-800 hover:text-pastel-ocean underline font-medium">
                            Bạn gặp khó khăn về âm thanh/Micro? Bấm vào đây để bỏ qua từ này ➔
                        </button>
                    </div>
                ` : ''}
            </div>
        `;
        nextBtn.classList.add('hidden');
    } else {
        // PHÁT ÂM SAI / DƯỚI 50% (ví dụ: Hello nói thành Hitler) -> KHÔNG ĐẠT
        resultBox.innerHTML = `
            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-center space-y-1 transition-all">
                <span class="text-rose-700 font-bold block text-sm">❌ Chưa chính xác (${score}%)</span>
                <span class="text-[11px] text-rose-800 block">
                    Hệ thống nhận diện: "<strong>${escapeHtml(spokenText)}</strong>" (Khác biệt so với "<strong>${escapeHtml(targetWord)}</strong>")
                </span>
                <span class="text-[11px] text-slate-500 block">
                    Từ cần phát âm là: "<strong>${escapeHtml(targetWord)}</strong>" (${escapeHtml(current.phien_am || '')} - ${escapeHtml(current.nghia_tieng_viet)}).
                </span>
                <span class="text-[11px] text-rose-600 font-semibold block mt-1">
                    Vui lòng bấm <strong>🔊 Nghe mẫu</strong> để luyện và bấm Micro phát âm lại.
                </span>
                ${speakAttempts >= 3 ? `
                    <div class="pt-2 border-t border-rose-200 mt-2">
                        <button type="button" onclick="allowSkipSpeaking()" class="text-xs text-rose-700 hover:text-pastel-ocean underline font-medium">
                            Bạn gặp sự cố Micro? Bấm vào đây để bỏ qua từ này ➔
                        </button>
                    </div>
                ` : ''}
            </div>
        `;
        nextBtn.classList.add('hidden');
    }
}

function allowSkipSpeaking() {
    const nextBtn = document.getElementById('btn-next-speaking');
    nextBtn.classList.remove('hidden');
    const resultBox = document.getElementById('speaking-result');
    resultBox.innerHTML = `
        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs text-slate-600">
            Đã mở quyền bỏ qua từ "<strong>${escapeHtml(rawVocabs[speakIndex].tu_vung)}</strong>". Bấm nút bên dưới để sang từ tiếp theo.
        </div>
    `;
}

function nextSpeakingWord() {
    speakIndex++;
    saveLessonProgress(2, { speakIndex: speakIndex });
    loadSpeakingWord();
}

function finishStage2() {
    saveLessonProgress(3, {});
    showStage(3);
    initReadingStage();
}

// ================= STAGE 3: ĐỌC (MINI-GAME GHÉP THẺ 2 CỘT) =================
function initReadingStage() {
    matchedCount = 0;
    selectedEnCard = null;
    selectedViCard = null;
    document.getElementById('reading-feedback').innerText = '';

    // Lấy tối đa 5-6 từ để trò chơi ghép thẻ không quá dài
    const gameItems = rawVocabs.slice(0, 6);

    const enList = gameItems.map(item => ({ id: item.id || item.tu_vung, text: item.tu_vung }));
    const viList = gameItems.map(item => ({ id: item.id || item.tu_vung, text: item.nghia_tieng_viet }));

    shuffleArray(enList);
    shuffleArray(viList);

    const colEn = document.getElementById('reading-col-en');
    const colVi = document.getElementById('reading-col-vi');
    colEn.innerHTML = '';
    colVi.innerHTML = '';

    enList.forEach(item => {
        const card = document.createElement('div');
        card.className = "p-3 bg-white border border-[#d1d7dc] rounded-xl font-bold text-xs text-[#1c1d1f] text-center cursor-pointer hover:border-[#5624d0] hover:bg-[#f3e8ff]/30 transition-all select-none";
        card.innerText = item.text;
        card.dataset.id = item.id;
        card.onclick = () => selectEnCard(card);
        colEn.appendChild(card);
    });

    viList.forEach(item => {
        const card = document.createElement('div');
        card.className = "p-3 bg-white border border-[#d1d7dc] rounded-xl font-bold text-xs text-[#1c1d1f] text-center cursor-pointer hover:border-emerald-600 hover:bg-emerald-50/30 transition-all select-none";
        card.innerText = item.text;
        card.dataset.id = item.id;
        card.onclick = () => selectViCard(card);
        colVi.appendChild(card);
    });
}

function selectEnCard(card) {
    if (card.classList.contains('pointer-events-none')) return;

    if (selectedEnCard) {
        selectedEnCard.classList.remove('ring-2', 'ring-[#5624d0]', 'bg-[#f3e8ff]/40');
    }
    selectedEnCard = card;
    selectedEnCard.classList.add('ring-2', 'ring-[#5624d0]', 'bg-[#f3e8ff]/40');

    checkMatch();
}

function selectViCard(card) {
    if (card.classList.contains('pointer-events-none')) return;

    if (selectedViCard) {
        selectedViCard.classList.remove('ring-2', 'ring-emerald-600', 'bg-emerald-50');
    }
    selectedViCard = card;
    selectedViCard.classList.add('ring-2', 'ring-emerald-600', 'bg-emerald-50');

    checkMatch();
}

function checkMatch() {
    if (!selectedEnCard || !selectedViCard) return;

    const enId = selectedEnCard.dataset.id;
    const viId = selectedViCard.dataset.id;
    const fb = document.getElementById('reading-feedback');

    if (enId === viId) {
        // Đúng cặp!
        selectedEnCard.classList.remove('ring-2', 'ring-[#5624d0]', 'bg-[#f3e8ff]/40');
        selectedViCard.classList.remove('ring-2', 'ring-emerald-600', 'bg-emerald-50');

        selectedEnCard.classList.add('bg-emerald-100', 'text-emerald-800', 'border-emerald-300', 'opacity-40', 'pointer-events-none');
        selectedViCard.classList.add('bg-emerald-100', 'text-emerald-800', 'border-emerald-300', 'opacity-40', 'pointer-events-none');

        fb.innerHTML = `<span class="text-emerald-600 font-bold">✓ Ghép chính xác!</span>`;
        matchedCount++;

        selectedEnCard = null;
        selectedViCard = null;

        const totalPairs = Math.min(6, rawVocabs.length);
        if (matchedCount >= totalPairs) {
            fb.innerHTML = `<span class="text-emerald-700 font-extrabold text-sm animate-pulse">🎉 Xuất sắc! Bạn đã ghép đúng tất cả các cặp từ!</span>`;
            setTimeout(() => {
                finishStage3();
            }, 1000);
        }
    } else {
        // Sai cặp!
        fb.innerHTML = `<span class="text-rose-600 font-bold">✕ Chưa đúng cặp từ, hãy thử lại!</span>`;
        selectedEnCard.classList.add('ring-2', 'ring-rose-400', 'bg-rose-50');
        selectedViCard.classList.add('ring-2', 'ring-rose-400', 'bg-rose-50');

        setTimeout(() => {
            if (selectedEnCard) {
                selectedEnCard.classList.remove('ring-2', 'ring-[#5624d0]', 'ring-rose-400', 'bg-[#f3e8ff]/40', 'bg-rose-50');
                selectedEnCard = null;
            }
            if (selectedViCard) {
                selectedViCard.classList.remove('ring-2', 'ring-emerald-600', 'ring-rose-400', 'bg-emerald-50', 'bg-rose-50');
                selectedViCard = null;
            }
            fb.innerText = '';
        }, 700);
    }
}

function finishStage3() {
    saveLessonProgress(4, { writeIndex: 0 });
    showStage(4);
    initWritingStage(0);
}

// ================= STAGE 4: VIẾT (NHẬP TỪ THEO NGHĨA VIỆT) =================
function initWritingStage(startIndex = 0) {
    writeIndex = startIndex || 0;
    loadWritingQuestion();

    // Lắng nghe phím Enter
    const input = document.getElementById('writing-input');
    if (input && !input.dataset.hasEnterListener) {
        input.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                checkWritingAnswer();
            }
        });
        input.dataset.hasEnterListener = "true";
    }
}

function loadWritingQuestion() {
    if (writeIndex >= rawVocabs.length) {
        finishStage4();
        return;
    }
    const current = rawVocabs[writeIndex];
    document.getElementById('writing-counter').innerText = `Câu ${writeIndex + 1} / ${rawVocabs.length}`;
    document.getElementById('writing-prompt-mean').innerText = current.nghia_tieng_viet;
    const input = document.getElementById('writing-input');
    input.value = '';
    input.focus();
    document.getElementById('writing-feedback').innerText = '';
}

function giveWritingHint() {
    const current = rawVocabs[writeIndex];
    const firstChar = current.tu_vung.charAt(0);
    const fb = document.getElementById('writing-feedback');
    fb.innerHTML = `<span class="text-amber-700">💡 Gợi ý: Bắt đầu bằng chữ cái <strong>"${firstChar}"</strong> (Độ dài: ${current.tu_vung.length} ký tự).</span>`;
}

function checkWritingAnswer() {
    const input = document.getElementById('writing-input');
    const userVal = input.value.trim().toLowerCase();
    const current = rawVocabs[writeIndex];
    const targetVal = current.tu_vung.trim().toLowerCase();
    const fb = document.getElementById('writing-feedback');

    if (userVal === targetVal) {
        fb.innerHTML = `<span class="text-emerald-700 font-bold">✓ Hoàn toàn chính xác! "${current.tu_vung}"</span>`;
        input.classList.add('border-emerald-500', 'bg-emerald-50');
        setTimeout(() => {
            input.classList.remove('border-emerald-500', 'bg-emerald-50');
            writeIndex++;
            saveLessonProgress(4, { writeIndex: writeIndex });
            loadWritingQuestion();
        }, 800);
    } else {
        fb.innerHTML = `<span class="text-rose-600 font-bold">✕ Chưa đúng. Bạn hãy kiểm tra lại từng chữ cái nhé!</span>`;
        input.classList.add('border-rose-400', 'bg-rose-50');
        setTimeout(() => {
            input.classList.remove('border-rose-400', 'bg-rose-50');
        }, 800);
    }
}

function finishStage4() {
    saveLessonProgress(5, {});
    showStage(5);
}

// ================= CẬP NHẬT THANH TIẾN TRÌNH STEP BAR =================
function updateStepBar(step, label) {
    document.getElementById('arena-current-step-label').innerText = label;
    for (let i = 1; i <= 4; i++) {
        const pill = document.getElementById(`step-pill-${i}`);
        if (i < step) {
            pill.className = "h-2 rounded-full bg-emerald-600 transition-all";
        } else if (i === step) {
            pill.className = "h-2 rounded-full bg-[#5624d0] transition-all";
        } else {
            pill.className = "h-2 rounded-full bg-[#e4e8eb] transition-all";
        }
    }
}

function shuffleArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
