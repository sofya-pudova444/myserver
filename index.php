<?php
//Взаимодействие с front

if($_POST !== null){
       $host = '127.0.0.1';
       $db = 'clothes';
       $user = 'root';
       $pass = '';
       $charset = 'utf8';

       $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
       $opt = [
           PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
           PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
           PDO::ATTR_EMULATE_PREPARES => false,
       ];


       // Получение объекта PDO
    try {
        $pdo = new PDO($dsn, $user, $pass, $opt);
    } catch (\PDOException $e) {
        die("Ошибка подключения к БД");
    }

    //Внесение данных в БД из формы

       $email = $_POST['email'];
       $passw = $_POST['passw'];
       $passw_pow = $_POST['passw_pow'];

        $stmt = $pdo->prepare("INSERT INTO reg (email,passw,passw_pow) VALUES(?, ?, ?)");
        $stmt->bindParam(1, $email);
        $stmt->bindParam(2, $passw);
        $stmt->bindParam(3, $passw_pow);

        $stmt->execute();



}else{
    return false;
}
