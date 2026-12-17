<p align="center"><a href="https://issuesphpframework.online/" target="_blank"><img src="https://issuesphpframework.online/public/images/issuesphp_framework_php.png" ></a></p>

# IssuesPHP API REST 🚀

**IssuesPHP Framework API Rest Example - A lightweight, fast, and expressive PHP framework designed to build both full-featured web applications and microservices without endless configuration - Made in Venezuela**

<p align="center">
<a href="https://packagist.org/packages/issuesphp/issuesphp_aporest"><img src="https://img.shields.io/packagist/dt/issuesphp/issuesphp_aporest" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/issuesphp/issuesphp"><img src="https://img.shields.io/packagist/v/issuesphp/framework" alt="Latest Stable Version"></a>
</p>

---

## ✨ Why IssuesPHP?

**IssuesPHP** removes the overhead of heavy monolithic frameworks without sacrificing structure or scalability. Its architecture lets you go from a full MVC web interface to an independent microservice using the exact same clean syntax:

* 🌐 **Web Applications & Microservices:** Render full views or deploy lightweight, decoupled services with immediate response times.
* ⚡ **Ultra-Direct Routing:** Connect controllers, actions, route aliases, and dynamic parameters in a single readable line.
* 🚀 **High Performance & Low Footprint:** Minimalist core built for fast boot times and low memory usage in containers or traditional servers.
* 🧩 **Minimal Learning Curve:** Predictable structure that any PHP developer can master in minutes.

---

## Setup

- PHP 8.3 >=
- PostgreSQL (Or MySQL)
- [Composer](https://getcomposer.org/)
- [IssuesPHP](https://github.com/issuesphp/issuesphp)

## Examples

- [YOUTUBE TUTORIAL](https://www.youtube.com/watch?v=CIk4tkEwZN0)
- [API REST](https://github.com/issuesphp/issuesphp_apirest)
- [SERVICES](https://github.com/issuesphp/issuesphp_gisem)


## 📦 Installation

Create a new project directly via Composer:

```bash
composer create-project issuesphp/issuesphp_aporest
cd nameapp
composer install
php issues.php
n
issuesphp:make:auth
```

Open `http://localhost/nameapp` in your browser or start testing your endpoints right away.

---

## 🚀 Simple & Expressive Routing

In **IssuesPHP**, all your routes are centralized inside `routeFactory()`, directly mapping the **controller**, **method**, **route alias**, and **parameters**:

```php
<?php

function routeFactory($segment, $param1, $param2, $param3) {

    // Main module
    Route::get('welcome', 'index', 'welcomes', $segment);
    Route::get('welcome', 'add', 'create', $segment, $param1);
    Route::get('welcome', 'show', 'show', $segment, $param1);
    Route::get('welcome', 'delete', 'delete', $segment, $param1);

    // Authentication & security
    Route::get('security', 'login', 'login', $segment);
    Route::get('security', 'logout', 'logout', $segment);
    Route::get('security', 'register', 'register', $segment);

    // User management / service endpoints
    Route::get('user', 'index', 'users', $segment);
    Route::get('user', 'dashboard', 'dashboard', $segment);
    Route::get('user', 'show', 'ushow', $segment, $param1);

}
```

### Anatomy of a Route in IssuesPHP

```php
Route::get('controller', 'method', 'url_alias', $segment, $param1);
```

| Parameter | Description | Example |
| :--- | :--- | :--- |
| **`controller`** | Name of the controller handling the request | `'user'` |
| **`method`** | Action or method inside the controller | `'show'` |
| **`url_alias`** | Public route or endpoint name | `'ushow'` |
| **`$segment`** | Primary segment of the current URI | `$segment` |
| **`$param1..3`** | Dynamic parameters captured from the URL | `$param1` |

---

## 🎯 Ideal Use Cases

* **MVC Web Applications:** Admin panels, portals, dashboards, and full CRUD apps with a clean separation between business logic and views.
* **Microservices & APIs:** Specialized services (authentication, user management, notifications, gateways) that demand fast startup and zero heavy dependencies.

---

## 📁 Project Structure

```text
nameapp/
├── app/
│   ├── Controllers/    # Controllers (Welcome, Security, User...)
│   └── Models/         # Business logic and data layer
├── core/               # Framework engine and Route class
├── public/             # Entry point (index.php) and static assets
├── routes/             # routeFactory() definitions
└── views/              # UI templates (optional in microservice mode)
```

---

## 🤝 Contributing

Want to improve **IssuesPHP** or report a bug?

1. Fork the repository.
2. Create your feature branch (`git checkout -b feature/amazing-feature`).
3. Commit your changes (`git commit -m 'Add amazing feature'`).
4. Push to the branch (`git push origin feature/amazing-feature`).
5. Open a **Pull Request**.

---

## 📄 License

Distributed under the [MIT](LICENSE) License. See `LICENSE` for more information.

- Follow the IssuesPHP Framework:
- YouTube: **[youtube.com/@joncastdev](https://youtube.com/@issuesphp)** — Videos every week
- Twitch: **[twitch.tv/joncastdev](https://twitch.tv/issuesphpframework)** — Live coding on Mondays, Wednesdays, and Fridays at 9PM UTC
- LinkedIn: **[linkedin.com/in/joncastdev](https://www.linkedin.com/company/issuesphp)**
- Instagram: **[instagram.com/joncastdev](https://www.instagram.com/joncastdev)**
- Tiktok: **[tiktok.com/@joncastdev](https://www.tiktok.com/@issuesphp)**
