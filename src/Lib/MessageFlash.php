<?php

namespace App\Manga\Lib;

use App\Manga\Modele\HTTP\Session;

class MessageFlash {
    private static string $cleFlash = "_messagesFlash";

    public static function ajouter(string $type, string $message): void {
        $messages = Session::getInstance()->lire(self::$cleFlash) ?? [];
        $messages[$type][] = $message;
        Session::getInstance()->enregistrer(self::$cleFlash, $messages);
    }

    public static function contientMessage(string $type): bool {
        $messages = Session::getInstance()->lire(self::$cleFlash) ?? [];
        return !empty($messages[$type]);
    }

    public static function lireMessages(string $type): array {
        $messages = Session::getInstance()->lire(self::$cleFlash) ?? [];
        $messagesType = $messages[$type] ?? [];
        unset($messages[$type]);
        Session::getInstance()->enregistrer(self::$cleFlash, $messages);
        return $messagesType;
    }

    public static function lireTousMessages(): array {
        $tousMessages = [];
        foreach (["success", "info", "warning", "danger"] as $type) {
            $tousMessages[$type] = self::lireMessages($type);
        }
        return $tousMessages;
    }
}
