# Café com Pão

Aplicação PHP para exibir o cardápio público e gerenciar categorias e produtos em uma área administrativa protegida por login.

## Estrutura

```text
public/              Ponto único publicado pelo servidor web
	index.php           Cardápio público
	admin/              Login, painel, API e assets administrativos
src/                  Conexão e utilitários compartilhados
database/             SQL de criação e consultas auxiliares
docs/                 Documentação complementar
```


O cadastro fica disponível somente enquanto ainda não existir uma conta. O SQL em `database/artefato.sql` é para a instalação inicial; não o execute sobre uma base já populada.

## Equipe

- Caio Ithan Costa Borges
- Marcio José Lopes
- Guilherme Silva Pereira
- Marcos Aurélio Fonseca Campos
 