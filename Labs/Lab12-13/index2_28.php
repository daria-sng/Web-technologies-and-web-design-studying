<html>
   <head>
      <title>Завдання (п. 28)</title> 
   </head>
   <body>
      <h2>Група PL 41</h2>
      <font size="4">
      <?php
         $students = [
            "Шевченко" => 90,
            "Савченко" => 82,
            "Петренко" => 100,
            "Юрченко" => 65,
            "Кравченко" => 89,
            "Лавренко" => 70
         ];

         function show($array){
            echo "<table border='1' cellspacing='0' cellpadding='7'>";
            echo "<tr align='center'><td>Прізвище</td><td>Середній бал</td></tr>";
            foreach($array as $name => $mark){
                echo "<tr align='center'><td>$name</td><td>$mark</td></tr>";
            }
            echo "</table><br>";
         }

         function average($array){
            return array_sum($array) / count($array);
         }

         show($students);
         $markAverg = average($students);
         printf("Середній бал групи: %.2f", $markAverg);
      ?>
   </body>
</html>