<?php
require_once __DIR__ . '/../models/Home.php';

class HomeController{
    public $producto;
    
    public function __construct(){
        $this->producto=new Producto();
    }

    public function index(){
        $producto= $this->producto->getALL();
        require_once __DIR__ . '/../views/producto/home.php';
    }

}