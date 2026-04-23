class User {
    public $id;
    public $login;
    public $pass;
    public $email;

    public function __construct(login,login,login,pass, $email) {
        this−>login=this->login =this−>login=login;
        this−>pass=passwordhash(this->pass = password_hash(this−>pass=passwordh​ash(pass, PASSWORD_DEFAULT); // Хэширование пароля
        this−>email=this->email =this−>email=email;
    }

    public function show() {
        echo "<div>";
        echo "<h2>Информация о пользователе:</h2>";
        echo "<p>Логин: {$this->login}</p>";
        echo "<p>Email: {$this->email}</p>";
        echo "</div>";
    }

    public function toDb($conn) {
        stmt=stmt =stmt=conn->prepare("INSERT INTO Users (login, pass, email) VALUES (?, ?, ?)");
        stmt−>bindparam("sss",stmt->bind_param("sss",stmt−>bindp​aram("sss",this->login, this−>pass,this->pass,this−>pass,this->email);
        $stmt->execute();
        $stmt->close();
    }
}