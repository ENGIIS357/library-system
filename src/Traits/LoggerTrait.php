<?php
namespace LibrarySystem\Traits;

trait LoggingTrait {
    protected function log(string $message): void {
        $file = __DIR__.'/../../logs/actions.log';
        @mkdir(dirname($file), 0777, true);
        file_put_contents($file, '['.date('Y-m-d H:i:s')."] $message\n", FILE_APPEND);
    }
}
