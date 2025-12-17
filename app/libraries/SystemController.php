<?php 

class SystemController{
    public function view($blade,$datas=[]){
        if(file_exists("../app/views/".$blade.".php")){
            require_once "../app/views/".$blade.".php";
        }else{
            die("View file not exists <br>");
        }
    }

    public function model($model){
        if(file_exists("../app/models/".$model.".php")){
            require_once "../app/models/".$model.".php";
            return new $model();
        }else{
            die("model not exists <br>");
        }
    }
}

?>