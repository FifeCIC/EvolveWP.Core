# EvolveWP Core WordPress Plugin

⚙️ **The foundational framework and shared library for the EvolveWP ecosystem.**

Built by [FifeCIC](https://fifecic.scot) | Part of the [EvolveWP Ecosystem](https://evolvewp.dev)

---

## 📖 Overview

**EvolveWP Core** is the backbone of the EvolveWP plugin suite. It provides the essential infrastructure, base classes, and utility services that power plugins like *OpsStudio*, *Client Journey*, and *PredictiveERP*.

It is designed to enforce coding standards, manage shared assets, and handle dependency injection across the ecosystem, ensuring that all EvolveWP products remain lightweight and consistent.

---

## ✨ Key Features

✅ **Service Container** - A centralized dependency injection container for managing class instances.
✅ **Base Controllers** - Abstract classes for Admin, Frontend, and API controllers to ensure consistent structure.
✅ **Asset Management** - A unified system for registering and enqueuing scripts/styles only where needed (page-based loading).
✅ **Standardized Hooks** - Pre-defined action and filter hooks for extensibility across the suite.
✅ **Security Wrappers** - Helper functions for nonces, capability checks, and input sanitization.
✅ **Library Wrappers** - Safe integration patterns for third-party libraries.

---

## 🚀 Installation

**Note:** This plugin is primarily a library and is required by other EvolveWP plugins.

1. **Clone the Repository**
   ```bash
   git clone https://github.com/FifeCIC/EvolveWPCore.git
Install Dependencies

bash
composer install
Activate

Upload to your /wp-content/plugins/ directory.
Activate EvolveWP Core via the WordPress Admin.
Note: Other EvolveWP plugins will check for this plugin's presence.
🛠️ Developer Usage
Extending the Base Controller
All plugin controllers should extend the core base class:

php
use EvolveWP\Core\Abstracts\Base_Controller;

class My_Controller extends Base_Controller {
    public function register_hooks() {
        add_action('init', [$this, 'init']);
    }
}
Using the Asset Manager
Register assets in your plugin's config, and Core handles the loading:

php
// In your plugin setup
$asset_manager->register([
    'handle' => 'my-plugin-script',
    'src'    => 'assets/js/app.js',
    'deps'   => ['jquery'],
    'pages'  => ['toplevel_page_my_plugin'], // Only loads on this admin page
]);
📁 Project Structure

evolvewp-core/
├── evolvewp-core.php          # Main plugin file
├── includes/
│   ├── Abstracts/             # Base classes (Controllers, Models)
│   ├── Container/             # Dependency Injection logic
│   ├── Assets/                # Asset Management System
│   ├── Utils/                 # Helper functions (Sanitization, Dates)
│   └── Interfaces/            # Core contracts
├── assets/                    # Shared CSS/JS resources
└── vendor/                    # Composer dependencies
🤝 Contributing
Fork the repo
Create a feature branch (git checkout -b feature/new-utility)
Commit your changes
Push to the branch
Open a Pull Request
📜 License
This project is licensed under the GPLv3 or later - see the LICENSE file for details.

Built with ❤️ by FifeCIC, empowering local businesses with professional WordPress tools.
