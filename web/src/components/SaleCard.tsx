import Link from 'next/link';
import { Campaign } from '@/lib/api/types';
import CountdownTimer from './CountdownTimer';

interface SaleCardProps {
  campaign: Campaign;
}

export default function SaleCard({ campaign }: SaleCardProps) {
  const isActive = campaign.status === 'ACTIVE';
  const isUpcoming = new Date(campaign.start_date) > new Date();
  const isEnded = campaign.status === 'ENDED' || new Date(campaign.end_date) < new Date();

  return (
    <Link href={`/sales/${campaign.id}`}>
      <div className="group relative bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
        <div className="relative h-48 overflow-hidden">
          <img
            src={campaign.banner_image || '/placeholder-campaign.jpg'}
            alt={campaign.title}
            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
          />
          {campaign.is_special && (
            <div className="absolute top-3 left-3 bg-gradient-to-r from-yellow-400 to-orange-500 text-white px-3 py-1 rounded-full text-xs font-bold">
              ⭐ SPECIAL
            </div>
          )}
          {isEnded && (
            <div className="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center">
              <span className="text-white text-xl font-bold">ENDED</span>
            </div>
          )}
          {isUpcoming && (
            <div className="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center">
              <div className="text-center">
                <span className="text-white text-lg font-bold block mb-2">
                  COMING SOON
                </span>
                <span className="text-white text-sm">
                  {new Date(campaign.start_date).toLocaleDateString()}
                </span>
              </div>
            </div>
          )}
        </div>

        <div className="p-5">
          <h3 className="text-xl font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-primary-600 transition-colors">
            {campaign.title}
          </h3>
          <p className="text-gray-600 text-sm mb-4 line-clamp-2">
            {campaign.description}
          </p>

          {isActive && !isEnded && (
            <div className="border-t pt-4">
              <p className="text-xs text-gray-500 mb-2">Sale ends in:</p>
              <CountdownTimer targetDate={campaign.end_date} />
            </div>
          )}

          {isUpcoming && (
            <div className="border-t pt-4">
              <p className="text-xs text-gray-500 mb-2">Sale starts in:</p>
              <CountdownTimer targetDate={campaign.start_date} />
            </div>
          )}

          <div className="mt-4">
            <span className="text-primary-600 font-semibold group-hover:underline">
              View Sale →
            </span>
          </div>
        </div>
      </div>
    </Link>
  );
}
