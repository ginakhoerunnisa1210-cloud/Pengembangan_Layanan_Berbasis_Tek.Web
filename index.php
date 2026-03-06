<?php

echo "<h2>Class Person dan Car</h2>";
echo "<hr>";


// CLASS PERSON
class Person {

    public $firstName;
    public $lastName;

    function sayHello($name){
        echo "Hello $name, nama saya $this->firstName $this->lastName <br>";
    }

    function sayGoodBye($name){
        echo "Good Bye $name <br>";
    }
}

// OBJECT PERSON
$eko = new Person();
$eko->firstName = "Eko";
$eko->lastName = "Eko";

$joko = new Person();
$joko->firstName = "Joko";
$joko->lastName = "Nugroho";

$budi = new Person();
$budi->firstName = "Budi";
$budi->lastName = "Nugraha";

$eko->sayHello("Budi");
$joko->sayHello("Eko");
$budi->sayGoodBye("Joko");

echo "<br>";


// CLASS CAR
class Car {

    public $name;
    public $brand;

    function startEngine(){
        echo "Mobil $this->name merk $this->brand mesin dinyalakan <br>";
    }

    function stopEngine(){
        echo "Mobil $this->name merk $this->brand mesin dimatikan <br>";
    }
}

// OBJECT CAR
$avanza = new Car();
$avanza->name = "Avanza";
$avanza->brand = "Toyota";

$almaz = new Car();
$almaz->name = "Almaz";
$almaz->brand = "Wuling";

$mobilio = new Car();
$mobilio->name = "Mobilio";
$mobilio->brand = "Honda";

$avanza->startEngine();
$almaz->startEngine();
$mobilio->stopEngine();

?>