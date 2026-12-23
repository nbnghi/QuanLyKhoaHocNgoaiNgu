<?php
require_once dirname(__DIR__) . '/config/database.php';

class Subject {
    protected $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAllSubjects() {
        try {
            $stmt = $this->db->query("
                SELECT id, ma_mon_hoc, ten_mon_hoc, bieu_tuong, mo_ta,
                       ma_mon_hoc AS ma_ngon_ngu, ten_mon_hoc AS ten_ngon_ngu, bieu_tuong AS co_quoc_gia
                FROM mon_hoc 
                ORDER BY id ASC
            ");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            // Tự động phát hiện nếu database chưa có bảng mon_hoc -> Nạp lại schema ngay
            if ($e->getCode() == '42S02' || strpos($e->getMessage(), '1146') !== false) {
                Database::autoInitializeDatabase();
                $this->db = Database::connect();
                $stmt = $this->db->query("
                    SELECT id, ma_mon_hoc, ten_mon_hoc, bieu_tuong, mo_ta,
                           ma_mon_hoc AS ma_ngon_ngu, ten_mon_hoc AS ten_ngon_ngu, bieu_tuong AS co_quoc_gia
                    FROM mon_hoc 
                    ORDER BY id ASC
                ");
                return $stmt->fetchAll();
            }
            throw $e;
        }
    }

    public function getAllLanguages() {
        return $this->getAllSubjects();
    }

    public function findOrCreateSubject($name, $icon = '📚') {
        $name = trim($name);
        if (empty($name)) return 1;

        // Kiểm tra xem môn học này đã tồn tại chưa
        $stmt = $this->db->prepare("SELECT id FROM mon_hoc WHERE LOWER(ten_mon_hoc) = LOWER(:name) LIMIT 1");
        $stmt->execute(['name' => $name]);
        $row = $stmt->fetch();
        if ($row) {
            return (int)$row['id'];
        }

        // Tạo mã môn học tự động
        $clean = preg_replace('/[^A-Za-z0-9]/', '', strtoupper($name));
        $code = substr($clean, 0, 4);
        if (strlen($code) < 2) {
            $code = 'SUB' . rand(10, 99);
        }

        // Đảm bảo mã là duy nhất
        $codeCheck = $this->db->prepare("SELECT id FROM mon_hoc WHERE ma_mon_hoc = :code");
        $codeCheck->execute(['code' => $code]);
        if ($codeCheck->fetch()) {
            $code = substr($code, 0, 2) . rand(10, 99);
        }

        // Chọn icon phù hợp nếu có
        $lower = mb_strtolower($name, 'UTF-8');
        if (strpos($lower, 'toán') !== false) $icon = '📐';
        elseif (strpos($lower, 'lý') !== false || strpos($lower, 'vật lý') !== false) $icon = '⚛️';
        elseif (strpos($lower, 'hóa') !== false) $icon = '🧪';
        elseif (strpos($lower, 'sinh') !== false) $icon = '🧬';
        elseif (strpos($lower, 'tin') !== false) $icon = '💻';
        elseif (strpos($lower, 'văn') !== false) $icon = '📖';
        elseif (strpos($lower, 'sử') !== false) $icon = '🏛️';
        elseif (strpos($lower, 'địa') !== false) $icon = '🌍';
        elseif (strpos($lower, 'anh') !== false) $icon = '🇬🇧';
        elseif (strpos($lower, 'trung') !== false) $icon = '🇨🇳';
        elseif (strpos($lower, 'hàn') !== false) $icon = '🇰🇷';
        elseif (strpos($lower, 'nhật') !== false) $icon = '🇯🇵';

        $ins = $this->db->prepare("
            INSERT INTO mon_hoc (ma_mon_hoc, ten_mon_hoc, bieu_tuong, mo_ta)
            VALUES (:code, :name, :icon, :desc)
        ");
        $ins->execute([
            'code' => $code,
            'name' => $name,
            'icon' => $icon,
            'desc' => "Khóa học đào tạo bộ môn " . $name
        ]);
        $subjectId = (int)$this->db->lastInsertId();

        // Tạo 2 cấp độ mặc định: Cơ bản và Nâng cao
        $lvlIns = $this->db->prepare("INSERT INTO cap_do (mon_hoc_id, ten_cap_do, thu_tu, mo_ta) VALUES (:sid, :lvl_name, :order, :desc)");
        $lvlIns->execute(['sid' => $subjectId, 'lvl_name' => 'Cơ bản (Level 1)', 'order' => 1, 'desc' => 'Nền tảng kiến thức nhập môn']);
        $lvl1Id = $this->db->lastInsertId();
        $lvlIns->execute(['sid' => $subjectId, 'lvl_name' => 'Nâng cao (Level 2)', 'order' => 2, 'desc' => 'Chuyên đề nâng cao & bài tập tư duy']);

        // Tạo 1 lộ trình học mẫu
        $rmIns = $this->db->prepare("INSERT INTO lo_trinh_hoc (mon_hoc_id, cap_do_id, ten_lo_trinh, mo_ta) VALUES (:sid, :cid, :title, :desc)");
        $rmIns->execute([
            'sid' => $subjectId,
            'cid' => $lvl1Id,
            'title' => "Lộ trình Chinh phục {$name} - Giai đoạn 1",
            'desc' => "Lộ trình đào tạo chuẩn hóa dành cho môn {$name}"
        ]);

        // Tạo bài kiểm tra đầu vào Placement Test cho môn này
        $examIns = $this->db->prepare("
            INSERT INTO bai_kiem_tra (mon_hoc_id, cap_do_id, tieu_de, loai_bai_test, thoi_gian_phut, diem_dat)
            VALUES (:sid, NULL, :title, 'dau_vao', 15, 60.00)
        ");
        $examIns->execute([
            'sid' => $subjectId,
            'title' => "Bài kiểm tra Đánh giá Năng lực Đầu vào môn {$name}"
        ]);

        return $subjectId;
    }

    public function getSubjectById($id) {
        $stmt = $this->db->prepare("
            SELECT id, ma_mon_hoc, ten_mon_hoc, bieu_tuong, mo_ta,
                   ma_mon_hoc AS ma_ngon_ngu, ten_mon_hoc AS ten_ngon_ngu, bieu_tuong AS co_quoc_gia
            FROM mon_hoc 
            WHERE id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getLanguageById($id) {
        return $this->getSubjectById($id);
    }

    public function getSubjectByCode($code) {
        $stmt = $this->db->prepare("
            SELECT id, ma_mon_hoc, ten_mon_hoc, bieu_tuong, mo_ta,
                   ma_mon_hoc AS ma_ngon_ngu, ten_mon_hoc AS ten_ngon_ngu, bieu_tuong AS co_quoc_gia
            FROM mon_hoc 
            WHERE ma_mon_hoc = :code LIMIT 1
        ");
        $stmt->execute(['code' => $code]);
        return $stmt->fetch();
    }

    public function getLanguageByCode($code) {
        return $this->getSubjectByCode($code);
    }

    public function getLevelsBySubjectId($subjectId) {
        $stmt = $this->db->prepare("SELECT * FROM cap_do WHERE mon_hoc_id = :sid ORDER BY thu_tu ASC");
        $stmt->execute(['sid' => $subjectId]);
        return $stmt->fetchAll();
    }

    public function getLevelsByLanguageId($languageId) {
        return $this->getLevelsBySubjectId($languageId);
    }

    public function getLevelById($id) {
        $stmt = $this->db->prepare("
            SELECT cd.*, mh.ten_mon_hoc, mh.bieu_tuong, mh.ma_mon_hoc,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.ma_mon_hoc AS ma_ngon_ngu,
                   mh.id AS mon_hoc_id, mh.id AS ngon_ngu_id
            FROM cap_do cd
            JOIN mon_hoc mh ON cd.mon_hoc_id = mh.id
            WHERE cd.id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getRoadmapsByLevelId($levelId) {
        $stmt = $this->db->prepare("SELECT * FROM lo_trinh_hoc WHERE cap_do_id = :cid ORDER BY id ASC");
        $stmt->execute(['cid' => $levelId]);
        return $stmt->fetchAll();
    }

    public function getRoadmapById($roadmapId) {
        $stmt = $this->db->prepare("
            SELECT lt.*, cd.ten_cap_do, cd.thu_tu AS cap_do_thu_tu, 
                   mh.ten_mon_hoc, mh.bieu_tuong, mh.ma_mon_hoc,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.ma_mon_hoc AS ma_ngon_ngu,
                   mh.id AS mon_hoc_id, mh.id AS ngon_ngu_id
            FROM lo_trinh_hoc lt
            JOIN cap_do cd ON lt.cap_do_id = cd.id
            JOIN mon_hoc mh ON lt.mon_hoc_id = mh.id
            WHERE lt.id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $roadmapId]);
        return $stmt->fetch();
    }

    public function saveSurvey($studentId, $subjectId, $target, $timePerDay) {
        // Cập nhật môn học đang kích hoạt trong phiên học
        $stmt1 = $this->db->prepare("UPDATE hoc_vien SET mon_hoc_dang_hoc_id = :sid WHERE id = :stuid");
        $stmt1->execute(['sid' => $subjectId, 'stuid' => $studentId]);

        // Đăng ký môn học vào danh sách môn đã ghi danh của học viên
        $stmtReg = $this->db->prepare("
            INSERT INTO dang_ky_mon_hoc (hoc_vien_id, mon_hoc_id, trang_thai)
            VALUES (:stuid, :sid, 'dang_hoc')
            ON DUPLICATE KEY UPDATE trang_thai = 'dang_hoc'
        ");
        $stmtReg->execute(['stuid' => $studentId, 'sid' => $subjectId]);

        // Lưu hoặc cập nhật khảo sát
        $stmt2 = $this->db->prepare("
            INSERT INTO khao_sat_hoc_vien (hoc_vien_id, mon_hoc_id, muc_tieu_hoc, thoi_gian_moi_ngay)
            VALUES (:stuid, :sid, :target, :time)
            ON DUPLICATE KEY UPDATE 
                muc_tieu_hoc = VALUES(muc_tieu_hoc),
                thoi_gian_moi_ngay = VALUES(thoi_gian_moi_ngay),
                ngay_khao_sat = NOW()
        ");
        $stmt2->execute([
            'stuid' => $studentId,
            'sid' => $subjectId,
            'target' => $target,
            'time' => $timePerDay
        ]);

        // Đảm bảo Level đầu tiên (thu_tu = 1) được mở khóa
        $firstLevel = $this->getFirstLevel($subjectId);
        if ($firstLevel) {
            $this->ensureLevelUnlocked($studentId, $firstLevel['id']);
        }
        return true;
    }

    public function getStudentEnrolledSubjects($studentId) {
        $stmt = $this->db->prepare("
            SELECT mh.*, dk.ngay_dang_ky, dk.trang_thai AS trang_thai_dang_ky,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.ma_mon_hoc AS ma_ngon_ngu
            FROM dang_ky_mon_hoc dk
            JOIN mon_hoc mh ON dk.mon_hoc_id = mh.id
            WHERE dk.hoc_vien_id = :sid
            ORDER BY dk.id ASC
        ");
        $stmt->execute(['sid' => $studentId]);
        return $stmt->fetchAll();
    }

    public function getStudentSurvey($studentId) {
        $stmt = $this->db->prepare("
            SELECT ks.*, ks.mon_hoc_id AS ngon_ngu_id,
                   mh.ten_mon_hoc, mh.bieu_tuong, mh.ma_mon_hoc,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.ma_mon_hoc AS ma_ngon_ngu
            FROM khao_sat_hoc_vien ks
            JOIN mon_hoc mh ON ks.mon_hoc_id = mh.id
            WHERE ks.hoc_vien_id = :sid
            ORDER BY ks.ngay_khao_sat DESC, ks.id DESC LIMIT 1
        ");
        $stmt->execute(['sid' => $studentId]);
        return $stmt->fetch();
    }

    public function getFirstLevel($subjectId) {
        $stmt = $this->db->prepare("SELECT * FROM cap_do WHERE mon_hoc_id = :sid ORDER BY thu_tu ASC LIMIT 1");
        $stmt->execute(['sid' => $subjectId]);
        return $stmt->fetch();
    }

    public function ensureLevelUnlocked($studentId, $levelId) {
        $stmt = $this->db->prepare("SELECT * FROM tien_do_cap_do WHERE hoc_vien_id = :sid AND cap_do_id = :cid");
        $stmt->execute(['sid' => $studentId, 'cid' => $levelId]);
        $row = $stmt->fetch();
        if (!$row) {
            $ins = $this->db->prepare("INSERT INTO tien_do_cap_do (hoc_vien_id, cap_do_id, phan_tram_hoan_thanh, trang_thai_khoa) VALUES (:sid, :cid, 0.00, 'mo_khoa')");
            $ins->execute(['sid' => $studentId, 'cid' => $levelId]);
        }
    }

    public function getStudentLevelsWithStatus($studentId, $subjectId) {
        $levels = $this->getLevelsBySubjectId($subjectId);
        foreach ($levels as &$lvl) {
            $stmt = $this->db->prepare("SELECT * FROM tien_do_cap_do WHERE hoc_vien_id = :sid AND cap_do_id = :cid");
            $stmt->execute(['sid' => $studentId, 'cid' => $lvl['id']]);
            $prog = $stmt->fetch();
            if ($prog) {
                $lvl['trang_thai_khoa'] = $prog['trang_thai_khoa'];
                $lvl['phan_tram_hoan_thanh'] = $prog['phan_tram_hoan_thanh'];
            } else {
                if ($lvl['thu_tu'] == 1) {
                    $lvl['trang_thai_khoa'] = 'mo_khoa';
                    $lvl['phan_tram_hoan_thanh'] = 0.00;
                    $this->ensureLevelUnlocked($studentId, $lvl['id']);
                } else {
                    $lvl['trang_thai_khoa'] = 'khoa';
                    $lvl['phan_tram_hoan_thanh'] = 0.00;
                }
            }
            $lvl['lo_trinh'] = $this->getRoadmapsByLevelId($lvl['id']);
        }
        return $levels;
    }

    public function unlockNextLevel($studentId, $currentLevelId) {
        $current = $this->getLevelById($currentLevelId);
        if (!$current) return false;

        $upd = $this->db->prepare("
            UPDATE tien_do_cap_do 
            SET trang_thai_khoa = 'hoan_thanh', phan_tram_hoan_thanh = 100.00 
            WHERE hoc_vien_id = :sid AND cap_do_id = :cid
        ");
        $upd->execute(['sid' => $studentId, 'cid' => $currentLevelId]);

        $nextStmt = $this->db->prepare("
            SELECT * FROM cap_do 
            WHERE mon_hoc_id = :sid AND thu_tu = :next_order 
            LIMIT 1
        ");
        $nextStmt->execute([
            'sid' => $current['mon_hoc_id'],
            'next_order' => $current['thu_tu'] + 1
        ]);
        $nextLevel = $nextStmt->fetch();

        if ($nextLevel) {
            $check = $this->db->prepare("SELECT * FROM tien_do_cap_do WHERE hoc_vien_id = :sid AND cap_do_id = :nid");
            $check->execute(['sid' => $studentId, 'nid' => $nextLevel['id']]);
            if ($check->fetch()) {
                $upNext = $this->db->prepare("UPDATE tien_do_cap_do SET trang_thai_khoa = 'mo_khoa' WHERE hoc_vien_id = :sid AND cap_do_id = :nid");
                $upNext->execute(['sid' => $studentId, 'nid' => $nextLevel['id']]);
            } else {
                $insNext = $this->db->prepare("INSERT INTO tien_do_cap_do (hoc_vien_id, cap_do_id, phan_tram_hoan_thanh, trang_thai_khoa) VALUES (:sid, :nid, 0.00, 'mo_khoa')");
                $insNext->execute(['sid' => $studentId, 'nid' => $nextLevel['id']]);
            }
            return $nextLevel;
        }
        return null;
    }

    /**
     * Lấy thông tin giảng viên phụ trách bộ môn
     */
    public function getSubjectTeacher($subjectId) {
        $stmt = $this->db->prepare("
            SELECT u.ho_ten, u.email, gv.chuyen_mon, gv.gioi_thieu, gv.id AS giang_vien_id
            FROM giang_vien gv
            JOIN nguoi_dung u ON gv.nguoi_dung_id = u.id
            WHERE gv.mon_hoc_phu_trach_id = :sid
            LIMIT 1
        ");
        $stmt->execute(['sid' => $subjectId]);
        return $stmt->fetch();
    }

    /**
     * Lấy tổng số bài học thuộc tất cả cấp độ của môn học
     */
    public function getSubjectLessonCount($subjectId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(bh.id)
            FROM bai_hoc bh
            JOIN cap_do cd ON bh.lo_trinh_id = cd.id
            WHERE cd.mon_hoc_id = :sid
        ");
        $stmt->execute(['sid' => $subjectId]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Lấy danh sách đánh giá khóa học từ học viên thật trong database
     */
    public function getFeaturedReviews($limit = 8) {
        $stmt = $this->db->prepare("
            SELECT dg.*, u.ho_ten, mh.ten_mon_hoc, mh.bieu_tuong, cd.ten_cap_do
            FROM danh_gia_khoa_hoc dg
            JOIN hoc_vien hv ON dg.hoc_vien_id = hv.id
            JOIN nguoi_dung u ON hv.nguoi_dung_id = u.id
            JOIN lo_trinh_hoc lt ON dg.lo_trinh_id = lt.id
            JOIN cap_do cd ON lt.cap_do_id = cd.id
            JOIN mon_hoc mh ON lt.mon_hoc_id = mh.id
            ORDER BY mh.id ASC, dg.id ASC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Lấy danh sách môn học được học nhiều nhất trên hệ thống
     */
    public function getMostStudiedSubjects($limit = 4) {
        $stmt = $this->db->prepare("
            SELECT mh.id, mh.ma_mon_hoc, mh.ten_mon_hoc, mh.bieu_tuong, mh.mo_ta,
                   (
                       SELECT COUNT(DISTINCT s.hoc_vien_id)
                       FROM (
                           SELECT hoc_vien_id, mon_hoc_id FROM dang_ky_mon_hoc
                           UNION ALL
                           SELECT id AS hoc_vien_id, mon_hoc_dang_hoc_id AS mon_hoc_id
                           FROM hoc_vien WHERE mon_hoc_dang_hoc_id IS NOT NULL
                       ) s
                       WHERE s.mon_hoc_id = mh.id
                   ) AS learner_count,
                   (SELECT COUNT(*) FROM hoc_vien hv WHERE hv.mon_hoc_dang_hoc_id = mh.id) AS active_count,
                   (SELECT COUNT(*) FROM cap_do cd WHERE cd.mon_hoc_id = mh.id) AS total_levels
            FROM mon_hoc mh
            HAVING total_levels > 0
            ORDER BY learner_count DESC, active_count DESC, mh.id ASC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        foreach ($rows as &$r) {
            $r['teacher'] = $this->getSubjectTeacher($r['id']);
            $r['total_lessons'] = $this->getSubjectLessonCount($r['id']);
        }
        return $rows;
    }
}
