<?php

    class Database{

       private $serveur="localhost";
       private $port = "5432";
       private $user="postgres";
       private $pwd="passer";
       private $dbname="assurances";
                    
        function getConnection()
        {
            try
            {
                $conn = new PDO("pgsql:host=$this->serveur;port=$this->port;dbname=$this->dbname",$this->user,$this->pwd);
                 // set the PDO error mode to exception
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                echo "Connected successfully";
            }
            catch(PDOException $e)
            {
                echo "connexion failed" .$e->getMessage();
            }
            return $conn;
        }
    }
        
 