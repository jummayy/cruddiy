<?php
require_once('config.php');
require_once('helpers.php');

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Checking for upload fields
    $upload_results = array();
    if (!empty($_FILES)) {
        foreach ($_FILES as $key => $value) {
            // Check if the file was actually uploaded
            if ($value['error'] != UPLOAD_ERR_NO_FILE) {
                // echo "Field " . $key . " is a file upload.\n";
                $this_upload = handleFileUpload($_FILES[$key]);
                $upload_results[] = $this_upload;
                // Put the filename in the POST data to save it in DB
                if (!in_array(true, array_column($this_upload, 'error')) && !array_key_exists('error', $this_upload)) {
                    $_POST[$key] = $this_upload['success'];
                }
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
		


        $stmt = $link->prepare("INSERT INTO `usuarios_leitores` (`codigo_usuario`, `nome_completo`, `cpf`, `data_nascimento`, `endereco`, `telefone`, `email`, `data_cadastro`, `status_usuario`, `observacoes`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        try {
            $stmt->execute([ $codigo_usuario, $nome_completo, $cpf, $data_nascimento, $endereco, $telefone, $email, $data_cadastro, $status_usuario, $observacoes ]);
        } catch (Exception $e) {
            error_log($e->getMessage());
            $error = $e->getMessage();
        }

        if (!isset($error)){
            $new_id = mysqli_insert_id($link);
            if ($new_id != 0) {
                header("location: usuarios_leitores-read.php?id_usuario=$new_id");
            } else {
                header("location: usuarios_leitores-index.php");
            }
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php translate('Add New Record') ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <!-- Flatpickr CSS para Date/DateTime Picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<?php require_once('navbar.php'); ?>
<body>
    <section class="pt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 mx-auto">
                    <div class="page-header">
                        <h2><?php translate('Add New Record') ?></h2>
                    </div>
                    <?php print_error_if_exists(@$upload_errors); ?>
                    <?php print_error_if_exists(@$error); ?>
                    <p><?php translate('add_new_record_instructions') ?></p>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">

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

                        <input type="submit" class="btn btn-primary" value="<?php translate('Create') ?>">
                        <a href="usuarios_leitores-index.php" class="btn btn-secondary"><?php translate('Cancel') ?></a>
                    </form>
                    <p><small><?php translate('required_fiels_instructions') ?></small></p>
                </div>
            </div>
        </div>
    </section>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
    <!-- Flatpickr JS para Date/DateTime Picker -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/pt.js"></script>
    
    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            
            // Inicializar Date Picker para campos de data
            flatpickr(".date-picker", {
                dateFormat: "Y-m-d",
                locale: "pt",
                allowInput: true
            });
            
            // Inicializar DateTime Picker para campos de data e hora
            flatpickr(".datetime-picker", {
                enableTime: true,
                dateFormat: "Y-m-d H:i:S",
                time_24hr: true,
                locale: "pt",
                allowInput: true
            });
            
            // Inicializar Time Picker para campos de hora
            flatpickr(".time-picker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i:S",
                time_24hr: true,
                locale: "pt",
                allowInput: true
            });
        });
    </script>
</body>
</html>