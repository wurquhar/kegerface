#!/bin/bash
# Local testing: PHP built-in server, reachable on this machine and on your local network
# Use the network URL on your phone (e.g. http://yourhost.local:8000) to test mobile layout

cd "$(dirname "$0")"

PORT=8000

echo "Starting PHP server (port $PORT)..."
echo ""
echo "  On this computer:  http://localhost:$PORT"
echo ""

# Prefer hostname for .local (works on macOS/Linux with mDNS)
HOSTNAME=$(hostname -s 2>/dev/null || hostname)
# Primary local IP (skip loopback and common non-routable)
LOCAL_IP=$(hostname -I 2>/dev/null | awk '{print $1}')
if [ -z "$LOCAL_IP" ]; then
	LOCAL_IP=$(ip -4 route get 8.8.8.8 2>/dev/null | grep -oP 'src \K\S+')
fi
if [ -z "$LOCAL_IP" ]; then
	LOCAL_IP=$(ifconfig 2>/dev/null | grep "inet " | grep -v 127.0.0.1 | awk '{print $2}' | head -1)
fi

if [ -n "$LOCAL_IP" ]; then
	echo "  On your phone (same Wi‑Fi):"
	echo "    http://$LOCAL_IP:$PORT"
	if [ -n "$HOSTNAME" ]; then
		echo "    or  http://${HOSTNAME}.local:$PORT   (if .local works on your network)"
	fi
	echo ""
fi

echo "  Custom Google Sheets URL:  export BEERS_CSV_URL='...'  then run this script again"
echo ""
echo "Press Ctrl+C to stop"
echo ""

php -S 0.0.0.0:$PORT
