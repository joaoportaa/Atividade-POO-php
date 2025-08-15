<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentão</title>
</head>
<body>
    <?php 
    echo "Super Mercado Joja <br>";
    echo "Donos Joja <br>";
    
    class ceos{
        public $dono;
        public $dono2;
    }
    class repositores{
        public $func1;
        public $func2;
    }
    class caixa{
        public $func3;
    }
    $ceo = new ceos();
    $ceo->dono = "Morris";
    $ceo->dono2 = "Lewis"; 

    $func = new repositores();
    $func->func1 = "Sam";
    $func->func2 = "Shane";

    $func2 = new caixa();
    $func2->func3 = "Claudia";
    echo "$ceo->dono <br>";
    echo "$ceo->dono2 <br>";

echo "Repositores <br>"; 

    echo "$func->func1 <br>";
    echo "$func->func2 <br>";

echo "Caixa <br>";

    echo "$func2->func3 <br>";
    ?>
</body>
</html>