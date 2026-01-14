# Google Maps API Configuration

## Overview

The Art Practical site uses Google Maps for location-based features. The API key is now loaded from a JavaScript configuration object rather than being hardcoded in the source code.

## Configuration

### 1. Set up the configuration in your HTML template

Add the following script block in your site's `<head>` section, **before** `jquery.main.js` is loaded:

```html
<script>
window.AP_CONFIG = {
    googleMapsApiKey: 'YOUR_GOOGLE_MAPS_API_KEY_HERE'
};
</script>
```

### 2. Using environment variables (recommended for production)

For better security, load the key from an environment variable in your PHP template:

```php
<script>
window.AP_CONFIG = {
    googleMapsApiKey: '<?php echo getenv("GOOGLE_MAPS_API_KEY"); ?>'
};
</script>
```

Then set the environment variable on your server:

```bash
# Add to /etc/environment, ~/.bashrc, or your web server config
export GOOGLE_MAPS_API_KEY="your-api-key-here"
```

For Apache, add to your virtual host or `.htaccess`:
```apache
SetEnv GOOGLE_MAPS_API_KEY "your-api-key-here"
```

For Nginx with PHP-FPM, add to your fastcgi_params:
```nginx
fastcgi_param GOOGLE_MAPS_API_KEY "your-api-key-here";
```

## Creating a New Google Maps API Key

1. Go to [Google Cloud Console](https://console.cloud.google.com/apis/credentials)
2. Create a new project or select existing one
3. Enable the **Maps JavaScript API**
4. Create credentials → API Key
5. **Restrict the key** (important for security):
   - Application restrictions: HTTP referrers
   - Add your domains:
     - `https://www.artpractical.org/*`
     - `https://artpractical.org/*`
     - `http://localhost/*` (for development)

## File Changed

- `artpractical.com/html/assets/js/jquery.main.js` - The `loadGoogleMapsService()` function now reads the API key from `window.AP_CONFIG.googleMapsApiKey` instead of having it hardcoded.

## Troubleshooting

If Google Maps features aren't working, check the browser console for:
- `"Google Maps API key not configured"` - The AP_CONFIG object is missing or the key isn't set
- Google API errors - The key may be invalid or improperly restricted

---

*Last updated: January 2026*
