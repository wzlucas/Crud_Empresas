<?php

require_once(__DIR__ . "/../../controller/TipoTurismoController.php");
require_once(__DIR__ . "/../../controller/CidadeController.php");

$tipoCont = new TipoTurismoController();
$tipos = $tipoCont->listar();

$cidadeCont = new CidadeController();
$cidades = $cidadeCont->listar();

include_once(__DIR__ . "/../include/header.php");
?>

<h3 class="mb-0"><?= $empresa && $empresa->getId() > 0 ? 'Alterar' : 'Inserir' ?> empresa de turismo</h3>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">
            
            <div class="card card-contrast card-glow p-4">
               
                    

                <div class="card-body">
                    <form method="POST" action="">
                        
                        <div class="mb-3">
                            <label for="txtNome" class="form-label">Nome:</label>
                            <input type="text" id="txtNome" name="nome"
                                placeholder="Informe o nome da empresa" class="form-control"
                                value="<?= $empresa ? $empresa->getNome() : '' ?>">
                        </div>

                        <div class="mb-3">
                            <label for="txtDescricao" class="form-label">Descrição:</label>
                            <textarea id="txtDescricao" name="descricao"
                                placeholder="Descreva a empresa" class="form-control"><?= $empresa ? $empresa->getDescricao() : '' ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="txtTelefone" class="form-label">Telefone:</label>
                            <input type="text" id="txtTelefone" name="telefone"
                                placeholder="Informe o telefone" class="form-control"
                                value="<?= $empresa ? $empresa->getTelefone() : '' ?>">
                        </div>

                        <div class="mb-3">
                            <label for="txtEmail" class="form-label">Email:</label>
                            <input type="email" id="txtEmail" name="email"
                                placeholder="Informe o email" class="form-control"
                                value="<?= $empresa ? $empresa->getEmail() : '' ?>">
                        </div>

                        <div class="mb-3">
                            <label for="selTipo" class="form-label">Tipo de Turismo:</label>
                            <select name="tipo" id="selTipo" class="form-select">
                                <option value="">----Selecione----</option>
                                <?php foreach($tipos as $t): ?>
                                    <option value="<?= $t->getId() ?>"
                                        <?= $empresa && $empresa->getTipo() && $empresa->getTipo()->getId() == $t->getId() ? "selected" : "" ?>>
                                        <?= $t ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="selCidade" class="form-label">Cidade:</label>
                            <select name="cidade" id="selCidade" class="form-select">
                                <option value="">----Selecione----</option>
                                <?php foreach($cidades as $c): ?>
                                    <option value="<?= $c->getId() ?>"
                                        <?= $empresa && $empresa->getCidade() && $empresa->getCidade()->getId() == $c->getId() ? "selected" : "" ?>>
                                        <?= $c ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <input type="hidden" name="id"
                            value="<?= $empresa ? $empresa->getId() : 0 ?>">

                        <div class="d-flex justify-content-between mt-4">
                            <button type="submit" class="btn btn-success">
                                <?= $empresa && $empresa->getId() > 0 ? "Atualizar" : "Gravar" ?>
                            </button>
                            <a href="listar.php" class="btn btn-outline-primary">Voltar</a>
                        </div>

                        <?php if(!empty($msgErro)): ?>
                            <div class="alert alert-danger mt-3">
                                <?= $msgErro ?>
                            </div>
                        <?php endif; ?>
                        
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
include_once(__DIR__ . "/../include/footer.php");
?>
