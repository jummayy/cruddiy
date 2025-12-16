<?php
require_once('config.php');
require_once('helpers.php');
require_once('config-tables-columns.php');

// Processing form data when form is submitted
if(isset($_POST["id_emprestimo"]) && !empty($_POST["id_emprestimo"])){
    // Get hidden input value
    $id_emprestimo = $_POST["id_emprestimo"];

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

        $codigo_emprestimo = $_POST["codigo_emprestimo"] == "" ? null : trim($_POST["codigo_emprestimo"]);
		$usuario_id = trim($_POST["usuario_id"]);
		$livro_id = trim($_POST["livro_id"]);
		$data_emprestimo = trim($_POST["data_emprestimo"]);
		$data_prevista_devolucao = trim($_POST["data_prevista_devolucao"]);
		$data_devolucao = $_POST["data_devolucao"] == "" ? null : trim($_POST["data_devolucao"]);
		$status_emprestimo = $_POST["status_emprestimo"] == "" ? null : trim($_POST["status_emprestimo"]);
		$observacoes = $_POST["observacoes"] == "" ? null : trim($_POST["observacoes"]);
		$multa_calculada = $_POST["multa_calculada"] == "" ? null : trim($_POST["multa_calculada"]);
		

        // Prepare an update statement

        $stmt = $link->prepare("UPDATE `emprestimos` SET `codigo_emprestimo`=?,`usuario_id`=?,`livro_id`=?,`data_emprestimo`=?,`data_prevista_devolucao`=?,`data_devolucao`=?,`status_emprestimo`=?,`observacoes`=?,`multa_calculada`=? WHERE `id_emprestimo`=?");

        try {
            $stmt->execute([ $codigo_emprestimo, $usuario_id, $livro_id, $data_emprestimo, $data_prevista_devolucao, $data_devolucao, $status_emprestimo, $observacoes, $multa_calculada, $id_emprestimo  ]);
        } catch (Exception $e) {
            error_log($e->getMessage());
            $error = $e->getMessage();
        }

        if (!isset($error)){
            header("location: emprestimos-read.php?id_emprestimo=$id_emprestimo");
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
$_GET["id_emprestimo"] = trim($_GET["id_emprestimo"]);
if(isset($_GET["id_emprestimo"]) && !empty($_GET["id_emprestimo"])){
    // Get URL parameter
    $id_emprestimo =  trim($_GET["id_emprestimo"]);

    // Prepare a select statement
    $sql = "SELECT * FROM `emprestimos` WHERE `id_emprestimo` = ?";
    if($stmt = mysqli_prepare($link, $sql)){
        // Set parameters
        $param_id = $id_emprestimo;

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

                $codigo_emprestimo = htmlspecialchars($row["codigo_emprestimo"] ?? "");
					$usuario_id = htmlspecialchars($row["usuario_id"] ?? "");
					$livro_id = htmlspecialchars($row["livro_id"] ?? "");
					$data_emprestimo = htmlspecialchars($row["data_emprestimo"] ?? "");
					$data_prevista_devolucao = htmlspecialchars($row["data_prevista_devolucao"] ?? "");
					$data_devolucao = htmlspecialchars($row["data_devolucao"] ?? "");
					$status_emprestimo = htmlspecialchars($row["status_emprestimo"] ?? "");
					$observacoes = htmlspecialchars($row["observacoes"] ?? "");
					$multa_calculada = htmlspecialchars($row["multa_calculada"] ?? "");
					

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
                                            <label for="codigo_emprestimo">Código</label>
                                            <input type="number" name="codigo_emprestimo" id="codigo_emprestimo" class="form-control" value="<?php echo @$codigo_emprestimo; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="usuario_id">Usuário*</label>
                                            <select class="form-control" id="usuario_id" name="usuario_id"> <?php
                                    $sql = "SELECT `nome_completo`, `id_usuario` FROM `usuarios_leitores` ORDER BY `nome_completo`";
                                    $result = mysqli_query($link, $sql);
                                    while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                        $duprow = $row;
                                        unset($duprow["id_usuario"]);
                                        $value = implode(" | ", $duprow);
                                        $usuario_id = isset($usuario_id) ? $usuario_id : null;
                                        if ($row["id_usuario"] == $usuario_id){
                                            echo '<option value="' . $row["id_usuario"] . '"selected="selected">' . $value . '</option>';
                                        } else {
                                            echo '<option value="' . $row["id_usuario"] . '">' . $value . '</option>';
                                        }
                                    }
                                    ?>
                                    </select>
                                        </div>
						<div class="form-group">
                                            <label for="livro_id">Livro*</label>
                                            <select class="form-control" id="livro_id" name="livro_id"> <?php
                                    $sql = "SELECT `titulo`, `id_livro` FROM `livros` ORDER BY `titulo`";
                                    $result = mysqli_query($link, $sql);
                                    while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                        $duprow = $row;
                                        unset($duprow["id_livro"]);
                                        $value = implode(" | ", $duprow);
                                        $livro_id = isset($livro_id) ? $livro_id : null;
                                        if ($row["id_livro"] == $livro_id){
                                            echo '<option value="' . $row["id_livro"] . '"selected="selected">' . $value . '</option>';
                                        } else {
                                            echo '<option value="' . $row["id_livro"] . '">' . $value . '</option>';
                                        }
                                    }
                                    ?>
                                    </select>
                                        </div>
						<div class="form-group">
                                            <label for="data_emprestimo">Data do Empréstimo*</label>
                                            <input type="text" name="data_emprestimo" id="data_emprestimo" class="form-control date-picker" placeholder="YYYY-MM-DD" value="<?php echo @$data_emprestimo; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="data_prevista_devolucao">Data prevista para Devolução*</label>
                                            <input type="text" name="data_prevista_devolucao" id="data_prevista_devolucao" class="form-control date-picker" placeholder="YYYY-MM-DD" value="<?php echo @$data_prevista_devolucao; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="data_devolucao">Data da Devolução</label>
                                            <input type="text" name="data_devolucao" id="data_devolucao" class="form-control date-picker" placeholder="YYYY-MM-DD" value="<?php echo @$data_devolucao; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="status_emprestimo">Status</label>
                                            <select name="status_emprestimo" class="form-control" id="status_emprestimo"><option value="">Null</option><?php 
							 $enum_status_emprestimo = array('Em andamento','Devolvido','Atrasado');
                                                foreach ($enum_status_emprestimo as  $val){
                                                    if ($val == $status_emprestimo){
                                                        echo '<option value="' . $val . '" selected="selected">' . $val . '</option>';
                                                    } else
                                                    echo '<option value="' . $val . '">' . $val . '</option>';
                                                }
                                                ?></select>
                                        </div>
						<div class="form-group">
                                            <label for="observacoes">Observações</label>
                                            <textarea name="observacoes" id="observacoes" class="form-control"><?php echo @$observacoes; ?></textarea>
                                        </div>
						<div class="form-group">
                                            <label for="multa_calculada">Multa</label>
                                            <input type="number" name="multa_calculada" id="multa_calculada" class="form-control" value="<?php echo @$multa_calculada; ?>" step="any">
                                        </div>

                        <input type="hidden" name="id_emprestimo" value="<?php echo $id_emprestimo; ?>"/>
                        <p>
                            <input type="submit" class="btn btn-primary" value="<?php translate('Edit') ?>">
                            <a href="javascript:history.back()" class="btn btn-secondary"><?php translate('Cancel') ?></a>
                        </p>
                        <hr>
                        <p>
                            <a href="emprestimos-read.php?id_emprestimo=<?php echo $_GET["id_emprestimo"];?>" class="btn btn-info"><?php translate('View Record') ?></a>
                            <a href="emprestimos-delete.php?id_emprestimo=<?php echo $_GET["id_emprestimo"];?>" class="btn btn-danger"><?php translate('Delete Record') ?></a>
                            <a href="emprestimos-index.php" class="btn btn-primary"><?php translate('Back to List') ?></a>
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