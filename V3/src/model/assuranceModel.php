<?php


 class AssuranceModel
 {          
            private $database;

            function __construct($database)
            {
                $this->database = $database;
            }

            function addAssurance($libelle, $montant, $bonus){
            global $entityManager;
             $assurance = new Assurance();

            $assurance->setLibelle($libelle);
            $assurance->setMontant($montant);
            $assurance->setBonus($bonus);

            $entityManager->persist($assurance);//insert dans la base de donnée
            $entityManager->flush();//persister
            
        }


        function deleteAssurance($id){
            global $entityManager;

            $assurance = $this->getAssuranceById($id);
            $entityManager->remove($assurance);
            $entityManager->flush();//persister
            
            
            //return $result->fetchAll();
        }

        function updateAssurance($id,$libelle, $montant, $bonus){
            global $entityManager;

            $assurance = $this->getAssuranceById($id);
            $assurance->setLibelle($libelle);
            $assurance->setMontant($montant);
            $assurance->setBonus($bonus);
            $entityManager->flush();//persister
            
        }

        function getAllAssurance(){
            global $entityManager;
            global $entityManager;
            return $entityManager->getRepository(Assurance::class)->findAll();
        }

        function getAssuranceById($id){
            global $entityManager;
            return   $entityManager->find("Assurance",$id);
            
             
        }

 }

?>