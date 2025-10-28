
<head>
 <meta charset="UTF-8">
 <title>Zadatak 2.</title>
 </head>
 <body>
 <?php
 function dodaj()
 {
    global $v;
    $v+=60;
 }

 function oduzmi()
 {
    global $v;
    $v-=20;
 }

  $v=50;

  oduzmi();
  echo "Trenutna Vrijednot varijeble $v je ".$v."<br>";
  dodaj();
  echo "Trenutna Vrijednot varijeble $v je ".$v."<br>";

 ?>
</body>
