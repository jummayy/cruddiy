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

$total_pages_sql = "SELECT COUNT(*) FROM `usuarios_leitores`";
$result = mysqli_query($link,$total_pages_sql);
$total_rows = mysqli_fetch_array($result)[0];
$total_pages = ceil($total_rows / $no_of_records_per_page);

//Column sorting on column name
$columns = array('id_usuario', 'codigo_usuario', 'nome_completo', 'cpf', 'data_nascimento', 'endereco', 'telefone', 'email', 'data_cadastro', 'status_usuario', 'observacoes');
// Order by primary key on default
$order = 'id_usuario';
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
    if (strpos('`usuarios_leitores`.`id_usuario`, `usuarios_leitores`.`codigo_usuario`, `usuarios_leitores`.`nome_completo`, `usuarios_leitores`.`cpf`, `usuarios_leitores`.`data_nascimento`, `usuarios_leitores`.`endereco`, `usuarios_leitores`.`telefone`, `usuarios_leitores`.`email`, `usuarios_leitores`.`data_cadastro`, `usuarios_leitores`.`status_usuario`, `usuarios_leitores`.`observacoes`', ',')) {
        $where_statement .= " AND CONCAT_WS (`usuarios_leitores`.`id_usuario`, `usuarios_leitores`.`codigo_usuario`, `usuarios_leitores`.`nome_completo`, `usuarios_leitores`.`cpf`, `usuarios_leitores`.`data_nascimento`, `usuarios_leitores`.`endereco`, `usuarios_leitores`.`telefone`, `usuarios_leitores`.`email`, `usuarios_leitores`.`data_cadastro`, `usuarios_leitores`.`status_usuario`, `usuarios_leitores`.`observacoes`) LIKE '%$search%'";
    } else {
        $where_statement .= " AND `usuarios_leitores`.`id_usuario`, `usuarios_leitores`.`codigo_usuario`, `usuarios_leitores`.`nome_completo`, `usuarios_leitores`.`cpf`, `usuarios_leitores`.`data_nascimento`, `usuarios_leitores`.`endereco`, `usuarios_leitores`.`telefone`, `usuarios_leitores`.`email`, `usuarios_leitores`.`data_cadastro`, `usuarios_leitores`.`status_usuario`, `usuarios_leitores`.`observacoes` LIKE '%$search%'";
    }

} else {
    $search = "";
}

$order_clause = !empty($order) ? "ORDER BY `$order` $sort" : '';
$group_clause = !empty($order) && $order == 'id_usuario' ? "GROUP BY `usuarios_leitores`.`$order`" : '';

// Prepare SQL queries
$sql = "SELECT `usuarios_leitores`.* 
        FROM `usuarios_leitores` 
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
    exportAsCSV($data, $db_name, $tables_and_columns_names, 'usuarios_leitores', $link, false);
    exit;
}

$count_pages = "SELECT COUNT(*) AS count
                FROM `usuarios_leitores` 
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
                        Usuários
                        EOD;
                        ?>
                        <h2 class="float-left"><?php translate('%s Details', true, $str) ?></h2>
                        <a href="usuarios_leitores-create.php" class="btn btn-success float-right"><?php translate('Add New Record') ?></a>
                        <a href="usuarios_leitores-index.php" class="btn btn-info float-right mr-2"><?php translate('Reset View') ?></a>
                        <a href="usuarios_leitores-index.php?export=csv" class="btn btn-primary float-right mr-2"><?php translate('Export as CSV') ?></a>
                        <a href="javascript:history.back()" class="btn btn-secondary float-right mr-2"><?php translate('Back') ?></a>
                    </div>

                    <div class="form-row">
                        <form action="usuarios_leitores-index.php" method="get">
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
                                            <?php 									$columnname = "id_usuario";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=id_usuario&sort=".$sort_link.">ID</a></th>";
									$columnname = "codigo_usuario";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=codigo_usuario&sort=".$sort_link.">Código</a></th>";
									$columnname = "nome_completo";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=nome_completo&sort=".$sort_link.">Nome Completo</a></th>";
									$columnname = "cpf";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=cpf&sort=".$sort_link.">CPF</a></th>";
									$columnname = "data_nascimento";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=data_nascimento&sort=".$sort_link.">Data de Nascimento</a></th>";
									$columnname = "endereco";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=endereco&sort=".$sort_link.">Endereço</a></th>";
									$columnname = "telefone";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=telefone&sort=".$sort_link.">Telefone</a></th>";
									$columnname = "email";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=email&sort=".$sort_link.">E-mail</a></th>";
									$columnname = "data_cadastro";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=data_cadastro&sort=".$sort_link.">Data de Cadastro</a></th>";
									$columnname = "status_usuario";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=status_usuario&sort=".$sort_link.">Status</a></th>";
									$columnname = "observacoes";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=observacoes&sort=".$sort_link.">Observações</a></th>";
 ?>
                                            <th><?php translate('Actions'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_array($result)): ?>
                                            <tr>
                                                <?php echo "<td>" . htmlspecialchars($row['id_usuario'] ?? "") . "</td>";
										echo "<td>" . htmlspecialchars($row['codigo_usuario'] ?? "") . "</td>";
																					echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['nome_completo']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['nome_completo']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['nome_completo']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['nome_completo']) .'" target="_blank" class="uploaded_file" id="link_nome_completo">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['nome_completo'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t";											echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['cpf']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['cpf']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['cpf']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['cpf']) .'" target="_blank" class="uploaded_file" id="link_cpf">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['cpf'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t";echo "<td>" . convert_date($row['data_nascimento']) . "</td>";
																					echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['endereco']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['endereco']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['endereco']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['endereco']) .'" target="_blank" class="uploaded_file" id="link_endereco">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['endereco'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t";											echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['telefone']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['telefone']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['telefone']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['telefone']) .'" target="_blank" class="uploaded_file" id="link_telefone">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['telefone'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t";											echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['email']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['email']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['email']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['email']) .'" target="_blank" class="uploaded_file" id="link_email">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['email'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t";echo "<td>" . htmlspecialchars($row['data_cadastro'] ?? "") . "</td>";
										echo "<td>" . htmlspecialchars($row['status_usuario'] ?? "") . "</td>";
																					echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['usuarios_leitores']["columns"]['observacoes']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['usuarios_leitores']["columns"]['observacoes']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['usuarios_leitores']["columns"]['observacoes']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['observacoes']) .'" target="_blank" class="uploaded_file" id="link_observacoes">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['observacoes'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t"; ?>
                                                <td>
                                                    <?php
                                                    $column_id = 'id_usuario';
                                                    if (!empty($column_id)): ?>
                                                        <a id='read-<?php echo $row['id_usuario']; ?>' href='usuarios_leitores-read.php?id_usuario=<?php echo $row['id_usuario']; ?>' title='<?php echo addslashes(translate('View Record', false)); ?>' data-toggle='tooltip' class='btn btn-sm btn-info'><i class='far fa-eye'></i></a>
                                                        <a id='update-<?php echo $row['id_usuario']; ?>' href='usuarios_leitores-update.php?id_usuario=<?php echo $row['id_usuario']; ?>' title='<?php echo addslashes(translate('Update Record', false)); ?>' data-toggle='tooltip' class='btn btn-sm btn-warning'><i class='far fa-edit'></i></a>
                                                        <a id='delete-<?php echo $row['id_usuario']; ?>' href='usuarios_leitores-delete.php?id_usuario=<?php echo $row['id_usuario']; ?>' title='<?php echo addslashes(translate('Delete Record', false)); ?>' data-toggle='tooltip' class='btn btn-sm btn-danger'><i class='far fa-trash-alt'></i></a>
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
