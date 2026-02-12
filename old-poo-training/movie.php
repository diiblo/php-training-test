<?php

class Movie{
    private $id;
    public $title;
    private $rentalprice;

    const DISCOUNT = 10;

    public function __construct($pId, $pTitle, $pRentalPrice)
    {
        $this->id = $pId;
        $this->title = $pTitle;
        $this->rentalprice = $pRentalPrice;
    }

    public function __toString()
    {
        return
            'Discount = '.self::DISCOUNT.'%'.
            '<br/>Id = '.$this->id.
            '<br/>Title = '.$this->title.
            '<br/>Rental price = '.$this->rentalprice;
    }

    public function __get($propertyRequested)
    {
        if ($propertyRequested == 'id') {
            # code...
            return "You don't have permission to access $propertyRequested";
        }else{
            return $this->$propertyRequested;
        }
    }

    public function __set($propertyToModify, $value){
        if ( $propertyToModify == 'rentalprice' && $value > $this->rentalprice) {
            # code...
            $this->rentalprice = $value;
        }else{
            echo "You don't have permission to edit $propertyToModify <br>";
        }
    }

    public function convertion($country){
        $rate = 1;

        switch ($country){
            case 'Uk':
                $rate = 0.76;
                break;
            case 'Japan':
                $rate = 110;
                break;
        }

        return round($rate*$this->rentalprice,2);
    }

    public function displayHeading($tag){
        if (substr($this->id,0,1) == 'N') {
            # code...
            return "<$tag> Movies </$tag>";
        }else {
            # code...
            return "<$tag>Award Winning Movies</$tag>";
        }
    }

}