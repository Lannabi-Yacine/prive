'use client';

import Link from 'next/link';
import ProtectedRoute from '@/components/ProtectedRoute';

export default function AdminProductsPage() {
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
              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
            />
          </svg>
          <h2 className="text-2xl font-bold text-gray-900 mb-2">Product Management</h2>
          <p className="text-gray-600 mb-6">
            This admin panel requires backend implementation. Please refer to the existing backend
            admin endpoints in <code>backend/app/Http/Controllers/Api/Admin/</code>.
          </p>
          <div className="flex gap-4 justify-center">
            <Link href="/admin" className="btn-primary">
              Back to Dashboard
            </Link>
            <Link href="/products" className="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">
              View Store
            </Link>
          </div>
        </div>
      </div>
    </ProtectedRoute>
  );
}
