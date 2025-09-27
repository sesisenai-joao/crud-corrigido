# Análise Técnica CRUD

## Geral

- Deve-se padronizar a nomenclatura das variáveis para lingua inglesa, exemplo: ~~'$dado'~~ para '$user'.

## Arquivo: index.php

- Query SQL com erro de digitação ~~FORM~~ FROM

## Arquivo: excluir.php

- SQL-Injection no campo 'id'

## Arquivo: editar.php

- SQL-Injection no campo 'id'
- Falta ';' na linha 7
- Falta '{' na linha 13
- Falta '}' na linha 15
- Falta o 'action' na definição do formulário, linha 19.
- Boas práticas - Deveria utilizar *label* nos nomes dos campos na linha 20 e 21
- Erro de validação do email (solucionado com regex)


## Arquivo: conexao.php

- Erro de escrita ~~hot~~ ost

## Arquivo: cadastrar.php

- Erro de validação do email (solucionado com regex)
