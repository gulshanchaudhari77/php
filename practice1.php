<!DOCKTYPE html>
<html>
    <head>
        <title>heloo</title>
</head>
<body>
    
   <form action="" method="post">
    enter number: <input type="number" name="num">
    <input type="submit" name="check" value="check">
   </form>

   <?php
   if(isset($_POST['check'])){
    $num=$_POST['num'];

    if($num%2==0){
        echo"even num";
    }else{
        echo"odd num";
    }
   }
   ?>

</body>
</html>