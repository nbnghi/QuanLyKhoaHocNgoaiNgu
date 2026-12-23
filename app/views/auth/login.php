<?php
$pageTitle = "Đăng nhập";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="max-w-md mx-auto my-6 sm:my-10">
    <div class="udemy-card-static p-6 sm:p-8">
        <div class="text-center mb-7">
            <div class="w-14 h-14 bg-[#1c1d1f] text-white text-2xl rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-xs">
                🔐
            </div>
            <span class="inline-block px-2.5 py-0.5 rounded bg-[#f3e8ff] text-[#5624d0] text-[11px] font-bold uppercase tracking-wider mb-1.5">
                Tài khoản E-Learning
            </span>
            <h1 class="text-2xl font-extrabold text-[#1c1d1f] tracking-tight">Đăng nhập vào tài khoản</h1>
            <p class="text-xs text-[#6a6f73] mt-1">Tiếp tục lộ trình học ngoại ngữ 4 kỹ năng của bạn</p>
        </div>

        <form action="index.php?action=login_post" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Địa chỉ email</label>
                <input type="email" name="email" id="email_input" required 
                       placeholder="nhap.email@elearning.vn"
                       class="udemy-input w-full px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Mật khẩu</label>
                <input type="password" name="password" id="password_input" required 
                       placeholder="••••••••"
                       class="udemy-input w-full px-4 py-2.5 text-sm">
            </div>

            <button type="submit" class="udemy-btn-purple w-full py-3 text-sm font-bold shadow-xs mt-2">
                Đăng nhập ngay ➔
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-[#d1d7dc] text-center text-xs text-[#6a6f73]">
            Chưa có tài khoản học viên? 
            <a href="index.php?action=register" class="text-[#5624d0] font-bold hover:underline">Đăng ký tài khoản ngay</a>
        </div>

        <!-- Tiện ích đăng nhập nhanh dành cho Giám khảo / Test hệ thống -->
        <div class="mt-6 pt-5 border-t border-[#d1d7dc]">
            <p class="text-center text-xs font-bold text-[#1c1d1f] mb-3">⚡ Đăng nhập mẫu nhanh (click để điền):</p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="fillLogin('admin@elearning.vn', 'admin123')"
                        class="p-2.5 bg-[#f7f9fa] hover:bg-[#f3e8ff] rounded-xl text-xs text-center transition border border-[#d1d7dc] hover:border-[#5624d0]">
                    <span class="block font-bold text-[#1c1d1f]">Quản trị viên</span>
                    <span class="text-[10px] text-[#6a6f73]">admin@...</span>
                </button>
                <button type="button" onclick="fillLogin('teacher_en@elearning.vn', 'teacher123')"
                        class="p-2.5 bg-[#f7f9fa] hover:bg-[#f3e8ff] rounded-xl text-xs text-center transition border border-[#d1d7dc] hover:border-[#5624d0]">
                    <span class="block font-bold text-[#1c1d1f]">Giảng viên</span>
                    <span class="text-[10px] text-[#6a6f73]">teacher_en...</span>
                </button>
                <button type="button" onclick="fillLogin('student1@elearning.vn', 'student123')"
                        class="p-2.5 bg-[#f7f9fa] hover:bg-[#f3e8ff] rounded-xl text-xs text-center transition border border-[#d1d7dc] hover:border-[#5624d0]">
                    <span class="block font-bold text-[#1c1d1f]">Học viên (Anh)</span>
                    <span class="text-[10px] text-[#6a6f73]">student1@...</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function fillLogin(email, password) {
    document.getElementById('email_input').value = email;
    document.getElementById('password_input').value = password;
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
