<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

/** Provisional delivery rules, independent of the checkout and the database. */
final class RegalosDeliveryCalendar
{
    private const CUTOFF_HOUR = 17;
    private const HORIZON_DAYS = 30;
    private const BLOCKED_DAYS = ['01-01', '12-25'];
    private const MONTHS = [
        1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
    ];
    private const WEEKDAYS = [1 => 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado', 'domingo'];

    private DateTimeImmutable $now;

    public function __construct(?DateTimeImmutable $now = null)
    {
        $timezone = new DateTimeZone('Europe/Madrid');
        $this->now = ($now ?? new DateTimeImmutable('now', $timezone))->setTimezone($timezone);
    }

    public function availableDates(): array
    {
        $today = $this->now->setTime(0, 0);
        $preparation = $today;
        if (!$this->isWorkingDay($today) || (int) $this->now->format('G') >= self::CUTOFF_HOUR) {
            $preparation = $this->nextWorkingDay($today);
        }

        $firstDelivery = $this->nextWorkingDay($preparation);
        $lastDelivery = $today->modify('+' . self::HORIZON_DAYS . ' days');
        $dates = [];
        for ($date = $firstDelivery; $date <= $lastDelivery; $date = $date->modify('+1 day')) {
            if ($this->isWorkingDay($date)) {
                $dates[] = $date->format('Y-m-d');
            }
        }

        return $dates;
    }

    public function isAvailable($date): bool
    {
        return is_string($date) && in_array($date, $this->availableDates(), true);
    }

    /** Month grids containing both selectable and unavailable days. */
    public function months(): array
    {
        $today = $this->now->setTime(0, 0);
        $available = array_fill_keys($this->availableDates(), true);
        $last = $today->modify('+' . self::HORIZON_DAYS . ' days');
        $months = [];

        for ($month = $today->modify('first day of this month'); $month <= $last; $month = $month->modify('first day of next month')) {
            $name = self::MONTHS[(int) $month->format('n')];
            $days = array_fill(0, (int) $month->format('N') - 1, null);
            $end = $month->modify('last day of this month');
            for ($day = $month; $day <= $end; $day = $day->modify('+1 day')) {
                $date = $day->format('Y-m-d');
                $days[] = [
                    'date' => $date,
                    'number' => $day->format('j'),
                    'label' => self::WEEKDAYS[(int) $day->format('N')] . ' ' . $day->format('j') . ' de '
                        . strtolower($name) . ' de ' . $day->format('Y'),
                    'available' => isset($available[$date]),
                ];
            }
            $months[] = ['name' => $name . ' ' . $month->format('Y'), 'days' => $days];
        }

        return $months;
    }

    private function isWorkingDay(DateTimeImmutable $date): bool
    {
        return (int) $date->format('N') <= 5 && !in_array($date->format('m-d'), self::BLOCKED_DAYS, true);
    }

    private function nextWorkingDay(DateTimeImmutable $date): DateTimeImmutable
    {
        do {
            $date = $date->modify('+1 day');
        } while (!$this->isWorkingDay($date));

        return $date;
    }
}
