<?php
class StudentsModel extends BaseModel {
    public function getStudentsByGroupId($groupId) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE group_id = ?");
        $stmt->execute([$groupId]);
        return $stmt->fetchAll();
    }

    public function getStudentById($studentId) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$studentId]);
        return $stmt->fetch();
    }
}
