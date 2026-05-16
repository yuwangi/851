# Chat PHP Backend - 部署与使用指南

本项目提供一个简单的 PHP 聊天后端，支持邮箱验证码注册、登录及基础聊天功能。

## 技术栈
- Backend: PHP 8.1+
- Database: MariaDB 10.6
- Server: Nginx
- Container: Docker & Docker Compose
- Feature: 内置 API 文档与测试界面 (访问首页)

## How to Run
1. 确保已安装 Docker 和 Docker Compose。
2. 复制配置文件（可选）：`cp .env.example .env` 并修改配置。
3. 在项目根目录下运行：
   ```bash
   docker-compose up -d
   ```
4. 等待容器启动。

## Services
- **Web API**: `http://localhost:8080/api/`
- **Documentation**: `http://localhost:8080/` (首页)
- **Database**: `localhost:3306` (User: `sdatt`, Pass: `123456`, DB: `sdatt`)

## Verification
项目包含一个自动化测试脚本 `scripts/test_api.sh`，可用于验证以下核心功能：
1. **发送验证码**：测试邮件发送或模拟验证码生成。
2. **注册用户**：验证邮箱、验证码和密码注册流程。
3. **用户登录**：验证凭据并获取会话/Token。
4. **发送消息**：验证已登录用户发送消息功能。
5. **获取消息列表**：验证消息持久化和检索。

**接口自测步骤**：
1. 确保服务已启动（本地 `localhost:8080`）。
2. 在终端运行：
   ```bash
   ./scripts/test_api.sh
   ```
3. 观察输出结果，确认所有步骤均为 Success。


> **注意**：默认配置下，邮件发送功能通过环境变量 `ENABLE_EMAIL` 控制。如需启用真实邮件发送，请在 `.env` 或 `src/config.php` 中配置。

## Manual API Verification / 接口手动测试
如果你无法运行 shell 脚本或在 Windows 环境下，可以使用以下 `curl` 命令手动测试核心流程。

### 1. 发送验证码 (Send Code)
```bash
curl -X POST "http://localhost:8080/api/auth.php?action=send_code" \
     -H "Content-Type: application/json" \
     -d '{"email": "test@example.com"}'
```
**Expected Response:**
```json
{"status":"success","message":"Verification code generated (Email fail)","code":"123456"}
```
> **Note**: 记下响应中的 `code` (例如 `123456`) 用于下一步注册。如果配置了真实邮件服务，请查收邮件。

### 2. 注册用户 (Register)
将 `<CODE>` 替换为上一步获取的验证码。
```bash
curl -X POST "http://localhost:8080/api/auth.php?action=register" \
     -H "Content-Type: application/json" \
     -d '{"email": "test@example.com", "password": "password123", "code": "<CODE>"}'
```
**Expected Response:**
```json
{"status":"success","message":"User registered successfully"}
```

### 3. 登录 (Login)
登录成功后会保存 Cookie 到 `cookies.txt`，用于后续请求。
```bash
curl -c cookies.txt -X POST "http://localhost:8080/api/auth.php?action=login" \
     -H "Content-Type: application/json" \
     -d '{"email": "test@example.com", "password": "password123"}'
```
**Expected Response:**
```json
{"status":"success","message":"Login successful","user_id":1}
```

### 4. 发送消息 (Send Message)
使用保存的 `cookies.txt` 发送消息。
```bash
curl -b cookies.txt -X POST "http://localhost:8080/api/messages.php?action=send" \
     -H "Content-Type: application/json" \
     -d '{"content": "Hello World!"}'
```
**Expected Response:**
```json
{"status":"success","message":"Message sent"}
```

### 5. 获取消息列表 (List Messages)
```bash
curl -b cookies.txt -X GET "http://localhost:8080/api/messages.php?action=list"
```
**Expected Response:**
```json
{"status":"success","data":[{"id":1,"content":"Hello World!","sender_email":"test@example.com",...}]}
```


## 📁 目录结构
- `/api`: API 入口 (auth.php, messages.php)
- `/src/Services`: 业务逻辑层 (AuthService.php, MessageService.php)
- `/src`: 核心配置 (config.php, Mailer.php)
- `/sql`: 数据库初始化脚本
- `/nginx`: Nginx 配置文件
- `Dockerfile` & `docker-compose.yml`: Docker 相关配置

## 🚀 宝塔面板 (BT Panel) 部署方案
*（保留此部分以满足用户特定需求）*

1. **安装环境**：确保宝塔面板已安装 Docker管理器。
2. **部署**：在“Docker项目”中添加项目，选择本项目目录启动。
3. **数据库**：项目自带 MariaDB 容器，数据持久化在 Docker Volume 中。如需连接外部数据库，请修改 `.env` 文件。

