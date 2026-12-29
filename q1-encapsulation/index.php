<?php

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

header('Content-Type: text/plain; charset=utf-8');

function showAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

$student = new StudentRecord('22678910', '  Afia Oppong  ');

echo "Student: {$student->getName()} ({$student->studentId})\n";

echo "\n-- Valid scores --\n";
showAdd($student, 'DCIT 201', 84);
showAdd($student, 'DCIT 203', 77);
showAdd($student, 'MATH 223', 67);

echo "\n-- Invalid scores --\n";
showAdd($student, 'DCIT 205', 105);   // above 100
showAdd($student, 'DCIT 201', 90);    // duplicate course
showAdd($student, 'dcit201', 70);     // badly formatted code

echo "\n-- Summary --\n";
echo "Courses: {$student->getCourseCount()}\n";
echo "Average: {$student->getAverage()}\n";
echo "Score for DCIT 201: {$student->getScore('DCIT 201')}\n";

echo "\n-- Grades --\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223'] as $code) {
    echo "$code: {$student->getGrade($code)}\n";
}

echo "\n-- Protection tests --\n";

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Reading \$scores: {$e->getMessage()}\n";
}

try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo "Changing \$studentId: {$e->getMessage()}\n";
}

try {
    new StudentRecord('1234', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}
