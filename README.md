<p align="center"><img alt="" src="https://pub-1b210677db5842d59948e44d3e1ae5d5.r2.dev/2025/05/b9a0da0cd28113354184a1eb59c8eab8.jpg"/>

# 乐消宝管理系统

基于 **Laravel 12** 的全栈支付管理系统，支持多支付网关、自动发货、Filament 后台管理。

## 技术栈

| 层面 | 技术 |
|------|------|
| 框架 | [Laravel 12.x](https://laravel.com/) |
| PHP | `^8.3` |
| 后台面板 | [Filament 3.x](https://filamentphp.com/) |
| 支付 SDK | [yansongda/pay v3](https://pay.yansongda.cn/) |
| Stripe | [stripe/stripe-php v15](https://stripe.com/docs/api) |
| 前端构建 | [Vite](https://vitejs.dev/) (Filament 内置) |
| 测试 | [Pest 3.x](https://pestphp.com/) |
| 代码风格 | [Laravel Pint](https://laravel.com/docs/pint) |
| 消息队列 | Redis / Horizon |

## 支付网关已集成

- [x] 支付宝（当面付 / PC 网页）
- [x] 微信支付（扫码）
- [x] Stripe（银行卡）
- [x] PayPal
- [x] Coinbase Commerce（加密货币）
- [x] Epusdt（USDT）
- [x] 码支付（QQ / 支付宝 / 微信）
- [x] Paysapi（支付宝 / 微信）
- [x] Payjs（微信扫码）
- [x] V免签（支付宝 / 微信）
- [x] 易支付（通用聚合）

## 架构亮点

- **统一支付网关** — `PaymentGatewayInterface` + 11 个 Gateway 类，`PaymentController` 统一入口
- **无状态服务层** — 全部 Service 基于构造函数 DI，`CreateOrderRequest` DTO 替代 setter 模式
- **Laravel HTTP Client** — 所有外部请求统一使用 `Http::`，支持超时、重试、SSL 验证
- **Filament Admin** — 7 个 Resource（商品 / 分类 / 卡密 / 优惠码 / 订单 / 支付通道 / 邮件模板）

## 基本环境要求

- PHP >= 8.3 + ext-bcmath + ext-openssl + ext-simplexml
- MySQL >= 5.7（推荐 8.0）
- Redis（缓存 + 队列）
- Composer 2.x

## 快速启动

```bash
# 安装依赖
composer install

# 配置环境
cp .env.example .env
php artisan key:generate

# 数据库迁移
php artisan migrate

# 填充演示数据（可选）
php artisan db:seed --class=DemoStorefrontSeeder

# 启动开发服务器
php artisan serve
```

## Filament 后台

- 后台路径 `/admin`
- 首次访问需创建管理员账号：

```bash
php artisan make:filament-user
```

## 测试

```bash
./vendor/bin/pest          # 运行全部测试（当前 26 个 / 50 断言）
./vendor/bin/pint --test   # 代码风格检查
```

## 项目结构

```
app/
├── Contracts/          # 支付网关接口 / DTO / 枚举
├── DTO/                # 数据传递对象
├── Filament/Resources/ # 7 个后台 Resource
├── Helpers/            # 工具函数
├── Http/
│   ├── Controllers/    # 前台 + 统一支付入口
│   └── Middleware/     # 精简后的中间件
├── Jobs/               # 异步任务（通知 / 回调）
├── Models/             # Eloquent 模型
├── Payment/
│   ├── AbstractGateway.php
│   ├── GatewayRegistry.php
│   └── Gateways/       # 11 个支付网关
└── Service/            # 业务逻辑层（无状态）
```

## License

MIT
