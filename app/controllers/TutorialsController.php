<?php

class TutorialsController extends SystemController{
    private $tutorialmodel;
    private $usermodel;

    public function __construct()
    {
        if(!authcheck()){
            redirect("users/login");
        }else{
            $this->tutorialmodel = $this->model("Tutorial");
            $this->usermodel = $this->model("User");
        }
    }

    public function index(){
        $user = $this->usermodel->getuser($_SESSION['user_email']);

        $datas = [
            'user'=>$user
        ];

        return $this->view("tutorials/index",$datas);
    }
    
}

?>