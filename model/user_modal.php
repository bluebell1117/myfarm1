<?php

class userModel extends connect {
    protected $name;
    protected $type;
    protected $age;

    protected function findAll() {
        $sql = "SELECT * FROM users";
        $result = $this->conn()->query($sql);
        $users = [] ;

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $user[] = $row;
            }
        }
        return $users;
    }



    public function insert($name, $type, $age) {
        $sql = "INSERT INTO users (name, type, age) VALUES ('$name', '$type', $age)";
        return $this->conn()->query($sql);
    }
}
?>