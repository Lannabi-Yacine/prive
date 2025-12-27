'use client';

import Link from 'next/link';
import ProtectedRoute from '@/components/ProtectedRoute';

export default function AdminCampaignsPage() {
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
              d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
            />
          </svg>
          <h2 className="text-2xl font-bold text-gray-900 mb-2">Campaign Management</h2>
          <p className="text-gray-600 mb-6">
            This admin panel requires backend implementation. Please refer to the existing backend
            admin endpoints in <code>backend/app/Http/Controllers/Api/Admin/</code>.
          </p>
          <div className="flex gap-4 justify-center">
            <Link href="/admin" className="btn-primary">
              Back to Dashboard
            </Link>
            <Link href="/campaigns" className="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">
              View Campaigns
            </Link>
          </div>
        </div>
      </div>
    </ProtectedRoute>
  );
}
