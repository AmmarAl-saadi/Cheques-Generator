<?php

namespace App\Helpers;

class ArabicNumber
{
    private static $ones = [
        1 => 'واحد',
        2 => 'اثنان',
        3 => 'ثلاثة',
        4 => 'أربعة',
        5 => 'خمسة',
        6 => 'ستة',
        7 => 'سبعة',
        8 => 'ثمانية',
        9 => 'تسعة'
    ];

    private static $teens = [
        11 => 'أحد عشر',
        12 => 'اثنا عشر',
        13 => 'ثلاثة عشر',
        14 => 'أربعة عشر',
        15 => 'خمسة عشر',
        16 => 'ستة عشر',
        17 => 'سبعة عشر',
        18 => 'ثمانية عشر',
        19 => 'تسعة عشر'
    ];

    private static $tens = [
        10 => 'عشرة',
        20 => 'عشرون',
        30 => 'ثلاثون',
        40 => 'أربعون',
        50 => 'خمسون',
        60 => 'ستون',
        70 => 'سبعون',
        80 => 'ثمانون',
        90 => 'تسعون'
    ];

    private static $hundreds = [
        100 => 'مائة',
        200 => 'مئتان',
        300 => 'ثلاثمائة',
        400 => 'أربعمائة',
        500 => 'خمسمائة',
        600 => 'ستمائة',
        700 => 'سبعمائة',
        800 => 'ثمانمائة',
        900 => 'تسعمائة'
    ];

    public static function convertThreeDigits(int $num): string
    {
        if ($num === 0) {
            return '';
        }

        $parts = [];

        // Hundreds
        $h = intval($num / 100) * 100;
        if ($h > 0) {
            $parts[] = self::$hundreds[$h];
        }

        $rem = $num % 100;
        if ($rem > 0) {
            if (isset(self::$teens[$rem])) {
                $parts[] = self::$teens[$rem];
            } else {
                $t = intval($rem / 10) * 10;
                $o = $rem % 10;

                if ($o > 0 && $t > 0) {
                    $parts[] = self::$ones[$o] . ' و' . self::$tens[$t];
                } elseif ($o > 0) {
                    $parts[] = self::$ones[$o];
                } elseif ($t > 0) {
                    $parts[] = self::$tens[$t];
                }
            }
        }

        return implode(' و', $parts);
    }

    public static function toWords(int $jd, int $fils, string $currency = 'JD'): string
    {
        $currencyMap = [
            'JD' => 'دينار أردني',
            'USD' => 'دولار أمريكي',
            'EUR' => 'يورو'
        ];

        $currencyText = $currencyMap[$currency] ?? 'دينار أردني';

        // Convert main part (JD/USD/EUR)
        $mainText = '';
        if ($jd > 0) {
            if ($jd === 1) {
                $mainText = $currencyText;
            } elseif ($jd === 2) {
                $mainText = $currencyText;
            } else {
                $thousands = intval($jd / 1000);
                $units = $jd % 1000;

                $thousandsParts = [];
                if ($thousands > 0) {
                    if ($thousands === 1) {
                        $thousandsParts[] = 'ألف';
                    } elseif ($thousands === 2) {
                        $thousandsParts[] = 'ألفان';
                    } elseif ($thousands >= 3 && $thousands <= 10) {
                        $thousandsParts[] = self::convertThreeDigits($thousands) . ' آلاف';
                    } else {
                        $thousandsParts[] = self::convertThreeDigits($thousands) . ' ألفاً';
                    }
                }

                if ($units > 0) {
                    $thousandsParts[] = self::convertThreeDigits($units);
                }

                $mainText = implode(' و', $thousandsParts) . ' ' . $currencyText;
            }
        }

        // Convert fils / cents part
        $filsText = '';
        if ($fils > 0) {
            $filsWord = self::convertThreeDigits($fils);
            if ($currency === 'JD') {
                if ($fils === 1) {
                    $filsText = 'فلس واحد';
                } elseif ($fils === 2) {
                    $filsText = 'فلسان';
                } elseif ($fils >= 3 && $fils <= 10) {
                    $filsText = $filsWord . ' فلسات';
                } else {
                    $filsText = $filsWord . ' فلس';
                }
            } else {
                if ($fils === 1) {
                    $filsText = 'سنت واحد';
                } elseif ($fils === 2) {
                    $filsText = 'سنتان';
                } elseif ($fils >= 3 && $fils <= 10) {
                    $filsText = $filsWord . ' سنتات';
                } else {
                    $filsText = $filsWord . ' سنت';
                }
            }
        }

        $result = 'فقط ';
        if ($jd > 0 && $fils > 0) {
            $result .= $mainText . ' و' . $filsText;
        } elseif ($jd > 0) {
            $result .= $mainText;
        } elseif ($fils > 0) {
            if ($currency === 'JD') {
                $result .= self::convertThreeDigits($fils) . ' فلساً';
            } else {
                $result .= self::convertThreeDigits($fils) . ' سنتاً';
            }
        } else {
            $result .= 'صفر ' . $currencyText;
        }

        $result .= ' لا غير';

        return preg_replace('/\s+/', ' ', trim($result));
    }
}
