(function () {
    const dataNode = document.getElementById('trail-map-data');
    const mapNode = document.getElementById('trail-map');
    const profileNode = document.getElementById('trail-elevation');

    if (!dataNode || !mapNode || typeof L === 'undefined') {
        return;
    }

    let data;
    try {
        data = JSON.parse(dataNode.textContent || '{}');
    } catch (error) {
        return;
    }

    const points = Array.isArray(data.points) ? data.points : [];
    const waypoints = Array.isArray(data.waypoints) ? data.waypoints : [];

    if (points.length < 2) {
        return;
    }

    const latLngs = points.map((point) => [point.lat, point.lon]);
    const map = L.map(mapNode, { scrollWheelZoom: false });

    L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            maxZoom: 18,
            attribution: 'Tiles &copy; Esri',
        }
    ).addTo(map);

    L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}',
        {
            maxZoom: 18,
            attribution: 'Labels &copy; Esri',
        }
    ).addTo(map);

    const route = L.polyline(latLngs, {
        color: '#f4d35e',
        weight: 4,
        opacity: 0.95,
    }).addTo(map);

    map.fitBounds(route.getBounds(), { padding: [24, 24] });

    const grouped = groupWaypoints(waypoints);
    grouped.forEach((group) => {
        const marker = L.marker([group.latitude, group.longitude], {
            icon: L.divIcon({
                className: 'trail-marker',
                html: '<span>' + group.label + '</span>',
                iconSize: [34, 34],
                iconAnchor: [17, 17],
            }),
            title: group.title,
        }).addTo(map);

        marker.bindPopup(group.title);
    });

    if (profileNode) {
        profileNode.replaceChildren(buildProfile(points, waypoints));
    }

    function groupWaypoints(items) {
        const groups = [];

        items.forEach((item) => {
            const existing = groups.find((group) => (
                Math.abs(group.latitude - item.latitude) < 0.00015
                && Math.abs(group.longitude - item.longitude) < 0.00015
            ));

            if (existing) {
                existing.orders.push(item.sort_order);
                existing.names.push(item.name);
                existing.label = existing.orders.join('/');
                existing.title = existing.orders.join(' / ') + '. ' + uniqueNames(existing.names).join(' / ');
                return;
            }

            groups.push({
                latitude: item.latitude,
                longitude: item.longitude,
                orders: [item.sort_order],
                names: [item.name],
                label: String(item.sort_order),
                title: item.sort_order + '. ' + item.name,
            });
        });

        return groups;
    }

    function uniqueNames(names) {
        return names.filter((name, index) => names.indexOf(name) === index);
    }

    function buildProfile(trackPoints, marks) {
        const svgNs = 'http://www.w3.org/2000/svg';
        const width = 640;
        const height = 240;
        const padding = { top: 16, right: 16, bottom: 36, left: 48 };
        const svg = document.createElementNS(svgNs, 'svg');
        svg.setAttribute('viewBox', '0 0 ' + width + ' ' + height);
        svg.setAttribute('role', 'img');
        svg.setAttribute('aria-label', 'Profil wysokości trasy odczytany z pliku GPX');

        const withElevation = trackPoints.filter((point) => point.ele !== null && point.ele !== undefined);
        if (withElevation.length < 2) {
            const text = document.createElementNS(svgNs, 'text');
            text.setAttribute('x', '16');
            text.setAttribute('y', '32');
            text.textContent = 'Plik GPX nie zawiera wysokości.';
            svg.append(text);
            return svg;
        }

        const maxDistance = Math.max(...trackPoints.map((point) => point.distanceKm), 0.1);
        const elevations = withElevation.map((point) => point.ele);
        const minEle = Math.min(...elevations);
        const maxEle = Math.max(...elevations);
        const eleSpan = Math.max(maxEle - minEle, 20);
        const plotWidth = width - padding.left - padding.right;
        const plotHeight = height - padding.top - padding.bottom;

        const xFor = (distance) => padding.left + (distance / maxDistance) * plotWidth;
        const yFor = (elevation) => padding.top + ((maxEle - elevation) / eleSpan) * plotHeight;

        const axis = document.createElementNS(svgNs, 'path');
        axis.setAttribute(
            'd',
            'M' + padding.left + ' ' + padding.top
            + ' V' + (height - padding.bottom)
            + ' H' + (width - padding.right)
        );
        axis.setAttribute('class', 'trail-elevation-axis');
        svg.append(axis);

        const line = document.createElementNS(svgNs, 'polyline');
        line.setAttribute(
            'points',
            withElevation.map((point) => xFor(point.distanceKm) + ',' + yFor(point.ele)).join(' ')
        );
        line.setAttribute('class', 'trail-elevation-line');
        svg.append(line);

        groupWaypoints(marks).forEach((mark) => {
            const nearest = nearestPoint(trackPoints, mark.latitude, mark.longitude);
            if (!nearest || nearest.ele === null) {
                return;
            }

            const circle = document.createElementNS(svgNs, 'circle');
            circle.setAttribute('cx', String(xFor(nearest.distanceKm)));
            circle.setAttribute('cy', String(yFor(nearest.ele)));
            circle.setAttribute('r', '4.5');
            circle.setAttribute('class', 'trail-elevation-mark');
            svg.append(circle);

            const label = document.createElementNS(svgNs, 'text');
            label.setAttribute('x', String(xFor(nearest.distanceKm)));
            label.setAttribute('y', String(yFor(nearest.ele) - 8));
            label.setAttribute('class', 'trail-elevation-label');
            label.textContent = mark.label;
            svg.append(label);
        });

        svg.append(axisLabel(svgNs, padding.left, height - 12, minEle + ' m'));
        svg.append(axisLabel(svgNs, padding.left, padding.top + 4, maxEle + ' m'));
        svg.append(axisLabel(svgNs, width - padding.right, height - 12, maxDistance.toFixed(1).replace('.', ',') + ' km', 'end'));

        return svg;
    }

    function axisLabel(svgNs, x, y, text, anchor) {
        const label = document.createElementNS(svgNs, 'text');
        label.setAttribute('x', String(x));
        label.setAttribute('y', String(y));
        label.setAttribute('class', 'trail-elevation-caption');
        if (anchor) {
            label.setAttribute('text-anchor', anchor);
        }
        label.textContent = text;
        return label;
    }

    function nearestPoint(trackPoints, latitude, longitude) {
        let best = null;
        let bestDistance = Number.POSITIVE_INFINITY;

        trackPoints.forEach((point) => {
            const distance = Math.hypot(point.lat - latitude, point.lon - longitude);
            if (distance < bestDistance) {
                bestDistance = distance;
                best = point;
            }
        });

        return best;
    }
})();
