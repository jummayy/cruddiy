<?php

$tables_and_columns_names = array (
  'autores' => 
  array (
    'name' => 'Autores',
    'columns' => 
    array (
      'id_autor' => 
      array (
        'columndisplay' => 'ID',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 1,
      ),
      'nome_completo' => 
      array (
        'columndisplay' => 'Nome Completo',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 1,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'nacionalidade' => 
      array (
        'columndisplay' => 'Nacionalidade',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'data_nascimento' => 
      array (
        'columndisplay' => 'Data de Nascimento',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'biografia' => 
      array (
        'columndisplay' => 'Biografia',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
    ),
  ),
  'categorias' => 
  array (
    'name' => 'Categorias',
    'columns' => 
    array (
      'id_categoria' => 
      array (
        'columndisplay' => 'ID',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 1,
      ),
      'nome_categoria' => 
      array (
        'columndisplay' => 'Nome',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 1,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'descricao' => 
      array (
        'columndisplay' => 'Descrição',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
    ),
  ),
  'editoras' => 
  array (
    'name' => 'Editoras',
    'columns' => 
    array (
      'id_editora' => 
      array (
        'columndisplay' => 'ID',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 1,
      ),
      'nome_editora' => 
      array (
        'columndisplay' => 'Nome',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 1,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'pais' => 
      array (
        'columndisplay' => 'País',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
    ),
  ),
  'emprestimos' => 
  array (
    'name' => 'Epréstimos',
    'columns' => 
    array (
      'id_emprestimo' => 
      array (
        'columndisplay' => 'ID',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 1,
      ),
      'codigo_emprestimo' => 
      array (
        'columndisplay' => 'Código',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'usuario_id' => 
      array (
        'columndisplay' => 'Usuário',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 1,
        'primary' => 1,
        'auto' => 0,
      ),
      'livro_id' => 
      array (
        'columndisplay' => 'Livro',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 1,
        'primary' => 1,
        'auto' => 0,
      ),
      'data_emprestimo' => 
      array (
        'columndisplay' => 'Data do Empréstimo',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'data_prevista_devolucao' => 
      array (
        'columndisplay' => 'Data prevista para Devolução',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'data_devolucao' => 
      array (
        'columndisplay' => 'Data da Devolução',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'status_emprestimo' => 
      array (
        'columndisplay' => 'Status',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'observacoes' => 
      array (
        'columndisplay' => 'Observações',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'multa_calculada' => 
      array (
        'columndisplay' => 'Multa',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
    ),
  ),
  'livros' => 
  array (
    'name' => 'Livros',
    'columns' => 
    array (
      'id_livro' => 
      array (
        'columndisplay' => 'ID',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 1,
      ),
      'editora_id' => 
      array (
        'columndisplay' => 'Editora',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 1,
        'primary' => 1,
        'auto' => 0,
      ),
      'categoria_id' => 
      array (
        'columndisplay' => 'Categoria',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 1,
        'primary' => 1,
        'auto' => 0,
      ),
      'codigo_livro' => 
      array (
        'columndisplay' => 'Código',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'titulo' => 
      array (
        'columndisplay' => 'Título',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 1,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'isbn' => 
      array (
        'columndisplay' => 'ISBN',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'ano_publicacao' => 
      array (
        'columndisplay' => 'Ano da Publicação',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'exemplares_disponiveis' => 
      array (
        'columndisplay' => 'Exemplares disponíveis',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'localizacao_estante' => 
      array (
        'columndisplay' => 'Localização na Estante',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'num_paginas' => 
      array (
        'columndisplay' => 'Número de Páginas',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
    ),
  ),
  'livros_autores' => 
  array (
    'name' => 'Autores dos Livros',
    'columns' => 
    array (
      'livro_id' => 
      array (
        'columndisplay' => 'Livro',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 1,
        'primary' => 1,
        'auto' => 0,
      ),
      'autor_id' => 
      array (
        'columndisplay' => 'Autor',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 1,
        'primary' => 1,
        'auto' => 0,
      ),
    ),
  ),
  'usuarios_leitores' => 
  array (
    'name' => 'Usuários',
    'columns' => 
    array (
      'id_usuario' => 
      array (
        'columndisplay' => 'ID',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 1,
      ),
      'codigo_usuario' => 
      array (
        'columndisplay' => 'Código',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'nome_completo' => 
      array (
        'columndisplay' => 'Nome Completo',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 1,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'cpf' => 
      array (
        'columndisplay' => 'CPF',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'data_nascimento' => 
      array (
        'columndisplay' => 'Data de Nascimento',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'endereco' => 
      array (
        'columndisplay' => 'Endereço',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'telefone' => 
      array (
        'columndisplay' => 'Telefone',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'email' => 
      array (
        'columndisplay' => 'E-mail',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'data_cadastro' => 
      array (
        'columndisplay' => 'Data de Cadastro',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'status_usuario' => 
      array (
        'columndisplay' => 'Status',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
      'observacoes' => 
      array (
        'columndisplay' => 'Observações',
        'is_file' => 0,
        'columnvisible' => 1,
        'columninpreview' => 0,
        'fk' => 0,
        'primary' => 1,
        'auto' => 0,
      ),
    ),
  ),
);

?>