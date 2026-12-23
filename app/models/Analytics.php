<?php
require_once dirname(__DIR__) . '/config/database.php';

class Analytics {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    /**
     * BÁO CÁO NĂNG LỰC CÁ NHÂN HỌC VIÊN
     * Tính toán điểm và tỷ lệ chính xác theo 4 kỹ năng (Nghe, Nói, Đọc, Viết)
     */
    public function getStudentCompetencyRadar($studentId) {
        $stmt = $this->db->prepare("
            SELECT 
                ch.ky_nang,
                COUNT(ct.id) AS tong_so_cau,
                SUM(CASE WHEN ct.ket_qua_dung_sai = 1 THEN 1 ELSE 0 END) AS so_cau_dung,
                ROUND((SUM(CASE WHEN ct.ket_qua_dung_sai = 1 THEN 1 ELSE 0 END) / COUNT(ct.id)) * 100, 1) AS ti_le_chinh_xac
            FROM chi_tiet_bai_lam ct
            JOIN cau_hoi ch ON ct.cau_hoi_id = ch.id
            JOIN ket_qua_bai_kiem_tra kq ON ct.ket_qua_id = kq.id
            WHERE kq.hoc_vien_id = :sid
            GROUP BY ch.ky_nang
        ");
        $stmt->execute(['sid' => $studentId]);
        $rows = $stmt->fetchAll();

        // Chuẩn hóa đảm bảo luôn có đủ 4 kỹ năng
        $defaultSkills = [
            'nghe' => ['ten' => 'Nghe (Listening)', 'tong' => 0, 'dung' => 0, 'ti_le' => 0],
            'noi'  => ['ten' => 'Nói (Speaking)',   'tong' => 0, 'dung' => 0, 'ti_le' => 0],
            'doc'  => ['ten' => 'Đọc (Reading)',    'tong' => 0, 'dung' => 0, 'ti_le' => 0],
            'viet' => ['ten' => 'Viết (Writing)',   'tong' => 0, 'dung' => 0, 'ti_le' => 0]
        ];

        foreach ($rows as $r) {
            $k = $r['ky_nang'];
            if (isset($defaultSkills[$k])) {
                $defaultSkills[$k]['tong'] = (int)$r['tong_so_cau'];
                $defaultSkills[$k]['dung'] = (int)$r['so_cau_dung'];
                $defaultSkills[$k]['ti_le'] = (float)$r['ti_le_chinh_xac'];
            }
        }

        return $defaultSkills;
    }

    /**
     * Phát hiện các kỹ năng yếu nhất của học viên
     */
    public function getWeakestSkills($studentId) {
        $radar = $this->getStudentCompetencyRadar($studentId);
        $activeSkills = [];
        foreach ($radar as $key => $data) {
            if ($data['tong'] > 0) {
                $activeSkills[$key] = $data['ti_le'];
            }
        }

        if (empty($activeSkills)) {
            return [];
        }

        asort($activeSkills); // Sắp xếp từ thấp đến cao
        $lowestScore = reset($activeSkills);
        $weakKeys = [];

        foreach ($activeSkills as $k => $score) {
            // Nếu kỹ năng < 60% hoặc bằng điểm thấp nhất
            if ($score < 60.0 || $score === $lowestScore) {
                $weakKeys[] = $radar[$k]['ten'];
            }
        }

        return $weakKeys;
    }

    /**
     * Lấy danh sách các câu hỏi học viên từng làm sai để ôn tập lại
     */
    public function getStudentWrongQuestions($studentId) {
        $stmt = $this->db->prepare("
            SELECT 
                ch.id AS cau_hoi_id,
                ch.ky_nang,
                ch.loai_cau_hoi,
                ch.noi_dung_cau_hoi,
                ch.van_ban_mau_phat_am,
                ch.cau_tieng_viet,
                ct.cau_tra_loi_hoc_vien,
                bkt.tieu_de AS tieu_de_bai_test,
                bkt.id AS bai_kiem_tra_id,
                mh.ten_mon_hoc,
                mh.bieu_tuong,
                mh.ten_mon_hoc AS ten_ngon_ngu,
                mh.bieu_tuong AS co_quoc_gia,
                MAX(ct.id) AS max_ct_id
            FROM chi_tiet_bai_lam ct
            JOIN cau_hoi ch ON ct.cau_hoi_id = ch.id
            JOIN ket_qua_bai_kiem_tra kq ON ct.ket_qua_id = kq.id
            JOIN bai_kiem_tra bkt ON ch.bai_kiem_tra_id = bkt.id
            JOIN mon_hoc mh ON bkt.mon_hoc_id = mh.id
            WHERE kq.hoc_vien_id = :sid AND ct.ket_qua_dung_sai = 0
            GROUP BY ch.id, ch.ky_nang, ch.loai_cau_hoi, ch.noi_dung_cau_hoi, ch.van_ban_mau_phat_am, ch.cau_tieng_viet, ct.cau_tra_loi_hoc_vien, bkt.tieu_de, bkt.id, mh.ten_mon_hoc, mh.bieu_tuong
            ORDER BY max_ct_id DESC
        ");
        $stmt->execute(['sid' => $studentId]);
        return $stmt->fetchAll();
    }

    /**
     * THỐNG KÊ ĐIỂM YẾU DÀNH CHO GIẢNG VIÊN & ADMIN
     * Tỷ lệ phần trăm làm sai theo 4 kỹ năng toàn hệ thống
     */
    public function getSystemSkillFailureRates($languageId = null, $levelId = null) {
        $sql = "
            SELECT 
                ch.ky_nang,
                COUNT(ct.id) AS tong_luot_lam,
                SUM(CASE WHEN ct.ket_qua_dung_sai = 0 THEN 1 ELSE 0 END) AS so_luot_sai,
                ROUND((SUM(CASE WHEN ct.ket_qua_dung_sai = 0 THEN 1 ELSE 0 END) / COUNT(ct.id)) * 100, 1) AS ti_le_sai
            FROM chi_tiet_bai_lam ct
            JOIN cau_hoi ch ON ct.cau_hoi_id = ch.id
            JOIN bai_kiem_tra bkt ON ch.bai_kiem_tra_id = bkt.id
            WHERE 1=1
        ";
        $params = [];
        if ($languageId) {
            $sql .= " AND bkt.mon_hoc_id = :lid";
            $params['lid'] = $languageId;
        }
        if ($levelId) {
            $sql .= " AND bkt.cap_do_id = :cid";
            $params['cid'] = $levelId;
        }
        $sql .= " GROUP BY ch.ky_nang";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $default = [
            'nghe' => ['ten' => 'Nghe', 'tong' => 0, 'sai' => 0, 'ti_le' => 0],
            'noi'  => ['ten' => 'Nói',  'tong' => 0, 'sai' => 0, 'ti_le' => 0],
            'doc'  => ['ten' => 'Đọc',  'tong' => 0, 'sai' => 0, 'ti_le' => 0],
            'viet' => ['ten' => 'Viết', 'tong' => 0, 'sai' => 0, 'ti_le' => 0]
        ];

        foreach ($rows as $r) {
            $k = $r['ky_nang'];
            if (isset($default[$k])) {
                $default[$k]['tong'] = (int)$r['tong_luot_lam'];
                $default[$k]['sai'] = (int)$r['so_luot_sai'];
                $default[$k]['ti_le'] = (float)$r['ti_le_sai'];
            }
        }
        return $default;
    }

    /**
     * TOP 10 CÂU HỎI BỊ HỌC SINH LÀM SAI NHIỀU NHẤT
     */
    public function getTopFailedQuestions($languageId = null, $levelId = null, $limit = 10) {
        $sql = "
            SELECT 
                ch.id,
                ch.ky_nang,
                ch.loai_cau_hoi,
                ch.noi_dung_cau_hoi,
                ch.cau_tieng_viet,
                bkt.tieu_de AS tieu_de_test,
                mh.ten_mon_hoc,
                mh.bieu_tuong,
                mh.ten_mon_hoc AS ten_ngon_ngu,
                mh.bieu_tuong AS co_quoc_gia,
                COUNT(ct.id) AS tong_luot_tra_loi,
                SUM(CASE WHEN ct.ket_qua_dung_sai = 0 THEN 1 ELSE 0 END) AS so_luot_lam_sai,
                ROUND((SUM(CASE WHEN ct.ket_qua_dung_sai = 0 THEN 1 ELSE 0 END) / COUNT(ct.id)) * 100, 1) AS ti_le_sai_phan_tram
            FROM chi_tiet_bai_lam ct
            JOIN cau_hoi ch ON ct.cau_hoi_id = ch.id
            JOIN bai_kiem_tra bkt ON ch.bai_kiem_tra_id = bkt.id
            JOIN mon_hoc mh ON bkt.mon_hoc_id = mh.id
            WHERE 1=1
        ";
        $params = [];
        if ($languageId) {
            $sql .= " AND bkt.mon_hoc_id = :lid";
            $params['lid'] = $languageId;
        }
        if ($levelId) {
            $sql .= " AND bkt.cap_do_id = :cid";
            $params['cid'] = $levelId;
        }

        $sql .= "
            GROUP BY ch.id
            HAVING so_luot_lam_sai > 0
            ORDER BY ti_le_sai_phan_tram DESC, so_luot_lam_sai DESC
            LIMIT " . (int)$limit;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Thống kê tổng quan cho Dashboard
     */
    public function getSystemOverviewStats() {
        $students = $this->db->query("SELECT COUNT(*) AS total FROM hoc_vien")->fetch()['total'] ?? 0;
        $teachers = $this->db->query("SELECT COUNT(*) AS total FROM giang_vien")->fetch()['total'] ?? 0;
        $examsTaken = $this->db->query("SELECT COUNT(*) AS total FROM ket_qua_bai_kiem_tra")->fetch()['total'] ?? 0;
        $passedExams = $this->db->query("SELECT COUNT(*) AS total FROM ket_qua_bai_kiem_tra WHERE trang_thai_dat = 1")->fetch()['total'] ?? 0;
        $passRate = $examsTaken > 0 ? round(($passedExams / $examsTaken) * 100, 1) : 0;

        return [
            'total_students' => $students,
            'total_teachers' => $teachers,
            'total_exams_taken' => $examsTaken,
            'pass_rate' => $passRate
        ];
    }

    /**
     * THEO DÕI MỤC TIÊU HẰNG NGÀY & CHUỖI NGÀY HỌC LIÊN TIẾP (LEARNING STREAK)
     * Dựa trên mục tiêu thời gian trong khao_sat_hoc_vien và lịch sử học thực tế
     */
    public function getStudentLearningStreakAndGoal($studentId, $activeSubjectId = null) {
        // 1. Neo ngày hôm nay theo MySQL CURDATE() để tránh lệch múi giờ
        $todayStr = $this->db->query("SELECT CURDATE()")->fetchColumn();
        if (!$todayStr) {
            $todayStr = date('Y-m-d');
        }
        $todayDt = new DateTime($todayStr);
        $yesterdayDt = (clone $todayDt)->modify('-1 day');
        $yesterdayStr = $yesterdayDt->format('Y-m-d');

        // 2. Lấy thời lượng mục tiêu mỗi ngày từ khao_sat_hoc_vien
        $goalLabel = '30 phút/ngày';
        if ($activeSubjectId) {
            $stmtGoal = $this->db->prepare("
                SELECT thoi_gian_moi_ngay
                FROM khao_sat_hoc_vien
                WHERE hoc_vien_id = :sid AND mon_hoc_id = :mid
                ORDER BY ngay_khao_sat DESC, id DESC
                LIMIT 1
            ");
            $stmtGoal->execute(['sid' => $studentId, 'mid' => $activeSubjectId]);
            $rowGoal = $stmtGoal->fetch();
            if (!empty($rowGoal['thoi_gian_moi_ngay'])) {
                $goalLabel = $rowGoal['thoi_gian_moi_ngay'];
            }
        }
        if ($goalLabel === '30 phút/ngày') {
            $stmtLatest = $this->db->prepare("
                SELECT thoi_gian_moi_ngay
                FROM khao_sat_hoc_vien
                WHERE hoc_vien_id = :sid
                ORDER BY ngay_khao_sat DESC, id DESC
                LIMIT 1
            ");
            $stmtLatest->execute(['sid' => $studentId]);
            $rowLatest = $stmtLatest->fetch();
            if (!empty($rowLatest['thoi_gian_moi_ngay'])) {
                $goalLabel = $rowLatest['thoi_gian_moi_ngay'];
            }
        }

        // Quy đổi thời lượng sang số bài học mục tiêu mỗi ngày (1 bài ~ 15 phút)
        $goalLessonMap = [
            '15 phút/ngày' => 1,
            '30 phút/ngày' => 2,
            '45 phút/ngày' => 3,
            '1 giờ/ngày'   => 4,
            '2 giờ/ngày'   => 6,
        ];
        $goalLessons = $goalLessonMap[$goalLabel] ?? 2;

        // 3. Đếm số bài học đã hoàn thành hôm nay
        $stmtDoneToday = $this->db->prepare("
            SELECT COUNT(*)
            FROM tien_do_hoc
            WHERE hoc_vien_id = :sid
              AND trang_thai = 'hoan_thanh'
              AND DATE(ngay_hoan_thanh) = :today
        ");
        $stmtDoneToday->execute(['sid' => $studentId, 'today' => $todayStr]);
        $completedToday = (int)$stmtDoneToday->fetchColumn();

        // Đếm số bài kiểm tra đã làm hôm nay
        $stmtExamToday = $this->db->prepare("
            SELECT COUNT(*)
            FROM ket_qua_bai_kiem_tra
            WHERE hoc_vien_id = :sid
              AND DATE(ngay_lam) = :today
        ");
        $stmtExamToday->execute(['sid' => $studentId, 'today' => $todayStr]);
        $examsToday = (int)$stmtExamToday->fetchColumn();

        // 4. Lấy danh sách các ngày học thực tế (hoàn thành bài học hoặc làm bài thi)
        $stmtDates = $this->db->prepare("
            SELECT DISTINCT study_date FROM (
                SELECT DATE(ngay_hoan_thanh) AS study_date
                FROM tien_do_hoc
                WHERE hoc_vien_id = :sid1 AND trang_thai = 'hoan_thanh' AND ngay_hoan_thanh IS NOT NULL
                UNION
                SELECT DATE(ngay_lam) AS study_date
                FROM ket_qua_bai_kiem_tra
                WHERE hoc_vien_id = :sid2 AND ngay_lam IS NOT NULL
            ) AS activity_days
            ORDER BY study_date DESC
        ");
        $stmtDates->execute(['sid1' => $studentId, 'sid2' => $studentId]);
        $rawDates = $stmtDates->fetchAll(PDO::FETCH_COLUMN);

        $activeDatesSet = [];
        foreach ($rawDates as $d) {
            if (!empty($d)) {
                $activeDatesSet[$d] = true;
            }
        }

        // 5. Tính chuỗi ngày học liên tiếp (Learning Streak)
        $studiedToday = isset($activeDatesSet[$todayStr]);
        $studiedYesterday = isset($activeDatesSet[$yesterdayStr]);
        $streak = 0;

        if ($studiedToday || $studiedYesterday) {
            $cursor = $studiedToday ? clone $todayDt : clone $yesterdayDt;
            while (isset($activeDatesSet[$cursor->format('Y-m-d')])) {
                $streak++;
                $cursor->modify('-1 day');
            }
        }

        // Tính chuỗi dài nhất trong lịch sử
        $longestStreak = 0;
        if (!empty($activeDatesSet)) {
            $sortedAsc = array_keys($activeDatesSet);
            sort($sortedAsc);
            $run = 0;
            $prevDt = null;
            foreach ($sortedAsc as $dStr) {
                $curDt = new DateTime($dStr);
                if ($prevDt !== null && (int)$prevDt->diff($curDt)->days === 1) {
                    $run++;
                } else {
                    $run = 1;
                }
                if ($run > $longestStreak) {
                    $longestStreak = $run;
                }
                $prevDt = $curDt;
            }
        }

        // 6. Tạo dữ liệu 7 ngày gần nhất để hiển thị thanh chấm trực quan
        $dayShortMap = [
            '1' => 'T2', '2' => 'T3', '3' => 'T4',
            '4' => 'T5', '5' => 'T6', '6' => 'T7', '7' => 'CN'
        ];
        $recent7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = (clone $todayDt)->modify("-{$i} days");
            $dStr = $d->format('Y-m-d');
            $recent7Days[] = [
                'date' => $dStr,
                'label' => $dayShortMap[$d->format('N')] ?? $d->format('d/m'),
                'is_today' => ($i === 0),
                'is_active' => isset($activeDatesSet[$dStr])
            ];
        }

        $goalPercent = min(100, (int)round(($completedToday / max(1, $goalLessons)) * 100));
        $goalReached = ($completedToday >= $goalLessons);

        return [
            'goal_label' => $goalLabel,
            'goal_lessons' => $goalLessons,
            'completed_today' => $completedToday,
            'exams_today' => $examsToday,
            'goal_percent' => $goalPercent,
            'goal_reached' => $goalReached,
            'remaining_lessons' => max(0, $goalLessons - $completedToday),
            'streak' => $streak,
            'longest_streak' => $longestStreak,
            'studied_today' => $studiedToday,
            'total_study_days' => count($activeDatesSet),
            'recent_7_days' => $recent7Days,
        ];
    }
}
