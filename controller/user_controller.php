<?php
require_once 'models/User_model.php';

class User_controller {
    private $model;

    public function __construct() {
        $this->model = new User_model();
    }

    public function index() {
        $data = $this->model->getAll();
        include 'views/index.php';
    }

    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $type = $_POST['type'];
            $age  = $_POST['age'];
            $this->model->insert($name, $type, $age);
            header("Location: index.php");
        } else {
            include 'views/tambah.php';
        }
    }
}