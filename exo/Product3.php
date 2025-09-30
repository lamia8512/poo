<?php

class Product3
{
    private string $title;
    private float $price;
    private int $quantity;

    public function __construct(string $title, float $price, int $quantity)
    {
        $this->title = $title;
        $this->price = $price;
        $this->quantity = $quantity;
    }



    public function calculTotal()
    {
        if (self::verifValeur($this->quantity, $this->price)) {
            return $this->quantity * $this->price;
        } else {
            return "les valeurs ne sont pas bonne";
        }
    }

    static function verifValeur($quantity, $price): float
    {
        if ($quantity > 0 && $price > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function setTitle(float $title)
    {
        $this->title = $title;
        return $this;
    }

    public function setPrice(string $price)
    {
        $this->price = $price;
        return $this;
    }

    public function setQuantity(float $quantity)
    {
        $this->quantity = $quantity;
        return $this;
    }

    public function getTile()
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

$parfum = new Product3('carote', 45, 1);
var_dump($parfum);


var_dump("le calcul" . $parfum->calculTotal());