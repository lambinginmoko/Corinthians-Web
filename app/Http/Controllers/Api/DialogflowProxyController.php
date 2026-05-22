<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Google\Cloud\Dialogflow\V2\Client\SessionsClient;
use Google\Cloud\Dialogflow\V2\DetectIntentRequest;
use Google\Cloud\Dialogflow\V2\QueryInput;
use Google\Cloud\Dialogflow\V2\TextInput;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DialogflowProxyController extends Controller
{
    public function detectIntent(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
            'session_id' => 'required|string|max:255',
        ]);

        $credentialsPath = storage_path('app/dialogflow.json');
        if (!is_file($credentialsPath)) {
            return response()->json([
                'error' => [
                    'code' => 'DIALOGFLOW_CREDENTIALS_MISSING',
                    'message' => 'Dialogflow credentials file not found at storage/app/dialogflow.json.',
                ],
                'fulfillmentText' => 'The property assistant is temporarily unavailable.',
            ], 500);
        }

        $credentialsRaw = (string) file_get_contents($credentialsPath);
        $credentials = json_decode($credentialsRaw, true);
        if (!is_array($credentials) || ($credentials['type'] ?? '') !== 'service_account') {
            return response()->json([
                'error' => [
                    'code' => 'DIALOGFLOW_CREDENTIALS_INVALID',
                    'message' => 'dialogflow.json is invalid. A valid service account JSON is required.',
                ],
                'fulfillmentText' => 'The property assistant is temporarily unavailable.',
            ], 500);
        }

        $projectId = (string) env('DIALOGFLOW_PROJECT_ID', '');
        if ($projectId === '') {
            return response()->json([
                'error' => [
                    'code' => 'DIALOGFLOW_PROJECT_ID_MISSING',
                    'message' => 'DIALOGFLOW_PROJECT_ID is missing in .env.',
                ],
                'fulfillmentText' => 'The property assistant is temporarily unavailable.',
            ], 500);
        }

        $jsonProjectId = (string) ($credentials['project_id'] ?? '');
        if ($jsonProjectId === '' || $jsonProjectId !== $projectId) {
            return response()->json([
                'error' => [
                    'code' => 'DIALOGFLOW_PROJECT_ID_MISMATCH',
                    'message' => 'DIALOGFLOW_PROJECT_ID does not match project_id in storage/app/dialogflow.json.',
                ],
                'fulfillmentText' => 'The property assistant is temporarily unavailable.',
            ], 500);
        }

        $languageCode = (string) env('DIALOGFLOW_LANGUAGE_CODE', 'en');
        $sessionId = preg_replace('/[^A-Za-z0-9_\-]/', '-', $validated['session_id']) ?: 'default-session';
        $sessionsClient = null;

        try {
            $sessionsClient = new SessionsClient([
                'credentials' => $credentialsPath,
            ]);
            $session = $sessionsClient->sessionName($projectId, $sessionId);

            $textInput = new TextInput();
            $textInput->setText($validated['message']);
            $textInput->setLanguageCode($languageCode);

            $queryInput = new QueryInput();
            $queryInput->setText($textInput);

            $detectIntentRequest = new DetectIntentRequest();
            $detectIntentRequest->setSession($session);
            $detectIntentRequest->setQueryInput($queryInput);

            $response = $sessionsClient->detectIntent($detectIntentRequest);
            $queryResult = $response->getQueryResult();

            // Extract intent and parameters from Dialogflow result
            $intentName = (string) ($queryResult?->getIntent()?->getDisplayName() ?? '');

            $parameters = [];
            if ($queryResult && $queryResult->getParameters()) {
                $parameters = json_decode($queryResult->getParameters()->serializeToJsonString(), true) ?? [];
            }

            // Call our own webhook controller directly (bypasses needing Dialogflow webhook config)
            $webhookRequest = new Request();
            $webhookRequest->merge([
                'queryResult' => [
                    'intent'         => ['displayName' => $intentName],
                    'parameters'     => $parameters,
                    'queryText'      => $validated['message'],
                    'outputContexts' => [],
                ],
                'session' => 'projects/' . $projectId . '/agent/sessions/' . $sessionId,
            ]);

            $webhookController = new DialogflowWebhookController();
            $webhookResponse = $webhookController->handle($webhookRequest);
            $webhookData = json_decode($webhookResponse->getContent(), true);

            return response()->json([
                'fulfillmentText' => $webhookData['fulfillmentText'] ?? '',
                'intent'          => $intentName,
                'parameters'      => $parameters,
                'payload'         => $webhookData['payload'] ?? [],
                'error'           => null,
            ]);

        } catch (\Throwable $e) {
            Log::error('Dialogflow proxy detectIntent failed', [
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
                'project_id' => $projectId,
                'session_id' => $sessionId,
            ]);

            return response()->json([
                'error' => [
                    'code'    => 'DIALOGFLOW_DETECT_INTENT_FAILED',
                    'message' => config('app.debug')
                        ? $e->getMessage()
                        : 'Failed to process Dialogflow request.',
                ],
                'fulfillmentText' => 'Could not reach property assistant. Please try again.',
                'intent'          => null,
                'parameters'      => (object) [],
                'payload'         => (object) [],
            ], 502);
        } finally {
            if ($sessionsClient) {
                $sessionsClient->close();
            }
        }
    }
}