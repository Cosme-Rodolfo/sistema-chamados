# sistema-chamados
# Sistema de Chamados (Helpdesk CRUD)

Aplicação web desenvolvida em PHP e MySQL para gestão de chamados técnicos, implementando operações completas de CRUD e relacionamento entre tabelas.

## Tecnologias Utilizadas

* **Backend:** PHP 8+ (PDO com Prepared Statements)
* **Base de Dados:** MySQL (Modelagem relacional com `INNER JOIN` e chaves estrangeiras)
* **Frontend:** HTML5 e Pico.css
* **Versionamento:** Git e GitHub (Fluxo com *Feature Branches* e *Pull Requests*)

## Funcionalidades

* **Listagem de Chamados (`index.php`):** Visualização de todos os registos cruzando dados das tabelas `chamados` e `usuarios`.
* **Abertura de Chamados (`novo_chamado.php`):** Formulário de registo com seleção de prioridade e solicitante.
* **Edição de Chamados (`editar_chamado.php`):** Atualização de título, status e prioridade com pré-carregamento dos dados atuais.
* **Exclusão de Chamados (`excluir_chamado.php`):** Remoção segura de registos com caixa de confirmação no navegador.

## Como Executar Localmente

1. Clone este repositório para a sua máquina local.
2. Inicie o servidor **MySQL** (via Laragon, XAMPP ou serviço local) e execute os scripts da pasta `database/` para criar a base de dados e as tabelas.
3. Configure as credenciais de acesso no ficheiro `config/conexao.php`.
4. Na raiz do projeto, inicie o servidor embutido do PHP:
   ```bash
   php -S localhost:8000
