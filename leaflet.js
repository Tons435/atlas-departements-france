// initialisation de la carte et niveau de zoom
let map = L.map('map').setView([46.5, 2.5], 6);

// couche de fond OpenStreetMap
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 18,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

// style des polygones départements
let geojson_style = {
    fillColor: '#185FA5',
    fillOpacity: 0.4,
    color: '#000',
    weight: 1,
    opacity: 1
};

// options de la couche GeoJSON
let geoJSON_options = {
    // style des polygones
    style: geojson_style,
    // action au clic sur un département
    onEachFeature: function(feature, layer) {
        if (feature.properties) {
            layer.bindPopup(
                '<b>' + feature.properties.nom + '</b><br>Code : ' + feature.properties.code
            );
        }
    }
};

// geojsonFeature est injecté par PHP dans index.php
let geoJSON_layer = L.geoJSON(geojsonFeature, geoJSON_options);

// ajouter la couche à la carte
geoJSON_layer.addTo(map);

// ajuster le zoom automatiquement sur les données
let bbox = geoJSON_layer.getBounds();
map.fitBounds(bbox);