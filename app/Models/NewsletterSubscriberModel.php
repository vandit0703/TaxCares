<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsletterSubscriberModel extends Model
{
    protected $table            = 'newsletter_subscribers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'email',
        'full_name',
        'status',
        'source_page',
        'source_form',
        'source_route',
        'subscribed_at',
        'unsubscribed_at',
        'ip_address',
        'user_agent',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    public function subscribeOrReactivate(array $data): int
    {
        $existing = $this->findByEmail($data['email']);
        $timestamp = date('Y-m-d H:i:s');

        if ($existing) {
            $this->update((int) $existing['id'], [
                'full_name'       => $data['full_name'] ?? $existing['full_name'] ?? null,
                'status'          => 'subscribed',
                'source_page'     => $data['source_page'] ?? $existing['source_page'] ?? null,
                'source_form'     => $data['source_form'] ?? $existing['source_form'] ?? null,
                'source_route'    => $data['source_route'] ?? $existing['source_route'] ?? null,
                'subscribed_at'   => $timestamp,
                'unsubscribed_at' => null,
                'ip_address'      => $data['ip_address'] ?? $existing['ip_address'] ?? null,
                'user_agent'      => $data['user_agent'] ?? $existing['user_agent'] ?? null,
            ]);

            return (int) $existing['id'];
        }

        $data['status'] = 'subscribed';
        $data['subscribed_at'] = $timestamp;
        $this->insert($data);

        return (int) $this->getInsertID();
    }

    public function unsubscribeByEmail(string $email): bool
    {
        return $this->where('email', $email)
            ->set([
                'status' => 'unsubscribed',
                'unsubscribed_at' => date('Y-m-d H:i:s'),
            ])
            ->update();
    }
}