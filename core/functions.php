<?php
session_start();

define("BASE_URL","http://localhost/admin/");

function URL($var=null){

    return BASE_URL .$var;
}
function redirect($var = null){
echo 
"<script>
window.location.replace('http://localhost/admin/$var');
</script>";
}

function auth(){

    if($_SESSION["admin"]){

 }else{ redirect("pages/login.php");
}
}
    function filtervalidation($input){
        $input = ltrim($input);
        $input = rtrim($input);
        $input = strip_tags($input);
        $input = stripslashes($input);
        $input = htmlspecialchars ($input);
        return $input ;
    }

    function string_validation($input,$maxlen =20,$minlen=3){

        $isempty = empty($input);
        $isbiggerlen = strlen($input) > $maxlen;
        $issmalllen = strlen($input) < $minlen;
        if($isempty|| $isbiggerlen||$issmalllen){
            return true;
        }else{
            return false;  
        }


    }

function email_validation($input, $maxlen = 20, $minlen = 3) {

    if (empty($input)) return false;

    if (strlen($input) > $maxlen) return false;

    if (strlen($input) < $minlen) return false;

    if (!filter_var($input, FILTER_VALIDATE_EMAIL)) return false;

    return true;
}

    
    function number_validation($input, $maxlen =20 ,$minlen=3){

        $isempty = empty($input);
        $isnigative = $input < 0;

        $isnotnumber = !filter_var($input,FILTER_VALIDATE_FLOAT);

        if($isempty|| $isnigative||$isnotnumber){
            return true;
        }else{
            return false;  
        }

    }

        function file_size_validation($file_size, $you_req_size = 2){

        $mig_size = $file_size/(1024 *1024) ;
        $isbiggerlen = $mig_size > $you_req_size;
        if($isbiggerlen){
            return true;
            
        }else{
            return false;
        }
    }
            function file_type_validation($your_file_type,$type1 = null ,$type2 = null,$type3 = null,$type4 = null,$type5 = null ){

                if($your_file_type == $type1 ||$your_file_type == $type2 ||$your_file_type == $type3 ||$your_file_type == $type4 ||$your_file_type == $type5  ){
                    return false;
                }else{
                    return true ;
                }
    }

?>