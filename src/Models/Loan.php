<?php
namespace LibrarySystem\Models;

use LibrarySystem\Core\App;
use LibrarySystem\Traits\LoggingTrait;
use PDO;
use Exception;

final class Loan {
    use LoggingTrait;

    private PDO $db;
    public function __construct() { $this->db = App::db(); }

    /**
     * استعارة كتاب:
     * - إنشاء سجل استعارة
     * - إنقاص عدد النسخ
     * - يمكن تحديث إحصائيات المستخدم
     * كل ذلك ضمن Transaction (إما الكل ينجح أو يتراجع)
     */
    public function borrow(int $userId, int $bookId, string $dueDate): void {
        try {
            $this->db->beginTransaction();

            // تحقق من توفر النسخ
            $book = $this->db->prepare("SELECT copies FROM books WHERE id=:id FOR UPDATE");
            $book->execute(['id'=>$bookId]);
            $row = $book->fetch();
            if (!$row || (int)$row['copies'] <= 0) {
                throw new Exception("No copies available.");
            }

            // إنشاء سجل استعارة
            $ins = $this->db->prepare("INSERT INTO loans (user_id, book_id, borrowed_at, due_at, returned_at, late_fee)
                                       VALUES (:uid, :bid, NOW(), :due, NULL, 0)");
            $ins->execute(['uid'=>$userId,'bid'=>$bookId,'due'=>$dueDate]);

            // إنقاص النسخ
            $upd = $this->db->prepare("UPDATE books SET copies = copies - 1 WHERE id=:id");
            $upd->execute(['id'=>$bookId]);

            $this->db->commit();
            $this->log("Loan created user#$userId book#$bookId due:$dueDate");
        } catch (\Throwable $e) {
            $this->db->rollBack();
            error_log("[BORROW] ".$e->getMessage());
            throw $e;
        }
    }

    /**
     * إرجاع كتاب:
     * - تحديد تاريخ الإرجاع
     * - حساب غرامة التأخير (ميزة إضافية)
     * - زيادة عدد النسخ
     */
    public function return(int $loanId): void {
        try {
            $this->db->beginTransaction();

            // اجلب السجل مع الكتاب
            $stm = $this->db->prepare("SELECT l.*, b.id as bookId FROM loans l JOIN books b ON b.id=l.book_id WHERE l.id=:id FOR UPDATE");
            $stm->execute(['id'=>$loanId]);
            $loan = $stm->fetch();
            if (!$loan || $loan['returned_at'] !== null) {
                throw new Exception("Invalid or already returned loan.");
            }

            // حساب الغرامة
            $lateFee = $this->calculateLateFee($loan['due_at'], date('Y-m-d'));

            // تحديث السجل
            $up1 = $this->db->prepare("UPDATE loans SET returned_at=NOW(), late_fee=:fee WHERE id=:id");
            $up1->execute(['fee'=>$lateFee,'id'=>$loanId]);

            // زيادة النسخ
            $up2 = $this->db->prepare("UPDATE books SET copies = copies + 1 WHERE id=:id");
            $up2->execute(['id'=>$loan['bookId']]);

            $this->db->commit();
            $this->log("Loan returned #$loanId fee:$lateFee");
        } catch (\Throwable $e) {
            $this->db->rollBack();
            error_log("[RETURN] ".$e->getMessage());
            throw $e;
        }
    }

    public function all(): array {
        $q = "SELECT l.id, u.name AS user, b.title AS book, l.borrowed_at, l.due_at, l.returned_at, l.late_fee
              FROM loans l
              JOIN users u ON u.id=l.user_id
              JOIN books b ON b.id=l.book_id
              ORDER BY l.id DESC";
        return $this->db->query($q)->fetchAll();
    }

    /** ميزة إضافية: حساب غرامة التأخير (0.5 للوحدة/اليوم كمثال) */
    private function calculateLateFee(string $dueDate, string $returnDate, float $ratePerDay = 0.5): float {
        $due = new \DateTime($dueDate);
        $ret = new \DateTime($returnDate);
        if ($ret <= $due) return 0.0;
        $days = (int)$due->diff($ret)->format('%a');
        return round($days * $ratePerDay, 2);
    }
}
