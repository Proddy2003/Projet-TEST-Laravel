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



    
  public function getId()
    {
        return $this->id;
    }

    public function getLibelle()
    {
        return $this->libelle;
    }

    public function getMontant()
    {
        return $this->montant;
    }

    public function getBonus()
    {
        return $this->bonus;
    }

    public function setId($id) 
    {
        $this->id = $id;
    }

    public function setLibelle($libelle)
    {
        $this->libelle = $libelle;
    }
    public function setMontant($montant)
    {
        $this->montant = $montant;
    }
    public function setBonus($bonus)
    {
        $this->bonus = $bonus;
    }
}

 