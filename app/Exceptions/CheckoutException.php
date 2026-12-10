<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when checkout cannot continue (empty cart, not enough stock,
 * payment refused). The message is safe to show to the customer.
 */
class CheckoutException extends RuntimeException {}
