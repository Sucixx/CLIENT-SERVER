(function () {
    "use strict";

    const map = document.getElementById("indonesia-map");
    const list = document.getElementById("province-list");
    const search = document.getElementById("province-search");
    const count = document.getElementById("map-count");
    const tooltip = document.getElementById("map-tooltip");
    const error = document.getElementById("map-error");
    const searchStatus = document.getElementById("province-search-status");
    if (!map || !list || !search || !count || !tooltip || !error || !searchStatus) return;

    const provinceFallback = [
        "Aceh", "Bali", "Banten", "Bengkulu", "Daerah Istimewa Yogyakarta", "DKI Jakarta",
        "Gorontalo", "Jambi", "Jawa Barat", "Jawa Tengah", "Jawa Timur", "Kalimantan Barat",
        "Kalimantan Selatan", "Kalimantan Tengah", "Kalimantan Timur", "Kalimantan Utara",
        "Kepulauan Bangka Belitung", "Kepulauan Riau", "Lampung", "Maluku", "Maluku Utara",
        "Nusa Tenggara Barat", "Nusa Tenggara Timur", "Papua", "Papua Barat", "Papua Barat Daya",
        "Papua Pegunungan", "Papua Selatan", "Papua Tengah", "Riau", "Sulawesi Barat",
        "Sulawesi Selatan", "Sulawesi Tengah", "Sulawesi Tenggara", "Sulawesi Utara",
        "Sumatera Barat", "Sumatera Selatan", "Sumatera Utara"
    ];
    let provinces = [];
    const pathsByName = new Map();

    function detailUrl(name) {
        return "provinsi.php?nama=" + encodeURIComponent(name);
    }

    function showName(name) {
        tooltip.textContent = name;
        const path = pathsByName.get(name);
        if (path) {
            map.querySelectorAll(".province-shape.is-selected").forEach(function (item) {
                item.classList.remove("is-selected");
            });
            path.classList.add("is-selected");
        }
    }

    function addProvincePath(name, pathData) {
        const path = document.createElementNS("http://www.w3.org/2000/svg", "path");
        const title = document.createElementNS("http://www.w3.org/2000/svg", "title");
        title.textContent = name;
        path.setAttribute("d", pathData);
        path.setAttribute("class", "province-shape");
        path.setAttribute("fill-rule", "evenodd");
        path.setAttribute("tabindex", "0");
        path.setAttribute("role", "link");
        path.setAttribute("aria-label", name + ". Buka halaman detail provinsi.");
        path.setAttribute("data-href", detailUrl(name));
        path.appendChild(title);
        path.addEventListener("mouseenter", function () { showName(name); });
        path.addEventListener("focus", function () { showName(name); });
        path.addEventListener("click", function () {
            window.location.href = path.getAttribute("data-href");
        });
        path.addEventListener("keydown", function (event) {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                window.location.href = path.getAttribute("data-href");
            }
        });
        map.appendChild(path);
        pathsByName.set(name, path);
    }

    function getRings(geometry) {
        if (!geometry || !geometry.coordinates) return [];
        if (geometry.type === "Polygon") return geometry.coordinates;
        if (geometry.type === "MultiPolygon") {
            return geometry.coordinates.reduce(function (rings, polygon) {
                return rings.concat(polygon);
            }, []);
        }
        return [];
    }

    function renderMap(features) {
        const valid = features.filter(function (feature) {
            return feature && feature.properties && typeof feature.properties.PROVINSI === "string"
                && getRings(feature.geometry).length > 0;
        });
        if (valid.length !== 38) {
            throw new Error("Data peta tidak berisi tepat 38 wilayah provinsi yang dapat ditampilkan.");
        }

        const points = [];
        valid.forEach(function (feature) {
            getRings(feature.geometry).forEach(function (ring) {
                ring.forEach(function (position) {
                    if (Array.isArray(position) && Number.isFinite(position[0]) && Number.isFinite(position[1])) {
                        points.push(position);
                    }
                });
            });
        });
        if (!points.length) throw new Error("Koordinat peta tidak dapat dibaca.");

        const bounds = points.reduce(function (current, point) {
            current.minLon = Math.min(current.minLon, point[0]);
            current.maxLon = Math.max(current.maxLon, point[0]);
            current.minLat = Math.min(current.minLat, point[1]);
            current.maxLat = Math.max(current.maxLat, point[1]);
            return current;
        }, { minLon: Infinity, maxLon: -Infinity, minLat: Infinity, maxLat: -Infinity });
        const minLon = bounds.minLon;
        const maxLon = bounds.maxLon;
        const minLat = bounds.minLat;
        const maxLat = bounds.maxLat;
        const scale = Math.min(1200 / (maxLon - minLon), 470 / (maxLat - minLat));
        const drawnWidth = (maxLon - minLon) * scale;
        const drawnHeight = (maxLat - minLat) * scale;
        const offsetX = (1200 - drawnWidth) / 2;
        const offsetY = (470 - drawnHeight) / 2;
        const project = function (point) {
            return [
                (point[0] - minLon) * scale + offsetX,
                (maxLat - point[1]) * scale + offsetY
            ];
        };
        const ringsToPath = function (rings) {
            return rings.map(function (ring) {
                if (!ring.length) return "";
                return ring.map(function (position, index) {
                    const coordinate = project(position);
                    return (index === 0 ? "M" : "L")
                        + coordinate[0].toFixed(2) + " " + coordinate[1].toFixed(2);
                }).join(" ") + " Z";
            }).join(" ");
        };

        map.replaceChildren();
        valid.forEach(function (feature) {
            addProvincePath(feature.properties.PROVINSI, ringsToPath(getRings(feature.geometry)));
        });
        provinces = valid.map(function (feature) { return feature.properties.PROVINSI; })
            .sort(function (left, right) { return left.localeCompare(right, "id"); });
        count.textContent = provinces.length + " provinsi tersedia untuk dijelajahi";
        error.hidden = true;
        renderList();
    }

    function renderList() {
        const query = search.value.trim().toLocaleLowerCase("id");
        const filtered = provinces.filter(function (name) {
            return name.toLocaleLowerCase("id").includes(query);
        });
        list.replaceChildren();
        filtered.forEach(function (name) {
            const link = document.createElement("a");
            link.href = detailUrl(name);
            link.textContent = name;
            link.addEventListener("mouseenter", function () { showName(name); });
            link.addEventListener("focus", function () { showName(name); });
            list.appendChild(link);
        });
        searchStatus.textContent = filtered.length
            ? filtered.length + " provinsi ditemukan."
            : "Tidak ada provinsi yang cocok dengan pencarian.";
    }

    search.addEventListener("input", renderList);

    fetch("assets/data/indonesia-38-provinces.geojson")
        .then(function (response) {
            if (!response.ok) throw new Error("Permintaan peta gagal (" + response.status + ").");
            return response.json();
        })
        .then(function (data) {
            if (!data || !Array.isArray(data.features)) throw new Error("Format data peta tidak valid.");
            renderMap(data.features);
        })
        .catch(function (cause) {
            provinces = provinceFallback;
            count.textContent = "Peta tidak dapat dimuat; daftar provinsi tetap tersedia.";
            error.textContent = "Peta gagal dimuat. " + cause.message + " Gunakan daftar pencarian di samping untuk membuka detail.";
            error.hidden = false;
            renderList();
        });
}());
