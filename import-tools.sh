#!/bin/bash

# Script to import AI tools into WordPress using WP-CLI

echo "Importing AI tools into WordPress..."

# Check if JSON file exists
if [ ! -f "ai-tools.json" ]; then
    echo "Error: ai-tools.json not found!"
    exit 1
fi

# Run the import script using WP-CLI
docker exec wordpress_app wp eval-file /var/www/html/import-ai-tools.php --allow-root --path=/var/www/html

echo "Import completed!"
