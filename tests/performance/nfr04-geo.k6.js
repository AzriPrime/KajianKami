import http from 'k6/http';
import { check, fail } from 'k6';

// Exploratory run only. Elephant still owns the final NFR-04 method and signoff.
// Supply the approved E-05 URL and a marker from the seeded GEO result.
const origin = __ENV.NFR04_BASE_URL;
const path = __ENV.NFR04_GEO_PATH;
const marker = __ENV.NFR04_GEO_MARKER;
const isolatedOrigin = origin === 'http://127.0.0.1:8082'
    || (__ENV.NFR04_CONTAINER === '1' && origin === 'http://127.0.0.1:80');
if (__ENV.NFR04_GEO_READY !== '1'
    || !isolatedOrigin
    || !path?.startsWith('/') || path.startsWith('//')
    || !marker) {
    fail('Require NFR04_GEO_READY=1, isolated loopback origin, approved GEO path and synthetic result marker.');
}

export const options = {
    scenarios: {
        geo_directory: {
            executor: 'per-vu-iterations',
            vus: 20,
            iterations: 3,
            maxDuration: '2m',
        },
    },
};

export default function () {
    const response = http.get(`${origin}${path}`, {
        headers: { 'Cache-Control': 'no-cache' },
        tags: { scenario: 'geo_directory' },
        timeout: '15s',
    });
    check(response, {
        'GEO returns HTTP 200': (result) => result.status === 200,
        'GEO contains synthetic result marker': (result) => typeof result.body === 'string' && result.body.includes(marker),
    });
}
