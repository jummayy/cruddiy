<?php
require_once('config.php');
require_once('helpers.php');
require_once('config-tables-columns.php');

// Check existence of id parameter before processing further
$_GET["id_usuario"] = trim($_GET["id_usuario"]);
if(isset($_GET["id_usuario"]) && !empty($_GET["id_usuario"])){
    // Prepare a select statement
    $sql = "SELECT `usuarios_leitores`.* 
            FROM `usuarios_leitores` 
            WHERE `usuarios_leitores`.`id_usuario` = ?
            GROUP BY `usuarios_leitores`.`id_usuario`;";

    if($stmt = mysqli_prepare($link, $sql)){
        // Set parameters
        $param_id = trim($_GET["id_usuario"]);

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
            } else{
                // URL doesn't contain valid id parameter. Redirect to error page
                header("location: error.php");
                exit();
            }

        } else{
            echo translate('stmt_error') . "<br>".$stmt->error;
        }
    }

    // Close statement
    mysqli_stmt_close($stmt);

} else{
    // URL doesn't contain id parameter. Redirect to error page
    header("location: error.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php translate('View Record') ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
</head>
<?php require_once('navbar.php'); ?>
<body>
    <section class="pt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="page-header">
                        <h1><?php translate('View Record') ?></h1>
                    </div>

                    									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['codigo_usuario']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['codigo_usuario']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['codigo_usuario']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['codigo_usuario']) .'" target="_blank" class="uploaded_file" id="link_codigo_usuario">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Código</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["codigo_usuario"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['nome_completo']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['nome_completo']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['nome_completo']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['nome_completo']) .'" target="_blank" class="uploaded_file" id="link_nome_completo">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Nome Completo*</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["nome_completo"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['cpf']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['cpf']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['cpf']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['cpf']) .'" target="_blank" class="uploaded_file" id="link_cpf">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>CPF*</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["cpf"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['data_nascimento']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['data_nascimento']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['data_nascimento']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['data_nascimento']) .'" target="_blank" class="uploaded_file" id="link_data_nascimento">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Data de Nascimento*</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo convert_date($row["data_nascimento"]); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['endereco']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['endereco']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['endereco']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['endereco']) .'" target="_blank" class="uploaded_file" id="link_endereco">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Endereço</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["endereco"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['telefone']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['telefone']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['telefone']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['telefone']) .'" target="_blank" class="uploaded_file" id="link_telefone">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Telefone</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["telefone"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['email']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['email']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['email']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['email']) .'" target="_blank" class="uploaded_file" id="link_email">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>E-mail</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["email"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['data_cadastro']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['data_cadastro']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['data_cadastro']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['data_cadastro']) .'" target="_blank" class="uploaded_file" id="link_data_cadastro">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Data de Cadastro*</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["data_cadastro"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['status_usuario']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['status_usuario']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['status_usuario']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['status_usuario']) .'" target="_blank" class="uploaded_file" id="link_status_usuario">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Status</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["status_usuario"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['observacoes']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['observacoes']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['observacoes']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['observacoes']) .'" target="_blank" class="uploaded_file" id="link_observacoes">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Observações</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo nl2br(htmlspecialchars($row["observacoes"] ?? "")); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>
                    <hr>
                    <p>
                        <a href="usuarios_leitores-update.php?id_usuario=<?php echo $_GET["id_usuario"];?>" class="btn btn-warning"><?php translate('Update Record') ?></a>
                        <a href="usuarios_leitores-delete.php?id_usuario=<?php echo $_GET["id_usuario"];?>" class="btn btn-danger"><?php translate('Delete Record') ?></a>
                        <a href="usuarios_leitores-create.php" class="btn btn-success"><?php translate('Add New Record') ?></a>
                        <a href="usuarios_leitores-index.php" class="btn btn-primary"><?php translate('Back to List') ?></a>
                    </p>
                    <?php
                    $html = "";
                    $id = is_numeric($row["id_usuario"]) ? $row["id_usuario"] : "'".$row["id_usuario"]."'";
                    $sql = "SELECT COUNT(*) AS count FROM `emprestimos` WHERE `usuario_id` = ". $id . ";";
                    $number_of_refs = mysqli_fetch_assoc(mysqli_query($link, $sql))["count"];
                    if ($number_of_refs > 0)
                    {
                        $html .= '<p><a href="emprestimos-index.php?usuario_id='. $row["id_usuario"].'" class="btn btn-info">' . translate("references_view_btn", false, $number_of_refs, "emprestimos", "usuario_id", $row["id_usuario"]) .'</a></p></p>';
                    }if ($html != "") {echo "<h3>" . translate("references_tables", false, "usuarios_leitores") . "</h3>" . $html;}

                    // Close connection
                    mysqli_close($link);
                    ?>
                </div>
            </div>
        </div>
    </section>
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