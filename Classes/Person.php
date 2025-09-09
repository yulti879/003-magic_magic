<?php
declare(strict_types=1);

class Person {
    private $name;
    private $age;
    private $email;
    private $login;
    private $password;
    
    public function __construct($name, $age, $email, $login, $password) {
        $this->name = $name;
        $this->age = $age;
        $this->email = $email;
        $this->login = $login;
        $this->password = $password;
    }    
 
    public function __get($property) {
        if (property_exists($this, $property)) {
            return $this->$property;
        }
        return null;
    }
    
    public function __set($property, $value) {
        if (property_exists($this, $property)) {
            $this->$property = $value;
        }
    }    

    public function __sleep() {
        echo "Конвертируем объект в строку.\n";
        return ['name', 'age', 'email', 'login'];
    }    

    public function __wakeup() {
        echo "Конвертируем строку в объект.\n";        
    }    
    
    public function __toString() {
        return "Person: {$this->name}, {$this->age} лет, email: {$this->email}, login: {$this->login}";
    }
}