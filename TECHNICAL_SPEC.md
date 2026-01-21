# Technical Spec

Semantic document search using OpenAI embeddings.

---

## Requirements

Basic features:
- Upload text documents
- Auto-generate embeddings
- Semantic search
- Ranked results
- Health check endpoint
- Web UI
- REST API
- CI/CD pipeline

Performance targets:
- <2s search latency
- 99.5% uptime
- Support 10K+ documents

---

## Architecture

Stack:
- Frontend: React 18 (Azure App Service)
- Backend: Laravel 10 / PHP 8.2 (Azure App Service)
- Database: PostgreSQL 15
- Embeddings: OpenAI API (text-embedding-ada-002, 1536 dims)
- CI/CD: GitHub Actions
- Containers: Docker + GHCR

Flow:
1. User uploads doc → stored in PostgreSQL + generate embedding via OpenAI
2. User searches → generate query embedding → cosine similarity → return top matches

---

## API

**Health Check**
```
GET /api/health
```
Returns `{"status": "healthy", "timestamp": "...", "version": "1.0.0"}`

**Upload Document**
```
POST /api/documents
{
  "title": "string",
  "content": "string"
}
```
Returns document with generated embedding.

**Search**
```
GET /api/search?q=query&limit=10
```
Returns top matches ranked by similarity score.

---

## Database

PostgreSQL table:

```sql
CREATE TABLE documents (
  id BIGSERIAL PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  embedding JSONB NOT NULL,  -- 1536-dim vector
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_documents_created_at ON documents(created_at DESC);
```

Embedding stored as JSON array (1536 floats from OpenAI).

---

## Deployment

GitHub Actions workflow:
1. Build Docker images → push to GHCR
2. Test backend (PHP tests + migrations)
3. Test frontend (npm build + tests)
4. Deploy to Azure (if main branch)
5. Health check

Triggers on push to `main` or `develop`.

---

## Infrastructure

Azure resources (B1 tier):
- App Service (backend): ~$13/mo
- App Service (frontend): ~$13/mo
- PostgreSQL Flexible Server (B1s): ~$50/mo
- GHCR: Free

Total: ~$76/mo + OpenAI costs (~$20-50/mo)

Current setup handles ~100 concurrent users, 10K documents.

---

## 8. Security Considerations

### 8.1 Current Security

| Aspect | Implementation |
|--------|-----------------|
| **API** | No authentication (internal network) |
| **Database** | PostgreSQL user/password |
| **Secrets** | Environment variables |
| **HTTPS** | Azure handles SSL/TLS |
| **CORS** | Currently open (*) |

### 8.2 Production Hardening (Phase 1)

```php
// TODO: Add authentication
- Azure AD integration
- JWT token validation
- API key management

// TODO: Add authorization
- Role-based access control (RBAC)
- Document ownership

// TODO: Enhance security
- Rate limiting
- Request validation
- Audit logging
- Encrypted secrets in Key Vault
```

---

## Monitoring

Health check: `GET /api/health`

Logs:
- Backend: Azure App Service logs
- Frontend: Browser console
- Database: PostgreSQL logs

Key metrics:
- API response time (<2s target)
- Error rate
- Uptime

---

## Performance

Targets:
- Document upload: <3s
- Search: <2s
- Page load: <2s

Actual performance is usually better than targets.

---

## Testing

Backend: `php artisan test`
Frontend: `npm test`

CI runs tests automatically on every push.

---


