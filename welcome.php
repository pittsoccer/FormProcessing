<html>
    <body>
        Welcome <?php echo $_POST["firstName"]; ?>
                <?php echo $_POST["lastName"]; ?><br>
     
        <form action="final.php" method="get">
            Enter # of Iterations: <input type="text" name="iterations"><br>
            <input type="submit">
        </form>
    </body>
</html>