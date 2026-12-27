<?php
// Name: Edward Twumasi
// Student ID: 22491724
// Question 1: Encapsulation (Student Academic Record)

declare(strict_types=1);

require 'StudentRecord.php';

$record = new StudentRecord('12345678', '  Ama Mensah  ');

print "Student ID: {$record->studentId}\n";
print "Name: {$record->getName()}\n";
print "Average with no scores: {$record->getAverage()}\n";

$record->setName('  Ama Owusu Mensah  ');
print "New name: {$record->getName()}\n";

print "\nAdding valid scores\n";
var_dump($record->addScore('DCIT 201', 85));
var_dump($record->addScore('DCIT 203', 79.5));
var_dump($record->addScore('MATH 223', 62));
var_dump($record->addScore('STAT 221', 40));

print "\nScore above 100\n";
var_dump($record->addScore('DCIT 205', 101));

print "Score below 0\n";
var_dump($record->addScore('DCIT 205', -1));

print "Duplicate course\n";
var_dump($record->addScore('DCIT 201', 90));

print "Badly formatted course code\n";
var_dump($record->addScore('dcit201', 70));

print "\nScore for DCIT 201: {$record->getScore('DCIT 201')}\n";
print "Number of courses: {$record->getCourseCount()}\n";
print "Average: {$record->getAverage()}\n";

print "\nGrades\n";
print "DCIT 201: {$record->getGrade('DCIT 201')}\n";
print "DCIT 203: {$record->getGrade('DCIT 203')}\n";
print "MATH 223: {$record->getGrade('MATH 223')}\n";
print "STAT 221: {$record->getGrade('STAT 221')}\n";
print "DCIT 999: {$record->getGrade('DCIT 999')}\n";

print "\nErrors\n";
try {
    $badRecord = new StudentRecord('1234', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    print "Invalid ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    print "Empty name: {$e->getMessage()}\n";
}

try {
    var_dump($record->scores);
} catch (Error $e) {
    print "Private scores: {$e->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    print "Readonly ID: {$e->getMessage()}\n";
}
