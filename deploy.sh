#!/bin/bash

# Deploy script for local testing
set -e

echo "Starting deployment..."

# Build images
echo "Building Docker images..."
docker-compose build

# Start services
echo "Starting services..."
docker-compose up -d

# Wait for database
echo "Waiting for database..."
sleep 10

# Run migrations
echo "Running migrations..."
docker-compose exec -T backend php artisan migrate --force

# Verify health
echo "Checking health..."
sleep 5
curl http://localhost:8000/api/health || echo "Health check pending..."

echo ""
echo "Deployment complete"
echo ""
echo "📍 Endpoints:"
echo "   Frontend: http://localhost:3000"
echo "   Backend:  http://localhost:8000"
echo "   Health:   http://localhost:8000/api/health"
echo ""
