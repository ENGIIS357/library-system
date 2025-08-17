<?php
namespace LibrarySystem\Notifications;

interface Notifier {
    public function send(string $message): void;
}
