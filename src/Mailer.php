<?php
class Mailer {
    public static function send($to, $subject, $body) {
        $host = SMTP_HOST;
        $port = SMTP_PORT;
        $user = SMTP_USER;
        $pass = SMTP_PASS;
        $from = SMTP_FROM;

        try {
            error_log("Connecting to $host:$port");
            $socket = fsockopen($host, $port, $errno, $errstr, 5);
            if (!$socket) throw new Exception("Could not connect to SMTP host: $errstr ($errno)");

            error_log("SMTP Connected");
            self::expectOptions($socket, [220]);
            
            fwrite($socket, "EHLO chat-system\r\n");
            self::expectOptions($socket, [250]);

            fwrite($socket, "STARTTLS\r\n");
            self::expectOptions($socket, [220]);
            
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new Exception("Could not enable TLS");
            }

            fwrite($socket, "EHLO " . $_SERVER['HTTP_HOST'] . "\r\n");
            self::expectOptions($socket, [250]);

            fwrite($socket, "AUTH LOGIN\r\n");
            self::expectOptions($socket, [334]);
            
            fwrite($socket, base64_encode($user) . "\r\n");
            self::expectOptions($socket, [334]);
            
            fwrite($socket, base64_encode($pass) . "\r\n");
            self::expectOptions($socket, [235]);

            fwrite($socket, "MAIL FROM: <$from>\r\n");
            self::expectOptions($socket, [250]);

            fwrite($socket, "RCPT TO: <$to>\r\n");
            self::expectOptions($socket, [250]);

            fwrite($socket, "DATA\r\n");
            self::expectOptions($socket, [354]);

            $headers = "From: " . SMTP_FROM_NAME . " <$from>\r\n";
            $headers .= "To: <$to>\r\n";
            $headers .= "Subject: $subject\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            $headers .= "\r\n";

            fwrite($socket, $headers . $body . "\r\n.\r\n");
            self::expectOptions($socket, [250]);

            fwrite($socket, "QUIT\r\n");
            fclose($socket);
            return true;
        } catch (Exception $e) {
            error_log("Mailer Error: " . $e->getMessage());
            return false;
        }
    }

    private static function getResponse($socket) {
        $response = "";
        stream_set_timeout($socket, 5);
        while ($line = fgets($socket, 512)) {
            $response .= $line;
            $info = stream_get_meta_data($socket);
            if ($info['timed_out']) throw new Exception("SMTP Response Timeout");
            if (substr($line, 3, 1) == " ") break;
        }
        error_log("SMTP Response: " . trim($response));
        return $response;
    }

    private static function expectOptions($socket, $codes) {
        $response = self::getResponse($socket);
        $code = (int)substr($response, 0, 3);
        if (!in_array($code, $codes)) {
            throw new Exception("SMTP Error: Expected " . implode('/', $codes) . ", got $response");
        }
        return $response;
    }
}
?>
