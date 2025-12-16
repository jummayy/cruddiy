<?php
require_once('config.php');
require_once('helpers.php');
require_once('config-tables-columns.php');

// Check existence of id parameter before processing further
$_GET["autor_id"] = trim($_GET["autor_id"]);
if(isset($_GET["autor_id"]) && !empty($_GET["autor_id"])){
    // Prepare a select statement
    $sql = "SELECT `livros_autores`.* 
			, CONCAT_WS(' | ',`livro_idlivros`.`titulo`) AS `livro_idlivrosid_livro`
			, CONCAT_WS(' | ',`autor_idautores`.`nome_completo`) AS `autor_idautoresid_autor`
            FROM `livros_autores` 
			LEFT JOIN `livros` AS `livro_idlivros` ON `livro_idlivros`.`id_livro` = `livros_autores`.`livro_id`
			LEFT JOIN `autores` AS `autor_idautores` ON `autor_idautores`.`id_autor` = `livros_autores`.`autor_id`
            WHERE `livros_autores`.`autor_id` = ?
            GROUP BY `livros_autores`.`autor_id`;";

    if($stmt = mysqli_prepare($link, $sql)){
        // Set parameters
        $param_id = trim($_GET["autor_id"]);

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
									// print_r($tables_and_columns_names['livros_autores']["columns"]['livro_id']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['livros_autores']["columns"]['livro_id']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['livros_autores']["columns"]['livro_id']['is_file'];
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
									// print_r($tables_and_columns_names['livros_autores']["columns"]['autor_id']);
									// echo '</pre>';
									$has_link_file = isset($tables_and_columns_names['livros_autores']["columns"]['autor_id']['is_file']) ? true : false;
									if ($has_link_file){
									    $is_file = $tables_and_columns_names['livros_autores']["columns"]['autor_id']['is_file'];
									    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['autor_id']) .'" target="_blank" class="uploaded_file" id="link_autor_id">' : '';
									    $end_link_file = $is_file ? "</a>" : "";
									}
									?>
									<div class="form-group">
									    <h4>Autor*</h4>
									    <?php if ($has_link_file): ?>
									        <p class="form-control-static"><?php echo $link_file ?><?php echo get_fk_url($row["autor_id"], "autores", "id_autor", $row["autor_idautoresid_autor"], 1, false); ?><?php echo $end_link_file ?></p>
									    <?php endif ?>
									</div>
                    <hr>
                    <p>
                        <a href="livros_autores-update.php?autor_id=<?php echo $_GET["autor_id"];?>" class="btn btn-warning"><?php translate('Update Record') ?></a>
                        <a href="livros_autores-delete.php?autor_id=<?php echo $_GET["autor_id"];?>" class="btn btn-danger"><?php translate('Delete Record') ?></a>
                        <a href="livros_autores-create.php" class="btn btn-success"><?php translate('Add New Record') ?></a>
                        <a href="livros_autores-index.php" class="btn btn-primary"><?php translate('Back to List') ?></a>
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