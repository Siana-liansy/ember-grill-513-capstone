<?php
require_once __DIR__ . '/config.php';

// Minimal SMTP client: STARTTLS-style SSL socket, AUTH LOGIN, two recipients.
class Mailer
{
    public $subject = '';
    public $body = '';
    private $to = [];
    private $socket;
    private $code;

    public function __construct()
    {
        $this->code = is_file(MAIL_CODE_FILE) ? trim((string)file_get_contents(MAIL_CODE_FILE)) : '';
    }

    public function addAddress(string $email): void { $this->to[] = $email; }

    private function cmd(string $c): string
    {
        fwrite($this->socket, $c . "\r\n");
        return $this->read();
    }

    private function read(): string
    {
        $data = '';
        while ($line = fgets($this->socket, 515)) {
            $data .= $line;
            if (substr($line, 3, 1) === ' ') { break; }
        }
        return $data;
    }

    public function send(): bool
    {
        if ($this->code === '' || !$this->to) { return false; }
        $this->socket = @stream_socket_client(MAIL_HOST . ':' . MAIL_PORT, $errno, $errstr, 20);
        if (!$this->socket) { return false; }
        $this->read();
        $this->cmd('EHLO embergrill.local');
        $this->cmd('AUTH LOGIN');
        $this->cmd(base64_encode(MAIL_USER));
        $r = $this->cmd(base64_encode($this->code));
        if (substr($r, 0, 3) !== '235') { return false; }
        $this->cmd('MAIL FROM:<' . MAIL_USER . '>');
        foreach ($this->to as $t) { $this->cmd('RCPT TO:<' . $t . '>'); }
        $this->cmd('DATA');
        $headers = 'From: ' . MAIL_NAME . ' <' . MAIL_USER . ">\r\n"
                 . 'To: ' . implode(', ', $this->to) . "\r\n"
                 . 'Subject: =?UTF-8?B?' . base64_encode($this->subject) . "?=\r\n"
                 . "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        fwrite($this->socket, $headers . "\r\n" . $this->body . "\r\n.\r\n");
        $this->read();
        $this->cmd('QUIT');
        fclose($this->socket);
        return true;
    }
}
