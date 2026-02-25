<?php



function caeser($text,$shift){
    $result="";

    for($i= 0; $i<strlen($text);$i++){

        $char = $text[$i];
        $newChar = $char;

        if(ctype_upper($char)){
            $newChar = chr((ord($char) - 65 + $shift) % 26 + 65);
        }
        elseif(ctype_lower($char)){
            $newChar = chr((ord($char) - 97 + $shift) % 26 + 97);
        }
        else{
            $result .= $char;
        }
        $result = ($result . $newChar);

    }
    return $result;

}
$text = "Nigga";
$shift = 3;

$encrypted = caeser($text,$shift);
echo "text:" . $text . "<br>";
echo "ecrypted:" . $encrypted;



?>