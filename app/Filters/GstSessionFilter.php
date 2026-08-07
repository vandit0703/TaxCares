<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\GstPartyAuthModel;
use App\Models\GstPartyModel;
use Config\Services;

class GstSessionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('auth');

        // Ensure user is logged in first
        if (!is_logged_in()) {
            if ($request->isAJAX()) {
                return Services::response()
                    ->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => 'Please sign in to continue.']);
            }
            return redirect()->to(site_url('login'))->with('message', 'Please sign in to continue.');
        }

        // Exclude authentication/party management routes to prevent redirect loops
        $path = trim($request->getUri()->getPath(), '/');
        $excludePaths = [
            'tax/gst-parties',
            'gst/send-otp',
            'gst/submit-otp',
        ];

        foreach ($excludePaths as $exPath) {
            if ($path === $exPath || str_starts_with($path, $exPath . '/')) {
                return null;
            }
        }

        // Try getting active party ID from route parameter or session
        $partyId = (int) session()->get('gst_active_party_id');

        // If partyId is passed in segment (e.g. gst/gstr1/10 or tax/gst-ledger-balance/10)
        $segments = $request->getUri()->getSegments();
        if (count($segments) >= 3) {
            if ($segments[0] === 'gst' && in_array($segments[1], ['gstr1', 'gstr3b', 'gstr2b'])) {
                $routePartyId = (int) $segments[2];
                if ($routePartyId > 0) {
                    $partyId = $routePartyId;
                }
            } elseif ($segments[0] === 'tax' && in_array($segments[1], ['gst-ledger-balance', 'gst-return'])) {
                $routePartyId = (int) $segments[2];
                if ($routePartyId > 0) {
                    $partyId = $routePartyId;
                }
            }
        }

        if ($partyId <= 0) {
            // No active party selection, redirect to party list
            if ($request->isAJAX()) {
                return Services::response()
                    ->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => 'No active GST party selected.']);
            }
            return redirect()->to(site_url('tax/gst-parties'))->with('error', 'Please select a GST party first.');
        }

        // Check if party exists and is active
        $partyModel = new GstPartyModel();
        $party = $partyModel->find($partyId);
        if (!$party || (int)($party['is_active'] ?? 1) !== 1) {
            if ($request->isAJAX()) {
                return Services::response()
                    ->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => 'GST Party not found or inactive.']);
            }
            return redirect()->to(site_url('tax/gst-parties'))->with('error', 'Selected GST Party is inactive or invalid.');
        }

        // Check if auth session is valid and not expired
        $authModel = new GstPartyAuthModel();
        if (!$authModel->hasValidAuth($partyId)) {
            // Decrypt and check if expired message can be customized
            $authStatus = $authModel->buildAuthStatus($party);
            $message = $authStatus['message'] ?? 'Your GST session has expired. Please authenticate.';

            if ($request->isAJAX()) {
                return Services::response()
                    ->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => $message]);
            }

            return redirect()->to(site_url('tax/gst-parties'))->with('error', $message);
        }

        // Sync active party details to session
        session()->set([
            'gst_active_party_id' => (int) $party['id'],
            'gst_active_party_gstin' => (string) $party['party_gstin'],
        ]);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }
}
