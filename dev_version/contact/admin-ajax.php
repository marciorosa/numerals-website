<?php 

  header("Content-type:application/json");

    include('../inc/register_globals.php');
    include("../inc/config.php");
    include("../inc/conect.php");  

 $name=$_POST['name'];
 $email=$_POST['email'];
 $detalhes = $_POST["detalhes"];
 $telefone=$_POST['telefone'];

 if ($detalhes == "") {
  $detalhes = "Apresentação BAAS Numerals!";
 }


    if ($telefone != "" OR $email != "" ) {

      $sql = "INSERT INTO news_contatos (con_codigo, con_Nome, con_Telefone, con_Email, con_Assunto, con_Detalhes, alv_codigo, new_codigo ) VALUES (NULL, '$name', '$telefone' ,'$email' , '$detalhes' , '', '2', '1');";
      
        $newsletter = $conexao->query($sql);

        $telegram = "6105958694:AAEUn6Up6jL74IEXY8TrfdxdeserCR6SjbI";
        $chatID = "385421514";
        $aviso = $detalhes . "- Numerals. Telefone: " . $telefone . " - Email: " . $email;
         
        sendMessage($chatID, $aviso, $telegram);

    }


        
function sendMessage($chatID, $messaggio, $telegram) {
    
    $url = "https://api.telegram.org/bot" . $telegram . "/sendMessage?chat_id=" . $chatID;
    $url = $url . "&text=" . urlencode($messaggio);
    $ch = curl_init();
    $optArray = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true
    );
    curl_setopt_array($ch, $optArray);
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}

  if($telefone != ""  OR $email != ""){
  
?>
       {"result":true,"errors":{"name":true,"email":true,"message":true}}

        <?php } else { ?>

        {"result":false,"errors":{"name":true,"email":true,"message":true}}

        <?php } ?>

