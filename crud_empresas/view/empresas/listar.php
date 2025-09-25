<?php
require_once(__DIR__ . "/../../controller/EmpresaController.php");

// Chamar o controller para obter a lista de empresas
$empresaCont = new EmpresaController();
$lista = $empresaCont->listar();

include_once(__DIR__ . "/../include/header.php");
?>

<h3>Listagem de Empresas de Turismo</h3>

<div>

    <div class="card-body">
            <a href="inserir.php" class="btn btn-success mb-3">
        <i class="bi bi-plus-circle"></i> Inserir Empresa
        </a>

    </div>

    <div class="container mt-4">
        <div class="card card-contrast">

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <!-- Cabeçalho -->
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Telefone</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Cidade</th>
                        <th></th>
                        <th></th>
                    </tr>

                    <!-- Dados -->
                    <?php foreach($lista as $empresa): ?>
                        <tr>
                            <td><?= $empresa->getId() ?></td>
                            <td><?= $empresa->getNome() ?></td>
                            <td><?= $empresa->getDescricao() ?></td>
                            <td><?= $empresa->getTelefone() ?></td>
                            <td><?= $empresa->getEmail() ?></td>
                            <td><?= $empresa->getTipo() ?></td>
                            <td><?= $empresa->getCidade() ?></td>
                            <td>
                                <a href="alterar.php?id=<?= $empresa->getId() ?>" class="btn btn-editar">
                                <img src="../../img/btn_editar2.png" alt="Editar" style="width:24px; height:24px;"></a> 

                            </td>
                            <td>
                                <a href="excluir.php?id=<?= $empresa->getId() ?>"
                                    onclick="return confirm('Confirma a exclusão?');" class="btn btn-sm btn-danger">
                                    <img src="../../img/btn_excluir2.png" alt="Excluir" style="width:24px; height:24px;">
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
</div>


<?php
include_once(__DIR__ . "/../include/footer.php");
?>
