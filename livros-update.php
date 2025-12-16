<?php
require_once('config.php');
require_once('helpers.php');
require_once('config-tables-columns.php');

// Processing form data when form is submitted
if(isset($_POST["id_livro"]) && !empty($_POST["id_livro"])){
    // Get hidden input value
    $id_livro = $_POST["id_livro"];

    // Checking for upload fields
    $upload_results = array();
    $upload_errors = array();

    // Use the backup fields to look for submitted files, if any
    foreach ($_POST as $key => $value) {

        // Check for $_POST cruddiy_backup_xxx to determine $_FILES xxx
        // We don't loop through $_FILES directly to handle value backup more easily
        if (substr($key, 0, 15) === 'cruddiy_backup_') {
            $originalKey = substr($key, 15);
            // Check if a file was uploaded for this field
            if (isset($_FILES[$originalKey]) && $_FILES[$originalKey]['error'] == UPLOAD_ERR_OK) {
                // Handle the file upload
                $this_upload = handleFileUpload($_FILES[$originalKey]);
                $upload_results[] = $this_upload;

                // If the upload was successful, update $_POST
                if (!in_array(true, array_column($this_upload, 'error')) && !array_key_exists('error', $this_upload)) {
                    $_POST[$originalKey] = $this_upload['success'];

                    // And we can safely delete the previous file
                    unlink($upload_target_dir . $_POST['cruddiy_backup_' . $originalKey]);
                }
            } else {
                // No file uploaded, use the backup
                $_POST[$originalKey] = $value;
            }
        }


        // Check for cruddiy_delete_xxx and set corresponding $_POST['xxx'] to blank
        if (substr($key, 0, 15) === 'cruddiy_delete_') {
            $deleteKey = substr($key, 15);

            if (isset($_POST['cruddiy_delete_' . $deleteKey]) && $_POST['cruddiy_delete_' . $deleteKey]) {
                // Set the corresponding field to blank
                $_POST[$deleteKey] = '';

                // And we can safely delete the file
                @unlink($upload_target_dir . $_POST['cruddiy_backup_' . $deleteKey]);
            }
        }
    }

    $upload_errors = array();
    foreach ($upload_results as $result) {
        if (isset($result['error'])) {
            $upload_errors[] = $result['error'];
        }
    }

    // Check for regular fields
    if (!in_array(true, array_column($upload_results, 'error'))) {

        $editora_id = $_POST["editora_id"] == "" ? null : trim($_POST["editora_id"]);
		$categoria_id = $_POST["categoria_id"] == "" ? null : trim($_POST["categoria_id"]);
		$codigo_livro = $_POST["codigo_livro"] == "" ? null : trim($_POST["codigo_livro"]);
		$titulo = trim($_POST["titulo"]);
		$isbn = $_POST["isbn"] == "" ? null : trim($_POST["isbn"]);
		$ano_publicacao = $_POST["ano_publicacao"] == "" ? null : trim($_POST["ano_publicacao"]);
		$exemplares_disponiveis = $_POST["exemplares_disponiveis"] == "" ? null : trim($_POST["exemplares_disponiveis"]);
		$localizacao_estante = $_POST["localizacao_estante"] == "" ? null : trim($_POST["localizacao_estante"]);
		$num_paginas = $_POST["num_paginas"] == "" ? null : trim($_POST["num_paginas"]);
		

        // Prepare an update statement

        $stmt = $link->prepare("UPDATE `livros` SET `editora_id`=?,`categoria_id`=?,`codigo_livro`=?,`titulo`=?,`isbn`=?,`ano_publicacao`=?,`exemplares_disponiveis`=?,`localizacao_estante`=?,`num_paginas`=? WHERE `id_livro`=?");

        try {
            $stmt->execute([ $editora_id, $categoria_id, $codigo_livro, $titulo, $isbn, $ano_publicacao, $exemplares_disponiveis, $localizacao_estante, $num_paginas, $id_livro  ]);
        } catch (Exception $e) {
            error_log($e->getMessage());
            $error = $e->getMessage();
        }

        if (!isset($error)){
            header("location: livros-read.php?id_livro=$id_livro");
        } else {
            $uploaded_files = array();
            foreach ($upload_results as $result) {
                if (isset($result['success'])) {
                    // Delete the uploaded files if there were any error while saving postdata in DB
                    unlink($upload_target_dir . $result['success']);
                }
            }
        }

    }
}
// Check existence of id parameter before processing further
$_GET["id_livro"] = trim($_GET["id_livro"]);
if(isset($_GET["id_livro"]) && !empty($_GET["id_livro"])){
    // Get URL parameter
    $id_livro =  trim($_GET["id_livro"]);

    // Prepare a select statement
    $sql = "SELECT * FROM `livros` WHERE `id_livro` = ?";
    if($stmt = mysqli_prepare($link, $sql)){
        // Set parameters
        $param_id = $id_livro;

        // Bind variables to the prepared statement as parameters
        if (is_int($param_id)) $__vartype = "i";
        elseif (is_string($param_id)) $__vartype = "s";
        elseif (is_numeric($param_id)) $__vartype = "d";
        else $__vartype = "b"; // blob
        mysqli_stmt_bind_param($stmt, $__vartype, $param_id);

        // Attempt to execute the prepared statement
        if(mysqli_stmt_execute($stmt)){
            $result = mysqli_stmt_get_result($stmt);

            if(mysqli_num_rows($result) == 1){
                /* Fetch result row as an associative array. Since the result set
                contains only one row, we don't need to use while loop */
                $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

                // Retrieve individual field value

                $editora_id = htmlspecialchars($row["editora_id"] ?? "");
					$categoria_id = htmlspecialchars($row["categoria_id"] ?? "");
					$codigo_livro = htmlspecialchars($row["codigo_livro"] ?? "");
					$titulo = htmlspecialchars($row["titulo"] ?? "");
					$isbn = htmlspecialchars($row["isbn"] ?? "");
					$ano_publicacao = htmlspecialchars($row["ano_publicacao"] ?? "");
					$exemplares_disponiveis = htmlspecialchars($row["exemplares_disponiveis"] ?? "");
					$localizacao_estante = htmlspecialchars($row["localizacao_estante"] ?? "");
					$num_paginas = htmlspecialchars($row["num_paginas"] ?? "");
					

            } else{
                // URL doesn't contain valid id. Redirect to error page
                header("location: error.php");
                exit();
            }

        } else{
            translate('stmt_error') . "<br>".$stmt->error;
        }
    }

    // Close statement
    mysqli_stmt_close($stmt);

}  else{
    // URL doesn't contain id parameter. Redirect to error page
    header("location: error.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php translate('Update Record') ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
</head>
<?php require_once('navbar.php'); ?>
<body>
    <section class="pt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 mx-auto">
                    <div class="page-header">
                        <h2><?php translate('Update Record') ?></h2>
                    </div>
                    <?php print_error_if_exists(@$upload_errors); ?>
                    <?php print_error_if_exists(@$error); ?>
                    <p><?php translate('update_record_instructions') ?></p>
                    <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="post" enctype="multipart/form-data">

                        <div class="form-group">
                                            <label for="editora_id">Editora</label>
                                            <select class="form-control" id="editora_id" name="editora_id"><option value="">Null</option> <?php
                                    $sql = "SELECT `nome_editora`, `id_editora` FROM `editoras` ORDER BY `nome_editora`";
                                    $result = mysqli_query($link, $sql);
                                    while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                        $duprow = $row;
                                        unset($duprow["id_editora"]);
                                        $value = implode(" | ", $duprow);
                                        $editora_id = isset($editora_id) ? $editora_id : null;
                                        if ($row["id_editora"] == $editora_id){
                                            echo '<option value="' . $row["id_editora"] . '"selected="selected">' . $value . '</option>';
                                        } else {
                                            echo '<option value="' . $row["id_editora"] . '">' . $value . '</option>';
                                        }
                                    }
                                    ?>
                                    </select>
                                        </div>
						<div class="form-group">
                                            <label for="categoria_id">Categoria</label>
                                            <select class="form-control" id="categoria_id" name="categoria_id"><option value="">Null</option> <?php
                                    $sql = "SELECT `nome_categoria`, `id_categoria` FROM `categorias` ORDER BY `nome_categoria`";
                                    $result = mysqli_query($link, $sql);
                                    while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                        $duprow = $row;
                                        unset($duprow["id_categoria"]);
                                        $value = implode(" | ", $duprow);
                                        $categoria_id = isset($categoria_id) ? $categoria_id : null;
                                        if ($row["id_categoria"] == $categoria_id){
                                            echo '<option value="' . $row["id_categoria"] . '"selected="selected">' . $value . '</option>';
                                        } else {
                                            echo '<option value="' . $row["id_categoria"] . '">' . $value . '</option>';
                                        }
                                    }
                                    ?>
                                    </select>
                                        </div>
						<div class="form-group">
                                            <label for="codigo_livro">Código</label>
                                            <input type="number" name="codigo_livro" id="codigo_livro" class="form-control" value="<?php echo @$codigo_livro; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="titulo">Título*</label>
                                            <input type="text" name="titulo" id="titulo" maxlength="255" class="form-control" value="<?php echo @$titulo; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="isbn">ISBN</label>
                                            <input type="text" name="isbn" id="isbn" maxlength="17" class="form-control" value="<?php echo @$isbn; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="ano_publicacao">Ano da Publicação</label>
                                            <input type="text" name="ano_publicacao" id="ano_publicacao" class="form-control" value="<?php echo @$ano_publicacao; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="exemplares_disponiveis">Exemplares disponíveis</label>
                                            <input type="number" name="exemplares_disponiveis" id="exemplares_disponiveis" class="form-control" value="<?php echo @$exemplares_disponiveis; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="localizacao_estante">Localização na Estante</label>
                                            <input type="text" name="localizacao_estante" id="localizacao_estante" maxlength="50" class="form-control" value="<?php echo @$localizacao_estante; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="num_paginas">Número de Páginas</label>
                                            <input type="number" name="num_paginas" id="num_paginas" class="form-control" value="<?php echo @$num_paginas; ?>">
                                        </div>

                        <input type="hidden" name="id_livro" value="<?php echo $id_livro; ?>"/>
                        <p>
                            <input type="submit" class="btn btn-primary" value="<?php translate('Edit') ?>">
                            <a href="javascript:history.back()" class="btn btn-secondary"><?php translate('Cancel') ?></a>
                        </p>
                        <hr>
                        <p>
                            <a href="livros-read.php?id_livro=<?php echo $_GET["id_livro"];?>" class="btn btn-info"><?php translate('View Record') ?></a>
                            <a href="livros-delete.php?id_livro=<?php echo $_GET["id_livro"];?>" class="btn btn-danger"><?php translate('Delete Record') ?></a>
                            <a href="livros-index.php" class="btn btn-primary"><?php translate('Back to List') ?></a>
                        </p>
                        <p><?php translate('required_fiels_instructions') ?></p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
</body>
</html>