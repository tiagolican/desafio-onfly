# 💻 Frontend — Sistema de Viagens Corporativas

Interface web desenvolvida em **Vue 3**, com foco em experiência do usuário, organização de estado e integração com API REST.

---

# 📌 Visão Geral

O frontend é responsável por:

* Autenticação de usuários
* Criação e listagem de pedidos de viagem
* Aprovação e cancelamento
* Exibição de notificações em tempo real (polling)
* Paginação incremental ("Carregar mais")
* Interface moderna e responsiva

---

# ⚙️ Tecnologias Utilizadas

* Vue.js 3 (Composition API)
* Pinia (gerenciamento de estado)
* Axios (requisições HTTP)
* Vite (dev server e build)
* Tailwind CSS (estilização)

---

# 🚀 Como executar o projeto

## 🔹 Pré-requisitos

* Node.js (versão 18+)
* NPM ou Yarn
* Backend rodando (Laravel API)

---

# 🐳 Execução via Docker (Recomendado)

O frontend pode ser executado via Docker junto com o backend.

---

## 🔹 Subir ambiente completo

Na pasta do backend:

```bash id="2t3r8d"
docker-compose up -d --build
```

---

## 🔹 Acessar frontend

```text id="mivj9j"
http://localhost:5173
```

---

# 💻 Execução Local (Sem Docker)

## 🔹 1. Acessar pasta

```bash id="1q6b5d"
cd C:\laragon\www\viagens_front
```

---

## 🔹 2. Instalar dependências

```bash id="cny1s4"
npm install
```

---

## 🔹 3. Rodar aplicação

```bash id="9gb9k5"
npm run dev
```

---

## 🔹 4. Acessar

```text id="1q9g6p"
http://localhost:5173
```

---

# 🔧 Configuração de Ambiente

## 📄 Arquivo:

```bash id="m3ev1n"
.env
```

---

## 🔹 Configuração da API

```env id="6f0q4k"
VITE_API_URL=http://localhost:8000/api
```

---

👉 Essa variável define o endpoint do backend

---

# 🔄 Atualização de Dependências

## 🔹 Atualizar dependências

```bash id="v8yavm"
npm update
```

---

## 🔹 Reinstalar dependências (caso necessário)

```bash id="3r8jrb"
rm -rf node_modules package-lock.json
npm install
```

---

# 🧠 Arquitetura do Frontend

O projeto segue organização modular:

```id="t1ex9l"
src/
 ├── api/            # comunicação com backend
 ├── stores/         # estado global (Pinia)
 ├── components/     # componentes reutilizáveis
 ├── views/          # páginas principais
 ├── router/         # rotas da aplicação
```

---

# 🔐 Autenticação

* Baseada em token (Bearer Token)
* Armazenado no `localStorage`
* Injetado automaticamente via interceptor Axios

---

# 🔔 Notificações

* Consumidas da API (`/notifications`)
* Atualização automática via polling (a cada 15s)
* Marcação como lida com **Optimistic UI**
* Badge dinâmico no sino 🔔

---

# 📄 Paginação

* Paginação incremental ("Carregar mais")
* Evita duplicação de registros
* Controle de páginas via `currentPage` e `lastPage`
* Integração com filtros

---

# 🎯 Funcionalidades Implementadas

* Login com autenticação
* Criação de pedidos de viagem
* Listagem com filtros
* Paginação incremental
* Aprovação e cancelamento
* Notificações em tempo real
* Atualização otimista (UX avançada)

---

# 🧪 Debug e Logs

Logs de desenvolvimento podem ser vistos no console do navegador.

---

# 🐳 Integração com Docker

O frontend roda em container separado:

* Porta: `5173`
* Comunicação com backend via `http://localhost:8000`

---

# 🎨 UI/UX

* Interface limpa e moderna
* Feedback visual imediato
* Componentes reutilizáveis
* Responsividade com Tailwind

---

# 🚀 Possíveis Melhorias

* WebSocket (tempo real real)
* Testes automatizados (Vitest / Cypress)
* Dark mode
* Internacionalização (i18n)
* PWA

---

# 👨‍💻 Considerações Finais

Este frontend foi desenvolvido com foco em:

* Performance
* Experiência do usuário
* Organização de código
* Integração desacoplada com backend

👉 Pronto para evolução e integração com sistemas maiores.
