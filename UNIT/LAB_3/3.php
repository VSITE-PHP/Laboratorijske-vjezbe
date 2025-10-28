
<head>
 <meta charset="UTF-8">
 <title>Zadatak 3.</title>
 </head>
 <body>
 <?php
 function Ispis()
 {
    static $st=19;
    $st++;
    echo $st."<br>";
 }

    for($i=0;$i<10;$i++)
    {
        Ispis();
    }

 ?>
</body>
