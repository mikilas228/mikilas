<?php
class Student extends BaseController {
    public function oneStudent($groupUrl, $studentId) {
        $groupModel = new GroupsModel();
        $studentModel = new StudentsModel();

        $group = $groupModel->getGroupByUrl($groupUrl);
        $student = $studentModel->getStudentById($studentId);

        if (!$group || !$student) {
            die("Студента не знайдено");
        }

        $this->render('student', ['group' => $group, 'student' => $student]);
    }
}
