    </main>

    <!-- Udemy-Style Comprehensive Dark Footer -->
    <footer class="udemy-footer mt-16 border-t border-[#3e4143] pt-12 pb-8">
        <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
            <!-- 4 Link Columns -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 pb-10 border-b border-[#3e4143]">
                <!-- Col 1: Về Nền tảng -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Về E-Learning</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="index.php?action=about" class="hover:underline">Giới thiệu nền tảng</a></li>
                        <li><a href="index.php?action=about" class="hover:underline">Chu trình sư phạm 4 kỹ năng</a></li>
                        <li><a href="index.php?action=placement_test" class="hover:underline">Khảo sát & Test đánh giá đầu vào</a></li>
                        <li><a href="index.php#giang-vien" class="hover:underline">Đội ngũ giảng viên tiêu biểu</a></li>
                        <li><a href="index.php?action=personal_analytics" class="hover:underline">Radar phân tích điểm yếu học viên</a></li>
                    </ul>
                </div>

                <!-- Col 2: Khóa học ngoại ngữ -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Khóa học ngoại ngữ</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="index.php?action=enroll_subject&id=1" class="hover:underline">🇬🇧 Tiếng Anh toàn diện (A1 – B2)</a></li>
                        <li><a href="index.php?action=enroll_subject&id=2" class="hover:underline">🇨🇳 Tiếng Trung phổ thông (HSK 1 – 4)</a></li>
                        <li><a href="index.php?action=enroll_subject&id=3" class="hover:underline">🇰🇷 Tiếng Hàn giao tiếp (TOPIK 1 – 4)</a></li>
                        <li><a href="index.php?action=enroll_subject&id=4" class="hover:underline">🇯🇵 Tiếng Nhật chuẩn hóa (N5 – N2)</a></li>
                        <li><a href="index.php#danh-muc-khoa-hoc" class="hover:underline">Khám phá tất cả các cấp độ</a></li>
                    </ul>
                </div>

                <!-- Col 3: Công nghệ & Tính năng -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Công nghệ & Phương pháp</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="index.php?action=about" class="hover:underline">🎧 Luyện Nghe audio giọng bản xứ</a></li>
                        <li><a href="index.php?action=about" class="hover:underline">🗣️ Thu âm Micro & Web Speech AI</a></li>
                        <li><a href="index.php?action=about" class="hover:underline">📖 Đọc hiểu ngữ cảnh & Vốn từ vựng</a></li>
                        <li><a href="index.php?action=about" class="hover:underline">✍️ Tương tác ghép từ & Dịch mẫu câu</a></li>
                        <li><a href="index.php?action=personal_analytics" class="hover:underline">↺ Luyện lại câu sai để khắc phục lỗ hổng</a></li>
                    </ul>
                </div>

                <!-- Col 4: Cam kết & Pháp lý -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Cam kết giáo dục</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><span class="text-emerald-400 font-semibold">✓ Lộ trình đào tạo chuẩn hóa</span></li>
                        <li><span class="text-slate-400">Mở khóa cấp độ tự động theo năng lực thực tế</span></li>
                        <li><a href="index.php?action=about" class="hover:underline">Chính sách bảo mật thông tin</a></li>
                        <li><a href="index.php?action=about" class="hover:underline">Điều khoản sử dụng nền tảng</a></li>
                        <li><a href="index.php?action=login" class="hover:underline">Không gian dành cho giảng viên</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Row: Logo, Copyright & Language Selector (Udemy Style) -->
            <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#5624d0] text-white font-bold flex items-center justify-center text-base">
                        🌐
                    </div>
                    <div>
                        <span class="text-white font-extrabold text-base tracking-tight font-sans">E-Learning<span class="text-[#a435f0]">.</span></span>
                        <span class="block text-[11px] text-slate-400">Nền tảng học trực tuyến & cá nhân hóa chu trình 4 kỹ năng</span>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <span>© <?= date('Y') ?> E-Learning. Chuẩn hóa CEFR, HSK, TOPIK, JLPT.</span>
                    <button type="button" class="flex items-center gap-1.5 px-3 py-1.5 rounded border border-slate-600 hover:border-white text-white text-xs font-semibold transition" title="Ngôn ngữ hiển thị">
                        <span>🌐</span>
                        <span>Tiếng Việt</span>
                    </button>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
