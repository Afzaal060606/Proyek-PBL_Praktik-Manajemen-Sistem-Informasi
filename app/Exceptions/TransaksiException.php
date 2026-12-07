<?php

namespace App\Exceptions;

use Exception;

/**
 * Dilempar saat transaksi melanggar aturan bisnis TPS,
 * misalnya stok tidak cukup atau uang pembayaran kurang.
 */
class TransaksiException extends Exception
{
}