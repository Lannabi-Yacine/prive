'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import ProtectedRoute from '@/components/ProtectedRoute';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import { useAuth } from '@/contexts/AuthContext';
import { authApi } from '@/lib/api/auth';

export default function EditProfilePage() {
  const router = useRouter();
  const { backendUser, syncWithBackend } = useAuth();
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState(false);

  const [formData, setFormData] = useState({
    display_name: backendUser?.display_name || '',
    phone_number: backendUser?.phone_number || '',
  });

  const [formErrors, setFormErrors] = useState({
    display_name: '',
    phone_number: '',
  });

  const validateForm = () => {
    const errors = {
      display_name: '',
      phone_number: '',
    };

    if (!formData.display_name.trim()) {
      errors.display_name = 'Display name is required';
    }

    if (formData.phone_number && !/^\+?[\d\s-()]+$/.test(formData.phone_number)) {
      errors.phone_number = 'Invalid phone number format';
    }

    setFormErrors(errors);
    return !errors.display_name && !errors.phone_number;
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setSuccess(false);

    if (!validateForm()) {
      return;
    }

    try {
      setSaving(true);
      const updateData: any = {
        display_name: formData.display_name,
      };

      if (formData.phone_number) {
        updateData.phone_number = formData.phone_number;
      }

      await authApi.updateProfile(updateData);
      await syncWithBackend();
      setSuccess(true);

      setTimeout(() => {
        router.push('/profile');
      }, 1500);
    } catch (err: any) {
      console.error('Failed to update profile:', err);
      setError(err.response?.data?.message || 'Failed to update profile');
    } finally {
      setSaving(false);
    }
  };

  return (
    <ProtectedRoute>
      <div className="min-h-screen flex flex-col bg-gray-50">
        <Header />

        <main className="flex-grow py-8">
          <div className="container mx-auto px-4 sm:px-6 lg:px-8 max-w-2xl">
            <div className="mb-6">
              <Link
                href="/profile"
                className="text-primary-600 hover:text-primary-700 font-medium"
              >
                ← Back to Profile
              </Link>
            </div>

            <div className="bg-white rounded-xl shadow-md p-6 md:p-8">
              <h1 className="text-2xl font-bold text-gray-900 mb-6">Edit Profile</h1>

              {error && (
                <div className="bg-red-50 border border-red-200 rounded-lg p-4 text-red-600 mb-6">
                  {error}
                </div>
              )}

              {success && (
                <div className="bg-green-50 border border-green-200 rounded-lg p-4 text-green-600 mb-6">
                  Profile updated successfully! Redirecting...
                </div>
              )}

              <form onSubmit={handleSubmit} className="space-y-6">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Display Name *
                  </label>
                  <input
                    type="text"
                    value={formData.display_name}
                    onChange={(e) =>
                      setFormData({ ...formData, display_name: e.target.value })
                    }
                    className={`w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent ${
                      formErrors.display_name ? 'border-red-300' : 'border-gray-300'
                    }`}
                    placeholder="Enter your display name"
                  />
                  {formErrors.display_name && (
                    <p className="text-red-600 text-sm mt-1">{formErrors.display_name}</p>
                  )}
                </div>

                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Phone Number
                  </label>
                  <input
                    type="tel"
                    value={formData.phone_number}
                    onChange={(e) =>
                      setFormData({ ...formData, phone_number: e.target.value })
                    }
                    className={`w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent ${
                      formErrors.phone_number ? 'border-red-300' : 'border-gray-300'
                    }`}
                    placeholder="+1234567890"
                  />
                  {formErrors.phone_number && (
                    <p className="text-red-600 text-sm mt-1">{formErrors.phone_number}</p>
                  )}
                  <p className="text-sm text-gray-500 mt-1">
                    Include country code (e.g., +1 for US)
                  </p>
                </div>

                <div className="pt-4 flex gap-4">
                  <button
                    type="submit"
                    disabled={saving}
                    className="flex-1 btn-primary py-3 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    {saving ? 'Saving...' : 'Save Changes'}
                  </button>
                  <button
                    type="button"
                    onClick={() => router.push('/profile')}
                    className="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-medium"
                  >
                    Cancel
                  </button>
                </div>
              </form>
            </div>
          </div>
        </main>

        <Footer />
      </div>
    </ProtectedRoute>
  );
}
