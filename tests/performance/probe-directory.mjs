import http from 'node:http';
import { performance } from 'node:perf_hooks';

const origin = process.argv[2];
if (origin !== 'http://127.0.0.1:8082') {
    throw new Error('This probe only accepts the isolated NFR loopback origin on port 8082.');
}

const scenarios = [
    { name: 'events_keyword_city', path: '/kajian?q=NFR&city=Makassar', marker: 'Kajian NFR Sintetis' },
    { name: 'events_category_city', path: '/kajian?category=hadis&city=Makassar', marker: 'Kajian NFR Sintetis' },
    { name: 'mosques_keyword_city', path: '/masjid?q=NFR&city=Makassar', marker: 'Masjid NFR Sintetis' },
];
const agent = new http.Agent({ keepAlive: true, maxSockets: 20 });

function get(scenario) {
    return new Promise((resolve, reject) => {
        const start = performance.now();
        const request = http.get(new URL(scenario.path, origin), {
            agent,
            timeout: 15_000,
            headers: { 'Cache-Control': 'no-cache' },
        }, (response) => {
            let body = '';
            response.setEncoding('utf8');
            response.on('data', (chunk) => { body += chunk; });
            response.on('end', () => {
                if (response.statusCode !== 200 || !body.includes(scenario.marker)) {
                    reject(new Error(`${scenario.name}: HTTP ${response.statusCode}, marker present=${body.includes(scenario.marker)}`));
                    return;
                }
                resolve(Math.round(performance.now() - start));
            });
        });
        request.on('timeout', () => request.destroy(new Error(`${scenario.name}: timeout`)));
        request.on('error', reject);
    });
}

const results = [];
for (const scenario of scenarios) {
    for (let i = 0; i < 3; i++) await get(scenario);
    for (let round = 1; round <= 3; round++) {
        const start = performance.now();
        const times = (await Promise.all(Array.from({ length: 20 }, () => get(scenario)))).sort((a, b) => a - b);
        results.push({
            scenario: scenario.name,
            round,
            requests: times.length,
            http_200: times.length,
            min_ms: times[0],
            median_ms: times[9],
            p95_ms: times[18],
            max_ms: times[19],
            wall_ms: Math.round(performance.now() - start),
        });
    }
}
agent.destroy();
console.log(JSON.stringify({
    kind: 'exploratory_local_probe_not_nfr_acceptance',
    origin,
    node: process.version,
    timestamp_utc: new Date().toISOString(),
    results,
}, null, 2));
