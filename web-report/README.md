# K4-Zenith Year-End Report | 年度报告

A beautiful web-based interface to view player statistics and year-end reports for K4-Zenith Counter-Strike 2 servers.

## 📋 Features | 功能特点

- 🎮 Comprehensive player statistics display | 全面的玩家统计展示
- 📊 Global stats, weapon stats, and map stats | 全局统计、武器统计和地图统计
- 🌐 Bilingual support (English & Chinese) | 双语支持（英语和中文）
- 🎨 Beautiful and responsive design | 精美的响应式设计
- 🔒 Secure database connection | 安全的数据库连接
- ⚡ Fast and efficient API | 快速高效的API

## 🚀 Installation | 安装

### Prerequisites | 前置要求

- PHP 7.4 or higher with PDO MySQL extension | PHP 7.4 或更高版本（带 PDO MySQL 扩展）
- MySQL/MariaDB database with K4-Zenith tables | 已安装 K4-Zenith 表的 MySQL/MariaDB 数据库
- Web server (Apache, Nginx, etc.) | Web 服务器（Apache、Nginx 等）

### Setup Steps | 设置步骤

1. **Upload Files | 上传文件**
   
   Copy the entire `web-report` directory to your web server's public directory (e.g., `/var/www/html/` or your hosting's `public_html/`).
   
   将整个 `web-report` 目录复制到您的 Web 服务器的公共目录（例如 `/var/www/html/` 或托管的 `public_html/`）。

2. **Configure Database | 配置数据库**
   
   ```bash
   cp config.example.php config.php
   ```
   
   Edit `config.php` and fill in your database credentials:
   
   编辑 `config.php` 并填写您的数据库凭据：
   
   ```php
   return [
       'database' => [
           'host' => 'localhost',
           'port' => 3306,
           'database' => 'your_database_name',  // Your K4-Zenith database
           'username' => 'your_username',
           'password' => 'your_password',
           'charset' => 'utf8mb4'
       ],
       'report_year' => 2025,  // Change to desired year
       'debug' => false,       // Set to true for debugging
       'cors_enabled' => false,
       'cors_origin' => '*'
   ];
   ```

3. **Set Permissions | 设置权限**
   
   Make sure the web server can read the files:
   
   确保 Web 服务器可以读取文件：
   
   ```bash
   chmod 644 config.php
   chmod 644 api.php
   chmod 644 index.html
   ```

4. **Access the Report | 访问报告**
   
   Open your browser and navigate to:
   
   打开浏览器并访问：
   
   ```
   http://your-domain.com/web-report/
   ```

## 📖 Usage | 使用方法

1. Open the web interface in your browser | 在浏览器中打开 Web 界面
2. Enter a player's Steam64ID (format: 76561198XXXXXXXXX) | 输入玩家的 Steam64ID（格式：76561198XXXXXXXXX）
3. Click "View Report" button | 点击"查看报告"按钮
4. View comprehensive statistics including: | 查看全面的统计数据，包括：
   - Kill/Death ratios and accuracy | 击杀/死亡比率和准确度
   - Top weapons and maps | 热门武器和地图
   - MVP awards and rounds played | MVP奖励和游玩回合
   - Bomb plants/defuses and more | 放置/拆除炸弹等

### Finding Steam64ID | 查找 Steam64ID

Players can find their Steam64ID using:
玩家可以使用以下方式查找其 Steam64ID：

- [SteamID.io](https://steamid.io/) - Enter Steam profile URL
- [SteamID Finder](https://www.steamidfinder.com/) - Multiple methods
- In-game console: `status` command shows SteamID

## 🔧 API Endpoint | API接口

The report system includes a REST API endpoint that can be used programmatically:

报告系统包含一个可以通过编程方式使用的 REST API 接口：

### Request | 请求

```
GET /web-report/api.php?steam_id=76561198XXXXXXXXX
```

### Response | 响应

```json
{
  "error": false,
  "steam_id": "76561198XXXXXXXXX",
  "report_year": "2025",
  "player_info": {
    "name": "Player Name",
    "last_online": "2025-01-05 12:00:00"
  },
  "global_stats": {
    "Kills": 1234,
    "Deaths": 567,
    "Assists": 234,
    ...
  },
  "calculated_stats": {
    "kd_ratio": 2.18,
    "kda_ratio": 2.59,
    "accuracy": 23.45,
    "kpr": 0.89,
    "headshot_percentage": 45.67
  },
  "map_stats": [...],
  "weapon_stats": [...],
  "top_weapons": [...],
  "totals": {...}
}
```

## 🔒 Security | 安全

- Keep `config.php` secure and never commit it to version control | 保护 `config.php` 文件安全，切勿将其提交到版本控制
- The `config.example.php` is provided as a template | 提供 `config.example.php` 作为模板
- Use strong database credentials | 使用强数据库凭据
- Consider using HTTPS for production | 生产环境建议使用 HTTPS
- Enable CORS only if needed for external access | 仅在需要外部访问时启用 CORS

## 🐛 Troubleshooting | 故障排除

### "Configuration file not found" | "找不到配置文件"

Make sure you copied `config.example.php` to `config.php` and configured it.

确保您已将 `config.example.php` 复制到 `config.php` 并进行配置。

### "Database error" | "数据库错误"

1. Verify database credentials in `config.php` | 验证 `config.php` 中的数据库凭据
2. Ensure K4-Zenith tables exist in the database | 确保数据库中存在 K4-Zenith 表
3. Check database user permissions | 检查数据库用户权限
4. Enable debug mode in config to see detailed errors | 在配置中启用调试模式以查看详细错误

### "Player not found" | "找不到玩家"

The Steam64ID doesn't exist in the database or has no recorded statistics.

该 Steam64ID 在数据库中不存在或没有记录的统计数据。

## 📊 Database Tables | 数据库表

The system queries the following K4-Zenith tables:

系统查询以下 K4-Zenith 表：

- `zenith_player_settings` - Player information | 玩家信息
- `zenith_player_storage` - Global statistics | 全局统计
- `zenith_map_stats` - Per-map statistics | 地图统计
- `zenith_weapon_stats` - Per-weapon statistics | 武器统计

## 🎨 Customization | 自定义

### Change Report Year | 更改报告年份

Edit `config.php` and modify the `report_year` value:

编辑 `config.php` 并修改 `report_year` 值：

```php
'report_year' => 2024,  // Change to desired year
```

### Customize Colors | 自定义颜色

Edit the CSS in [`index.html`](index.html) to change the color scheme. Look for the gradient colors:

编辑 [`index.html`](index.html) 中的 CSS 以更改配色方案。查找渐变颜色：

```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

### Add More Statistics | 添加更多统计

Modify [`api.php`](api.php) to include additional data from the database tables, then update [`index.html`](index.html) to display it.

修改 [`api.php`](api.php) 以包含数据库表中的其他数据，然后更新 [`index.html`](index.html) 来显示它。

## 📝 License | 许可证

This year-end report system is part of K4-Zenith and follows the same GPL-3.0 license.

此年度报告系统是 K4-Zenith 的一部分，遵循相同的 GPL-3.0 许可证。

## 🤝 Support | 支持

For issues and questions:
如有问题和疑问：

- Open an issue on the [K4-Zenith GitHub repository](https://github.com/K4ryuu/K4-Zenith/issues)
- Contact: contact@kitsune-lab.com

## 🎉 Credits | 致谢

Developed for K4-Zenith by the KitsuneLab Team

由 KitsuneLab 团队为 K4-Zenith 开发
