<?php 

class SystemDatabase{
    private $dbhost = DB_HOST;
    private $dbname = DB_NAME;
    private $dbpass = DB_PASS;
    private $dbuser = DB_USER;

    private $conn;
    private $isconnected;
    private $error;
    private $stmt;


    public function __construct()
    {
        try{
            $this->conn = new PDO("mysql:host=$this->dbhost;dbname=$this->dbname",$this->dbuser,$this->dbpass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            $this->isconnected = true;
            // echo "DB connected <br>";

        }catch(PDOException $e){
            $this->error = $e->getMessage();
        }
    }

    //dbconnected
    public function dbconnected(){
        return $this->isconnected;
    }

    //dberror
    public function dberror(){
        return $this->error;
    }

    //dbquery
    public function dbquery($query){
        return $this->stmt = $this->conn->prepare($query);
    }

    //dbbind
    public function dbbind($param,$value,$type=null){
        if(is_null($type)){
            switch(true){
                case is_string($value):
                    $type = PDO::PARAM_STR;
                    break;
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
            }
        }

        $this->stmt->bindParam($param,$value,$type);
    }

    //dbexecute
    public function dbexecute(){
        return $this->stmt->execute();
    }

    //getallbyassoc
    public function getallbyassoc(){
        $this->dbexecute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //getsinglebyassoc
    public function getsinglebyassoc(){
        $this->dbexecute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    //dbrowCount
    public function dbrowCount(){
        return $this->stmt->rowCount();
    }

}

// new SystemDatabase();

?>