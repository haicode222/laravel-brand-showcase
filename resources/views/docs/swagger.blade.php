<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HVL99 API Documentation — Swagger UI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5/swagger-ui.css">
    <style>
        body {
            margin: 0;
            background: #f9f8f5;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #111111;
        }
        .hvl-docs-header {
            background: #111111;
            color: #f9f8f5;
            border-bottom: 2px solid #c5a059;
            padding: 16px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .hvl-docs-header h1 {
            margin: 0;
            font-size: 16px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .hvl-docs-header p {
            margin: 4px 0 0;
            font-size: 12px;
            color: #d4cec3;
        }
        .hvl-docs-links {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .hvl-docs-links a {
            color: #f9f8f5;
            border: 1px solid #c5a059;
            padding: 6px 12px;
            font-size: 12px;
            text-decoration: none;
        }
        .hvl-docs-links a:hover {
            background: #c5a059;
            color: #111111;
        }
        #swagger-ui {
            max-width: 1280px;
            margin: 0 auto;
            padding: 16px 24px 48px;
        }
    </style>
</head>
<body>
    <header class="hvl-docs-header">
        <div>
            <h1>HVL99 Brand Showcase — RESTful API v1</h1>
            <p>Tài liệu OpenAPI 3.0.3 · Sanctum Bearer Token · Phân quyền RBAC</p>
        </div>
        <div class="hvl-docs-links">
            <a href="{{ asset('docs/openapi.yaml') }}" target="_blank" rel="noopener">Tải openapi.yaml</a>
            <a href="{{ route('client.home') }}">Trang chủ Guest</a>
        </div>
    </header>

    <div id="swagger-ui"></div>

    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            window.SwaggerUIBundle({
                url: '{{ asset('docs/openapi.yaml') }}',
                dom_id: '#swagger-ui',
                deepLinking: true,
                persistAuthorization: true,
                displayRequestDuration: true,
                docExpansion: 'list',
                filter: true,
            });
        });
    </script>
</body>
</html>
