<?php
$pageTitle = "Chỉnh sửa bài học: " . htmlspecialchars($lesson['ten_bai_hoc']);
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="w-full space-y-5">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="index.php?action=teacher_lessons" class="udemy-back-btn group">
            <span class="text-sm font-extrabold transition-transform group-hover:-translate-x-1">←</span>
            <span>Quay lại danh sách bài học</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="index.php?action=lesson_view&id=<?= $lesson['id'] ?>" target="_blank" class="udemy-btn-secondary px-3.5 py-2 text-xs font-bold flex items-center gap-1.5">
                <span>👁️</span> Xem trước giao diện học
            </a>
        </div>
    </div>

    <div class="udemy-card-static p-6 sm:p-8">
        <div class="pb-5 mb-6 border-b border-[#d1d7dc] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-2xl">✏️</span>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-[#1c1d1f]">
                        Chỉnh sửa bài học chủ đề 4 kỹ năng
                    </h1>
                </div>
                <p class="text-xs text-[#6a6f73]">
                    Cập nhật thông tin chủ đề và danh sách từ vựng. Hệ thống tự động đồng bộ sang 4 vòng Nghe - Nói - Đọc - Viết.
                </p>
            </div>
            <span class="px-3.5 py-1.5 bg-[#f3e8ff] text-[#5624d0] font-bold rounded text-xs shrink-0">
                <?= htmlspecialchars($teacher['ten_ngon_ngu'] ?? 'Bộ môn') ?>
            </span>
        </div>

        <form id="edit-lesson-form" action="index.php?action=edit_lesson_post" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="id" value="<?= $lesson['id'] ?>">
            <input type="hidden" name="skill" value="chu_de">

            <!-- Thông tin chung của bài học chủ đề -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-8">
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Thuộc lộ trình / Cấp độ đào tạo *</label>
                    <select name="roadmap_id" id="field-roadmap" required 
                            class="udemy-input w-full px-4 py-2.5 text-sm font-semibold">
                        <?php foreach ($roadmaps as $rm): ?>
                            <option value="<?= $rm['id'] ?>" <?= $rm['id'] == $lesson['lo_trinh_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($rm['ten_lo_trinh']) ?> (<?= htmlspecialchars($rm['ten_cap_do'] ?? '') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Thứ tự chủ đề *</label>
                    <input type="number" name="order" id="field-order" value="<?= htmlspecialchars($lesson['thu_tu']) ?>" min="1" required 
                           class="udemy-input w-full px-4 py-2.5 text-sm font-semibold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Tên chủ đề bài học *</label>
                <input type="text" name="title" id="field-title" required 
                       value="<?= htmlspecialchars($lesson['ten_bai_hoc']) ?>"
                       placeholder="Ví dụ: Chủ đề 1: Lời chào hỏi & Tự giới thiệu bản thân"
                       class="udemy-input w-full px-4 py-2.5 text-sm font-semibold">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">
                    Mô tả / Ngữ cảnh bài học & Hướng dẫn học tập (Tùy chọn)
                </label>
                <textarea name="content" id="field-content" rows="3"
                          placeholder="Nhập phần giải thích ngữ cảnh, văn hóa giao tiếp hoặc các mẹo ghi nhớ cho học viên..."
                          class="udemy-input w-full p-4 text-sm leading-relaxed"><?= htmlspecialchars($lesson['noi_dung'] ?? '') ?></textarea>
            </div>

            <!-- Tải lên file Audio nếu muốn thay đổi -->
            <div class="p-4 bg-[#f7f9fa] border border-[#d1d7dc] rounded-xl">
                <label class="block text-xs font-bold text-[#5624d0] uppercase mb-1.5">
                    🎧 Tệp âm thanh hội thoại mẫu:
                </label>
                <?php if (!empty($lesson['file_audio'])): ?>
                    <p class="text-xs text-[#6a6f73] mb-2">
                        Tệp hiện tại: <span class="font-bold text-[#5624d0]"><?= htmlspecialchars($lesson['file_audio']) ?></span>
                    </p>
                <?php endif; ?>
                <input type="file" name="audio_file" accept="audio/*" 
                       class="w-full text-xs text-[#6a6f73] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#1c1d1f] file:text-white hover:file:bg-[#5624d0] cursor-pointer">
                <p class="text-[11px] text-[#6a6f73] mt-1.5">Hệ thống có sẵn công nghệ âm thanh AI bản xứ (Text-to-Speech) phát âm từng từ chuẩn xác.</p>
            </div>

            <!-- BẢNG TỪ VỰNG CHỦ ĐỀ -->
            <div class="pt-2">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-3">
                    <div>
                        <h3 class="text-sm font-extrabold text-[#1c1d1f] flex items-center gap-1.5">
                            <span>📖</span> Danh sách Từ vựng / Cụm từ nòng cốt của Chủ đề (<?= count($vocabularies) ?> từ)
                        </h3>
                        <p class="text-xs text-[#6a6f73]">Học viên sẽ luyện 4 kỹ năng Nghe - Nói - Đọc - Viết dựa trên các từ vựng này.</p>
                    </div>

                    <div class="flex items-center gap-2">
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
                            <?php foreach ($vocabularies as $i => $v): ?>
                                <tr class="hover:bg-[#f7f9fa] transition-colors">
                                    <td class="py-2.5 px-3 text-center text-[#6a6f73] font-bold row-index"><?= $i + 1 ?></td>
                                    <td class="py-2.5 px-3">
                                        <input type="text" name="vocab_words[]" value="<?= htmlspecialchars($v['tu_vung']) ?>" required
                                               placeholder="Ví dụ: Hello, Teacher..."
                                               class="udemy-input w-full px-3 py-1.5 text-xs font-semibold">
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <input type="text" name="vocab_ipas[]" value="<?= htmlspecialchars($v['phien_am'] ?? '') ?>"
                                               placeholder="Ví dụ: /həˈloʊ/..."
                                               class="udemy-input w-full px-3 py-1.5 text-xs text-[#6a6f73]">
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <input type="text" name="vocab_means[]" value="<?= htmlspecialchars($v['nghia_tieng_viet']) ?>" required
                                               placeholder="Ví dụ: Xin chào, Giáo viên..."
                                               class="udemy-input w-full px-3 py-1.5 text-xs font-medium">
                                    </td>
                                    <td class="py-2.5 px-3 text-center">
                                        <button type="button" onclick="removeVocabRow(this)" title="Xóa từ vựng này"
                                                class="w-7 h-7 rounded-md text-rose-600 hover:bg-rose-50 hover:text-rose-800 font-bold transition flex items-center justify-center mx-auto text-sm">
                                            ✕
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Nút Lưu -->
            <div class="pt-5 border-t border-[#d1d7dc] flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="index.php?action=delete_lesson&id=<?= $lesson['id'] ?>" 
                   onclick="return confirm('Bạn có chắc chắn muốn xóa bài học này? Tất cả từ vựng và tiến độ liên quan sẽ bị xóa.')" 
                   class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-md text-xs transition border border-rose-200">
                    🗑️ Xóa bài học này
                </a>

                <div class="flex items-center gap-2">
                    <a href="index.php?action=teacher_lessons" class="udemy-btn-secondary px-5 py-2.5 font-bold text-xs">
                        Hủy Bỏ
                    </a>
                    <button type="submit" class="udemy-btn-purple px-7 py-2.5 font-bold text-sm shadow-xs flex items-center gap-2">
                        <span>✓</span> Lưu Thay Đổi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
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
}

function reindexRows() {
    const indices = document.querySelectorAll('#vocab-table-body .row-index');
    indices.forEach((td, i) => {
        td.innerText = i + 1;
    });
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, "&amp;")
              .replace(/</g, "&lt;")
              .replace(/>/g, "&gt;")
              .replace(/"/g, "&quot;")
              .replace(/'/g, "&#039;");
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
