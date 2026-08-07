<?php

namespace App\Libraries;

use CodeIgniter\Email\Email;

/**
 * Custom Email class that forces IPv4 for SMTP connections.
 * Fixes IPv6 resolution failures on networks that don't support IPv6 to Gmail SMTP.
 */
class SmtpEmail extends Email
{
    protected function SMTPConnect()
    {
        if ($this->isSMTPConnected()) {
            return true;
        }

        $ssl = '';

        if ($this->SMTPPort === 465) {
            $ssl = 'tls://';
        }
        if ($this->SMTPCrypto === 'ssl') {
            $ssl = 'ssl://';
        }

        // Resolve hostname to IPv4 to avoid IPv6 connection failures
        $host = $this->SMTPHost;
        $originalHost = $host;
        if (!filter_var($host, FILTER_VALIDATE_IP)) {
            $ipv4 = gethostbyname($host);
            if ($ipv4 !== $host) {
                $host = $ipv4;
            }
        }

        // Use stream_socket_client with a context that sets the correct peer_name
        // so TLS certificate verification works against the hostname, not the IP
        $context = stream_context_create([
            'ssl' => [
                'peer_name'        => $originalHost,
                'verify_peer'      => true,
                'verify_peer_name' => true,
            ],
        ]);

        $target = $ssl . $host . ':' . $this->SMTPPort;
        $errno  = 0;
        $errstr = '';

        $this->SMTPConnect = @stream_socket_client(
            $target,
            $errno,
            $errstr,
            $this->SMTPTimeout,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (!$this->isSMTPConnected()) {
            $this->setErrorMessage(lang('Email.SMTPError', [$errno . ' ' . $errstr]));
            return false;
        }

        stream_set_timeout($this->SMTPConnect, $this->SMTPTimeout);
        $this->setErrorMessage($this->getSMTPData());

        if ($this->SMTPCrypto === 'tls') {
            $this->sendCommand('hello');
            $this->sendCommand('starttls');
            $crypto = stream_socket_enable_crypto(
                $this->SMTPConnect,
                true,
                STREAM_CRYPTO_METHOD_TLSv1_0_CLIENT
                | STREAM_CRYPTO_METHOD_TLSv1_1_CLIENT
                | STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT
                | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT,
            );

            if ($crypto !== true) {
                $this->setErrorMessage(lang('Email.SMTPError', [$this->getSMTPData()]));
                return false;
            }
        }

        return $this->sendCommand('hello');
    }
}
