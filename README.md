dispatch kegerface
=========

Based on the original kegerface project! This is my spin on it for my setup; changed some coloration and working on better mobile optimization for QR code scanning. If you have tips or want to contribute, feel free to drop me a line!

## Features

- **Responsive Design**: Optimized for mobile, tablet, and desktop viewing
- **Dynamic Tap Management**: Automatically hides inactive taps - no more manual commenting!
- **Environment Variable Configuration**: Configure Google Sheets URL via environment variables

## Tap Management

To control which taps are visible, simply update your Google Sheets CSV:
- **Active taps**: Use actual beer names (e.g., "Gone Fiddlin'", "Golden Lager")
- **Inactive taps**: Set the beer name to "BeerName" (the placeholder) and that tap will be automatically hidden

No more manually commenting out taps in the code!

## Google Sheets CSV Format

The CSV should have the following columns:
1. BeerNum (Beer1, Beer2, etc.)
2. BeerName (actual name or "BeerName" for inactive)
3. Style
4. Brewery
5. ABV
6. IBU
7. SRM
8. Status (Left, Center, Right, Request, etc.)
9. BeerNameL (BeerName or BeerNameL for long names)

**Note**: If you have a long beer name, change the final value from "BeerName" to "BeerNameL" and it will format correctly for 2 lines.

## Setup

### Environment Variables

The Google Sheets CSV URL can be configured via environment variable:
- `BEERS_CSV_URL`: Your Google Sheets CSV export URL (defaults to example URL if not set)

Set via:
- Apache environment variable (e.g., in `/etc/apache2/envvars` or virtual host config)
- System environment variable
- PHP configuration

### Running with Apache

1. Ensure PHP and Apache are installed
2. Set the `BEERS_CSV_URL` environment variable (optional, defaults to example URL)
3. Place files in your web root (e.g., `/var/www/html`)
4. Access via your web server

### Testing Locally

You can test locally using PHP's built-in server:

```bash
# Set environment variable if needed
export BEERS_CSV_URL="your-google-sheets-url-here"

# Start PHP server
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.

## Mobile Optimization

The site now automatically adapts to different screen sizes:
- **Mobile**: Single column layout, optimized font sizes
- **Tablet**: Flexible multi-column layout  
- **Desktop**: Full-width optimized layout with proper column alignment
