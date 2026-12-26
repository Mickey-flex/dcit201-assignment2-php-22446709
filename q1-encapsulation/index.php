<?php

declare(strict_types=1);

// NAME: MICHAEL GYAMENA
// STUDENT ID: 22446709
// QUESTION 1: ENCAPSULATION

require_once 'StudentRecord.php';

try {
    // Create a student record
    $student = new StudentRecord("22446709", "Michael Gyamena");

    echo "STUDENT RECORD\n";
    echo "==============\n";

    // Display student information
    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";

    // Test adding valid scores
    echo "ADDING SCORES\n";
    echo "=============\n";

    echo "MATH 121: ";
    var_dump($student->addScore("MATH 121", 85.5));

    echo "STAT 221: ";
    var_dump($student->addScore("STAT 221", 76.0));

    echo "DCIT 201: ";
    var_dump($student->addScore("DCIT 201", 68.5));

    // Test invalid score
    echo "\nInvalid score (105): ";
    var_dump($student->addScore("MATH 223", 105.0));

    // Test duplicate course
    echo "Duplicate course: ";
    var_dump($student->addScore("MATH 121", 90.0));

    // Test invalid course code
    echo "Invalid course code: ";
    var_dump($student->addScore("math 121", 70.0));

    // Display scores and grades
    echo "\nCOURSE RESULTS\n";
    echo "==============\n";

    foreach (["MATH 121", "STAT 221", "DCIT 201"] as $course) {
        echo $course . ": ";
        echo $student->getScore($course);
        echo " - Grade: " . $student->getGrade($course) . "\n";
    }

    // Test a course that does not exist
    echo "Missing course grade: ";
    echo $student->getGrade("MATH 225") . "\n";

    // Display course count and average
    echo "\nSUMMARY\n";
    echo "=======\n";

    echo "Number of courses: " . $student->getCourseCount() . "\n";
    echo "Average score: " . $student->getAverage() . "\n";

    // Test changing the student's name
    $student->setName("  Michael K. Gyamena  ");
    echo "Updated name: " . $student->getName() . "\n";

    // Test empty name
    echo "\nTesting empty name:\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Caught exception: " . $e->getMessage() . "\n";
    }

    // Test invalid student ID
    echo "\nTesting invalid student ID:\n";

    try {
        $invalidStudent = new StudentRecord("12345", "Test Student");
    } catch (InvalidArgumentException $e) {
        echo "Caught exception: " . $e->getMessage() . "\n";
    }

} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
