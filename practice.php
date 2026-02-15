<!DOCTYPE html>
<html>
<body>

<form method="post">
    Enter Number: <input type="number" name="num">
    <input type="submit" name="check" value="Check">
</form>

<?php
if(isset($_POST['check'])){
    $num = $_POST['num'];

    if($num % 2 == 0){
        echo "Even Number";
    } else {
        echo "Odd Number";
    }
}
?>

</body>
</html>
