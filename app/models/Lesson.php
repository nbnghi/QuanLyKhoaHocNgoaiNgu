<?php
require_once dirname(__DIR__) . '/config/database.php';

class Lesson {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getLessonsByRoadmap($roadmapId) {
        $stmt = $this->db->prepare("
            SELECT * FROM bai_hoc 
            WHERE lo_trinh_id = :rid 
            ORDER BY thu_tu ASC
        ");
        $stmt->execute(['rid' => $roadmapId]);
        return $stmt->fetchAll();
    }

    public function getLessonsByRoadmapWithProgress($roadmapId, $studentId) {
        $stmt = $this->db->prepare("
            SELECT bh.*, COALESCE(td.trang_thai, 'chua_hoc') AS trang_thai_hoc, td.ngay_hoan_thanh
            FROM bai_hoc bh
            LEFT JOIN tien_do_hoc td ON bh.id = td.bai_hoc_id AND td.hoc_vien_id = :sid
            WHERE bh.lo_trinh_id = :rid
            ORDER BY bh.thu_tu ASC
        ");
        $stmt->execute(['rid' => $roadmapId, 'sid' => $studentId]);
        return $stmt->fetchAll();
    }

    public function getLessonById($id) {
        $stmt = $this->db->prepare("
            SELECT bh.*, lt.ten_lo_trinh, lt.cap_do_id, lt.mon_hoc_id, lt.mon_hoc_id AS ngon_ngu_id,
                   cd.ten_cap_do, 
                   mh.ten_mon_hoc, mh.bieu_tuong, mh.ma_mon_hoc,
                   mh.ten_mon_hoc AS ten_ngon_ngu, mh.bieu_tuong AS co_quoc_gia, mh.ma_mon_hoc AS ma_ngon_ngu
            FROM bai_hoc bh
            JOIN lo_trinh_hoc lt ON bh.lo_trinh_id = lt.id
            JOIN cap_do cd ON lt.cap_do_id = cd.id
            JOIN mon_hoc mh ON lt.mon_hoc_id = mh.id
            WHERE bh.id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function createLesson($roadmapId, $title, $skill, $order, $content, $audio = null, $doc = null) {
        $stmt = $this->db->prepare("
            INSERT INTO bai_hoc (lo_trinh_id, ten_bai_hoc, ky_nang, thu_tu, noi_dung, file_audio, file_tai_lieu)
            VALUES (:rid, :title, :skill, :order, :content, :audio, :doc)
        ");
        $res = $stmt->execute([
            'rid' => $roadmapId,
            'title' => $title,
            'skill' => $skill,
            'order' => $order,
            'content' => $content,
            'audio' => $audio,
            'doc' => $doc
        ]);
        return $res ? (int)$this->db->lastInsertId() : false;
    }

    public function getVocabulariesByLessonId($lessonId) {
        $stmt = $this->db->prepare("
            SELECT * FROM tu_vung_bai_hoc 
            WHERE bai_hoc_id = :lid 
            ORDER BY thu_tu ASC, id ASC
        ");
        $stmt->execute(['lid' => $lessonId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveVocabularies($lessonId, array $vocabList) {
        // Xóa từ vựng cũ
        $del = $this->db->prepare("DELETE FROM tu_vung_bai_hoc WHERE bai_hoc_id = :lid");
        $del->execute(['lid' => $lessonId]);

        if (empty($vocabList)) return true;

        $ins = $this->db->prepare("
            INSERT INTO tu_vung_bai_hoc (bai_hoc_id, tu_vung, phien_am, nghia_tieng_viet, file_audio, thu_tu)
            VALUES (:lid, :tv, :pa, :vi, :audio, :tt)
        ");

        $order = 1;
        foreach ($vocabList as $v) {
            $word = trim($v['tu_vung'] ?? '');
            $mean = trim($v['nghia_tieng_viet'] ?? '');
            if (empty($word) || empty($mean)) continue;

            $pa = trim($v['phien_am'] ?? '');
            $audio = trim($v['file_audio'] ?? '') ?: null;

            $ins->execute([
                'lid' => $lessonId,
                'tv' => $word,
                'pa' => $pa,
                'vi' => $mean,
                'audio' => $audio,
                'tt' => $order++
            ]);
        }
        return true;
    }

    public function updateLesson($id, $roadmapId, $title, $skill, $order, $content, $audio = null, $doc = null) {
        $sql = "UPDATE bai_hoc SET lo_trinh_id = :rid, ten_bai_hoc = :title, ky_nang = :skill, thu_tu = :order, noi_dung = :content";
        $params = [
            'id' => $id,
            'rid' => $roadmapId,
            'title' => $title,
            'skill' => $skill,
            'order' => $order,
            'content' => $content
        ];
        if ($audio !== null) {
            $sql .= ", file_audio = :audio";
            $params['audio'] = $audio;
        }
        if ($doc !== null) {
            $sql .= ", file_tai_lieu = :doc";
            $params['doc'] = $doc;
        }
        $sql .= " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function deleteLesson($id) {
        $delVocab = $this->db->prepare("DELETE FROM tu_vung_bai_hoc WHERE bai_hoc_id = :id");
        $delVocab->execute(['id' => $id]);
        $delTienDo = $this->db->prepare("DELETE FROM tien_do_hoc WHERE bai_hoc_id = :id");
        $delTienDo->execute(['id' => $id]);
        $stmt = $this->db->prepare("DELETE FROM bai_hoc WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function markLessonCompleted($studentId, $lessonId) {
        $check = $this->db->prepare("SELECT * FROM tien_do_hoc WHERE hoc_vien_id = :sid AND bai_hoc_id = :lid");
        $check->execute(['sid' => $studentId, 'lid' => $lessonId]);
        $row = $check->fetch();

        if ($row) {
            $upd = $this->db->prepare("UPDATE tien_do_hoc SET trang_thai = 'hoan_thanh', ngay_hoan_thanh = NOW() WHERE id = :id");
            $upd->execute(['id' => $row['id']]);
        } else {
            $ins = $this->db->prepare("INSERT INTO tien_do_hoc (hoc_vien_id, bai_hoc_id, trang_thai, ngay_hoan_thanh) VALUES (:sid, :lid, 'hoan_thanh', NOW())");
            $ins->execute(['sid' => $studentId, 'lid' => $lessonId]);
        }

        // Cập nhật phần trăm hoàn thành cấp độ
        $lesson = $this->getLessonById($lessonId);
        if ($lesson) {
            $this->recalculateLevelProgress($studentId, $lesson['cap_do_id']);
        }
        return true;
    }

    public function recalculateLevelProgress($studentId, $levelId) {
        // Tổng số bài học trong cấp độ này
        $stmt1 = $this->db->prepare("
            SELECT COUNT(bh.id) AS total_lessons
            FROM bai_hoc bh
            JOIN lo_trinh_hoc lt ON bh.lo_trinh_id = lt.id
            WHERE lt.cap_do_id = :cid
        ");
        $stmt1->execute(['cid' => $levelId]);
        $total = $stmt1->fetch()['total_lessons'] ?? 0;

        if ($total == 0) return;

        // Số bài đã hoàn thành
        $stmt2 = $this->db->prepare("
            SELECT COUNT(td.id) AS done_lessons
            FROM tien_do_hoc td
            JOIN bai_hoc bh ON td.bai_hoc_id = bh.id
            JOIN lo_trinh_hoc lt ON bh.lo_trinh_id = lt.id
            WHERE lt.cap_do_id = :cid AND td.hoc_vien_id = :sid AND td.trang_thai = 'hoan_thanh'
        ");
        $stmt2->execute(['cid' => $levelId, 'sid' => $studentId]);
        $done = $stmt2->fetch()['done_lessons'] ?? 0;

        $percent = round(($done / $total) * 100, 1);

        $upd = $this->db->prepare("
            UPDATE tien_do_cap_do 
            SET phan_tram_hoan_thanh = :percent 
            WHERE hoc_vien_id = :sid AND cap_do_id = :cid
        ");
        $upd->execute(['percent' => $percent, 'sid' => $studentId, 'cid' => $levelId]);
    }
}
