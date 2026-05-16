<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat API - 聊天后端接口</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 2.5em;
            text-align: center;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
        }
        
        .status {
            background: #10b981;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 500;
        }
        
        .api-section {
            margin-bottom: 30px;
        }
        
        .api-section h2 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.5em;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .endpoint {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        
        .endpoint h3 {
            color: #333;
            margin-bottom: 8px;
            font-size: 1.2em;
        }
        
        .endpoint code {
            background: #e9ecef;
            padding: 3px 8px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            color: #d63384;
        }
        
        .endpoint p {
            color: #666;
            margin-top: 8px;
            line-height: 1.6;
        }
        
        .method {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 3px;
            font-weight: 600;
            font-size: 0.85em;
            margin-right: 10px;
        }
        
        .method.post {
            background: #3b82f6;
            color: white;
        }
        
        .method.get {
            background: #10b981;
            color: white;
        }
        
        .info-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 5px;
            padding: 15px;
            margin-top: 20px;
        }
        
        .info-box strong {
            color: #856404;
        }
        
        .server-info {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
            text-align: center;
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Chat API</h1>
        <p class="subtitle">聊天系统后端接口文档</p>
        
        <div class="status">
            ✅ 服务运行正常 | PHP <?php echo phpversion(); ?>
        </div>
        
        <div class="api-section">
            <h2>认证接口 (Authentication)</h2>
            
            <div class="endpoint">
                <h3><span class="method post">POST</span> 发送验证码</h3>
                <code>/api/auth.php?action=send_code</code>
                <p>发送邮箱验证码进行注册或登录</p>
                <p><strong>参数:</strong> <code>{"email": "user@example.com"}</code></p>
            </div>
            
            <div class="endpoint">
                <h3><span class="method post">POST</span> 验证码登录/注册</h3>
                <code>/api/auth.php?action=verify_code</code>
                <p>使用验证码进行登录或注册</p>
                <p><strong>参数:</strong> <code>{"email": "user@example.com", "code": "123456"}</code></p>
            </div>
            
            <div class="endpoint">
                <h3><span class="method post">POST</span> 退出登录</h3>
                <code>/api/auth.php?action=logout</code>
                <p>退出当前登录会话</p>
            </div>
        </div>
        
        <div class="api-section">
            <h2>消息接口 (Messages)</h2>
            
            <div class="endpoint">
                <h3><span class="method get">GET</span> 获取消息列表</h3>
                <code>/api/messages.php?action=list</code>
                <p>获取当前用户的聊天消息</p>
            </div>
            
            <div class="endpoint">
                <h3><span class="method post">POST</span> 发送消息</h3>
                <code>/api/messages.php?action=send</code>
                <p>发送新消息</p>
                <p><strong>参数:</strong> <code>{"content": "消息内容"}</code></p>
            </div>
        </div>
        
        <div class="info-box">
            <strong>💡 提示：</strong> 所有POST请求需要设置 <code>Content-Type: application/json</code> 请求头
        </div>
        
        <div class="server-info">
            <p><strong>服务器信息</strong></p>
            <p>PHP版本: <?php echo phpversion(); ?> | Nginx | MariaDB</p>
            <p>当前时间: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>
