<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Inquiry;
use App\Models\PropertyView;
use App\Models\Developer;
use App\Models\Subdivision;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProperties = Property::count();
        $activeProperties = Property::where('status', 'active')->count();
        $inactiveProperties = Property::where('status', 'inactive')->count();

        // Get comprehensive analytics data
        $analyticsData = $this->getComprehensiveAnalyticsData();
        
        return view('admin.dashboard', compact(
            'totalProperties', 
            'activeProperties', 
            'inactiveProperties'
        ))->with($analyticsData);
    }

    private function getComprehensiveAnalyticsData()
    {
        // Get ALL properties (including inactive) with view and inquiry counts for comprehensive analytics
        $allProperties = Property::withCount(['views', 'inquiries'])
            ->with(['subdivision.developer'])
            ->orderBy('views_count', 'desc')
            ->get();

        // Filter properties with activity for highlights
        $activeProperties = $allProperties->filter(function ($property) {
            return $property->views_count > 0 || $property->inquiries_count > 0;
        });

        // Developer Analytics
        $developers = Developer::withCount(['properties', 'subdivisions'])
            ->with(['subdivisions' => function($query) {
                $query->withCount(['properties']);
            }])
            ->get()
            ->map(function($developer) {
                $developer->total_views = $developer->properties()->withCount('views')->get()->sum('views_count');
                $developer->total_inquiries = $developer->properties()->withCount('inquiries')->get()->sum('inquiries_count');
                return $developer;
            })
            ->sortByDesc('total_views');

        // Subdivision Analytics
        $subdivisions = Subdivision::withCount(['properties'])
            ->with(['developer', 'properties' => function($query) {
                $query->withCount(['views', 'inquiries']);
            }])
            ->get()
            ->map(function($subdivision) {
                $subdivision->total_views = $subdivision->properties->sum('views_count');
                $subdivision->total_inquiries = $subdivision->properties->sum('inquiries_count');
                return $subdivision;
            })
            ->sortByDesc('total_views');

        // Prepare engagement chart data (top 5 properties by views)
        $topProperties = $activeProperties->take(5);
        $engagementChartData = [
            'properties' => $topProperties->pluck('title')->toArray(),
            'views' => $topProperties->pluck('views_count')->toArray(),
            'inquiries' => $topProperties->pluck('inquiries_count')->toArray()
        ];

        // Prepare inquiry trends data (last 7 days)
        $inquiryTrendsData = $this->getInquiryTrendsData();

        // Get property highlights
        $mostViewedProperty = $activeProperties->sortByDesc('views_count')->first();
        $mostInquiredProperty = $activeProperties->sortByDesc('inquiries_count')->first();
        
        // Calculate best conversion rate
        $bestConversionProperty = null;
        $bestConversionRate = 0;
        
        foreach ($activeProperties as $property) {
            if ($property->views_count > 0) {
                $conversionRate = ($property->inquiries_count / $property->views_count) * 100;
                if ($conversionRate > $bestConversionRate) {
                    $bestConversionRate = $conversionRate;
                    $bestConversionProperty = $property;
                }
            }
        }

        // Get top properties by inquiries for the trends dashboard
        $topInquiredProperties = $activeProperties->sortByDesc('inquiries_count');

        // Calendar data for inquiry trends
        $calendarData = $this->getCalendarData();

        // Calculate Performance Highlights
        $performanceHighlights = $this->getPerformanceHighlights($allProperties, $subdivisions);
        $propertyAnalyticsTable = $this->getPropertyAnalyticsTable($allProperties);
        $inquiryTrendInsight = $this->getTrendInsight($performanceHighlights['inquiry_trend']['change']);
        $conversionTrendInsight = $this->getTrendInsight($performanceHighlights['conversion_rate']['change']);
        $developerPerformanceAnalytics = $this->getDeveloperPerformanceAnalytics($developers);
        $locationInsights = $this->getLocationInsights($subdivisions);

        return [
            'propertyAnalytics' => $allProperties, // All properties for comprehensive list
            'developerAnalytics' => $developers,
            'subdivisionAnalytics' => $subdivisions,
            'engagementChartData' => $engagementChartData,
            'inquiryTrendsData' => $inquiryTrendsData,
            'calendarData' => $calendarData,
            'mostViewedProperty' => $mostViewedProperty,
            'mostInquiredProperty' => $mostInquiredProperty,
            'bestConversionProperty' => $bestConversionProperty,
            'topInquiredProperties' => $topInquiredProperties,
            'performanceHighlights' => $performanceHighlights,
            'propertyAnalyticsTable' => $propertyAnalyticsTable,
            'inquiryTrendInsight' => $inquiryTrendInsight,
            'conversionTrendInsight' => $conversionTrendInsight,
            'developerPerformanceAnalytics' => $developerPerformanceAnalytics,
            'locationInsights' => $locationInsights,
            'highestConversionProperty' => $propertyAnalyticsTable->firstWhere('conversion_rate', $propertyAnalyticsTable->max('conversion_rate')),
            'underperformingHighlight' => $propertyAnalyticsTable
                ->filter(fn ($item) => $item['performance_status'] === 'underperforming')
                ->sortByDesc('views')
                ->first(),
        ];
    }

    private function getInquiryTrendsData()
    {
        $dates = [];
        $counts = [];
        
        // Get inquiries for the last 7 days
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $count = Inquiry::whereDate('created_at', $date)->count();
            
            $dates[] = Carbon::parse($date)->format('M j');
            $counts[] = $count;
        }
        
        return [
            'dates' => $dates,
            'counts' => $counts
        ];
    }

    private function getCalendarData()
    {
        $calendarData = [];
        $currentMonth = Carbon::now();
        
        // Get inquiries for the current month
        $inquiries = Inquiry::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->get()
            ->groupBy(function($inquiry) {
                return Carbon::parse($inquiry->created_at)->format('Y-m-d');
            });

        // Generate calendar data for current month
        $daysInMonth = $currentMonth->daysInMonth;
        $firstDayOfMonth = $currentMonth->copy()->startOfMonth();
        $lastDayOfMonth = $currentMonth->copy()->endOfMonth();
        
        // Add empty days for the beginning of the month if needed
        $startDay = $firstDayOfMonth->dayOfWeek; // 0 = Sunday, 1 = Monday, etc.
        
        for ($i = 0; $i < $startDay; $i++) {
            $calendarData[] = [
                'date' => null,
                'inquiries' => 0,
                'isCurrentMonth' => false,
                'isToday' => false,
                'isPast' => true
            ];
        }
        
        // Add days of the month
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = $currentMonth->copy()->day($day);
            $dateString = $date->format('Y-m-d');
            $inquiryCount = isset($inquiries[$dateString]) ? $inquiries[$dateString]->count() : 0;
            
            $calendarData[] = [
                'date' => $date,
                'inquiries' => $inquiryCount,
                'isCurrentMonth' => true,
                'isToday' => $date->isToday(),
                'isPast' => $date->isPast() && !$date->isToday()
            ];
        }
        
        return $calendarData;
    }

    private function getPerformanceHighlights($allProperties, $subdivisions)
    {
        // 1. Top Performing Location (based on highest avg inquiries per property)
        $locationStats = $subdivisions->map(function($subdivision) {
            $properties = $subdivision->properties;
            $totalInquiries = $properties->sum('inquiries_count');
            $propertyCount = $properties->count();
            $avgInquiries = $propertyCount > 0 ? $totalInquiries / $propertyCount : 0;
            
            return [
                'location' => $subdivision->location,
                'avg_inquiries' => $avgInquiries,
                'total_inquiries' => $totalInquiries,
                'property_count' => $propertyCount
            ];
        })->sortByDesc('avg_inquiries');

        $topLocation = $locationStats->first();
        $topLocationName = $topLocation ? $topLocation['location'] : 'No data available';
        $topLocationAvg = $topLocation ? round($topLocation['avg_inquiries'], 1) : 0;

        // 2. Inquiry Conversion Rate (best conversion rate from views to inquiries)
        $bestConversionRate = 0;
        $conversionProperty = null;
        
        foreach ($allProperties as $property) {
            if ($property->views_count > 0) {
                $conversionRate = ($property->inquiries_count / $property->views_count) * 100;
                if ($conversionRate > $bestConversionRate) {
                    $bestConversionRate = $conversionRate;
                    $conversionProperty = $property;
                }
            }
        }

        // Calculate month-over-month change
        $currentMonth = Carbon::now();
        $lastMonth = Carbon::now()->subMonth();
        
        $currentMonthInquiries = Inquiry::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->count();
            
        $lastMonthInquiries = Inquiry::whereYear('created_at', $lastMonth->year)
            ->whereMonth('created_at', $lastMonth->month)
            ->count();
            
        $conversionRateChange = 0;
        if ($lastMonthInquiries > 0) {
            $conversionRateChange = (($currentMonthInquiries - $lastMonthInquiries) / $lastMonthInquiries) * 100;
        }

        $inquiryTrendChange = 0;
        if ($lastMonthInquiries > 0) {
            $inquiryTrendChange = (($currentMonthInquiries - $lastMonthInquiries) / $lastMonthInquiries) * 100;
        }

        // 3. Peak Activity Time (based on inquiry creation times)
        $inquiries = Inquiry::selectRaw("DATE_FORMAT(created_at, '%H') as hour, COUNT(*) as count")
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('hour')
            ->orderBy('count', 'desc')
            ->get();

        $peakHour = $inquiries->first();
        $peakTime = $peakHour ? $this->formatHourRange($peakHour->hour) : '2PM - 5PM';

        return [
            'top_location' => [
                'name' => $topLocationName,
                'avg_inquiries' => $topLocationAvg,
                'description' => 'Highest avg inquiries per property'
            ],
            'conversion_rate' => [
                'rate' => round($bestConversionRate, 1),
                'change' => round($conversionRateChange, 1),
                'description' => $conversionRateChange >= 0 ? '↑ ' . round($conversionRateChange, 1) . '% from last month' : '↓ ' . abs(round($conversionRateChange, 1)) . '% from last month'
            ],
            'inquiry_trend' => [
                'change' => round($inquiryTrendChange, 1),
                'description' => $inquiryTrendChange >= 0 ? '↑ ' . round($inquiryTrendChange, 1) . '% from last month' : '↓ ' . abs(round($inquiryTrendChange, 1)) . '% from last month',
            ],
            'peak_activity' => [
                'time' => $peakTime,
                'description' => 'Daily search patterns'
            ]
        ];
    }

    private function getPropertyAnalyticsTable($allProperties)
    {
        return $allProperties
            ->map(function ($property) {
                $views = (int) ($property->views_count ?? 0);
                $inquiries = (int) ($property->inquiries_count ?? 0);
                $conversionRate = $views > 0 ? round(($inquiries / $views) * 100, 2) : 0.0;

                $status = 'average';
                if ($conversionRate >= 15 || ($inquiries >= 5 && $views >= 20)) {
                    $status = 'top';
                } elseif ($views >= 30 && $inquiries <= 2) {
                    $status = 'underperforming';
                }

                return [
                    'property' => $property,
                    'property_name' => $property->house_model_name ?? $property->title ?? 'Property',
                    'views' => $views,
                    'inquiries' => $inquiries,
                    'conversion_rate' => $conversionRate,
                    'performance_status' => $status,
                ];
            })
            ->sortByDesc('conversion_rate')
            ->take(10)
            ->values();
    }

    private function getTrendInsight($change)
    {
        if ($change > 0) {
            return 'Demand is increasing';
        }
        if ($change < 0) {
            return 'Demand is declining';
        }
        return 'Demand is stable';
    }

    private function getDeveloperPerformanceAnalytics($developers)
    {
        return $developers
            ->map(function ($developer) {
                $totalViews = (int) ($developer->total_views ?? 0);
                $totalInquiries = (int) ($developer->total_inquiries ?? 0);
                $totalProperties = (int) ($developer->properties_count ?? 0);
                $avgConversion = $totalViews > 0 ? round(($totalInquiries / $totalViews) * 100, 2) : 0.0;

                $status = 'average';
                if ($avgConversion >= 12 || ($totalInquiries >= 10 && $totalProperties >= 2)) {
                    $status = 'top';
                } elseif ($totalProperties >= 3 && $avgConversion < 4) {
                    $status = 'underperforming';
                }

                return [
                    'developer_name' => $developer->name,
                    'total_properties' => $totalProperties,
                    'total_views' => $totalViews,
                    'total_inquiries' => $totalInquiries,
                    'avg_conversion_rate' => $avgConversion,
                    'performance_status' => $status,
                ];
            })
            ->sortByDesc('avg_conversion_rate')
            ->take(10)
            ->values();
    }

    private function getLocationInsights($subdivisions)
    {
        $currentMonth = Carbon::now();
        $lastMonth = Carbon::now()->subMonth();

        return $subdivisions
            ->map(function ($subdivision) use ($currentMonth, $lastMonth) {
                $properties = $subdivision->properties;
                $totalProperties = (int) ($subdivision->properties_count ?? $properties->count());
                $totalViews = (int) ($subdivision->total_views ?? 0);
                $totalInquiries = (int) ($subdivision->total_inquiries ?? 0);
                $avgConversion = $totalViews > 0 ? round(($totalInquiries / $totalViews) * 100, 2) : 0.0;

                $propertyIds = $properties->pluck('id')->filter()->values();
                $currentCount = 0;
                $lastCount = 0;
                if ($propertyIds->isNotEmpty()) {
                    $currentCount = Inquiry::whereIn('property_id', $propertyIds)
                        ->whereYear('created_at', $currentMonth->year)
                        ->whereMonth('created_at', $currentMonth->month)
                        ->count();
                    $lastCount = Inquiry::whereIn('property_id', $propertyIds)
                        ->whereYear('created_at', $lastMonth->year)
                        ->whereMonth('created_at', $lastMonth->month)
                        ->count();
                }

                $trendPercent = 0.0;
                if ($lastCount > 0) {
                    $trendPercent = round((($currentCount - $lastCount) / $lastCount) * 100, 2);
                } elseif ($currentCount > 0) {
                    $trendPercent = 100.0;
                }

                $insight = '➖ Average';
                $insightText = 'Market is relatively stable.';
                if ($avgConversion >= 12 && $trendPercent > 0) {
                    $insight = '🔥 High demand area';
                    $insightText = 'Strong conversion and growing inquiry trend.';
                } elseif ($totalViews >= 50 && $avgConversion < 5) {
                    $insight = '⚠️ High interest but low engagement';
                    $insightText = 'Many views, but inquiry intent is weak.';
                } elseif ($trendPercent < 0) {
                    $insight = '📉 Decreasing demand';
                    $insightText = 'Inquiries are trending downward this month.';
                }

                return [
                    'name' => $subdivision->subdivision_name ?? $subdivision->location ?? 'Unknown',
                    'location' => $subdivision->location ?? 'N/A',
                    'total_properties' => $totalProperties,
                    'total_views' => $totalViews,
                    'total_inquiries' => $totalInquiries,
                    'avg_conversion_rate' => $avgConversion,
                    'inquiry_trend' => $trendPercent,
                    'insight_label' => $insight,
                    'insight_text' => $insightText,
                ];
            })
            ->sortByDesc('avg_conversion_rate')
            ->take(10)
            ->values();
    }

    private function formatHourRange($hour)
    {
        $hour = (int) $hour;
        $startHour = $hour;
        $endHour = $hour + 3; // 3-hour range
        
        $formatHour = function($h) {
            if ($h == 0) return '12AM';
            if ($h < 12) return $h . 'AM';
            if ($h == 12) return '12PM';
            return ($h - 12) . 'PM';
        };
        
        return $formatHour($startHour) . ' - ' . $formatHour($endHour);
    }
}