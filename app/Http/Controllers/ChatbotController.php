<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\Property;
use App\Helpers\ImageHelper;

class ChatbotController extends Controller
{
    const MAX_MESSAGE_LENGTH = 5000; // 5000 characters max for negotiation
    /**
     * Get FAQs for the chatbot
     */
    public function getFaqs(Request $request)
    {
        $query = trim((string) $request->input('q', ''));
        $faqsQuery = Faq::query()->orderBy('sort_order');
        if ($query !== '') {
            $faqsQuery->where(function ($q) use ($query) {
                // Only search within questions, not answers
                $q->where('question', 'like', "%{$query}%");
            });
        }
        $faqs = $faqsQuery->get();
        
        return response()->json([
            'success' => true,
            'data' => $faqs
        ]);
    }

    /**
     * Get properties with financing options
     */
    public function getPropertiesWithFinancing(Request $request)
    {
        $query = trim((string) $request->input('q', ''));
        $properties = Property::with(['subdivision', 'subdivision.developer'])
            ->where('status', 'active')
            ->when($query !== '', function ($q) use ($query) {
                $q->where(function ($qq) use ($query) {
                    $qq->where('house_model_name', 'like', "%{$query}%")
                       ->orWhere('address', 'like', "%{$query}%")
                       ->orWhereHas('subdivision', function ($sq) use ($query) {
                           $sq->where('subdivision_name', 'like', "%{$query}%")
                              ->orWhere('developer_name', 'like', "%{$query}%")
                              ->orWhere('location', 'like', "%{$query}%")
                              ->orWhereHas('developer', function ($dq) use ($query) {
                                  $dq->where('name', 'like', "%{$query}%");
                              });
                       });
                });
            })
            ->get()
            ->filter(function($property) {
                return method_exists($property, 'hasFinancingData') ? $property->hasFinancingData() : true;
            });

        return response()->json([
            'success' => true,
            'data' => $properties->values()
        ]);
    }

    /**
     * Get property card data by IDs (chatbot rich cards)
     * GET /api/chatbot/properties?ids=1,2,3
     */
    public function getPropertiesByIds(Request $request)
    {
        $idsRaw = (string) $request->query('ids', '');
        $ids = collect(explode(',', $idsRaw))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values()
            ->all();

        if (empty($ids)) {
            return response()->json([
                'success' => true,
                'data' => [],
            ]);
        }

        $properties = Property::query()
            ->with(['images', 'subdivision'])
            ->where('status', 'active')
            ->whereIn('id', $ids)
            ->get()
            // preserve incoming ID order
            ->sortBy(fn ($p) => array_search((int) $p->id, $ids, true))
            ->values();

        $data = $properties->map(function ($p) {
            $imagePath = optional($p->images->first())->path;
            $imageUrl = $imagePath ? ImageHelper::getImageUrl($imagePath) : null;
            $location = $p->location ?? optional($p->subdivision)->location;
            $subdivisionName = $p->subdivision_name ?? optional($p->subdivision)->subdivision_name;
            $price = $p->price;
            $priceFormatted = is_numeric($price) ? ('₱' . number_format((float) $price, 2)) : null;

            return [
                'id' => $p->id,
                // New keys requested by BUG 3
                'name' => $p->house_model_name,
                'subdivision' => $subdivisionName,
                'location' => $location,
                'price' => $price,
                'price_formatted' => $priceFormatted,
                'house_model_name' => $p->house_model_name,
                'subdivision_name' => $subdivisionName,
                'image_url' => $imageUrl,
                'url' => url("/properties/{$p->id}"),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Get specific property financing details
     */
    public function getPropertyFinancing($propertyId)
    {
        $property = Property::find($propertyId);
        
        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'Property not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $property->id,
                'house_model_name' => $property->house_model_name,
                'subdivision_name' => $property->subdivision_name,
                'total_contract_price' => $property->total_contract_price,
                'reservation_fee' => $property->reservation_fee,
                'net_downpayment' => $property->net_downpayment,
                'downpayment_terms' => $property->downpayment_terms,
                'loan_amount' => $property->loan_amount,
                'monthly_amortization' => $property->monthly_amortization,
                'required_income' => $property->required_income,
            ]
        ]);
    }

    /**
     * Handle inquiry redirect
     */
    public function handleInquiry($propertyId)
    {
        $property = Property::find($propertyId);
        
        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'Property not found'
            ], 404);
        }

        // Store property for form highlighting; clear any stale negotiation message
        session(['redirect_to_property' => $propertyId]);

        return response()->json([
            'success' => true,
            'message' => "Inquiry for {$property->house_model_name}",
            'redirect_url' => route('properties.show', $property) . '#inquire-form'
        ]);
    }

    /**
     * Handle negotiation redirect with validation and feedback
     */
    public function handleNegotiation(Request $request, $propertyId)
    {
        $property = Property::find($propertyId);
        
        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'Property not found'
            ], 404);
        }

        $negotiationMessage = (string) $request->input('message', '');
        $negotiationMessage = trim($negotiationMessage);

        if ($negotiationMessage === '') {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a negotiation message.'
            ], 400);
        }

        if (strlen($negotiationMessage) > self::MAX_MESSAGE_LENGTH) {
            return response()->json([
                'success' => false,
                'message' => 'Message is too long. Please limit to ' . number_format(self::MAX_MESSAGE_LENGTH) . ' characters or less.',
                'max_length' => self::MAX_MESSAGE_LENGTH,
                'current_length' => strlen($negotiationMessage)
            ], 400);
        }

        // Store negotiation message in session for form pre-fill on the exact property
        session([
            'redirect_to_property' => $propertyId,
            'negotiation_message' => $negotiationMessage,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Negotiation for {$property->house_model_name}",
            'redirect_url' => route('properties.show', $property) . '#inquire-form',
            'message_length' => strlen($negotiationMessage),
            'max_length' => self::MAX_MESSAGE_LENGTH,
        ]);
    }
}
