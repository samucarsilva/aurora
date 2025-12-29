<?php

use Carbon\Carbon;

    if (!function_exists('localizedRoute')) {

        /**
         * Generate a localized route URL based on the current application locale.
         */

        function localizedRoute(string $name, mixed $params = []): string
        {
            $params = $params ?? [];

            // Convert non-array parameters to array format.

            if (!is_array($params)) {
                $params = [$params];
            }

            // Get the current application locale.

            $locale = app()->getLocale();
            
            if ($locale === 'pt_BR') {
                return route('pt.' . $name, $params);
            }

            return route($name, $params);
        }
    }

    if (!function_exists('formatDate')) {

        /**
         * Format a date according to the current application locale.
         */

        function formatDate($date, string $format = 'date'): string
        {
            if (is_null($date)) {
                return '';
            }

            // Prevents double formatting.

            if (is_string($date) && !preg_match('/^\d{4}-\d{2}-\d{2}/', $date)) {
                return $date;
            }

            try {

                // If it's a string, try parsing it.

                if (is_string($date)) {
                    $date = Carbon::parse($date);
                }

                // Otherwise, it returns empty.

                else if (!$date instanceof \DateTimeInterface) {
                    return '';
                }

            } catch (Exception $e) {
                return is_string($date) ? $date : '';
            }

            $formatString = (string) trans('locale.' . $format);

            return $date->format($formatString);
        }

    }