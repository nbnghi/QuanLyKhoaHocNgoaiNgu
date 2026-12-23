<?php
require_once dirname(__DIR__) . '/models/Analytics.php';
require_once dirname(__DIR__) . '/models/Language.php';
require_once dirname(__DIR__) . '/models/User.php';

class AnalyticsController {
    private $analyticsModel;
    private $langModel;
    private $userModel;

    public function __construct() {
        $this->analyticsModel = new Analytics();
        $this->langModel = new Language();
        $this->userModel = new User();
    }

    /**
     * Báo cáo Năng lực Cá nhân của Học viên (Radar chart 4 kỹ năng)
     */
    public function personalAnalytics() {
        if (empty($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $studentDetails = $this->userModel->getStudentDetails($userId);
        $studentId = $studentDetails['hoc_vien_id'] ?? 1; // Default fallback to student 1

        $studentInfo = $studentDetails ?: $_SESSION['user'];
        $competencyRadar = $this->analyticsModel->getStudentCompetencyRadar($studentId);
        $weakestSkills = $this->analyticsModel->getWeakestSkills($studentId);
        $wrongQuestions = $this->analyticsModel->getStudentWrongQuestions($studentId);

        require_once dirname(__DIR__) . '/views/student/personal_analytics.php';
    }

    /**
     * Dashboard Thống kê Điểm yếu Học viên của Giảng viên & Admin
     */
    public function errorAnalytics() {
        if (empty($_SESSION['user']) || ($_SESSION['user']['vai_tro'] !== 'giang_vien' && $_SESSION['user']['vai_tro'] !== 'admin')) {
            $_SESSION['flash_error'] = "Chỉ Giảng viên và Quản trị viên mới có quyền xem Dashboard này.";
            header("Location: index.php?action=login");
            exit;
        }

        $allLanguages = $this->langModel->getAllLanguages();
        $languageId = !empty($_GET['language_id']) ? (int)$_GET['language_id'] : null;
        $levelId = !empty($_GET['level_id']) ? (int)$_GET['level_id'] : null;

        // Nếu là giảng viên và chưa chọn bộ lọc thì mặc định lấy ngôn ngữ của giảng viên
        if (!$languageId && $_SESSION['user']['vai_tro'] === 'giang_vien') {
            $teacherDetails = $this->userModel->getTeacherDetails($_SESSION['user']['id']);
            if ($teacherDetails && !empty($teacherDetails['ngon_ngu_phu_trach_id'])) {
                $languageId = $teacherDetails['ngon_ngu_phu_trach_id'];
            }
        }

        $allLevels = $languageId ? $this->langModel->getLevelsByLanguageId($languageId) : [];

        $skillFailureRates = $this->analyticsModel->getSystemSkillFailureRates($languageId, $levelId);
        $topFailedQuestions = $this->analyticsModel->getTopFailedQuestions($languageId, $levelId, 10);

        require_once dirname(__DIR__) . '/views/teacher/error_analytics.php';
    }
}
