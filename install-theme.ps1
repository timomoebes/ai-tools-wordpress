# PowerShell script to install the AI Tools Directory theme into WordPress Docker container

Write-Host "🚀 Installing AI Tools Directory Theme..." -ForegroundColor Cyan

# Check if Docker container is running
$containerRunning = docker ps --filter "name=wordpress_app" --format "{{.Names}}"
if (-not $containerRunning) {
    Write-Host "❌ Error: WordPress container 'wordpress_app' is not running." -ForegroundColor Red
    Write-Host "   Please start it with: docker-compose up -d" -ForegroundColor Yellow
    exit 1
}

# Copy theme to WordPress
Write-Host "📦 Copying theme files..." -ForegroundColor Yellow
docker cp themes/ai-tools-directory wordpress_app:/var/www/html/wp-content/themes/

# Copy JSON file to theme directory (optional, for easier access)
Write-Host "📄 Copying ai-tools.json to theme directory..." -ForegroundColor Yellow
if (Test-Path "ai-tools.json") {
    docker cp ai-tools.json wordpress_app:/var/www/html/wp-content/themes/ai-tools-directory/
} else {
    Write-Host "   (ai-tools.json not found in root, skipping...)" -ForegroundColor Gray
}

# Set proper permissions
Write-Host "🔐 Setting permissions..." -ForegroundColor Yellow
docker exec wordpress_app chown -R www-data:www-data /var/www/html/wp-content/themes/ai-tools-directory
docker exec wordpress_app chmod -R 755 /var/www/html/wp-content/themes/ai-tools-directory

Write-Host "✅ Theme installed successfully!" -ForegroundColor Green
Write-Host ""
Write-Host "📝 Next steps:" -ForegroundColor Cyan
Write-Host "   1. Go to WordPress Admin: http://localhost:8000/wp-admin" -ForegroundColor White
Write-Host "   2. Navigate to: Appearance → Themes" -ForegroundColor White
Write-Host "   3. Find 'AI Tools Directory' and click 'Activate'" -ForegroundColor White
Write-Host ""
Write-Host "🎨 Your stunning AI Tools Directory homepage is ready!" -ForegroundColor Green
