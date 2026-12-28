<?php
// Name: Twum Caleb Samuel
// Student ID: 22464700
// Question: 1

require_once __DIR__ . "/StudentRecord.php";

$student = new StudentRecord("22464700", "Twum Caleb Samuel");

echo "Add DCIT 201: " . var_export($student->addScore("DCIT 201", 85), true) . PHP_EOL;
echo "Add DCIT 203: " . var_export($student->addScore("DCIT 203", 72), true) . PHP_EOL;
echo "Add MATH 223: " . var_export($student->addScore("MATH 223", 64), true) . PHP_EOL;
echo "Score above 100: " . var_export($student->addScore("DCIT 205", 120), true) . PHP_EOL;
echo "Duplicate course: " . var_export($student->addScore("DCIT 201", 90), true) . PHP_EOL;
echo "Bad course code: " . var_export($student->addScore("dcit201", 70), true) . PHP_EOL;

echo "Courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;

foreach (["DCIT 201", "DCIT 203", "MATH 223", "DCIT 205"] as $course) {
    echo $course . " grade: " . $student->getGrade($course) . PHP_EOL;
}

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord("123", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    echo count($student->scores);
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = "11111111";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}