<?php
include('session.php');
?>
<html>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- 3 meta tags first; any content *after* these tags -->

<head>
    <meta name="Goodyear Res" content="width=device-width, initial-scale=1">
    <meta name="Vaal Student Housing" content="width=device-width, initial-scale=1">
    <title>My Admin | Docs-Archivia</title>
    <style type="text/css">
        body {
            <?php
            if ($session_username === "koketso") {
                # code...
                echo 'background-color: #fd6600;';
            } else {
                # code...
                echo 'background-color: #383838;';
            }
            ?>color: white;
        }

        .block {
            height: 22px;
            width: 22px;
            margin: 2em;
            padding: 3em;
            text-align: center;
            float: left;
            text-size-adjust: auto;
            /*line-height: 33px;*/
            background: linear-gradient(#d8d8d8, white, #d8d8d8);
            border-radius: 10px;
            box-shadow: 0 0 5px 5px grey;
        }

        .block:hover {
            filter: alpha(80);
            opacity: 0.8;
        }

        .block:visited {
            filter: alpha(95);
            opacity: 0.95;
        }

        #container {
            height: auto;
            width: auto;
            background: #383838;
            margin: 10px auto;
            border: 1px groove white;
            border-radius: 5px;
            box-shadow: 0 0 5px 5px grey;
        }

        .data {
            color: silver;
        }

        .jumbotron {
            text-align: center;
        }

        a {
            text-decoration: none;
            color: #ff4500;
        }

        .user-info {
            border: 1px solid silver;
            /*-webkit-box-shadow: 0 0 9px 9px silver inset;
            -moz-box-shadow: 0 0 9px 9px silver inset;
            box-shadow: 0 0 9px 9px silver inset;*/
            max-width: 70%;
            margin: 3em auto;
            padding: 3em 10px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div id="container">
        <div class="jumbotron text-center">
            <h1>Documents Archivia Dashboard [/DAD] </h1>
            <p>Document Version Control Website</p>
        </div>

        <div class="user-info">
            <h1 style="text-align: center;">Welcome To Your Version Control Dashboard</h1>
            <b class="text-center">you have certain abilities here enjoy the power</b>
            <?php
            echo
            '<div>' .
                '<h1>User:<span class="data"> ' . $session_username . '</span></h1><hr>' .
                '<p>First Name:<span class="data"> ' . $session_fname . '</span></p><hr>' .
                '<p>Middle Name:<span class="data"> ' . $session_mname . '</span></p><hr>' .
                '<p>Surname:<span class="data"> ' . $session_surname . '</span></p><hr>' .
                '</div>';

            if (!isset($_SESSION['login_user'])) {
                header("location:login.php");
            }
            ?>
            <a style="border: 1px solid; padding: 3px 20px 3px 20px;" href="update.php?username=<?php echo $session_username ?>" title="Update your details">Edit</a>
        </div><br /><br />
        <hr>

        <a class="block" href="documentlist.php" title="Here you can upload new files and view exiting files">
            <h2>Documents List</h2>
        </a>

        <a class="block" href="chats.php" title="Chat with other users in real time">
            <h2>Live Chat</h2>
        </a>

        <a class="block" style="color: black;" title="logout and go to log in page" href="logout.php">
            <h2>Logout</h2>
        </a>

        <div id="footer" style="font-size: x-large; clear: both; position:relative; bottom: 0; padding: 0 10px;">
            <h5>Documents Archivia &copy; Copyright 2018, All rights reserved</h5>
        </div>
    </div>
</body>

</html>