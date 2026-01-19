<?php

namespace App\Services;

use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MicrosoftGraphService
{
  protected $clientId;
  protected $clientSecret;
  protected $tenantId;

  public function __construct()
  {
    $this->clientId = config('graph.client_id');
    $this->clientSecret = config('graph.client_secret');
    $this->tenantId = config('graph.tenant_id');
  }

  /**
   * Get Access Token using Client Credentials flow
   * Requires 'Mail.Send' Application permission in Azure AD
   */
  public function getAccessToken()
  {
    $url = "https://login.microsoftonline.com/{$this->tenantId}/oauth2/v2.0/token";

    try {
      $response = Http::asForm()->post($url, [
        'client_id' => $this->clientId,
        'client_secret' => $this->clientSecret,
        'scope' => 'https://graph.microsoft.com/.default',
        'grant_type' => 'client_credentials',
      ]);

      if ($response->successful()) {
        return $response->json()['access_token'];
      }

      Log::error("Graph API Token Error: " . $response->body());
      return null;
    } catch (\Exception $e) {
      Log::error("Graph API Exception: " . $e->getMessage());
      return null;
    }
  }

  /**
   * Send an email using Microsoft Graph
   */
  public function sendEmail($recipients, $subject, $body, $fromUserEmail)
  {
    $token = $this->getAccessToken();
    if (!$token) return false;

    $graph = new Graph();
    $graph->setAccessToken($token);

    $toRecipients = [];
    foreach ($recipients as $email) {
      $toRecipients[] = [
        'emailAddress' => [
          'address' => $email
        ]
      ];
    }

    $mailBody = [
      'message' => [
        'subject' => $subject,
        'body' => [
          'contentType' => 'HTML',
          'content' => $body
        ],
        'toRecipients' => $toRecipients
      ],
      'saveToSentItems' => 'true'
    ];

    try {
      $graph->createRequest('POST', "/users/{$fromUserEmail}/sendMail")
        ->attachBody($mailBody)
        ->execute();

      return true;
    } catch (\Exception $e) {
      Log::error("Failed to send Outlook email: " . $e->getMessage());
      return false;
    }
  }
}
