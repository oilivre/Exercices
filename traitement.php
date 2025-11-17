<?php 

/*
function enfant($age){
    if ($age<= 3){
        return "crêche";
    }
    if ($age<= 6){
        return "maternelle";
    }
    if ($age<= 11){
        return "primaire";
    }
    if ($age<= 16){
        return "collège";
    }
    if ($age<= 18){
        return "lycée";
    }
}

echo(enfant($_POST["age"]));*/

/*
function foobar(){
    for($i=0; $i<=100; $i++){
    if ($i%3==0 && $i%5==0){
        echo "FooBar". "<br>";
    } else if ($i%3==0){
        echo "Foo". "<br>";
    } else if ($i%5==0){
        echo "Bar". "<br>";
    } else{
    echo $i. "<br>";    
    }
    }
}
foobar()*/

function doubleboucle($variable){
    if ($variable==5){
       for($i=0; $i<=5; $i++){
            for($z=0; $z<=$i; $z++){
                echo $i;
       } 
       echo "<br>";
       } 
    }


}
doubleboucle($_POST["age"]);

?>