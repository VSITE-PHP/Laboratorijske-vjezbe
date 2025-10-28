
<head>
 <meta charset="UTF-8">
 <title>Računanje površine pravokutnika</title>
 </head>
 <body>
 <form action="/index.php" method="post">
 Unesite rezultat prvog kolokvija: <input type="text" name="a"><br>
 Unesite rezultat drugog kolokvija: <input type="text" name="b"><br>
 <input type="submit" value="Jesam li prošao?!?">
 </form>
 <?php
 $kat1=$_POST['a'];
 $kat2=$_POST['b'];
 function($x,$y)
 {
    if($x<40 || $y<40)
    {
        echo "Pad - Nisi!";
        return;
    }
    if(($x+$y)>=100)
    {
        echo "Položeno - Jesi!";
        return;
    }else
    {
        echo "Ponavljanje kolokvija - Još ima šanse!";
        return;
    }

 }
 ?>
</body>
