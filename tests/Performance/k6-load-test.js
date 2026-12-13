import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
    stages: [
        { duration: '15s', target: 10 },
        { duration: '30s', target: 25 },
        { duration: '15s', target: 0 },
    ],
    thresholds: {
        http_req_failed: ['rate<0.01'],
        http_req_duration: ['p(95)<500'],
    },
};

const BASE_URL = __ENV.BASE_URL || 'http://brand-showcase.test';

export default function () {
    const homeRes = http.get(`${BASE_URL}/`);
    check(homeRes, {
        'home page status is 200': (r) => r.status === 200,
    });

    const categoriesRes = http.get(`${BASE_URL}/api/v1/categories`, {
        headers: { Accept: 'application/json' },
    });
    check(categoriesRes, {
        'categories API status is 200': (r) => r.status === 200,
        'categories API success is true': (r) => r.json('success') === true,
    });

    const productsRes = http.get(`${BASE_URL}/api/v1/products?per_page=12`, {
        headers: { Accept: 'application/json' },
    });
    check(productsRes, {
        'products API status is 200': (r) => r.status === 200,
        'products API returns array': (r) => Array.isArray(r.json('data')),
    });

    sleep(1);
}
