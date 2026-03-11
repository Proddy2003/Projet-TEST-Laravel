<?php
      require_once './src/view/header.php';
      require_once './src/model/Assurance.php';
      require_once './src/model/assuranceModel.php';
      require_once './src/controller/assuranceController.php';
      require_once './bootstrap.php';//pour la connection a la BD et l'entityManager se trouve dans bootstrap c'est lui qui la base de donnnée 
      
      //Je le passe ici car c'est lui qui gere la base de données 
      $model = new AssuranceModel($entityManager);
      $controller = new AssuranceController($model);


      if(isset($_GET['action']) && !empty($_GET['action'])){

        if($_GET['action']=="addAssurance"){
              $controller->addFormAssurance(); //controller
        }
        if($_GET['action']=="saveAssurance"){ 
           $libelle = $_POST['libelle'];
           $montant = $_POST['montant'];
           $bonus = $_POST['bonus'];
            $controller->saveFormAssurance($libelle,$montant,$bonus);//controller
        }

       if($_GET['action']=="updateAssurance"){ 
         extract($_POST);
          $controller->updateOneAssurance($id,$libelle,$montant,$bonus);
       }

         if(isset($_GET['id']) && !empty($_GET['id'])){
            if($_GET['action']=="deleteAssurance"){
                $id= $_GET['id'];
                $controller->deleteOneAssurance($id); // controller
            }

             if($_GET['action']=="editAssurance"){
                $id= $_GET['id'];
                 $controller->editAssurance($id); //controller
             }
         }
        
      }else{
         $controller->listAssurance(); //controller
      }



      /*require_once './src/model/Assurance.php';
      require_once './bootstrap.php';

      $assurance = new Assurance();

      $assurance->setLibelle("SANTE");
      $assurance->setMontant(40000);
      $assurance->setBonus(5);

      $entityManager->persist($assurance);//insert dans la base de donnée
      $entityManager->flush();//persister

      $assurance =  $entityManager->find("Assurance",1);

      var_dump($assurance);*/
     


?>