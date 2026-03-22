# ✈️ API de Viagens Corporativas

API REST desenvolvida em **Laravel 10+**, com foco em boas práticas, arquitetura limpa e ambiente totalmente dockerizado.

---

# 📌 Visão Geral

Este projeto gerencia pedidos de viagens corporativas, permitindo:

* Criação de pedidos
* Consulta detalhada
* Listagem com filtros
* Aprovação e cancelamento com regras de negócio
* Controle de acesso por usuário (admin vs comum)
* Autenticação via token (Laravel Sanctum)
* Sistema de notificações

---

# 🏗 Arquitetura

O projeto segue princípios de organização e desacoplamento:

* **Controllers** → Camada HTTP (sem regra de negócio)
* **Form Requests** → Validação de entrada
* **Services** → Regras de negócio
* **Policies** → Controle de acesso
* **Models** → Representação do domínio
* **Enums** → Tipagem forte (status e roles)
* **Events/Listeners** → Notificações desacopladas
* **Resources** → Padronização de resposta JSON

---

# 🚀 Como executar o projeto

## 🔹 Pré-requisitos

Antes de começar, você precisa ter instalado:

* Docker Desktop
* Docker Compose

---

## 🔹 Estrutura esperada

```bash
viagens/        # backend (este projeto)
viagens_front/  # frontend (opcional)
```

---

## 🔹 1. Subir o ambiente com Docker

Na pasta do backend:

```bash
cd C:\laragon\www\viagens
docker-compose up -d --build
```

---

## 🔹 2. Acessar o container da aplicação

```bash
docker-compose exec app bash
```

---

## 🔹 3. Configuração inicial

Dentro do container:

```bash
cp .env.example .env
php artisan key:generate
php artisan optimize:clear
```

---

## 🔹 4. Configurar banco de dados

Verifique se o `.env` está assim:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=db_viagens
DB_USERNAME=root
DB_PASSWORD=lican1
```

---

## 🔹 5. Rodar migrations

```bash
php artisan migrate
```

👉 Isso criará todas as tabelas necessárias (users, travel_requests, notifications, etc)

---

## 🔹 6. (Opcional) Rodar seed

```bash
php artisan db:seed
```

---

## 🔹 7. Acessar aplicação

```text
http://localhost:8000
```

---

# 🔄 Atualização de dependências

## 🔹 Backend (Laravel)

Dentro do container:

```bash
composer install
composer update
```

---

## 🔹 Frontend (Vue)

Na pasta do frontend:

```bash
cd C:\laragon\www\viagens_front
npm install
npm update
```

---

# 🔐 Autenticação

A API utiliza Laravel Sanctum (token-based authentication).

---

## 🔹 Criar usuário (via Tinker)

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@test.com',
    'password' => bcrypt('123456'),
    'role' => \App\Enums\UserRole::ADMIN
]);
```

---

```php
\App\Models\User::create([
    'name' => 'User',
    'email' => 'user@test.com',
    'password' => bcrypt('123456'),
    'role' => \App\Enums\UserRole::USER
]);
```

---


## 🔹 Login

```http
POST /api/login
```

```json
{
  "email": "admin@test.com",
  "password": "123456"
}


{
  "email": "user@test.com",
  "password": "123456"
}

```

---

## 🔹 Resposta

```json
{
  "token": "1|xxxx"
}
```

---

## 🔹 Uso do token

Headers obrigatórios:

```http
Authorization: Bearer {token}
Accept: application/json
```

---

# 🛣 Endpoints

## 📌 Travel Requests

### Criar pedido

```http
POST /api/travel-requests
```

---

### Listar pedidos

```http
GET /api/travel-requests
```

### Filtros suportados:

```http
?status=approved
?destination=SP
?period_start=2026-01-01&period_end=2026-01-10
```

---

### Detalhar pedido

```http
GET /api/travel-requests/{id}
```

---

### Atualizar status (Admin only)

```http
PATCH /api/travel-requests/{id}/status
```

```json
{
  "status": "approved"
}
```

---

# ⚠️ Regras de Negócio

* Apenas admin pode aprovar pedidos
* Usuário só acessa seus próprios pedidos
* Não é permitido cancelar após aprovação
* Transições de status são validadas
* Validação garante integridade de datas

---

# 🔔 Notificações

* Disparadas ao aprovar ou cancelar pedidos
* Persistidas no banco de dados (`notifications`)
* Consumidas pelo frontend via API
* Atualização via polling

---

# 🧪 Testes

Rodar testes:

```bash
php artisan test
```

---

# 🐳 Docker

O projeto é totalmente containerizado:

* PHP 8.3 (Laravel)
* Nginx
* MySQL 8
* Node (frontend opcional)

---

## 🔹 Serviços

* `app` → Laravel (PHP-FPM)
* `nginx` → Servidor web
* `mysql` → Banco de dados
* `frontend` → Vue 3 (Vite)

---

## 🔹 Comandos úteis

Subir ambiente:

```bash
docker-compose up -d --build
```

Parar containers:

```bash
docker-compose down
```

Acessar container:

```bash
docker-compose exec app bash
```

Ver logs:

```bash
docker-compose logs -f
```

---

# 📊 Estrutura do Projeto

```
app/
 ├── Http/
 ├── Models/
 ├── Services/
 ├── Policies/
 ├── Enums/
 ├── Events/
 ├── Listeners/
```

---

# 🎯 Diferenciais da Implementação

* Uso de Enums para machine state
* Arquitetura desacoplada (Services + Events)
* Autorização robusta com Policies
* Notificações desacopladas
* Paginação e filtros avançados
* Sistema pronto para frontend moderno
* Ambiente totalmente dockerizado

---

# 🚀 Possíveis Melhorias

* Swagger / OpenAPI
* Filas com Redis
* Deploy em cloud
* Testes E2E
* WebSockets para notificações em tempo real

---

# 👨‍💻 Considerações Finais

Este projeto foi desenvolvido com foco em:

* Clareza de código
* Manutenibilidade
* Segurança
* Escalabilidade

👉 O backend está pronto para produção e preparado para integração com aplicações modernas.
