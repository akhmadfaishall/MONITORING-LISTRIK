#!/bin/sh
# Proyek PTI 2026 - Monitoring Listrik & Keamanan Lingkungan F3
# Entrypoint Startup: Auto-Migrate, FastMCP Server, Auto-Restart MQTT Listener, Web Server

# 1. Jalankan migrasi database
echo "[ENTRYPOINT] Menjalankan migrasi database..."
php artisan migrate --force

# 2. Jalankan Python FastMCP server di background
echo "[ENTRYPOINT] Menjalankan FastMCP Server..."
python3 ml/mcp_server.py --sse &

# 3. Jalankan MQTT Listener di background dengan auto-restart jika terputus
echo "[ENTRYPOINT] Menjalankan MQTT Listener..."
(
    while true; do
        echo "[MQTT-WORKER] Memulai mqtt:listen..."
        php artisan mqtt:listen
        echo "[MQTT-WORKER] mqtt:listen terhenti, mencoba ulang dalam 5 detik..."
        sleep 5
    done
) &

# 4. Jalankan Web Server Laravel di foreground
echo "[ENTRYPOINT] Menjalankan Web Server di port ${PORT:-8000}..."
exec php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
