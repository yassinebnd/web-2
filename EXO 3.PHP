<!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    

 <?php
    

$verbe ="ghyather";
if(substr($verbe,-2)=="er") {
$radical=substr($verbe,0,-2);
$terminisons = array(

"je"=>"e" ,
"tu"=>"es",
"il"=>"e",
"nous"=>"ons",
"vous"=>"ez",
"ils"=>"ent",

);

foreach ($terminisons as $key => $value) {

echo" $key "."$radical$value "."<br>";



};



}else{
    echo"entrer un verbe de premiere groupe";
}





            ?>
 </body>
 </html>