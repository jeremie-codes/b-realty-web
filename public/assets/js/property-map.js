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

window.setView = setView;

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

const filterForm = document.getElementById("rp-filters");
const nearButton = document.getElementById("rp-near-me");
const locationStatus = document.getElementById("rp-location-status");
const nearbyLatitude = document.getElementById("rp-nearby-lat");
const nearbyLongitude = document.getElementById("rp-nearby-lng");
const nearbyRadius = document.getElementById("rp-nearby-radius-input");
const nearbyRadiusSelect = document.getElementById("rp-nearby-radius");
const nearbyCurrent = document.getElementById("rp-nearby-current");
const clearNearbyButton = document.getElementById("rp-nearby-clear");

if (filterForm && nearButton && locationStatus) {
    nearButton.addEventListener("click", () => {
        if (!navigator.geolocation) {
            locationStatus.textContent = nearButton.dataset.unavailable;
            return;
        }

        nearButton.disabled = true;
        locationStatus.textContent = nearButton.dataset.loading;
        navigator.geolocation.getCurrentPosition(
            (position) => {
                nearbyLatitude.value = position.coords.latitude.toFixed(7);
                nearbyLongitude.value = position.coords.longitude.toFixed(7);
                nearbyRadius.value = nearbyRadiusSelect
                    ? nearbyRadiusSelect.value
                    : "50";
                nearbyLatitude.disabled = false;
                nearbyLongitude.disabled = false;
                nearbyRadius.disabled = false;
                nearbyCurrent.hidden = false;
                const sortSelect = filterForm.elements.namedItem("sort");
                if (sortSelect) sortSelect.value = "distance";
                filterForm.requestSubmit();
            },
            (error) => {
                nearButton.disabled = false;
                locationStatus.textContent =
                    error.code === error.PERMISSION_DENIED
                        ? nearButton.dataset.denied
                        : nearButton.dataset.error;
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 },
        );
    });
}

if (filterForm && nearbyRadiusSelect && nearbyRadius && locationStatus) {
    nearbyRadiusSelect.addEventListener("change", () => {
        nearbyRadius.value = nearbyRadiusSelect.value;
        const sortSelect = filterForm.elements.namedItem("sort");
        if (sortSelect) sortSelect.value = "distance";
        filterForm.requestSubmit();
    });
}

if (filterForm && clearNearbyButton) {
    clearNearbyButton.addEventListener("click", () => {
        nearbyLatitude.value = "";
        nearbyLongitude.value = "";
        nearbyRadius.value = "";
        nearbyLatitude.disabled = true;
        nearbyLongitude.disabled = true;
        nearbyRadius.disabled = true;
        if (nearbyCurrent) nearbyCurrent.hidden = true;
        const sortSelect = filterForm.elements.namedItem("sort");
        if (sortSelect && sortSelect.value === "distance") {
            sortSelect.value = "newest";
        }
        filterForm.requestSubmit();
    });
}

const minimumPrice = document.getElementById("rp-min-price");
const maximumPrice = document.getElementById("rp-max-price");
const priceOutput = document.getElementById("rp-price-output");

if (minimumPrice && maximumPrice && priceOutput) {
    const formatPrice = (value) =>
        Number(value).toLocaleString(locale === "en" ? "en-US" : "fr-FR");
    const updatePriceRange = (changedInput) => {
        if (Number(minimumPrice.value) > Number(maximumPrice.value)) {
            if (changedInput === minimumPrice) {
                minimumPrice.value = maximumPrice.value;
            } else {
                maximumPrice.value = minimumPrice.value;
            }
        }
        const rangeMaximum = Number(maximumPrice.max) || 1;
        const sliderTrack = minimumPrice.parentElement;
        sliderTrack.style.setProperty(
            "--range-start",
            `${(Number(minimumPrice.value) / rangeMaximum) * 100}%`,
        );
        sliderTrack.style.setProperty(
            "--range-end",
            `${(Number(maximumPrice.value) / rangeMaximum) * 100}%`,
        );
        priceOutput.textContent = `$${formatPrice(minimumPrice.value)} – $${formatPrice(maximumPrice.value)}`;
    };

    minimumPrice.addEventListener("input", () =>
        updatePriceRange(minimumPrice),
    );
    maximumPrice.addEventListener("input", () =>
        updatePriceRange(maximumPrice),
    );
    updatePriceRange(maximumPrice);
}

const saveSearchButton = document.getElementById("rp-save-search");
const saveStatus = document.getElementById("rp-save-status");
const savedSearchLink = document.getElementById("rp-saved-search-link");
if (filterForm && saveSearchButton && saveStatus && savedSearchLink) {
    const showSavedSearch = (url) => {
        const parsedUrl = new URL(url, window.location.origin);
        if (
            parsedUrl.origin !== window.location.origin ||
            !/^\/(?:en|fr)\/properties$/.test(parsedUrl.pathname)
        ) {
            return;
        }
        savedSearchLink.href = `${parsedUrl.pathname}${parsedUrl.search}`;
        savedSearchLink.textContent = saveSearchButton.dataset.openSaved;
        savedSearchLink.hidden = false;
    };

    try {
        const savedUrl = window.localStorage.getItem(
            "b-realty-saved-property-search",
        );
        if (savedUrl) showSavedSearch(savedUrl);
    } catch (error) {
        console.error("Unable to read the saved property search.", error);
    }

    saveSearchButton.addEventListener("click", () => {
        try {
            const parameters = new URLSearchParams(new FormData(filterForm));
            parameters.delete("view");
            parameters.delete("nearby_lat");
            parameters.delete("nearby_lng");
            parameters.delete("nearby_radius");
            if (parameters.get("sort") === "distance") {
                parameters.set("sort", "newest");
            }
            const savedUrl = `${window.location.pathname}?${parameters.toString()}`;
            window.localStorage.setItem("b-realty-saved-property-search", savedUrl);
            saveStatus.textContent = saveSearchButton.dataset.saved;
            showSavedSearch(savedUrl);
        } catch (error) {
            console.error("Unable to save the property search.", error);
            saveStatus.textContent = saveSearchButton.dataset.saveError;
        }
    });
}

console.log("Property map debug state:", debugState);
console.log(document.querySelectorAll(".rp-view-button"));

