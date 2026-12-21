document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('rp-map');
    const viewInput = document.getElementById('rp-view-input');
    const grid = document.getElementById('rp-grid');
    const mapPanel = document.getElementById('rp-map-panel');
    const mapError = document.getElementById('rp-map-error');
    const listings = JSON.parse(mapElement.dataset.listings);
    const locale = mapElement.dataset.locale;
    let map;
    let leafletPromise;

    function loadLeaflet() {
        if (window.L) return Promise.resolve(window.L);
        if (!leafletPromise) {
            leafletPromise = new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                script.onload = () => window.L ? resolve(window.L) : reject(new Error(
                    'Leaflet did not initialize'));
                script.onerror = () => reject(new Error('Leaflet failed to load'));
                document.head.appendChild(script);
            }).catch((error) => {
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

        const center = listings.length ?
            [
                listings.reduce((sum, listing) => sum + listing.latitude, 0) / listings.length,
                listings.reduce((sum, listing) => sum + listing.longitude, 0) / listings.length,
            ] :
            [-4.32, 15.31];

        map = L.map('rp-map').setView(center, 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19,
        }).addTo(map);

        const markers = [];
        listings.forEach((listing) => {
            const markerLabel = document.createElement('span');
            markerLabel.textContent =
                `${listing.currency === 'USD' ? '$' : listing.currency} ${Math.round(listing.price).toLocaleString(locale === 'en' ? 'en-US' : 'fr-FR')}`;
            const marker = L.marker([listing.latitude, listing.longitude], {
                icon: L.divIcon({
                    className: 'rp-map-marker',
                    html: markerLabel,
                    iconSize: [0, 0],
                }),
            }).addTo(map);

            const popup = document.createElement('div');
            popup.className = 'rp-map-popup';
            const title = document.createElement('strong');
            title.textContent = listing.title;
            popup.appendChild(title);
            if (listing.location) {
                const location = document.createElement('p');
                location.textContent = listing.location;
                popup.appendChild(location);
            }
            const details = document.createElement('a');
            details.href = listing.url;
            details.textContent = locale === 'en' ? 'View property' : 'Voir le bien';
            popup.appendChild(details);
            marker.bindPopup(popup);
            markers.push(marker);
        });

        if (markers.length > 1) {
            map.fitBounds(L.featureGroup(markers).getBounds().pad(0.15), {
                maxZoom: 14
            });
        } else if (markers.length === 1) {
            map.setView(markers[0].getLatLng(), 14);
        }
    }

    async function setView(view) {
        const isMap = view === 'map';
        viewInput.value = view;
        grid.hidden = isMap;
        mapPanel.hidden = !isMap;
        document.querySelectorAll('[data-rp-view]').forEach((button) => {
            const selected = button.dataset.rpView === view;
            button.classList.toggle('is-on', selected);
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });
        if (!isMap) return;

        mapError.hidden = true;
        try {
            const L = await loadLeaflet();
            initializeMap(L);
            requestAnimationFrame(() => map.invalidateSize());
        } catch (error) {
            console.error('Unable to load the properties map.', error);
            mapError.hidden = false;
        }
    }

    document.querySelectorAll('.rp-view-button').forEach((button) => {
        button.addEventListener('click', () => {
            alert('test');
            setView(button.dataset.rpView)
        });
    });

    if (viewInput.value === 'map') setView('map');
});
