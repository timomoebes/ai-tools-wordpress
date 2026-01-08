FROM wordpress:latest

# Install wp-cli and mysql client
RUN curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar && \
    chmod +x wp-cli.phar && \
    mv wp-cli.phar /usr/local/bin/wp && \
    echo '#!/bin/bash' > /usr/local/bin/wp-cli && \
    echo 'wp "$@" --allow-root --path=/var/www/html' >> /usr/local/bin/wp-cli && \
    chmod +x /usr/local/bin/wp-cli && \
    apt-get update && \
    apt-get install -y default-mysql-client && \
    rm -rf /var/lib/apt/lists/*
