/**
 * Web Speech API Integration
 * Kiểm tra phát âm (Kỹ năng Nói) & Nghe mẫu bản xứ
 */

class SpeechChecker {
    constructor() {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        this.hasSpeech = !!SpeechRecognition;
        this.recognition = this.hasSpeech ? new SpeechRecognition() : null;
        this.isRecording = false;

        if (this.recognition) {
            this.recognition.continuous = false;
            this.recognition.interimResults = true;
        }

        // Khởi tạo và đồng bộ danh sách giọng đọc bản xứ
        this.voices = [];
        if (typeof window !== 'undefined' && window.speechSynthesis) {
            this.voices = window.speechSynthesis.getVoices();
            window.speechSynthesis.onvoiceschanged = () => {
                this.voices = window.speechSynthesis.getVoices();
            };
        }
    }

    /**
     * Bắt đầu thu âm và kiểm tra phát âm
     * @param {string} questionId ID của câu hỏi
     * @param {string} expectedText Câu mẫu cần phát âm
     * @param {string} langCode Mã ngôn ngữ ('en-US', 'zh-CN', 'ko-KR', 'ja-JP')
     */
    startListening(questionId, expectedText, langCode = 'en-US') {
        if (!this.hasSpeech) {
            alert("Trình duyệt của bạn chưa hỗ trợ Web Speech API. Vui lòng sử dụng Google Chrome hoặc Microsoft Edge.");
            return;
        }

        const btn = document.getElementById(`btn-mic-${questionId}`);
        const statusEl = document.getElementById(`speech-status-${questionId}`);
        const transcriptEl = document.getElementById(`speech-transcript-${questionId}`);
        const inputEl = document.getElementById(`input-ans-${questionId}`);
        const feedbackEl = document.getElementById(`speech-feedback-${questionId}`);

        if (this.isRecording) {
            this.recognition.stop();
            this.isRecording = false;
            if (btn) btn.classList.remove('mic-active');
            if (statusEl) statusEl.innerText = "Đã dừng thu âm.";
            return;
        }

        this.recognition.lang = langCode;
        this.isRecording = true;
        if (btn) btn.classList.add('mic-active');
        if (statusEl) statusEl.innerText = "🎙️ Đang lắng nghe... Hãy nói to và rõ ràng vào micro!";
        if (feedbackEl) feedbackEl.innerHTML = "";

        this.recognition.onresult = (event) => {
            let transcript = '';
            for (let i = event.resultIndex; i < event.results.length; i++) {
                transcript += event.results[i][0].transcript;
            }
            if (transcriptEl) transcriptEl.innerText = transcript;
            if (inputEl) inputEl.value = transcript;

            // Kiểm tra kết quả cuối cùng
            if (event.results[0].isFinal) {
                this.evaluatePronunciation(questionId, transcript, expectedText);
            }
        };

        this.recognition.onerror = (event) => {
            console.error("Speech Recognition Error:", event.error);
            this.isRecording = false;
            if (btn) btn.classList.remove('mic-active');
            if (statusEl) statusEl.innerText = "Lỗi thu âm: " + event.error + ". Hãy thử lại!";
        };

        this.recognition.onend = () => {
            this.isRecording = false;
            if (btn) btn.classList.remove('mic-active');
            if (statusEl) statusEl.innerText = "Hoàn tất thu âm.";
        };

        try {
            this.recognition.start();
        } catch (e) {
            console.warn("Recognition already started", e);
        }
    }

    /**
     * So sánh và đánh giá độ chính xác của câu nói
     */
    evaluatePronunciation(questionId, spoken, expected) {
        const feedbackEl = document.getElementById(`speech-feedback-${questionId}`);
        if (!feedbackEl) return;

        const cleanSpoken = this.cleanString(spoken);
        const cleanExpected = this.cleanString(expected);

        // Tính độ tương đồng
        const similarity = this.calculateSimilarity(cleanSpoken, cleanExpected);

        let html = '';
        if (cleanSpoken === cleanExpected || similarity >= 85) {
            html = `
                <div class="mt-3 p-3 bg-[#B7E4C7]/40 border border-[#B7E4C7] rounded-xl text-emerald-800 text-sm flex items-center gap-2">
                    <span class="text-xl">🎉</span>
                    <div>
                        <strong>Phát âm rất tốt! (${Math.round(similarity)}%)</strong>
                        <p class="text-xs text-emerald-700">Bạn đã phát âm chuẩn xác câu này.</p>
                    </div>
                </div>
            `;
        } else if (similarity >= 60) {
            html = `
                <div class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 text-sm flex items-center gap-2">
                    <span class="text-xl">⚠️</span>
                    <div>
                        <strong>Gần đúng (${Math.round(similarity)}%)</strong>
                        <p class="text-xs text-amber-700">Nghe nhận diện: "${spoken}". Hãy bấm nút nghe mẫu để phát âm chuẩn hơn nhé!</p>
                    </div>
                </div>
            `;
        } else {
            html = `
                <div class="mt-3 p-3 bg-[#FFCCD5]/40 border border-[#FFCCD5] rounded-xl text-rose-800 text-sm flex items-center gap-2">
                    <span class="text-xl">❌</span>
                    <div>
                        <strong>Chưa chính xác (${Math.round(similarity)}%)</strong>
                        <p class="text-xs text-rose-700">Hệ thống nghe được: "${spoken}". Hãy bấm vào micro để luyện phát âm lại.</p>
                    </div>
                </div>
            `;
        }
        feedbackEl.innerHTML = html;
    }

    /**
     * Phát âm mẫu bằng Text-to-Speech bản xứ
     */
    playNativeAudio(text, langCode = 'en-US', onEnd = null) {
        if (!('speechSynthesis' in window)) {
            alert("Trình duyệt không hỗ trợ phát âm Audio.");
            if (onEnd) onEnd();
            return;
        }

        if (window.speechSynthesis.paused) {
            window.speechSynthesis.resume();
        }
        window.speechSynthesis.cancel();

        setTimeout(() => {
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = langCode;
            utterance.rate = 0.88; // Tốc độ chuẩn chậm rãi vừa phải cho học viên

            // Tự động tìm giọng đọc bản xứ phù hợp nhất (tránh lỗi Windows dùng giọng tiếng Việt đọc tiếng Anh/ngoại ngữ)
            const voices = (this.voices && this.voices.length > 0) ? this.voices : window.speechSynthesis.getVoices();
            if (voices && voices.length > 0) {
                const langPrefix = langCode.split('-')[0].toLowerCase();
                const matchedVoice = voices.find(v => v.lang.toLowerCase().replace('_', '-').startsWith(langCode.toLowerCase())) ||
                                     voices.find(v => v.lang.toLowerCase().startsWith(langPrefix));
                if (matchedVoice) {
                    utterance.voice = matchedVoice;
                }
            }

            if (onEnd) {
                utterance.onend = onEnd;
                utterance.onerror = onEnd;
            }

            // Giữ tham chiếu toàn cục để tránh trình duyệt Chromium/V8 Garbage Collector hủy giữa chừng
            window.__currentSpeechUtterance = utterance;

            window.speechSynthesis.speak(utterance);
        }, 50);
    }

    cleanString(str) {
        if (!str) return '';
        return str.toLowerCase().replace(/[.,?!;:"']/g, '').replace(/\s+/g, ' ').trim();
    }

    levenshtein(a, b) {
        const matrix = [];
        for (let i = 0; i <= b.length; i++) matrix[i] = [i];
        for (let j = 0; j <= a.length; j++) matrix[0][j] = j;
        for (let i = 1; i <= b.length; i++) {
            for (let j = 1; j <= a.length; j++) {
                if (b.charAt(i - 1) === a.charAt(j - 1)) {
                    matrix[i][j] = matrix[i - 1][j - 1];
                } else {
                    matrix[i][j] = Math.min(
                        matrix[i - 1][j - 1] + 1,
                        matrix[i][j - 1] + 1,
                        matrix[i - 1][j] + 1
                    );
                }
            }
        }
        return matrix[b.length][a.length];
    }

    calculateSimilarity(s1, s2) {
        if (s1 === s2) return 100;
        if (!s1 || !s2) return 0;
        
        // Remove spaces match (for languages like Chinese, Japanese or compound words)
        const ns1 = s1.replace(/\s+/g, '');
        const ns2 = s2.replace(/\s+/g, '');
        if (ns1 === ns2) return 100;

        const maxLen = Math.max(s1.length, s2.length);
        const lev = this.levenshtein(s1, s2);
        const fullSim = maxLen > 0 ? Math.max(0, Math.round(((maxLen - lev) / maxLen) * 100)) : 0;

        const w1 = s1.split(' ').filter(Boolean);
        const w2 = s2.split(' ').filter(Boolean);
        if (w1.length === 0 || w2.length === 0) return fullSim;

        // Token matching
        let tokenSim = 0;
        if (w2.length === 1) {
            let bestMatch = 0;
            w1.forEach(word => {
                const wLen = Math.max(word.length, w2[0].length);
                const wDist = this.levenshtein(word, w2[0]);
                const sim = Math.max(0, Math.round(((wLen - wDist) / wLen) * 100));
                if (sim > bestMatch) bestMatch = sim;
            });
            tokenSim = bestMatch;
        } else {
            let totalMatch = 0;
            w2.forEach(targetWord => {
                let bestMatch = 0;
                w1.forEach(spokenWord => {
                    const wLen = Math.max(spokenWord.length, targetWord.length);
                    const wDist = this.levenshtein(spokenWord, targetWord);
                    const sim = Math.max(0, Math.round(((wLen - wDist) / wLen) * 100));
                    if (sim > bestMatch) bestMatch = sim;
                });
                totalMatch += bestMatch;
            });
            tokenSim = Math.round(totalMatch / w2.length);
        }

        return Math.max(fullSim, tokenSim);
    }
}

const speechChecker = new SpeechChecker();
window.speechChecker = speechChecker;
window.SpeechChecker = SpeechChecker;
