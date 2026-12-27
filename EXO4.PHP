<!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
 <?php
  function pato(array $data) {

if (count($data) == 2) {
    return ($data["0"]." and ".$data["1"]." like this ") ;

}elseif(count($data) == 0){

return " no one like this ";

}elseif(count($data) == 3){

return ($data["0"]." and ".$data["1"]. " and " . " like this ") ;

}elseif(count($data) >= 4){

return ($data["0"]." and ".$data["1"]." and ".(count($data)-2)."  others like this ") ;}
}

$tab=array(" sarah ","aymen ","yassine","ghyath","ahmed","djelloul");

 echo (pato($tab));
            ?>
             </body>
 </html>
