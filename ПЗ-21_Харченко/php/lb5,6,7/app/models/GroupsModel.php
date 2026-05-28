<?php
class GroupsModel extends BaseModel {
    public function getAllGroups() {
        $stmt = $this->db->query("SELECT * FROM groups");
        return $stmt->fetchAll();
    }

    public function getGroupByUrl($url) {
        $stmt = $this->db->prepare("SELECT * FROM groups WHERE url = ?");
        $stmt->execute([$url]);
        return $stmt->fetch();
    }
}
