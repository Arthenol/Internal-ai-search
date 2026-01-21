# AI Document Search

Semantic document search using OpenAI embeddings.

---

## Contents

- [AI Document Search](#ai-document-search)
  - [Contents](#contents)
  - [Overview](#overview)
  - [Tech Stack](#tech-stack)
  - [How it Works](#how-it-works)
  - [API Endpoints](#api-endpoints)
    - [Health Check](#health-check)
    - [Upload Document](#upload-document)
    - [Search](#search)
  - [Getting Started](#getting-started)
    - [Local Dev (without Docker)](#local-dev-without-docker)
  - [Deployment](#deployment)
  - [Notes](#notes)

---

## Overview

Search tool for documents using semantic search (OpenAI embeddings). Finds relevant documents based on meaning, not just keywords.

Basically you can ask "how do I configure the payment gateway?" and it'll find related docs even if they don't contain those exact words.

Features:
- Upload documents
- Semantic search
- React UI
- Dockerized
- CI/CD to Azure

---

## Tech Stack

| Component | Technology |
|-----------|-----------|
| **Backend** | PHP 8.2 + Laravel 10 |
| **Frontend** | React 18 + Bootstrap 5 |
| **Database** | PostgreSQL 15 |
| **NLP/Embeddings** | OpenAI API (text-embedding-ada-002) |
| **Containerization** | Docker + Docker Compose |
| **Orchestration** | Azure App Service |
| **CI/CD** | GitHub Actions |
| **Container Registry** | GitHub Container Registry (GHCR) |
| **Monitoring** | Azure Application Insights (optional) |

---

## How it Works

1. Upload document → stored in PostgreSQL + generate embedding via OpenAI
2. Search query → generate query embedding → calculate cosine similarity → return top matches

Using text-embedding-ada-002 (1536 dimensions).

---

## API Endpoints

### Health Check
```http
GET /api/health
```

**Response:**
```json
{
  "status": "healthy",
  "timestamp": "2024-12-24T12:00:00Z",
  "version": "1.0.0"
}
```

---

### Upload Document
```http
POST /api/documents
Content-Type: application/json
```

**Request Body:**
```json
{
  "title": "API Documentation",
  "content": "This document contains..."
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "API Documentation",
    "content": "This document contains...",
    "embedding": [0.001, -0.045, ...],
    "created_at": "2024-12-24T12:00:00Z"
  },
  "message": "Document uploaded successfully"
}
```

**Error Handling:**
- `400`: Missing required fields
- `500`: Embedding generation failed

---

### Search
```http
GET /api/search?q=how%20to%20configure%20payment
```

**Query Parameters:**
- `q` (required): Search query string

**Response:**
```json
{
  "success": true,
  "query": "how to configure payment",
  "results": [
    {
      "id": 1,
      "title": "Payment Gateway Setup",
      "content": "To configure the payment gateway, first...",
      "similarity": 0.92
    },
    {
      "id": 3,
      "title": "Billing Configuration",
      "content": "The billing system uses Stripe API...",
      "similarity": 0.78
    }
  ],
  "count": 2
}
```

**Notes:**
- Results filtered by similarity > 0.3 (30%)
- Max 10 results returned
- Sorted by relevance (highest first)

---

## Getting Started

Requirements:
- Docker & Docker Compose
- OpenAI API Key

```bash
git clone <repo>
cd internal-ai-search

# Add your OpenAI key to backend/.env
# OPENAI_API_KEY=sk-...

docker-compose up -d
docker-compose exec backend php artisan migrate

# Frontend: http://localhost:3000
# Backend: http://localhost:8000
```

---

### Local Dev (without Docker)

Backend:
```bash
cd backend
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

Frontend:
```bash
cd frontend
npm install
npm start
```

---

## Deployment

GitHub Actions workflow (`.github/workflows/deploy.yml`):

1. Build Docker images
2. Run tests
3. Push to GitHub Container Registry
4. Deploy to Azure App Service
5. Health check

Needs these secrets:
- `AZURE_CREDENTIALS`
- `OPENAI_API_KEY`

Azure setup is in the GitHub Actions workflow. Resource group: `ai-search-rg`.

---

## Notes

- No auth yet (internal use only)
- Using OpenAI API (costs ~$0.0001 per document)
- Similarity threshold is 0.3
- Could add Redis caching later
