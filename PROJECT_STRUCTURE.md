# Project Structure

## Directory Layout

```
internal-ai-search/
├── README.md
├── QUICKSTART.md
├── .gitignore
├── deploy.sh
├── docker-compose.yml
│
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── DocumentController.php
│   │   │   └── HealthController.php
│   │   ├── Models/
│   │   │   └── Document.php
│   │   └── Services/
│   │       └── EmbeddingService.php
│   ├── database/migrations/
│   ├── config/
│   ├── routes/api.php
│   └── composer.json
│
├── frontend/               # React app
│   ├── src/
│   │   ├── components/
│   │   │   ├── DocumentUpload.js
│   │   │   ├── SearchBar.js
│   │   │   └── ResultsList.js
│   │   ├── App.js
│   │   └── index.js
│   ├── public/
│   └── package.json
│
└── docker/
    ├── Dockerfile.backend
    └── Dockerfile.frontend
```

## Key Components

### Backend (Laravel)

**DocumentController.php**
- `POST /api/documents` - upload doc, generate embedding, save to DB
- `GET /api/search?q=` - search using cosine similarity

**EmbeddingService.php**
- Calls OpenAI API for embeddings
- Calculates cosine similarity between vectors

**Document Model**
- Fields: id, title, content, embedding (json), timestamps

### Frontend (React)

**App.js** - main component, manages state
**DocumentUpload.js** - form for uploading docs
**SearchBar.js** - search input
**ResultsList.js** - displays results with similarity scores

## API Endpoints

- `POST /api/documents` - upload document
- `GET /api/search?q=query` - semantic search
- `GET /api/health` - health check

## Database

PostgreSQL table `documents`:
```
id, title, content, embedding (json array), created_at, updated_at
```

## Docker Setup

3 services in docker-compose:
- db (postgres:15)
- backend (php 8.2 + laravel)
- frontend (node 18 + react)

Backend runs on :8000, frontend on :3000

## Data Flow

Upload:
```
User → Form → POST /api/documents → generate embedding → save to DB
```

Search:
```
User → Query → generate query embedding → calculate similarity for all docs → return top 10
```
