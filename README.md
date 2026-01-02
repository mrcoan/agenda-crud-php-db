# Agenda de Contatos em PHP e Banco de Dados

Projeto de uma **agenda de contatos** desenvolvida em **PHP**, com foco em praticar lógica de programação, CRUD (Create, Read, Update, Delete), organização de código e integração com banco de dados utilizando **PDO**.

---

## Funcionalidades

- Listar contatos cadastrados
- Visualizar detalhes de um contato
- Criar novo contato
- Editar contato existente
- Excluir contato

---

## 🛠️ Tecnologias utilizadas

- **PHP**
- **MySQL**
- **PDO**
- **HTML5**
- **CSS3**

---

## Estrutura do projeto

agenda_php_e_db/
│
├── config/
│ └── db.php # Conexão com o banco de dados
│
├── process/
│ ├── criar_contato.php
│ ├── editar_contato.php
│ └── excluir_contato.php
│
├── templates/
│ ├── header.php
│ └── footer.php
│
├── css/
│ └── style.css
│
├── index.php # Lista de contatos
├── criar.php # Formulário de criação
├── editar.php # Formulário de edição
├── visualizar.php # Detalhes do contato


---

## Estrutura do banco de dados

Banco: `agenda_contatos`
Tabela: `contatos`

sql
`CREATE TABLE contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    descricao TEXT
);`

---

## Como executar o projeto

- Coloque o projeto na pasta do servidor local (ex: htdocs no XAMPP);
- Crie o banco de dados no MySQL;
- Acesse no navegador: http://localhost/agenda_php_e_db/

