<?php

class Database{
    public function connection(){
        return new PDO("mysql:host=localhost;dbname=olympiad;charset=utf8mb4","root","");
    }
}
