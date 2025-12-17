<?php 

class WelcomesController extends SystemController{
    
    public function index(){
        return $this->view("welcomes/index");
    }
}

?>