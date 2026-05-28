<?php
class Groups extends BaseController {
    public function index() {
        $model = new GroupsModel();
        $groups = $model->getAllGroups();
        $this->render('groups', ['groups' => $groups]);
    }

    public function group($url) {
        $groupModel = new GroupsModel();
        $studentModel = new StudentsModel();

        $group = $groupModel->getGroupByUrl($url);

        if (!$group) {
            die("Групу не знайдено");
        }

        $students = $studentModel->getStudentsByGroupId($group['id']);
        $this->render('group', ['group' => $group, 'students' => $students]);
    }
}
