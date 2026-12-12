
<?php
    session_start();

    if (!isset($_SESSION['user'])) {
        $_SESSION['user'] = "No Entry";
    }

    if (isset($_POST['user'])) {
        $_SESSION['user'] = $_POST['user'];
    }

    if (isset($_POST['dob'])) {
        setcookie("dob", $_POST['dob'], time() + (86400 * 30), "/");
        $_COOKIE['dob'] = $_POST['dob'];
    }

    if (!isset($_COOKIE['dob'])) {
        $dob = "No Entry";
    } else {
        $dob = $_COOKIE['dob'];
    }
?>
<html>
    <head>
        <title>Week 5 PA - ALEDUK5688</title>
    </head>

    <body>
        <h2>Insert your Name and Date of Birth</h2>

        <form method="POST">
            <h3>Name:
                <input type="text" name="user"
                    value="<?php echo $_SESSION['user']; ?>"/>
            </h3>

            <h3>Date of Birth:
                <input type="date" name="dob"
                    value="<?php echo $dob; ?>"/>
            </h3>

            <input type="submit" value="Submit"/>
        </form>

        <br>

        <a href="data_display.php">Show Data Value Page</a>
    </body>
</html>
