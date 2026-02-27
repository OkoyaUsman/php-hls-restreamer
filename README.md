# PHP HLS Restreamer

A PHP-based HTTP Live Streaming (HLS) proxy/restreamer that allows you to proxy HLS streams through your own server. This tool fetches m3u8 playlists and .ts video segments from a source server and serves them through your domain, with URL obfuscation and referrer protection.

## Features

- 🔄 **HLS Stream Proxying**: Proxy m3u8 playlists and .ts video segments
- 🔒 **URL Obfuscation**: Encodes stream URLs to hide the original source
- 🛡️ **Referrer Protection**: Restricts access based on HTTP referrer headers
- 🔧 **Custom Headers**: Sends custom Origin, Referer, and User-Agent headers to bypass restrictions
- ⚡ **Streaming Support**: Handles streaming responses efficiently without buffering entire files

## Requirements

- PHP 7.0 or higher
- Apache web server with mod_rewrite enabled
- cURL extension enabled
- SSL support (for HTTPS streams)

## Installation

1. Clone this repository:
   ```bash
   git clone https://github.com/okoyausman/php-hls-restreamer.git
   cd php-hls-restreamer
   ```

2. Copy `htaccess.txt` to `.htaccess`:
   ```bash
   cp htaccess.txt .htaccess
   ```

3. Edit `server.php` and update the following configuration:
   - `$baseURL`: Your server's base URL (e.g., `https://your-site.com/`)
   - `$headers`: Custom headers including Origin and Referer from the stream source domain

4. Edit `.htaccess` and update the referrer check:
   - Replace `your-site.com` with your actual domain in the referrer conditions

## Configuration

### server.php

Update these variables in `server.php`:

```php
$baseURL = "https://your-site.com/";
$headers = array(
    'Origin: https://source-domain.com',
    'Referer: https://source-domain.com/',
    'User-Agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
);
```

### .htaccess

Update the referrer domain in `.htaccess`:

```apache
RewriteCond %{HTTP_REFERER} !^https://(www\.)?your-site.com[NC] 
RewriteCond %{HTTP_REFERER} !^https://(www\.)?your-site.com.*$ [NC]
```

## Usage

### Encoding a Stream URL

To use the restreamer, you need to encode the original m3u8 URL. The encoding uses double-reversed base64 encoding:

```php
function encodeStreamURL($url){
    return strrev(base64_encode(strrev(trim($url))));
}
```

### Accessing Streams

Once configured, access streams using the following format:

```
https://your-site.com/ENCODED_M3U8_URL.m3u8
```

Where:
- `ENCODED_M3U8_URL` is the encoded version of the original m3u8 URL

The server will:
1. Decode the m3u8 URL
2. Fetch the playlist from the source
3. Rewrite all .ts segment URLs to point back to your server
4. Serve the modified playlist

## How It Works

1. **Request Handling**: The `.htaccess` file routes `.m3u8` requests to `server.php`
2. **URL Decoding**: The encoded m3u8 URL is decoded to get the original source URL
3. **Playlist Fetching**: The server fetches the m3u8 playlist from the source with custom headers
4. **URL Rewriting**: All `.ts` segment URLs in the playlist are rewritten to point to your proxy server
5. **Segment Proxying**: When a `.ts` segment is requested, it's fetched from the source and streamed to the client

## Security Features

- **Referrer Protection**: Only allows requests from specified domains
- **URL Obfuscation**: Original stream URLs are encoded to prevent direct access
- **Access Control**: Requires `m3u8` or `ts` parameters for requests

## Limitations

- Requires Apache with mod_rewrite (not compatible with Nginx without configuration)
- SSL verification is disabled (for development/testing purposes)
- Referrer protection can be bypassed if referrer headers are spoofed

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Author

**Okoya Usman**

Copyright (c) 2026 Okoya Usman

## Disclaimer

This tool is provided for educational and legitimate use cases only. Ensure you have proper authorization to proxy the streams you're using this tool with. Respect copyright laws and terms of service of the source streaming services.

## Contributing

Contributions, issues, and feature requests are welcome! Feel free to check the [issues page](https://github.com/okoyausman/php-hls-restreamer/issues).

## Support

If you encounter any issues or have questions, please open an issue on GitHub.