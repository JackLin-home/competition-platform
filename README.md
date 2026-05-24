# 竞赛一网通 · 院系竞赛信息平台

> 利用 AI 协同编程快速构建的 Laravel 全栈 Web 应用，集**信息发布**、**权限管理**与**组队社区**于一体，推动竞赛信息的透明化与去中心化管理。

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## 项目简介

**竞赛一网通** 面向高校院系场景，解决竞赛信息分散、报名渠道不统一、组队信息难以对接等痛点。平台以「信息聚合 + 用户自治」为核心理念：

- **信息发布**：集中展示各级别、各类别竞赛，支持搜索、筛选与详情浏览
- **权限管理**：基于 Laravel Breeze 的用户注册、登录、邮箱验证与密码找回
- **组队社区**：用户可在个人中心维护学院/专业资料，收藏与报名竞赛，为后续组队协作提供基础

本项目在 Cursor 等 AI 编程工具的辅助下，从需求梳理、数据库设计到前后端联调快速迭代完成，体现了 AI 协同开发在中小型 Web 应用中的高效实践。

---

## 功能特性

| 模块 | 说明 |
|------|------|
| 首页推荐 | 展示精选推荐竞赛，卡片式布局，一键跳转详情 |
| 竞赛列表 | 支持关键词搜索、类别/级别筛选、分页浏览 |
| 竞赛详情 | 展示级别、类别、形式、截止日期、主办单位及完整说明 |
| 在线报名 | 登录用户可一键报名/取消报名，状态实时反馈 |
| 竞赛收藏 | 收藏心仪竞赛，在个人中心快速找回 |
| 个人中心 | 编辑用户名、邮箱、学院、专业、性别；查看已报名/已收藏列表 |
| 帮助中心 | FAQ 引导，降低新用户上手成本 |

---

## 界面预览

### 登录页

![登录页](docs/screenshots/01-login.png)

### 首页 · 推荐竞赛

![首页推荐竞赛](docs/screenshots/02-home.png)

### 竞赛列表 · 搜索与筛选

![竞赛列表](docs/screenshots/03-competition-list.png)

### 竞赛详情 · 报名与收藏

![竞赛详情](docs/screenshots/04-competition-detail.png)

### 帮助中心

![帮助中心](docs/screenshots/05-help.png)

### 个人中心

![个人中心](docs/screenshots/06-profile.png)

---

## 技术栈

**后端**
- [Laravel 12](https://laravel.com) — PHP Web 框架
- [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze) — 认证脚手架
- Eloquent ORM + Database Migration — 数据建模与版本管理
- SQLite / MySQL — 可切换的数据库后端

**前端**
- Blade 模板引擎
- Tailwind CSS — 原子化样式
- Vite — 前端构建工具
- Font Awesome — 图标库

**开发辅助**
- Cursor AI — 协同编程、Bug 修复与功能迭代
- Laravel Pint — 代码风格规范
- PHPUnit — 单元测试

---

## 项目结构

```
competition/
├── app/
│   ├── Http/Controllers/
│   │   ├── CompetitionController.php   # 竞赛 CRUD、收藏、报名
│   │   ├── ProfileController.php       # 个人资料
│   │   └── Auth/                       # Breeze 认证控制器
│   └── Models/
│       ├── Competition.php             # 竞赛模型（含搜索 Scope）
│       └── User.php                    # 用户模型（多对多关联）
├── database/
│   ├── migrations/                     # 数据表迁移
│   └── seeders/CompetitionSeeder.php   # 示例竞赛数据
├── resources/views/
│   ├── competitions/                   # 竞赛相关页面
│   ├── profile/                        # 个人中心
│   └── layouts/app.blade.php           # 全局布局
├── docs/screenshots/                   # 项目演示截图
└── routes/web.php                      # 路由定义
```

---

## 快速开始

### 环境要求

- PHP >= 8.2
- Composer
- Node.js >= 18
- SQLite（默认）或 MySQL

### 安装步骤

```bash
# 1. 克隆仓库
git clone https://github.com/<your-username>/competition-platform.git
cd competition-platform

# 2. 安装 PHP 依赖
composer install

# 3. 安装前端依赖
npm install

# 4. 环境配置
cp .env.example .env
php artisan key:generate

# 5. 创建 SQLite 数据库并迁移
touch database/database.sqlite
php artisan migrate --seed

# 6. 启动开发服务（两个终端）
php artisan serve          # http://127.0.0.1:8000
npm run dev                # Vite 热更新
```

或使用 Composer 一键启动全部服务：

```bash
composer dev
```

### 默认测试账号

运行 `php artisan db:seed` 后，可通过注册页创建账号，或使用 Seeder 中预置的用户（如有）。

---

## 数据库设计

### competitions 竞赛表

| 字段 | 类型 | 说明 |
|------|------|------|
| name | string | 竞赛名称 |
| description | text | 简介 |
| category | string | 类别（信息技术、创新创业等） |
| level | string | 级别（国家级、省部级、校级） |
| deadline | datetime | 截止日期 |
| type | string | 形式（个人赛 / 团队赛） |
| status | string | 状态（报名中、进行中、已结束） |
| organizer | string | 主办单位 |
| recommended | boolean | 是否首页推荐 |

### user_competition 用户-竞赛关联表

| 字段 | 类型 | 说明 |
|------|------|------|
| user_id | foreignId | 用户 ID |
| competition_id | foreignId | 竞赛 ID |
| type | string | `apply`（报名）或 `favorite`（收藏） |

---

## 路由一览

| 方法 | 路径 | 说明 |
|------|------|------|
| GET | `/` | 首页（推荐竞赛） |
| GET | `/competitions` | 竞赛列表 |
| GET | `/competitions/{id}` | 竞赛详情 |
| POST | `/competitions/{id}/apply` | 报名/取消报名 |
| POST | `/competitions/{id}/favorite` | 收藏/取消收藏 |
| GET | `/profile` | 个人中心 |
| GET | `/help` | 帮助中心 |

> 核心业务路由均需登录（`auth` 中间件保护）。

---

## AI 协同开发说明

本项目开发过程中充分借助 AI 编程助手（Cursor），在以下环节显著提效：

1. **需求到模型**：自然语言描述 → Eloquent 模型与 Migration 生成
2. **Bug 修复**：Pivot 表 `wherePivot` 查询、重复报名校验等逻辑的快速定位与修复
3. **UI 迭代**：Tailwind 卡片布局、响应式导航栏、状态徽章等前端组件
4. **文档与注释**：路由说明、控制器方法注释、Seeder 示例数据

AI 协同并非替代工程思维，而是将开发者从重复劳动中解放，聚焦于业务逻辑与用户体验。

---

## 后续规划

- [ ] 竞赛信息发布后台（管理员 CRUD）
- [ ] 组队广场：发布/浏览组队需求，按专业/技能匹配
- [ ] 消息通知：报名截止提醒、组队邀请
- [ ] 竞赛日历视图
- [ ] RESTful API + 移动端适配

---

## 许可证

本项目基于 [MIT License](LICENSE) 开源。

---

## 作者

蔺起源 · 信息管理与信息系统

如有问题或建议，欢迎提交 [Issue](https://github.com/<your-username>/competition-platform/issues) 或 Pull Request。
