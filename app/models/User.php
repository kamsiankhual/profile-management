<?php 

class User{

    private $db;

    public function __construct()
    {
        $this->db = new SystemDatabase();
    }

    //check email exist or not
    public function checkemail($email){
        $this->db->dbquery("SELECT * FROM users WHERE email = :email");
        $this->db->dbbind(":email",$email);
        $row = $this->db->getsinglebyassoc();

        if($this->db->dbrowCount() > 0){
            return true;
        }else{
            return false;
        }
    }

    //register
    public function register($data){

        $this->db->dbquery("INSERT INTO users (name,email,password,profile) VALUES (:name,:email,:password,:profile)");
        $this->db->dbbind(":name",$data['name']);
        $this->db->dbbind(":email",$data['email']);
        $this->db->dbbind(":password",$data['password']);
        $this->db->dbbind(":profile",$data['profile']);

        if($this->db->dbexecute()){
            return true;
        }else{
            return false;
        }
    }

    //login  & verify password
    public function login($email,$password){
        $this->db->dbquery("SELECT * FROM users WHERE email = :email");
        $this->db->dbbind(":email",$email);

        $this->db->dbexecute();
        $row = $this->db->getsinglebyassoc(); // will get id,name,email,password

        $hashedpassword =$row['password'];

        if(password_verify($password,$hashedpassword)){
            return $row;
        }else{
            return false;
        }
    }

    public function getuser($val){
        $this->db->dbquery("SELECT * FROM users WHERE email=:email");
        $this->db->dbbind(":email",$val);
        $row =$this->db->getsinglebyassoc();

        return $row;
    }

    //update user
    public function updateuser($data){
        $this->db->dbquery("UPDATE users SET name=:name,password=:password,profile=:profile WHERE email=:email");
        $this->db->dbbind(":name",$data['name']);
        $this->db->dbbind(":password",$data['old_new_password']);
        $this->db->dbbind(":profile",$data['profile']);
        $this->db->dbbind(":email",$data['email']);

        if($this->db->dbexecute()){
            return true;
        }else{
            return false;
        }
    }

}

?>