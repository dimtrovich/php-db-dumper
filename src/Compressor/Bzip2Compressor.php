<?php

/**
 * This file is part of dimtrovich/db-dumper.
 *
 * (c) 2024 Dimitri Sitchet Tomkeu <devcode.dst@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Dimtrovich\DbDumper\Compressor;

use Dimtrovich\DbDumper\Exceptions\Exception;

class Bzip2Compressor extends Factory
{
    /**
     * @var false|resource
     */
    private $handler;

    public function __construct()
    {
        if (! function_exists('bzopen')) {
            throw Exception::compressionDriverMissing('bzip2');
        }
    }

    /**
     * {@inheritDoc}
     */
    public function open(string $filename, string $mode = 'w'): bool
    {
        // bzopen() n'accepte que 'r' ou 'w' (sans modificateur 'b')
        $mode          = str_replace('b', '', $mode);
        $this->handler = bzopen($filename, $mode);
        if (false === $this->handler) {
            throw Exception::fileNotWritable($filename);
        }

        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function write(string $data): int
    {
        $bytesWritten = bzwrite($this->handler, $data);

        if (false === $bytesWritten) {
            throw Exception::failledToWrite();
        }

        return $bytesWritten;
    }

    /**
     * {@inheritDoc}
     */
    public function read(): string
    {
        $content = '';

        while ($this->handler !== false) {
            $chunk = bzread($this->handler, 4096);
            if ($chunk === false || $chunk === '') {
                break;
            }
            $content .= $chunk;
        }

        return $content;
    }

    /**
     * {@inheritDoc}
     */
    public function close(): bool
    {
        return bzclose($this->handler);
    }
}
