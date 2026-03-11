<?php


 class AssuranceModel
 {          
            private $database;

            function __construct($database)
            {
                $this->database = $database;
            }
            
            //Fonction pour l'ajout
            function addAssurance($libelle, $montant, $bonus){
            global $entityManager;
            $assurance = new Assurance();
            $assurance->setLibelle($libelle);
            $assurance->setMontant($montant);
            $assurance->setBonus($bonus);

            $entityManager->persist($assurance);//insert dans la base de donnée
            $entityManager->flush();//persister

        }

        //fonction supprimer

        function deleteAssurance($id){
            global $entityManager;
            $assurance = $this->getAssuranceById($id);//il nous donne un element par sans id et nous allons le supprimer
            $entityManager->remove($assurance);//supprimer dans la base de donnée
            $entityManager->flush();


            //return $result->fetchAll();
        }
        //Ici pour supprimer nous appellons la fonction getAssuranceById pourqu'il nous recherche l'element via son Id
        //et nous lui passons les elements a modifier
        function updateAssurance($id,$libelle, $montant, $bonus){
            global $entityManager;
            $assurance = $this->getAssuranceById($id);
            $assurance->setLibelle($libelle);
            $assurance->setMontant($montant);
            $assurance->setBonus($bonus);
            $entityManager->flush();
            
        }

        //fonction qui nous retourne la liste des assurances 
        function getAllAssurance(){
             global $entityManager;
             return $entityManager->getRepository(Assurance::class)->findAll();
        }

        function getAssuranceById($id){
            global $entityManager;
            return   $entityManager->find("Assurance",$id);

        }

 }

?>