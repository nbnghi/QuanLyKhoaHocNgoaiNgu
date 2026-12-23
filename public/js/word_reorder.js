/**
 * Word Reorder (Sắp xếp câu) Logic
 * Cho phép bấm vào các từ để ghép thành câu hoàn chỉnh
 */

class WordReorder {
    constructor() {
        this.states = {}; // Lưu danh sách các từ đã chọn theo questionId
    }

    initQuestion(questionId) {
        if (!this.states[questionId]) {
            this.states[questionId] = [];
        }
    }

    /**
     * Bấm vào từ ở kho từ để đưa lên câu trả lời
     */
    addWord(questionId, word, chipElement) {
        this.initQuestion(questionId);

        // Đánh dấu từ đã chọn
        chipElement.classList.add('opacity-40', 'pointer-events-none', 'scale-95');

        this.states[questionId].push({
            word: word,
            element: chipElement
        });

        this.renderAnswer(questionId);
    }

    /**
     * Bấm vào từ trên câu trả lời để hoàn trả lại kho từ
     */
    removeWord(questionId, index) {
        if (!this.states[questionId] || !this.states[questionId][index]) return;

        const item = this.states[questionId][index];
        if (item.element) {
            item.element.classList.remove('opacity-40', 'pointer-events-none', 'scale-95');
        }

        this.states[questionId].splice(index, 1);
        this.renderAnswer(questionId);
    }

    /**
     * Reset toàn bộ câu
     */
    reset(questionId) {
        if (!this.states[questionId]) return;

        this.states[questionId].forEach(item => {
            if (item.element) {
                item.element.classList.remove('opacity-40', 'pointer-events-none', 'scale-95');
            }
        });
        this.states[questionId] = [];
        this.renderAnswer(questionId);
    }

    /**
     * Cập nhật giao diện khu vực câu trả lời và input ẩn
     */
    renderAnswer(questionId) {
        const container = document.getElementById(`word-answer-container-${questionId}`);
        const inputEl = document.getElementById(`input-ans-${questionId}`);
        if (!container) return;

        const words = this.states[questionId] || [];
        if (words.length === 0) {
            container.innerHTML = `<span class="text-[#6B7C96] text-sm italic">Bấm vào các từ bên dưới theo thứ tự để ghép thành câu...</span>`;
            if (inputEl) inputEl.value = '';
            return;
        }

        let html = '';
        const sentenceWords = [];
        words.forEach((item, idx) => {
            sentenceWords.push(item.word);
            html += `
                <button type="button" onclick="wordReorder.removeWord(${questionId}, ${idx})" 
                        class="px-3.5 py-1.5 bg-[#5624d0] text-white rounded-lg font-semibold text-sm shadow-sm hover:bg-rose-600 transition-all flex items-center gap-1.5 group">
                    <span>${item.word}</span>
                    <span class="text-xs text-white/70 group-hover:text-white">✕</span>
                </button>
            `;
        });

        container.innerHTML = html;
        if (inputEl) {
            inputEl.value = sentenceWords.join(' ');
        }
    }
}

const wordReorder = new WordReorder();
