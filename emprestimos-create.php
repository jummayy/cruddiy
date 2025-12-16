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

        $codigo_emprestimo = $_POST["codigo_emprestimo"] == "" ? null : trim($_POST["codigo_emprestimo"]);
		$usuario_id = trim($_POST["usuario_id"]);
		$livro_id = trim($_POST["livro_id"]);
		$data_emprestimo = trim($_POST["data_emprestimo"]);
		$data_prevista_devolucao = trim($_POST["data_prevista_devolucao"]);
		$data_devolucao = $_POST["data_devolucao"] == "" ? null : trim($_POST["data_devolucao"]);
		$status_emprestimo = $_POST["status_emprestimo"] == "" ? null : trim($_POST["status_emprestimo"]);
		$observacoes = $_POST["observacoes"] == "" ? null : trim($_POST["observacoes"]);
		$multa_calculada = $_POST["multa_calculada"] == "" ? null : trim($_POST["multa_calculada"]);
		


        $stmt = $link->prepare("INSERT INTO `emprestimos` (`codigo_emprestimo`, `usuario_id`, `livro_id`, `data_emprestimo`, `data_prevista_devolucao`, `data_devolucao`, `status_emprestimo`, `observacoes`, `multa_calculada`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        try {
            $stmt->execute([ $codigo_emprestimo, $usuario_id, $livro_id, $data_emprestimo, $data_prevista_devolucao, $data_devolucao, $status_emprestimo, $observacoes, $multa_calculada ]);
        } catch (Exception $e) {
            error_log($e->getMessage());
            $error = $e->getMessage();
        }

        if (!isset($error)){
            $new_id = mysqli_insert_id($link);
            if ($new_id != 0) {
                header("location: emprestimos-read.php?id_emprestimo=$new_id");
            } else {
                header("location: emprestimos-index.php");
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

                        <input type="submit" class="btn btn-primary" value="<?php translate('Create') ?>">
                        <a href="emprestimos-index.php" class="btn btn-secondary"><?php translate('Cancel') ?></a>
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