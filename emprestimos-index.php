<?php

require_once('config.php');
require_once('config-tables-columns.php');
require_once('helpers.php');

// Check if it's an export request
$isCsvExport = isset($_GET['export']) && $_GET['export'] == 'csv';


//Get current URL and parameters for correct pagination
$script   = $_SERVER['SCRIPT_NAME'];
$parameters   = $_GET ? $_SERVER['QUERY_STRING'] : "" ;
$currenturl = $domain. $script . '?' . $parameters;

//Pagination
if (isset($_GET['pageno'])) {
    $pageno = $_GET['pageno'];
} else {
    $pageno = 1;
}

//$no_of_records_per_page is set on the index page. Default is 10.
$offset = ($pageno-1) * $no_of_records_per_page;

$total_pages_sql = "SELECT COUNT(*) FROM `emprestimos`";
$result = mysqli_query($link,$total_pages_sql);
$total_rows = mysqli_fetch_array($result)[0];
$total_pages = ceil($total_rows / $no_of_records_per_page);

//Column sorting on column name
$columns = array('id_emprestimo', 'codigo_emprestimo', 'usuario_id', 'livro_id', 'data_emprestimo', 'data_prevista_devolucao', 'data_devolucao', 'status_emprestimo', 'observacoes', 'multa_calculada');
// Order by primary key on default
$order = 'id_emprestimo';
if (isset($_GET['order']) && in_array($_GET['order'], $columns)) {
    $order = $_GET['order'];
}

//Column sort order
$sortBy = array('asc', 'desc'); $sort = 'asc';
if (isset($_GET['sort']) && in_array($_GET['sort'], $sortBy)) {
        if($_GET['sort']=='asc') {
        $sort='asc';
        }
else {
    $sort='desc';
    }
}

//Generate WHERE statements for param
$where_columns = array_intersect_key($_GET, array_flip($columns));
$get_param = "";
$where_statement = " WHERE 1=1 ";
foreach ( $where_columns as $key => $val ) {
    $where_statement .= " AND `$key` = '" . mysqli_real_escape_string($link, $val) . "' ";
    $get_param .= "&$key=$val";
}

if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($link, $_GET['search']);
    if (strpos('`emprestimos`.`id_emprestimo`, `emprestimos`.`codigo_emprestimo`, `emprestimos`.`usuario_id`, `emprestimos`.`livro_id`, `emprestimos`.`data_emprestimo`, `emprestimos`.`data_prevista_devolucao`, `emprestimos`.`data_devolucao`, `emprestimos`.`status_emprestimo`, `emprestimos`.`observacoes`, `emprestimos`.`multa_calculada`, `usuario_idusuarios_leitores`.`nome_completo`, `livro_idlivros`.`titulo`', ',')) {
        $where_statement .= " AND CONCAT_WS (`emprestimos`.`id_emprestimo`, `emprestimos`.`codigo_emprestimo`, `emprestimos`.`usuario_id`, `emprestimos`.`livro_id`, `emprestimos`.`data_emprestimo`, `emprestimos`.`data_prevista_devolucao`, `emprestimos`.`data_devolucao`, `emprestimos`.`status_emprestimo`, `emprestimos`.`observacoes`, `emprestimos`.`multa_calculada`, `usuario_idusuarios_leitores`.`nome_completo`, `livro_idlivros`.`titulo`) LIKE '%$search%'";
    } else {
        $where_statement .= " AND `emprestimos`.`id_emprestimo`, `emprestimos`.`codigo_emprestimo`, `emprestimos`.`usuario_id`, `emprestimos`.`livro_id`, `emprestimos`.`data_emprestimo`, `emprestimos`.`data_prevista_devolucao`, `emprestimos`.`data_devolucao`, `emprestimos`.`status_emprestimo`, `emprestimos`.`observacoes`, `emprestimos`.`multa_calculada`, `usuario_idusuarios_leitores`.`nome_completo`, `livro_idlivros`.`titulo` LIKE '%$search%'";
    }

} else {
    $search = "";
}

$order_clause = !empty($order) ? "ORDER BY `$order` $sort" : '';
$group_clause = !empty($order) && $order == 'id_emprestimo' ? "GROUP BY `emprestimos`.`$order`" : '';

// Prepare SQL queries
$sql = "SELECT `emprestimos`.* 
			, CONCAT_WS(' | ',`usuario_idusuarios_leitores`.`nome_completo`) AS `usuario_idusuarios_leitoresid_usuario`
			, CONCAT_WS(' | ',`livro_idlivros`.`titulo`) AS `livro_idlivrosid_livro`
        FROM `emprestimos` 
			LEFT JOIN `usuarios_leitores` AS `usuario_idusuarios_leitores` ON `usuario_idusuarios_leitores`.`id_usuario` = `emprestimos`.`usuario_id`
			LEFT JOIN `livros` AS `livro_idlivros` ON `livro_idlivros`.`id_livro` = `emprestimos`.`livro_id`
        $where_statement
        $group_clause
        $order_clause";

// Add pagination only if it's not a CSV export
if (!$isCsvExport) {
    $sql .= " LIMIT $offset, $no_of_records_per_page";
}

// Execute the main query
$result = mysqli_query($link, $sql);

// Stop further rendering for CSV export
if ($isCsvExport) {
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
    exportAsCSV($data, $db_name, $tables_and_columns_names, 'emprestimos', $link, false);
    exit;
}

$count_pages = "SELECT COUNT(*) AS count
                FROM `emprestimos` 
			LEFT JOIN `usuarios_leitores` AS `usuario_idusuarios_leitores` ON `usuario_idusuarios_leitores`.`id_usuario` = `emprestimos`.`usuario_id`
			LEFT JOIN `livros` AS `livro_idlivros` ON `livro_idlivros`.`id_livro` = `emprestimos`.`livro_id`
                $where_statement";

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>biblioteca</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/6b773fe9e4.js" crossorigin="anonymous"></script>
    <style type="text/css">
        .page-header h2{
            margin-top: 0;
        }
        table tr td:last-child a{
            margin-right: 5px;
        }
        body {
            font-size: 14px;
        }
    </style>
</head>
<body>
    <?php require_once('navbar.php'); ?>
    <section class="pt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-header clearfix">
                        <?php
                        // Prevent crash if $str contains single quotes
                        $str = <<<'EOD'
                        Epréstimos
                        EOD;
                        ?>
                        <h2 class="float-left"><?php translate('%s Details', true, $str) ?></h2>
                        <a href="emprestimos-create.php" class="btn btn-success float-right"><?php translate('Add New Record') ?></a>
                        <a href="emprestimos-index.php" class="btn btn-info float-right mr-2"><?php translate('Reset View') ?></a>
                        <a href="emprestimos-index.php?export=csv" class="btn btn-primary float-right mr-2"><?php translate('Export as CSV') ?></a>
                        <a href="javascript:history.back()" class="btn btn-secondary float-right mr-2"><?php translate('Back') ?></a>
                    </div>

                    <div class="form-row">
                        <form action="emprestimos-index.php" method="get">
                            <div class="col"> <input type="text" class="form-control" placeholder="<?php translate('Search this table') ?>" name="search"></div>
                        </form>
                        <br>


                        <?php
                        if($result) :
                            if(mysqli_num_rows($result) > 0) :
                                $number_of_results = mysqli_fetch_assoc(mysqli_query($link, $count_pages))['count'];
                                $total_pages = ceil($number_of_results / $no_of_records_per_page);
                                translate('total_results', true, $number_of_results, $pageno, $total_pages);
                                ?>

                                <table class='table table-bordered table-striped'>
                                    <thead class='thead-light'>
                                        <tr>
                                            <?php 									$columnname = "id_emprestimo";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=id_emprestimo&sort=".$sort_link.">ID</a></th>";
									$columnname = "codigo_emprestimo";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=codigo_emprestimo&sort=".$sort_link.">Código</a></th>";
									$columnname = "usuario_id";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=usuario_id&sort=".$sort_link.">Usuário</a></th>";
									$columnname = "livro_id";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=livro_id&sort=".$sort_link.">Livro</a></th>";
									$columnname = "data_emprestimo";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=data_emprestimo&sort=".$sort_link.">Data do Empréstimo</a></th>";
									$columnname = "data_prevista_devolucao";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=data_prevista_devolucao&sort=".$sort_link.">Data prevista para Devolução</a></th>";
									$columnname = "data_devolucao";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=data_devolucao&sort=".$sort_link.">Data da Devolução</a></th>";
									$columnname = "status_emprestimo";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=status_emprestimo&sort=".$sort_link.">Status</a></th>";
									$columnname = "observacoes";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=observacoes&sort=".$sort_link.">Observações</a></th>";
									$columnname = "multa_calculada";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=multa_calculada&sort=".$sort_link.">Multa</a></th>";
 ?>
                                            <th><?php translate('Actions'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_array($result)): ?>
                                            <tr>
                                                <?php echo "<td>" . htmlspecialchars($row['id_emprestimo'] ?? "") . "</td>";
										echo "<td>" . htmlspecialchars($row['codigo_emprestimo'] ?? "") . "</td>";
										echo "<td>" . get_fk_url($row["usuario_id"], "usuarios_leitores", "id_usuario", $row["usuario_idusuarios_leitoresid_usuario"], 1, true) . "</td>";
											echo "<td>" . get_fk_url($row["livro_id"], "livros", "id_livro", $row["livro_idlivrosid_livro"], 1, true) . "</td>";
											echo "<td>" . convert_date($row['data_emprestimo']) . "</td>";
										echo "<td>" . convert_date($row['data_prevista_devolucao']) . "</td>";
										echo "<td>" . convert_date($row['data_devolucao']) . "</td>";
										echo "<td>" . htmlspecialchars($row['status_emprestimo'] ?? "") . "</td>";
																					echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['emprestimos']["columns"]['observacoes']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['emprestimos']["columns"]['observacoes']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['emprestimos']["columns"]['observacoes']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['observacoes']) .'" target="_blank" class="uploaded_file" id="link_observacoes">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['observacoes'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t";echo "<td>" . htmlspecialchars($row['multa_calculada'] ?? "") . "</td>";
										 ?>
                                                <td>
                                                    <?php
                                                    $column_id = 'id_emprestimo';
                                                    if (!empty($column_id)): ?>
                                                        <a id='read-<?php echo $row['id_emprestimo']; ?>' href='emprestimos-read.php?id_emprestimo=<?php echo $row['id_emprestimo']; ?>' title='<?php echo addslashes(translate('View Record', false)); ?>' data-toggle='tooltip' class='btn btn-sm btn-info'><i class='far fa-eye'></i></a>
                                                        <a id='update-<?php echo $row['id_emprestimo']; ?>' href='emprestimos-update.php?id_emprestimo=<?php echo $row['id_emprestimo']; ?>' title='<?php echo addslashes(translate('Update Record', false)); ?>' data-toggle='tooltip' class='btn btn-sm btn-warning'><i class='far fa-edit'></i></a>
                                                        <a id='delete-<?php echo $row['id_emprestimo']; ?>' href='emprestimos-delete.php?id_emprestimo=<?php echo $row['id_emprestimo']; ?>' title='<?php echo addslashes(translate('Delete Record', false)); ?>' data-toggle='tooltip' class='btn btn-sm btn-danger'><i class='far fa-trash-alt'></i></a>
                                                    <?php else: ?>
                                                        <?php echo addslashes(translate('unsupported_no_pk')); ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>


                                <ul class="pagination" align-right>
                                <?php
                                    $new_url = preg_replace('/&?pageno=[^&]*/', '', $currenturl);
                                    ?>
                                    <li class="page-item"><a class="page-link" href="<?php echo $new_url .'&pageno=1' ?>"><?php translate('First') ?></a></li>
                                    <li class="page-item <?php if($pageno <= 1){ echo 'disabled'; } ?>">
                                        <a class="page-link" href="<?php if($pageno <= 1){ echo '#'; } else { echo $new_url ."&pageno=".($pageno - 1); } ?>"><?php translate('Prev') ?></a>
                                    </li>
                                    <li class="page-item <?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
                                        <a class="page-link" href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo $new_url . "&pageno=".($pageno + 1); } ?>"><?php translate('Next') ?></a>
                                    </li>
                                    <li class="page-item <?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
                                        <a class="page-item"><a class="page-link" href="<?php echo $new_url .'&pageno=' . $total_pages; ?>"><?php translate('Last') ?></a>
                                    </li>
                                </ul>

                                <?php mysqli_free_result($result); ?>
                            <?php else: ?>
                            <p class='lead'><em><?php translate('No records were found.') ?></em></p>
                        <?php endif ?>

                    <?php else: ?>
                        <div class="alert alert-danger" role="alert">
                            ERROR: Could not able to execute <?php echo $sql. " " . mysqli_error($link); ?>
                        </div>
                    <?php endif ?>

                    <?php mysqli_close($link) ?>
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
