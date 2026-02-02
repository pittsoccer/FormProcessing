<!DOCTYPE html>

<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    
    <body>
        <?php $_GET["iterations"];
        $var = $_GET["iterations"];
        
        for ($i = 1; $i <= $var; $i++)
        {
            echo "$i: hi<br>";
        }
        ?>
    </body>
</html>
