<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Évolution des prix - Dofus</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php require 'navbar.php'; ?>

    <div class="container">
      <div class="card" id="graphique">
        <h2>Filtres - Objets "Songe"</h2>
        <div class="filters" id="filter-buttons"></div>
    </div>

    <div class="card">
        <h2>Évolution du prix (<span id="item-label">Sceptre brisé de Kabahal</span>)</h2>
        <canvas id="chart" width="800" height="400"></canvas>
    </div>

    <div class="card" id="ressources">
        <h2>Section Ressources</h2>
<script>
const colors = ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#6366f1', '#22c55e'];
let rawData = {};
let itemLabels = {};
let songeKeys = [];
let currentItem = '';
let chart;

function getData(key) {
  if (key === 'all') {
    return {
      labels: rawData.dates || [],
      datasets: Object.keys(rawData)
        .filter(k => k !== 'dates' && songeKeys.includes(k))
        .map((k, i) => ({
          label: itemLabels[k] || k,
          data: rawData[k] || [],
          borderColor: colors[i % colors.length],
          backgroundColor: 'rgba(79,70,229,0.08)',
          fill: false,
          tension: 0.3
        }))
    };
  } else {
    return {
      labels: rawData.dates || [],
      datasets: [{
        label: itemLabels[key] || key,
        data: rawData[key] || [],
        borderColor: '#4f46e5',
        backgroundColor: 'rgba(79, 70, 229, 0.12)',
        fill: true,
        tension: 0.3
      }]
    };
  }
}

function setItem(itemKey) {
  currentItem = itemKey;
  if (!chart) return;
  chart.data = getData(itemKey);
  chart.update();
  document.getElementById('item-label').textContent = (itemKey === 'all') ? 'Tous les songes' : (itemLabels[itemKey] || itemKey);
  document.querySelectorAll('.filters button').forEach(btn => btn.classList.remove('active'));
  const btn = document.querySelector(`.filters button[data-key="${itemKey}"]`);
  if (btn) btn.classList.add('active');
}

async function loadData() {
  try {
    const resp = await fetch('data.php');
    const json = await resp.json();
    rawData = json.rawData || {};
    itemLabels = json.itemLabels || {};

    // Déterminer les clés correspondant aux "songes" (label contenant "songe", insensible à la casse)
    songeKeys = Object.keys(itemLabels).filter(k => {
      return itemLabels[k] && itemLabels[k].toLowerCase().includes('songe');
    });

    // si aucun trouvé, possibilité d'utiliser une liste manuelle (décommentez/modifiez si besoin)
    // if (songeKeys.length === 0) { songeKeys = ['songe_1_key', 'songe_2_key']; }

    if (songeKeys.length === 0) {
      document.getElementById('item-label').textContent = 'Aucune ressource "songe" trouvée';
      document.getElementById('filter-buttons').innerHTML = '<div class="muted">Vérifiez que la base contient des items avec "songe" dans leur nom.</div>';
      return;
    }

    // initial item = premier songe
    const first = songeKeys[0];
    currentItem = first;

    // init chart
    const ctx = document.getElementById('chart').getContext('2d');
    chart = new Chart(ctx, {
      type: 'line',
      data: getData(currentItem),
      options: {
        responsive: true,
        scales: {
          x: { ticks: { color: '#e5e5e5' }, grid: { color: 'transparent' } },
          y: { ticks: { color: '#e5e5e5' }, grid: { color: 'rgba(255,255,255,0.03)' } }
        },
        plugins: { legend: { labels: { color: '#e5e5e5' } } }
      }
    });

    // build filter buttons (only songes)
    const filterDiv = document.getElementById('filter-buttons');
    filterDiv.innerHTML = '';
    songeKeys.forEach((key, i) => {
      const btn = document.createElement('button');
      btn.textContent = itemLabels[key] || key;
      btn.dataset.key = key;
      if (key === currentItem) btn.classList.add('active');
      btn.onclick = () => setItem(key);
      filterDiv.appendChild(btn);
    });

    // ajouter bouton "Tous"
    const allBtn = document.createElement('button');
    allBtn.textContent = 'Tous les objets';
    allBtn.dataset.key = 'all';
    allBtn.onclick = () => setItem('all');
    filterDiv.appendChild(allBtn);

  } catch (err) {
    console.error(err);
    document.getElementById('item-label').textContent = 'Erreur lors du chargement des données';
  }
}

window.onload = loadData;
</script>
  </div> <!-- /.container -->
</body>
</html>