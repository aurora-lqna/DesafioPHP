<?php
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $participar = $_POST['quer-participar'];

    if ($participar == "sim"){
        echo "Parabéns, $nome! Sua inscrição no evento";
    }else if ($participar == "nao"){
        echo "Que pena, $nome! Talvez na próxima você precise";
        echo "<a href='./index.php'> Voltar para o formulario";
    }
}else{
    echo "Formulario não enviado";
}
?>