<?php

require_once(__DIR__ . "/../../controller/EmpresaController.php");

// 1 - Receber o ID da empresa (GET)
$id = 0;
if(isset($_GET['id']))
   $id = $_GET['id'];

// 2 - Chamar o controller para excluir
$empresaCont = new EmpresaController();
$empresa = $empresaCont->buscarPorId($id);
if($empresa) {
   $erros = $empresaCont->excluirPorId($empresa->getId());

   // 3 - Verifica se deu erro
   if($erros) { 
      // 3.1 - SIM: exibe o erro na própria página
      $msgErros = implode("<br>", $erros);
      echo $msgErros;
   } else { 
      // 3.2 - NÃO (sucesso): redireciona para o LISTAR
      header("location: listar.php");
      exit;
   }

} else {
   echo "Empresa não encontrada!<br>";
   echo "<a href='listar.php'>Voltar</a>";
}
