<?php
class User {
    public $firstName;
    public $lastName;
    public $phoneNumber;
    public $address;

    public function __construct($fName, $lName, $phone, $addr) {
        $this->firstName = $fName;
        $this->lastName = $lName;
        $this->phoneNumber = $phone;
        $this->address = $addr;
    }

    public function getGreeting() {
        return "Hi, my name is " . $this->firstName . " " . $this->lastName;
    }
}
?>