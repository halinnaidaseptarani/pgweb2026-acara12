<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'temanggung_db';

$dbRows = [];
$conn   = @new mysqli($host, $user, $pass, $db);
if ($conn && !$conn->connect_error) {
    $res = $conn->query("SELECT id, nama_desa, nama_mata, kecamatan, point_x, point_y FROM mata_air ORDER BY id ASC");
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $dbRows[] = $r;
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Peta Sebaran Mata Air - Kabupaten Temanggung</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 16px;
        }

        .page-wrap {
            width: 100%;
            max-width: 100%;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
            padding: 18px 20px;
            margin-bottom: 18px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .card-sub {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 2px;
        }

        #map {
            width: 100%;
            height: 72vh;
            min-height: 460px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            z-index: 1;
        }

        .legend-box {
            background: rgba(255, 255, 255, 0.96);
            padding: 10px 13px;
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.16);
            border: 1px solid #e2e8f0;
            font-size: 12px;
            line-height: 1.4;
            color: #1e293b;
            min-width: 185px;
        }

        .legend-title {
            font-size: 12.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 7px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e2e8f0;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 5px 0;
        }

        .legend-pin {
            width: 14px;
            height: 14px;
            border-radius: 50% 50% 50% 0;
            background: #e11d48;
            border: 2px solid #ffffff;
            box-shadow: 0 0 0 1px #e11d48;
            transform: rotate(-45deg);
            flex-shrink: 0;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #dc2626;
            border: 2px solid #ffffff;
            box-shadow: 0 0 0 1px #991b1b;
            flex-shrink: 0;
        }

        .legend-poly {
            width: 16px;
            height: 12px;
            border-radius: 2px;
            background: rgba(245, 158, 11, 0.25);
            border: 1.8px solid #d97706;
            flex-shrink: 0;
        }

        .legend-line {
            width: 18px;
            height: 3px;
            border-radius: 2px;
            background: #2563eb;
            flex-shrink: 0;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            font-weight: 600;
            border-radius: 7px;
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
            padding: 9px 15px;
            font-size: 13px;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        thead th {
            text-align: left;
            font-size: 11.5px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        tbody td {
            padding: 13px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }

        tbody tr {
            cursor: pointer;
            transition: background 0.12s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .aksi-group {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            background: #dcfce7;
            color: #15803d;
            padding: 5px 12px;
            font-size: 12px;
        }

        .btn-edit:hover {
            background: #bbf7d0;
        }

        .btn-hapus {
            background: #fee2e2;
            color: #b91c1c;
            padding: 5px 12px;
            font-size: 12px;
        }

        .btn-hapus:hover {
            background: #fecaca;
        }

        .pin-marker {
            background: transparent;
            border: none;
        }

        .pin-marker svg {
            width: 44px;
            height: 54px;
            filter: drop-shadow(0 5px 8px rgba(15, 23, 42, 0.35));
            transition: transform 0.16s ease;
        }

        .pin-marker:hover svg {
            transform: translateY(-3px) scale(1.12);
        }

        .mata-air-tooltip {
            background: #0f172a;
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 7px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.28);
        }

        .mata-air-tooltip::before {
            border-top-color: #0f172a;
        }

        .popup-card {
            font-size: 12.5px;
            line-height: 1.5;
            color: #1e293b;
        }

        .popup-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
        }

        .popup-row {
            margin: 2px 0;
        }

        .popup-key {
            color: #64748b;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="page-wrap">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Sebaran Titik Mata Air Kabupaten Temanggung</div>
                    <div class="card-sub" id="mapSub">Layer GeoServer: <b>pgweb:view_mata_air</b></div>
                </div>
            </div>
            <div id="map"></div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Tabel Data Titik Mata Air Kabupaten Temanggung</div>
                <a href="input/index.html" class="btn btn-primary">+ Input Titik Baru</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Desa</th>
                            <th>Nama Mata Air</th>
                            <th>Kecamatan</th>
                            <th>Longitude (X)</th>
                            <th>Latitude (Y)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr>
                            <td colspan="6" style="text-align:center; color:#64748b;">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const fallbackDbRows = <?= json_encode($dbRows, JSON_UNESCAPED_UNICODE) ?>;

        const map = L.map('map').setView([-7.298, 110.102], 12);

        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const esriSatelit = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
            {
                maxZoom: 19,
                attribution: 'Tiles &copy; Esri'
            }
        );

        const layerName = 'pgweb:view_mata_air';
        const wmsUrl    = 'http://localhost:8080/geoserver/pgweb/wms';
        const wfsDirect = 'http://localhost:8080/geoserver/pgweb/ows?service=WFS&version=1.0.0&request=GetFeature&typeName=pgweb:view_mata_air&outputFormat=application/json';

        const desaLayer = L.tileLayer.wms(wmsUrl, {
            layers: 'pgweb:ADMINISTRASIDESA_AR_25K',
            format: 'image/png',
            transparent: true,
            version: '1.1.0',
            srs: 'EPSG:4326'
        }).addTo(map);

        const jalanLayer = L.tileLayer.wms(wmsUrl, {
            layers: 'pgweb:JALAN_LN',
            format: 'image/png',
            transparent: true,
            version: '1.1.0',
            srs: 'EPSG:4326'
        }).addTo(map);

        const wmsLayer = L.tileLayer.wms(wmsUrl, {
            layers: layerName,
            format: 'image/png',
            transparent: true,
            version: '1.1.0',
            srs: 'EPSG:4326'
        }).addTo(map);

        desaLayer.setZIndex(210);
        jalanLayer.setZIndex(220);
        wmsLayer.setZIndex(230);

        const pinIcon = L.divIcon({
            className: 'pin-marker',
            html: `
                <svg viewBox="0 0 36 46" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 1C9.163 1 2 8.163 2 17c0 11.75 16 28 16 28s16-16.25 16-28C34 8.163 26.837 1 18 1z"
                          fill="#e11d48" stroke="#ffffff" stroke-width="2.5"/>
                    <circle cx="18" cy="17" r="6.5" fill="#ffffff"/>
                </svg>
            `,
            iconSize: [44, 54],
            iconAnchor: [22, 54],
            popupAnchor: [0, -50],
            tooltipAnchor: [0, -48]
        });

        const markerGroup = L.layerGroup().addTo(map);
        const tableBodyEl = document.getElementById('tableBody');
        const mapSubEl    = document.getElementById('mapSub');

        function formatLabel(key) {
            return key
                .replace(/_/g, ' ')
                .replace(/\b\w/g, (ch) => ch.toUpperCase());
        }

        function escapeHtml(val) {
            return String(val ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderItems(items, sumberLabel) {
            markerGroup.clearLayers();
            tableBodyEl.innerHTML = '';
            const bounds = [];

            items.forEach((item) => {
                const lng = Number(item.point_x);
                const lat = Number(item.point_y);
                if (Number.isNaN(lat) || Number.isNaN(lng)) return;

                const id        = item.id ?? '';
                const namaMata  = item.nama_mata ?? 'Mata Air';
                const namaDesa  = item.nama_desa ?? '-';
                const kecamatan = item.kecamatan ?? '-';
                const props     = item.props || {
                    id: id,
                    nama_desa: namaDesa,
                    nama_mata: namaMata,
                    kecamatan: kecamatan,
                    point_x: lng,
                    point_y: lat
                };

                const rowsHtml = Object.entries(props)
                    .filter(([key]) => key !== 'geom')
                    .map(
                        ([key, val]) =>
                            `<div class="popup-row"><span class="popup-key">${escapeHtml(formatLabel(key))}:</span> ${escapeHtml(val ?? '-')}</div>`
                    )
                    .join('');

                const popupHtml = `
                    <div class="popup-card">
                        <div class="popup-title">${escapeHtml(namaMata)}</div>
                        ${rowsHtml}
                    </div>
                `;

                const marker = L.marker([lat, lng], { icon: pinIcon })
                    .bindTooltip(`${namaMata} (${kecamatan})`, {
                        direction: 'top',
                        offset: [0, -4],
                        className: 'mata-air-tooltip'
                    })
                    .bindPopup(popupHtml, { maxWidth: 300 })
                    .addTo(markerGroup);

                const editHref   = id !== '' ? `edit/index.php?id=${encodeURIComponent(id)}` : 'edit/index.php';
                const deleteHref = id !== '' ? `delete.php?id=${encodeURIComponent(id)}` : 'delete.php';

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><b>${escapeHtml(namaDesa)}</b></td>
                    <td>${escapeHtml(namaMata)}</td>
                    <td>${escapeHtml(kecamatan)}</td>
                    <td>${escapeHtml(lng)}</td>
                    <td>${escapeHtml(lat)}</td>
                    <td onclick="event.stopPropagation();">
                        <div class="aksi-group">
                            <a href="${editHref}" class="btn btn-edit">Edit</a>
                            <a href="${deleteHref}" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus data ${escapeHtml(namaMata)}?');">Hapus</a>
                        </div>
                    </td>
                `;

                tr.addEventListener('click', () => {
                    map.setView([lat, lng], 15);
                    marker.openPopup();
                    document.getElementById('map').scrollIntoView({ behavior: 'smooth', block: 'center' });
                });

                tableBodyEl.appendChild(tr);
                bounds.push([lat, lng]);
            });

            mapSubEl.innerHTML = `Layer GeoServer: <b>${layerName}</b>, <b>ADMINISTRASIDESA_AR_25K</b>, <b>JALAN_LN</b> &bull; ${items.length} Titik (${sumberLabel})`;

            if (items.length === 0) {
                tableBodyEl.innerHTML = '<tr><td colspan="6" style="text-align:center; color:#64748b;">Tidak ada data.</td></tr>';
            }

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [45, 45] });
            }
        }

        function fetchGeoJson(url) {
            return fetch(url).then((res) => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            });
        }

        fetchGeoJson('wfs.php')
            .catch(() => fetchGeoJson(wfsDirect))
            .then((geojson) => {
                const features = geojson.features || [];
                const items = features.map((feat) => {
                    const coords = (feat.geometry && feat.geometry.coordinates) || [];
                    const props  = feat.properties || {};
                    return {
                        id: props.id ?? '',
                        nama_desa: props.nama_desa ?? '-',
                        nama_mata: props.nama_mata ?? 'Mata Air',
                        kecamatan: props.kecamatan ?? '-',
                        point_x: props.point_x ?? coords[0],
                        point_y: props.point_y ?? coords[1],
                        props: props
                    };
                });
                renderItems(items, 'GeoServer WFS');
            })
            .catch(() => {
                if (Array.isArray(fallbackDbRows) && fallbackDbRows.length > 0) {
                    renderItems(fallbackDbRows, 'Database temanggung_db');
                } else {
                    tableBodyEl.innerHTML = '<tr><td colspan="6" style="text-align:center; color:#b91c1c;">Gagal memuat data.</td></tr>';
                }
            });

        L.control.layers(
            {
                'OpenStreetMap': osm,
                'Esri World Imagery': esriSatelit
            },
            {
                'Marker Mata Air': markerGroup,
                'WMS Mata Air': wmsLayer,
                'Batas Desa (ADMINISTRASIDESA_AR_25K)': desaLayer,
                'Jalan (JALAN_LN)': jalanLayer
            }
        ).addTo(map);

        const legend = L.control({ position: 'bottomleft' });
        legend.onAdd = function () {
            const div = L.DomUtil.create('div', 'legend-box');
            div.innerHTML = `
                <div class="legend-title">Legenda</div>
                <div class="legend-item"><span class="legend-pin"></span><span>Marker Mata Air</span></div>
                <div class="legend-item"><span class="legend-dot"></span><span>WMS Mata Air</span></div>
                <div class="legend-item"><span class="legend-poly"></span><span>Batas Desa</span></div>
                <div class="legend-item"><span class="legend-line"></span><span>Jaringan Jalan</span></div>
            `;
            L.DomEvent.disableClickPropagation(div);
            return div;
        };
        legend.addTo(map);
    </script>
</body>

</html>