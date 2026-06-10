import http from 'k6/http';
import { sleep, check } from 'k6';

export const options = {
  stages: [
    { duration: '30s', target: 20 },
    { duration: '1m', target: 20 },
    { duration: '10s', target: 0 },
  ],
  thresholds: {
    'checks': ['rate>=0.99'],
    'http_req_failed': ['rate<=0.01'],
  },
};

export default function () {
  let res = http.get('https://gout-tiny-bodacious.ngrok-free.dev/');
  
  check(res, {
    'status sukses 200': (r) => r.status === 200,
  });
  
  sleep(1);
}