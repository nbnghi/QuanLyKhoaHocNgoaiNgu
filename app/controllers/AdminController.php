<?php
require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/models/Language.php';
require_once dirname(__DIR__) . '/models/Analytics.php';

class AdminController {
    private $userModel;
    private $langModel;
    private $analyticsModel;

    public function __construct() {
        $this->userModel = new User();
        $this->langModel = new Language();
        $this->analyticsModel = new Analytics();
        $this->checkAdmin();
    }

    private function checkAdmin() {
        if (empty($_SESSION['user']) || $_SESSION['user']['vai_tro'] !== 'admin') {
            $_SESSION['flash_error'] = "Bạn không có quyền truy cập khu vực Quản trị.";
            header("Location: index.php?action=login");
            exit;
        }
    }

    public function dashboard() {
        $stats = $this->analyticsModel->getSystemOverviewStats();
        $teachers = $this->userModel->getAllTeachers();
        $languages = $this->langModel->getAllLanguages();
        require_once dirname(__DIR__) . '/views/admin/dashboard.php';
    }

    public function showCreateTeacher() {
        $languages = $this->langModel->getAllLanguages();
        $teachers = $this->userModel->getAllTeachers();
        require_once dirname(__DIR__) . '/views/admin/create_teacher.php';
    }

    public function viewTeacher() {
        $userId = (int)($_GET['id'] ?? 0);
        $teacher = $this->userModel->getTeacherDetails($userId);

        if (!$teacher) {
            $_SESSION['flash_error'] = "Không tìm thấy thông tin giảng viên.";
            header("Location: index.php?action=create_teacher");
            exit;
        }

        $assignedSubjects = $this->userModel->getTeacherAssignedSubjects($teacher['giang_vien_id']);
        $stats = $this->userModel->getTeacherStats($teacher['giang_vien_id'], $teacher['mon_hoc_phu_trach_id']);

        require_once dirname(__DIR__) . '/views/admin/view_teacher.php';
    }

    public function showEditTeacher() {
        $userId = (int)($_GET['id'] ?? 0);
        $teacher = $this->userModel->getTeacherDetails($userId);

        if (!$teacher) {
            $_SESSION['flash_error'] = "Không tìm thấy giảng viên cần sửa.";
            header("Location: index.php?action=create_teacher");
            exit;
        }

        $languages = $this->langModel->getAllLanguages();
        $assignedSubjects = $this->userModel->getTeacherAssignedSubjects($teacher['giang_vien_id']);

        require_once dirname(__DIR__) . '/views/admin/edit_teacher.php';
    }

    public function createTeacher() {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $customSubject = trim($_POST['custom_subject'] ?? '');
        $specialty = trim($_POST['specialty'] ?? '');
        $bio = trim($_POST['bio'] ?? '');

        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['flash_error'] = "Vui lòng nhập đầy đủ họ tên, email và mật khẩu.";
            header("Location: index.php?action=create_teacher");
            exit;
        }

        if ($this->userModel->findByEmail($email)) {
            $_SESSION['flash_error'] = "Email này đã tồn tại trong hệ thống.";
            header("Location: index.php?action=create_teacher");
            exit;
        }

        // Nếu admin tự gõ môn học mới (Toán, Lý, Hóa, Sinh...)
        if (!empty($customSubject)) {
            $subjectId = $this->langModel->findOrCreateSubject($customSubject);
        } elseif ($subjectId <= 0) {
            $subjectId = 1; // Mặc định Tiếng Anh
        }

        try {
            $this->userModel->createTeacher($name, $email, $password, $subjectId, $specialty, $bio);
            $_SESSION['flash_success'] = "Cấp tài khoản giảng viên thành công cho " . htmlspecialchars($name) . "!";
        } catch (Exception $e) {
            $_SESSION['flash_error'] = "Lỗi tạo giảng viên: " . $e->getMessage();
        }

        header("Location: index.php?action=create_teacher");
        exit;
    }

    public function editTeacherPost() {
        $userId = (int)($_POST['user_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $customSubject = trim($_POST['custom_subject'] ?? '');
        $specialty = trim($_POST['specialty'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $returnTo = trim($_POST['return_to'] ?? '');

        if ($userId <= 0 || empty($name) || empty($email)) {
            $_SESSION['flash_error'] = "Dữ liệu cập nhật không hợp lệ.";
            header("Location: index.php?action=create_teacher");
            exit;
        }

        // Xử lý nếu tự nhập môn học mới
        if (!empty($customSubject)) {
            $subjectId = $this->langModel->findOrCreateSubject($customSubject);
        } elseif ($subjectId <= 0) {
            $subjectId = 1;
        }

        try {
            $this->userModel->updateTeacher($userId, $name, $email, $subjectId, $specialty, $bio, $newPassword ?: null);
            $_SESSION['flash_success'] = "Cập nhật thông tin giảng viên " . htmlspecialchars($name) . " thành công!";
        } catch (Exception $e) {
            $_SESSION['flash_error'] = "Lỗi cập nhật: " . $e->getMessage();
        }

        if ($returnTo === 'view') {
            header("Location: index.php?action=view_teacher&id=" . $userId);
        } else {
            header("Location: index.php?action=create_teacher");
        }
        exit;
    }

    public function toggleTeacherStatus() {
        $userId = (int)($_GET['id'] ?? 0);
        $returnTo = trim($_GET['return_to'] ?? '');
        if ($userId > 0) {
            $this->userModel->toggleUserStatus($userId);
            $_SESSION['flash_success'] = "Đã thay đổi trạng thái tài khoản thành công!";
        }
        if ($returnTo === 'view') {
            header("Location: index.php?action=view_teacher&id=" . $userId);
        } else {
            header("Location: index.php?action=create_teacher");
        }
        exit;
    }

    public function deleteTeacher() {
        $userId = (int)($_GET['id'] ?? 0);
        if ($userId > 0) {
            $this->userModel->deleteTeacher($userId);
            $_SESSION['flash_success'] = "Đã xóa tài khoản giảng viên thành công.";
        }
        header("Location: index.php?action=create_teacher");
        exit;
    }
}
