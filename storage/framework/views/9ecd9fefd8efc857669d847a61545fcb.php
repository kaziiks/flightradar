<!DOCTYPE html>
<html lang="lv">
<head>
<meta charset="UTF-8">
<title>Mini Flight Radar</title>
<link href="https://unpkg.com/maplibre-gl@3.6.2/dist/maplibre-gl.css" rel="stylesheet"/>
<link href="/popup.css" rel="stylesheet"/>
<style>
  body { margin:0; background:#000; }
  #map { width:100%; height:100vh; }
</style>
</head>
<body>

<div id="map"></div>
<div id="aircraft-panel">
  <div class="panel-header">
  Aircraft info
    <span id="close-panel">✕</span>
  </div>
  <div id="panel-content">
    <p>Select an aircraft</p>
  </div>
</div>

<script src="https://unpkg.com/maplibre-gl@3.6.2/dist/maplibre-gl.js"></script>
<script>

const map = new maplibregl.Map({
  container: 'map',
  style: 'https://basemaps.cartocdn.com/gl/dark-matter-gl-style/style.json',
  center: [20, 56],
  zoom: 4,
  attributionControl: false
});
const AIRLINE_COLORS = {
  RYR: '#0052cc', // Ryanair
  AAL: '#d71e28', // American Airlines
  BAW: '#075aaa', // British Airways
  DLH: '#0a1d5e', // Lufthansa
  AFR: '#002157', // Air France
  KLM: '#00a1de', // KLM
  UAE: '#c8102e', // Emirates
  FIN: '#002f6c', // Finnair
  SAS: '#003a8f', // Scandinavian Airlines
  WZZ: '#c6007e', // Wizz Air
  EZY: '#ff6600', // easyJet UK
  THY: '#e30a17', // Turkish Airlines
  LOT: '#113c7d', // LOT Polish Airlines
  IBE: '#a0003a', // Iberia
  QTR: '#5c0d34', // Qatar Airways
  BTI: '#29b42b', // Boutique Air
  SWR: '#ed1c24', // Swiss International
  TVF: '#ffcc00', // Transavia France
  JST: '#ff6600', // Jetstar
  EXS: '#1a1a1a', // Jet2
  ADO: '#0066cc', // Air Do
  AXB: '#ff0000', // AirAsia India
  AIQ: '#ff9933', // Thai AirAsia
  AIC: '#ff9933', // Air India
  EJU: '#ff6600', // easyJet Europe
  IGO: '#003399', // IndiGo
  GOA: '#ff3300', // Go First
  TAP: '#008000', // TAP Air Portugal
  SAA: '#006699', // South African Airways
  ASA: '#003366', // Alaska Airlines
  DAL: '#0073cf', // Delta Air Lines
  UAL: '#1a1a1a', // United Airlines
  UPS: '#8b4513', // UPS Airlines
  EWG: '#ff6600', // Eurowings
  PGT: '#ff3300', // Pegasus Airlines
  AZU: '#0033cc', // Azul Brazilian Airlines
  CFG: '#6699cc', // Condor
  TAM: '#cc0000', // LATAM Brasil
  ANA: '#003399', // All Nippon Airways
  AUA: '#0055a4', // Austrian Airlines
  VOE: '#ff6600', // Volotea
  AEE: '#0072bc', // Aegean Airlines
  LNI: '#ff6600', // Lion Air
  AWQ: '#ff0000', // Indonesia AirAsia
  LPE: '#cc0000', // LATAM Chile
  DAH: '#003366', // Air Algérie
  LAO: '#ffcc00', // Lao Airlines
  NBT: '#ff3300',  // Norwegian Air Shuttle
};
map.on('load', async () => {
  map.setPaintProperty('water', 'fill-color', '#1e5f6f');
  map.setPaintProperty('background', 'background-color', '#0b2d2f');
    if (map.getLayer('landuse')) {
      map.setPaintProperty('landuse', 'fill-color', '#0f3a3c');
    }
    if (map.getLayer('park')) {
      map.setPaintProperty('park', 'fill-color', '#124445');
    }

  map.loadImage('/icons/plane.png', (error, image) => {
    map.addImage('plane', image, { sdf: true });
  });

  map.addSource('planes', {
    type: 'geojson',
    data: {
      type: 'FeatureCollection',
      features: []
    }
  });

  map.addLayer({
    id: 'planes',
    type: 'symbol',
    source: 'planes',
    layout: {
      'icon-image': 'plane',
      'icon-size': 0.2,
      'icon-rotate': ['get', 'heading'],
      'icon-rotation-alignment': 'map',
      'icon-allow-overlap': true,
    },
    paint: {
  'icon-color': [
    'match',
    ['get', 'airline'],
    'RYR', '#1abc9c',
    'AAL', '#e74c3c',
    'BAW', '#3498db',
    'DLH', '#9b59b6',
    'AFR', '#f1c40f',
    'KLM', '#2ecc71',
    'UAE', '#e67e22',
    'FIN', '#16a085',
    'SAS', '#2980b9',
    'WZZ', '#c0392b',
    'EZY', '#d35400',
    'THY', '#8e44ad',
    'LOT', '#27ae60',
    'IBE', '#f39c12',
    'QTR', '#c0392b',
    'BTI', '#1abc9c',
    'SWR', '#e74c3c',
    'TVF', '#f39c12',
    'JST', '#3498db',
    'EXS', '#9b59b6',
    'ADO', '#16a085',
    'AXB', '#e67e22',
    'AIQ', '#f1c40f',
    'AIC', '#2ecc71',
    'EJU', '#d35400',
    'IGO', '#27ae60',
    'GOA', '#8e44ad',
    'TAP', '#f39c12',
    'SAA', '#3498db',
    'ASA', '#1abc9c',
    'DAL', '#e74c3c',
    'UAL', '#9b59b6',
    'UPS', '#f1c40f',
    'EWG', '#e67e22',
    'PGT', '#2ecc71',
    'AZU', '#16a085',
    'CFG', '#8e44ad',
    'TAM', '#c0392b',
    'ANA', '#3498db',
    'AUA', '#27ae60',
    'VOE', '#f39c12',
    'AEE', '#e74c3c',
    'LNI', '#d35400',
    'AWQ', '#16a085',
    'LPE', '#9b59b6',
    'DAH', '#2ecc71',
    'LAO', '#f1c40f',
    'NBT', '#e67e22',
    '#f6ff00'
  ]
}


  });

map.on('click', 'planes', (e) => {
  const p = e.features[0].properties;

  const panel = document.getElementById('aircraft-panel');
  const content = document.getElementById('panel-content');

content.innerHTML = `
  <h3>
    ${p.callsign || 'Unknown'}
  </h3>

  <div class="info-row">
    <span class="info-label">ICAO24</span>
    <span class="info-value">${p.icao24 || '—'}</span>
  </div>

  <div class="info-row">
    <span class="info-label">Country</span>
    <span class="info-value">${p.country || '—'}</span>
  </div>

  <hr>

  <div class="info-row">
    <span class="info-label">Altitude</span>
    <span class="info-value">
      ${p.altitudeBaro ?? p.altitudeGeo ?? 0} m
    </span>
  </div>

  <div class="info-row">
    <span class="info-label">Speed</span>
    <span class="info-value">${p.speed} km/h</span>
  </div>

  <div class="info-row">
    <span class="info-label">Heading</span>
    <span class="info-value">${Math.round(p.heading)}°</span>
  </div>

  <div class="info-row">
    <span class="info-label">Vertical speed</span>
    <span class="info-value">
      ${
        p.verticalRate === 0
          ? '— level —'
          : p.verticalRate > 0
            ? `⬆ ${Math.abs(p.verticalRate)} m/s`
            : `⬇ ${Math.abs(p.verticalRate)} m/s`
      }
    </span>
  </div>

  <div class="info-row">
    <span class="info-label">Status</span>
    <span class="info-value">
      ${p.onGround ? 'On ground' : 'Airborne'}
    </span>
  </div>
`;

  panel.classList.add('open');
});

  map.on('mouseenter', 'planes', () => {
    map.getCanvas().style.cursor = 'pointer';
  });

  map.on('mouseleave', 'planes', () => {
    map.getCanvas().style.cursor = '';
  });

  loadFlights();
  setInterval(loadFlights, 5000);
});

async function loadFlights(){
  try {
    const res = await fetch('/flights-live');
    const data = await res.json();

    if (!data.states) return;

    const features = data.states
  .filter(s => s[5] && s[6])
  .map(s => ({
    type: 'Feature',
    geometry: {
      type: 'Point',
      coordinates: [s[5], s[6]]
    },
    properties: {
      icao24: s[0],
      callsign: s[1]?.trim() || 'N/A',
      airline: s[1]?.trim()?.substring(0, 3) || '',
      country: s[2] || 'Unknown',

      longitude: s[5],
      latitude: s[6],

      heading: s[10] || 0,
      speed: s[9] ? Math.round(s[9] * 3.6) : 0, // km/h
      verticalRate: s[11] ? Math.round(s[11]) : 0, // m/s

      altitudeBaro: s[7] ? Math.round(s[7]) : null,
      altitudeGeo: s[13] ? Math.round(s[13]) : null,

      onGround: s[8],
      lastContact: s[4]
    }
  }));

    map.getSource('planes').setData({
      type: 'FeatureCollection',
      features
    });

  } catch (e) {
    console.error('OpenSky error:', e);
  }
}

  document.getElementById('close-panel').onclick = () => {
  document.getElementById('aircraft-panel').classList.remove('open');
};
</script>

</body>
</html>
<?php /**PATH C:\Users\Kaza\Desktop\projects\Flight_radar\resources\views/flights.blade.php ENDPATH**/ ?>