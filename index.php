// Name: Nana Yaa Agyeiwaa Osei | student ID: 22459451 |  Q1-encapsulation
<?php

require_once "StudentRecord.php";

$student = new StudentRecord("22459451", "Nana Yaa");

echo "Student ID: " . $student->studentId . "\n";
echo "Name: " . $student->getName() . "\n\n";

// Valid scores
echo "Adding valid scores:\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 121", 76));
var_dump($student->addScore("STAT 111", 68));

// Invalid scores
echo "\nTesting invalid scores:\n";

var_dump($student->addScore("DCIT 202", 120));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("dcit201", 70));

// Results
echo "\nNumber of courses: " . $student->getCourseCount();

echo "\nAverage: " . $student->getAverage();

echo "\nDCIT 201 Grade: " . $student->getGrade("DCIT 201");

echo "\nMATH 121 Grade: " . $student->getGrade("MATH 121");

echo "\nSTAT 111 Grade: " . $student->getGrade("STAT 111");

echo "\nDCIT 203 Grade: " . $student->getGrade("DCIT 203");

// Test empty name
try {
    $student->setName(" ");
} catch (InvalidArgumentException $e) {
    echo "\nError: " . $e->getMessage();
}

// Test private scores
try {
    echo $student->scores;
} catch (Error $e) {
    echo "\nError: " . $e->getMessage();
}

// Test readonly ID
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "\nError: " . $e->getMessage();
}