'use client';

import { useEffect, useState } from 'react';
import api from '@/lib/api/client';

export default function TestApiPage() {
  const [result, setResult] = useState<any>(null);
  const [error, setError] = useState<string | null>(null);
  console.log('API BASE URL =', process.env.NEXT_PUBLIC_API_BASE_URL);
  useEffect(() => {
    api.get('/ping')
      .then(res => setResult(res.data))
      .catch(err => {
        console.error(err);
        setError('API call failed');
      });
  }, []);

  return (
    <div style={{ padding: 40 }}>
      <h1>API Test</h1>

      {result && (
        <pre>{JSON.stringify(result, null, 2)}</pre>
      )}

      {error && (
        <p style={{ color: 'red' }}>{error}</p>
      )}
    </div>
  );
}
