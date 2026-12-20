const DEFAULT_CENTER = { lat: 44.0, lng: -78.5 };
const DEFAULT_ZOOM = 7;

const createMarkerIcon = (type) => {
    const fillColor = type === 'RoofTop' ? '#0ea5e9' : '#f59e0b';

    return {
        path: window.google.maps.SymbolPath.CIRCLE,
        fillColor,
        fillOpacity: 1,
        strokeColor: '#161614',
        strokeWeight: 2,
        scale: 8,
    };
};

const buildInfoWindowContent = (location) => {
    const container = document.createElement('div');
    container.style.maxWidth = '260px';
    container.style.fontFamily = 'inherit';
    container.style.color = '#161614';
    container.style.padding = '2px 4px';

    const title = document.createElement('h3');
    title.textContent = location.name || 'Unnamed Site';
    title.style.fontSize = '14px';
    title.style.fontWeight = '600';
    title.style.margin = '0 0 4px 0';
    container.appendChild(title);

    if (location.type) {
        const badge = document.createElement('div');
        badge.textContent = location.type;
        badge.style.display = 'inline-block';
        badge.style.fontSize = '11px';
        badge.style.fontWeight = '500';
        badge.style.padding = '1px 8px';
        badge.style.borderRadius = '9999px';
        badge.style.marginBottom = '8px';
        badge.style.backgroundColor = location.type === 'RoofTop' ? '#e0f2fe' : '#fef3c7';
        badge.style.color = location.type === 'RoofTop' ? '#0369a1' : '#92400e';
        container.appendChild(badge);
    }

    const addressLines = [location.address1, location.address2].filter((line) => line && line.trim() !== '');

    if (addressLines.length > 0) {
        const addressBlock = document.createElement('div');
        addressBlock.style.fontSize = '13px';
        addressBlock.style.lineHeight = '1.45';
        addressBlock.style.color = '#44403c';
        addressBlock.style.marginBottom = '8px';

        addressLines.forEach((line) => {
            const p = document.createElement('div');
            p.textContent = line;
            addressBlock.appendChild(p);
        });

        container.appendChild(addressBlock);
    }

    const mapsLink = document.createElement('a');
    mapsLink.href = `https://www.google.com/maps/search/?api=1&hl=en&query=${encodeURIComponent(`${location.lat},${location.lng}`)}`;
    mapsLink.target = '_blank';
    mapsLink.rel = 'noopener noreferrer';
    mapsLink.textContent = 'Open in Google Maps';
    mapsLink.style.fontSize = '12px';
    mapsLink.style.fontWeight = '500';
    mapsLink.style.color = '#d97706';
    mapsLink.style.textDecoration = 'underline';
    container.appendChild(mapsLink);

    return container;
};

export function initProjectMapPage() {
    const mapElement = document.querySelector('[data-project-map]');
    const dataElement = document.getElementById('project-map-locations');

    if (! mapElement || ! dataElement) {
        return;
    }

    let locations = [];

    try {
        locations = JSON.parse(dataElement.textContent || '[]');
    } catch {
        locations = [];
    }

    const searchInput = document.querySelector('[data-site-search]');
    const filterButtons = Array.from(document.querySelectorAll('[data-type-filter]'));
    const resetBoundsButton = document.querySelector('[data-reset-bounds]');
    const siteItems = Array.from(document.querySelectorAll('[data-site-item]'));
    const emptySearchNotice = document.querySelector('[data-empty-search]');
    const visibleCountEl = document.querySelector('[data-visible-count]');
    const listCountEl = document.querySelector('[data-list-count]');
    const mapErrorEl = document.querySelector('[data-map-error]');

    let activeType = 'all';
    let searchQuery = '';
    let map = null;
    let infoWindow = null;
    const markersById = new Map();

    const activeFilterClasses = ['bg-[#161614]', 'text-white', 'border-[#161614]', 'dark:bg-amber-400', 'dark:text-stone-950', 'dark:border-amber-400'];
    const inactiveFilterClasses = ['bg-white', 'dark:bg-[#161615]', 'text-stone-700', 'dark:text-stone-200', 'border-stone-200', 'dark:border-white/10', 'hover:border-stone-300', 'dark:hover:border-white/25'];

    const updateFilterButtonStyles = () => {
        filterButtons.forEach((button) => {
            const isActive = button.dataset.typeFilter === activeType;
            button.setAttribute('aria-pressed', String(isActive));

            if (isActive) {
                button.classList.remove(...inactiveFilterClasses);
                button.classList.add(...activeFilterClasses);
            } else {
                button.classList.remove(...activeFilterClasses);
                button.classList.add(...inactiveFilterClasses);
            }
        });
    };

    const fitVisibleMarkers = () => {
        if (! map || ! window.google?.maps) {
            return;
        }

        const bounds = new window.google.maps.LatLngBounds();
        let count = 0;

        markersById.forEach(({ marker }) => {
            if (marker.getMap()) {
                bounds.extend(marker.getPosition());
                count += 1;
            }
        });

        if (count === 1) {
            map.setCenter(bounds.getCenter());
            map.setZoom(13);
        } else if (count > 1) {
            map.fitBounds(bounds, 48);
        } else {
            map.setCenter(DEFAULT_CENTER);
            map.setZoom(DEFAULT_ZOOM);
        }
    };

    const highlightSidebarItem = (siteId) => {
        siteItems.forEach((item) => {
            const isSelected = Number(item.dataset.siteId) === siteId;
            item.classList.toggle('bg-amber-500/10', isSelected);
            item.classList.toggle('dark:bg-amber-400/10', isSelected);
        });
    };

    const openSiteMarker = (siteId, shouldPan = false) => {
        const entry = markersById.get(siteId);

        if (! entry || ! map || ! infoWindow) {
            return;
        }

        const { marker, location } = entry;
        infoWindow.setContent(buildInfoWindowContent(location));
        infoWindow.open({ anchor: marker, map });
        highlightSidebarItem(siteId);

        if (shouldPan) {
            map.panTo(marker.getPosition());

            if ((map.getZoom() ?? 0) < 12) {
                map.setZoom(12);
            }
        }
    };

    const applyFilters = (refitBounds = false) => {
        const query = searchQuery.trim().toLowerCase();
        let visibleCount = 0;

        siteItems.forEach((item) => {
            const siteId = Number(item.dataset.siteId);
            const siteType = item.dataset.siteType || '';
            const searchable = item.dataset.siteSearchText || '';

            const matchesType = activeType === 'all' || siteType === activeType;
            const matchesQuery = query === '' || searchable.includes(query);
            const isVisible = matchesType && matchesQuery;

            item.classList.toggle('hidden', ! isVisible);

            if (isVisible) {
                visibleCount += 1;
            }

            const entry = markersById.get(siteId);

            if (entry) {
                entry.marker.setMap(isVisible ? map : null);
            }
        });

        if (visibleCountEl) {
            visibleCountEl.textContent = String(visibleCount);
        }

        if (listCountEl) {
            listCountEl.textContent = String(visibleCount);
        }

        if (emptySearchNotice) {
            emptySearchNotice.classList.toggle('hidden', visibleCount > 0 || locations.length === 0);
        }

        if (refitBounds) {
            fitVisibleMarkers();
        }
    };

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeType = button.dataset.typeFilter || 'all';
            updateFilterButtonStyles();
            applyFilters(true);
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', (event) => {
            searchQuery = event.target.value || '';
            applyFilters(false);
        });
    }

    if (resetBoundsButton) {
        resetBoundsButton.addEventListener('click', () => {
            infoWindow?.close();
            highlightSidebarItem(-1);
            fitVisibleMarkers();
        });
    }

    siteItems.forEach((item) => {
        item.addEventListener('click', () => {
            const siteId = Number(item.dataset.siteId);
            openSiteMarker(siteId, true);
        });
    });

    const apiKey = (mapElement.dataset.googleMapsKey || '').trim();

    if (! apiKey) {
        return;
    }

    window.gm_authFailure = () => {
        mapErrorEl?.classList.remove('hidden');
    };

    window.initProjectMap = () => {
        map = new window.google.maps.Map(mapElement, {
            center: DEFAULT_CENTER,
            zoom: DEFAULT_ZOOM,
            mapTypeControl: true,
            streetViewControl: false,
            fullscreenControl: true,
        });

        infoWindow = new window.google.maps.InfoWindow();

        locations.forEach((location) => {
            if (typeof location.lat !== 'number' || typeof location.lng !== 'number') {
                return;
            }

            const marker = new window.google.maps.Marker({
                position: { lat: location.lat, lng: location.lng },
                map,
                title: location.name || '',
                icon: createMarkerIcon(location.type),
            });

            marker.addListener('click', () => {
                openSiteMarker(location.id, false);
            });

            markersById.set(location.id, { marker, location });
        });

        applyFilters(true);
    };

    const existingScript = document.querySelector('script[data-google-maps-script]');

    if (! existingScript) {
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${encodeURIComponent(apiKey)}&language=en&region=CA&callback=initProjectMap&loading=async`;
        script.async = true;
        script.defer = true;
        script.dataset.googleMapsScript = 'true';
        script.onerror = () => {
            mapErrorEl?.classList.remove('hidden');
        };
        document.head.appendChild(script);
    }
}
