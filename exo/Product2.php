<?php

class Product2
{
    private string $title;
    private float $price;
    private int $quantity;

    
    //Méthode public qui calcule la quantité x le prix
    public function calculerTotal(): float | string
    {
        //Si la methode static reviens vrais alors:
        if (self::validationTotal($this->quantity, $this->price)) {

            //Je renvoie le resultat du calcul
            return $this->quantity * $this->price;
        } else {
            return "Les valeurs ne sont pas bonnes !!";
        }
    }

    //Méthode static qui permet de prendre deux valeurs en param 
    static function validationTotal($quantity, $price): bool
    {
        //Si les deux valeurs ne sont pas nulles
        if (($quantity> 0) && ($price > 0)) {
            //retourne vrai
            return true;
        } else {
            //retourne faux
            return false;
        }
    }

    //Les SET
    public function setTitle(string $title)
    {
        $this->title = $title;
        return $this;
    }

    public function setPrice(float $price)
    {
        $this->price = $price;
        return $this;
    }

    public function setQuantity(int $quantity)
    {
        $this->quantity = $quantity;
        return $this;
    }

    //LES GET

    public function getTitle()
    {
        return $this->title;
    }

    public function getPrice()
    {
        return $this->price;
    }

    public function getQuantity()
    {
        return $this->quantity;
    }
}

$fruits = new Product2();
$fruits->setTitle('cerise')->setPrice(2)->setQuantity(8);

echo "<p>J'ai acheté " . $fruits->getQuantity() . " " . $fruits->getTitle() . "s à " . $fruits->getPrice() . "€ pièce!</p>";

$légumes = new Product2();
$légumes->setTitle('poivron')->setPrice(5)->setQuantity(6);

echo "<p>J'ai acheté " . $légumes->getQuantity() . " " . $légumes->getTitle() . "s à " . $légumes->getPrice() . "€ pièce!</p>";


