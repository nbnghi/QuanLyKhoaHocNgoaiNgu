<?php
require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/models/Subject.php';
require_once dirname(__DIR__) . '/models/Exam.php';
require_once dirname(__DIR__) . '/models/Analytics.php';

class HomeController {
    private $userModel;
    private $subjectModel;
    private $examModel;
    private $analyticsModel;

    public function __construct() {
        $this->userModel = new User();
        $this->subjectModel = new Subject();
        $this->examModel = new Exam();
        $this->analyticsModel = new Analytics();
    }

    public function index() {
        $currentUser = $_SESSION['user'] ?? null;

        // Lấy danh sách tất cả các môn học có nội dung cấp độ đào tạo
        $rawSubjects = $this->subjectModel->getAllSubjects();
        $subjects = [];
        foreach ($rawSubjects as $s) {
            $levels = $this->subjectModel->getLevelsBySubjectId($s['id']);
            $s['levels'] = $levels;
            $s['total_levels'] = count($levels);

            // Giảng viên & số bài học cho từng khóa học
            $s['teacher'] = $this->subjectModel->getSubjectTeacher($s['id']);
            $s['total_lessons'] = $this->subjectModel->getSubjectLessonCount($s['id']);

            // Chỉ hiển thị môn học nào đã có nội dung cấp độ đào tạo
            if ($s['total_levels'] > 0) {
                $subjects[] = $s;
            }
        }

        // Lấy danh sách đội ngũ giảng viên tiêu biểu
        $teachers = $this->userModel->getAllTeachers();

        // Lấy danh sách đánh giá từ học viên thật trong database
        $reviews = $this->subjectModel->getFeaturedReviews(8);

        // Lấy bảng xếp hạng môn học được học nhiều nhất hệ thống
        $topStudiedSubjects = $this->subjectModel->getMostStudiedSubjects(4);
        $mostStudiedSubject = $topStudiedSubjects[0] ?? ($subjects[0] ?? null);

        // Xử lý dữ liệu cá nhân hóa theo từng vai trò nếu đã đăng nhập
        $studentDetails = null;
        $enrolledSubjects = [];
        $enrolledSubjectIds = [];
        $activeSubject = null;
        $currentLevel = null;
        $teacherDetails = null;
        $assignedSubjects = [];
        $overviewStats = null;
        $dailyGoalStats = null;

        if ($currentUser) {
            $role = $currentUser['vai_tro'];

            if ($role === 'hoc_vien') {
                $studentDetails = $this->userModel->getStudentDetails($currentUser['id']);
                $studentId = $studentDetails['hoc_vien_id'] ?? 1;

                // Các môn học viên đã ghi danh
                $enrolledSubjects = $this->subjectModel->getStudentEnrolledSubjects($studentId);
                $enrolledSubjectIds = array_column($enrolledSubjects, 'id');

                // Môn học đang kích hoạt hiện tại
                $activeSubjectId = $studentDetails['mon_hoc_dang_hoc_id'] ?? ($currentUser['mon_hoc_dang_hoc_id'] ?? ($subjects[0]['id'] ?? 1));
                $activeSubject = $this->subjectModel->getSubjectById($activeSubjectId);

                // Nếu môn đang học chưa có trong danh sách đăng ký -> tự động ghi danh
                if (!in_array($activeSubjectId, $enrolledSubjectIds)) {
                    $enrolledSubjectIds[] = $activeSubjectId;
                }

                // Cấp độ và tiến độ hiện tại của môn đang học
                $studentLevels = $this->subjectModel->getStudentLevelsWithStatus($studentId, $activeSubjectId);
                foreach ($studentLevels as $lvl) {
                    if ($lvl['trang_thai_khoa'] === 'mo_khoa' || $lvl['trang_thai_khoa'] === 'hoan_thanh') {
                        $currentLevel = $lvl;
                    }
                }
                if (!$currentLevel && !empty($studentLevels)) {
                    $currentLevel = $studentLevels[0];
                }

                // Mục tiêu hằng ngày & chuỗi ngày học liên tiếp (Learning Streak)
                $dailyGoalStats = $this->analyticsModel->getStudentLearningStreakAndGoal($studentId, $activeSubjectId);
            } elseif ($role === 'giang_vien') {
                $teacherDetails = $this->userModel->getTeacherDetails($currentUser['id']);
                if ($teacherDetails && !empty($teacherDetails['giang_vien_id'])) {
                    $assignedSubjects = $this->userModel->getTeacherAssignedSubjects($teacherDetails['giang_vien_id']);
                }
            } elseif ($role === 'admin') {
                $overviewStats = $this->analyticsModel->getSystemOverviewStats();
            }
        }

        require_once dirname(__DIR__) . '/views/home/index.php';
    }

    public function enrollSubject() {
        $subjectId = (int)($_GET['id'] ?? 1);
        $currentUser = $_SESSION['user'] ?? null;

        if (!$currentUser) {
            $_SESSION['flash_error'] = "Vui lòng đăng nhập hoặc đăng ký tài khoản để bắt đầu học môn này!";
            header("Location: index.php?action=login");
            exit;
        }

        if ($currentUser['vai_tro'] === 'hoc_vien') {
            $studentDetails = $this->userModel->getStudentDetails($currentUser['id']);
            $studentId = $studentDetails['hoc_vien_id'] ?? 1;

            // Đăng ký môn học và kích hoạt làm môn active (giữ nguyên mục tiêu hằng ngày hiện tại nếu đã khảo sát)
            $existingSurvey = $this->subjectModel->getStudentSurvey($studentId);
            $savedTarget = !empty($existingSurvey['muc_tieu_hoc']) ? $existingSurvey['muc_tieu_hoc'] : 'Học tập & Rèn luyện kỹ năng';
            $savedTimeGoal = !empty($existingSurvey['thoi_gian_moi_ngay']) ? $existingSurvey['thoi_gian_moi_ngay'] : '30 phút/ngày';
            $this->subjectModel->saveSurvey($studentId, $subjectId, $savedTarget, $savedTimeGoal);
            $_SESSION['user']['mon_hoc_dang_hoc_id'] = $subjectId;
            $_SESSION['user']['ngon_ngu_dang_hoc_id'] = $subjectId;

            $subj = $this->subjectModel->getSubjectById($subjectId);
            $subjName = $subj['ten_mon_hoc'] ?? 'môn học mới';

            $_SESSION['flash_success'] = "Tuyệt vời! Bạn đã chọn môn {$subjName}. Hãy tiếp tục theo lộ trình học tập!";
            header("Location: index.php?action=learning_path");
            exit;
        }

        // Nếu admin hoặc giảng viên click thì chuyển thẳng vào lộ trình để xem thử
        $_SESSION['user']['mon_hoc_dang_hoc_id'] = $subjectId;
        $_SESSION['user']['ngon_ngu_dang_hoc_id'] = $subjectId;
        header("Location: index.php?action=learning_path");
        exit;
    }
}
