<?php
require_once('config.php');
require_once('helpers.php');
require_once('config-tables-columns.php');

// Check existence of id parameter before processing further
$_GET["id_emprestimo"] = trim($_GET["id_emprestimo"]);
if(isset($_GET["id_emprestimo"]) && !empty($_GET["id_emprestimo"])){
    // Prepare a select statement
    $sql = "SELECT `emprestimos`.* 
			, CONCAT_WS(' | ',`usuario_idusuarios_leitores`.`nome_completo`) AS `usuario_idusuarios_leitoresid_usuario`
			, CONCAT_WS(' | ',`livro_idlivros`.`titulo`) AS `livro_idlivrosid_livro`
            FROM `emprestimos` 
			LEFT JOIN `usuarios_leitores` AS `usuario_idusuarios_leitores` ON `usuario_idusuarios_leitores`.`id_usuario` = `emprestimos`.`usuario_id`
			LEFT JOIN `livros` AS `livro_idlivros` ON `livro_idlivros`.`id_livro` = `emprestimos`.`livro_id`
            WHERE `emprestimos`.`id_emprestimo` = ?
            GROUP BY `emprestimos`.`id_emprestimo`;";

    if($stmt = mysqli_prepare($link, $sql)){
        // Set parameters
        $param_id = trim($_GET["id_emprestimo"]);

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
									// print_r($tables_and_columns_names['emprestimos']["columns"]['codigo_emprestimo']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['codigo_emprestimo']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['emprestimos']["columns"]['codigo_emprestimo']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['codigo_emprestimo']) .'" target="_blank" class="uploaded_file" id="link_codigo_emprestimo">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Código</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["codigo_emprestimo"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['emprestimos']["columns"]['usuario_id']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['usuario_id']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['emprestimos']["columns"]['usuario_id']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['usuario_id']) .'" target="_blank" class="uploaded_file" id="link_usuario_id">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Usuário*</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo get_fk_url($row["usuario_id"], "usuarios_leitores", "id_usuario", $row["usuario_idusuarios_leitoresid_usuario"], 1, false); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['emprestimos']["columns"]['livro_id']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['livro_id']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['emprestimos']["columns"]['livro_id']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['livro_id']) .'" target="_blank" class="uploaded_file" id="link_livro_id">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Livro*</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo get_fk_url($row["livro_id"], "livros", "id_livro", $row["livro_idlivrosid_livro"], 1, false); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['emprestimos']["columns"]['data_emprestimo']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['data_emprestimo']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['emprestimos']["columns"]['data_emprestimo']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['data_emprestimo']) .'" target="_blank" class="uploaded_file" id="link_data_emprestimo">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Data do Empréstimo*</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo convert_date($row["data_emprestimo"]); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['emprestimos']["columns"]['data_prevista_devolucao']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['data_prevista_devolucao']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['emprestimos']["columns"]['data_prevista_devolucao']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['data_prevista_devolucao']) .'" target="_blank" class="uploaded_file" id="link_data_prevista_devolucao">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Data prevista para Devolução*</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo convert_date($row["data_prevista_devolucao"]); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['emprestimos']["columns"]['data_devolucao']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['data_devolucao']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['emprestimos']["columns"]['data_devolucao']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['data_devolucao']) .'" target="_blank" class="uploaded_file" id="link_data_devolucao">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Data da Devolução</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo convert_date($row["data_devolucao"]); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['emprestimos']["columns"]['status_emprestimo']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['status_emprestimo']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['emprestimos']["columns"]['status_emprestimo']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['status_emprestimo']) .'" target="_blank" class="uploaded_file" id="link_status_emprestimo">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Status</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["status_emprestimo"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['emprestimos']["columns"]['observacoes']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['observacoes']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['emprestimos']["columns"]['observacoes']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['observacoes']) .'" target="_blank" class="uploaded_file" id="link_observacoes">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Observações</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo nl2br(htmlspecialchars($row["observacoes"] ?? "")); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>									<?php
									// Check if the column is file upload
									// echo '<pre>';
									// print_r($tables_and_columns_names['emprestimos']["columns"]['multa_calculada']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['multa_calculada']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['emprestimos']["columns"]['multa_calculada']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['multa_calculada']) .'" target="_blank" class="uploaded_file" id="link_multa_calculada">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Multa</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo htmlspecialchars($row["multa_calculada"] ?? ""); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>
                    <hr>
                    <p>
                        <a href="emprestimos-update.php?id_emprestimo=<?php echo $_GET["id_emprestimo"];?>" class="btn btn-warning"><?php translate('Update Record') ?></a>
                        <a href="emprestimos-delete.php?id_emprestimo=<?php echo $_GET["id_emprestimo"];?>" class="btn btn-danger"><?php translate('Delete Record') ?></a>
                        <a href="emprestimos-create.php" class="btn btn-success"><?php translate('Add New Record') ?></a>
                        <a href="emprestimos-index.php" class="btn btn-primary"><?php translate('Back to List') ?></a>
                    </p>
                    <?php
                    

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