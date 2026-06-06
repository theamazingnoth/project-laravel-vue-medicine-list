FROM dunglas/frankenphp

# Install the PDO MySQL extension
RUN install-php-extensions pdo_mysql

# Set the server name (e.g., localhost or your domain)
ENV SERVER_NAME=:80

