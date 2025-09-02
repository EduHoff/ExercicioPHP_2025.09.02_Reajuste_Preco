<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Reajuste Preço</title>
</head>
<body>
    <?php
        $preco = $_POST["preco"] ?? 0;
        $percentual = $_POST["percentual"] ?? 0;
        $preco_reajuste = $preco + $preco * ($percentual / 100);
        
        $padrao = new NumberFormatter('pt_BR', NumberFormatter::CURRENCY);
    ?>

    <main>
        <h1>Reajustador Preço</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="produto">Preço do Produto (R$)</label>
            <input type="number" name="preco" step="0.01" min="0" value="<?=$preco?>">

            <label for="reajuste_slider">Qual será o percentual de reajuste? (<span id="percentual_display"><?=$percentual . "%"?></span>)</label>
            <input type="range" min="0" max="200" value="<?=$percentual?>" name="percentual" id="reajuste_slider">

            <input type="submit" value="Calcular" id="bntCalcular">
        </form>
    </main>

    <section>
        <h2>Resultado do Reajuste</h2>
        <p>O produto que custava <?=numfmt_format_currency($padrao, $preco, "BRL");?> com <strong><?=$percentual . "%"?> de aumento</strong> vai passar a custar <strong><?=numfmt_format_currency($padrao, $preco_reajuste, "BRL");?></strong> a partir de agora.</p>
    </section>

    <script src="script.js"></script>
</body>
</html>