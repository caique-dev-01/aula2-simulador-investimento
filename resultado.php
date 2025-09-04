<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $capital = (float) $_POST ["capital"];
    $taxa = (float) $_POST ["taxa"] / 100 ;
    $anos = (float) $_POST ["anos"];
    echo "<h2> Resultado da Simulação </h2>";
    echo "<p> Capital Inicial : R$" . number_format($capital,2, ',', ',') . "</p>";
    echo "<p> Taxa de Juros: " . ($_POST["taxa"]) . "% ao ano </p>";
    echo "<p> Duração : " . $anos . "anos </p>";
    echo "<h3> Evolução do Investimento : <h3/>";
    echo "<table border = 1>";
    echo "<tr><th>Ano</th><th> Saldo (R$)</th></tr>";
    $ano = 1;
    while ($ano <= $anos) {
        $capital *= ( 1 + $taxa);
        echo "<tr><td> $ano</td><td>" . number_format($capital, 2, ',', ',') . "</td></tr>";
        $ano++;
    }
    echo "</table>";
    echo "<br><a href= 'index.html'>Voltar</a>";
} else {
    echo "<p> Erro : Acesso Inválido. </p>";
}
?>
