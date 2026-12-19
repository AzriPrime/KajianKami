# Elephant E-05 GEO decision — 18 Desember 2026 WITA

Elephant approved browser geolocation, manual coordinates, radius 1/5/10/25 km, Haversine distance, nearest-first order, alternate physical event coordinates, denial fallback, and integration with existing directory filters. This decision closes O-02. It supplements E-01–E-03 without replacing their approved final file or adding a domain table.

MVP implementation detail: `events.latitude` and `events.longitude` are nullable decimal(9,6), constrained to valid ranges and a paired value. When an event has no alternate pair, GEO uses its verified organizer's coordinates. Radius defaults to 10 km when coordinates are provided. A search without coordinates continues to use ordinary directory and city filters. A GEO event search includes offline/hybrid physical events; online-only events have no physical distance. Browser permission denial leaves manual coordinates and city filter usable. GET parameters: `near_lat`, `near_lon`, `radius`, plus existing filters. Distance uses Earth radius 6371.0088 km and nearest-first ordering with a stable ID tie-breaker.

No browser location is sent until the visitor submits the GET form. Coordinates appear in its query URL and browser history; the visitor can clear them with Reset. This is a provisional UI under E-06A. Final privacy notice and public go-live still require E-04.
