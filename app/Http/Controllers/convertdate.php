<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use function PHPUnit\Framework\isNull;

class convertdate extends Controller
{
    public static function converttogre($date){
//        if(isNull($date)){
//            return ;
//        }
        $date = str_replace(['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'], [0, 1, 2, 3, 4, 5, 6, 7, 8, 9], $date);
        list($year, $month, $day) = explode('/', $date);
        $gregorianDate = \Morilog\Jalali\CalendarUtils::toGregorian($year,  $month, $day);
        $carbonDate = Carbon::createFromDate($gregorianDate[0], $gregorianDate[1], $gregorianDate[2]);
        return $carbonDate;
    }
}
