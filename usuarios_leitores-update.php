<?php
require_once('config.php');
require_once('helpers.php');
require_once('config-tables-columns.php');

// Processing form data when form is submitted
if(isset($_POST["id_usuario"]) && !empty($_POST["id_usuario"])){
    // Get hidden input value
    $id_usuario = $_POST["id_usuario"];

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

        $codigo_usuario = $_POST["codigo_usuario"] == "" ? null : trim($_POST["codigo_usuario"]);
		$nome_completo = trim($_POST["nome_completo"]);
		$cpf = trim($_POST["cpf"]);
		$data_nascimento = trim($_POST["data_nascimento"]);
		$endereco = $_POST["endereco"] == "" ? null : trim($_POST["endereco"]);
		$telefone = $_POST["telefone"] == "" ? null : trim($_POST["telefone"]);
		$email = $_POST["email"] == "" ? null : trim($_POST["email"]);
		$data_cadastro = trim($_POST["data_cadastro"]);
		$status_usuario = $_POST["status_usuario"] == "" ? null : trim($_POST["status_usuario"]);
		$observacoes = $_POST["observacoes"] == "" ? null : trim($_POST["observacoes"]);
		

        // Prepare an update statement

        $stmt = $link->prepare("UPDATE `usuarios_leitores` SET `codigo_usuario`=?,`nome_completo`=?,`cpf`=?,`data_nascimento`=?,`endereco`=?,`telefone`=?,`email`=?,`data_cadastro`=?,`status_usuario`=?,`observacoes`=? WHERE `id_usuario`=?");

        try {
            $stmt->execute([ $codigo_usuario, $nome_completo, $cpf, $data_nascimento, $endereco, $telefone, $email, $data_cadastro, $status_usuario, $observacoes, $id_usuario  ]);
        } catch (Exception $e) {
            error_log($e->getMessage());
            $error = $e->getMessage();
        }

        if (!isset($error)){
            header("location: usuarios_leitores-read.php?id_usuario=$id_usuario");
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
$_GET["id_usuario"] = trim($_GET["id_usuario"]);
if(isset($_GET["id_usuario"]) && !empty($_GET["id_usuario"])){
    // Get URL parameter
    $id_usuario =  trim($_GET["id_usuario"]);

    // Prepare a select statement
    $sql = "SELECT * FROM `usuarios_leitores` WHERE `id_usuario` = ?";
    if($stmt = mysqli_prepare($link, $sql)){
        // Set parameters
        $param_id = $id_usuario;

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

                $codigo_usuario = htmlspecialchars($row["codigo_usuario"] ?? "");
					$nome_completo = htmlspecialchars($row["nome_completo"] ?? "");
					$cpf = htmlspecialchars($row["cpf"] ?? "");
					$data_nascimento = htmlspecialchars($row["data_nascimento"] ?? "");
					$endereco = htmlspecialchars($row["endereco"] ?? "");
					$telefone = htmlspecialchars($row["telefone"] ?? "");
					$email = htmlspecialchars($row["email"] ?? "");
					$data_cadastro = htmlspecialchars($row["data_cadastro"] ?? "");
					$status_usuario = htmlspecialchars($row["status_usuario"] ?? "");
					$observacoes = htmlspecialchars($row["observacoes"] ?? "");
					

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
                                            <label for="codigo_usuario">Código</label>
                                            <input type="number" name="codigo_usuario" id="codigo_usuario" class="form-control" value="<?php echo @$codigo_usuario; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="nome_completo">Nome Completo*</label>
                                            <input type="text" name="nome_completo" id="nome_completo" maxlength="100" class="form-control" value="<?php echo @$nome_completo; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="cpf">CPF*</label>
                                            <input type="text" name="cpf" id="cpf" class="form-control" value="<?php echo @$cpf; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="data_nascimento">Data de Nascimento*</label>
                                            <input type="text" name="data_nascimento" id="data_nascimento" class="form-control date-picker" placeholder="YYYY-MM-DD" value="<?php echo @$data_nascimento; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="endereco">Endereço</label>
                                            <input type="text" name="endereco" id="endereco" maxlength="255" class="form-control" value="<?php echo @$endereco; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="telefone">Telefone</label>
                                            <input type="text" name="telefone" id="telefone" maxlength="15" class="form-control" value="<?php echo @$telefone; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="email">E-mail</label>
                                            <input type="text" name="email" id="email" maxlength="100" class="form-control" value="<?php echo @$email; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="data_cadastro">Data de Cadastro*</label>
                                            <input type="text" name="data_cadastro" id="data_cadastro" class="form-control" value="<?php echo @$data_cadastro; ?>">
                                        </div>
						<div class="form-group">
                                            <label for="status_usuario">Status</label>
                                            <select name="status_usuario" class="form-control" id="status_usuario"><option value="">Null</option><?php 
							 $enum_status_usuario = array('Ativo','Inativo','Bloqueado');
                                                foreach ($enum_status_usuario as  $val){
                                                    if ($val == $status_usuario){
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

                        <input type="hidden" name="id_usuario" value="<?php echo $id_usuario; ?>"/>
                        <p>
                            <input type="submit" class="btn btn-primary" value="<?php translate('Edit') ?>">
                            <a href="javascript:history.back()" class="btn btn-secondary"><?php translate('Cancel') ?></a>
                        </p>
                        <hr>
                        <p>
                            <a href="usuarios_leitores-read.php?id_usuario=<?php echo $_GET["id_usuario"];?>" class="btn btn-info"><?php translate('View Record') ?></a>
                            <a href="usuarios_leitores-delete.php?id_usuario=<?php echo $_GET["id_usuario"];?>" class="btn btn-danger"><?php translate('Delete Record') ?></a>
                            <a href="usuarios_leitores-index.php" class="btn btn-primary"><?php translate('Back to List') ?></a>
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