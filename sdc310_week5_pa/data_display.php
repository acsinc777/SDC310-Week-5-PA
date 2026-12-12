
<?php
    session_start();
?>
<html>
    <head>
        <title>Week 5 PA - ALEDUK5688</title>
    </head>

    <body>
        <h2>The Name in the Session is: <?php echo $_SESSION['user']; ?></h2>

        <h2>The Date of Birth in the Cookie is:
            <?php
                if (isset($_COOKIE['dob'])) {
                    echo $_COOKIE['dob'];
                } else {
                    echo "No Entry";
                }
            ?>
        </h2>

        <br>

        <a href="data_entry.php">Back to the Data Entry Page</a>
    </body>
</html>
