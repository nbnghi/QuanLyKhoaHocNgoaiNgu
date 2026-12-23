<?php
require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/models/Language.php';
require_once dirname(__DIR__) . '/models/Lesson.php';
require_once dirname(__DIR__) . '/models/Exam.php';
require_once dirname(__DIR__) . '/models/Analytics.php';

class StudentController {
    private $userModel;
    private $langModel;
    private $lessonModel;
    private $examModel;
    private $analyticsModel;
    private $studentId;

    public function __construct() {
        $this->userModel = new User();
        $this->langModel = new Language();
        $this->lessonModel = new Lesson();
        $this->examModel = new Exam();
        $this->analyticsModel = new Analytics();
        $this->checkStudent();
    }

    private function checkStudent() {
        if (empty($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit;
        }

        // Nếu là admin hoặc giáo viên cũng cho phép xem giao diện học viên để trải nghiệm
        if (empty($_SESSION['user']['hoc_vien_id'])) {
            $details = $this->userModel->getStudentDetails($_SESSION['user']['id']);
            if ($details && !empty($details['hoc_vien_id'])) {
                $_SESSION['user']['hoc_vien_id'] = $details['hoc_vien_id'];
            } else {
                $_SESSION['user']['hoc_vien_id'] = 1; // Học viên mẫu mặc định
            }
        }
        $this->studentId = $_SESSION['user']['hoc_vien_id'];
    }

    public function showSurvey() {
        $languages = $this->langModel->getAllLanguages();
        $currentSurvey = $this->langModel->getStudentSurvey($this->studentId);
        require_once dirname(__DIR__) . '/views/student/survey.php';
    }

    public function saveSurvey() {
        $languageId = (int)($_POST['language_id'] ?? 1);
        $target = trim($_POST['target'] ?? 'Giao tiếp đời sống');
        $timePerDay = trim($_POST['time_per_day'] ?? '30 phút/ngày');
        $actionType = $_POST['submit_action'] ?? 'test';

        $this->langModel->saveSurvey($this->studentId, $languageId, $target, $timePerDay);
        $_SESSION['user']['mon_hoc_dang_hoc_id'] = $languageId;
        $_SESSION['user']['ngon_ngu_dang_hoc_id'] = $languageId;
        $this->userModel->updateActiveLanguage($this->studentId, $languageId);

        $lang = $this->langModel->getLanguageById($languageId);
        $langName = $lang['ten_ngon_ngu'] ?? 'ngôn ngữ bạn chọn';

        if ($actionType === 'path') {
            $_SESSION['flash_success'] = "Đã lưu mục tiêu học môn {$langName}! Hãy bắt đầu theo lộ trình 4 kỹ năng.";
            header("Location: index.php?action=learning_path");
        } else {
            $_SESSION['flash_success'] = "Đã chọn môn {$langName}! Hãy làm bài test đánh giá năng lực đầu vào.";
            $placementExam = $this->examModel->getPlacementTestByLanguage($languageId);
            $targetUrl = $placementExam ? "index.php?action=placement_test&exam_id=" . $placementExam['id'] : "index.php?action=placement_test&language_id=" . $languageId;
            header("Location: " . $targetUrl);
        }
        exit;
    }

    public function switchLanguage() {
        $languageId = (int)($_POST['language_id'] ?? 1);
        $this->userModel->updateActiveLanguage($this->studentId, $languageId);
        $_SESSION['user']['mon_hoc_dang_hoc_id'] = $languageId;
        $_SESSION['user']['ngon_ngu_dang_hoc_id'] = $languageId;

        $firstLevel = $this->langModel->getFirstLevel($languageId);
        if ($firstLevel) {
            $this->langModel->ensureLevelUnlocked($this->studentId, $firstLevel['id']);
        }

        header("Location: index.php?action=learning_path");
        exit;
    }

    public function learningPath() {
        // Chỉ lấy những môn mà học viên đã khảo sát hoặc bấm bắt đầu học
        $enrolledSubjects = $this->langModel->getStudentEnrolledSubjects($this->studentId);

        // Nếu chưa có môn nào trong dang_ky_mon_hoc, lấy từ khảo sát gần nhất
        if (empty($enrolledSubjects)) {
            $survey = $this->langModel->getStudentSurvey($this->studentId);
            $initSubjectId = $survey['mon_hoc_id'] ?? ($survey['ngon_ngu_id'] ?? ($_SESSION['user']['mon_hoc_dang_hoc_id'] ?? 1));
            $this->langModel->saveSurvey($this->studentId, $initSubjectId, 'Học tập & Rèn luyện kỹ năng', '30 phút/ngày');
            $enrolledSubjects = $this->langModel->getStudentEnrolledSubjects($this->studentId);
        }

        $allLanguages = $enrolledSubjects;

        $currentLangId = $_SESSION['user']['mon_hoc_dang_hoc_id'] ?? ($_SESSION['user']['ngon_ngu_dang_hoc_id'] ?? null);
        $enrolledIds = array_column($allLanguages, 'id');

        if (!$currentLangId || !in_array($currentLangId, $enrolledIds)) {
            $currentLangId = !empty($allLanguages) ? $allLanguages[0]['id'] : 1;
            $_SESSION['user']['mon_hoc_dang_hoc_id'] = $currentLangId;
            $_SESSION['user']['ngon_ngu_dang_hoc_id'] = $currentLangId;
            $this->userModel->updateActiveLanguage($this->studentId, $currentLangId);
        }

        $currentLanguage = $this->langModel->getLanguageById($currentLangId) ?: ($allLanguages[0] ?? null);
        $levels = $currentLanguage ? $this->langModel->getStudentLevelsWithStatus($this->studentId, $currentLanguage['id']) : [];
        $dailyGoalStats = $this->analyticsModel->getStudentLearningStreakAndGoal($this->studentId, $currentLanguage['id'] ?? null);

        require_once dirname(__DIR__) . '/views/student/learning_path.php';
    }

    public function lessonView() {
        $lessonId = (int)($_GET['id'] ?? 0);
        $lesson = $this->lessonModel->getLessonById($lessonId);

        if (!$lesson) {
            $_SESSION['flash_error'] = "Không tìm thấy bài học này.";
            header("Location: index.php?action=learning_path");
            exit;
        }

        // Lấy danh sách từ vựng nòng cốt của bài học
        $vocabularies = $this->lessonModel->getVocabulariesByLessonId($lessonId);

        // Lấy bài kiểm tra bài học nếu có (dành cho bài tập bổ trợ)
        $subjectId = $lesson['mon_hoc_id'] ?? ($lesson['ngon_ngu_id'] ?? 1);
        $lessonExams = $this->examModel->getExamsBySubject($subjectId);
        $lessonExam = null;
        foreach ($lessonExams as $ex) {
            if ($ex['loai_bai_test'] === 'bai_hoc' && $ex['bai_hoc_id'] == $lessonId) {
                $lessonExam = $ex;
                break;
            }
        }

        require_once dirname(__DIR__) . '/views/student/lesson_view.php';
    }

    public function completeLesson() {
        $lessonId = (int)($_POST['lesson_id'] ?? 0);
        if ($lessonId > 0) {
            $this->lessonModel->markLessonCompleted($this->studentId, $lessonId);
            $_SESSION['flash_success'] = "Tuyệt vời! Bạn đã hoàn thành bài học này.";
        }
        header("Location: index.php?action=learning_path");
        exit;
    }

    public function showPlacementTest() {
        $examId = (int)($_GET['exam_id'] ?? 0);
        $languageId = (int)($_GET['language_id'] ?? ($_GET['subject_id'] ?? 0));

        if ($examId > 0) {
            $exam = $this->examModel->getExamById($examId);
        } elseif ($languageId > 0) {
            $exam = $this->examModel->getPlacementTestByLanguage($languageId);
        } else {
            // Lấy từ session hoặc database của học viên
            $studentDetails = $this->userModel->getStudentDetails($_SESSION['user']['id']);
            $currentLangId = $studentDetails['mon_hoc_dang_hoc_id'] ?? ($studentDetails['ngon_ngu_dang_hoc_id'] ?? ($_SESSION['user']['mon_hoc_dang_hoc_id'] ?? ($_SESSION['user']['ngon_ngu_dang_hoc_id'] ?? 1)));
            $exam = $this->examModel->getPlacementTestByLanguage($currentLangId);
        }

        if (!$exam) {
            $targetLangId = $languageId ?: ($_SESSION['user']['mon_hoc_dang_hoc_id'] ?? ($_SESSION['user']['ngon_ngu_dang_hoc_id'] ?? 1));
            $currLang = $this->langModel->getLanguageById($targetLangId);
            $langTitle = $currLang ? $currLang['ten_ngon_ngu'] : 'môn học';
            $examId = $this->examModel->createExam($targetLangId, null, null, "Bài kiểm tra Đánh giá Năng lực Đầu vào môn " . $langTitle, 'dau_vao', 15, 60.0);
            $exam = $this->examModel->getExamById($examId);
        }

        $questions = $this->examModel->getQuestionsByExam($exam['id']);

        require_once dirname(__DIR__) . '/views/student/placement_test.php';
    }

    public function submitExam() {
        $examId = (int)($_POST['exam_id'] ?? 0);
        $answers = $_POST['answers'] ?? [];
        $durationSeconds = (int)($_POST['duration_seconds'] ?? 0);

        $gradeResult = $this->examModel->gradeAndSaveResult($this->studentId, $examId, $answers, $durationSeconds);
        if (!$gradeResult) {
            $_SESSION['flash_error'] = "Lỗi nộp bài kiểm tra.";
            header("Location: index.php?action=learning_path");
            exit;
        }

        // Chuyển tới trang kết quả
        header("Location: index.php?action=exam_result&id=" . $gradeResult['result_id']);
        exit;
    }

    public function showExamResult() {
        $resultId = (int)($_GET['id'] ?? 0);
        $details = $this->examModel->getExamResultDetails($resultId);

        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM ket_qua_bai_kiem_tra WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $resultId]);
        $result = $stmt->fetch();

        if (!$result) {
            header("Location: index.php?action=learning_path");
            exit;
        }

        $exam = $this->examModel->getExamById($result['bai_kiem_tra_id']);

        require_once dirname(__DIR__) . '/views/student/exam_result.php';
    }

    public function redoQuestion() {
        $questionId = (int)($_GET['id'] ?? 0);
        $question = $this->examModel->getQuestionById($questionId);

        if (!$question) {
            $_SESSION['flash_error'] = "Không tìm thấy câu hỏi này.";
            header("Location: index.php?action=personal_analytics");
            exit;
        }

        require_once dirname(__DIR__) . '/views/student/redo_question.php';
    }

    public function redoQuestionPost() {
        $questionId = (int)($_POST['question_id'] ?? 0);
        $answer = trim($_POST['answer'] ?? '');
        $question = $this->examModel->getQuestionById($questionId);

        if (!$question) {
            header("Location: index.php?action=personal_analytics");
            exit;
        }

        $isCorrect = false;
        if ($question['loai_cau_hoi'] === 'trac_nghiem') {
            foreach ($question['dap_an'] as $da) {
                if ($da['la_dap_an_dung'] == 1 && (string)$da['id'] === (string)$answer) {
                    $isCorrect = true;
                    break;
                }
            }
        } elseif ($question['loai_cau_hoi'] === 'thu_am') {
            $normUser = $this->examModel->normalizeString($answer);
            $normTarget = $this->examModel->normalizeString($question['van_ban_mau_phat_am']);
            if ($normUser === $normTarget || similar_text($normUser, $normTarget, $pct) && $pct >= 80) {
                $isCorrect = true;
            }
        } elseif ($question['loai_cau_hoi'] === 'sap_xep') {
            $correctWords = [];
            foreach ($question['dap_an'] as $da) {
                if ($da['la_dap_an_dung'] == 1) {
                    $correctWords[] = $da['noi_dung_dap_an'];
                }
            }
            if ($this->examModel->normalizeString($answer) === $this->examModel->normalizeString(implode(' ', $correctWords))) {
                $isCorrect = true;
            }
        } elseif ($question['loai_cau_hoi'] === 'dich_cau') {
            $normUser = $this->examModel->normalizeString($answer);
            foreach ($question['dap_an'] as $da) {
                if ($da['la_dap_an_dung'] == 1 && $normUser === $this->examModel->normalizeString($da['noi_dung_dap_an'])) {
                    $isCorrect = true;
                    break;
                }
            }
        }

        if ($isCorrect) {
            // Cập nhật câu sai thành câu đúng trong chi_tiet_bai_lam
            $db = Database::connect();
            $upd = $db->prepare("
                UPDATE chi_tiet_bai_lam ct
                JOIN ket_qua_bai_kiem_tra kq ON ct.ket_qua_id = kq.id
                SET ct.ket_qua_dung_sai = 1, ct.cau_tra_loi_hoc_vien = :ans, ct.diem_dat_duoc = :score
                WHERE kq.hoc_vien_id = :sid AND ct.cau_hoi_id = :qid
            ");
            $upd->execute([
                'ans' => $answer,
                'score' => $question['diem'],
                'sid' => $this->studentId,
                'qid' => $questionId
            ]);
            $_SESSION['flash_success'] = "🎉 Xuất sắc! Bạn đã trả lời hoàn toàn chính xác và khắc phục thành công câu sai này!";
        } else {
            $_SESSION['flash_error'] = "Câu trả lời vẫn chưa chính xác. Bạn đã nhập: '{$answer}'. Hãy thử lại lần nữa nhé!";
        }

        header("Location: index.php?action=personal_analytics");
        exit;
    }
}
