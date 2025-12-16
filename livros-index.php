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

$total_pages_sql = "SELECT COUNT(*) FROM `livros`";
$result = mysqli_query($link,$total_pages_sql);
$total_rows = mysqli_fetch_array($result)[0];
$total_pages = ceil($total_rows / $no_of_records_per_page);

//Column sorting on column name
$columns = array('id_livro', 'editora_id', 'categoria_id', 'codigo_livro', 'titulo', 'isbn', 'ano_publicacao', 'exemplares_disponiveis', 'localizacao_estante', 'num_paginas');
// Order by primary key on default
$order = 'id_livro';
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
    if (strpos('`livros`.`id_livro`, `livros`.`editora_id`, `livros`.`categoria_id`, `livros`.`codigo_livro`, `livros`.`titulo`, `livros`.`isbn`, `livros`.`ano_publicacao`, `livros`.`exemplares_disponiveis`, `livros`.`localizacao_estante`, `livros`.`num_paginas`, `editora_ideditoras`.`nome_editora`, `categoria_idcategorias`.`nome_categoria`', ',')) {
        $where_statement .= " AND CONCAT_WS (`livros`.`id_livro`, `livros`.`editora_id`, `livros`.`categoria_id`, `livros`.`codigo_livro`, `livros`.`titulo`, `livros`.`isbn`, `livros`.`ano_publicacao`, `livros`.`exemplares_disponiveis`, `livros`.`localizacao_estante`, `livros`.`num_paginas`, `editora_ideditoras`.`nome_editora`, `categoria_idcategorias`.`nome_categoria`) LIKE '%$search%'";
    } else {
        $where_statement .= " AND `livros`.`id_livro`, `livros`.`editora_id`, `livros`.`categoria_id`, `livros`.`codigo_livro`, `livros`.`titulo`, `livros`.`isbn`, `livros`.`ano_publicacao`, `livros`.`exemplares_disponiveis`, `livros`.`localizacao_estante`, `livros`.`num_paginas`, `editora_ideditoras`.`nome_editora`, `categoria_idcategorias`.`nome_categoria` LIKE '%$search%'";
    }

} else {
    $search = "";
}

$order_clause = !empty($order) ? "ORDER BY `$order` $sort" : '';
$group_clause = !empty($order) && $order == 'id_livro' ? "GROUP BY `livros`.`$order`" : '';

// Prepare SQL queries
$sql = "SELECT `livros`.* 
			, CONCAT_WS(' | ',`editora_ideditoras`.`nome_editora`) AS `editora_ideditorasid_editora`
			, CONCAT_WS(' | ',`categoria_idcategorias`.`nome_categoria`) AS `categoria_idcategoriasid_categoria`
        FROM `livros` 
			LEFT JOIN `editoras` AS `editora_ideditoras` ON `editora_ideditoras`.`id_editora` = `livros`.`editora_id`
			LEFT JOIN `categorias` AS `categoria_idcategorias` ON `categoria_idcategorias`.`id_categoria` = `livros`.`categoria_id`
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
    exportAsCSV($data, $db_name, $tables_and_columns_names, 'livros', $link, false);
    exit;
}

$count_pages = "SELECT COUNT(*) AS count
                FROM `livros` 
			LEFT JOIN `editoras` AS `editora_ideditoras` ON `editora_ideditoras`.`id_editora` = `livros`.`editora_id`
			LEFT JOIN `categorias` AS `categoria_idcategorias` ON `categoria_idcategorias`.`id_categoria` = `livros`.`categoria_id`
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
                        Livros
                        EOD;
                        ?>
                        <h2 class="float-left"><?php translate('%s Details', true, $str) ?></h2>
                        <a href="livros-create.php" class="btn btn-success float-right"><?php translate('Add New Record') ?></a>
                        <a href="livros-index.php" class="btn btn-info float-right mr-2"><?php translate('Reset View') ?></a>
                        <a href="livros-index.php?export=csv" class="btn btn-primary float-right mr-2"><?php translate('Export as CSV') ?></a>
                        <a href="javascript:history.back()" class="btn btn-secondary float-right mr-2"><?php translate('Back') ?></a>
                    </div>

                    <div class="form-row">
                        <form action="livros-index.php" method="get">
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
                                            <?php 									$columnname = "id_livro";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=id_livro&sort=".$sort_link.">ID</a></th>";
									$columnname = "editora_id";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=editora_id&sort=".$sort_link.">Editora</a></th>";
									$columnname = "categoria_id";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=categoria_id&sort=".$sort_link.">Categoria</a></th>";
									$columnname = "codigo_livro";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=codigo_livro&sort=".$sort_link.">Código</a></th>";
									$columnname = "titulo";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=titulo&sort=".$sort_link.">Título</a></th>";
									$columnname = "isbn";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=isbn&sort=".$sort_link.">ISBN</a></th>";
									$columnname = "ano_publicacao";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=ano_publicacao&sort=".$sort_link.">Ano da Publicação</a></th>";
									$columnname = "exemplares_disponiveis";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=exemplares_disponiveis&sort=".$sort_link.">Exemplares disponíveis</a></th>";
									$columnname = "localizacao_estante";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=localizacao_estante&sort=".$sort_link.">Localização na Estante</a></th>";
									$columnname = "num_paginas";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "asc" ? "desc" : "asc";
									$sort_link = isset($_GET["order"]) && $_GET["order"] == $columnname && $_GET["sort"] == "desc" ? "asc" : $sort_link;
									echo "<th><a href=?search=$search&order=num_paginas&sort=".$sort_link.">Número de Páginas</a></th>";
 ?>
                                            <th><?php translate('Actions'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_array($result)): ?>
                                            <tr>
                                                <?php echo "<td>" . htmlspecialchars($row['id_livro'] ?? "") . "</td>";
										echo "<td>" . get_fk_url($row["editora_id"], "editoras", "id_editora", $row["editora_ideditorasid_editora"], 1, true) . "</td>";
											echo "<td>" . get_fk_url($row["categoria_id"], "categorias", "id_categoria", $row["categoria_idcategoriasid_categoria"], 1, true) . "</td>";
											echo "<td>" . htmlspecialchars($row['codigo_livro'] ?? "") . "</td>";
																					echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['livros']["columns"]['titulo']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['livros']["columns"]['titulo']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['livros']["columns"]['titulo']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['titulo']) .'" target="_blank" class="uploaded_file" id="link_titulo">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['titulo'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t";											echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['livros']["columns"]['isbn']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['livros']["columns"]['isbn']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['livros']["columns"]['isbn']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['isbn']) .'" target="_blank" class="uploaded_file" id="link_isbn">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['isbn'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t";echo "<td>" . htmlspecialchars($row['ano_publicacao'] ?? "") . "</td>";
										echo "<td>" . htmlspecialchars($row['exemplares_disponiveis'] ?? "") . "</td>";
																					echo "<td>";
											// Check if the column is file upload
											// echo '<pre>';
											// print_r($tables_and_columns_names['livros']["columns"]['localizacao_estante']);
											// echo '</pre>';
											$has_link_file = isset($tables_and_columns_names['livros']["columns"]['localizacao_estante']['is_file']) ? true : false;
											if ($has_link_file){
											    $is_file = $tables_and_columns_names['livros']["columns"]['localizacao_estante']['is_file'];
											    $link_file = $is_file ? '<a href="uploads/'. htmlspecialchars($row['localizacao_estante']) .'" target="_blank" class="uploaded_file" id="link_localizacao_estante">' : '';
											    echo $link_file;
											}
											echo nl2br(htmlspecialchars($row['localizacao_estante'] ?? ""));
											if ($has_link_file){
											    echo $is_file ? "</a>" : "";
											}
											echo "</td>"."\n\t\t\t\t\t\t\t\t\t\t\t\t";echo "<td>" . htmlspecialchars($row['num_paginas'] ?? "") . "</td>";
										 ?>
                                                <td>
                                                    <?php
                                                    $column_id = 'id_livro';
                                                    if (!empty($column_id)): ?>
                                                        <a id='read-<?php echo $row['id_livro']; ?>' href='livros-read.php?id_livro=<?php echo $row['id_livro']; ?>' title='<?php echo addslashes(translate('View Record', false)); ?>' data-toggle='tooltip' class='btn btn-sm btn-info'><i class='far fa-eye'></i></a>
                                                        <a id='update-<?php echo $row['id_livro']; ?>' href='livros-update.php?id_livro=<?php echo $row['id_livro']; ?>' title='<?php echo addslashes(translate('Update Record', false)); ?>' data-toggle='tooltip' class='btn btn-sm btn-warning'><i class='far fa-edit'></i></a>
                                                        <a id='delete-<?php echo $row['id_livro']; ?>' href='livros-delete.php?id_livro=<?php echo $row['id_livro']; ?>' title='<?php echo addslashes(translate('Delete Record', false)); ?>' data-toggle='tooltip' class='btn btn-sm btn-danger'><i class='far fa-trash-alt'></i></a>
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
