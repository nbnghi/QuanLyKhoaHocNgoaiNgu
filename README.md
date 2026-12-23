# HỆ THỐNG HỌC NGOẠI NGỮ TRỰC TUYẾN & CÁ NHÂN HÓA LỘ TRÌNH 4 KỸ NĂNG (ANH – TRUNG – HÀN – NHẬT)
**Thư mục dự án:** `C:\laragon\www\QuanLyNgoaiNgu`  
**Database:** `db_quan_ly_ngoai_ngu` (16 bảng chuẩn hóa UTF8MB4)  
**Phong cách thiết kế:** Xanh Pastel (Pastel Ocean Blue `#5E9CAE`, Mint `#A8DADC`, Surface `#FFFFFF`, Background `#F7FAFC`)

---

## 🌟 CÁC TÍNH NĂNG CỐT LÕI ĐÃ HOÀN THÀNH

### 1. Chu trình sư phạm 4 Kỹ năng (4-Skills Cycle)
* Từng cấp độ đào tạo (A1 ➔ A2 ➔ B1 ➔ B2) dẫn dắt người học qua chu trình chuẩn hóa:
  $$\text{Nghe (Listening)} \longrightarrow \text{Nói (Speaking)} \longrightarrow \text{Đọc (Reading)} \longrightarrow \text{Viết (Writing)}$$
* Bài kiểm tra tổng kết cấp độ để tự động mở khóa cấp độ tiếp theo.

### 2. Kỹ năng Nói: Thu âm & Kiểm tra phát âm (HTML5 Web Speech API)
* Nhận diện giọng nói qua `SpeechRecognition` hỗ trợ 4 ngôn ngữ (`en-US`, `zh-CN`, `ko-KR`, `ja-JP`).
* Nút nghe phát âm giọng bản xứ bằng Web Speech Synthesis.
* Chấm điểm độ tương đồng theo thời gian thực và phản hồi trực quan (xanh lá pastel khi đúng, hồng pastel khi sai).

### 3. Kỹ năng Viết: Sắp xếp câu & Dịch câu tương tác
* **Sắp xếp từ (Word Reorder):** Bấm chọn khối từ trong kho từ xáo trộn để ghép thành câu hoàn chỉnh, hỗ trợ xóa và sắp xếp lại linh hoạt.
* **Dịch câu (Translation):** Câu tiếng Việt gợi ý $\rightarrow$ Học viên nhập bản dịch tiếng nước ngoài $\rightarrow$ Hệ thống chuẩn hóa chuỗi và đối chiếu tự động với ngân hàng đáp án.

### 4. Báo cáo Năng lực Cá nhân (Học viên)
* Vẽ biểu đồ Radar Chart bằng **Chart.js** thể hiện độ cân bằng 4 kỹ năng: Nghe, Nói, Đọc, Viết.
* Tự động phát hiện và hiển thị cảnh báo: *"Bạn đang yếu nhất ở kỹ năng Viết và Nói"*.
* Ngân hàng lỗi sai cá nhân: Danh sách các câu từng làm sai kèm nút **"Luyện lại câu này"** để làm lại và khắc phục điểm yếu.

### 5. Dashboard Thống kê Điểm yếu Học viên (Giảng viên & Admin)
* Biểu đồ Bar Chart thống kê tỷ lệ phần trăm làm sai theo 4 kỹ năng toàn bộ học viên.
* Bộ lọc theo Ngôn ngữ và Cấp độ.
* Bảng **Top 10 câu hỏi có tỷ lệ học sinh làm sai cao nhất toàn hệ thống** để giảng viên nắm bắt chính xác kiến thức học sinh đang vướng mắc để bổ sung bài giảng.

### 6. Phân quyền Người dùng Chặt chẽ
* **Admin:** Trực tiếp khởi tạo và cấp tài khoản cho Giảng viên (đóng hoàn toàn đăng ký bên ngoài).
* **Giảng viên:** Biên soạn bài học 4 kỹ năng, tạo câu hỏi đề thi, xem Dashboard phân tích điểm yếu học sinh.
* **Học viên:** Đăng ký miễn phí, khảo sát mục tiêu, làm bài test đầu vào (Placement test), học theo lộ trình mở khóa cấp độ.

---

## 🔑 TÀI KHOẢN MẪU ĐĂNG NHẬP NHANH

| Vai trò | Email | Mật khẩu | Chú thích |
|---|---|---|---|
| **Quản trị viên (Admin)** | `admin@elearning.vn` | `admin123` | Quản lý hệ thống & Cấp tài khoản giảng viên |
| **Giảng viên Tiếng Anh** | `teacher_en@elearning.vn` | `teacher123` | Soạn bài 4 kỹ năng EN & Xem điểm yếu học sinh |
| **Giảng viên Tiếng Trung** | `teacher_zh@elearning.vn` | `teacher123` | Phụ trách tiếng Trung HSK |
| **Giảng viên Tiếng Hàn** | `teacher_ko@elearning.vn` | `teacher123` | Phụ trách tiếng Hàn TOPIK |
| **Giảng viên Tiếng Nhật** | `teacher_ja@elearning.vn` | `teacher123` | Phụ trách tiếng Nhật N5 - N2 |
| **Học viên 1** | `student1@elearning.vn` | `student123` | Đã có sẵn lịch sử làm bài & biểu đồ Radar 4 kỹ năng |
| **Học viên 2** | `student2@elearning.vn` | `student123` | Đang học theo lộ trình A1 |

*(Trên giao diện đăng nhập có sẵn 3 nút click điền nhanh tài khoản Admin, Giảng viên, Học viên).*

---

## 🚀 HƯỚNG DẪN KHỞI CHẠY TRÊN LARAGON

1. Mở ứng dụng **Laragon**, bấm **"Start All"** (khởi động Apache và MySQL).
2. Tạo Database và nạp dữ liệu mẫu:
   * **Cách 1 (Nhanh nhất):** Mở trình duyệt truy cập:  
     `http://localhost/QuanLyNgoaiNgu/init_db.php`
   * **Cách 2 (Qua HeidiSQL):** Mở HeidiSQL $\rightarrow$ Mở tệp `C:\laragon\www\QuanLyNgoaiNgu\database\schema.sql` $\rightarrow$ Nhấn **F9** để thực thi.
3. Truy cập ứng dụng tại:  
   **`http://localhost/QuanLyNgoaiNgu`** (hoặc `http://localhost/` nếu DocumentRoot trỏ vào thư mục này).
