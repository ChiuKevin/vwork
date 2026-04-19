<?php

namespace App\Services\Web;

class ConstantsService
{
    public function getAllOptions()
    {
        return [
            'checkin_types' => $this->getCheckinTypeOptions(),
            'manual_checkin_reasons' => $this->getManualCheckinReasonOptions(),
        ];
    }
}
