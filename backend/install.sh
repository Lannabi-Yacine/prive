#!/bin/bash

echo "=================================="
echo "Privé by Fennacs - API Installation"
echo "=================================="
echo ""

# Check if composer is installed
if ! command -v composer &> /dev/null
then
    echo "❌ Composer is not installed. Please install Composer first."
    echo "Visit: https://getcomposer.org/download/"
    exit 1
fi

echo "✅ Composer found"

# Check if PHP is installed
if ! command -v php &> /dev/null
then
    echo "❌ PHP is not installed. Please install PHP 8.1 or higher."
    exit 1
fi

PHP_VERSION=$(php -r "echo PHP_VERSION;")
echo "✅ PHP $PHP_VERSION found"

# Install dependencies
echo ""
echo "📦 Installing Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader

if [ $? -ne 0 ]; then
    echo "❌ Failed to install dependencies"
    exit 1
fi

echo "✅ Dependencies installed"

# Copy .env file
if [ ! -f .env ]; then
    echo ""
    echo "📝 Creating .env file..."
    cp .env.example .env
    echo "✅ .env file created"
else
    echo "⚠️  .env file already exists, skipping..."
fi

# Generate application key
echo ""
echo "🔑 Generating application key..."
php artisan key:generate

echo ""
echo "=================================="
echo "Installation Complete! ✅"
echo "=================================="
echo ""
echo "Next steps:"
echo ""
echo "1. Configure your .env file:"
echo "   - Database credentials"
echo "   - Firebase credentials path"
echo ""
echo "2. Place Firebase credentials:"
echo "   cp /path/to/firebase-credentials.json storage/app/firebase-credentials.json"
echo ""
echo "3. Run migrations:"
echo "   php artisan migrate"
echo ""
echo "4. Start development server:"
echo "   php artisan serve"
echo ""
echo "📚 Full documentation: README.md"
echo "🚀 Setup guide: SETUP_GUIDE.md"
echo "📡 API docs: API_DOCUMENTATION.md"
echo ""
