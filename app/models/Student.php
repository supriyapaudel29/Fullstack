<?php

function getAllStudents($conn)
{
    $sql = "SELECT * FROM students";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getStudentById($conn, $id)
{
    $sql = "SELECT * FROM students WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

function deleteStudent($conn, $id)
{
    $sql = "DELETE FROM students WHERE id = $id";
    return mysqli_query($conn, $sql);
}
