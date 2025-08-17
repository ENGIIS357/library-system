<?php
namespace LibrarySystem\Notifications;

// or SmsNotifier
$notifier = new EmailNotifier();
$notifier->send("تمت الاستعارة بنجاح. راجع تاريخ الاستحقاق.");

final class EmailNotifier implements Notifier {
    public function send(string $message): void {
        // مكان التكامل الفعلي بالبريد
        echo "📧 ".htmlspecialchars($message);
    }
}
