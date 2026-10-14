#!/bin/bash
# start.sh — One-click launcher for TUKU POS (MySQL + PHP Web Server)

set -e
PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_DIR"

echo "=========================================="
echo "    Starting Toko Kopi TUKU POS System    "
echo "=========================================="

# 1. Check & Start MySQL Database
MYSQL_DIR="/tmp/mysql_data"
MYSQL_SOCK="$MYSQL_DIR/mysql.sock"

if [ ! -d "$MYSQL_DIR" ]; then
    echo "[1/3] Initializing local MySQL database..."
    mkdir -p "$MYSQL_DIR"
    mysqld --initialize-insecure --datadir="$MYSQL_DIR" --log-error="$MYSQL_DIR/init.log"
    
    echo "[1/3] Starting MySQL server on port 3307..."
    mysqld --datadir="$MYSQL_DIR" --socket="$MYSQL_SOCK" --port=3307 --mysqlx=0 --log-error="$MYSQL_DIR/error.log" --pid-file="$MYSQL_DIR/mysql.pid" &
    sleep 3
    
    echo "[2/3] Importing tables and menu data..."
    mysql --socket="$MYSQL_SOCK" -u root < database/schema.sql
    mysql --socket="$MYSQL_SOCK" -u root < database/seed.sql
    
    # Sync passwords
    php -r '
    require "app/Core/Database.php";
    $db = App\Core\Database::getConnection();
    $hash = password_hash("admin123", PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE users SET password_hash = :hash WHERE username IN (\x27admin\x27, \x27kasir\x27)");
    $stmt->execute(["hash" => $hash]);
    '
else
    # Check if mysqld is already running
    if ! mysql --socket="$MYSQL_SOCK" -u root -e "SELECT 1;" >/dev/null 2>&1; then
        echo "[1/3] Starting existing MySQL server on port 3307..."
        mysqld --datadir="$MYSQL_DIR" --socket="$MYSQL_SOCK" --port=3307 --mysqlx=0 --log-error="$MYSQL_DIR/error.log" --pid-file="$MYSQL_DIR/mysql.pid" &
        sleep 2
    else
        echo "[1/3] MySQL server is already active."
    fi
fi

# 2. Ensure PHP sessions directory exists
mkdir -p /tmp/php_sessions

# 3. Start PHP built-in web server
echo "[3/3] Launching PHP Development Server on http://127.0.0.1:8000..."
echo "---------------------------------------------------------"
echo "👉 Open your browser at: http://127.0.0.1:8000/login"
echo "👉 Cashier login: username 'kasir' | password 'kasir123'"
echo "👉 Admin login:   username 'admin' | password 'admin123'"
echo "---------------------------------------------------------"
echo "Press Ctrl+C to stop the server."

php -S 127.0.0.1:8000 -t public

