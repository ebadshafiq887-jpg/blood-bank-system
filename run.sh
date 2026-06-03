#!/bin/bash
# Start the Blood Bank dev server on http://localhost:8000
cd "$(dirname "$0")"
PHP=/opt/homebrew/bin/php
[ -x "$PHP" ] || PHP=$(command -v php) || { echo "PHP not found"; exit 1; }

# Initialise DB + seed if missing
if [ ! -f data/blood_bank.sqlite ]; then
    "$PHP" seed.php
fi

echo "→ Open http://localhost:8000"
echo "  Admin: admin@bloodbank.com / admin123"
echo "  Demo donor: ali@example.com / donor123"
exec "$PHP" -S localhost:8000 -t .
