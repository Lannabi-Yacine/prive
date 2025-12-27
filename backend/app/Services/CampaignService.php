<?php

namespace App\Services;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class CampaignService
{
    public function getActiveCampaigns(): Collection
    {
        return Campaign::where('status', 'ACTIVE')
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now())
            ->with(['products' => function ($query) {
                $query->where('is_active', true)
                    ->with(['brand', 'category', 'variants']);
            }])
            ->orderBy('is_special', 'desc')
            ->orderBy('start_date', 'desc')
            ->get();
    }

    public function getCampaignById(int $id): ?Campaign
    {
        return Campaign::with(['products' => function ($query) {
            $query->where('is_active', true)
                ->with(['brand', 'category', 'variants']);
        }])->find($id);
    }

    public function getCampaignBySlug(string $slug): ?Campaign
    {
        return Campaign::where('slug', $slug)
            ->with(['products' => function ($query) {
                $query->where('is_active', true)
                    ->with(['brand', 'category', 'variants']);
            }])
            ->first();
    }

    public function getSpecialCampaigns(): Collection
    {
        return Campaign::where('is_special', true)
            ->where('status', 'ACTIVE')
            ->where('start_date', '<=', Carbon::now())
            ->where('end_date', '>=', Carbon::now())
            ->with(['products.brand', 'products.category'])
            ->get();
    }

    public function getUpcomingCampaigns(): Collection
    {
        return Campaign::where('status', 'SCHEDULED')
            ->where('start_date', '>', Carbon::now())
            ->orderBy('start_date', 'asc')
            ->get();
    }
}
