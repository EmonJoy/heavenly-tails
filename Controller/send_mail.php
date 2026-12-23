<?php

function readSmtpResponse($socket) {
    $response = "";
    while ($line = fgets($socket, 515)) {
        $response .= $line;
        if (strlen($line) >= 4 && $line[3] === " ") {
            break;
        }
    }
    return $response;
}

function sendSmtpCommand($socket, $command, $expectedCode) {
    fwrite($socket, $command . "\r\n");
    $response = readSmtpResponse($socket);
    return strpos($response, (string)$expectedCode) === 0;
}

function sendVetMail($toEmail, $toName, $subject, $body) {
    $fromEmail = "ee8991471@gmail.com";
    $appPassword = str_replace(" ", "", "bzce drbr vtpg tbqg");

    $socket = @stream_socket_client("ssl://smtp.gmail.com:465", $errno, $errstr, 15);
    if (!$socket) {
        return false;
    }

    $greeting = readSmtpResponse($socket);
    if (strpos($greeting, "220") !== 0) {
        fclose($socket);
        return false;
    }

    if (!sendSmtpCommand($socket, "EHLO localhost", 250)) {
        fclose($socket);
        return false;
    }

    if (!sendSmtpCommand($socket, "AUTH LOGIN", 334)) {
        fclose($socket);
        return false;
    }

    if (!sendSmtpCommand($socket, base64_encode($fromEmail), 334)) {
        fclose($socket);
        return false;
    }

    if (!sendSmtpCommand($socket, base64_encode($appPassword), 235)) {
        fclose($socket);
        return false;
    }

    if (!sendSmtpCommand($socket, "MAIL FROM:<$fromEmail>", 250)) {
        fclose($socket);
        return false;
    }

    if (!sendSmtpCommand($socket, "RCPT TO:<$toEmail>", 250)) {
        fclose($socket);
        return false;
    }

    if (!sendSmtpCommand($socket, "DATA", 354)) {
        fclose($socket);
        return false;
    }

    $headers = "From: Havenly Tails <$fromEmail>\r\n";
    $headers .= "To: $toName <$toEmail>\r\n";
    $headers .= "Subject: $subject\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $emailContent = $headers . "\r\n" . $body . "\r\n.";
    if (!sendSmtpCommand($socket, $emailContent, 250)) {
        fclose($socket);
        return false;
    }

    sendSmtpCommand($socket, "QUIT", 221);
    fclose($socket);
    return true;
}
?>
