<?php
$aluno1 = trim($_GET["aluno1"]);
$aluno2 = trim($_GET["aluno2"]);
$aluno3 = trim($_GET["aluno3"]);
$mensagem="";
$mensagemP="";

if($aluno1==null||$aluno2==null||$aluno3==null)
    {
        echo "sem valores";
    }
else if (strlen($aluno1)<2||strlen($aluno2)<2||strlen($aluno3)<2) 
            {
                echo "um nome precisa de no minimo 2 caracteres";
            }
        else
            {   $alunos = [trim($_GET["aluno1"]),trim($_GET["aluno2"]),trim($_GET["aluno3"])];
                $profs = ["juquinha","israel","xavier","não tive ideia de nome"];
                
                for ($i=0; $i < count($alunos); $i++) { 
                    $mensagem .= "<li>".$alunos[$i]."</li>";
                }
                for ($i=0; $i < count($profs); $i++) {
                    $mensagemP .= "<li>".$profs[$i]."</li>";
                }

            }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lista escola</title>
</head>
<body>
    <h1>lista escola</h1>
    <h2>lista alunos</h2>
    <ul>
        <?=$mensagem?>
    </ul>
    <h2>lista professores</h2>
    <ul>
        <?=$mensagemP?>
    </ul>
</body>
</html>


