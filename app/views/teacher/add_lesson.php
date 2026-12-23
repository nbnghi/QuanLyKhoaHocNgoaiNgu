<?php
$pageTitle = "Soạn bài học theo Chủ đề (Tích hợp 4 kỹ năng)";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full space-y-5">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="index.php?action=teacher_lessons" class="udemy-back-btn group">
            <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
            <span>Quay lại danh sách bài học</span>
        </a>
        
        <!-- Live Auto-Draft Status Bar -->
        <div id="draft-status-bar" class="flex items-center gap-2 px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 rounded-full text-xs font-bold text-emerald-800 transition-all">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="draft-status-text">Đang lưu nháp</span>
            <button type="button" onclick="clearLessonDraft()" title="Xóa dữ liệu nháp đang lưu" class="text-rose-600 hover:text-rose-800 ml-2 font-bold text-xs">
                ✕ Xóa nháp
            </button>
        </div>
    </div>

    <div class="udemy-card-static p-6 sm:p-8">
        <div class="pb-5 mb-6 border-b border-[#d1d7dc] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-2xl">🌟</span>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-[#1c1d1f] tracking-tight">
                        Soạn bài học theo Chủ đề (Tích hợp 4 kỹ năng)
                    </h1>
                </div>
                <p class="text-xs text-[#6a6f73]">
                    Nhập 5 – 10 từ/cụm từ nòng cốt. Hệ thống sẽ <strong class="text-[#1c1d1f]">tự động tạo toàn bộ chu trình 4 kỹ năng Nghe – Nói – Đọc – Viết</strong> cho học viên!
                </p>
            </div>
            <span class="px-3.5 py-1.5 bg-[#f3e8ff] text-[#5624d0] font-bold rounded text-xs shrink-0">
                <?= htmlspecialchars($teacher['ten_ngon_ngu'] ?? 'Bộ môn') ?>
            </span>
        </div>

        <!-- 4-Skill Pipeline Preview Banner -->
        <div class="p-4 rounded-xl bg-[#f7f9fa] border border-[#d1d7dc] mb-6">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#5624d0] block mb-2.5">
                ⚡ Chu trình 4 Kỹ năng sẽ được tự động kích hoạt cho bài học này:
            </span>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                <div class="p-3 bg-white rounded-xl border border-[#d1d7dc]">
                    <div class="font-extrabold text-[#1c1d1f] flex items-center gap-1.5 mb-0.5">
                        <span>🎧</span> 1. Nghe (Listening)
                    </div>
                    <span class="text-[11px] text-[#6a6f73]">Bấm loa nghe ➔ Chọn từ đúng</span>
                </div>
                <div class="p-3 bg-white rounded-xl border border-[#d1d7dc]">
                    <div class="font-extrabold text-[#1c1d1f] flex items-center gap-1.5 mb-0.5">
                        <span>🗣️</span> 2. Nói (Speaking)
                    </div>
                    <span class="text-[11px] text-[#6a6f73]">Micro AI chấm điểm phát âm</span>
                </div>
                <div class="p-3 bg-white rounded-xl border border-[#d1d7dc]">
                    <div class="font-extrabold text-[#1c1d1f] flex items-center gap-1.5 mb-0.5">
                        <span>📖</span> 3. Đọc (Reading)
                    </div>
                    <span class="text-[11px] text-[#6a6f73]">Mini-game Ghép 2 cột Từ - Nghĩa</span>
                </div>
                <div class="p-3 bg-white rounded-xl border border-[#d1d7dc]">
                    <div class="font-extrabold text-[#1c1d1f] flex items-center gap-1.5 mb-0.5">
                        <span>✍️</span> 4. Viết (Writing)
                    </div>
                    <span class="text-[11px] text-[#6a6f73]">Nhìn nghĩa Việt ➔ Gõ từ ngoại ngữ</span>
                </div>
            </div>
        </div>

        <form id="lesson-form" action="index.php?action=create_lesson_post" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="skill" value="chu_de">

            <!-- Thông tin chung của bài học chủ đề -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-8">
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Thuộc lộ trình / Cấp độ đào tạo *</label>
                    <select name="roadmap_id" id="field-roadmap" required 
                            class="udemy-input w-full px-4 py-2.5 text-sm font-semibold">
                        <?php foreach ($roadmaps as $rm): ?>
                            <option value="<?= $rm['id'] ?>">
                                <?= htmlspecialchars($rm['ten_lo_trinh']) ?> (<?= htmlspecialchars($rm['ten_cap_do'] ?? '') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Thứ tự chủ đề *</label>
                    <input type="number" name="order" id="field-order" value="1" min="1" required 
                           class="udemy-input w-full px-4 py-2.5 text-sm font-semibold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Tên chủ đề bài học *</label>
                <input type="text" name="title" id="field-title" required 
                       placeholder="Ví dụ: Chủ đề 1: Lời chào hỏi & Tự giới thiệu bản thân"
                       class="udemy-input w-full px-4 py-2.5 text-sm font-semibold">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                    Mô tả / Ngữ cảnh bài học & Hướng dẫn học tập (Tùy chọn)
                </label>
                <textarea name="content" id="field-content" rows="3"
                          placeholder="Nhập phần giải thích ngữ cảnh, văn hóa giao tiếp hoặc các mẹo ghi nhớ cho học viên..."
                          class="udemy-input w-full p-4 text-sm leading-relaxed"></textarea>
            </div>

            <!-- Tải lên file Audio tổng quan nếu có -->
            <div class="p-4 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl">
                <label class="block text-xs font-bold text-[#5624d0] uppercase mb-1.5">
                    🎧 Tệp âm thanh hội thoại mẫu (Tùy chọn - .mp3, .wav):
                </label>
                <input type="file" name="audio_file" accept="audio/*" 
                       class="w-full text-xs text-[#6a6f73] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#1c1d1f] file:text-white hover:file:bg-[#5624d0] cursor-pointer">
                <p class="text-[11px] text-[#6a6f73] mt-1.5">Nếu để trống, hệ thống sẽ tự động phát âm từng từ vựng chuẩn xác bằng công nghệ âm thanh AI bản xứ.</p>
            </div>

            <!-- BẢNG TỪ VỰNG CHỦ ĐỀ (5 - 10 TỪ NÒNG CỐT) -->
            <div class="pt-2">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-3">
                    <div>
                        <h3 class="text-sm font-extrabold text-[#1c1d1f] flex items-center gap-1.5">
                            <span>📖</span> Danh sách 5 – 10 Từ vựng / Cụm từ nòng cốt của Chủ đề *
                        </h3>
                        <p class="text-xs text-[#6a6f73]">Các từ vựng này sẽ được tự động đưa vào 4 vòng kiểm tra Nghe - Nói - Đọc - Viết.</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="fillSampleVocab()" class="px-3 py-1.5 bg-[#eceb98] hover:bg-[#e5e37d] text-[#3d3c0a] text-xs font-bold rounded-md transition">
                            ✨ Điền mẫu 6 từ Chào hỏi
                        </button>
                        <button type="button" onclick="addVocabRow()" class="udemy-btn-purple px-3.5 py-1.5 text-xs font-bold flex items-center gap-1">
                            <span>+</span> Thêm từ vựng
                        </button>
                    </div>
                </div>

                <!-- Vocab Table -->
                <div class="overflow-x-auto border border-[#d1d7dc] rounded-xl">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#f7f9fa] border-b border-[#d1d7dc] text-[#1c1d1f] font-bold uppercase tracking-wider text-[11px]">
                                <th class="py-3 px-3 w-12 text-center">#</th>
                                <th class="py-3 px-3">Từ / Cụm từ ngoại ngữ *</th>
                                <th class="py-3 px-3">Phiên âm IPA</th>
                                <th class="py-3 px-3">Nghĩa Tiếng Việt *</th>
                                <th class="py-3 px-3 w-14 text-center">Xóa</th>
                            </tr>
                        </thead>
                        <tbody id="vocab-table-body" class="divide-y divide-[#d1d7dc] bg-white">
                            <!-- Sẽ được điền động bằng JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Nút Lưu & Thanh Trạng Thái -->
            <div class="pt-5 border-t border-[#d1d7dc] flex flex-col sm:flex-row items-center justify-between gap-3">
                <span class="text-xs text-[#6a6f73] italic">
                    💡 Bản nháp được lưu tự động liên tục trên máy của bạn.
                </span>

                <div class="flex items-center gap-2">
                    <a href="index.php?action=teacher_lessons" class="udemy-btn-secondary px-5 py-2.5 font-bold text-xs">
                        Hủy Bỏ
                    </a>
                    <button type="submit" class="udemy-btn-purple px-7 py-2.5 font-bold text-sm shadow-xs flex items-center gap-2">
                        <span>✓</span> Lưu & Xuất Bản Bài Học 4 Kỹ Năng
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
const DRAFT_KEY = 'elearning_topic_lesson_draft_v2';
let autoSaveTimer = null;

// Khởi tạo các dòng từ vựng ban đầu
document.addEventListener("DOMContentLoaded", function() {
    initVocabTable();
    restoreTopicDraft();

    // Lắng nghe thay đổi form để tự động lưu nháp
    document.getElementById('lesson-form').addEventListener('input', scheduleAutoSave);
    document.getElementById('lesson-form').addEventListener('change', scheduleAutoSave);

    // Xóa nháp khi submit
    document.getElementById('lesson-form').addEventListener('submit', function(e) {
        const words = document.querySelectorAll('input[name="vocab_words[]"]');
        let validCount = 0;
        words.forEach(input => {
            if (input.value.trim().length > 0) validCount++;
        });

        if (validCount < 2) {
            e.preventDefault();
            alert("Vui lòng nhập ít nhất 2 từ vựng nòng cốt cho bài học này!");
            return false;
        }

        localStorage.removeItem(DRAFT_KEY);
    });
});

function initVocabTable() {
    const tbody = document.getElementById('vocab-table-body');
    if (!tbody || tbody.children.length > 0) return;

    for (let i = 0; i < 5; i++) {
        addVocabRow();
    }
}

function addVocabRow(word = '', ipa = '', mean = '') {
    const tbody = document.getElementById('vocab-table-body');
    if (!tbody) return;

    const rowIdx = tbody.children.length + 1;
    const tr = document.createElement('tr');
    tr.className = "hover:bg-[#f7f9fa] transition-colors";
    tr.innerHTML = `
        <td class="py-2.5 px-3 text-center text-[#6a6f73] font-bold row-index">${rowIdx}</td>
        <td class="py-2.5 px-3">
            <input type="text" name="vocab_words[]" value="${escapeHtml(word)}" required
                   placeholder="Ví dụ: Hello, Teacher..."
                   class="udemy-input w-full px-3 py-1.5 text-xs font-semibold">
        </td>
        <td class="py-2.5 px-3">
            <input type="text" name="vocab_ipas[]" value="${escapeHtml(ipa)}"
                   placeholder="Ví dụ: /həˈloʊ/..."
                   class="udemy-input w-full px-3 py-1.5 text-xs text-[#6a6f73]">
        </td>
        <td class="py-2.5 px-3">
            <input type="text" name="vocab_means[]" value="${escapeHtml(mean)}" required
                   placeholder="Ví dụ: Xin chào, Giáo viên..."
                   class="udemy-input w-full px-3 py-1.5 text-xs font-medium">
        </td>
        <td class="py-2.5 px-3 text-center">
            <button type="button" onclick="removeVocabRow(this)" title="Xóa từ vựng này"
                    class="w-7 h-7 rounded-md text-rose-600 hover:bg-rose-50 hover:text-rose-800 font-bold transition flex items-center justify-center mx-auto text-sm">
                ✕
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    reindexRows();
}

function removeVocabRow(btn) {
    const tbody = document.getElementById('vocab-table-body');
    if (tbody.children.length <= 1) {
        alert("Bài học cần tối thiểu 1 từ vựng!");
        return;
    }
    const tr = btn.closest('tr');
    if (tr) tr.remove();
    reindexRows();
    scheduleAutoSave();
}

function reindexRows() {
    const indices = document.querySelectorAll('#vocab-table-body .row-index');
    indices.forEach((td, i) => {
        td.innerText = i + 1;
    });
}

function fillSampleVocab() {
    const sample = [
        { word: 'Hello', ipa: '/həˈloʊ/', mean: 'Xin chào' },
        { word: 'Good morning', ipa: '/ɡʊd ˈmɔːrnɪŋ/', mean: 'Chào buổi sáng' },
        { word: 'Goodbye', ipa: '/ɡʊdˈbaɪ/', mean: 'Tạm biệt' },
        { word: 'Thank you', ipa: '/θæŋk juː/', mean: 'Cảm ơn bạn' },
        { word: 'Nice to meet you', ipa: '/naɪs tu miːt juː/', mean: 'Rất vui được gặp bạn' },
        { word: 'Teacher', ipa: '/ˈtiːtʃər/', mean: 'Thầy cô giáo' },
    ];

    const tbody = document.getElementById('vocab-table-body');
    tbody.innerHTML = '';
    sample.forEach(item => {
        addVocabRow(item.word, item.ipa, item.mean);
    });

    const title = document.getElementById('field-title');
    if (title && !title.value) {
        title.value = "Chủ đề 1: Lời chào hỏi & Tự giới thiệu bản thân";
    }

    const content = document.getElementById('field-content');
    if (content && !content.value) {
        content.value = "Trong bài học này, học viên sẽ được rèn luyện 4 kỹ năng qua các mẫu câu chào hỏi và cảm ơn cơ bản.";
    }

    scheduleAutoSave();
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, "&amp;")
              .replace(/</g, "&lt;")
              .replace(/>/g, "&gt;")
              .replace(/"/g, "&quot;")
              .replace(/'/g, "&#039;");
}

function scheduleAutoSave() {
    clearTimeout(autoSaveTimer);
    const statusText = document.getElementById('draft-status-text');
    if (statusText) statusText.innerText = "Đang lưu thay đổi...";

    autoSaveTimer = setTimeout(() => {
        saveTopicDraft();
    }, 400);
}

function saveTopicDraft() {
    const words = Array.from(document.querySelectorAll('input[name="vocab_words[]"]')).map(el => el.value);
    const ipas = Array.from(document.querySelectorAll('input[name="vocab_ipas[]"]')).map(el => el.value);
    const means = Array.from(document.querySelectorAll('input[name="vocab_means[]"]')).map(el => el.value);

    const data = {
        roadmap_id: document.getElementById('field-roadmap')?.value || '',
        order: document.getElementById('field-order')?.value || '1',
        title: document.getElementById('field-title')?.value || '',
        content: document.getElementById('field-content')?.value || '',
        words, ipas, means,
        saved_at: new Date().toLocaleTimeString('vi-VN')
    };

    localStorage.setItem(DRAFT_KEY, JSON.stringify(data));

    const statusText = document.getElementById('draft-status-text');
    if (statusText) statusText.innerText = `Đã lưu lúc ${data.saved_at}`;
}

function restoreTopicDraft() {
    const saved = localStorage.getItem(DRAFT_KEY);
    if (!saved) return;

    try {
        const data = JSON.parse(saved);
        if (data.title || (data.words && data.words.some(w => w.length > 0))) {
            if (data.roadmap_id) document.getElementById('field-roadmap').value = data.roadmap_id;
            if (data.order) document.getElementById('field-order').value = data.order;
            if (data.title) document.getElementById('field-title').value = data.title;
            if (data.content) document.getElementById('field-content').value = data.content;

            if (data.words && data.words.length > 0) {
                const tbody = document.getElementById('vocab-table-body');
                tbody.innerHTML = '';
                for (let i = 0; i < data.words.length; i++) {
                    addVocabRow(data.words[i] || '', data.ipas?.[i] || '', data.means?.[i] || '');
                }
            }

            const statusText = document.getElementById('draft-status-text');
            if (statusText) {
                statusText.innerText = `Đã khôi phục bản nháp lưu lúc ${data.saved_at || 'trước đó'}`;
            }
        }
    } catch (e) {
        console.error("Lỗi khôi phục nháp", e);
    }
}

function clearLessonDraft() {
    if (confirm("Bạn có chắc chắn muốn xóa dữ liệu bản nháp này?")) {
        localStorage.removeItem(DRAFT_KEY);
        window.location.reload();
    }
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
