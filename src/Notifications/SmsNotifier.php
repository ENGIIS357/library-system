<?php
namespace LibrarySystem\Notifications;

final class SmsNotifier implements Notifier {
    public function send(string $message): void {
        // مكان التكامل الفعلي بالـ SMS
        echo "📱 ".htmlspecialchars($message);
    }
}
