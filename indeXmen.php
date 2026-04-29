<?php
$boletim = [
    ["Ana Silva", 8.5, 7.0, 9.0],
    ["Carlos Maia", 5.0, 6.5, 4.5,],
    ["Beatriz Lima", 9.0, 9.5, 10.0],
    ["João Souza", 4.0, 5.0, 5.5],
    ["Mariana Vaz", 7.5, 8.0, 8.5]
];
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstra
p.min.css" rel="stylesheet"> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
<body>
  <div class="container mt-4">
    <table>
      <tr>
        <th>Nome</th>
        <th>Nota 1</th>
        <th>Nota 2</th>
        <th>Nota 3</th>
      </tr>

      <?php foreach ($boletim as $aluno): ?>
        <?php $soma = 0; //zera cada aluno
        
        for ($i = 1; $i <count(aluno); $i++){
         $soma += $aluno[$i];   
        }
        $media = $soma /3;

        if ($media >= 7.0){
            $status = "Aprovado";
            
        }
        ?>
        <tr>
          <?php foreach ($aluno as $dado): ?>
            <td><?= $dado ?></td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>

    </table>
  </div>
</body>
</html>