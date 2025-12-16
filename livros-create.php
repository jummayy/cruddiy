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

        $editora_id = $_POST["editora_id"] == "" ? null : trim($_POST["editora_id"]);
		$categoria_id = $_POST["categoria_id"] == "" ? null : trim($_POST["categoria_id"]);
		$codigo_livro = $_POST["codigo_livro"] == "" ? null : trim($_POST["codigo_livro"]);
		$titulo = trim($_POST["titulo"]);
		$isbn = $_POST["isbn"] == "" ? null : trim($_POST["isbn"]);
		$ano_publicacao = $_POST["ano_publicacao"] == "" ? null : trim($_POST["ano_publicacao"]);
		$exemplares_disponiveis = $_POST["exemplares_disponiveis"] == "" ? null : trim($_POST["exemplares_disponiveis"]);
		$localizacao_estante = $_POST["localizacao_estante"] == "" ? null : trim($_POST["localizacao_estante"]);
		$num_paginas = $_POST["num_paginas"] == "" ? null : trim($_POST["num_paginas"]);
		


        $stmt = $link->prepare("INSERT INTO `livros` (`editora_id`, `categoria_id`, `codigo_livro`, `titulo`, `isbn`, `ano_publicacao`, `exemplares_disponiveis`, `localizacao_estante`, `num_paginas`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        try {
            $stmt->execute([ $editora_id, $categoria_id, $codigo_livro, $titulo, $isbn, $ano_publicacao, $exemplares_disponiveis, $localizacao_estante, $num_paginas ]);
        } catch (Exception $e) {
            error_log($e->getMessage());
            $error = $e->getMessage();
        }

        if (!isset($error)){
            $new_id = mysqli_insert_id($link);
            if ($new_id != 0) {
                header("location: livros-read.php?id_livro=$new_id");
            } else {
                header("location: livros-index.php");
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

                        <input type="submit" class="btn btn-primary" value="<?php translate('Create') ?>">
                        <a href="livros-index.php" class="btn btn-secondary"><?php translate('Cancel') ?></a>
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