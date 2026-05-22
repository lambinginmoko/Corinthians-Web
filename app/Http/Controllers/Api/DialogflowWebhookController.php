<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Subdivision;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DialogflowWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $payload    = $request->all();
            $intent     = data_get($payload, 'queryResult.intent.displayName');
            $parameters = (array) data_get($payload, 'queryResult.parameters', []);
            $queryText  = (string) data_get($payload, 'queryResult.queryText', '');
            $session    = (string) data_get($payload, 'session', '');
            $sessionId  = $this->extractSessionId($session)
                ?: (string) data_get($payload, 'queryResult.outputContexts.0.name', '');

            $normalizedQuery = $this->normalizeUserText($queryText);

            // If Dialogflow returns Default Fallback / no intent, detect locally.
            $isFallback = empty($intent)
                || $intent === 'Default Fallback Intent'
                || $intent === 'Default Welcome Intent';

            if ($isFallback) {
                $intent = $this->detectIntentFromText($normalizedQuery) ?? $intent;
            }

            // If user is clearly trying to schedule ("magtour", "visit", etc),
            // prefer schedule flow even if Dialogflow tagged it as property_search.
            if ($intent === 'property_search') {
                $scheduleIntent = $this->detectIntentFromText($normalizedQuery) === 'schedule_visit';
                if ($scheduleIntent) {
                    $intent = 'schedule_visit';
                }
            }

            // For property_search: always run local extraction and merge into
            // parameters before dispatch
            if ($intent === 'property_search') {
                $localCity = $this->extractLocationFromMessage($normalizedQuery);
                if ($localCity !== null && empty($this->stringParam($parameters, 'geo-city'))) {
                    $parameters['geo-city'] = $localCity;
                }
                
                $localSubdivision = $this->detectSubdivisionFromMessage($normalizedQuery);
                if ($localSubdivision !== null && empty($this->stringParam($parameters, 'subdivision'))) {
                    $parameters['subdivision'] = $localSubdivision;
                }

                $localBudget = $this->extractBudgetFromMessage($normalizedQuery);
                if ($localBudget['max'] !== null && $this->numericParam($parameters, 'price_max') === null) {
                    $parameters['price_max'] = $localBudget['max'];
                }
                if ($localBudget['min'] !== null && $this->numericParam($parameters, 'price_min') === null) {
                    $parameters['price_min'] = $localBudget['min'];
                }
            }

            $response = match ($intent) {
                'property_search'         => $this->handlePropertySearch($parameters, $queryText, $sessionId),
                'schedule_visit'          => $this->handleScheduleVisit($parameters, $queryText, $sessionId),
                'schedule_visit_followup' => $this->handleScheduleVisit($parameters, $queryText, $sessionId),
                default => [
                    'message' => "I can help you search for properties or schedule a viewing. What are you looking for?",
                    'payload' => ['action' => 'none'],
                ],
            };

            return response()->json([
                'fulfillmentText' => $response['message'],
                'payload'         => $response['payload'],
            ]);
        } catch (\Throwable $e) {
            \Log::error('Dialogflow webhook error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'fulfillmentText' => 'Sorry, I encountered an error. Please try again.',
                'payload' => ['action' => 'none'],
            ], 500);
        }
    }

    // -------------------------------------------------------------------------
    // LOCAL INTENT DETECTION
    // -------------------------------------------------------------------------

    private function detectIntentFromText(string $normalizedText): ?string
{
    // Check for schedule intent keywords
    $scheduleKeywords = [
        'schedule', 'visit', 'viewing', 'book', 'appointment',
        'mag-schedule', 'magpa-schedule', 'gusto mag-visit',
        'pumunta', 'puntahan', 'bisita', 'magtour', 'tour',
        'book a viewing', 'set an appointment', 'site visit',
    ];
    
    $hasScheduleKeyword = false;
    foreach ($scheduleKeywords as $kw) {
        if (str_contains($normalizedText, $kw)) {
            $hasScheduleKeyword = true;
            break;
        }
    }

    // Check for property search keywords
    $searchKeywords = [
        'property', 'properties', 'house', 'home', 'bahay', 'condo',
        'lot', 'subdivision', 'looking for', 'find', 'search',
        'hanap', 'naghahanap', 'gusto', 'pwede', 'meron', 'may bahay',
        'budget', 'presyo', 'price', 'mga property', 'may property',
    ];
    
    $hasSearchKeyword = false;
    foreach ($searchKeywords as $kw) {
        if (str_contains($normalizedText, $kw)) {
            $hasSearchKeyword = true;
            break;
        }
    }

    // If we have schedule keywords AND search keywords, determine primary intent
    if ($hasScheduleKeyword && $hasSearchKeyword) {
        // Check if it's clearly a schedule request with structure like "book a visit for..."
        if (preg_match('/\b(schedule|book|set)\b.*\b(for|to|a|an)\b/u', $normalizedText)) {
            return 'schedule_visit';
        }
        
        // If location or budget is explicitly mentioned, it's likely a property search
        if ($this->extractLocationFromMessage($normalizedText) !== null || 
            $this->extractBudgetFromMessage($normalizedText)['max'] !== null) {
            return 'property_search';
        }
        
        // Default to schedule if both keywords present but no clear context
        return 'schedule_visit';
    }

    // Only schedule keywords → schedule visit
    if ($hasScheduleKeyword) {
        return 'schedule_visit';
    }

    // Only search keywords → property search
    if ($hasSearchKeyword) {
        return 'property_search';
    }

    // Check if the message contains any known location or subdivision
    if ($this->extractLocationFromMessage($normalizedText) !== null || 
        $this->detectSubdivisionFromMessage($normalizedText) !== null) {
        return 'property_search';
    }

    // Bare number >= 6 digits → treat as budget (property search)
    if (preg_match('/\b\d{6,}\b/', $normalizedText)) {
        return 'property_search';
    }

    return null;
}

    // -------------------------------------------------------------------------
    // LOCATION EXTRACTION
    // -------------------------------------------------------------------------

    private function extractLocationFromMessage(string $normalizedText): ?string
    {
        if ($normalizedText === '') {
            return null;
        }

        $locationIndex = Cache::remember('chatbot:locations_index_v3', now()->addMinutes(10), function () {
            $rawLocations = Subdivision::query()
                ->select('location')
                ->whereNotNull('location')
                ->where('location', '!=', '')
                ->distinct()
                ->pluck('location')
                ->filter(fn ($v) => is_string($v) && trim($v) !== '')
                ->values()
                ->all();

            $index = [];
            foreach ($rawLocations as $loc) {
                $parts = array_map('trim', explode(',', (string) $loc));
                foreach ($parts as $part) {
                    if ($part !== '') {
                        $normalized = mb_strtolower($part);
                        if (!isset($index[$normalized])) {
                            $index[$normalized] = $part;
                        }
                    }
                }
            }

            uksort($index, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
            return $index;
        });

        $subdivisionIndex = $this->getSubdivisionIndex();
        
        $words = explode(' ', $normalizedText);
        
        for ($len = min(3, count($words)); $len >= 1; $len--) {
            for ($i = 0; $i <= count($words) - $len; $i++) {
                $phrase = implode(' ', array_slice($words, $i, $len));
                
                if (isset($subdivisionIndex[mb_strtolower($phrase)])) {
                    continue;
                }
                
                foreach ($locationIndex as $normalizedLocation => $originalLocation) {
                    if ($phrase === $normalizedLocation || 
                        str_contains($phrase, $normalizedLocation) ||
                        str_contains($normalizedLocation, $phrase)) {
                        return $this->titleCase($originalLocation);
                    }
                }
            }
        }

        if (preg_match('/\b(in|sa|within|near|around)\s+([a-z\s]+?)(?:$|\s+(?:with|for|budget|price|and|or))/u', $normalizedText, $matches)) {
            $mentionedLocation = trim($matches[2]);
            
            if (isset($subdivisionIndex[mb_strtolower($mentionedLocation)])) {
                return null;
            }
            
            foreach ($locationIndex as $normalizedLocation => $originalLocation) {
                if ($mentionedLocation === $normalizedLocation || 
                    str_contains($normalizedLocation, $mentionedLocation)) {
                    return $this->titleCase($originalLocation);
                }
            }
            
            if (!$this->isSubdivisionName($mentionedLocation)) {
                return $this->titleCase($mentionedLocation);
            }
        }

        return null;
    }

    private function getSubdivisionIndex(): array
    {
        return Cache::remember('chatbot:subdivision_lookup_index', now()->addMinutes(10), function () {
            $index = [];
            $subdivisions = Subdivision::query()
                ->select(['subdivision_name', 'developer_name'])
                ->whereNotNull('subdivision_name')
                ->where('subdivision_name', '!=', '')
                ->get();
            
            foreach ($subdivisions as $sub) {
                $name = mb_strtolower(trim($sub->subdivision_name));
                if ($name !== '') {
                    $index[$name] = true;
                }
                if ($sub->developer_name) {
                    $devName = mb_strtolower(trim($sub->developer_name));
                    if ($devName !== '') {
                        $index[$devName] = true;
                    }
                }
            }
            
            return $index;
        });
    }

    private function isSubdivisionName(string $text): bool
    {
        $index = $this->getSubdivisionIndex();
        return isset($index[mb_strtolower($text)]);
    }

    private function titleCase(string $text): string
    {
        $text = trim($text);
        if ($text === '') {
            return $text;
        }

        $words = explode(' ', $text);
        $result = array_map(function ($word) {
            $word = trim($word);
            if ($word === '') {
                return '';
            }
            
            $lower = mb_strtolower($word);
            
            $specialCases = [
                'brgy.' => 'Brgy.',
                'brgy' => 'Brgy.',
                'barangay' => 'Barangay',
                'san' => 'San',
                'sta.' => 'Sta.',
                'sta' => 'Sta.',
                'del' => 'Del',
                'de' => 'De',
                'la' => 'La',
                'las' => 'Las',
                'los' => 'Los',
            ];
            
            if (isset($specialCases[$lower])) {
                return $specialCases[$lower];
            }
            
            if (preg_match('/^[IVX]+$/i', $word)) {
                return strtoupper($word);
            }
            
            return ucfirst($lower);
        }, $words);
        
        return implode(' ', $result);
    }

    // -------------------------------------------------------------------------
    // PROPERTY SEARCH
    // -------------------------------------------------------------------------

    private function handlePropertySearch(array $parameters, string $queryText, string $sessionId): array
    {
        $city        = $this->stringParam($parameters, 'geo-city');
        $subdivision = $this->stringParam($parameters, 'subdivision');
        $priceMin    = $this->numericParam($parameters, 'price_min');
        $priceMax    = $this->numericParam($parameters, 'price_max');

        $normalizedQuery     = $this->normalizeUserText($queryText);
        $detectedSubdivision = $this->detectSubdivisionFromMessage($normalizedQuery);
        $detectedBudget      = $this->extractBudgetFromMessage($normalizedQuery);

        $stateKey = $this->propertySearchStateKey($sessionId);
        $state    = Cache::get($stateKey, []);

        $incomingCity        = $city ?? $this->extractLocationFromMessage($normalizedQuery);
        $incomingSubdivision = $subdivision ?? $detectedSubdivision ?? null;

        $userMentionedLocation = $this->detectLocationMention($normalizedQuery);

        $locationChanged = (
            ($incomingCity !== null && $incomingCity !== ($state['location'] ?? null))
            || ($incomingSubdivision !== null && $incomingSubdivision !== ($state['subdivision'] ?? null))
            || ($userMentionedLocation && $incomingCity === null && 
                !empty($state['location']) && 
                !$this->isLocationMatch($normalizedQuery, $state['location']))
        );

        if ($locationChanged) {
            $city        = $incomingCity;
            $subdivision = $incomingSubdivision;
            $priceMin    = $priceMin ?? ($detectedBudget['min'] ?? null);
            $priceMax    = $priceMax ?? ($detectedBudget['max'] ?? null);
        } else {
            $city        = $city        ?? ($state['location']    ?? null);
            $subdivision = $subdivision ?? $detectedSubdivision   ?? ($state['subdivision'] ?? null);
            $priceMin    = $priceMin    ?? ($detectedBudget['min'] ?? null) ?? ($state['price_min'] ?? null);
            $priceMax    = $priceMax    ?? ($detectedBudget['max'] ?? null) ?? ($state['price_max'] ?? null);
        }

        $searchPayload = [
            'action'       => 'search',
            'filters'      => [
                'location'    => $city,
                'subdivision' => $subdivision,
                'price_min'   => $priceMin,
                'price_max'   => $priceMax,
            ],
            'property_ids' => [],
        ];

        $hasAnyFilter = ($city !== null) || ($subdivision !== null)
            || ($priceMin !== null) || ($priceMax !== null);

        if (!$hasAnyFilter) {
            Cache::put($stateKey, [], now()->addMinutes(30));
            return [
                'message' => "What kind of property are you looking for? You can tell me a location, subdivision name, or your budget.",
                'payload' => $searchPayload,
            ];
        }

        $query = Property::query()
            ->with(['subdivision', 'subdivision.developer'])
            ->where('status', 'active');

        if ($city !== null) {
            $cityLower = strtolower($city);
            $query->whereHas('subdivision', function ($q) use ($cityLower) {
                $q->where('location', 'like', '%' . $cityLower . '%')
                  ->orWhere('location', 'like', '%' . ucfirst($cityLower) . '%')
                  ->orWhere('location', 'like', '%' . strtoupper($cityLower) . '%');
            });
        }

        if ($subdivision !== null) {
            $subLower = strtolower($subdivision);
            $query->whereHas('subdivision', function ($q) use ($subLower) {
                $q->where('subdivision_name', 'like', '%' . $subLower . '%')
                  ->orWhere('subdivision_name', 'like', '%' . ucfirst($subLower) . '%')
                  ->orWhere('subdivision_name', 'like', '%' . strtoupper($subLower) . '%')
                  ->orWhere('developer_name', 'like', '%' . $subLower . '%')
                  ->orWhere('developer_name', 'like', '%' . ucfirst($subLower) . '%')
                  ->orWhere('developer_name', 'like', '%' . strtoupper($subLower) . '%')
                  ->orWhereHas('developer', function ($dq) use ($subLower) {
                      $dq->where('name', 'like', '%' . $subLower . '%')
                         ->orWhere('name', 'like', '%' . ucfirst($subLower) . '%')
                         ->orWhere('name', 'like', '%' . strtoupper($subLower) . '%');
                  });
            });
        }

        if ($priceMin !== null) $query->where('price', '>=', $priceMin);
        if ($priceMax !== null) $query->where('price', '<=', $priceMax);

        $results = $query->orderBy('price')->limit(5)->get();

        Cache::put($stateKey, [
            'location'    => $city,
            'subdivision' => $subdivision,
            'price_min'   => $priceMin,
            'price_max'   => $priceMax,
            'updated_at'  => now()->toIso8601String(),
        ], now()->addMinutes(30));

        if ($results->isEmpty()) {
            $hint = '';
            if ($subdivision !== null) {
                $hint = "in {$subdivision}";
            } elseif ($city !== null) {
                $hint = "in {$city}";
            }

            return [
                'message' => "No active properties found {$hint}. Try a different location, subdivision, or budget.",
                'payload' => $searchPayload,
            ];
        }

        $searchPayload['property_ids'] = $results->pluck('id')
            ->map(fn ($v) => (int) $v)->values()->all();

        if ($subdivision !== null) {
            $intro = "Here are properties in {$subdivision}:";
        } elseif ($city !== null) {
            $intro = "Here are properties in {$city}:";
        } else {
            $intro = "Here are some properties you might like:";
        }

        $missingPrompts = [];
        if ($city === null && $subdivision === null) {
            $missingPrompts[] = "which city or subdivision you prefer";
        }
        if ($priceMin === null && $priceMax === null) {
            $missingPrompts[] = "your budget";
        }
        
        if (!empty($missingPrompts)) {
            $intro .= " To narrow it down, could you also share " . $this->joinNatural($missingPrompts) . "?";
        }

        return [
            'message' => $intro,
            'payload' => $searchPayload,
        ];
    }

    private function detectLocationMention(string $normalizedText): bool
    {
        $patterns = [
            '/\b(in|sa|within|near|around)\s+\w+/u',
            '/\b(do you have|meron|may|mayroon).+(in|sa)\s+\w+/u',
            '/\b(looking for|hanap|naghahanap).+(in|sa)\s+\w+/u',
            '/\b(properties|property|bahay|house).+(in|sa)\s+\w+/u',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $normalizedText)) {
                return true;
            }
        }
        
        return false;
    }

    private function isLocationMatch(string $query, string $location): bool
    {
        return str_contains(mb_strtolower($query), mb_strtolower($location));
    }

    // -------------------------------------------------------------------------
    // SCHEDULE VISIT
    // -------------------------------------------------------------------------

    private function handleScheduleVisit(array $parameters, string $queryText = '', string $sessionId = ''): array
    {
        $normalizedQuery = $this->normalizeUserText($queryText);
        $isFreshSchedule = $this->isFreshScheduleRequest($normalizedQuery);
        
        $stateKey = $this->scheduleVisitStateKey($sessionId);
        
        if ($isFreshSchedule) {
            Cache::forget($stateKey);
        }
        
        $state = Cache::get($stateKey, []);

        $schedulePayload = [
            'action'   => 'schedule',
            'schedule' => ['date' => null, 'time' => null, 'datetime' => null],
        ];

        $dateRaw = $parameters['date'] ?? null;
        $timeRaw = $parameters['time'] ?? null;

        $date = $this->parseDialogflowDate($dateRaw);
        $time = $this->parseDialogflowTime($timeRaw);

        // FIXED: Always try to parse date/time from raw text first
        [$parsedDate, $parsedTime] = $this->parseDateTimeFromRawText($normalizedQuery);
        
        // Use Dialogflow values first, fall back to parsed values
        $date = $date ?? $parsedDate;
        $time = $time ?? $parsedTime;

        // Only merge from state if not a fresh schedule AND we don't have values
        if (!$isFreshSchedule) {
            if ($date === null && !empty($state['date'])) {
                try { $date = Carbon::parse((string) $state['date'])->startOfDay(); } catch (\Throwable) {}
            }
            if ($time === null && !empty($state['time'])) {
                try { $time = Carbon::parse((string) $state['time']); } catch (\Throwable) {}
            }
        }

        if (!$date) {
            Cache::put($stateKey, array_merge($state, [
                'updated_at' => now()->toIso8601String(),
            ]), now()->addMinutes(30));
            return [
                'message' => "What date would you like to schedule your visit? (e.g. May 10, next Monday)",
                'payload' => $schedulePayload,
            ];
        }
        $schedulePayload['schedule']['date'] = $date->format('Y-m-d');

        if (!$time) {
            Cache::put($stateKey, array_merge($state, [
                'date' => $date->format('Y-m-d'),
                'updated_at' => now()->toIso8601String(),
            ]), now()->addMinutes(30));
            return [
                'message' => "What time would you like? We're available from 9 AM to 2 PM.",
                'payload' => $schedulePayload,
            ];
        }

        $today = Carbon::today();
        if ($date->copy()->startOfDay()->lt($today)) {
            Cache::forget($stateKey);
            return [
                'message' => "That date has already passed. Please choose a date starting from today.",
                'payload' => $schedulePayload,
            ];
        }

        $scheduledAt = $date->copy()->setTimeFrom($time);

        if ($scheduledAt->hour === 0 && $scheduledAt->minute === 0) {
            Cache::put($stateKey, array_merge($state, [
                'date' => $date->format('Y-m-d'),
                'updated_at' => now()->toIso8601String(),
            ]), now()->addMinutes(30));
            return [
                'message' => "What time would you like? We're available from 9 AM to 2 PM.",
                'payload' => $schedulePayload,
            ];
        }

        $schedulePayload['schedule']['time']     = $scheduledAt->format('H:i');
        $schedulePayload['schedule']['datetime'] = $scheduledAt->toIso8601String();

        $start = $date->copy()->setTime(9, 0);
        $end   = $date->copy()->setTime(14, 0);
        if ($scheduledAt->lt($start) || $scheduledAt->gt($end)) {
            Cache::put($stateKey, array_merge($state, [
                'date' => $date->format('Y-m-d'),
                'updated_at' => now()->toIso8601String(),
            ]), now()->addMinutes(30));
            return [
                'message' => "Please choose a time between 9 AM and 2 PM only.",
                'payload' => $schedulePayload,
            ];
        }

        $propertyId   = $this->numericParam($parameters, 'property_id');
        $propertyName = $this->stringParam($parameters, 'property_name');

        if (!$isFreshSchedule) {
            if ($propertyId === null && isset($state['property_id']) && is_numeric($state['property_id'])) {
                $propertyId = (float) $state['property_id'];
            }
            if ($propertyName === null && isset($state['property_name']) && is_string($state['property_name'])) {
                $propertyName = trim($state['property_name']) ?: null;
            }
        }

        if ($propertyId === null && $propertyName === null) {
            $newState = array_merge($state, [
                'date' => $date->format('Y-m-d'),
                'time' => $scheduledAt->format('H:i'),
                'updated_at' => now()->toIso8601String(),
            ]);
            unset($newState['property_id'], $newState['property_name']);
            
            Cache::put($stateKey, $newState, now()->addMinutes(30));
            return [
                'message' => "Which property would you like to visit? You can reply with a property ID or the model/subdivision name.",
                'payload' => $schedulePayload,
            ];
        }

        $property = null;
        if ($propertyId !== null) {
            $property = Property::query()->where('status', 'active')->find($propertyId);
            if (!$property) {
                Cache::forget($stateKey);
                return [
                    'message' => "I couldn't find an active property with ID {$propertyId}. Which property would you like to visit?",
                    'payload' => $schedulePayload,
                ];
            }
        } elseif ($propertyName !== null) {
            $matches = Property::query()
                ->with('subdivision')
                ->where('status', 'active')
                ->where('house_model_name', 'like', '%' . $propertyName . '%')
                ->limit(3)
                ->get();

            if ($matches->count() === 1) {
                $property = $matches->first();
            } elseif ($matches->count() > 1) {
                Cache::put($stateKey, array_merge($state, [
                    'date' => $date->format('Y-m-d'),
                    'time' => $scheduledAt->format('H:i'),
                    'property_name' => $propertyName,
                    'updated_at' => now()->toIso8601String(),
                ]), now()->addMinutes(30));
                $options = $matches->map(function ($p) {
                    $sub = $p->subdivision_name ?? ($p->subdivision->subdivision_name ?? 'Unknown subdivision');
                    return "{$p->house_model_name} (ID: {$p->id}, {$sub})";
                })->values()->all();
                return [
                    'message' => "Which property would you like to visit?\n- " . implode("\n- ", $options),
                    'payload' => $schedulePayload,
                ];
            } else {
                Cache::forget($stateKey);
                return [
                    'message' => "I couldn't find that property. Please share the property ID, or tell me the subdivision and model name.",
                    'payload' => $schedulePayload,
                ];
            }
        }

        $dateText = $scheduledAt->format('F j, Y');
        $timeText = $scheduledAt->format('g:i A');

        // Flow completed — clear state
        Cache::forget($stateKey);

        return [
            'message' => "Perfect! Your visit is scheduled for {$dateText} at {$timeText}. Redirecting you to the property page with your schedule pre-filled.",
            'payload' => [
                'action'        => 'redirect',
                'url'           => url("/properties/{$property->id}"),
                'schedule_date' => $scheduledAt->format('Y-m-d'),
                'schedule_time' => $scheduledAt->format('H:i'),
                'auto_fill'     => true,
                'property_id'   => $property->id,
            ],
        ];
    }

    private function isFreshScheduleRequest(string $normalizedText): bool
    {
        // Only trigger schedule if the intent is clearly about scheduling
        // Don't trigger for generic words that might appear in property search
        $freshKeywords = [
            'schedule', 'book a viewing', 'set an appointment',
            'mag-schedule', 'magpa-schedule', 'gusto mag-visit',
            'pumunta', 'puntahan', 'bisita', 'magtour', 'tour',
            'viewing', 'visit', 'site visit',
        ];
        
        // But also check it's not part of a property search query
        $searchPatterns = [
            '/\b(property|properties|house|bahay|home|condo|lot)\b.*\b(in|sa|near|around)\b/u',
            '/\b(hanap|naghahanap|looking for|find)\b/u',
            '/\b(magkano|how much|price|presyo|budget)\b/u',
        ];
        
        foreach ($searchPatterns as $pattern) {
            if (preg_match($pattern, $normalizedText)) {
                return false; // This is a property search, not a schedule request
            }
        }
        
        foreach ($freshKeywords as $kw) {
            if (str_contains($normalizedText, $kw)) {
                return true;
            }
        }
        
        return false;
    }

    // -------------------------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------------------------

    private function stringParam(array $parameters, string $key): ?string
    {
        $value = $parameters[$key] ?? null;
        if (is_array($value)) $value = $value['name'] ?? $value['value'] ?? null;
        if ($value === null) return null;
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    private function numericParam(array $parameters, string $key): ?float
    {
        $value = $parameters[$key] ?? null;
        if ($value === null || $value === '') return null;
        if (is_array($value)) $value = $value['amount'] ?? $value['value'] ?? null;
        if ($value === null || $value === '' || !is_numeric($value)) return null;
        return (float) $value;
    }

    private function parseDialogflowDate(mixed $dateRaw): ?Carbon
    {
        if ($dateRaw === null || $dateRaw === '') return null;
        if (is_array($dateRaw)) {
            $dateRaw = $dateRaw['startDate'] ?? $dateRaw['date_time'] ?? $dateRaw['date'] ?? null;
        }
        if ($dateRaw === null || $dateRaw === '') return null;
        try { return Carbon::parse($dateRaw)->startOfDay(); } catch (\Throwable) { return null; }
    }

    private function parseDialogflowTime(mixed $timeRaw): ?Carbon
    {
        if ($timeRaw === null || $timeRaw === '') return null;
        if (is_array($timeRaw)) {
            $timeRaw = $timeRaw['hours'] ?? $timeRaw['time'] ?? $timeRaw['value'] ?? null;
        }
        if ($timeRaw === null || $timeRaw === '') return null;
        if (is_string($timeRaw) && preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $timeRaw)) {
            $fmt = substr_count($timeRaw, ':') === 2 ? 'H:i:s' : 'H:i';
            try { return Carbon::createFromFormat($fmt, $timeRaw); } catch (\Throwable) {}
        }
        try { return Carbon::parse((string) $timeRaw); } catch (\Throwable) { return null; }
    }

    /**
     * FIXED: Better date/time parsing from raw text
     * Handles: "may 10, 10am", "may 10 at 10am", "tomorrow 2pm", etc.
     */
    private function parseDateTimeFromRawText(string $text): array
    {
        $date = null;
        $time = null;

        // Extract time with various formats
        // "10am", "10:00am", "10 am", "10:00 am", "2pm", etc.
        if (preg_match('/\b(\d{1,2})(?::(\d{2}))?\s*(am|pm)\b/i', $text, $m)) {
            $hour   = (int) $m[1];
            $minute = isset($m[2]) && $m[2] !== '' ? (int) $m[2] : 0;
            $period = strtolower($m[3]);
            if ($period === 'pm' && $hour < 12) $hour += 12;
            if ($period === 'am' && $hour === 12) $hour = 0;
            try { $time = Carbon::createFromTime($hour, $minute, 0); } catch (\Throwable) {}
        } 
        // "10:00", "14:30"
        elseif (preg_match('/\b(\d{1,2}):(\d{2})\b/', $text, $m)) {
            $h = (int) $m[1];
            // If hour > 12, assume 24-hour format
            if ($h >= 13) {
                try { $time = Carbon::createFromTime($h, (int) $m[2], 0); } catch (\Throwable) {}
            } else {
                // Could be AM or PM, default to AM for now
                try { $time = Carbon::createFromTime($h, (int) $m[2], 0); } catch (\Throwable) {}
            }
        }

        // Remove time parts from text to clean up for date parsing
        $cleanText = preg_replace('/\b\d{1,2}(?::\d{2})?\s*(?:am|pm)\b/i', '', $text);
        $cleanText = preg_replace('/\bat\b/i', '', $cleanText);
        $cleanText = preg_replace('/,/', '', $cleanText);
        $cleanText = preg_replace('/\s+/', ' ', $cleanText);
        $cleanText = trim($cleanText);

        // Parse date
        if (preg_match('/\b(bukas|tomorrow)\b/i', $cleanText)) {
            $date = Carbon::tomorrow()->startOfDay();
        } elseif (preg_match('/\b(today|ngayon)\b/i', $cleanText)) {
            $date = Carbon::today();
        } elseif (preg_match('/\b(next\s+(monday|tuesday|wednesday|thursday|friday|saturday|sunday))\b/i', $cleanText, $m)) {
            try { $date = Carbon::parse($m[1])->startOfDay(); } catch (\Throwable) {}
        } elseif (preg_match('/\b(jan(?:uary)?|feb(?:ruary)?|mar(?:ch)?|apr(?:il)?|may|jun(?:e)?|jul(?:y)?|aug(?:ust)?|sep(?:tember)?|oct(?:ober)?|nov(?:ember)?|dec(?:ember)?)\s+\d{1,2}(?:st|nd|rd|th)?\b/i', $cleanText)) {
            // "may 10", "march 15th", etc.
            try { $date = Carbon::parse($cleanText)->startOfDay(); } catch (\Throwable) {}
        } elseif (preg_match('/\b\d{1,2}\s+(jan(?:uary)?|feb(?:ruary)?|mar(?:ch)?|apr(?:il)?|may|jun(?:e)?|jul(?:y)?|aug(?:ust)?|sep(?:tember)?|oct(?:ober)?|nov(?:ember)?|dec(?:ember)?)\b/i', $cleanText)) {
            // "10 may", "15 march"
            try { $date = Carbon::parse($cleanText)->startOfDay(); } catch (\Throwable) {}
        } elseif (preg_match('/\b(monday|tuesday|wednesday|thursday|friday|saturday|sunday)\b/i', $cleanText)) {
            try { $date = Carbon::parse($cleanText)->startOfDay(); } catch (\Throwable) {}
        } elseif (preg_match('/\b\d{4}-\d{2}-\d{2}\b/', $cleanText)) {
            // YYYY-MM-DD format
            try { $date = Carbon::parse($cleanText)->startOfDay(); } catch (\Throwable) {}
        }

        return [$date, $time];
    }

    private function joinNatural(array $parts): string
    {
        $parts = array_values(array_filter(array_map('trim', $parts), fn ($p) => $p !== ''));
        $count = count($parts);
        if ($count === 0) return '';
        if ($count === 1) return $parts[0];
        if ($count === 2) return $parts[0] . ' and ' . $parts[1];
        $last = array_pop($parts);
        return implode(', ', $parts) . ', and ' . $last;
    }

    private function propertySearchStateKey(string $sessionId): string
    {
        $sessionId = trim($sessionId) ?: 'unknown';
        return 'chatbot:property_search:' . substr(sha1($sessionId), 0, 20);
    }

    private function scheduleVisitStateKey(string $sessionId): string
    {
        $sessionId = trim($sessionId) ?: 'unknown';
        return 'chatbot:schedule_visit:' . substr(sha1($sessionId), 0, 20);
    }

    private function extractSessionId(string $sessionPath): ?string
    {
        $sessionPath = trim($sessionPath);
        if ($sessionPath === '') return null;
        $parts = explode('/', $sessionPath);
        $idx   = array_search('sessions', $parts, true);
        if ($idx === false || !isset($parts[$idx + 1])) return null;
        return (string) $parts[$idx + 1];
    }

    private function normalizeUserText(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace_callback('/\b(\d+(?:\.\d+)?)\s*(m|million|k|thousand)\b/u', function ($m) {
            $mult = match (true) {
                $m[2] === 'm' || $m[2] === 'million'  => 1_000_000,
                $m[2] === 'k' || $m[2] === 'thousand' => 1_000,
                default => 1,
            };
            return (string) (int) round((float) $m[1] * $mult);
        }, $text);
        $text = preg_replace('/[^\p{L}\p{N}\s\-]/u', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', $text);
        return trim($text);
    }

    private function extractBudgetFromMessage(string $normalizedText): array
    {
        $min = null;
        $max = null;

        if (preg_match('/\b(under|below|max|budget|hanggang|hindi hihigit sa)\s+(\d{3,})\b/u', $normalizedText, $m)) {
            $max = (float) $m[2];
        }
        if (preg_match('/\b(from|minimum|min|simula|hindi bababa sa|at least)\s+(\d{3,})\b/u', $normalizedText, $m)) {
            $min = (float) $m[2];
        }
        if ($max === null && str_contains($normalizedText, 'budget') && preg_match('/\b(\d{6,})\b/u', $normalizedText, $m)) {
            $max = (float) $m[1];
        }
        if ($max === null && $min === null && preg_match('/^\s*(\d{6,})\s*$/', $normalizedText, $m)) {
            $max = (float) $m[1];
        }

        return ['min' => $min, 'max' => $max];
    }

    private function detectSubdivisionFromMessage(string $normalizedText): ?string
    {
        if ($normalizedText === '') return null;

        $index = Cache::remember('chatbot:subdivisions_index', now()->addMinutes(10), function () {
            return Subdivision::query()
                ->select(['subdivision_name', 'developer_name'])
                ->get()
                ->map(fn ($s) => array_values(array_unique(array_filter([
                    (string) $s->subdivision_name,
                    (string) $s->developer_name,
                ]))))
                ->flatten()
                ->filter(fn ($v) => is_string($v) && trim($v) !== '')
                ->values()
                ->all();
        });

        usort($index, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        foreach ($index as $name) {
            $needle = $this->normalizeUserText($name);
            if ($needle === '') continue;
            if (str_contains($normalizedText, $needle)) return $name;
        }

        return null;
    }
}