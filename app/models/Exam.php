<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/Subject.php';
require_once __DIR__ . '/Language.php';

class Exam {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getPlacementTestBySubject($subjectId) {
        $stmt = $this->db->prepare("
            SELECT bkt.*, bkt.mon_hoc_id AS ngon_ngu_id 
            FROM bai_kiem_tra bkt
            WHERE bkt.mon_hoc_id = :sid AND bkt.loai_bai_test = 'dau_vao' 
            LIMIT 1
        ");
        $stmt->execute(['sid' => $subjectId]);
        return $stmt->fetch();
    }

    public function getPlacementTestByLanguage($languageId) {
        return $this->getPlacementTestBySubject($languageId);
    }

    public function getExamById($id) {
        $stmt = $this->db->prepare("
            SELECT bkt.*, bkt.mon_hoc_id AS ngon_ngu_id,
                   mh.ten_mon_hoc, mh.bieu_tuong, mh.ma_mon_hoc,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.ma_mon_hoc AS ma_ngon_ngu,
                   cd.ten_cap_do, bh.ten_bai_hoc
            FROM bai_kiem_tra bkt
            JOIN mon_hoc mh ON bkt.mon_hoc_id = mh.id
            LEFT JOIN cap_do cd ON bkt.cap_do_id = cd.id
            LEFT JOIN bai_hoc bh ON bkt.bai_hoc_id = bh.id
            WHERE bkt.id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getExamsBySubject($subjectId) {
        $stmt = $this->db->prepare("
            SELECT bkt.*, bkt.mon_hoc_id AS ngon_ngu_id,
                   COALESCE(cd.ten_cap_do, cd_bh.ten_cap_do) AS ten_cap_do,
                   COALESCE(bkt.cap_do_id, bh.lo_trinh_id) AS cap_do_id_final,
                   bh.ten_bai_hoc,
                   (SELECT COUNT(*) FROM cau_hoi WHERE bai_kiem_tra_id = bkt.id) AS so_cau_hoi
            FROM bai_kiem_tra bkt
            LEFT JOIN cap_do cd ON bkt.cap_do_id = cd.id
            LEFT JOIN bai_hoc bh ON bkt.bai_hoc_id = bh.id
            LEFT JOIN cap_do cd_bh ON bh.lo_trinh_id = cd_bh.id
            WHERE bkt.mon_hoc_id = :sid AND bkt.loai_bai_test IN ('dau_vao', 'cap_do')
            ORDER BY 
                CASE WHEN bkt.loai_bai_test = 'dau_vao' THEN 0 ELSE 1 END ASC,
                COALESCE(bkt.cap_do_id, bh.lo_trinh_id) ASC,
                bkt.id ASC
        ");
        $stmt->execute(['sid' => $subjectId]);
        return $stmt->fetchAll();
    }

    public function getExamsByLanguage($languageId) {
        return $this->getExamsBySubject($languageId);
    }

    public function getQuestionsByExam($examId) {
        $stmt = $this->db->prepare("
            SELECT * FROM cau_hoi 
            WHERE bai_kiem_tra_id = :eid 
            ORDER BY id ASC
        ");
        $stmt->execute(['eid' => $examId]);
        $questions = $stmt->fetchAll();

        // Nếu là bài thi tổng kết cấp độ mà chưa có câu hỏi trực tiếp, tự động tổng hợp câu hỏi từ các bài học thuộc cấp độ đó
        if (empty($questions)) {
            $examInfo = $this->getExamById($examId);
            if ($examInfo && $examInfo['loai_bai_test'] === 'cap_do' && !empty($examInfo['cap_do_id'])) {
                $stmt2 = $this->db->prepare("
                    SELECT q.* FROM cau_hoi q
                    JOIN bai_kiem_tra bkt ON q.bai_kiem_tra_id = bkt.id
                    JOIN bai_hoc bh ON bkt.bai_hoc_id = bh.id
                    WHERE bh.lo_trinh_id = :cid
                    ORDER BY q.id ASC
                ");
                $stmt2->execute(['cid' => $examInfo['cap_do_id']]);
                $questions = $stmt2->fetchAll();
            }
        }

        foreach ($questions as &$q) {
            $ansStmt = $this->db->prepare("
                SELECT * FROM dap_an 
                WHERE cau_hoi_id = :qid 
                ORDER BY CASE WHEN thu_tu_tu IS NOT NULL THEN thu_tu_tu ELSE id END ASC
            ");
            $ansStmt->execute(['qid' => $q['id']]);
            $q['dap_an'] = $ansStmt->fetchAll();

            // Nếu là dạng sắp xếp, tạo mảng từ xáo trộn để học viên bấm
            if ($q['loai_cau_hoi'] === 'sap_xep') {
                $words = [];
                foreach ($q['dap_an'] as $da) {
                    $words[] = [
                        'id' => $da['id'],
                        'word' => $da['noi_dung_dap_an'],
                        'order' => $da['thu_tu_tu']
                    ];
                }
                $shuffled = $words;
                shuffle($shuffled);
                $q['tu_xao_tron'] = $shuffled;
            }
        }
        return $questions;
    }

    public function getQuestionById($id) {
        $stmt = $this->db->prepare("
            SELECT ch.*, bkt.tieu_de AS tieu_de_test, bkt.mon_hoc_id, bkt.mon_hoc_id AS ngon_ngu_id,
                   mh.ten_mon_hoc, mh.ma_mon_hoc, mh.bieu_tuong,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.ma_mon_hoc AS ma_ngon_ngu
            FROM cau_hoi ch
            JOIN bai_kiem_tra bkt ON ch.bai_kiem_tra_id = bkt.id
            JOIN mon_hoc mh ON bkt.mon_hoc_id = mh.id
            WHERE ch.id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $q = $stmt->fetch();
        if ($q) {
            $ansStmt = $this->db->prepare("SELECT * FROM dap_an WHERE cau_hoi_id = :qid ORDER BY id ASC");
            $ansStmt->execute(['qid' => $q['id']]);
            $q['dap_an'] = $ansStmt->fetchAll();
        }
        return $q;
    }

    public function createQuestion($examId, $skill, $questionType, $content, $audio = null, $sampleSpeech = null, $vietnameseSentence = null, $score = 1.0, $answers = []) {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO cau_hoi (bai_kiem_tra_id, ky_nang, loai_cau_hoi, noi_dung_cau_hoi, file_audio_cau_hoi, van_ban_mau_phat_am, cau_tieng_viet, diem)
                VALUES (:eid, :skill, :type, :content, :audio, :speech, :vn, :score)
            ");
            $stmt->execute([
                'eid' => $examId,
                'skill' => $skill,
                'type' => $questionType,
                'content' => $content,
                'audio' => $audio,
                'speech' => $sampleSpeech,
                'vn' => $vietnameseSentence,
                'score' => $score
            ]);
            $questionId = $this->db->lastInsertId();

            if (!empty($answers)) {
                $ansStmt = $this->db->prepare("
                    INSERT INTO dap_an (cau_hoi_id, noi_dung_dap_an, la_dap_an_dung, thu_tu_tu)
                    VALUES (:qid, :content, :is_correct, :word_order)
                ");
                foreach ($answers as $ans) {
                    $ansStmt->execute([
                        'qid' => $questionId,
                        'content' => trim($ans['content']),
                        'is_correct' => !empty($ans['is_correct']) ? 1 : 0,
                        'word_order' => isset($ans['word_order']) && $ans['word_order'] !== '' ? (int)$ans['word_order'] : null
                    ]);
                }
            }

            $this->db->commit();
            return $questionId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function deleteQuestion($id) {
        $stmt = $this->db->prepare("DELETE FROM cau_hoi WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function updateQuestion($questionId, $skill, $questionType, $content, $sampleSpeech = null, $vietnameseSentence = null, $score = 2.0, $answers = []) {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                UPDATE cau_hoi 
                SET ky_nang = :skill,
                    loai_cau_hoi = :type,
                    noi_dung_cau_hoi = :content,
                    van_ban_mau_phat_am = :speech,
                    cau_tieng_viet = :vn,
                    diem = :score
                WHERE id = :id
            ");
            $stmt->execute([
                'id' => $questionId,
                'skill' => $skill,
                'type' => $questionType,
                'content' => $content,
                'speech' => $sampleSpeech,
                'vn' => $vietnameseSentence,
                'score' => $score
            ]);

            // Cập nhật lại các đáp án
            if (!empty($answers)) {
                $delStmt = $this->db->prepare("DELETE FROM dap_an WHERE cau_hoi_id = :qid");
                $delStmt->execute(['qid' => $questionId]);

                $ansStmt = $this->db->prepare("
                    INSERT INTO dap_an (cau_hoi_id, noi_dung_dap_an, la_dap_an_dung, thu_tu_tu)
                    VALUES (:qid, :content, :is_correct, :word_order)
                ");
                foreach ($answers as $ans) {
                    $ansStmt->execute([
                        'qid' => $questionId,
                        'content' => trim($ans['content']),
                        'is_correct' => !empty($ans['is_correct']) ? 1 : 0,
                        'word_order' => isset($ans['word_order']) && $ans['word_order'] !== '' ? (int)$ans['word_order'] : null
                    ]);
                }
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function createExam($subjectId, $levelId, $lessonId, $title, $examType, $durationMinutes = 15, $passingScore = 50.0) {
        $stmt = $this->db->prepare("
            INSERT INTO bai_kiem_tra (mon_hoc_id, cap_do_id, bai_hoc_id, tieu_de, loai_bai_test, thoi_gian_phut, diem_dat)
            VALUES (:sid, :cid, :bid, :title, :type, :duration, :pass_score)
        ");
        $stmt->execute([
            'sid' => $subjectId,
            'cid' => $levelId ?: null,
            'bid' => $lessonId ?: null,
            'title' => $title,
            'type' => $examType,
            'duration' => $durationMinutes,
            'pass_score' => $passingScore
        ]);
        return $this->db->lastInsertId();
    }

    public function updateExam($id, $title, $durationMinutes = 15, $passingScore = 60.0, $levelId = null) {
        $stmt = $this->db->prepare("
            UPDATE bai_kiem_tra 
            SET tieu_de = :title,
                thoi_gian_phut = :duration,
                diem_dat = :pass_score,
                cap_do_id = :cid
            WHERE id = :id
        ");
        return $stmt->execute([
            'id' => $id,
            'title' => $title,
            'duration' => $durationMinutes,
            'pass_score' => $passingScore,
            'cid' => $levelId ?: null
        ]);
    }

    /**
     * Tự động phân giải ID đề thi dựa trên Cấp độ (A1, A2...) và Kỹ năng (nghe, noi, doc, viet)
     * Chỉ gắn vào Đề thi Khảo sát đầu vào hoặc Bài kiểm tra Tổng kết Cấp độ (để lên level).
     */
    public function resolveExamIdForLevelAndSkill($languageId, $targetLevel, $skill) {
        // 1. Nếu là Đề test đầu vào
        if ($targetLevel === 'dau_vao' || $targetLevel === 'placement' || (int)$targetLevel === 0) {
            $placement = $this->getPlacementTestByLanguage($languageId);
            if ($placement) {
                return (int)$placement['id'];
            }
            $currLang = (new Subject())->getSubjectById($languageId);
            $langTitle = $currLang ? $currLang['ten_mon_hoc'] : 'ngôn ngữ';
            return (int)$this->createExam($languageId, null, null, "Bài kiểm tra Đánh giá Năng lực Đầu vào môn " . $langTitle, 'dau_vao', 20, 60.0);
        }

        $capDoId = (int)$targetLevel;

        // 2. Tìm bài thi cấp độ (để lên level)
        $stmtCapDo = $this->db->prepare("SELECT id FROM bai_kiem_tra WHERE cap_do_id = :cid AND loai_bai_test = 'cap_do' LIMIT 1");
        $stmtCapDo->execute(['cid' => $capDoId]);
        $capDoExam = $stmtCapDo->fetch();
        if ($capDoExam) {
            return (int)$capDoExam['id'];
        }

        // Tạo bài thi cấp độ nếu chưa có
        $stmtCdInfo = $this->db->prepare("SELECT ten_cap_do FROM cap_do WHERE id = :cid LIMIT 1");
        $stmtCdInfo->execute(['cid' => $capDoId]);
        $cdInfo = $stmtCdInfo->fetch();
        $cdTitle = $cdInfo['ten_cap_do'] ?? "Cấp độ #{$capDoId}";
        return (int)$this->createExam($languageId, $capDoId, null, "Bài kiểm tra Tổng kết Cấp độ {$cdTitle} (Để lên level)", 'cap_do', 25, 60.0);
    }

    public function gradeAndSaveResult($studentId, $examId, $submittedAnswers, $durationSeconds = 0) {
        $exam = $this->getExamById($examId);
        if (!$exam) return false;

        $questions = $this->getQuestionsByExam($examId);
        $totalMaxScore = 0;
        $earnedScore = 0;
        $details = [];

        foreach ($questions as $q) {
            $qScore = (float)$q['diem'];
            $totalMaxScore += $qScore;
            $userAns = isset($submittedAnswers[$q['id']]) ? trim($submittedAnswers[$q['id']]) : '';
            $isCorrect = false;

            switch ($q['loai_cau_hoi']) {
                case 'trac_nghiem':
                case 'dung_sai':
                    foreach ($q['dap_an'] as $da) {
                        if ($da['la_dap_an_dung'] == 1 && (string)$da['id'] === (string)$userAns) {
                            $isCorrect = true;
                            break;
                        }
                    }
                    break;

                case 'thu_am':
                    $targetText = $this->normalizeString($q['van_ban_mau_phat_am']);
                    $spokenText = $this->normalizeString($userAns);
                    if ($targetText !== '' && ($spokenText === $targetText || similar_text($targetText, $spokenText, $percent) && $percent >= 80)) {
                        $isCorrect = true;
                    }
                    break;

                case 'sap_xep':
                    $correctWords = [];
                    foreach ($q['dap_an'] as $da) {
                        if ($da['la_dap_an_dung'] == 1) {
                            $correctWords[] = $da['noi_dung_dap_an'];
                        }
                    }
                    $correctSentence = $this->normalizeString(implode(' ', $correctWords));
                    $userSentence = $this->normalizeString($userAns);
                    if ($userSentence === $correctSentence) {
                        $isCorrect = true;
                    }
                    break;

                case 'dich_cau':
                case 'dien_khuyet':
                    $userTrans = $this->normalizeString($userAns);
                    foreach ($q['dap_an'] as $da) {
                        if ($da['la_dap_an_dung'] == 1) {
                            $correctTrans = $this->normalizeString($da['noi_dung_dap_an']);
                            if ($userTrans === $correctTrans) {
                                $isCorrect = true;
                                break;
                            }
                        }
                    }
                    break;
            }

            $itemEarned = $isCorrect ? $qScore : 0.0;
            if ($isCorrect) {
                $earnedScore += $qScore;
            }

            $details[] = [
                'cau_hoi_id' => $q['id'],
                'user_answer' => $userAns,
                'is_correct' => $isCorrect ? 1 : 0,
                'score' => $itemEarned
            ];
        }

        $percentage = $totalMaxScore > 0 ? round(($earnedScore / $totalMaxScore) * 100, 1) : 0;
        $isPassed = $percentage >= (float)$exam['diem_dat'] ? 1 : 0;

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("
                INSERT INTO ket_qua_bai_kiem_tra (hoc_vien_id, bai_kiem_tra_id, tong_diem, diem_dat_duoc, trang_thai_dat, thoi_gian_lam_giay)
                VALUES (:sid, :eid, :max_score, :earned, :passed, :time)
            ");
            $stmt->execute([
                'sid' => $studentId,
                'eid' => $examId,
                'max_score' => $totalMaxScore,
                'earned' => $earnedScore,
                'passed' => $isPassed,
                'time' => $durationSeconds
            ]);
            $resultId = $this->db->lastInsertId();

            $detailStmt = $this->db->prepare("
                INSERT INTO chi_tiet_bai_lam (ket_qua_id, cau_hoi_id, cau_tra_loi_hoc_vien, ket_qua_dung_sai, diem_dat_duoc)
                VALUES (:rid, :qid, :ans, :is_correct, :score)
            ");
            foreach ($details as $d) {
                $detailStmt->execute([
                    'rid' => $resultId,
                    'qid' => $d['cau_hoi_id'],
                    'ans' => $d['user_answer'],
                    'is_correct' => $d['is_correct'],
                    'score' => $d['score']
                ]);
            }

            $subjectModel = new Subject();
            if ($exam['loai_bai_test'] === 'cap_do' && $isPassed && $exam['cap_do_id']) {
                $subjectModel->unlockNextLevel($studentId, $exam['cap_do_id']);
            }

            if ($exam['loai_bai_test'] === 'dau_vao') {
                $firstLevel = $subjectModel->getFirstLevel($exam['mon_hoc_id']);
                if ($firstLevel) {
                    $subjectModel->ensureLevelUnlocked($studentId, $firstLevel['id']);
                    if ($percentage >= 75.0) {
                        $subjectModel->unlockNextLevel($studentId, $firstLevel['id']);
                    }
                }
            }

            $this->db->commit();
            return [
                'result_id' => $resultId,
                'total_max' => $totalMaxScore,
                'earned' => $earnedScore,
                'percentage' => $percentage,
                'is_passed' => $isPassed
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getExamResultDetails($resultId) {
        $stmt = $this->db->prepare("
            SELECT ct.*, ch.ky_nang, ch.loai_cau_hoi, ch.noi_dung_cau_hoi, ch.van_ban_mau_phat_am, ch.cau_tieng_viet, ch.diem AS diem_cau_hoi
            FROM chi_tiet_bai_lam ct
            JOIN cau_hoi ch ON ct.cau_hoi_id = ch.id
            WHERE ct.ket_qua_id = :rid
            ORDER BY ct.id ASC
        ");
        $stmt->execute(['rid' => $resultId]);
        $details = $stmt->fetchAll();

        foreach ($details as &$d) {
            $ansStmt = $this->db->prepare("SELECT * FROM dap_an WHERE cau_hoi_id = :qid ORDER BY id ASC");
            $ansStmt->execute(['qid' => $d['cau_hoi_id']]);
            $d['dap_an_list'] = $ansStmt->fetchAll();
        }
        return $details;
    }

    public function normalizeString($str) {
        if ($str === null) return '';
        $str = mb_strtolower(trim($str), 'UTF-8');
        $str = preg_replace('/[.,?!;:"\']/', '', $str);
        $str = preg_replace('/\s+/', ' ', $str);
        return trim($str);
    }
}
