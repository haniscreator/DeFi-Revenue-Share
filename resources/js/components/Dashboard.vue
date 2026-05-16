<template>
  <v-app theme="dark">
    <v-main style="background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%); min-height: 100vh;">
      <v-container class="pt-8">

        <!-- Header -->
        <v-row class="mb-4">
          <v-col cols="12">
            <div class="d-flex align-center justify-space-between flex-wrap ga-3">
              <div>
                <h1 class="text-h3 font-weight-black" style="background: linear-gradient(90deg, #bb86fc, #03dac6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                  DeFi Revenue Share
                </h1>
                <p class="text-body-2 text-grey-lighten-1 mt-1">
                  <span class="text-grey">Connected Wallet:</span>
                  <span class="text-primary ml-1">{{ shortAddress }}</span>
                </p>
              </div>
              <div class="d-flex align-center ga-2">
                <v-chip :color="isConnected ? 'success' : 'error'" variant="elevated" size="small">
                  <v-icon start>{{ isConnected ? 'mdi-check-circle' : 'mdi-alert-circle' }}</v-icon>
                  {{ isConnected ? 'Sepolia Connected' : 'Not Connected' }}
                </v-chip>
                <v-btn
                  v-if="isConnected"
                  color="grey-darken-1"
                  variant="outlined"
                  size="small"
                  prepend-icon="mdi-logout"
                  @click="disconnectWallet"
                >
                  Disconnect
                </v-btn>
              </div>
            </div>
          </v-col>
        </v-row>

        <!-- Stat Cards -->
        <v-row v-if="isConnected">

          <!-- HANS Balance -->
          <v-col cols="12" md="4">
            <v-card class="glass-card h-100" elevation="0">
              <v-card-item>
                <template #prepend>
                  <v-icon size="36" color="purple-lighten-2">mdi-currency-eth</v-icon>
                </template>
                <v-card-subtitle class="text-uppercase text-grey-lighten-1 font-weight-bold text-xs">
                  Total TESTS Balance
                </v-card-subtitle>
                <div class="text-h4 font-weight-black mt-2 text-white">
                  {{ formatNum(stats.hans_balance) }}
                  <span class="text-h6 text-purple-lighten-2">TESTS</span>
                </div>
                <div class="text-caption text-grey-lighten-1 mt-1">Locked in Revenue Share</div>
              </v-card-item>
            </v-card>
          </v-col>

          <!-- Pending ETH Dividends -->
          <v-col cols="12" md="4">
            <v-card class="glass-card h-100" elevation="0">
              <v-card-item>
                <template #prepend>
                  <v-icon size="36" color="cyan-lighten-2">mdi-bank</v-icon>
                </template>
                <v-card-subtitle class="text-uppercase text-grey-lighten-1 font-weight-bold">
                  Pending ETH Dividends
                </v-card-subtitle>
                <div class="text-h4 font-weight-black mt-2 text-white">
                  {{ formatNum(stats.pending_eth) }}
                  <span class="text-h6 text-cyan-lighten-2">ETH</span>
                </div>
                <div class="text-body-2 text-primary mt-1">≈ ${{ formatNum(stats.usd_value) }} USD</div>
              </v-card-item>
              <v-divider color="rgba(255,255,255,0.1)"></v-divider>
              <v-card-actions class="pa-4">
                <v-btn
                  block
                  color="cyan"
                  variant="elevated"
                  size="large"
                  :loading="claiming"
                  :disabled="!isConnected"
                  prepend-icon="mdi-hand-coin"
                  @click="claimDividends"
                  style="letter-spacing: 1px; font-weight: 700;"
                >
                  Claim Dividends
                </v-btn>
              </v-card-actions>
            </v-card>
          </v-col>

          <!-- ETH Price -->
          <v-col cols="12" md="4">
            <v-card class="glass-card h-100" elevation="0">
              <v-card-item>
                <template #prepend>
                  <v-icon size="36" color="green-lighten-2">mdi-chart-line</v-icon>
                </template>
                <v-card-subtitle class="text-uppercase text-grey-lighten-1 font-weight-bold">
                  Current ETH Price
                </v-card-subtitle>
                <div class="text-h4 font-weight-black mt-2 text-green-lighten-1">
                  ${{ formatNum(stats.eth_price) }}
                </div>
                <div class="text-caption text-grey-lighten-1 mt-1">Powered by CoinGecko</div>
              </v-card-item>
            </v-card>
          </v-col>
        </v-row>

        <!-- Testing Panel -->
        <v-row v-if="isConnected" class="mt-4">
          <v-col cols="12">
            <v-card class="glass-card" elevation="0">
              <v-card-title class="text-white pa-4 pb-0">
                <v-icon class="mr-2" color="amber">mdi-flask</v-icon>
                Test Actions
                <v-chip size="x-small" color="amber" class="ml-2">Sepolia</v-chip>
              </v-card-title>
              <v-card-subtitle class="px-4 pb-2 text-grey-lighten-1">
                Interact directly with the smart contract on Sepolia testnet
              </v-card-subtitle>
              <v-divider color="rgba(255,255,255,0.08)"></v-divider>
              <v-card-text class="pa-4">
                <v-row>
                  <!-- Mint -->
                  <v-col cols="12" md="4">
                    <div class="text-overline text-purple-lighten-2 mb-2">
                      <v-icon size="14">mdi-plus-circle</v-icon> Mint Tokens
                    </div>
                    <p class="text-caption text-grey-lighten-1 mb-3">
                      Send ETH → receive TEST tokens (1:1 ratio).
                    </p>
                    <v-text-field
                      v-model="mintAmount"
                      label="ETH Amount to Mint"
                      type="number"
                      step="0.001"
                      placeholder="e.g. 0.05"
                      variant="outlined"
                      density="compact"
                      color="purple-lighten-2"
                      prefix="Ξ"
                    ></v-text-field>
                    <v-btn
                      block
                      color="purple"
                      :loading="minting"
                      :disabled="!mintAmount"
                      prepend-icon="mdi-plus-circle"
                      @click="mintTokens"
                    >Mint Tokens</v-btn>
                  </v-col>

                  <!-- Record Dividend -->
                  <v-col cols="12" md="4">
                    <div class="text-overline text-cyan-lighten-2 mb-2">
                      <v-icon size="14">mdi-cash-multiple</v-icon> Record Dividend
                    </div>
                    <p class="text-caption text-grey-lighten-1 mb-3">
                      Distribute ETH to all holders proportional to their balance.
                    </p>
                    <v-text-field
                      v-model="dividendAmount"
                      label="ETH to Distribute"
                      type="number"
                      step="0.001"
                      placeholder="e.g. 0.01"
                      variant="outlined"
                      density="compact"
                      color="cyan-lighten-2"
                      prefix="Ξ"
                    ></v-text-field>
                    <v-btn
                      block
                      color="teal"
                      :loading="recording"
                      :disabled="!dividendAmount"
                      prepend-icon="mdi-cash-multiple"
                      @click="recordDividend"
                    >Record Dividend</v-btn>
                  </v-col>

                  <!-- Burn -->
                  <v-col cols="12" md="4">
                    <div class="text-overline text-red-lighten-2 mb-2">
                      <v-icon size="14">mdi-fire</v-icon> Burn All Tokens
                    </div>
                    <p class="text-caption text-grey-lighten-1 mb-3">
                      Burn all your TEST tokens and get your ETH back sent to your wallet.
                    </p>
                    <v-alert type="warning" variant="tonal" density="compact" class="mb-3 text-caption">
                      Burns 100% of your TEST balance
                    </v-alert>
                    <v-btn
                      block
                      color="red"
                      variant="outlined"
                      :loading="burning"
                      :disabled="!stats.hans_balance || stats.hans_balance == '0.00'"
                      prepend-icon="mdi-fire"
                      @click="burnTokens"
                    >Burn All Tokens</v-btn>
                  </v-col>
                </v-row>
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>

        <!-- TX Log -->
        <v-row v-if="txLogs.length" class="mt-4">
          <v-col cols="12">
            <v-card class="glass-card" elevation="0">
              <v-card-title class="pa-4 pb-2 text-white">
                <v-icon class="mr-2" color="green">mdi-receipt-text</v-icon>
                Transaction Log
              </v-card-title>
              <v-card-text class="pa-4 pt-0">
                <v-list density="compact" bg-color="transparent">
                  <v-list-item
                    v-for="(log, i) in txLogs"
                    :key="i"
                    :prepend-icon="log.icon"
                    :title="log.label"
                    :subtitle="log.hash"
                    :base-color="log.color"
                    class="mb-1"
                  >
                    <template #append>
                      <v-btn
                        :href="`https://sepolia.etherscan.io/tx/${log.hash}`"
                        target="_blank"
                        size="x-small"
                        variant="text"
                        icon="mdi-open-in-new"
                      ></v-btn>
                    </template>
                  </v-list-item>
                </v-list>
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>

        <!-- Not Connected -->
        <v-row v-if="!isConnected" class="justify-center mt-12">
          <v-col cols="12" md="5" class="text-center">
            <v-icon size="80" color="grey-darken-2">mdi-wallet-outline</v-icon>
            <h2 class="text-h5 mt-4 mb-2 text-white">Connect Your Wallet</h2>
            <p class="text-body-2 text-grey-lighten-1 mb-6">
              Connect your MetaMask wallet on Sepolia testnet to view your HANS balance and dividends.
            </p>
            <v-btn color="primary" size="large" prepend-icon="mdi-wallet" @click="connectWallet">
              Connect MetaMask
            </v-btn>
          </v-col>
        </v-row>

      </v-container>

      <!-- Snackbar -->
      <v-snackbar v-model="snackbar.show" :color="snackbar.color" timeout="5000" location="top right">
        {{ snackbar.message }}
        <template #actions>
          <v-btn variant="text" icon="mdi-close" @click="snackbar.show = false"></v-btn>
        </template>
      </v-snackbar>
    </v-main>
  </v-app>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { ethers } from 'ethers';
import axios from 'axios';

const CONTRACT_ADDRESS = '0x2a0Dbb3E1002f6a29a5AFdA7a60D1D374b347839';

// ABI — only functions we call from frontend
const CONTRACT_ABI = [
  "function mint() payable",
  "function burn(address payable dest)",
  "function recordDividend() payable",
  "function withdrawDividend(address payable dest)",
  "function balanceOf(address) view returns (uint256)",
  "function getWithdrawableDividend(address payee) view returns (uint256)",
];

// State
const stats = ref({ hans_balance: '0.00', pending_eth: '0.00', usd_value: '0.00', eth_price: '0.00' });
const walletAddress = ref('');
const mintAmount = ref('');
const dividendAmount = ref('');
const txLogs = ref([]);

// Loading flags
const loading = ref(false);
const claiming = ref(false);
const minting = ref(false);
const recording = ref(false);
const burning = ref(false);

// Snackbar
const snackbar = ref({ show: false, message: '', color: 'success' });

const isConnected = computed(() => !!walletAddress.value);
const shortAddress = computed(() =>
  walletAddress.value ? `${walletAddress.value.slice(0, 6)}...${walletAddress.value.slice(-4)}` : 'Not Connected'
);

const notify = (message, color = 'success') => {
  snackbar.value = { show: true, message, color };
};

const formatNum = (val) => {
  const n = parseFloat(val || 0);
  return isNaN(n) ? '0.0000' : n.toFixed(4);
};

const logTx = (label, hash, icon, color) => {
  txLogs.value.unshift({ label, hash, icon, color });
};

// ─── Get provider + signer ─────────────────────────────────────────────────
const getContract = async () => {
  const provider = new ethers.BrowserProvider(window.ethereum);
  const signer = await provider.getSigner();
  return new ethers.Contract(CONTRACT_ADDRESS, CONTRACT_ABI, signer);
};

// ─── Load stats from backend ───────────────────────────────────────────────
const loadStats = async () => {
  if (!walletAddress.value) return;
  loading.value = true;
  try {
    // Fetch balance + dividends directly from chain
    const provider = new ethers.BrowserProvider(window.ethereum);
    const contract = new ethers.Contract(CONTRACT_ADDRESS, CONTRACT_ABI, provider);

    const [rawBal, rawDiv] = await Promise.all([
      contract.balanceOf(walletAddress.value),
      contract.getWithdrawableDividend(walletAddress.value),
    ]);

    const hansBal = parseFloat(ethers.formatEther(rawBal));
    const pendingEth = parseFloat(ethers.formatEther(rawDiv));

    // Fetch ETH price from backend
    const priceResp = await axios.get(`/api/dashboard/stats?wallet=${walletAddress.value}`).catch(() => null);
    const ethPrice = priceResp?.data?.eth_price ?? 0;

    stats.value = {
      hans_balance: hansBal,
      pending_eth: pendingEth,
      usd_value: (pendingEth * ethPrice).toFixed(2),
      eth_price: ethPrice,
    };
  } catch (e) {
    console.error('loadStats error:', e);
  } finally {
    loading.value = false;
  }
};

// ─── Connect MetaMask ──────────────────────────────────────────────────────
const connectWallet = async () => {
  if (!window.ethereum) {
    notify('MetaMask not detected! Please install it.', 'error');
    return;
  }
  try {
    const provider = new ethers.BrowserProvider(window.ethereum);
    const accounts = await provider.send('eth_requestAccounts', []);
    walletAddress.value = accounts[0];
    await loadStats();
  } catch (e) {
    notify('Wallet connection rejected.', 'error');
  }
};

// ─── Disconnect wallet ─────────────────────────────────────────────────────
const disconnectWallet = () => {
  walletAddress.value = '';
  stats.value = { hans_balance: '0.00', pending_eth: '0.00', usd_value: '0.00', eth_price: '0.00' };
  txLogs.value = [];
  notify('Wallet disconnected. Switch accounts in MetaMask, then reconnect.', 'info');
};

// ─── Mint tokens ───────────────────────────────────────────────────────────
const mintTokens = async () => {
  minting.value = true;
  try {
    const contract = await getContract();
    const tx = await contract.mint({ value: ethers.parseEther(String(mintAmount.value)) });
    logTx(`Mint ${mintAmount.value} ETH → TEST`, tx.hash, 'mdi-plus-circle', 'purple');
    notify(`Minting ${mintAmount.value} ETH of tokens... waiting for confirmation`);
    await tx.wait();
    notify(`✅ Minted successfully!`, 'success');
    mintAmount.value = '';
    await loadStats();
  } catch (e) {
    notify('Mint failed: ' + (e.reason || e.message), 'error');
  } finally {
    minting.value = false;
  }
};

// ─── Record dividend ───────────────────────────────────────────────────────
const recordDividend = async () => {
  recording.value = true;
  try {
    const contract = await getContract();
    const tx = await contract.recordDividend({ value: ethers.parseEther(String(dividendAmount.value)) });
    logTx(`Record Dividend ${dividendAmount.value} ETH`, tx.hash, 'mdi-cash-multiple', 'teal');
    notify(`Recording dividend of ${dividendAmount.value} ETH...`);
    await tx.wait();
    notify('✅ Dividend recorded and distributed to all holders!', 'success');
    dividendAmount.value = '';
    await loadStats();
  } catch (e) {
    notify('Record dividend failed: ' + (e.reason || e.message), 'error');
  } finally {
    recording.value = false;
  }
};

// ─── Claim dividend ────────────────────────────────────────────────────────
const claimDividends = async () => {
  claiming.value = true;
  try {
    const contract = await getContract();
    const tx = await contract.withdrawDividend(walletAddress.value);
    logTx('Claim Dividends', tx.hash, 'mdi-hand-coin', 'cyan');
    notify('Claiming dividends... waiting for confirmation');
    await tx.wait();
    notify('✅ Dividends claimed successfully!', 'success');
    await loadStats();
  } catch (e) {
    notify('Claim failed: ' + (e.reason || e.message), 'error');
  } finally {
    claiming.value = false;
  }
};

// ─── Burn tokens ───────────────────────────────────────────────────────────
const burnTokens = async () => {
  burning.value = true;
  try {
    const contract = await getContract();
    const tx = await contract.burn(walletAddress.value);
    logTx('Burn All Tokens', tx.hash, 'mdi-fire', 'red');
    notify('Burning tokens... waiting for confirmation');
    await tx.wait();
    notify('✅ Tokens burned! ETH returned to your wallet.', 'success');
    await loadStats();
  } catch (e) {
    notify('Burn failed: ' + (e.reason || e.message), 'error');
  } finally {
    burning.value = false;
  }
};

// Auto-connect on load
onMounted(async () => {
  if (window.ethereum?.selectedAddress) {
    walletAddress.value = window.ethereum.selectedAddress;
    await loadStats();
  }

  // Listen for account changes
  window.ethereum?.on('accountsChanged', async (accounts) => {
    walletAddress.value = accounts[0] || '';
    if (walletAddress.value) await loadStats();
  });
});
</script>

<style scoped>
.glass-card {
  background: rgba(255, 255, 255, 0.04) !important;
  backdrop-filter: blur(16px);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 20px !important;
  transition: border-color 0.3s;
}
.glass-card:hover {
  border-color: rgba(187, 134, 252, 0.3);
}
.text-xs {
  font-size: 0.7rem;
}
</style>
