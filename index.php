<?php
/**
 * Main Front Router
 * Dự án: Hệ Thống Học Ngoại Ngữ Trực Tuyến & Cá Nhân Hóa 4 Kỹ Năng (QuanLyNgoaiNgu)
 */

// Đảm bảo thư mục lưu session hoạt động ổn định
$sessDir = __DIR__ . '/sessions';
if (!is_dir($sessDir)) {
    @mkdir($sessDir, 0777, true);
}
if (is_dir($sessDir)) {
    @session_save_path($sessDir);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Khởi tạo Database nếu chưa tồn tại
require_once __DIR__ . '/app/config/database.php';
try {
    Database::connect();
} catch (Exception $e) {
    // Error view is rendered inside connect()
}

// Autoload Controllers
require_once __DIR__ . '/app/controllers/HomeController.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/AdminController.php';
require_once __DIR__ . '/app/controllers/TeacherController.php';
require_once __DIR__ . '/app/controllers/StudentController.php';
require_once __DIR__ . '/app/controllers/AnalyticsController.php';

$action = $_GET['action'] ?? 'home';

switch ($action) {
    // Trang chủ
    case 'home':
        (new HomeController())->index();
        break;
    case 'enroll_subject':
        (new HomeController())->enrollSubject();
        break;

    // Xác thực
    case 'login':
        (new AuthController())->showLogin();
        break;
    case 'login_post':
        (new AuthController())->login();
        break;
    case 'register':
        (new AuthController())->showRegister();
        break;
    case 'register_post':
        (new AuthController())->register();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;

    // Admin
    case 'admin_dashboard':
        (new AdminController())->dashboard();
        break;
    case 'create_teacher':
        (new AdminController())->showCreateTeacher();
        break;
    case 'view_teacher':
        (new AdminController())->viewTeacher();
        break;
    case 'edit_teacher':
        (new AdminController())->showEditTeacher();
        break;
    case 'create_teacher_post':
        (new AdminController())->createTeacher();
        break;
    case 'edit_teacher_post':
        (new AdminController())->editTeacherPost();
        break;
    case 'toggle_teacher_status':
        (new AdminController())->toggleTeacherStatus();
        break;
    case 'delete_teacher':
        (new AdminController())->deleteTeacher();
        break;

    // Teacher
    case 'teacher_lessons':
        (new TeacherController())->manageLessons();
        break;
    case 'add_lesson':
        (new TeacherController())->showAddLesson();
        break;
    case 'create_lesson_post':
        (new TeacherController())->createLesson();
        break;
    case 'edit_lesson':
        (new TeacherController())->showEditLesson();
        break;
    case 'edit_lesson_post':
        (new TeacherController())->updateLesson();
        break;
    case 'delete_lesson':
        (new TeacherController())->deleteLesson();
        break;
    case 'teacher_questions':
        (new TeacherController())->manageQuestions();
        break;
    case 'view_exam':
        (new TeacherController())->showViewExam();
        break;
    case 'edit_exam':
        (new TeacherController())->showEditExam();
        break;
    case 'edit_exam_post':
        (new TeacherController())->updateExam();
        break;
    case 'add_question':
        (new TeacherController())->showAddQuestion();
        break;
    case 'edit_question':
        (new TeacherController())->showEditQuestion();
        break;
    case 'edit_question_post':
        (new TeacherController())->updateQuestion();
        break;
    case 'create_question_post':
        (new TeacherController())->createQuestion();
        break;
    case 'delete_question':
        (new TeacherController())->deleteQuestion();
        break;

    // Student & Core 4 Skills Learning
    case 'survey':
        (new StudentController())->showSurvey();
        break;
    case 'survey_post':
        (new StudentController())->saveSurvey();
        break;
    case 'switch_language':
        (new StudentController())->switchLanguage();
        break;
    case 'learning_path':
        (new StudentController())->learningPath();
        break;
    case 'lesson_view':
        (new StudentController())->lessonView();
        break;
    case 'complete_lesson':
        (new StudentController())->completeLesson();
        break;
    case 'placement_test':
        (new StudentController())->showPlacementTest();
        break;
    case 'submit_exam_post':
        (new StudentController())->submitExam();
        break;
    case 'exam_result':
        (new StudentController())->showExamResult();
        break;
    case 'redo_question':
        (new StudentController())->redoQuestion();
        break;
    case 'redo_question_post':
        (new StudentController())->redoQuestionPost();
        break;

    // Analytics Dashboards (Học viên & Giảng viên)
    case 'personal_analytics':
        (new AnalyticsController())->personalAnalytics();
        break;
    case 'error_analytics':
        (new AnalyticsController())->errorAnalytics();
        break;

    default:
        header("Location: index.php?action=home");
        break;
}
