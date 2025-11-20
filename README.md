# OneClickVirt 虚拟化管理平台

[![Build and Release oneclickvirt](https://github.com/oneclickvirt/oneclickvirt/actions/workflows/build.yml/badge.svg)](https://github.com/oneclickvirt/oneclickvirt/actions/workflows/build.yml) [![Build and Push Docker Images](https://github.com/oneclickvirt/oneclickvirt/actions/workflows/build_docker.yml/badge.svg)](https://github.com/oneclickvirt/oneclickvirt/actions/workflows/build_docker.yml)

一个可扩展的通用虚拟化管理平台，支持 LXD、Incus、Docker 和 Proxmox VE。
基于 **Laravel 11 (PHP)** 和 **Vue 3** 重构，提供更强大的扩展性和稳定性。

## **语言**

[中文文档](README.md) | [English Docs](README_EN.md)

## 详细说明

[www.spiritlhl.net](https://www.spiritlhl.net/guide/oneclickvirt/oneclickvirt_precheck.html)

## 系统架构

本项目采用微服务架构部署：
- **Web**: Nginx 前端服务器
- **API**: Laravel 11 后端 API
- **SSH**: Workerman WebSocket 终端服务
- **Queue**: 异步任务队列 (处理耗时虚拟化操作)
- **MySQL**: 数据库服务

## 极速上手 (Lazy Mode)

如果你想省事，直接复制下面的命令块在终端运行即可（确保已安装 Docker 和 Docker Compose）：

```bash
# 1. 进入项目目录
cd oneclickvirt

# 2. 准备配置文件
cd server_php && cp .env.example .env && cd ..

# 3. 一键启动所有服务 (前端+后端+数据库)
docker-compose -f docker-compose.php.yaml up -d --build

# 4. 等待几秒后，执行初始化 (安装依赖、生成密钥、创建数据库)
docker-compose -f docker-compose.php.yaml exec -T api composer install
docker-compose -f docker-compose.php.yaml exec -T api php artisan key:generate
docker-compose -f docker-compose.php.yaml exec -T api php artisan migrate --seed

echo "部署完成！请访问: http://localhost:8888"
echo "默认账号: admin"
echo "默认密码: Admin123!@#"
```

## 详细部署说明

### 1. 启动服务
本项目包含完整的前后端环境：
- **前端**: Vue 3 + Vite (自动构建并由 Nginx 托管)
- **后端**: Laravel 11 (提供 API 和 SSH 服务)

只需运行一个命令即可启动所有组件：
```bash
docker-compose -f docker-compose.php.yaml up -d --build
```

### 2. 访问信息
- **Web 管理面板**: [http://localhost:8888](http://localhost:8888)
- **API 接口地址**: [http://localhost:8888/api/v1](http://localhost:8888/api/v1)
- **SSH 终端服务**: 端口 `8889` (WebSocket)

### 3. 默认管理员
- 用户名: `admin`
- 密码: `Admin123!@#`

## 常用维护命令

```bash
# 查看运行日志
docker-compose -f docker-compose.php.yaml logs -f

# 重启所有服务
docker-compose -f docker-compose.php.yaml restart

# 进入后端容器 (调试用)
docker-compose -f docker-compose.php.yaml exec api bash

# 停止服务
docker-compose -f docker-compose.php.yaml down
```

## 功能特性

- **多虚拟化支持**: Docker, LXD, Incus, Proxmox VE
- **Web 终端**: 基于 WebSocket 的实时 SSH 终端 (完美复刻)
- **流量监控**: 实时流量统计与限制 (基于 vnstat)
- **用户管理**: 多用户、配额限制、邀请码注册
- **公告系统**: 系统公告发布
- **异步任务**: 后台处理耗时操作，界面不卡顿

## 开发指南

### 目录结构

- `server_php/`: Laravel 后端源码
- `web/`: Vue 3 前端源码
- `deploy/`: 部署配置文件 (Nginx, Dockerfile)

## 环境变量说明

在 `server_php/.env` 文件中配置：

- `APP_URL`: 应用访问地址 (例如 http://localhost:8888)
- `DB_HOST`: 数据库主机地址 (Docker 部署默认为 `mysql`)
- `DB_PORT`: 数据库端口 (默认 3306)
- `DB_DATABASE`: 数据库名称 (默认 oneclickvirt)
- `DB_USERNAME`: 数据库用户名
- `DB_PASSWORD`: 数据库密码
- `FRONTEND_URL`: 前端访问地址 (用于 CORS 配置)
- `SSH_SERVER_PORT`: SSH 终端服务端口 (默认 8889)
- `SANCTUM_STATEFUL_DOMAINS`: 允许状态化认证的域名 (重要: 生产环境请修改为你的实际域名，例如 `example.com`，否则无法登录)

## 域名与 HTTPS 配置 (生产环境必读)

在生产环境使用域名 (如 `panel.example.com`) 时，**必须**正确配置以下项，否则会出现登录失败 (401/419 错误) 或 CSRF 错误。

### 1. 修改后端配置 (`server_php/.env`)

编辑 `server_php/.env` 文件，修改以下变量：

```dotenv
# 你的完整访问地址 (包含协议)
APP_URL=https://panel.example.com

# 你的域名 (不带协议，不带端口)
# 警告: 如果配置错误，登录 Cookie 将无法写入，导致无法登录
SANCTUM_STATEFUL_DOMAINS=panel.example.com

# (可选) 如果使用 HTTPS，建议开启
# SESSION_SECURE_COOKIE=true
```

### 2. 配置反向代理 (推荐)

本项目默认暴露 `8888` 端口提供 HTTP 服务。在生产环境中，建议在宿主机使用 Nginx 或 Caddy 反向代理到 `8888` 端口，并配置 SSL 证书。

**Nginx 配置示例:**

```nginx
server {
    listen 80;
    server_name panel.example.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name panel.example.com;

    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;

    location / {
        proxy_pass http://127.0.0.1:8888;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        
        # WebSocket 支持 (SSH 终端必须)
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
    }
}
```

## 数据持久化

- **数据库**: 使用 Docker 卷 `mysql_data` 持久化存储。
- **应用数据**: 通过挂载 `./server_php` 目录，所有上传文件和日志存储在 `server_php/storage` 中。

## 致谢

感谢以下平台提供测试：

<a href="https://fossvps.org/" target="_blank">
  <img src="https://lowendspirit.com/uploads/userpics/793/nHSR7IOVIBO84.png" alt="goland" style="height: 50px;">
</a>

## LICENSE

[![FOSSA Status](https://app.fossa.com/api/projects/git%2Bgithub.com%2Foneclickvirt%2Foneclickvirt.svg?type=large&issueType=license)](https://app.fossa.com/projects/git%2Bgithub.com%2Foneclickvirt%2Foneclickvirt?ref=badge_large&issueType=license)

## 演示截图

![](./.back/1.png)
![](./.back/2.png)
![](./.back/3.png)
![](./.back/4.png)
![](./.back/5.png)
![](./.back/6.png)
![](./.back/7.png)