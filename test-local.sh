#!/bin/bash
# Simple local testing script using PHP's built-in server
# This allows you to test without Apache

echo "Starting local PHP server for testing..."
echo ""
echo "Access the site at: http://localhost:8000"
echo ""
echo "To set a custom Google Sheets URL, run:"
echo "  export BEERS_CSV_URL='your-url-here'"
echo "  ./test-local.sh"
echo ""
echo "Press Ctrl+C to stop"
echo ""

# Change to script directory
cd "$(dirname "$0")"

# Start PHP built-in server
php -S localhost:8000
