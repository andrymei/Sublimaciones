<?php
if (isset($_POST['envair'])) {
    if (empty($_POST['name']) && !empty($_POSt['asunto']) && !empty($_POST['msg']) && !empty($_post['email'])){
        $name = $_POSt['name'];
        $asunto = $_POSt['asunto'];
        $msg = $_post['msg'];
        $email = $_post['email'];
        $header = "from: sublima.solari.25@gmail.com" . "\r\n ";
        $header.= "reply-to: sublima.solari.25@gmail.com" . "\r\n ";
        $header.= "x-mailer: php/" . phpversion();
        $mail = mail($email,$asunto,$msg,$header);
        echo mail;
        //if ($mail) {
        //    echo "<h4>Mail enviado</h4>";
        //}
    }


}


