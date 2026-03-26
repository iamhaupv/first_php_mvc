<?php

use core\Controller;

class Home extends Controller
{
    public $model;
    public function __construct()
    {
        $this->model = $this->model("HomeModel");
    }
    public function index(){
        echo "a";
    }
    public function test($id='4', $slug='5'){
        echo $id, $slug;
    }
}