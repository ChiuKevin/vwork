<?php

namespace App\Services\App;

use App\Helps\Response;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Http\JsonResponse;
use League\OAuth2\Client\Provider\Exception\IdentityProviderException;
use League\OAuth2\Client\Provider\GenericProvider;
use Illuminate\Support\Facades\Log;

class MailService
{
    public function sendMail($receive_email, $subject = '', $content = ''): JsonResponse
    {
        try {
            $accessToken = $this->getAccessToken();

            if (!$accessToken) {
                throw new Exception('Invalid access token');
            }

            $client = new Client();
            $response = $client->post('https://graph.microsoft.com/v1.0/users/service@thebooking.com.hk/sendMail', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type'  => 'application/json',
                ],
                'json'    => [
                    'message'         => [
                        'subject'      => $subject,
                        'body'         => [
                            'contentType' => 'HTML',
                            'content'     => $content,
                        ],
                        'toRecipients' => [
                            [
                                'emailAddress' => [
                                    'address' => $receive_email,
                                ],
                            ],
                        ],
                    ],
                    'saveToSentItems' => 'false',
                ],
            ]);

            return $response->getStatusCode() == 202
                ? response::ok('Email sent successfully!')
                : response::fail('Failed to send email: ' . $response->getBody());
        } catch (Exception $e) {
            return response::fail('Error: ' . $e->getMessage());
        }
    }

    private function getAccessToken()
    {
        try {
            $provider = new GenericProvider([
                'clientId'                => env('OAUTH_CLIENT_ID'),
                'clientSecret'            => env('OAUTH_CLIENT_SECRET'),
                'redirectUri'             => '',
                'urlAuthorize'            => 'https://login.microsoftonline.com/' . env('OAUTH_TENANT_ID') . '/oauth2/v2.0/authorize',
                'urlAccessToken'          => 'https://login.microsoftonline.com/' . env('OAUTH_TENANT_ID') . '/oauth2/v2.0/token',
                'urlResourceOwnerDetails' => ''
            ]);

            $accessToken = $provider->getAccessToken('client_credentials', [
                'scope' => 'https://graph.microsoft.com/.default',
            ]);

            return $accessToken->getToken();
        } catch (IdentityProviderException $e) {
            Log::error($e->getResponseBody());
            return null;
        }
    }
}
