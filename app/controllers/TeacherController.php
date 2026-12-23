<?php
require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/models/Language.php';
require_once dirname(__DIR__) . '/models/Lesson.php';
require_once dirname(__DIR__) . '/models/Exam.php';

class TeacherController {
    private $userModel;
    private $langModel;
    private $lessonModel;
    private $examModel;
    private $teacher;

    public function __construct() {
        $this->userModel = new User();
        $this->langModel = new Language();
        $this->lessonModel = new Lesson();
        $this->examModel = new Exam();
        $this->checkTeacher();
    }

    private function checkTeacher() {
        if (empty($_SESSION['user']) || ($_SESSION['user']['vai_tro'] !== 'giang_vien' && $_SESSION['user']['vai_tro'] !== 'admin')) {
            $_SESSION['flash_error'] = "Bạn cần quyền Giảng viên để truy cập tính năng này.";
            header("Location: index.php?action=login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $this->teacher = $this->userModel->getTeacherDetails($userId);
        if (!$this->teacher && $_SESSION['user']['vai_tro'] === 'admin') {
            // Nếu admin đang xem với tư cách giáo viên
            $this->teacher = [
                'ngon_ngu_phu_trach_id' => 1,
                'ten_ngon_ngu' => 'Tiếng Anh',
                'co_quoc_gia' => '🇬🇧'
            ];
        }
    }

    public function manageLessons() {
        $teacher = $this->teacher;
        $languageId = $teacher['ngon_ngu_phu_trach_id'] ?? 1;
        $levels = $this->langModel->getLevelsByLanguageId($languageId);
        
        $roadmaps = [];
        foreach ($levels as $lvl) {
            $rms = $this->langModel->getRoadmapsByLevelId($lvl['id']);
            foreach ($rms as $r) {
                $r['ten_cap_do'] = $lvl['ten_cap_do'];
                $roadmaps[] = $r;
            }
        }

        require_once dirname(__DIR__) . '/views/teacher/manage_lessons.php';
    }

    public function showAddLesson() {
        $teacher = $this->teacher;
        $languageId = $teacher['ngon_ngu_phu_trach_id'] ?? 1;
        $levels = $this->langModel->getLevelsByLanguageId($languageId);
        
        $roadmaps = [];
        foreach ($levels as $lvl) {
            $rms = $this->langModel->getRoadmapsByLevelId($lvl['id']);
            foreach ($rms as $r) {
                $r['ten_cap_do'] = $lvl['ten_cap_do'];
                $roadmaps[] = $r;
            }
        }

        require_once dirname(__DIR__) . '/views/teacher/add_lesson.php';
    }

    public function createLesson() {
        $roadmapId = (int)($_POST['roadmap_id'] ?? 0);
        $skill = trim($_POST['skill'] ?? 'chu_de');
        $order = (int)($_POST['order'] ?? 1);
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (empty($title) || empty($roadmapId)) {
            $_SESSION['flash_error'] = "Vui lòng nhập tên chủ đề bài học và chọn lộ trình.";
            header("Location: index.php?action=teacher_lessons");
            exit;
        }

        // Xử lý upload file audio tổng quan nếu có
        $audioFileName = null;
        if (!empty($_FILES['audio_file']['name']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['audio_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'])) {
                $audioFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '', $_FILES['audio_file']['name']);
                $uploadDir = dirname(__DIR__, 2) . '/public/uploads/audio/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                move_uploaded_file($_FILES['audio_file']['tmp_name'], $uploadDir . $audioFileName);
            }
        }

        $lessonId = $this->lessonModel->createLesson($roadmapId, $title, $skill, $order, $content, $audioFileName);

        // Lưu danh sách 5 - 10 từ vựng nòng cốt của chủ đề
        $words = $_POST['vocab_words'] ?? [];
        $ipas = $_POST['vocab_ipas'] ?? [];
        $means = $_POST['vocab_means'] ?? [];

        $vocabList = [];
        if (is_array($words)) {
            for ($i = 0; $i < count($words); $i++) {
                $w = trim($words[$i] ?? '');
                $m = trim($means[$i] ?? '');
                if (!empty($w) && !empty($m)) {
                    $vocabList[] = [
                        'tu_vung' => $w,
                        'phien_am' => trim($ipas[$i] ?? ''),
                        'nghia_tieng_viet' => $m,
                        'file_audio' => null
                    ];
                }
            }
        }

        if ($lessonId && !empty($vocabList)) {
            $this->lessonModel->saveVocabularies($lessonId, $vocabList);
        }

        $_SESSION['flash_success'] = "Tạo bài học chủ đề 4 kỹ năng thành công! Hệ thống đã tự động tích hợp 4 vòng luyện tập Nghe - Nói - Đọc - Viết.";
        header("Location: index.php?action=teacher_lessons");
        exit;
    }

    public function showEditLesson() {
        $id = (int)($_GET['id'] ?? 0);
        $lesson = $this->lessonModel->getLessonById($id);

        if (!$lesson) {
            $_SESSION['flash_error'] = "Không tìm thấy bài học cần chỉnh sửa.";
            header("Location: index.php?action=teacher_lessons");
            exit;
        }

        $teacher = $this->teacher;
        $languageId = $teacher['ngon_ngu_phu_trach_id'] ?? 1;
        $levels = $this->langModel->getLevelsByLanguageId($languageId);
        
        $roadmaps = [];
        foreach ($levels as $lvl) {
            $rms = $this->langModel->getRoadmapsByLevelId($lvl['id']);
            foreach ($rms as $r) {
                $r['ten_cap_do'] = $lvl['ten_cap_do'];
                $roadmaps[] = $r;
            }
        }

        $vocabularies = $this->lessonModel->getVocabulariesByLessonId($id);

        require_once dirname(__DIR__) . '/views/teacher/edit_lesson.php';
    }

    public function updateLesson() {
        $id = (int)($_POST['id'] ?? 0);
        $roadmapId = (int)($_POST['roadmap_id'] ?? 0);
        $skill = trim($_POST['skill'] ?? 'chu_de');
        $order = (int)($_POST['order'] ?? 1);
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if (empty($id) || empty($title) || empty($roadmapId)) {
            $_SESSION['flash_error'] = "Vui lòng nhập tên chủ đề bài học và chọn lộ trình.";
            header("Location: index.php?action=teacher_lessons");
            exit;
        }

        // Xử lý upload file audio nếu có
        $audioFileName = null;
        if (!empty($_FILES['audio_file']['name']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['audio_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'])) {
                $audioFileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '', $_FILES['audio_file']['name']);
                $uploadDir = dirname(__DIR__, 2) . '/public/uploads/audio/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                move_uploaded_file($_FILES['audio_file']['tmp_name'], $uploadDir . $audioFileName);
            }
        }

        $this->lessonModel->updateLesson($id, $roadmapId, $title, $skill, $order, $content, $audioFileName);

        // Lưu danh sách từ vựng nòng cốt
        $words = $_POST['vocab_words'] ?? [];
        $ipas = $_POST['vocab_ipas'] ?? [];
        $means = $_POST['vocab_means'] ?? [];

        $vocabList = [];
        if (is_array($words)) {
            for ($i = 0; $i < count($words); $i++) {
                $w = trim($words[$i] ?? '');
                $m = trim($means[$i] ?? '');
                if (!empty($w) && !empty($m)) {
                    $vocabList[] = [
                        'tu_vung' => $w,
                        'phien_am' => trim($ipas[$i] ?? ''),
                        'nghia_tieng_viet' => $m,
                        'file_audio' => null
                    ];
                }
            }
        }

        $this->lessonModel->saveVocabularies($id, $vocabList);

        $_SESSION['flash_success'] = "Cập nhật bài học chủ đề 4 kỹ năng thành công!";
        header("Location: index.php?action=teacher_lessons");
        exit;
    }

    public function deleteLesson() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->lessonModel->deleteLesson($id);
            $_SESSION['flash_success'] = "Đã xóa bài học thành công.";
        }
        header("Location: index.php?action=teacher_lessons");
        exit;
    }

    public function manageQuestions() {
        $teacher = $this->teacher;
        $languageId = $teacher['ngon_ngu_phu_trach_id'] ?? 1;
        $exams = $this->examModel->getExamsByLanguage($languageId);

        require_once dirname(__DIR__) . '/views/teacher/manage_questions.php';
    }

    public function showAddQuestion() {
        $teacher = $this->teacher;
        $languageId = $teacher['ngon_ngu_phu_trach_id'] ?? 1;
        
        // Lấy danh sách các Cấp độ đào tạo của bộ môn (A1, A2, B1...)
        $levels = $this->langModel->getLevelsByLanguageId($languageId);

        require_once dirname(__DIR__) . '/views/teacher/add_question.php';
    }

    public function createQuestion() {
        $targetLevel = trim($_POST['target_level'] ?? ($_POST['exam_id'] ?? 'dau_vao'));
        $skill = trim($_POST['skill'] ?? 'nghe');
        $qType = trim($_POST['question_type'] ?? 'trac_nghiem');
        $content = trim($_POST['content'] ?? '');
        $sampleSpeech = trim($_POST['sample_speech'] ?? null);
        $vietnamese = trim($_POST['vietnamese_sentence'] ?? null);
        $correctIndex = (int)($_POST['correct_index'] ?? 0);

        if (empty($content)) {
            $_SESSION['flash_error'] = "Vui lòng nhập nội dung câu hỏi.";
            header("Location: index.php?action=teacher_questions");
            exit;
        }

        // Tự động phân giải ID đề thi dựa trên Cấp độ (A1, A2...) và Kỹ năng (nghe, noi, doc, viet)
        $languageId = $this->teacher['ngon_ngu_phu_trach_id'] ?? 1;
        $examId = $this->examModel->resolveExamIdForLevelAndSkill($languageId, $targetLevel, $skill);

        $answers = [];
        if ($qType === 'trac_nghiem') {
            if (!empty($_POST['answers']) && is_array($_POST['answers'])) {
                foreach ($_POST['answers'] as $i => $a) {
                    if (!empty(trim($a['content'] ?? ''))) {
                        $answers[] = [
                            'content' => $a['content'],
                            'is_correct' => ($i == $correctIndex) ? 1 : 0
                        ];
                    }
                }
            }
        } elseif ($qType === 'thu_am') {
            if (!empty($sampleSpeech)) {
                $answers[] = [
                    'content' => $sampleSpeech,
                    'is_correct' => 1
                ];
            }
        } elseif ($qType === 'sap_xep') {
            // Các từ sắp xếp
            if (!empty($_POST['answers']) && is_array($_POST['answers'])) {
                $orderCount = 1;
                foreach ($_POST['answers'] as $a) {
                    if (!empty(trim($a['content'] ?? ''))) {
                        $answers[] = [
                            'content' => trim($a['content']),
                            'is_correct' => 1,
                            'word_order' => $orderCount++
                        ];
                    }
                }
            }
        } elseif ($qType === 'dich_cau') {
            // Bản dịch chuẩn (lấy từ đáp án 0)
            if (!empty($_POST['answers']) && is_array($_POST['answers'])) {
                foreach ($_POST['answers'] as $a) {
                    if (!empty(trim($a['content'] ?? ''))) {
                        $answers[] = [
                            'content' => trim($a['content']),
                            'is_correct' => 1
                        ];
                    }
                }
            }
        }

        $this->examModel->createQuestion($examId, $skill, $qType, $content, null, $sampleSpeech, $vietnamese, 2.0, $answers);
        $_SESSION['flash_success'] = "Tạo câu hỏi mới thành công!";
        header("Location: index.php?action=teacher_questions");
        exit;
    }

    public function showEditQuestion() {
        $id = (int)($_GET['id'] ?? 0);
        $question = $this->examModel->getQuestionById($id);
        if (!$question) {
            $_SESSION['flash_error'] = "Không tìm thấy câu hỏi này.";
            header("Location: index.php?action=teacher_questions");
            exit;
        }

        $teacher = $this->teacher;
        $exam = $this->examModel->getExamById($question['bai_kiem_tra_id']);

        require_once dirname(__DIR__) . '/views/teacher/edit_question.php';
    }

    public function updateQuestion() {
        $id = (int)($_POST['id'] ?? 0);
        $examId = (int)($_POST['exam_id'] ?? 0);
        $skill = trim($_POST['skill'] ?? 'nghe');
        $qType = trim($_POST['question_type'] ?? 'trac_nghiem');
        $content = trim($_POST['content'] ?? '');
        $score = (float)($_POST['score'] ?? 2.0);
        $sampleSpeech = trim($_POST['sample_speech'] ?? null);
        $vietnamese = trim($_POST['vietnamese_sentence'] ?? null);
        $correctIndex = (int)($_POST['correct_index'] ?? 0);

        if (empty($id) || empty($content)) {
            $_SESSION['flash_error'] = "Vui lòng nhập nội dung câu hỏi.";
            header("Location: index.php?action=view_exam&id=" . $examId);
            exit;
        }

        $answers = [];
        if ($qType === 'trac_nghiem') {
            if (!empty($_POST['answers']) && is_array($_POST['answers'])) {
                foreach ($_POST['answers'] as $i => $a) {
                    if (!empty(trim($a['content'] ?? ''))) {
                        $answers[] = [
                            'content' => trim($a['content']),
                            'is_correct' => ($i == $correctIndex) ? 1 : 0
                        ];
                    }
                }
            }
        } elseif ($qType === 'thu_am') {
            if (!empty($sampleSpeech)) {
                $answers[] = [
                    'content' => $sampleSpeech,
                    'is_correct' => 1
                ];
            }
        } elseif ($qType === 'sap_xep') {
            if (!empty($_POST['answers']) && is_array($_POST['answers'])) {
                $orderCount = 1;
                foreach ($_POST['answers'] as $a) {
                    if (!empty(trim($a['content'] ?? ''))) {
                        $answers[] = [
                            'content' => trim($a['content']),
                            'is_correct' => 1,
                            'word_order' => $orderCount++
                        ];
                    }
                }
            }
        } elseif ($qType === 'dich_cau') {
            if (!empty($_POST['answers']) && is_array($_POST['answers'])) {
                foreach ($_POST['answers'] as $a) {
                    if (!empty(trim($a['content'] ?? ''))) {
                        $answers[] = [
                            'content' => trim($a['content']),
                            'is_correct' => 1
                        ];
                    }
                }
            }
        }

        $this->examModel->updateQuestion($id, $skill, $qType, $content, $sampleSpeech, $vietnamese, $score, $answers);
        $_SESSION['flash_success'] = "Cập nhật câu hỏi thành công!";
        if ($examId > 0) {
            header("Location: index.php?action=view_exam&id=" . $examId);
        } else {
            header("Location: index.php?action=teacher_questions");
        }
        exit;
    }

    public function deleteQuestion() {
        $id = (int)($_GET['id'] ?? 0);
        $examId = (int)($_GET['exam_id'] ?? 0);
        if ($id > 0) {
            $this->examModel->deleteQuestion($id);
            $_SESSION['flash_success'] = "Đã xóa câu hỏi khỏi đề thi.";
        }
        if ($examId > 0) {
            header("Location: index.php?action=view_exam&id=" . $examId);
        } else {
            header("Location: index.php?action=teacher_questions");
        }
        exit;
    }

    public function showViewExam() {
        $examId = (int)($_GET['id'] ?? 0);
        $exam = $this->examModel->getExamById($examId);
        if (!$exam) {
            $_SESSION['flash_error'] = "Không tìm thấy bài thi này.";
            header("Location: index.php?action=teacher_questions");
            exit;
        }

        $teacher = $this->teacher;
        $questions = $this->examModel->getQuestionsByExam($examId);

        $skillCounts = ['nghe' => 0, 'noi' => 0, 'doc' => 0, 'viet' => 0];
        foreach ($questions as $q) {
            if (isset($skillCounts[$q['ky_nang']])) {
                $skillCounts[$q['ky_nang']]++;
            }
        }

        require_once dirname(__DIR__) . '/views/teacher/view_exam.php';
    }

    public function showEditExam() {
        $examId = (int)($_GET['id'] ?? 0);
        $exam = $this->examModel->getExamById($examId);
        if (!$exam) {
            $_SESSION['flash_error'] = "Không tìm thấy bài thi này.";
            header("Location: index.php?action=teacher_questions");
            exit;
        }

        $teacher = $this->teacher;
        $languageId = $teacher['ngon_ngu_phu_trach_id'] ?? 1;
        $levels = $this->langModel->getLevelsByLanguageId($languageId);

        require_once dirname(__DIR__) . '/views/teacher/edit_exam.php';
    }

    public function updateExam() {
        $examId = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $duration = (int)($_POST['duration'] ?? 15);
        $passingScore = (float)($_POST['passing_score'] ?? 60.0);
        $levelId = !empty($_POST['level_id']) ? (int)$_POST['level_id'] : null;

        if (empty($examId) || empty($title)) {
            $_SESSION['flash_error'] = "Vui lòng nhập đầy đủ tiêu đề bài thi.";
            header("Location: index.php?action=teacher_questions");
            exit;
        }

        $this->examModel->updateExam($examId, $title, $duration, $passingScore, $levelId);
        $_SESSION['flash_success'] = "Cập nhật bài thi thành công!";
        header("Location: index.php?action=teacher_questions");
        exit;
    }
}
