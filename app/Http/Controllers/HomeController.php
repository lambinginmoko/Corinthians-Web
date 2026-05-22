<?php

namespace App\Http\Controllers;

use App\Models\Property; // Import the Property model (used to fetch property data from DB)
use App\Models\Event; // Import the Event model
use App\Models\Developer; // Import Developer for homepage list
use App\Models\Subdivision; // Import Subdivision for search functionality
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the application's home page.
     */
    public function index()
    {
        // Fetch 6 active properties from the database
        // - "where('status', 'active')" ensures only properties marked active are shown
        // - "latest()" sorts them by most recently added/updated
        // - "take(6)" limits the result to 6 items (featured preview on homepage)
        $featuredProperties = Property::where('status', 'active')
                                    ->with(['images', 'subdivision'])
                                    ->latest()
                                    ->take(6)
                                    ->get();

        // Fetch active events for homepage display
        $events = Event::active()
                      ->ordered()
                      ->get();

        // Developers with total property count
        $developers = Developer::withCount('properties')->latest()->get();

        // Get subdivisions and locations for search form (same as properties.index)
        $subdivisions = Subdivision::orderBy('subdivision_name')->get();
        $locations = Subdivision::select('location')->distinct()->orderBy('location')->pluck('location');
        $recommendedProperties = $this->getRecommendedProperties();

        // Passes the data to the "welcome.blade.php" view
        return view('welcome', compact('featuredProperties', 'events', 'developers', 'subdivisions', 'locations', 'recommendedProperties'));
    }

    private function getRecommendedProperties()
    {
        $recentCutoff = Carbon::now()->subDays(30);

        $properties = Property::where('status', 'active')
            ->with(['images', 'subdivision'])
            ->withCount([
                'views',
                'inquiries',
                'inquiries as recent_inquiries_count' => function ($query) use ($recentCutoff) {
                    $query->where('created_at', '>=', $recentCutoff);
                },
            ])
            ->get()
            ->map(function ($property) {
                $conversionRate = ($property->views_count ?? 0) > 0
                    ? ($property->inquiries_count / $property->views_count) * 100
                    : 0;

                $badge = '⭐ Popular';
                $score = $property->views_count ?? 0;

                if (($property->recent_inquiries_count ?? 0) >= 3) {
                    $badge = '🔥 Trending';
                    $score = 1000 + $property->recent_inquiries_count;
                } elseif ($conversionRate >= 15) {
                    $badge = '📈 High Demand';
                    $score = 800 + $conversionRate;
                }

                $property->recommendation_badge = $badge;
                $property->recommendation_score = $score;

                return $property;
            })
            ->sortByDesc('recommendation_score')
            ->take(6)
            ->values();

        return $properties;
    }
}
