<?php
include 'session.php';

$username = $firstname = $middlename = $surname = $password = "";

if (isset($_GET['userid'])) {
    # code...
    $userid = $_GET['userid'];
}
# if the register button is clicked
if (isset($_POST['submit']) && (isset($_POST['username']) || isset($_POST['password']))){

    echo $username;
    # prepare and bind
    $stmt = $conn->prepare("UPDATE user SET username=?, firstname=?, middlename=?, surname=?, password=? WHERE id ='".$userid."'");
    $stmt->bind_param("sssss", $username, $firstname, $middlename, $surname, $password);

    # set parameters and execute
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    if ($_POST['middlename'] === "") {
        $middlename = "not_set";
    }else{
        $middlename = mysqli_real_escape_string($conn, $_POST['middlename']);
    }
    $surname = mysqli_real_escape_string($conn, $_POST['surname']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $stmt->execute();
    echo "Records updated successfully";
    //header("location: users.php");

    $stmt->close();
}
else
{
    # echo "Problem area: ".mysqli_connnect_error();
}

$conn-> close();
?>