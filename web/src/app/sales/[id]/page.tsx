'use client';

import { useEffect, useState } from 'react';
import { useParams } from 'next/navigation';
import Link from 'next/link';
import ProtectedRoute from '@/components/ProtectedRoute';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import CountdownTimer from '@/components/CountdownTimer';
import ProductCard from '@/components/ProductCard';
import { campaignsApi } from '@/lib/api/campaigns';
import { productsApi } from '@/lib/api/products';
import { Campaign, Product } from '@/lib/api/types';

export default function SaleDetailPage() {
  const params = useParams();
  const campaignId = parseInt(params.id as string);

  const [campaign, setCampaign] = useState<Campaign | null>(null);
  const [products, setProducts] = useState<Product[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    if (campaignId) {
      loadCampaignDetails();
    }
  }, [campaignId]);

  const loadCampaignDetails = async () => {
    try {
      setLoading(true);
      const [campaignResponse, productsResponse] = await Promise.all([
        campaignsApi.getById(campaignId),
        productsApi.getAll({ campaign_id: campaignId }),
      ]);

      if (campaignResponse.success && campaignResponse.data) {
        setCampaign(campaignResponse.data.campaign);
      }

      if (productsResponse.success && productsResponse.data) {
        setProducts(productsResponse.data.products);
      }
    } catch (err) {
      console.error('Failed to load campaign details:', err);
      setError('Failed to load campaign details');
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <ProtectedRoute>
        <div className="min-h-screen flex flex-col">
          <Header />
          <div className="flex-grow flex items-center justify-center">
            <div className="text-center">
              <div className="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
              <p className="mt-4 text-gray-600">Loading campaign...</p>
            </div>
          </div>
          <Footer />
        </div>
      </ProtectedRoute>
    );
  }

  if (error || !campaign) {
    return (
      <ProtectedRoute>
        <div className="min-h-screen flex flex-col">
          <Header />
          <div className="flex-grow flex items-center justify-center">
            <div className="text-center">
              <p className="text-red-600 mb-4">{error || 'Campaign not found'}</p>
              <Link href="/campaigns" className="btn-primary">
                Back to Campaigns
              </Link>
            </div>
          </div>
          <Footer />
        </div>
      </ProtectedRoute>
    );
  }

  const isActive = campaign.status === 'ACTIVE' && new Date(campaign.end_date) > new Date();
  const isUpcoming = new Date(campaign.start_date) > new Date();
  const isEnded = campaign.status === 'ENDED' || new Date(campaign.end_date) < new Date();

  return (
    <ProtectedRoute>
      <div className="min-h-screen flex flex-col bg-gray-50">
        <Header />

        <main className="flex-grow">
          <div className="relative h-96 bg-gray-900">
            <img
              src={campaign.banner_image || '/placeholder-campaign.jpg'}
              alt={campaign.title}
              className="w-full h-full object-cover opacity-70"
            />
            <div className="absolute inset-0 bg-gradient-to-t from-black to-transparent">
              <div className="container mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-end pb-8">
                {campaign.is_special && (
                  <div className="mb-4">
                    <span className="inline-block bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-4 py-2 rounded-full text-sm font-bold">
                      ⭐ SPECIAL SALE
                    </span>
                  </div>
                )}
                <h1 className="text-4xl md:text-5xl font-bold text-white mb-4">
                  {campaign.title}
                </h1>
                <p className="text-xl text-gray-200 max-w-3xl">
                  {campaign.description}
                </p>
              </div>
            </div>
          </div>

          {isActive && (
            <section className="bg-primary-600 text-white py-6">
              <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <div className="flex flex-col md:flex-row items-center justify-between gap-4">
                  <div>
                    <h2 className="text-2xl font-bold mb-1">Sale Ends In:</h2>
                    <p className="text-primary-100">Hurry! Limited time offer</p>
                  </div>
                  <CountdownTimer targetDate={campaign.end_date} />
                </div>
              </div>
            </section>
          )}

          {isUpcoming && (
            <section className="bg-yellow-500 text-gray-900 py-6">
              <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <div className="flex flex-col md:flex-row items-center justify-between gap-4">
                  <div>
                    <h2 className="text-2xl font-bold mb-1">Sale Starts In:</h2>
                    <p className="text-yellow-900">Get ready for exclusive deals!</p>
                  </div>
                  <CountdownTimer targetDate={campaign.start_date} />
                </div>
              </div>
            </section>
          )}

          {isEnded && (
            <section className="bg-gray-600 text-white py-6">
              <div className="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 className="text-2xl font-bold mb-1">This Sale Has Ended</h2>
                <p className="text-gray-300">Check out our other active sales</p>
              </div>
            </section>
          )}

          <section className="py-12">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
              <div className="flex items-center justify-between mb-8">
                <h2 className="text-3xl font-bold text-gray-900">
                  Products in This Sale
                </h2>
                <Link
                  href="/campaigns"
                  className="text-primary-600 hover:text-primary-700 font-medium"
                >
                  ← Back to Sales
                </Link>
              </div>

              {products.length === 0 && (
                <div className="text-center py-12">
                  <p className="text-gray-600">No products available in this sale yet</p>
                </div>
              )}

              {products.length > 0 && (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                  {products.map((product) => (
                    <ProductCard key={product.id} product={product} />
                  ))}
                </div>
              )}
            </div>
          </section>
        </main>

        <Footer />
      </div>
    </ProtectedRoute>
  );
}
