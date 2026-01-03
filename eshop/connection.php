<?php
class Database{
    public static $connection;

    public static function setUpConnection(){
        if(!isset(Database::$connection)){
            Database::$connection=
            new mysqli("localhost","root","MySQLDulaj123#","eshop","3306");
}
    }
    public static function iud($q){
        Databse::setUpConnection();
        Database::$connection->query($q);
 }
    public static function search($q){
        Databse::setUpConnection();
        $resultset=Database::$connection->query($q);
        return $resultset;

    }
}

?>