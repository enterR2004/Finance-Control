<x-app-layout>
    <div class="py-12 bg-red-600 min-h-screen">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- TÍTULO -->
            <h1 class="text-3xl font-bold text-white mb-6">Dashboard FinanceControl</h1>

            <!-- CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

                <div class="p-6 bg-white/90 rounded-xl shadow-xl">
                    <h2 class="text-lg font-bold text-red-700">Receitas (Mês)</h2>
                    <p class="text-3xl font-bold mt-2 text-green-600">R$ 2.000,00</p>
                </div>

                <div class="p-6 bg-white/90 rounded-xl shadow-xl">
                    <h2 class="text-lg font-bold text-red-700">Despesas (Mês)</h2>
                    <p class="text-3xl font-bold mt-2 text-red-600">R$ 1.200,00</p>
                </div>

                <div class="p-6 bg-white/90 rounded-xl shadow-xl">
                    <h2 class="text-lg font-bold text-red-700">Saldo</h2>
                    <p class="text-3xl font-bold mt-2 text-black">R$ 800,00</p>
                </div>

            </div>

            <!-- GRÁFICO -->
            <div class="mt-10 p-6 bg-white rounded-xl shadow-xl">
                <h2 class="text-xl font-bold text-red-700 mb-4">Resumo mensal</h2>

                <canvas id="financeChart" height="120"></canvas>
            </div>

            <!-- ÚLTIMAS TRANSAÇÕES -->
            <div class="mt-10 p-6 bg-white rounded-xl shadow-xl">
                <h2 class="text-xl font-bold text-red-700 mb-4">Últimas atividades</h2>

                <ul class="text-gray-800 text-sm space-y-2">
                    <li>+ R$ 150,00 — Freelancer (Receita)</li>
                    <li>- R$ 80,00 — Mercado (Despesa)</li>
                    <li>- R$ 120,00 — Internet (Despesa)</li>
                    <li>+ R$ 400,00 — Salário extra (Receita)</li>
                </ul>
            </div>

        </div>
    </div>

    <!-- IMPORTAÇÃO DO CHART.JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- SCRIPT DO GRÁFICO -->
    <script>
        const ctx = document.getElementById('financeChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Receitas',
                    data: [500, 700, 800, 750, 900, 950],
                    borderColor: 'green',
                    borderWidth: 3
                }, {
                    label: 'Despesas',
                    data: [300, 400, 450, 500, 650, 600],
                    borderColor: 'red',
                    borderWidth: 3
                }]
            }
        });
    </script>

</x-app-layout>
