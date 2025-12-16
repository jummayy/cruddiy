<?php require_once('config-tables-columns.php'); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand nav-link" href="index.php">biblioteca</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <?php translate('Select Page') ?>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
        <a href="autores-index.php" class="dropdown-item">Autores</a> 
	
        	<a class="dropdown-item" href="categorias-index.php"><?php echo (!empty($tables_and_columns_names["categorias"]["name"])) ? $tables_and_columns_names["categorias"]["name"] : "categorias" ?></a>
		<a class="dropdown-item" href="editoras-index.php"><?php echo (!empty($tables_and_columns_names["editoras"]["name"])) ? $tables_and_columns_names["editoras"]["name"] : "editoras" ?></a>
		<a class="dropdown-item" href="emprestimos-index.php"><?php echo (!empty($tables_and_columns_names["emprestimos"]["name"])) ? $tables_and_columns_names["emprestimos"]["name"] : "emprestimos" ?></a>
		<a class="dropdown-item" href="livros-index.php"><?php echo (!empty($tables_and_columns_names["livros"]["name"])) ? $tables_and_columns_names["livros"]["name"] : "livros" ?></a>
		<a class="dropdown-item" href="livros_autores-index.php"><?php echo (!empty($tables_and_columns_names["livros_autores"]["name"])) ? $tables_and_columns_names["livros_autores"]["name"] : "livros_autores" ?></a>
		<a class="dropdown-item" href="usuarios_leitores-index.php"><?php echo (!empty($tables_and_columns_names["usuarios_leitores"]["name"])) ? $tables_and_columns_names["usuarios_leitores"]["name"] : "usuarios_leitores" ?></a>
	<!-- TABLE_BUTTONS -->
        </div>
      </li>
    </ul>
  </div>
</nav>