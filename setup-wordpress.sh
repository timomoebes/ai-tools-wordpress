#!/bin/bash

# Wait for database to be ready using MySQL client
echo "Waiting for database connection..."
for i in {1..30}; do
  if mysql -h db -u wordpress -pwordpress -e "SELECT 1" wordpress 2>/dev/null; then
    echo "Database is ready!"
    break
  fi
  echo "Attempt $i/30: Database not ready yet..."
  sleep 2
done

# Check if WordPress is already installed
if ! wp core is-installed --allow-root --path=/var/www/html 2>/dev/null; then
  echo "Installing WordPress..."
  wp core install \
    --url=http://localhost:8000 \
    --title="AI Tools Directory" \
    --admin_user=admin \
    --admin_password=admin \
    --admin_email=admin@example.com \
    --allow-root \
    --path=/var/www/html
  
  if [ $? -eq 0 ]; then
    echo "WordPress installed successfully!"
    echo "Username: admin"
    echo "Password: admin"
  else
    echo "WordPress installation failed. It may already be installed."
  fi
else
  echo "WordPress is already installed."
fi

echo "WordPress setup complete!"
