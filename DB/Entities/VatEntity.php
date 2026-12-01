<?php

class VatEntity
{
    protected $vat;

    public function getVAT() : int
    {
        return $this->vat;
    }
    public function setVAT($vat)
    {
        $this->vat = $vat;
    }
}
?>