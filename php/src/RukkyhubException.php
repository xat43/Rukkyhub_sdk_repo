<?php

namespace Rukkyhub;

class RukkyhubException extends \Exception
{
    public $response = null;

    public function __construct(string $message = '', int $code = 0, ?array $response = null)
    {
        parent::__construct($message, $code);
        $this->response = $response;
    }

    /**
     * Raw API response array (if any).
     *
     * @return array|null
     */
    public function getResponse(): ?array
    {
        return $this->response;
    }
}
