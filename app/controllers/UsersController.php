<?php

class UsersController extends SystemController{

    private $usermodel;

    public function __construct()
    {
        $this->usermodel = $this->model("User");
    }

    public function register(){
        
        if($_SERVER['REQUEST_METHOD'] === "POST"){

            $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $datas = [
                'name'=>textfilter($_POST['name'] ?? ''),
                'email'=>textfilter($_POST['email'] ?? ''),
                'password'=>textfilter($_POST['password'] ?? ''),
                'cfmpassword'=>textfilter($_POST['cfmpassword'] ?? ''),
                'profile'=>'avatar.png',
                'nameerr'=>'',
                'emailerr'=>'',
                'passworderr'=>'',
                'cfmpassworderr'=>'',
                'profileerr'=>'',
            ];

            //validate 
            if(empty($datas['name'])){
                $datas['nameerr'] = "Please enter your name";
            }

            if(empty($datas['email'])){
                $datas['emailerr'] = "Please enter your email";
            }elseif(!filter_var($datas['email'],FILTER_VALIDATE_EMAIL)){
                $datas['emailerr'] = "Please provide a valid email";
            }else{
                if($this->usermodel->checkemail($datas['email'])){
                    $datas['emailerr'] = "Sorry! This email is already registerd";
                }
            }


            if(empty($datas['password'])){
                $datas['passworderr'] = "Please enter your password";
            }elseif(strlen($datas['password']) < 5){
                $datas['passworderr'] = "Password must be at least 5 characters";
            }

            if(empty($datas['cfmpassword'])){
                $datas['cfmpassworderr'] = "Please enter your confirm password";
            }elseif($datas['password'] !== $datas['cfmpassword']){
                $datas['cfmpassworderr'] = "Password do not match";
            }

            $uploadfile = null;
            $tmp = null;

            //Image validate
            if(!empty($_FILES['profile']['name'])){

                $uploaddir = "assets/img/";
            
                $filename = basename($_FILES['profile']['name']);
                $uploadfile = $uploaddir . $filename;

                $filesize = $_FILES['profile']['size'];

                $tmp = $_FILES['profile']['tmp_name'];

                $filetype = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
                $allowedtypes = ['jpg','png','jpeg','gif','webp'];

                //check file already existed or not
                if(file_exists($uploadfile)){
                    $datas['profileerr'] = "Sorry! file already existed";
                }

                if($filesize > 2000000){ // 2MB
                    $datas['profileerr'] = "Sorry! filesize too large Max (2MB)";
                }

                if(in_array($filetype,$allowedtypes) === false){
                    $datas['profileerr'] = "Sorry! we just accept jpg, png, jpeg, webp and gif";
                }

                //override profile value
                if(empty($datas['profileerr'])){
                    $datas['profile'] = $filename;
                }
            }


            //upload
            if( empty($datas['nameerr']) && 
                empty($datas['emailerr']) && 
                empty($datas['passworderr']) && 
                empty($datas['cfmpassworderr']) && 
                empty($datas['profileerr'])
            ){
                //1 upload profiel
                if($uploadfile && $datas['profile'] !== 'default_avatar.png') {
                    move_uploaded_file($tmp, $uploadfile);
                }

                //2 hash passowrd
                $datas['password'] = password_hash($datas['password'],PASSWORD_DEFAULT);

                //3 send to database
                if($this->usermodel->register($datas)){
                    flash("register_success","You've registerd successfully");
                    redirect("users/login");
                }else{
                    die("Error while registering");
                }

            }else{
                return $this->view("users/register",$datas);
            }


        }else{
            
            $datas = [
                'name'=>'',
                'email'=>'',
                'password'=>'',
                'cfmpassword'=>'',
                'profile'=>'',
                'nameerr'=>'',
                'emailerr'=>'',
                'passworderr'=>'',
                'cfmpassworderr'=>'',
                'profileerr'=>'',
            ];

            return $this->view("users/register",$datas);
        }
    }

     public function login(){
        
        if($_SERVER['REQUEST_METHOD'] === "POST"){

            if($_SERVER['REQUEST_METHOD'] === 'POST'){

                $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);

                $datas = [
                    'email' => textfilter($_POST['email'] ?? ''),
                    'password' => textfilter($_POST['password'] ?? ''),
                    'emailerr' => '',
                    'passworderr' => '',
                ];

                //validate email
                if(empty($datas['email'])){
                    $datas['emailerr'] = "Please enter your email";
                }elseif(!filter_var($datas['email'],FILTER_VALIDATE_EMAIL)){
                    $datas['emailerr'] = "Please provide a valid email";
                }else{
                    if(!$this->usermodel->checkemail($datas['email'])){
                        $datas['emailerr'] = "There is no such email";
                    }
                }

                //validate password
                if(empty($datas['password'])){
                $datas['passworderr'] = "Please enter your password";
                }

                if(empty($datas['emailerr'])){

                    $login = $this->usermodel->login($datas['email'],$datas['password']);

                    if($login){
                        $this->createusersession($login);
                    }else{
                        $datas['passworderr'] = "Password incorrect";
                        return $this->view("users/login",$datas);
                    }
                }else{
                    return $this->view("users/login",$datas);
                }

            }
        }else{
            $datas = [
                'email'=>'',
                'password'=>'',
                'emailerr'=>'',
                'passworderr'=>''
            ];

            return $this->view("users/login",$datas);
        }
    }

    public function createusersession($val){
        $_SESSION['user_id'] = $val['id'];
        $_SESSION['user_name'] = $val['name'];
        $_SESSION['user_email'] = $val['email'];

        redirect("tutorials/index");
    }

    //logout
    public function logout(){
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);

        redirect("users/login");
    }

    //getuserby user_email session
    public function edit($param){

        //check owner ship first
        if($param !== $_SESSION['user_email']){
            flash("update_error","User info edit Error","bg-red-500 text-white");
            redirect('tutorials/index');
        }

        $row = $this->usermodel->getuser($param);
        

        if($_SERVER['REQUEST_METHOD'] === "POST"){

            $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $datas = [
                'id'=>$row['id'],
                'email'=>$row['email'],
                'name' => textfilter($_POST['name'] ?? ''),
                'oldpassword' => textfilter($_POST['oldpassword'] ?? ''),
                'newpassword' => textfilter($_POST['newpassword'] ?? ''),
                'cfmpassword' => textfilter($_POST['cfmpassword'] ?? ''),
                'profile' => $row['profile'], // old profile to not empty if not change
                'nameerr' => '',
                'oldpassworderr' => '',
                'newpassworderr' => '',
                'cfmpassworderr' => '',
                'profileerr' => '',
                'old_new_password'=>$row['password'] // this we will change what to save later
            ];

            //validate 
            if(empty($datas['name'])){
                $datas['nameerr'] = "Please enter your name";
            }

            //only if new password is given, will validate old,new,cfm 
            if(!empty($datas['newpassword'])){

                //validate old password
                if(empty($datas['oldpassword'])){
                    $datas['oldpassworderr'] = "Please enter your old password";
                }else{
                    if(!$this->usermodel->login($row['email'],$datas['oldpassword'])){
                        $datas['oldpassworderr'] = "Old password not correct";
                    }
                }

                //validate new password
                if(empty($datas['newpassword'])){
                    $datas['newpassworderr'] = "Please enter your password";
                }elseif(strlen($datas['newpassword']) < 5){
                    $datas['newpassworderr'] = "Password must be at least 5 characters";
                }


                //validate cfm
                if(empty($datas['cfmpassword'])){
                    $datas['cfmpassworderr'] = "Please enter your confirm password";
                }elseif($datas['newpassword'] !== $datas['cfmpassword']){
                    $datas['cfmpassworderr'] = "Password do not match";
                }

                //hash new password 
                if(empty($datas['oldpassworderr']) && empty($datas['newpassworderr']) && empty($datas['cfmpassworderr'])){
                    $datas['old_new_password'] = password_hash($datas['newpassword'],PASSWORD_DEFAULT);
                }

            }else{

                $datas['oldpassworderr'] = '';
                $datas['newpassworderr'] = '';
                $datas['cfmpassworderr'] = '';
            }
            


            //validate profile
            if(!empty($_FILES['profile']['name'])){

                $uploaddir = "assets/img/";
            
                $filename = basename($_FILES['profile']['name']);
                $uploadfile = $uploaddir . $filename;

                $filesize = $_FILES['profile']['size'];

                $tmp = $_FILES['profile']['tmp_name'];

                $filetype = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
                $allowedtypes = ['jpg','png','jpeg','gif','webp'];

                //check file already existed or not
                if(file_exists($uploadfile)){
                    $datas['profileerr'] = "Sorry! file already existed";
                }

                if($filesize > 2000000){ // 2MB
                    $datas['profileerr'] = "Sorry! filesize too large Max (2MB)";
                }

                if(in_array($filetype,$allowedtypes) === false){
                    $datas['profileerr'] = "Sorry! Invalid file type!";
                }

                //override profile value
                if(empty($datas['profileerr'])){
                    $datas['profile'] = $filename;
                }
                
            }

            //update
            if(empty($datas['nameerr']) &&
                empty($datas['oldpassworderr']) &&
                empty($datas['newpassworderr']) &&
                empty($datas['cfmpassworderr']) &&
                empty($datas['profileerr'])
            ){

                //1 check file exist 
                if($uploadfile && $datas['profile'] !== 'avatar.png') {
                    if(move_uploaded_file($tmp, $uploadfile)){ // save in folder path already

                        //delete old
                        $oldprofile = "assets/img/".$row['profile'];

                        if(file_exists($oldprofile) && $row['profile'] !== 'avatar.png'){
                            unlink($oldprofile);
                        }

                        //we can save in session here
                    }
                }

                //2 send to database
                if($this->usermodel->updateuser($datas)){
                    //need to update for user_name session if we make changes.
                    $_SESSION['user_name'] = $datas['name'];

                    flash("update_success","User Updated successfully");
                    redirect("tutorials/index");
                }else{
                    die("Error while updating registration");
                }

            }else{
                return $this->view("users/edit",$datas);
            }

        }else{

            $datas = [
                'name' => $row['name'],
                'oldpassword' => '',
                'newpassword' => '',
                'cfmpassword' => '',
                'profile' => $row['profile'],
                'nameerr' => '',
                'oldpassworderr' => '',
                'newpassworderr' =>'',
                'cfmpassworderr' => '',
                'profileerr' => '',
            ];

            return $this->view("users/edit",$datas);
        }
    }
}

?>