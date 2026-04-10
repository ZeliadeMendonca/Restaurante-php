 <?php
require 'menu.php';
require 'config.php';
?>
 
<!DOCTYPE html>
<html lang="pt-br">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Restaurante</title>
 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
 
<body>
 
    <div class="container mt-3">
 
        <!-- BOTÃO CADASTRAR -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalCadastrar">
            Adicionar Cardápio
        </button>
 
        <!-- MODAL CADASTRAR -->
        <div class="modal fade" id="ModalCadastrar" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
 
                    <div class="modal-header">
                        <h5 class="modal-title">Cadastro de Cardápio</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
 
                    <form action="opcardapio.php?acao=cadastrar" method="post" enctype="multipart/form-data">
 
                        <div class="modal-body">
                            <input type="text" class="form-control mb-2" name="txt_cardapio"
                                placeholder="Nome do cardápio" required>
                            <input type="file" class="form-control" name="file_foto" required>
                        </div>
 
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Cadastrar</button>
                        </div>
 
                    </form>
 
                </div>
            </div>
        </div>
 
        <!-- TABELA -->
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cardápio</th>
                    <th>Foto</th>
                    <th>Ação</th>
                </tr>
            </thead>
 
            <tbody>
 
                <?php
                $lista = $db->query("SELECT * FROM cardapio");
 
                while ($linha = $lista->fetch(PDO::FETCH_ASSOC)) {
                    ?>
 
                    <tr>
                        <th><?= $linha['idcardapio']; ?></th>
                        <td><?= $linha['cardapio']; ?></td>
 
                        <td>
                            <img src="img/<?= $linha['foto']; ?>" width="100">
                        </td>
 
                        <td>
 
                            <!-- EDITAR -->
                            <button class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#ModalEditar<?= $linha['idcardapio']; ?>">
                                Editar
                            </button>
 
                            <!-- EXCLUIR -->
                            <button class="btn btn-danger" data-bs-toggle="modal"
                                data-bs-target="#ModalExcluir<?= $linha['idcardapio']; ?>">
                                Excluir
                            </button>
 
                        </td>
                    </tr>
 
                    <!-- ================= MODAL EXCLUIR ================= -->
                    <div class="modal fade" id="ModalExcluir<?= $linha['idcardapio']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
 
                                <div class="modal-header">
                                    <h5 class="modal-title">Deseja excluir?</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
 
                                <div class="modal-body">
                                    <?= $linha['cardapio']; ?>
                                </div>
 
                                <div class="modal-footer">
 
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
 
                                    <a href="opcardapio.php?acao=excluir&id=<?= $linha['idcardapio']; ?>"
                                        class="btn btn-danger">
                                        Sim, excluir
                                    </a>
 
                                </div>
 
                            </div>
                        </div>
                    </div>
 
                    <!-- ================= MODAL EDITAR ================= -->
                    <div class="modal fade" id="ModalEditar<?= $linha['idcardapio']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
 
                                <div class="modal-header">
                                    <h5 class="modal-title">Editar Cardápio</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
 
                                <form action="opcardapio.php?acao=editar&id=<?= $linha['idcardapio']; ?>" method="post"
                                    enctype="multipart/form-data">
 
                                    <div class="modal-body">
 
                                        <input type="text" class="form-control mb-2" name="txt_cardapio"
                                            value="<?= $linha['cardapio']; ?>" required>
 
                                        <input type="file" class="form-control" name="file_foto">
 
                                        <small></small>
 
                                    </div>
 
                                    <div class="modal-footer">
                                        <button class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#ModalEditar<?= $linha['idcardapio']; ?>">
                                            Editar
                                        </button>
                                    </div>
 
                                </form>
 
                            </div>
                        </div>
                    </div>
 
                <?php } ?>
 
            </tbody>
        </table>
 
    </div>
 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
 
</html>
 