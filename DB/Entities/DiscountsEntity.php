<?php

class DiscountsEntity
{
    protected $endOfSeasonSaleCheckbox;
    protected $endOfSeasonSaleDiscount;
    protected $categoriesSaleIds;
    protected $categoriesSaleDiscount;
    
    
    public function getEndOfSeasonSaleCheckbox() : string
    {
        return $this->endOfSeasonSaleCheckbox;
    }

    public function setEndOfSeasonSaleCheckbox($endOfSeasonSaleCheckbox)
    {
        $this->endOfSeasonSaleCheckbox = $endOfSeasonSaleCheckbox;
    }

    public function getEndOfSeasonSaleDiscount() : int
    {
        return $this->endOfSeasonSaleDiscount;
    }

    public function setEndOfSeasonSaleDiscount($endOfSeasonSaleDiscount)
    {
        $this->endOfSeasonSaleDiscount = $endOfSeasonSaleDiscount;
    }

    public function getCategoriesSaleIds() : string
    {
        return $this->categoriesSaleIds;
    }

    public function setCategoriesSaleIds($categoriesSaleIds)
    {
        $this->categoriesSaleIds = $categoriesSaleIds;
    }

    public function getCategoriesSaleDiscount() : int
    {
        return $this->categoriesSaleDiscount;
    }

    public function setCategoriesSaleDiscount($categoriesSaleDiscount)
    {
        $this->categoriesSaleDiscount = $categoriesSaleDiscount;
    }

}

?>