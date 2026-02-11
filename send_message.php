<?php

include 'session.php';

if (isset($_POST['text'])) {

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_errno());
    }

    // prepare and bind
    $stmt = $conn->prepare("INSERT INTO message (message_by, message_body, message_timestamp) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $student, $text, $timedate);

    // set parameters and execute
    $student = $_GET['userix'];
    $text = $_POST['text'];
    $timedate = date('Y-m-d H:i:s');

    $stmt->execute();

    echo "New records created successfully";
    header("location:chatrooms.php#go");

    $stmt->close();
}
else{
    echo "Something went wrong here, type something in the textarea please.";
}

$conn->close();

?>

