# Quick Start

## Directory Structure

```
internal-ai-search/
├── backend/                    # Laravel API (PHP 8.2)
│   ├── app/
│   │   ├── Http/Controllers/  # API endpoints
│   │   ├── Models/            # Data models
│   │   └── Services/          # Business logic
│   ├── database/
│   │   └── migrations/        # Schema
│   ├── routes/
│   │   └── api.php           # API routes
│   ├── config/               # Configuration
│   └── composer.json         # PHP dependencies
│
├── frontend/                  # React SPA (Node 18)
│   ├── src/
│   │   ├── components/       # React components
│   │   ├── App.js           # Main component
│   │   └── App.css          # Styling
│   ├── public/
│   │   └── index.html       # HTML template
│   ├── package.json         # JS dependencies
│   └── .gitignore
│
├── docker/                    # Container definitions
│   ├── Dockerfile.backend    # PHP/Laravel image
│   └── Dockerfile.frontend   # Node/React image
│
├── .github/
│   └── workflows/
│       └── deploy.yml       # CI/CD pipeline
│
├── docker-compose.yml       # Local dev setup
├── README.md               # Full documentation
├── QUICKSTART.md           # This file
└── .gitignore

```

## Quick Commands

### Local Development (Docker)
```bash
# Start all services
docker-compose up -d

# View logs
docker-compose logs -f backend
docker-compose logs -f frontend

# Stop services
docker-compose down

# Run migrations
docker-compose exec backend php artisan migrate
```

### Backend Only
```bash
cd backend
composer install
php artisan migrate
php artisan serve
# Visit http://localhost:8000/api/health
```

### Frontend Only
```bash
cd frontend
npm install
npm start
# Visit http://localhost:3000
```

## Important Files

| File | Purpose |
|------|---------|
| `backend/routes/api.php` | API endpoints |
| `backend/app/Services/EmbeddingService.php` | OpenAI integration |
| `frontend/src/App.js` | Main React component |
| `.github/workflows/deploy.yml` | CI/CD config |
| `docker-compose.yml` | Local dev environment |

## API Endpoints

- `POST /api/documents` - Upload document
- `GET /api/search?q=query` - Semantic search
- `GET /api/health` - Health check

## Environment Variables

**Backend (.env):**
```
DB_HOST=db
DB_DATABASE=aisearch
DB_USERNAME=postgres
DB_PASSWORD=postgres
OPENAI_API_KEY=sk-your-key
```

**Frontend (automatic):**
```
REACT_APP_API_URL=http://localhost:8000/api
```

## Deployment

1. Push to `main` branch
2. GitHub Actions triggers automatically
3. Runs tests and builds Docker images
4. Deploys to Azure App Service
5. Health check validates deployment

## Troubleshooting

**Docker containers won't start:**
```bash
docker-compose down -v  # Remove volumes
docker-compose up -d    # Restart
```

**Database connection error:**
```bash
docker-compose exec backend php artisan migrate
```

**Port already in use:**
```bash
# Change ports in docker-compose.yml
# Or kill existing process
lsof -i :8000  # Find process
kill -9 <PID>  # Kill it
```

## Notes

- Search results get cached to avoid re-embedding
- DB has index on `created_at`
- Results show first 200 chars only
- TODO: batch uploads

## Testing

**Backend:**
```bash
cd backend
php artisan test
```

**Frontend:**
```bash
cd frontend
npm test
```

---

See [README.md](README.md) for more details.
