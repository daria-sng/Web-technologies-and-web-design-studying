<html>
   <head>
      <title>Завдання</title> 
   </head>
   <body>
        <font color="blue"><h2>Вираз</h2></font>
        <font size="4">
        <?php
           $a = 15.3;
           $b = 7.1;
           if($a < $b){
                echo "X = (a*3-5)/b<br><br>";
                $x = ($a*3-5)/$b;
           }
           elseif($a > $b){
                echo "X = ((a^4)+b)/a<br><br>";
                $x = (($a**4)+$b)/$a;
           }
           else{
                echo "X = -4<br><br>";
                $x = -4;
           }

           echo "a = $a<br>b = $b<br>";
           printf("X = %.3f", $x);
        ?>

        <h2>Депозитний рахунок</h2>
        <?php
           $deposit = 200;
           $total = 0;
           $rate = 0.12/12;
           $months = 5*12;
           
           for($i = 1; $i<=$months; $i+=1){
                $total = $total * (1+$rate);
                $total += $deposit;
                $deposit *= 1.2;
           }

           echo "Кількість місяців: $months<br>";
           printf("Сума на депозитному рахунку: %.2f грн", $total);
        ?>

        <font color="brown"><h2>Десерти</h2></font>
        <?php
          $desserts = [
                ["name" => "Еклер", "price" => 68, "calories" => 200],
                ["name" => "Брауні", "price" => 90, "calories" => 420],
                ["name" => "Чізкейк", "price" => 55, "calories" => 410],
                ["name" => "Макарон", "price" => 30, "calories" => 80],
                ["name" => "Тірамісу", "price" => 130, "calories" => 380]
          ];

          $maxPrice = 0;
          $maxCalories = 0;
          $expensive = "";
          $caloric = "";

          foreach($desserts as $dessert){
            echo $dessert["name"]." / ".$dessert["price"]." ₴". " / " . $dessert["calories"]." ккал<br>";

            if($dessert["price"] > $maxPrice){
                $maxPrice = $dessert["price"];
                $expensive = $dessert["name"];
            }

            if($dessert["calories"] > $maxCalories){
                $maxCalories = $dessert["calories"];
                $caloric = $dessert["name"];
            }
          }

          echo "<br>Найдорожчий десерт: $expensive ($maxPrice ₴)<br>";
          echo "Найкалорійніший десерт: $caloric ($maxCalories ккал)<br><br>";

          if($expensive == $caloric){
            echo "Найдорожчий десерт є найкалорійнішим";
          }
          else{
            echo "Найдорожчий десерт не є найкалорійнішим";
          }
        ?>

        <font color="purple"><h2>Зміна регістру літер</h2></font>
        <?php
           function upper($word, $numbers){
                $result = "";

                for($i = 0; $i < strlen($word); $i+=1){
                    $letter = substr($word, $i, 1);

                    foreach($numbers as $number){
                        if($i + 1 == $number){
                            $letter = strtoupper($letter);
                        }
                    }
                    $result .= $letter;
                }
                return $result;
           }

           $word = "alternatives";
           $numbers = [2, 3, 5, 7, 10, 12];

           echo "Оригінальне слово: $word <br>";
           echo "Номери літер: ";
           for ($i = 0; $i < count($numbers); $i+=1){
                echo $numbers[$i]." ";
           }
           echo "<br>";
           echo "Слово з великими літерами (верхній регістр): ".upper($word, $numbers); 
        ?>
   </body>
</html>