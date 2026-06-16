<?php

include 'ProfileUplod.php';
include 'Billing.php';

class Biology {
    public $Study = "Chemistry";

    function myStudy() {
        echo "Biology is the study of the Living Organisms";
    }

}

$phy = new Biology();
$phy->Study = "Physics";
$phy->myStudy();

echo "<br>";
echo "<br>";
echo "<br>";

class Science {
    public $Research = "Research";

    protected function myresearch() {
        echo "Science is the study of the natural world through observation and experimentation";
    }

    protected function myReasearch() {
        echo "Research is the systematic investigation into and study of materials and sources in order to establish facts and reach new conclusions.";
    }
}

class Physics extends Science {
    function coreStudy() {
        echo "$this->Research is the study of matter, energy, and their interaction";
    }
    
    }


$chem = new Physics();
$chem->Research = "Chemistry";
$chem->coreStudy();
echo "<br>";


class student {
    use ProfileUpload, Billing;
}

$student = new student();
$student->paymentmethod();