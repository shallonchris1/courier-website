(function() {
  'use strict';

  const mapElement = document.getElementById('shipmentMap');
  if (!mapElement) return;

  const cardElement = mapElement.closest('.tracking-map-card');
  const statusElement = document.getElementById('shipmentMapStatus');
  const statusTextElement = statusElement.querySelector('span');
  const locationElement = document.getElementById('shipmentMapLocation');
  const coordinatesElement = document.getElementById('shipmentMapCoordinates');
  let map = null;
  let marker = null;
  let hasPosition = false;
  let lastPosition = null;
  let tileErrors = 0;

  function invalidateVisibleMap() {
    if (!map) return;
    window.requestAnimationFrame(function() {
      if (mapElement.getBoundingClientRect().width > 0 && mapElement.getBoundingClientRect().height > 0) {
        map.invalidateSize({ pan: false });
      }
    });
  }

  function getMap() {
    if (map) return map;
    if (!window.L) {
      statusTextElement.textContent = 'The map could not load. Check your internet connection and try again.';
      cardElement.classList.add('is-stale', 'is-map-error');
      return null;
    }

    map = window.L.map(mapElement, { scrollWheelZoom: true, zoomControl: false, maxZoom: 19 }).setView([9.082, 8.6753], 5);
    const tileLayer = window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      maxNativeZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    });
    tileLayer.on('tileerror', function() {
      tileErrors += 1;
      if (tileErrors >= 2) {
        cardElement.classList.add('is-map-error');
        statusTextElement.textContent = 'OpenStreetMap tiles could not load. Check your internet connection and try again.';
      }
    });
    tileLayer.on('tileload', function() {
      tileErrors = 0;
      cardElement.classList.remove('is-map-error');
    });
    tileLayer.addTo(map);
    window.L.control.zoom({ position: 'topright' }).addTo(map);

    const recenterControl = window.L.control({ position: 'topright' });
    recenterControl.onAdd = function() {
      const container = window.L.DomUtil.create('div', 'leaflet-bar');
      const button = window.L.DomUtil.create('button', 'tracking-map-recenter', container);
      button.type = 'button';
      button.title = 'Center on shipment location';
      button.setAttribute('aria-label', 'Center on shipment location');
      button.innerHTML = '<i class="bi bi-crosshair2" aria-hidden="true"></i>';
      window.L.DomEvent.disableClickPropagation(container);
      window.L.DomEvent.on(button, 'click', function() {
        if (hasPosition && lastPosition) {
          map.setView(lastPosition, Math.max(map.getZoom(), 12), { animate: true });
        }
      });
      return container;
    };
    recenterControl.addTo(map);
    if ('ResizeObserver' in window) {
      const resizeObserver = new ResizeObserver(invalidateVisibleMap);
      resizeObserver.observe(mapElement);
    } else {
      window.addEventListener('resize', invalidateVisibleMap);
    }
    return map;
  }

  window.updateShipmentMap = function(shipment) {
    const activeMap = getMap();
    if (!activeMap) return;

    const latitude = Number(shipment && shipment.currentLatitude);
    const longitude = Number(shipment && shipment.currentLongitude);
    const hasCoordinates =
      shipment &&
      shipment.currentLatitude !== null &&
      shipment.currentLatitude !== '' &&
      shipment.currentLongitude !== null &&
      shipment.currentLongitude !== '' &&
      Number.isFinite(latitude) &&
      Number.isFinite(longitude) &&
      latitude >= -90 && latitude <= 90 &&
      longitude >= -180 && longitude <= 180;

    if (!hasCoordinates) {
      if (marker) {
        activeMap.removeLayer(marker);
        marker = null;
      }
      hasPosition = false;
      lastPosition = null;
      locationElement.textContent = 'Waiting for location';
      coordinatesElement.textContent = '';
      statusTextElement.textContent = 'The map pin appears after the logistics team adds a position.';
      cardElement.classList.add('is-stale');
      invalidateVisibleMap();
      return;
    }

    const position = [latitude, longitude];
    if (!marker) {
      const icon = window.L.divIcon({
        className: 'tracking-map-marker',
        html: '<span class="tracking-map-pin"></span>',
        iconSize: [30, 30],
        iconAnchor: [15, 15]
      });
      marker = window.L.marker(position, { icon: icon }).addTo(activeMap);
    } else {
      marker.setLatLng(position);
    }

    const currentLocation = String(shipment.currentLocation || 'Current shipment location');
    const popup = document.createElement('span');
    popup.textContent = currentLocation;
    marker.bindPopup(popup);
    const tooltip = document.createElement('span');
    tooltip.textContent = currentLocation;
    marker.bindTooltip(tooltip, {
      permanent: true,
      direction: 'top',
      offset: [0, -14],
      className: 'tracking-map-label'
    });
    locationElement.textContent = currentLocation;
    coordinatesElement.textContent = latitude.toFixed(5) + ', ' + longitude.toFixed(5);

    if (!hasPosition) {
      activeMap.setView(position, 18);
      hasPosition = true;
    } else if (lastPosition[0] !== latitude || lastPosition[1] !== longitude) {
      activeMap.panTo(position, { animate: true, duration: .6 });
    }
    lastPosition = position;

    statusTextElement.textContent =
      'Operator-updated position · ' + new Date().toLocaleTimeString() +
      ' · Zoom in to see street and building details.';
    cardElement.classList.remove('is-stale', 'is-map-error');
    invalidateVisibleMap();
  };

  window.setShipmentMapRefreshError = function() {
    statusTextElement.textContent = 'Refresh failed. Showing the last available position.';
    cardElement.classList.add('is-stale');
  };
})();
