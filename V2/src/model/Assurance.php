<?php
// src/Product.php
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity]
#[ORM\Table(name: 'assurance')]
class Assurance
{
    #[ORM\Id]
    #[ORM\Column(type: 'integer')]
    #[ORM\GeneratedValue]
    private int|null $id = null;
    #[ORM\Column(type: 'string')]
    private string $libelle;
    #[ORM\Column(type: 'float')]
    private float $montant;
    #[ORM\Column(type: 'integer')]
    private int $bonus;
    // .. (other code)

    function setId($id){
        $this->id = $id;
    }

    function setLibelle($libelle){
        $this->libelle = $libelle;
    }

    function setMontant($montant){
        $this->montant = $montant;
    }

    function setBonus($bonus){
        $this->bonus = $bonus;
    }
    
    function getId(){
        return $this->id;
    }

    function getLibelle(){
        return $this->libelle;
    }

    function getMontant(){
        return $this->montant;
    }

    function getBonus(){
        return $this->bonus;
    }
}