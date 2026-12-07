/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/leaflet-map/view.js ***!
  \*********************************/
/**
 * Use this file for JavaScript code that you want to run in the front-end
 * on posts/pages that contain this block.
 *
 * When this file is defined as the value of the `viewScript` property
 * in `block.json` it will be enqueued on the front end of the site.
 *
 * Example:
 *
 * ```js
 * {
 *   "viewScript": "file:./view.js"
 * }
 * ```
 *
 * If you're not making any changes to this file because your project doesn't need any
 * JavaScript running in the front-end, then you should delete this file and remove
 * the `viewScript` property from `block.json`.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/#view-script
 */

function initializeLeafletMapElements(mapElement, dataElement) {
  if (!mapElement || !dataElement || mapElement.dataset.leafletInitialized === "true") {
    return;
  }
  let config;
  try {
    config = JSON.parse(dataElement.textContent || "{}");
  } catch {
    return;
  }
  if (typeof window.L === "undefined" || typeof window.L.markerClusterGroup !== "function") {
    return;
  }
  const initialZoom = Number(config.initialZoom) || 12;
  const fitBounds = Boolean(config.fitBounds);
  const map = window.L.map(mapElement).setView([-27.4698, 153.0251], initialZoom);

  // Disable scroll zoom by default
  map.scrollWheelZoom.disable();
  window.L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap"
  }).addTo(map);
  const markers = window.L.markerClusterGroup();
  let hasBounds = false;
  const combinedBounds = window.L.latLngBounds();
  const customMarkerIcon = window.L.icon({
    iconUrl: config.markerIconUrl,
    iconSize: [36, 45],
    iconAnchor: [18, 52],
    popupAnchor: [0, -48]
  });
  (config.locations || []).forEach(location => {
    const marker = window.L.marker([location.lat, location.lng], {
      icon: customMarkerIcon
    }).bindPopup(location.popupHtml || "");
    markers.addLayer(marker);
    combinedBounds.extend(marker.getLatLng());
    hasBounds = true;
  });
  (config.regions || []).forEach(region => {
    const polygon = window.L.polygon(region.points || [], {
      color: region.color,
      fillColor: region.color,
      fillOpacity: 0.5
    }).addTo(map);
    if (region.popupHtml) {
      polygon.bindPopup(region.popupHtml);
    }
    combinedBounds.extend(polygon.getBounds());
    hasBounds = true;
  });
  map.addLayer(markers);
  if (hasBounds && fitBounds) {
    map.fitBounds(combinedBounds, {
      maxZoom: initialZoom
    });
  }
  mapElement.dataset.leafletInitialized = "true";
}
function initializeAllLeafletMaps() {
  document.querySelectorAll(".custom-leaflet-map-data").forEach(dataElement => {
    const mapElement = dataElement.previousElementSibling;
    if (!mapElement || !mapElement.classList.contains("custom-leaflet-map")) {
      return;
    }
    initializeLeafletMapElements(mapElement, dataElement);
  });
}
function waitForLeaflet(attempts = 0) {
  if (typeof window.L !== "undefined" && typeof window.L.markerClusterGroup === "function") {
    initializeAllLeafletMaps();
    return;
  }
  if (attempts >= 50) {
    return;
  }
  window.setTimeout(() => {
    waitForLeaflet(attempts + 1);
  }, 100);
}
document.addEventListener("DOMContentLoaded", () => {
  waitForLeaflet();
});
/******/ })()
;
//# sourceMappingURL=view.js.map