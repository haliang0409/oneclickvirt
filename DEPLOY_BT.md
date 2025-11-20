# 宝塔面板 (aaPanel) 部署指南

本文档介绍如何在宝塔面板 (BT Panel) 环境下部署 OneClickVirt。

## 1. 环境准备

在宝塔面板的“软件商店”中安装以下软件：

1.  **Nginx**: 任意稳定版本 (推荐 1.22+)
2.  **MySQL**: 5.7 或 8.0 (推荐 8.0)
3.  **PHP**: **8.2** (必须是 8.2)
4.  **Redis**: 最新版 (可选，用于缓存和队列，推荐安装)
5.  **Supervisor管理器**: 用于守护 SSH 和 队列进程

### 1.1 安装 PHP 扩展
点击 PHP-8.2 的“设置” -> “安装扩展”，安装以下扩展：
- `fileinfo`
- `redis` (如果使用了 Redis)
- `gmp`
- `bcmath`
- `exif`

### 1.2 解除 PHP 函数禁用
点击 PHP-8.2 的“设置” -> “禁用函数”，**删除**以下函数的禁用（系统运行必须）：
- `proc_open`
- `proc_get_status`
- `putenv`
- `pcntl_signal`
- `pcntl_alarm`
- `pcntl_fork`
- `pcntl_waitpid`
- `symlink` (如果部署时报错)

### 1.3 安装系统依赖
在终端（SSH）中执行以下命令安装必要的系统工具：

```bash
# CentOS / Aliyun OS
yum install -y sshpass vnstat git

# Ubuntu / Debian
apt-get update
apt-get install -y sshpass vnstat git
```

## 2. 网站创建与代码部署

1.  **添加站点**:
    *   域名: 填写你的域名 (如 `panel.example.com`) 或 IP
    *   数据库: 创建数据库 (如 `oneclickvirt`)
    *   PHP 版本: 选择 **PHP-8.2**

2.  **获取代码**:
    进入网站根目录 (例如 `/www/wwwroot/panel.example.com`)，清空目录下原有文件，然后打开终端执行：
    ```bash
    git clone https://github.com/oneclickvirt/oneclickvirt.git .
    ```
    *(注意命令最后有个点，表示克隆到当前目录)*

## 3. 后端配置 (Laravel)

1.  **安装依赖**:
    进入 `server_php` 目录并安装依赖：
    ```bash
    cd server_php
    composer install --no-dev --optimize-autoloader
    ```

2.  **配置环境**:
    复制配置文件：
    ```bash
    cp .env.example .env
    ```
    编辑 `.env` 文件 (可以在宝塔文件管理中编辑)：
    *   `APP_URL`: 修改为你的完整域名 (如 `http://panel.example.com`)
    *   `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: 填写创建站点时设置的数据库信息
    *   `SANCTUM_STATEFUL_DOMAINS`: **重要**，填写你的域名 (不带 http，如 `panel.example.com`)

3.  **初始化系统**:
    ```bash
    # 生成密钥
    php artisan key:generate
    
    # 迁移数据库
    php artisan migrate --seed
    
    # 链接存储
    php artisan storage:link
    ```

4.  **设置目录权限**:
    确保 `server_php/storage` 和 `server_php/bootstrap/cache` 目录有写入权限 (755 或 777，所有者为 www)。

## 4. 前端配置 (Vue)

你需要先在本地或服务器上编译前端代码。如果服务器安装了 Node.js (版本 > 18)，可以直接在服务器编译。

1.  **编译前端**:
    ```bash
    cd ../web
    # 安装依赖 (如果 npm 慢可以使用 cnpm 或 yarn)
    npm install
    # 构建
    npm run build
    ```

2.  **部署前端文件**:
    构建完成后，将 `web/dist` 目录下的**所有文件**复制到 `server_php/public` 目录下。
    ```bash
    cp -r dist/* ../server_php/public/
    ```

## 5. 站点配置 (Nginx)

回到宝塔面板，点击网站“设置”：

1.  **网站目录**:
    *   运行目录: 选择 `/server_php/public`
    *   点击保存。

2.  **伪静态**:
    选择 `Laravel 5` 模板并保存。

3.  **配置文件 (关键)**:
    点击“配置文件”，在 `server` 块中添加以下配置，用于支持 WebSocket (SSH) 和前端路由：

    ```nginx
    # 在 server { ... } 内部添加
    
    # 1. SSH WebSocket 代理 (转发到 8889 端口)
    location ~ ^/api/v1/(user|admin)/instances/[^/]+/ssh {
        proxy_pass http://127.0.0.1:8889;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_read_timeout 3600s;
        proxy_send_timeout 3600s;
    }

    # 2. 前端路由支持 (解决 Vue History 模式刷新 404)
    location / {
        try_files $uri $uri/ /index.html;
    }
    
    # 3. 确保 API 请求走 PHP
    location /api {
        try_files $uri $uri/ /index.php?$query_string;
    }
    ```

## 6. 守护进程配置 (Supervisor)

为了让 SSH 服务和任务队列持续运行，需要配置 Supervisor。

打开宝塔“Supervisor管理器”，添加以下两个守护进程：

### 进程 1: SSH 服务
*   **名称**: `oneclickvirt-ssh`
*   **启动用户**: `root` (建议 root 以便执行系统命令，或确保 www 用户有足够权限执行 docker/sshpass)
*   **运行目录**: `/www/wwwroot/你的域名/server_php`
*   **启动命令**: `php artisan ssh:server`

### 进程 2: 任务队列
*   **名称**: `oneclickvirt-queue`
*   **启动用户**: `www`
*   **运行目录**: `/www/wwwroot/你的域名/server_php`
*   **启动命令**: `php artisan queue:work --tries=3`

### 进程 3: 流量同步 (可选，或使用计划任务)
*   **名称**: `oneclickvirt-traffic`
*   **启动用户**: `root`
*   **运行目录**: `/www/wwwroot/你的域名/server_php`
*   **启动命令**: `php artisan schedule:work`

启动这些进程后，查看日志确保没有报错。

## 7. 验证

访问你的域名，应该能看到登录界面。
*   默认账号: `admin`
*   默认密码: `Admin123!@#`

尝试连接一个 SSH 终端，如果能成功连接，说明 WebSocket 配置正确。
