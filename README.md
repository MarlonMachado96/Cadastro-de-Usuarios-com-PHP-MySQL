# Sistema de Cadastro de Usuários

## 🚀 Tecnologias Utilizadas

- **PHP 8.2** com Apache
- **MySQL 8.0**
- **Docker & Docker Compose**
- **MySQLi** para conexão com banco de dados

## 📋 Pré-requisitos

- Docker instalado
- Docker Compose instalado

## 🛠️ Instalação e Execução

1. **Clone ou baixe este repositório**

2. **Navegue até o diretório do projeto**

3. **Execute o Docker Compose:**
   ```bash
   docker-compose up -d
   ```

4. **Acesse a aplicação no navegador:**
   ```
   http://localhost:8080
   ```


## 🗄️ Banco de Dados

O banco de dados é criado automaticamente ao iniciar os containers. As credenciais padrão são:

- **Host:** db (nome do serviço no Docker Compose)
- **Database:** usuarios_db
- **User:** usuario
- **Password:** senha123
- **Root Password:** rootpassword

## 🔧 Comandos Úteis

- **Iniciar os containers:**
  ```bash
  docker-compose up -d
  ```

- **Parar os containers:**
  ```bash
  docker-compose down
  ```

- **Parar e remover volumes (apaga os dados):**
  ```bash
  docker-compose down -v
  ```

- **Ver logs dos containers:**
  ```bash
  docker-compose logs -f
  ```

- **Acessar o MySQL via terminal:**
  ```bash
  docker-compose exec db mysql -u usuario -psenha123 usuarios_db
  ```

- **Acessar o MySQL do host (se necessário):**
  - Porta: 3307 (porta externa mapeada para evitar conflito com MySQL local)
  - Host: localhost
  - User: usuario
  - Password: senha123
  - Database: usuarios_db

