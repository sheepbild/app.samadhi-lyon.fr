<?php

namespace App\Repositories;


class Utils {
    public static function formatTime($timeString) {
        // Check if the language is French
        if (session()->get('lang') === "fr") {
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

    public static function formatDateTime($dateTimeString) {
        // Check if the language is French
        if (session()->get('lang') === "fr") {
            $dateTime = new \DateTime(trim($dateTimeString)); // Trim to remove any leading/trailing spaces

            // Format date in French
            $formattedDate = $dateTime->format("d/m/Y");

            // Format time in French
            $formattedTime = $dateTime->format("H\hi");

            return $formattedDate . ' à ' . $formattedTime;
        }
        // Default to English
        else {
            // No transformation needed for English date and time format
            return trim($dateTimeString); // Trim to remove any leading/trailing spaces
        }
    }

    public static function delay($dateTimeString) {
        // Create a DateTime object for the given datetime string
        $dateTime = new \DateTime(trim($dateTimeString));

        // Get the current DateTime
        $now = new \DateTime();

        // Calculate the interval between the current time and the given datetime
        $interval = $now->diff($dateTime);

        // Format the delay
        $delay = '';

        if ($interval->days > 0) {
            $delay .= $interval->format('%a '. __('days'));
        } elseif ($interval->h > 0) {
            $delay .= $interval->format('%h '. __('hours'));
        } elseif ($interval->i > 0) {
            $delay .= $interval->format('%i '. __('minutes'));
        } elseif ($interval->s > 0) {
            $delay .= $interval->format('%s '. __('seconds'));
        } elseif (empty($delay)) {
            $delay = 'Passé';
        }
        return $delay;
    }
}
