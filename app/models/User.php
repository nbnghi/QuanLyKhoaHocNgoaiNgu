<?php
require_once dirname(__DIR__) . '/config/database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM nguoi_dung WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM nguoi_dung WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function createStudent($name, $email, $password, $phone = null, $birthday = null) {
        try {
            $this->db->beginTransaction();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("INSERT INTO nguoi_dung (ho_ten, email, mat_khau, vai_tro) VALUES (:name, :email, :pass, 'hoc_vien')");
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'pass' => $hash
            ]);
            $userId = $this->db->lastInsertId();

            $stmt2 = $this->db->prepare("INSERT INTO hoc_vien (nguoi_dung_id, so_dien_thoai, ngay_sinh) VALUES (:uid, :phone, :dob)");
            $stmt2->execute([
                'uid' => $userId,
                'phone' => $phone,
                'dob' => $birthday
            ]);

            $this->db->commit();
            return $userId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function createTeacher($name, $email, $password, $subjectId, $specialty, $bio) {
        try {
            $this->db->beginTransaction();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("INSERT INTO nguoi_dung (ho_ten, email, mat_khau, vai_tro) VALUES (:name, :email, :pass, 'giang_vien')");
            $stmt->execute([
                'name' => $name,
                'email' => $email,
                'pass' => $hash
            ]);
            $userId = $this->db->lastInsertId();

            $stmt2 = $this->db->prepare("INSERT INTO giang_vien (nguoi_dung_id, mon_hoc_phu_trach_id, chuyen_mon, gioi_thieu) VALUES (:uid, :sid, :specialty, :bio)");
            $stmt2->execute([
                'uid' => $userId,
                'sid' => $subjectId,
                'specialty' => $specialty,
                'bio' => $bio
            ]);
            $teacherId = $this->db->lastInsertId();

            // Tự động phân công môn học chính vào bảng phan_cong_giang_day
            $stmt3 = $this->db->prepare("
                INSERT INTO phan_cong_giang_day (giang_vien_id, mon_hoc_id, vai_tro_giang_day)
                VALUES (:gid, :sid, 'chinh')
                ON DUPLICATE KEY UPDATE vai_tro_giang_day = 'chinh'
            ");
            $stmt3->execute(['gid' => $teacherId, 'sid' => $subjectId]);

            $this->db->commit();
            return $userId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getAllTeachers() {
        $stmt = $this->db->query("
            SELECT u.*, gv.id AS giang_vien_id, gv.chuyen_mon, gv.gioi_thieu, 
                   mh.ten_mon_hoc, mh.bieu_tuong, mh.ma_mon_hoc, mh.id AS mon_hoc_id,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.id AS ngon_ngu_id
            FROM nguoi_dung u
            JOIN giang_vien gv ON u.id = gv.nguoi_dung_id
            JOIN mon_hoc mh ON gv.mon_hoc_phu_trach_id = mh.id
            ORDER BY u.id DESC
        ");
        return $stmt->fetchAll();
    }

    public function getAllStudents() {
        $stmt = $this->db->query("
            SELECT u.*, hv.id AS hoc_vien_id, hv.so_dien_thoai, hv.ngay_sinh, 
                   mh.ten_mon_hoc, mh.bieu_tuong, mh.ma_mon_hoc,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia
            FROM nguoi_dung u
            JOIN hoc_vien hv ON u.id = hv.nguoi_dung_id
            LEFT JOIN mon_hoc mh ON hv.mon_hoc_dang_hoc_id = mh.id
            ORDER BY u.id DESC
        ");
        return $stmt->fetchAll();
    }

    public function getStudentDetails($userId) {
        $stmt = $this->db->prepare("
            SELECT u.*, hv.id AS hoc_vien_id, hv.so_dien_thoai, hv.ngay_sinh, 
                   hv.mon_hoc_dang_hoc_id, hv.mon_hoc_dang_hoc_id AS ngon_ngu_dang_hoc_id,
                   mh.ten_mon_hoc, mh.bieu_tuong, mh.ma_mon_hoc,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.ma_mon_hoc AS ma_ngon_ngu
            FROM nguoi_dung u
            JOIN hoc_vien hv ON u.id = hv.nguoi_dung_id
            LEFT JOIN mon_hoc mh ON hv.mon_hoc_dang_hoc_id = mh.id
            WHERE u.id = :uid OR hv.id = :hvid
            LIMIT 1
        ");
        $stmt->execute(['uid' => $userId, 'hvid' => $userId]);
        return $stmt->fetch();
    }

    public function getTeacherDetails($userId) {
        $stmt = $this->db->prepare("
            SELECT u.*, gv.id AS giang_vien_id, 
                   gv.mon_hoc_phu_trach_id, gv.mon_hoc_phu_trach_id AS ngon_ngu_phu_trach_id,
                   gv.chuyen_mon, gv.gioi_thieu, 
                   mh.ten_mon_hoc, mh.bieu_tuong, mh.ma_mon_hoc,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.ma_mon_hoc AS ma_ngon_ngu
            FROM nguoi_dung u
            JOIN giang_vien gv ON u.id = gv.nguoi_dung_id
            JOIN mon_hoc mh ON gv.mon_hoc_phu_trach_id = mh.id
            WHERE u.id = :uid OR gv.id = :gvid
            LIMIT 1
        ");
        $stmt->execute(['uid' => $userId, 'gvid' => $userId]);
        return $stmt->fetch();
    }

    public function updateActiveSubject($studentId, $subjectId) {
        $stmt = $this->db->prepare("UPDATE hoc_vien SET mon_hoc_dang_hoc_id = :sid WHERE id = :stuid");
        return $stmt->execute(['sid' => $subjectId, 'stuid' => $studentId]);
    }

    public function updateActiveLanguage($studentId, $languageId) {
        return $this->updateActiveSubject($studentId, $languageId);
    }

    public function updateTeacher($userId, $name, $email, $subjectId, $specialty, $bio, $newPassword = null) {
        try {
            $this->db->beginTransaction();

            $sqlUser = "UPDATE nguoi_dung SET ho_ten = :name, email = :email";
            $paramsUser = ['name' => $name, 'email' => $email, 'uid' => $userId];
            if (!empty($newPassword)) {
                $sqlUser .= ", mat_khau = :pass";
                $paramsUser['pass'] = password_hash($newPassword, PASSWORD_DEFAULT);
            }
            $sqlUser .= " WHERE id = :uid";
            $stmtUser = $this->db->prepare($sqlUser);
            $stmtUser->execute($paramsUser);

            $stmtGv = $this->db->prepare("
                UPDATE giang_vien 
                SET mon_hoc_phu_trach_id = :sid, chuyen_mon = :spec, gioi_thieu = :bio
                WHERE nguoi_dung_id = :uid
            ");
            $stmtGv->execute([
                'sid' => $subjectId,
                'spec' => $specialty,
                'bio' => $bio,
                'uid' => $userId
            ]);

            // Lấy id giảng viên để cập nhật phân công giảng dạy
            $gvRow = $this->db->prepare("SELECT id FROM giang_vien WHERE nguoi_dung_id = :uid LIMIT 1");
            $gvRow->execute(['uid' => $userId]);
            $gv = $gvRow->fetch();
            if ($gv) {
                $stmtAssign = $this->db->prepare("
                    INSERT INTO phan_cong_giang_day (giang_vien_id, mon_hoc_id, vai_tro_giang_day)
                    VALUES (:gid, :sid, 'chinh')
                    ON DUPLICATE KEY UPDATE vai_tro_giang_day = 'chinh'
                ");
                $stmtAssign->execute(['gid' => $gv['id'], 'sid' => $subjectId]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getTeacherAssignedSubjects($teacherId) {
        $stmt = $this->db->prepare("
            SELECT mh.*, pc.vai_tro_giang_day, pc.ngay_phan_cong,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.ma_mon_hoc AS ma_ngon_ngu
            FROM phan_cong_giang_day pc
            JOIN mon_hoc mh ON pc.mon_hoc_id = mh.id
            WHERE pc.giang_vien_id = :gid
            ORDER BY pc.id ASC
        ");
        $stmt->execute(['gid' => $teacherId]);
        return $stmt->fetchAll();
    }

    public function getTeacherStats($teacherId, $primarySubjectId = 1) {
        $assigned = $this->getTeacherAssignedSubjects($teacherId);
        $subjectIds = !empty($assigned) ? array_column($assigned, 'id') : [$primarySubjectId];
        $inQuery = implode(',', array_map('intval', $subjectIds));

        $lessonCount = $this->db->query("
            SELECT COUNT(*) FROM bai_hoc bh 
            JOIN lo_trinh_hoc lt ON bh.lo_trinh_id = lt.id 
            WHERE lt.mon_hoc_id IN ($inQuery)
        ")->fetchColumn() ?: 0;

        $questionCount = $this->db->query("
            SELECT COUNT(*) FROM cau_hoi ch 
            JOIN bai_kiem_tra bkt ON ch.bai_kiem_tra_id = bkt.id 
            WHERE bkt.mon_hoc_id IN ($inQuery)
        ")->fetchColumn() ?: 0;

        $examCount = $this->db->query("
            SELECT COUNT(*) FROM bai_kiem_tra 
            WHERE mon_hoc_id IN ($inQuery)
        ")->fetchColumn() ?: 0;

        $studentCount = $this->db->query("
            SELECT COUNT(DISTINCT hoc_vien_id) FROM (
                SELECT hoc_vien_id FROM dang_ky_mon_hoc WHERE mon_hoc_id IN ($inQuery)
                UNION 
                SELECT id AS hoc_vien_id FROM hoc_vien WHERE mon_hoc_dang_hoc_id IN ($inQuery)
            ) AS t
        ")->fetchColumn() ?: 0;

        $reviewData = $this->db->query("
            SELECT COUNT(*) AS total_reviews, COALESCE(AVG(so_sao), 5.0) AS avg_rating
            FROM danh_gia_khoa_hoc dg
            JOIN lo_trinh_hoc lt ON dg.lo_trinh_id = lt.id
            WHERE lt.mon_hoc_id IN ($inQuery)
        ")->fetch();

        $recentReviews = $this->db->query("
            SELECT dg.*, nd.ho_ten, nd.anh_dai_dien, lt.ten_lo_trinh
            FROM danh_gia_khoa_hoc dg
            JOIN hoc_vien hv ON dg.hoc_vien_id = hv.id
            JOIN nguoi_dung nd ON hv.nguoi_dung_id = nd.id
            JOIN lo_trinh_hoc lt ON dg.lo_trinh_id = lt.id
            WHERE lt.mon_hoc_id IN ($inQuery)
            ORDER BY dg.ngay_danh_gia DESC
            LIMIT 5
        ")->fetchAll();

        return [
            'lesson_count' => (int)$lessonCount,
            'question_count' => (int)$questionCount,
            'exam_count' => (int)$examCount,
            'student_count' => (int)$studentCount,
            'total_reviews' => (int)($reviewData['total_reviews'] ?? 0),
            'avg_rating' => round((float)($reviewData['avg_rating'] ?? 5.0), 1),
            'recent_reviews' => $recentReviews ?: []
        ];
    }

    public function toggleUserStatus($userId) {
        $stmt = $this->db->prepare("UPDATE nguoi_dung SET trang_thai = IF(trang_thai = 1, 0, 1) WHERE id = :uid");
        return $stmt->execute(['uid' => $userId]);
    }

    public function deleteTeacher($userId) {
        $stmt = $this->db->prepare("DELETE FROM nguoi_dung WHERE id = :uid AND vai_tro = 'giang_vien'");
        return $stmt->execute(['uid' => $userId]);
    }
}
