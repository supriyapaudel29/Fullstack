<?php

require __DIR__ . '/../models/student.php';

function index($blade, $conn)
{
    $students = getAllStudents($conn);
    echo $blade->render('students.index', compact('students'));
}

function create($blade)
{
    echo $blade->render('students.create');
}

function edit($blade, $conn, $id)
{
    $student = getStudentById($conn, $id);
    echo $blade->render('students.edit', compact('student'));
}

function delete($conn, $id)
{
    deleteStudent($conn, $id);
    header("Location: index.php");
}
