<?php
//7-mavzu
// 24.	'To'lov' ota klassini yarating: miqdor, to'lov_qil() metodi
// 25.	'NaqtTo'lov', 'KartaTo'lov', 'OnlineTo'lov' bola klasslarini yarating
// 26.	Har birida to'lov_qil() ni o'ziga xos qilib qayta yozing
// 27.	Massivda 5 ta turli to'lov ob'ekti yarating va barchasini bajaring


class Tolov{
    public $miqdor;
    
    public function __construct($miqdor){
        $this->miqdor = $miqdor;
    }
    public function tolov_qil(){
        return "tolov qilindi";
    }
}

class KartaTolov extends Tolov{
    public function tolov_qil(){
        return " karta orqalitolov qilindi" . "<br>";
    }
}

class OnlineTolov extends Tolov{
    public function tolov_qil(){
        return "online tarzda tolov qilindi" . "<br>";
    }
}

class NaqdTolov extends Tolov{
    public function tolov_qil(){
        return " naqd pul orqali tolov qilindi" . "<br>";
    }
}

$tolovlar[] = new KartaTolov("2000000");
$tolovlar[] = new KartaTolov("3000000");
$tolovlar[] = new NaqdTolov("5000000");
$tolovlar[] = new NaqdTolov("3200000");
$tolovlar[] = new OnlineTolov("4200000");

foreach ($tolovlar as $tolov){
   echo $tolov->miqdor . " som pul " . $tolov->tolov_qil();
}