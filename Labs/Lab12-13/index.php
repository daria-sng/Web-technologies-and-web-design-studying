<html>
   <head>
      <title>Приклади</title> 
   </head>
   <body>
      <center>
         <font color="green"><h1>Присвоєння значення змінним</h1></font>
      </center>

      <font size="5">
      <?php
         echo "Приймаємо кількість яблук - 1.<br>";
         $apples = 1;
         echo "Кількість яблук: ", $apples, "<br>";
         echo "Додаємо 3 яблука.<br>";
         $apples+=3;
         echo "Тепер кількість яблук: ", $apples, "<br>";
      ?>

      <H1>Інтерполяція змінних</H1>
      <?php
         echo "Приймаємо кількість яблук - 1.<BR>";
         $apples2=1;
         echo "Кількість яблук: ", $apples2, "<BR>";
         echo "Додаємо 3 яблука. <BR>";
         $apples2=$apples2+3;
         echo "Теперь кількість яблук: $apples2 <br><br>";
      ?>

      <?php
         echo "Визначення типів змінних <br>";
         $a = 121;
         $b = "abc";
         $c = TRUE;
         echo $a." - ";
         echo gettype($a)."<br>";
         echo $b." - ";
         echo gettype($b)."<br>";
         echo $c." - ";
         echo gettype($c)."<br><br>";

         echo "Зміни типів даних змінних <br>";
         $str = "15000";
         $new_str = (integer) $str;
         $a=10000;
         echo $new_str + $a;
      ?>

      <H1>Змінні, що містять в собі імена інших змінних</H1>
      <?php
         $apples=4;
         $oranges=3;
         $fruitname="oranges";
         echo "Кількість апельсинів: ${$fruitname}.<BR>";
         $fruitname="apples";
         echo "Кількість яблук: ${$fruitname}.<BR> <br>";

         echo "Найпростіші арифметичні обчислення: ";
         $a2=5;
         $b2=3;
         $c2=4;
         $d=$a2+$b2-$c2;
         echo $d."<br><br>";

         echo "Арифметичні операції: ";
         $b3=$a3=5;
         $c3=$a3++;
         $e=$d3=++$b3;
         $d3=2*($d3++);
         $g=2*(++$e);
         $h=$g+=10;
         echo $h."<br><br>";

         echo "Константи <br>";
         define("pi", 3.14);
         define("adresa", "Sumy, Kirova Street, 10");
         echo "Математична константа Пі дорівнює ", pi, "<br>";
         echo "Рядкова константа адреса приймає значення ", adresa, "<br>";
      ?>

      <h1>Математичні оператори</h1>
      <?php
         $a4=5;
         $b4=2;
         $d4=$a4+$b4;
         echo $a4,"+",$b4,"=",$d4, "<br>";
         $d4=$a4-$b4;
         echo $a4,"-",$b4,"=",$d4, "<br>";
         $d4=$a4*$b4;
         echo $a4,"*",$b4,"=",$d4, "<br>";
         $d4=$a4/$b4;
         echo $a4,"/",$b4,"=",$d4, "<br>";
         $d4=$a4%$b4;
         echo $a4,"%",$b4,"=",$d4, "<br><br>";

         echo "Керування порядком виконання операторів <br>";
         $a5=4;
         $b5=2;
         $c5=9;
         $d5=$a5+$b5*$c5;
         echo $a5,"+",$b5,"*",$c5,"=",$d5, "<br>";
         $d5=($a5+$b5)*$c5;
         echo "(",$a5,"+",$b5,")", "*", $c5, "=",$d5, "<br>";
         $d5=$a5+($b5*$c5);
         echo $a5,"+", "(", $b5,"*",$c5,")","=",$d5, "<br><br>";
      ?>

      <?php
         echo trim(" Життя прекрасне "),"<br>";
         echo substr("life is perfect",7,9),"<br>"; //utf-8
         
         $x = "Hello";
         
         echo "кількість літер у слові Hello=", strlen($x),"<br>";
         echo ucfirst("life is perfect"),"<br>";
         echo substr_replace("life is","perfect",5,9),"<br>";
         echo strtoupper("life is perfect"),"<br>";
         echo chr(65), chr(67), chr(69),"<br>";
         
         $appl="яблук";
         $kol=10;
         $format="Вчора я купив %2\$d стиглих %1\$s в магазині неподалік від власного будинку <br> Сьогодні 5 %1\$s я віддав сестрі. Завтра, скоріш за все, куплю %2\$d апельсинів <br>";

         printf($format, $appl,$kol);
         $number = 362525200;
         echo sprintf("%.2e <br>", $number);
         $money=2.5;
         echo $money, "<br>";
         $formatted = sprintf("%01.2f  <br>", $money );
         echo $formatted;
         $float=1.23456;
         echo $float, "\n";
         echo strval($float);
      ?>

      <H1>Використання оператора if</H1>
      <?php
         $minutes = 4;
         if ($minutes > 3)
         {
            echo "Ваш час вичерпано!<BR>";
            echo "Будь ласка, покладіть слухавку.<br><br>";
            $hang_up_now = TRUE;
         }

         $temperature = 28;
         echo "Перевірка температури ($temperature): <br>";
         if($temperature >= 25 && $temperature <= 30){
            echo "Температура комфортна";
         }
         else{
            echo "Температура не комфортна";
         }
      ?>

      <H1>Використання оператора switch</H1>
      <?php
         switch(true){
            case ($temperature >= 23 && $temperature <= 26):
               echo "Приємна погода";
               break;
            case ($temperature >= 27 && $temperature <= 30):
               echo "Все ще приємна погода";
               break;
            case ($temperature >= 31 && $temperature <= 33):
               echo "Становиться жарко";
               break;
            default:
            echo "Температура поза заданих діапазонів";
         }
      ?>

      <H1>Використання оператора while / do-while</H1>
      <?php
         $valute=1;
         $i=1;
         while($i<=10)
         {
            $valute*=2;
            $i+=1;
            echo "Число " . $valute . "<br />";
         }

         echo "<br>";
         $valut=1;
         $j=1;
         do{
            $valut*=2;
            $j+=1;
            echo "Число " . $valut . "<br />";
         } while($j<=10);

         echo "<br>";
         $valug=1;
         $k=1;
         do{
            $valug*=2;
            $k+=1;

            if($valug == 4){
               echo "Кінець циклу, змінна = $valug";
               break;
            }

            echo "Число " . $valug . "<br />";
         } while($k<=10);
      ?>

      <H1> Використання циклу FOR </H1>
      <?php
         for ($i = 1; $i <= 10; $i++) {
            echo $i;
         }

         echo "<br>";
         for ($i = 1;;$i++) {
            if ($i > 10) break;
            echo $i;
         }
      ?>
   </body>
</html>