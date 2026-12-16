<?php

namespace App\Services;

use App\Models\CaAssistanceRequestModel;
use Closure;

class CaAssistanceRequestService
{
    private ?Closure $persist;

    public function __construct(?Closure $persist = null)
    {
        $this->persist = $persist;
    }

    public function submit(array $input, array $metadata = []): array
    {
        $data = [
            'customer_name' => trim((string) ($input['customer_name'] ?? '')),
            'mobile' => trim((string) ($input['mobile'] ?? '')),
            'service_key' => trim((string) ($input['service_key'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
            'preferred_time' => trim((string) ($input['preferred_time'] ?? '')),
            'availability' => trim((string) ($input['availability'] ?? '')),
        ];
        $errors = [];

        if (mb_strlen($data['customer_name']) < 2 || mb_strlen($data['customer_name']) > 150) {
            $errors['customer_name'] = 'Enter your name (2 to 150 characters).';
        }
        if (preg_match('/^[0-9+()\s-]{8,20}$/D', $data['mobile']) !== 1) {
            $errors['mobile'] = 'Enter a valid mobile number.';
        }
        if (! array_key_exists($data['service_key'], CaAssistanceRequestModel::SERVICES)) {
            $errors['service_key'] = 'Choose a valid practice area.';
        }
        if (mb_strlen($data['description']) < 10 || mb_strlen($data['description']) > 1500) {
            $errors['description'] = 'Describe your requirement in 10 to 1500 characters.';
        }
        if (! array_key_exists($data['preferred_time'], CaAssistanceRequestModel::PREFERRED_TIMES)) {
            $errors['preferred_time'] = 'Choose a preferred meeting time.';
        }
        if ($data['availability'] === '' || mb_strlen($data['availability']) > 255) {
            $errors['availability'] = 'Enter your availability (up to 255 characters).';
        }

        if ($errors !== []) {
            return ['ok' => false, 'errors' => $errors];
        }

        $data['user_id'] = isset($metadata['user_id']) && (int) $metadata['user_id'] > 0
            ? (int) $metadata['user_id']
            : null;
        $data['ip_address'] = (string) ($metadata['ip_address'] ?? '');
        $data['user_agent'] = mb_substr((string) ($metadata['user_agent'] ?? ''), 0, 500);
        $data['status'] = 'new';

        $requestId = $this->persist !== null
            ? (int) ($this->persist)($data)
            : (new CaAssistanceRequestModel())->createRequest($data);

        if ($requestId <= 0) {
            return ['ok' => false, 'errors' => ['form' => 'We could not save your request. Please try again.']];
        }

        return ['ok' => true, 'request_id' => $requestId, 'data' => $data];
    }
}