class Database {
    private $conn;

    public function connect(host,host,host,user, pass,pass,pass,dbname) {
        this−>conn=newmysqli(this->conn = new mysqli(this−>conn=newmysqli(host, user,user,user,pass, $dbname);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        return $this->conn;
    }
}