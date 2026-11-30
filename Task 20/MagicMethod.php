<?php

// 1 get()

class Student {
    private $name = "Ahmed";

    public function __get($property) {
        return $this->$property;
    }
}

echo "<h3> get </h3>";

$student = new Student();
echo "Student Name: " . $student->name;

echo "<hr>";


// 2 set()

class Product {
    private $price;

    public function __set($property, $value) {
        $this->$property = $value;
    }

    public function __get($property) {
        return $this->$property;
    }
}

echo "<h3> set </h3>";

$product = new Product();
$product->price = 250;

echo "Product Price: " . $product->price;

echo "<hr>";


// 3 call()

class Calculator {
    public function __call($method, $arguments) {
        echo "Unknown Method: " . $method;
    }
}

echo "<h3> call </h3>";

$calculator = new Calculator();
$calculator->multiply();

echo "<hr>";


// 4 callStatic()

class Website {
    public static function __callStatic($method, $arguments) {
        echo "Static Method: " . $method;
    }
}

echo "<h3> callStatic </h3>";

Website::login();

echo "<hr>";


// 5 clone()

class Car {
    public function __clone() {
        echo "Car Object Cloned Successfully";
    }
}

echo "<h3> clone </h3>";

$car1 = new Car();
$car2 = clone $car1;

echo "<hr>";


//  toString()

class Book {
    public function __toString() {
        return "PHP Programming Book";
    }
}

echo "<h3> toString </h3>";

$book = new Book();
echo $book;

echo "<hr>";


// 7 invoke()

class Welcome {
    public function __invoke() {
        echo "Welcome to PHP OOP";
    }
}

echo "<h3> invoke </h3>";

$message = new Welcome();
$message();

echo "<hr>";