<?php
$conn = new mysqli("db", "root", "root", "cadastro");

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $endereco = $_POST['endereco'];

    $sql = "INSERT INTO pessoas (nome, sobrenome, endereco)
            VALUES ('$nome', '$sobrenome', '$endereco')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>Cadastro realizado com sucesso!</p>";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>
<body>

<h2>Cadastro de Pessoas</h2>

<form method="POST">
    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Sobrenome:</label><br>
    <input type="text" name="sobrenome" required><br><br>

    <label>Endereço:</label><br>
    <input type="text" name="endereco" required><br><br>

    <button type="submit">Cadastrar</button>
</form>

<hr>

<h2>Registros</h2>

<?php
$result = $conn->query("SELECT * FROM pessoas");

while($row = $result->fetch_assoc()) {
    echo "<p>";
    echo $row['nome'] . " ";
    echo $row['sobrenome'] . " - ";
    echo $row['endereco'];
    echo "</p>";
}
?>

</body>
</html>