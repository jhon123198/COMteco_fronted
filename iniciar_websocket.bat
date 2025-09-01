@echo off
REM Script para iniciar el servidor WebSocket
REM Ejecutar este archivo como administrador

echo Iniciando servidor WebSocket SCADA ESP32...
echo ---------------------------------------

cd c:\xampp\htdocs\ESCADA_ESP32\ws
start "WebSocket Server" php ws_server.php

echo WebSocket iniciado en segundo plano
echo Para ver los registros, consulte la ventana de terminal abierta

pause
