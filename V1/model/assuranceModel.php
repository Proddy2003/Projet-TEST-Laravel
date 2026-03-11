<?php


 class AssuranceModel
 {          
            private $database;

            function __construct($database)
            {
                $this->database = $database;
            }

            function addAssurance($libelle, $montant, $bonus){
            global $conn;
            $sql = "INSERT INTO assurance (libelle,montant,bonus)
            values (?,?, ?)";
            $result = $this->database->prepare($sql);
            $result->execute([$libelle,$montant,$bonus]);
        }


        function deleteAssurance($id){
            global $conn;
            $sql = "DELETE FROM assurance where id = ?" ;
            $result = $this->database->prepare($sql);
            $result->execute([$id]);

            //return $result->fetchAll();
        }

        function updateAssurance($id,$libelle, $montant, $bonus){
            global $conn;
            $sql = "UPDATE assurance set  libelle = ? , montant = ?
            , bonus = ? where id = ?;" ;
            $result = $this->database->prepare($sql);
            $result->execute([$libelle,$montant,$bonus,$id]);
            return $result->fetchAll();
            
        }

        function getAllAssurance(){
            global $conn;
            $sql = "SELECT * FROM assurance" ;
            $result =  $this->database->prepare($sql);
            $result->execute();

            return $result->fetchAll();
        }

        function getAssuranceById($id){
            global $conn;
            $sql = "SELECT * FROM assurance where id = ?" ;
            $result = $this->database->prepare($sql);
            $result->execute([$id]);
            
            return $result->fetch();
        }

 }

?>