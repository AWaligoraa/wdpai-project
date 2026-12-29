<?php

declare(strict_types=1);

namespace App\Service;

use RuntimeException;

require_once dirname(__DIR__, 2) . '/config.php';

final class MailService
{
    public function sendWelcomeEmail(string $to, string $fullName): void
    {
        if (filter_var($to, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException('Nieprawidłowy adres odbiorcy.');
        }

        $safeName = str_replace(["\r", "\n"], ' ', trim($fullName));
        $subject = 'Witaj w Grani';
        $body = "Cześć {$safeName},\r\n\r\n"
            . "Twoje konto zostało utworzone.\r\n"
            . "To jest testowy e-mail wysłany lokalnie do Mailpit.\r\n\r\n"
            . "Pozdrawiamy,\r\n"
            . "Zespół Grań";

        $this->send($to, $subject, $body);
    }

    private function send(string $to, string $subject, string $body): void
    {
        $errorCode = 0;
        $errorMessage = '';
        $socket = @fsockopen(
            MAIL_HOST,
            MAIL_PORT,
            $errorCode,
            $errorMessage,
            10,
        );

        if ($socket === false) {
            throw new RuntimeException(
                "Połączenie SMTP nie powiodło się: {$errorMessage} ({$errorCode})."
            );
        }

        stream_set_timeout($socket, 10);

        try {
            $this->expect($socket, [220]);
            $this->command($socket, "EHLO gran.local\r\n", [250]);
            $this->command(
                $socket,
                'MAIL FROM:<' . MAIL_FROM . ">\r\n",
                [250],
            );
            $this->command($socket, "RCPT TO:<{$to}>\r\n", [250, 251]);
            $this->command($socket, "DATA\r\n", [354]);

            $encodedFromName = $this->encodeHeader(MAIL_FROM_NAME);
            $encodedSubject = $this->encodeHeader($subject);
            $safeBody = preg_replace('/^\./m', '..', $body) ?? $body;
            $message = "From: {$encodedFromName} <" . MAIL_FROM . ">\r\n"
                . "To: <{$to}>\r\n"
                . "Subject: {$encodedSubject}\r\n"
                . "MIME-Version: 1.0\r\n"
                . "Content-Type: text/plain; charset=UTF-8\r\n"
                . "Content-Transfer-Encoding: 8bit\r\n"
                . "\r\n"
                . $safeBody
                . "\r\n.\r\n";

            $this->command($socket, $message, [250]);
            $this->command($socket, "QUIT\r\n", [221]);
        } finally {
            fclose($socket);
        }
    }

    /**
     * @param resource $socket
     * @param list<int> $expectedCodes
     */
    private function command($socket, string $command, array $expectedCodes): void
    {
        if (fwrite($socket, $command) === false) {
            throw new RuntimeException('Nie udało się wysłać polecenia SMTP.');
        }

        $this->expect($socket, $expectedCodes);
    }

    /**
     * @param resource $socket
     * @param list<int> $expectedCodes
     */
    private function expect($socket, array $expectedCodes): void
    {
        $response = '';
        $line = '';

        do {
            $line = fgets($socket, 512);
            if ($line === false) {
                throw new RuntimeException('Serwer SMTP przerwał połączenie.');
            }

            $response .= $line;
        } while (isset($line[3]) && $line[3] === '-');

        $code = (int) substr($line, 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            throw new RuntimeException(
                'Serwer SMTP odrzucił polecenie: ' . trim($response)
            );
        }
    }

    private function encodeHeader(string $value): string
    {
        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }
}
