<?php

// we have to include the connection.php file to connect to the database
include "connection.php";

$successMsg = '';
$errorMsg = '';
$eventsFromDB = []; //initialize a new array to store the fetched events

// handle add appointment 
if($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['action'] ?? '') === "add"){
    $course = trim($_POST["course_name"] ?? "");
    $instructor = trim($_POST["instructor_name"] ?? "");
    $start = $_POST["start_date"] ?? "";
    $end = $_POST["end_date"] ?? "";
    $startTime = $_POST["start_time"] ?? "";
    $endTime = $_POST["end_time"] ?? "";

    if($course && $instructor && $start && $end && $startTime && $endTime){
        $stmt = $conn->prepare(
            "INSERT INTO appointment (course_name, instructor_name, start_date, end_date, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssss", $course, $instructor, $start, $end, $startTime, $endTime);
        $stmt->execute();
        $stmt->close();

        header("Location: ". $_SERVER["PHP_SELF"] . "?success=1");
        exit;
    }else{
        header("Location: ". $_SERVER["PHP_SELF"] . "?error=1");
        exit;
    }
}

// handle edit appointment
if($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['action'] ?? '') === "edit"){
    $id = $_POST["event_id"]  ?? null;
    $course = trim($_POST["course_name"] ?? '');
    $instructor = trim($_POST["instructor_name"] ?? '');
    $start = $_POST["start_date"] ?? "";
    $end = $_POST["end_date"] ?? "";
    $startTime = $_POST["start_time"] ?? "";
    $endTime = $_POST["end_time"] ?? "";

    echo($id);

     if($id && $course && $instructor && $start && $end && $startTime && $endTime){
        $stmt = $conn->prepare(
        "UPDATE appointment SET course_name = ?, instructor_name = ?, start_date = ?, end_date = ?, start_time = ?, end_time = ? WHERE id = ?"
        );

        $stmt->bind_param('ssssssi',$course, $instructor, $start, $end, $startTime, $endTime, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: ". $_SERVER["PHP_SELF"] . "?success=2");
        exit;
     }else{
        header("Location: ". $_SERVER["PHP_SELF"] . "?error=2");
        exit;
     }
}
// handle delete appointment
if($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['action'] ?? '') === "delete"){
    $id = $_POST["event_id"]  ?? null;

    if($id){
          $stmt = $conn->prepare("DELETE FROM appointment WHERE id = ?");
          $stmt->bind_param('i', $id);
          $stmt->execute();
          $stmt->close();
          header("Location: ". $_SERVER["PHP_SELF"] . "?success=3");
          exit;
    }else{
        header("Location: ". $_SERVER["PHP_SELF"] . "?error=3");
        exit;
     }
}

// success and error messages

if(isset($_GET["success"])){
    $successMsg = match ($_GET["success"]) {
        '1' => 'Course added successfully',
        '2' => 'Course updated successfully',
        '3' => 'Course deleted successfully',
        default => ""
    };
}
if(isset($_GET["error"])){
    $errorMsg = "❗ Error occured, Please check your input.";
}

// fetch all courses and spread over date range
$result = $conn->query("SELECT * FROM appointment");
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $start = new DateTime($row["start_date"]);
        $end = new DateTime($row["end_date"]);

        while($start <= $end){
            $eventsFromDB[] = [
                'id' => $row['id'],
                "title" => "{$row['course_name']} - {$row['instructor_name']}" ,
                "date" => $start->format('Y-m-d'),
                "start" => $row["start_date"],
                "end" => $row['end_date'],
                "start_time" => $row["start_time"],
                "end_time" => $row["end_time"],
            ];

            $start->modify('+1 day');
        }
    }
}

$conn->close();

?>