<?php

namespace App\Support\CustomerTransfer;

use RuntimeException;

/** An archive that cannot be imported - the message is meant for the admin. */
class TransferFailed extends RuntimeException {}
