# Hans DeFi Revenue‑Share Dashboard

![Cover Image](cover.png)

A **full‑stack** DeFi dashboard built with **Laravel 11**, **Vue 3**, **Vuetify 3**, and **Web3/Ethers.js**. It tracks a custom ERC‑20 token (named **TEST**) that distributes ETH dividends to token holders.

## ✨ Features

- **MetaMask integration** – users connect their wallet, mint tokens, burn tokens, record dividends, and claim payouts directly from the UI.
- **Live on‑chain data** – balances and pending dividends are read from the contract via RPC (no gas for reads).
- **Alchemy webhook** – receives address‑activity events, updates the MySQL tables (`users`, `token_balances`, `dividend_distributions`) automatically.
- **CoinGecko price feed** – shows the current ETH‑USD price and USD value of pending dividends.
- **Premium UI** – glass‑morphism cards, dark theme, smooth micro‑animations.

## 🚀 Quick Start

### Prerequisites

- PHP 8.2+, Composer, Node 20+, npm
- **Alchemy** account (free tier) for Sepolia RPC & webhook
- **MetaMask** extension (Sepolia testnet)

### 1. Clone the repository & install dependencies

```bash
git clone https://github.com/your-username/hans-defi-dashboard.git
cd hans-defi-dashboard
composer install
npm install
```

### 2. Environment configuration

Copy the example env file and fill in your values:

```bash
cp .env.example .env
```

| Variable | Description |
|---|---|
| `SMART_CONTRACT_ADDRESS` | Address of the deployed TEST token contract (Deploy with Remix on Sepolia first). |
| `ALCHEMY_URL` | Sepolia RPC endpoint from Alchemy (`https://eth-sepolia.g.alchemy.com/v2/<YOUR_KEY>`). |
| `COINGECKO_API_URL` | CoinGecko price endpoint (default provided). |
| `NGROK_URL` | Public URL that forwards to your local server (e.g., `https://karyotypical-luna-ulteriorly.ngrok-free.dev`). |
| `LOCAL_SERVER_URL` | Base URL of the Laravel dev server (e.g., `http://127.0.0.1:8000`). |

> **Never commit the real `.env` file** – it is already excluded via `.gitignore`.

### 3. Database setup

```bash
php artisan migrate
```

### 4. Run the application

```bash
# Laravel backend (default port 8000)
php artisan serve

# Front‑end (Vite)
npm run dev
```

### 5. Expose the server to the internet (for Alchemy webhook)

```bash
ngrok http 8000 --hostname=karyotypical-luna-ulteriorly.ngrok-free.dev
```

Now Alchemy can post events to:

```
https://karyotypical-luna-ulteriorly.ngrok-free.dev/api/alchemy/webhook
```

### 6. Deploy the smart contract

1. Open **Remix** (https://remix.ethereum.org).
2. Paste `contracts/Token.sol` and compile it with Solidity ^0.7.0.
3. Deploy to the Sepolia network using your MetaMask wallet.
4. Copy the deployed contract address into `SMART_CONTRACT_ADDRESS` in `.env`.

### 7. Use the dashboard

- Visit `http://127.0.0.1:8000/admin/login`.
- Log in with the hard‑coded admin credentials (`admin@gmail.com` / `123456789`).
- Connect your MetaMask wallet, mint tokens, record dividends, and claim payouts.

## 🛠️ Project Structure (highlights)

```
app/
│─ Http/
│   ├─ Controllers/
│   │   ├─ AdminAuthController.php
│   │   └─ BlockchainWebhookController.php   # receives Alchemy webhook
│   └─ Middleware/AdminAuth.php
│─ Models/
│   ├─ User.php
│   ├─ TokenBalance.php
│   └─ DividendDistribution.php
│─ Services/
│   ├─ Web3Service.php      # RPC calls (balanceOf, etc.)
│   ├─ PriceService.php     # CoinGecko fetch
│   └─ WebhookProcessor.php# sync DB from Alchemy events
resources/
│─ js/
│   ├─ app.js
│   └─ components/Dashboard.vue   # UI + contract interaction
│─ abi/TestToken.json               # Minimal ABI for Web3 calls
routes/
│─ web.php        # admin login & dashboard routes
│─ api.php        # Alchemy webhook + stats endpoints
```

## 📄 License

MIT – feel free to fork, improve, or adapt for your own projects.
