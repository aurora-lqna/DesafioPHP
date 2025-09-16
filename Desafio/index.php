<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="processa.php" method="post">
        <label for="nome">Informe seu nome:</label><br>
        <input type="text" name="nome" required><br>
        <label for="idade">Qual a sua idade?</label><br>
        <input type="number" name="idade" required><br>
        <label for="quer-participar">Deseja participar?</label><br>
        <select name="quer-participar" id="quer-participar">
          <option value="">Escolha uma opção</option>
          <option value="sim">Sim</option>
          <option value="nao">Não</option>
</select><br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>