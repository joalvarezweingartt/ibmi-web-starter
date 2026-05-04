# IBM i Web Starter

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

**Modern PHP application skeleton for IBM i deployment with Laravel, ODBC/PDO_DB2, and XMLSERVICE.**

---

## 🚀 Features

- ✨ Laravel application configured for IBM i
- 🔗 PDO_ODBC connection to DB2 for i
- 📡 XMLSERVICE wrapper for calling RPG programs
- 🔐 Authentication using IBM i user profiles
- 🚢 Deployment scripts (CL programs)
- 🐳 Docker environment for local development

---

## 📋 Structure

```
ibmi-web-starter/
├── src/
│   ├── Providers/IbmiServiceProvider.php
│   ├── Connectors/Db2Connector.php
│   ├── Bridge/XmlServiceWrapper.php
│   ├── Console/DeployCommand.php
│   └── Models/Customer.php
├── tests/
├── docker/
├── deploy/
└── README.md
```

---

## 👤 Author

**Joshua** — Neuraldev LLC
10+ years RPG · 14+ years PHP
GitHub: [@joalvarezweingartt](https://github.com/joalvarezweingartt)
