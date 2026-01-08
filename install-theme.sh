#!/bin/bash

# Script to install the AI Tools Directory theme into WordPress Docker container

echo "🚀 Installing AI Tools Directory Theme..."

# Check if Docker container is running
if ! docker ps | grep -q wordpress_app; then
    echo "❌ Error: WordPress container 'wordpress_app' is not running."
    echo "   Please start it with: docker-compose up -d"
    exit 1
fi

# Copy theme to WordPress
echo "📦 Copying theme files..."
docker cp themes/ai-tools-directory wordpress_app:/var/www/html/wp-content/themes/

# Copy JSON file to theme directory (optional, for easier access)
echo "📄 Copying ai-tools.json to theme directory..."
docker cp ai-tools.json wordpress_app:/var/www/html/wp-content/themes/ai-tools-directory/ 2>/dev/null || echo "   (ai-tools.json not found in root, skipping...)"

# Set proper permissions
echo "🔐 Setting permissions..."
docker exec wordpress_app chown -R www-data:www-data /var/www/html/wp-content/themes/ai-tools-directory
docker exec wordpress_app chmod -R 755 /var/www/html/wp-content/themes/ai-tools-directory

echo "✅ Theme installed successfully!"
echo ""
echo "📝 Next steps:"
echo "   1. Go to WordPress Admin: http://localhost:8000/wp-admin"
echo "   2. Navigate to: Appearance → Themes"
echo "   3. Find 'AI Tools Directory' and click 'Activate'"
echo ""
echo "🎨 Your stunning AI Tools Directory homepage is ready!"
