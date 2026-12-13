<?php

namespace App\Libraries;

use CodeIgniter\Session\Exceptions\SessionException;
use CodeIgniter\Session\Handlers\FileHandler;

/**
 * File-based session handler that uses is_really_writable() so sessions work
 * reliably on Windows/OneDrive folders where PHP's is_writable() can return false.
 */
class SafeFileSessionHandler extends FileHandler
{
    public function open($path, $name): bool
    {
        if (! is_dir($path) && ! mkdir($path, 0700, true)) {
            throw SessionException::forInvalidSavePath($this->savePath);
        }

        if (! is_writable($path) && ! is_really_writable($path)) {
            throw SessionException::forWriteProtectedSavePath($this->savePath);
        }

        $this->savePath = $path;
        $this->filePath = $this->savePath . '/' . $name . ($this->matchIP ? md5($this->ipAddress) : '');

        return true;
    }
}
