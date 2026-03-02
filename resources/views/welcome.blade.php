<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GHL Pay Bridge — Payment Processor Integration</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 400 700; font-display: swap; src: url(/fonts/inter.woff2) format('woff2'); }
        @font-face { font-family: 'JetBrains Mono'; font-style: normal; font-weight: 400 600; font-display: swap; src: url(/fonts/jetbrains-mono.woff2) format('woff2'); }
    </style>
</head>
<body class="bg-slate-950 text-slate-200 font-sans min-h-screen" x-data="dashboard()" x-init="init()">

    <!-- Top Nav -->
    <nav class="border-b border-slate-800 bg-slate-950/80 backdrop-blur-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <span class="text-lg font-semibold text-white">GHL Pay Bridge</span>
                <span class="text-xs bg-blue-500/20 text-blue-400 px-2 py-0.5 rounded-full font-medium">v1.0</span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-xs text-slate-500 font-mono">Sandbox Mode</span>
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-sm text-slate-400">admin@ghl-bridge.test</span>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 border-r border-slate-800 min-h-[calc(100vh-4rem)] bg-slate-950 p-4 hidden lg:block relative overflow-hidden">
            <div class="absolute inset-0 opacity-[0.04]">
                <img src="/images/hero.jpg" alt="" class="w-full h-full object-cover">
            </div>
            <div class="relative">
            <nav class="space-y-1">
                <template x-for="item in sidebarItems" :key="item.id">
                    <button @click="activeTab = item.id"
                        :class="activeTab === item.id ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800/50'"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors">
                        <span x-html="item.icon" class="w-5 h-5 shrink-0"></span>
                        <span x-text="item.label"></span>
                        <span x-show="item.badge" x-text="item.badge"
                            class="ml-auto text-xs bg-blue-500/20 text-blue-400 px-1.5 py-0.5 rounded-full"></span>
                    </button>
                </template>
            </nav>
            <div class="mt-8 p-3 rounded-lg bg-slate-900 border border-slate-800">
                <p class="text-xs text-slate-500 mb-1">Platform Fee Rate</p>
                <p class="text-2xl font-semibold text-white font-mono">0.5%</p>
                <p class="text-xs text-slate-500 mt-1">+ Stripe 2.9% + $0.30</p>
            </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 lg:p-8 overflow-auto">

            <!-- Dashboard Tab -->
            <div x-show="activeTab === 'dashboard'" x-transition>
                <h1 class="text-2xl font-semibold text-white mb-6">Dashboard</h1>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <template x-for="stat in stats" :key="stat.label">
                        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
                            <p class="text-xs text-slate-500 uppercase tracking-wide" x-text="stat.label"></p>
                            <p class="text-2xl font-semibold text-white mt-1 font-mono" x-text="stat.value"></p>
                            <p class="text-xs mt-2" :class="stat.trend > 0 ? 'text-emerald-400' : 'text-red-400'">
                                <span x-text="stat.trend > 0 ? '↑' : '↓'"></span>
                                <span x-text="Math.abs(stat.trend) + '%'"></span>
                                <span class="text-slate-500">vs last month</span>
                            </p>
                        </div>
                    </template>
                </div>

                <!-- Revenue Chart Area -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-sm font-medium text-white">Platform Fee Revenue</h2>
                        <div class="flex gap-2">
                            <template x-for="period in ['7D','30D','90D']" :key="period">
                                <button @click="chartPeriod = period"
                                    :class="chartPeriod === period ? 'bg-blue-500/20 text-blue-400' : 'text-slate-500 hover:text-slate-300'"
                                    class="text-xs px-3 py-1 rounded-md font-medium transition-colors" x-text="period">
                                </button>
                            </template>
                        </div>
                    </div>
                    <div class="flex items-end gap-1 h-40">
                        <template x-for="(bar, i) in chartData" :key="i">
                            <div class="flex-1 rounded-t-sm transition-all duration-500"
                                :style="`height: ${bar}%; background: linear-gradient(to top, rgb(59 130 246 / 0.6), rgb(6 182 212 / 0.4));`">
                            </div>
                        </template>
                    </div>
                    <div class="flex justify-between mt-2 text-xs text-slate-600 font-mono">
                        <template x-for="label in chartLabels" :key="label">
                            <span x-text="label"></span>
                        </template>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between">
                        <h2 class="text-sm font-medium text-white">Recent Transactions</h2>
                        <span class="text-xs text-slate-500" x-text="transactions.length + ' total'"></span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-xs text-slate-500 uppercase tracking-wide">
                                    <th class="px-6 py-3 text-left">Transaction ID</th>
                                    <th class="px-6 py-3 text-left">Account</th>
                                    <th class="px-6 py-3 text-right">Amount</th>
                                    <th class="px-6 py-3 text-right">Platform Fee</th>
                                    <th class="px-6 py-3 text-right">Processor Fee</th>
                                    <th class="px-6 py-3 text-center">Status</th>
                                    <th class="px-6 py-3 text-right">Time</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                <template x-for="tx in transactions.slice(0, 8)" :key="tx.id">
                                    <tr class="hover:bg-slate-800/50 transition-colors">
                                        <td class="px-6 py-3 font-mono text-xs text-slate-400" x-text="tx.id"></td>
                                        <td class="px-6 py-3 text-slate-300" x-text="tx.account"></td>
                                        <td class="px-6 py-3 text-right font-mono text-white" x-text="'$' + tx.amount.toFixed(2)"></td>
                                        <td class="px-6 py-3 text-right font-mono text-blue-400" x-text="'$' + tx.platformFee.toFixed(2)"></td>
                                        <td class="px-6 py-3 text-right font-mono text-slate-500" x-text="'$' + tx.processorFee.toFixed(2)"></td>
                                        <td class="px-6 py-3 text-center">
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium"
                                                :class="{
                                                    'bg-emerald-500/20 text-emerald-400': tx.status === 'settled',
                                                    'bg-amber-500/20 text-amber-400': tx.status === 'pending',
                                                    'bg-red-500/20 text-red-400': tx.status === 'declined',
                                                    'bg-purple-500/20 text-purple-400': tx.status === 'refunded'
                                                }"
                                                x-text="tx.status"></span>
                                        </td>
                                        <td class="px-6 py-3 text-right text-xs text-slate-500" x-text="tx.time"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Connections Tab -->
            <div x-show="activeTab === 'connections'" x-transition>
                <h1 class="text-2xl font-semibold text-white mb-6">Connected Accounts</h1>
                <div class="grid gap-4">
                    <template x-for="conn in connections" :key="conn.id">
                        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-lg font-bold"
                                    :style="`background: ${conn.color}20; color: ${conn.color};`"
                                    x-text="conn.name.charAt(0)"></div>
                                <div>
                                    <p class="font-medium text-white" x-text="conn.name"></p>
                                    <p class="text-xs text-slate-500" x-text="conn.ghlId"></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-mono text-sm text-white" x-text="'$' + conn.volume.toLocaleString()"></p>
                                <p class="text-xs text-slate-500" x-text="conn.txCount + ' transactions'"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full" :class="conn.active ? 'bg-emerald-500' : 'bg-red-500'"></div>
                                <span class="text-xs" :class="conn.active ? 'text-emerald-400' : 'text-red-400'"
                                    x-text="conn.active ? 'Connected' : 'Disconnected'"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Handshake Tab -->
            <div x-show="activeTab === 'handshake'" x-transition>
                <h1 class="text-2xl font-semibold text-white mb-6">API Handshake Flow</h1>
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-8">
                    <div class="flex items-center justify-center mb-8 gap-2">
                        <button @click="runHandshake()" :disabled="handshakeRunning"
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 disabled:opacity-50 text-white text-sm font-medium rounded-lg transition-colors">
                            <span x-show="!handshakeRunning">Run Handshake Simulation</span>
                            <span x-show="handshakeRunning">Running...</span>
                        </button>
                        <button @click="resetHandshake()" class="px-4 py-2.5 text-slate-400 hover:text-white text-sm font-medium rounded-lg border border-slate-700 hover:border-slate-600 transition-colors">
                            Reset
                        </button>
                    </div>

                    <!-- Flow Steps -->
                    <div class="max-w-2xl mx-auto space-y-4">
                        <template x-for="(step, i) in handshakeSteps" :key="i">
                            <div class="flex items-start gap-4" :class="step.done ? 'opacity-100' : (step.active ? 'opacity-100' : 'opacity-30')">
                                <div class="w-10 h-10 rounded-full shrink-0 flex items-center justify-center border-2 transition-all duration-300"
                                    :class="{
                                        'border-emerald-500 bg-emerald-500/20': step.done,
                                        'border-blue-500 bg-blue-500/20 animate-pulse': step.active && !step.done,
                                        'border-slate-700 bg-slate-800': !step.done && !step.active
                                    }">
                                    <span x-show="step.done" class="text-emerald-400">✓</span>
                                    <span x-show="!step.done" class="text-xs font-mono text-slate-400" x-text="i + 1"></span>
                                </div>
                                <div class="flex-1 pb-4">
                                    <div class="flex items-center gap-2">
                                        <span class="px-1.5 py-0.5 rounded text-xs font-mono"
                                            :class="step.from === 'GHL' ? 'bg-orange-500/20 text-orange-400' : (step.from === 'Bridge' ? 'bg-blue-500/20 text-blue-400' : 'bg-purple-500/20 text-purple-400')"
                                            x-text="step.from"></span>
                                        <span class="text-slate-600">→</span>
                                        <span class="px-1.5 py-0.5 rounded text-xs font-mono"
                                            :class="step.to === 'GHL' ? 'bg-orange-500/20 text-orange-400' : (step.to === 'Bridge' ? 'bg-blue-500/20 text-blue-400' : 'bg-purple-500/20 text-purple-400')"
                                            x-text="step.to"></span>
                                    </div>
                                    <p class="text-sm text-white mt-1 font-medium" x-text="step.label"></p>
                                    <p class="text-xs text-slate-500 mt-0.5" x-text="step.detail"></p>
                                    <div x-show="step.done" class="mt-2 p-2 bg-slate-800 rounded font-mono text-xs text-emerald-400 overflow-x-auto">
                                        <span x-text="step.response"></span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Fee Calculator Tab -->
            <div x-show="activeTab === 'calculator'" x-transition>
                <h1 class="text-2xl font-semibold text-white mb-6">Fee Calculator</h1>
                <div class="max-w-xl mx-auto bg-slate-900 border border-slate-800 rounded-xl p-8">
                    <label class="text-sm text-slate-400">Transaction Amount</label>
                    <div class="mt-2 relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 text-lg font-mono">$</span>
                        <input type="number" x-model.number="calcAmount" step="0.01" min="0"
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg py-3 pl-10 pr-4 text-2xl font-mono text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>

                    <div class="mt-8 space-y-4">
                        <div class="flex justify-between items-center py-3 border-b border-slate-800">
                            <span class="text-sm text-slate-400">Transaction Amount</span>
                            <span class="font-mono text-white" x-text="'$' + calcAmount.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-slate-800">
                            <span class="text-sm text-slate-400">Stripe Fee (2.9% + $0.30)</span>
                            <span class="font-mono text-amber-400" x-text="'-$' + calcStripeFee.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-slate-800">
                            <span class="text-sm text-slate-400">Platform Fee (0.5%)</span>
                            <span class="font-mono text-blue-400" x-text="'-$' + calcPlatformFee.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-slate-800">
                            <span class="text-sm font-medium text-white">Merchant Receives</span>
                            <span class="font-mono text-lg text-emerald-400" x-text="'$' + calcMerchantNet.toFixed(2)"></span>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-slate-800 rounded-lg">
                        <p class="text-xs text-slate-500 mb-2">Fee Distribution</p>
                        <div class="flex h-3 rounded-full overflow-hidden gap-0.5">
                            <div class="bg-emerald-500 rounded-l-full transition-all duration-300" :style="`width: ${calcMerchantPct}%`"></div>
                            <div class="bg-amber-500 transition-all duration-300" :style="`width: ${calcStripePct}%`"></div>
                            <div class="bg-blue-500 rounded-r-full transition-all duration-300" :style="`width: ${calcPlatformPct}%`"></div>
                        </div>
                        <div class="flex justify-between mt-2 text-xs">
                            <span class="text-emerald-400">Merchant <span x-text="calcMerchantPct.toFixed(1) + '%'" class="font-mono"></span></span>
                            <span class="text-amber-400">Stripe <span x-text="calcStripePct.toFixed(1) + '%'" class="font-mono"></span></span>
                            <span class="text-blue-400">Platform <span x-text="calcPlatformPct.toFixed(1) + '%'" class="font-mono"></span></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Webhooks Tab -->
            <div x-show="activeTab === 'webhooks'" x-transition>
                <h1 class="text-2xl font-semibold text-white mb-6">Webhook Event Log</h1>
                <div class="space-y-2">
                    <template x-for="event in webhookEvents" :key="event.id">
                        <div class="bg-slate-900 border border-slate-800 rounded-lg px-5 py-3 flex items-center gap-4 hover:bg-slate-800/50 transition-colors cursor-pointer"
                            @click="event.expanded = !event.expanded">
                            <div class="w-2 h-2 rounded-full shrink-0"
                                :class="{
                                    'bg-emerald-500': event.type.includes('succeeded'),
                                    'bg-red-500': event.type.includes('failed'),
                                    'bg-amber-500': event.type.includes('pending'),
                                    'bg-blue-500': event.type.includes('created') || event.type.includes('connected')
                                }"></div>
                            <span class="font-mono text-xs text-slate-300 w-48 shrink-0" x-text="event.type"></span>
                            <span class="text-xs text-slate-500 flex-1" x-text="event.account"></span>
                            <span class="text-xs text-slate-600 font-mono" x-text="event.time"></span>
                        </div>
                        <div x-show="event.expanded" x-collapse class="ml-6 mb-2 p-3 bg-slate-800 rounded-lg font-mono text-xs text-slate-400 whitespace-pre" x-text="event.payload"></div>
                    </template>
                </div>
            </div>

            <!-- Settings Tab -->
            <div x-show="activeTab === 'settings'" x-transition>
                <h1 class="text-2xl font-semibold text-white mb-6">Settings</h1>
                <div class="max-w-xl space-y-6">
                    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                        <h2 class="text-sm font-medium text-white mb-4">API Configuration</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs text-slate-500">GHL App ID</label>
                                <div class="mt-1 p-2.5 bg-slate-800 border border-slate-700 rounded-lg font-mono text-xs text-slate-300">ghb_app_6a8f3c2d1e</div>
                            </div>
                            <div>
                                <label class="text-xs text-slate-500">API Secret</label>
                                <div class="mt-1 p-2.5 bg-slate-800 border border-slate-700 rounded-lg font-mono text-xs text-slate-300">ghb_sec_••••••••••••••4f2a</div>
                            </div>
                            <div>
                                <label class="text-xs text-slate-500">Webhook Endpoint</label>
                                <div class="mt-1 p-2.5 bg-slate-800 border border-slate-700 rounded-lg font-mono text-xs text-blue-400">https://api.ghlpaybridge.com/webhooks/v1</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                        <h2 class="text-sm font-medium text-white mb-4">Fee Structure</h2>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-slate-400">Platform Fee Rate</span>
                                <span class="font-mono text-white">0.50%</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-slate-400">Minimum Fee</span>
                                <span class="font-mono text-white">$0.10</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-slate-400">Maximum Fee Cap</span>
                                <span class="font-mono text-white">$50.00</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-slate-400">Settlement Delay</span>
                                <span class="font-mono text-white">T+2 days</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
    function dashboard() {
        const accounts = ['Apex Digital Agency', 'Momentum Growth Co', 'Pinnacle Marketing', 'Elevate Coaching', 'Horizon Ventures'];
        const colors = ['#3b82f6', '#f59e0b', '#10b981', '#8b5cf6', '#ef4444'];
        const statuses = ['settled', 'settled', 'settled', 'settled', 'pending', 'declined', 'refunded', 'settled'];

        function makeTx(i) {
            const amt = +(Math.random() * 500 + 20).toFixed(2);
            const pf = +(amt * 0.005).toFixed(2);
            const sf = +(amt * 0.029 + 0.30).toFixed(2);
            const hrs = Math.floor(Math.random() * 72);
            return {
                id: 'txn_' + Math.random().toString(36).substring(2, 10),
                account: accounts[i % accounts.length],
                amount: amt,
                platformFee: pf,
                processorFee: sf,
                status: statuses[i % statuses.length],
                time: hrs === 0 ? 'just now' : hrs + 'h ago'
            };
        }

        const txns = Array.from({length: 25}, (_, i) => makeTx(i));

        return {
            activeTab: 'dashboard',
            chartPeriod: '30D',
            calcAmount: 250.00,
            handshakeRunning: false,

            sidebarItems: [
                { id: 'dashboard', label: 'Dashboard', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>', badge: null },
                { id: 'connections', label: 'Connections', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>', badge: '5' },
                { id: 'handshake', label: 'API Handshake', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>', badge: null },
                { id: 'calculator', label: 'Fee Calculator', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="10" y2="14"/><line x1="14" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="16" y2="18"/></svg>', badge: null },
                { id: 'webhooks', label: 'Webhooks', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>', badge: '12' },
                { id: 'settings', label: 'Settings', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 15a3 3 0 100-6 3 3 0 000 6z"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z"/></svg>', badge: null },
            ],

            stats: [
                { label: 'Total Volume', value: '$127,842', trend: 12.3 },
                { label: 'Platform Fees', value: '$639.21', trend: 8.7 },
                { label: 'Active Connections', value: '5', trend: 25 },
                { label: 'Transactions', value: '1,247', trend: -2.1 },
            ],

            chartData: [45, 62, 38, 71, 55, 89, 42, 67, 73, 58, 81, 49, 65, 77, 53, 88, 61, 72, 46, 83, 57, 69, 78, 52, 86, 64, 71, 48, 93, 75],
            chartLabels: ['Mar 3', '', '', '', 'Mar 7', '', '', '', 'Mar 11', '', '', '', 'Mar 15', '', '', '', 'Mar 19', '', '', '', 'Mar 23', '', '', '', 'Mar 27', '', '', '', 'Mar 31', ''],

            transactions: txns,

            connections: [
                { id: 1, name: 'Apex Digital Agency', ghlId: 'ghl_loc_7f3a2b', volume: 42810, txCount: 384, active: true, color: '#3b82f6' },
                { id: 2, name: 'Momentum Growth Co', ghlId: 'ghl_loc_9d4c1e', volume: 31205, txCount: 291, active: true, color: '#f59e0b' },
                { id: 3, name: 'Pinnacle Marketing', ghlId: 'ghl_loc_2e8f5a', volume: 28940, txCount: 267, active: true, color: '#10b981' },
                { id: 4, name: 'Elevate Coaching', ghlId: 'ghl_loc_4b1d9c', volume: 18320, txCount: 198, active: true, color: '#8b5cf6' },
                { id: 5, name: 'Horizon Ventures', ghlId: 'ghl_loc_6c3e8f', volume: 6567, txCount: 107, active: false, color: '#ef4444' },
            ],

            handshakeSteps: [
                { from: 'GHL', to: 'Bridge', label: 'OAuth Authorization Request', detail: 'GHL sends authorization code after user installs marketplace app', response: '{ "code": "ghb_auth_9f2a3b", "scope": "payments.write transactions.read" }', done: false, active: false },
                { from: 'Bridge', to: 'GHL', label: 'Token Exchange', detail: 'Bridge exchanges auth code for access + refresh tokens', response: '{ "access_token": "ghb_at_••••4f2a", "expires_in": 3600, "refresh_token": "ghb_rt_••••8c1d" }', done: false, active: false },
                { from: 'Bridge', to: 'Stripe', label: 'Connected Account Creation', detail: 'Bridge creates Stripe connected account for the GHL location', response: '{ "id": "acct_1Nv0FG2eZvKY", "type": "express", "charges_enabled": true }', done: false, active: false },
                { from: 'Bridge', to: 'GHL', label: 'Payment Provider Registration', detail: 'Bridge registers itself as payment provider for the GHL location', response: '{ "provider_id": "pp_ghb_7a3f", "status": "active", "capabilities": ["one-time", "recurring"] }', done: false, active: false },
                { from: 'GHL', to: 'Bridge', label: 'Webhook Verification', detail: 'GHL sends test webhook to verify endpoint is receiving events', response: '{ "event": "webhook.test", "verified": true, "latency_ms": 42 }', done: false, active: false },
                { from: 'Bridge', to: 'GHL', label: 'Handshake Complete', detail: 'Connection established — location can now process payments', response: '{ "status": "connected", "location": "ghl_loc_7f3a2b", "ready": true }', done: false, active: false },
            ],

            webhookEvents: [
                { id: 1, type: 'payment.succeeded', account: 'Apex Digital Agency', time: '2m ago', expanded: false, payload: '{\n  "id": "evt_1Nv0FG",\n  "type": "payment.succeeded",\n  "amount": 149.99,\n  "currency": "usd",\n  "location": "ghl_loc_7f3a2b"\n}' },
                { id: 2, type: 'payment.succeeded', account: 'Momentum Growth Co', time: '8m ago', expanded: false, payload: '{\n  "id": "evt_2Kw1HJ",\n  "type": "payment.succeeded",\n  "amount": 299.00,\n  "currency": "usd"\n}' },
                { id: 3, type: 'payment.failed', account: 'Horizon Ventures', time: '14m ago', expanded: false, payload: '{\n  "id": "evt_3Lx2IK",\n  "type": "payment.failed",\n  "error": "card_declined",\n  "amount": 75.00\n}' },
                { id: 4, type: 'account.connected', account: 'Elevate Coaching', time: '1h ago', expanded: false, payload: '{\n  "id": "evt_4My3JL",\n  "type": "account.connected",\n  "location": "ghl_loc_4b1d9c"\n}' },
                { id: 5, type: 'payment.succeeded', account: 'Pinnacle Marketing', time: '1h ago', expanded: false, payload: '{\n  "id": "evt_5Nz4KM",\n  "type": "payment.succeeded",\n  "amount": 89.99,\n  "currency": "usd"\n}' },
                { id: 6, type: 'payout.pending', account: 'Apex Digital Agency', time: '2h ago', expanded: false, payload: '{\n  "id": "evt_6Oa5LN",\n  "type": "payout.pending",\n  "amount": 1247.50\n}' },
                { id: 7, type: 'payment.succeeded', account: 'Momentum Growth Co', time: '3h ago', expanded: false, payload: '{\n  "id": "evt_7Pb6MO",\n  "type": "payment.succeeded",\n  "amount": 450.00,\n  "currency": "usd"\n}' },
                { id: 8, type: 'subscription.created', account: 'Pinnacle Marketing', time: '3h ago', expanded: false, payload: '{\n  "id": "evt_8Qc7NP",\n  "type": "subscription.created",\n  "plan": "growth_monthly",\n  "amount": 197.00\n}' },
                { id: 9, type: 'payment.succeeded', account: 'Elevate Coaching', time: '5h ago', expanded: false, payload: '{\n  "id": "evt_9Rd8OQ",\n  "type": "payment.succeeded",\n  "amount": 350.00\n}' },
                { id: 10, type: 'payment.failed', account: 'Apex Digital Agency', time: '6h ago', expanded: false, payload: '{\n  "id": "evt_0Se9PR",\n  "type": "payment.failed",\n  "error": "insufficient_funds"\n}' },
                { id: 11, type: 'payment.succeeded', account: 'Momentum Growth Co', time: '8h ago', expanded: false, payload: '{\n  "id": "evt_1Tf0QS",\n  "type": "payment.succeeded",\n  "amount": 199.99\n}' },
                { id: 12, type: 'account.connected', account: 'Horizon Ventures', time: '12h ago', expanded: false, payload: '{\n  "id": "evt_2Ug1RT",\n  "type": "account.connected",\n  "location": "ghl_loc_6c3e8f"\n}' },
            ],

            get calcStripeFee() { return this.calcAmount * 0.029 + 0.30; },
            get calcPlatformFee() { return this.calcAmount * 0.005; },
            get calcMerchantNet() { return this.calcAmount - this.calcStripeFee - this.calcPlatformFee; },
            get calcStripePct() { return (this.calcStripeFee / this.calcAmount) * 100; },
            get calcPlatformPct() { return (this.calcPlatformFee / this.calcAmount) * 100; },
            get calcMerchantPct() { return 100 - this.calcStripePct - this.calcPlatformPct; },

            async runHandshake() {
                this.handshakeRunning = true;
                this.resetHandshake();
                for (let i = 0; i < this.handshakeSteps.length; i++) {
                    this.handshakeSteps[i].active = true;
                    await new Promise(r => setTimeout(r, 800 + Math.random() * 400));
                    this.handshakeSteps[i].done = true;
                    this.handshakeSteps[i].active = false;
                }
                this.handshakeRunning = false;
            },

            resetHandshake() {
                this.handshakeSteps.forEach(s => { s.done = false; s.active = false; });
                this.handshakeRunning = false;
            },

            init() {}
        };
    }
    </script>
</body>
</html>
