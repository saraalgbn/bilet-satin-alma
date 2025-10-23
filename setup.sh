#!/bin/bash

# Bus Tickets - Setup Script
echo "🚌 Setting up Bus Tickets..."

if ! command -v docker &> /dev/null; then
    echo "❌ Docker is not installed. Please install Docker first."
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

# Create necessary directories with proper permissions
echo "📁 Creating directories..."
mkdir -p database
mkdir -p tickets
chmod 777 database
chmod 777 tickets

# Build and start the application
echo "🔨 Building Docker container..."
docker-compose build

echo "🚀 Starting the application..."
docker-compose up -d

# Wait a moment for the container to start
sleep 5

# Check if the container is running
if docker-compose ps | grep -q "Up"; then
    echo ""
    echo "✅ Bus Tickets is now running!"
    echo ""
    echo "🌐 Access the application at: http://localhost:8080"
    echo ""
    echo "🔑 Demo Accounts:"
    echo "   Admin:        admin / admin123"
    echo "   Company Admin: metro_admin / company123"
    echo "   User:         testuser / user123"
    echo ""
    echo "📋 Commands:"
    echo "   View logs:    docker-compose logs"
    echo "   Stop app:     docker-compose down"
    echo "   Restart:      docker-compose restart"
    echo ""
else
    echo "❌ Failed to start the application. Check the logs:"
    docker-compose logs
fi