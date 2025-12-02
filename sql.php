<?php class Sql {

    
    private static $sql_instance;
    //Sql attributes
    private $ip;
    private $username;
    private $password;
    private $connection;
    
    //Function to connect to sql singleton instance
    public static function connect() { 
        self::$sql_instance = (isset(self::$sql_instance))?(self::$sql_instance):(new static());
        return self::$sql_instance;
    }
    public function get_connection() {
        return $this->connection;
    }
    
    //Sql consturctor
    protected function __construct() {
        if (isset($_SERVER['SERVER_ADDR'])) {
            $this->ip = 'localhost';
            $this->username = getenv('database_username');
            $this->password = getenv('database_password');
        } else {
            $sql_credentials = json_decode(file_get_contents(".credentials/sql.json"),true);
            $this->ip = $sql_credentials['ip'];
            $this->username = $sql_credentials['username'];
            $this->password = $sql_credentials['password'];
        }
        $this->connection = new mysqli($this->ip, $this->username, $this->password, 'warehouse_database');
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
    }

    function __destruct() {
        return $this->close();
    }
    
    
    //Close the connection
    private function close() {
        return $this->connection->close();
    }

    //Database query ** USE PREPARED STATMENT ANYTIME PARAMETERS ARE NOT FETCHED BY SERVER **   
    public function query($query,$type_string = false,...$parameters) {
        if ($type_string) {
            $statement = $this->connection->prepare($query);
            $statement -> bind_param($type_string,...$parameters);
            $statement->execute();
            return $statement->get_result();
        } else {
            return $this->connection->query($query);
        }

    } 
    //Act on an sql query result by a passed function
    public function act($result, $function) {
        $return_values = array();
        while ($row = $result->fetch_assoc()) {
            $return_values[] = $function($row);
        }
        return $return_values;
    }




  } 
  /*
  //Example Database Connection
  $new_connection = Sql::connect();
  $result = $new_connection->query("SELECT * FROM warehouse_organizations WHERE organization_id = ?","i",1);
  
  function act_demo($row) {
    var_dump($row);
  }
  
  $new_connection->act($result, "act_demo");
  */
?>


