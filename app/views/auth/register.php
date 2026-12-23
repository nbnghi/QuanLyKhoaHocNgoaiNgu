<?php
$pageTitle = "Đăng ký học viên";
require_once dirname(__DIR__) . '/layouts/header.php';
?>

<div class="max-w-md mx-auto my-6 sm:my-10">
    <div class="udemy-card-static p-6 sm:p-8">
        <div class="text-center mb-7">
            <div class="w-14 h-14 bg-[#1c1d1f] text-white text-2xl rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-xs">
                🎓
            </div>
            <span class="inline-block px-2.5 py-0.5 rounded bg-[#f3e8ff] text-[#5624d0] text-[11px] font-bold uppercase tracking-wider mb-1.5">
                Thành viên mới
            </span>
            <h1 class="text-2xl font-extrabold text-[#1c1d1f] tracking-tight">Đăng ký tài khoản học viên</h1>
            <p class="text-xs text-[#6a6f73] mt-1">Bắt đầu lộ trình rèn luyện 4 kỹ năng ngay hôm nay</p>
        </div>

        <form action="index.php?action=register_post" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Họ và tên của bạn</label>
                <input type="text" name="name" required placeholder="Ví dụ: Nguyễn Văn An"
                       class="udemy-input w-full px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Địa chỉ email</label>
                <input type="email" name="email" required placeholder="an.nguyen@example.com"
                       class="udemy-input w-full px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Số điện thoại (tùy chọn)</label>
                <input type="text" name="phone" placeholder="0901234567"
                       class="udemy-input w-full px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Ngày sinh</label>
                <input type="date" name="birthday"
                       class="udemy-input w-full px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1c1d1f] mb-1.5">Mật khẩu</label>
                <input type="password" name="password" required placeholder="Tối thiểu 6 ký tự"
                       class="udemy-input w-full px-4 py-2.5 text-sm">
            </div>

            <button type="submit" class="udemy-btn-purple w-full py-3 text-sm font-bold shadow-xs mt-4">
                Tạo tài khoản học viên ➔
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-[#d1d7dc] text-center text-xs text-[#6a6f73]">
            Đã có tài khoản? 
            <a href="index.php?action=login" class="text-[#5624d0] font-bold hover:underline">Đăng nhập tại đây</a>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
