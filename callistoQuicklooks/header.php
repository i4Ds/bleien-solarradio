<?php
/* Header file of the page. It parses the $date variable and displays the path to the selected day
 * as well as the small version of the datepicker calendar.
 *
 * author: michael@haspra.ch, 2012-05-08
 * updated: Chr. Monstein, 2022-02-18
 * hardened: André Csillaghy, December 2026
*/
if (!defined('CALLISTO_QUICKLOOKS')) {
    http_response_code(403);
    exit;
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if ($date === null) {
    printHeader('');
} else {
    switch (strlen($date)) {
    case 0:
        printHeader('');
        break;
    case 4:
        $year = substr($date, 0, 4);
        printHeader("<a href='.'>Home</a> > <a href='.?date=" . h($year) . "'>" . h($year) . "</a>");
        break;
    case 6:
        $year = substr($date, 0, 4);
        $month = substr($date, 4, 2);
        printHeader("<a href='.'>Home</a> > <a href='.?date=" . h($year) . "'>" . h($year) . "</a> > <a href='.?date=" . h($year . $month) . "'>" . h($month) . "</a>");
        break;
    case 8:
        $year = substr($date, 0, 4);
        $month = substr($date, 4, 2);
        $day = substr($date, 6, 2);
        printHeader("<a href='.'>Home</a> > <a href='.?date=" . h($year) . "'>" . h($year) . "</a> > <a href='.?date=" . h($year . $month) . "'>" . h($month) . "</a> > <a href='.?date=" . h($year . $month . $day) . "'>" . h($day) . "</a>");
        break;
    default:
        printHeader('');
    }
}

function printHeader($path) {
    echo "<div id='headerPathField'>" . $path . "</div>";
    echo "<div id='headerTitleField'>Observations of: IKARUS, PHOENIX, PHOENIX-2, PHOENIX-3, AOS, Argos and e-Callisto</div>";
    echo "<div id='headerCalendarField'></div>";
}
?>
