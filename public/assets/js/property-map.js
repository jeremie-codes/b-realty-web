const debugState = (window.rpPropertyMapDebugState = {
    scriptStarted: true,
    scriptReady: false,
    phase: "starting",
    listingsParsed: false,
    listingCount: 0,
    buttonCount: 0,
    leafletLoaded: false,
    mapInitialized: false,
    tileLoads: 0,
    tileErrors: 0,
    lastError: null,
});
debugState.phase = "reading-dom";
const mapElement = document.getElementById("rp-map");
const viewInput = document.getElementById("rp-view-input");
const grid = document.getElementById("rp-grid");
const mapPanel = document.getElementById("rp-map-panel");
const mapError = document.getElementById("rp-map-error");
debugState.phase = "parsing-listings";
const listings = JSON.parse(mapElement.dataset.listings);
const locale = mapElement.dataset.locale;
debugState.listingsParsed = true;
debugState.listingCount = listings.length;
debugState.phase = "binding-buttons";
let map;
let leafletPromise;

function loadLeaflet() {
    if (window.L) {
        debugState.leafletLoaded = true;
        return Promise.resolve(window.L);
    }
    if (!leafletPromise) {
        leafletPromise = new Promise((resolve, reject) => {
            const script = document.createElement("script");
            script.src = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.js";
            script.onload = () => {
                if (window.L) {
                    debugState.leafletLoaded = true;
                    resolve(window.L);
                } else {
                    reject(new Error("Leaflet did not initialize"));
                }
            };
            script.onerror = () => reject(new Error("Leaflet failed to load"));
            document.head.appendChild(script);
        }).catch((error) => {
            debugState.lastError = error.message;
            leafletPromise = null;
            throw error;
        });
    }
    return leafletPromise;
}

function initializeMap(L) {
    if (map) {
        map.invalidateSize();
        return;
    }

    const center = listings.length
        ? [
              listings.reduce((sum, listing) => sum + listing.latitude, 0) /
                  listings.length,
              listings.reduce((sum, listing) => sum + listing.longitude, 0) /
                  listings.length,
          ]
        : [-4.32, 15.31];

    map = L.map("rp-map").setView(center, 11);
    const tileLayer = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    });
    tileLayer.on("tileload", () => debugState.tileLoads++);
    tileLayer.on("tileerror", () => debugState.tileErrors++);
    tileLayer.addTo(map);
    debugState.mapInitialized = true;

    const markers = [];
    listings.forEach((listing) => {
        const markerLabel = document.createElement("span");
        markerLabel.textContent = `${listing.currency === "USD" ? "$" : listing.currency} ${Math.round(listing.price).toLocaleString(locale === "en" ? "en-US" : "fr-FR")}`;
        const marker = L.marker([listing.latitude, listing.longitude], {
            icon: L.divIcon({
                className: "rp-map-marker",
                html: markerLabel,
                iconSize: [0, 0],
            }),
        }).addTo(map);

        const popup = document.createElement("div");
        popup.className = "rp-map-popup";
        const title = document.createElement("strong");
        title.textContent = listing.title;
        popup.appendChild(title);
        if (listing.location) {
            const location = document.createElement("p");
            location.textContent = listing.location;
            popup.appendChild(location);
        }
        const details = document.createElement("a");
        details.href = listing.url;
        details.textContent =
            locale === "en" ? "View property" : "Voir le bien";
        popup.appendChild(details);
        marker.bindPopup(popup);
        markers.push(marker);
    });

    if (markers.length > 1) {
        map.fitBounds(L.featureGroup(markers).getBounds().pad(0.15), {
            maxZoom: 14,
        });
    } else if (markers.length === 1) {
        map.setView(markers[0].getLatLng(), 14);
    }
}

async function setView(view) {
    console.log(`Switching to ${view} view`);
    const isMap = view === "map";
    viewInput.value = view;
    grid.hidden = isMap;
    mapPanel.hidden = !isMap;
    document.querySelectorAll("[data-rp-view]").forEach((button) => {
        const selected = button.dataset.rpView === view;
        button.classList.toggle("is-on", selected);
        button.setAttribute("aria-pressed", selected ? "true" : "false");
    });
    if (!isMap) return;

    debugState.lastError = null;
    mapError.hidden = true;
    try {
        const L = await loadLeaflet();
        initializeMap(L);
        requestAnimationFrame(() => map.invalidateSize());
    } catch (error) {
        debugState.lastError = error.message;
        console.error("Unable to load the properties map.", error);
        mapError.hidden = false;
    }
}

Window.setView = setView; // Expose setView for debugging purposes

document.querySelectorAll(".rp-view-button").forEach((button) => {
    debugState.buttonCount++;
    button.dataset.rpViewReady = "true";
    button.addEventListener("click", () => {
        setView(button.dataset.rpView);
    });
});

debugState.phase = "ready";
debugState.scriptReady = true;
if (viewInput.value === "map") setView("map");


console.log("Property map debug state:", debugState);
console.log(document.querySelectorAll(".rp-view-button"));

