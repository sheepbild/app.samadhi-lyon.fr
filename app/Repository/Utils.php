<?php

namespace App\Repositories;


class UtilsRepository {
    public static function formatTime($timeString, $lang) {
        // Check if the language is French
        if ($lang === "fr") {
            $timeArray = explode(':', $timeString);
            $hour = intval($timeArray[0]);
            $minute = intval($timeArray[1]);

            // Format time in French
            $formattedTime = sprintf("%02dh%02d", $hour, $minute);

            return $formattedTime;
        }
        // Default to English
        else {
            // No transformation needed for English time format
            return $timeString;
        }
    }
}
