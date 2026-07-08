<div align="center">

<img src="https://raw.githubusercontent.com/gabrielseffrin/front-expedisoft/main/public/logo.png" alt="ExpediSoft Logo" width="180"/>

# ExpediSoft — Backend

**API REST para gestão e rastreabilidade de carregamento de mercadorias**

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-15-4169E1?style=flat-square&logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com/)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

[Sobre](#-sobre) · [Funcionalidades](#-funcionalidades) · [Arquitetura](#-arquitetura) · [Banco de Dados](#-banco-de-dados) · [Instalação](#-instalação) · [Testes](#-testes) · [Repositórios](#-repositórios)

</div>

---

## 📦 Sobre

O **back-expedisoft** é a API central do ecossistema ExpediSoft — sistema desenvolvido como Trabalho de Conclusão de Curso na UTFPR Guarapuava (2026). Ele fornece todos os serviços consumidos pela [plataforma web](https://github.com/gabrielseffrin/front-expedisoft) e pelo [aplicativo mobile](https://github.com/gabrielseffrin/app-expedisoft), centralizando a lógica de negócio de expedição logística em uma única API desacoplada.

> **Problema resolvido:** empresas do setor logístico e de exportação sofrem com conferências manuais de carga, embarques errados e total falta de rastreabilidade. O ExpediSoft digitaliza esse processo de ponta a ponta.

---

## ✨ Funcionalidades

| Módulo | Descrição |
|---|---|
| **Autenticação** | Login com token via Laravel Sanctum; perfis Gestor e Operador |
| **Integração ERP** | Endpoints REST para receber ordens, usuários e docas de qualquer ERP via JSON |
| **Agendamento** | API para agendamento de carregamentos com alocação de operador, doca e veículo |
| **Conferência** | Validação em tempo real de QR Codes; bloqueio de duplicatas e embarque cruzado |
| **Fotos** | Upload assíncrono de evidências fotográficas com armazenamento no Google Drive |
| **Auditoria** | Histórico completo de status, scan logs e integration logs |
| **Dashboard** | Endpoints de telemetria para indicadores operacionais em tempo real |

---

## 🏗 Arquitetura

```
┌─────────────────┐     HTTP/JSON      ┌──────────────────────────────────────┐
│  Front-end Web  │ ◄────────────────► │                                      │
│  (React + Vite) │                    │         API Laravel (Backend)         │
└─────────────────┘                    │                                      │
                                       │  ┌─────────────┐  ┌──────────────┐  │
┌─────────────────┐     HTTP/JSON      │  │  Controllers │  │   Services   │  │
│   App Mobile    │ ◄────────────────► │  │  (HTTP Layer)│  │ (Biz Logic)  │  │
│ (React Native)  │                    │  └──────┬──────┘  └──────┬───────┘  │
└─────────────────┘                    │         │                │           │
                                       │  ┌──────▼──────────────▼───────┐   │
┌─────────────────┐     POST /api/     │  │        Queue / Jobs          │   │
│   ERP Cliente   │ ──────────────────►│  │  (Processamento Assíncrono)  │   │
└─────────────────┘   integration/*    │  └──────────────────────────────┘   │
                                       └─────────────────┬────────────────────┘
                                                         │
                                              ┌──────────▼──────────┐
                                              │    PostgreSQL 15     │
                                              │    (25 tabelas)      │
                                              └─────────────────────┘
```

### Padrões adotados

- **Service Layer Pattern** — lógica de negócio isolada dos controllers HTTP
- **Queue + Jobs** — processamento assíncrono para uploads e integrações pesadas
- **UUID como PK** — segurança e escalabilidade horizontal
- **TDD** — Feature Tests com PHPUnit cobrindo todos os fluxos críticos
- **Git Flow** + **Conventional Commits** + **CI/CD** via GitHub Actions

---

## 🗄 Banco de Dados

O esquema possui **25 tabelas** organizadas em 4 grupos funcionais:

```
┌─────────────────────────────────────────────────────────────────┐
│  ENTIDADES EXTERNAS (ERP)          ESTRUTURA DO SISTEMA         │
│  customers · destinations          users · sessions             │
│  carriers · vehicles · drivers     personal_access_tokens       │
│  docks                                                          │
├─────────────────────────────────────────────────────────────────┤
│  ENTIDADES OPERACIONAIS            AUDITORIA & RASTREABILIDADE  │
│  loading_orders (tabela central)   checklist_entries            │
│  order_items · packages            scan_logs · photos           │
│  products                          order_status_history         │
│                                    integration_logs             │
└─────────────────────────────────────────────────────────────────┘
```

🔗 [Diagrama ER completo no Google Drive](https://drive.google.com/file/d/1tXgLdh_Bqvkpw8cuLZTGaimXL2p3ZeQa/view?usp=share_link)

---

## 🚀 Instalação

### Pré-requisitos

- Docker e Docker Compose
- PHP 8.2+ e Composer (para desenvolvimento local sem Docker)

### Com Docker (recomendado)

```bash
# 1. Clone o repositório
git clone https://github.com/gabrielseffrin/back-expedisoft.git
cd back-expedisoft

# 2. Copie o arquivo de ambiente
cp .env.example .env

# 3. Suba os containers
docker compose up -d

# 4. Instale as dependências
docker compose exec app composer install

# 5. Gere a chave da aplicação
docker compose exec app php artisan key:generate

# 6. Execute as migrações
docker compose exec app php artisan migrate

# 7. (Opcional) Popule com dados de exemplo
docker compose exec app php artisan db:seed
```

A API estará disponível em `http://localhost:8000`.

### Variáveis de ambiente obrigatórias

```env
DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=expedisoft
DB_USERNAME=postgres
DB_PASSWORD=sua_senha

# Google Drive (para upload de fotos)
GOOGLE_DRIVE_CLIENT_ID=
GOOGLE_DRIVE_CLIENT_SECRET=
GOOGLE_DRIVE_REFRESH_TOKEN=
GOOGLE_DRIVE_FOLDER_ID=

# Token de integração ERP
ERP_INTEGRATION_TOKEN=seu_token_secreto
```

---

## 🔌 Endpoints de Integração ERP

A API expõe três rotas para receber dados de qualquer ERP via `POST`:

```
POST /api/integration/order    → Importa ordens de carregamento
POST /api/integration/user     → Sincroniza usuários/operadores
POST /api/integration/dock     → Cadastra docas do armazém
```

Todas as rotas requerem o header `Authorization: Bearer {ERP_INTEGRATION_TOKEN}`.

Exemplo de payload para ordem de carregamento:

```json
{
  "source_system": "SAP",
  "loadingOrder": {
    "external_id": "ORD-2026-001",
    "issue_date": "2026-01-15",
    "customer": { "external_id": "C001", "name": "Tech Store Brasil", "document": "12345678000100" },
    "destination": { "external_id": "D001", "name": "CD Curitiba", "city": "Curitiba", "state": "PR" },
    "carrier": { "external_id": "T001", "name": "Rapidão Trans" },
    "vehicle": { "external_id": "V001", "vehiclePlate": "ABC-1234" },
    "driver": { "external_id": "M001", "name": "João Silva" },
    "items": [
      {
        "product_sku": "TV-55-4K",
        "product_description": "Smart TV 55 pol 4K",
        "quantity": 10,
        "unit": "un",
        "packages": [
          { "unique_package_code": "PKG-TV-001-A", "quantity_in_package": 5 },
          { "unique_package_code": "PKG-TV-001-B", "quantity_in_package": 5 }
        ]
      }
    ]
  }
}
```

📄 Payload completo disponível em [`exemplo_payload_completo.json`](./exemplo_payload_completo.json)

---

## 🧪 Testes

O projeto adota **Test-Driven Development (TDD)** com PHPUnit. Os testes cobrem os fluxos críticos:

```bash
# Executar todos os testes
docker compose exec app php artisan test

# Executar uma suíte específica
docker compose exec app php artisan test --filter=CheckListEntryTest
```

| Suíte de Testes | O que valida |
|---|---|
| `AuthApiTest` | Autenticação e proteção de rotas (rejeita token inválido com HTTP 401) |
| `OrderIntegrationTest` | Ingestão de ordens via ERP — payloads válidos e inválidos |
| `DockIntegrationTest` | Ingestão de docas via ERP |
| `CheckListEntryTest` | Regra central: valida QR Code, bloqueia duplicatas e embarque cruzado |
| `PhotoUploadTest` | Recebimento de imagem binária e criação do registro `pending` |
| `UploadPhotoToDriveJobTest` | Job assíncrono de upload para o Google Drive |

---

## 📁 Estrutura do Projeto

```
back-expedisoft/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controllers HTTP (camada fina)
│   │   └── Requests/        # FormRequests com validação
│   ├── Services/            # Lógica de negócio (Service Layer)
│   ├── Jobs/                # Jobs assíncronos (ex: UploadPhotoToDriveJob)
│   └── Models/              # Eloquent Models
├── database/
│   ├── migrations/          # 25 tabelas com UUID
│   └── seeders/
├── routes/
│   └── api.php              # Rotas da API REST
├── tests/
│   └── Feature/             # Feature Tests (TDD)
├── docker/                  # Configurações Docker
├── Dockerfile
└── compose.yaml
```

---

## 🔗 Repositórios

| Repositório | Descrição |
|---|---|
| **[back-expedisoft](https://github.com/gabrielseffrin/back-expedisoft)** | ← você está aqui · API Laravel |
| **[front-expedisoft](https://github.com/gabrielseffrin/front-expedisoft)** | Plataforma web · React + TypeScript |
| **[app-expedisoft](https://github.com/gabrielseffrin/app-expedisoft)** | App mobile · React Native + Expo |

---

## 👨‍💻 Autor

**Gabriel Fernando Seffrin**
Tecnólogo em Sistemas para Internet — UTFPR Guarapuava (2026)
Orientador: Prof. Dr. Emerson André Fedechen

[![GitHub](https://img.shields.io/badge/GitHub-gabrielseffrin-181717?style=flat-square&logo=github)](https://github.com/gabrielseffrin)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-gabrielseffrin-0A66C2?style=flat-square&logo=linkedin)](https://www.linkedin.com/in/gabriel-seffrin-369952223?utm_source=share_via&utm_content=profile&utm_medium=member_android)
