'use client';

import Link from 'next/link';
import ProtectedRoute from '@/components/ProtectedRoute';

export default function AdminOrdersPage() {
  return (
    <ProtectedRoute>
      <div className="min-h-screen bg-gray-50 flex items-center justify-center p-8">
        <div className="max-w-2xl w-full bg-white rounded-xl shadow-md p-8 text-center">
          <svg
            className="mx-auto h-24 w-24 text-gray-400 mb-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              strokeLinecap="round"
              strokeLinejoin="round"
              strokeWidth={1.5}
              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
            />
          </svg>
          <h2 className="text-2xl font-bold text-gray-900 mb-2">Order Management</h2>
          <p className="text-gray-600 mb-6">
            This admin panel requires backend implementation. Please refer to the existing backend
            admin endpoints in <code>backend/app/Http/Controllers/Api/Admin/</code>.
          </p>
          <div className="flex gap-4 justify-center">
            <Link href="/admin" className="btn-primary">
              Back to Dashboard
            </Link>
            <Link href="/orders" className="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">
              View My Orders
            </Link>
          </div>
        </div>
      </div>
    </ProtectedRoute>
  );
}
