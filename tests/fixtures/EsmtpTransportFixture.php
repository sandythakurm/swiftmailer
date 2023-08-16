<?php

class EsmtpTransportFixture extends Swift_Transport_EsmtpTransport
{
    /** This is so Mockery doesn't throw a fit. */
    private function _sortHandlers($a, $b)
    {
        return 1;
    }
}

// Update 2023-08-16T17:15:00
