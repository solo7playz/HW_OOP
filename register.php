include 'user.php';
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    login=login =login=_POST['login'];
    pass=pass =pass=_POST['pass'];
    email=email =email=_POST['email'];

    user=newUser(user = new User(user=newUser(login, pass,pass,pass,email);

    $db = new Database();
    connection=connection =connection=db->connect('localhost', 'username', 'password', 'database_name');

    user−>toDb(user->toDb(user−>toDb(connection);

    $user->show();

    $connection->close();
}