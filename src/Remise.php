<?php

class Remise{
    public float $remise;

    public function __construct(float $remise = 0.10){
        $this->remise = $remise;
    }

    public function calcul(float $prix){
        return $prix * $this->remise;
    }
}
