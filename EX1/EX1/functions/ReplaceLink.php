<?php
function replace_link($initial_link) {
    if (strpos($initial_link, 'asozd.duma.gov.ru') !== false) {
        
        $rn_position = strpos($initial_link, 'RN=');
        if ($rn_position !== false) {
            $number = $rn_position + 3;

            $number_end = strpos($initial_link, '&', $number);
            
            if ($number_end !== false) {
                $number_lenth = $number_end - $number;
                $nomemer_zakona = substr($initial_link, $number, $number_lenth);

                if (preg_match('/^[0-9-]+$/', $nomemer_zakona)) {
                    $temp_link = 'http://sozd.parlament.gov.ru/bill/' . $nomemer_zakona;
                    return $temp_link;
                }
            }
        }
    }
    return false;
}