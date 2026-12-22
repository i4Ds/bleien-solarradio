<?php
/* Content file of the page.
 * Depending on the path it either displays a list of folders or a list of files.
 * If something goes wrong (e.g. an invalid parameter is provided), it shows an error message.
 *
 * author: michael@haspra.ch, 2012-05-08
 * updated: Chr. Monstein, 2022-02-18
 * hardened: André Csillaghy, December 2026
 */

if (!defined('CALLISTO_QUICKLOOKS')) {
    http_response_code(403);
    exit;
}

if (!function_exists('h')) {
    function h($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

function js_attr($value) {
    return htmlspecialchars(json_encode((string)$value), ENT_QUOTES, 'UTF-8');
}

//Change this variable to the actual folder where the fits-files are stored
$base_dir = "/data/radio/2002-20yy_Callisto/";
//Change this variable to the actual folder where the quicklooks are stored
$quicklooks_dir_local = "/data/qkl/";

//Change these variables if you decided to name the softlinks differently or if the files are no
//longer in the directory 2002-20yy_Callisto
$quicklooks_dir = "../qkl/";
$fits_dir = "../data/2002-20yy_Callisto/";

//Do NOT change this :)
$display_dir = "";

if ($date === null) {
    showError();
} elseif ($date === '') {
    showBrowsePage("", "Observation Years");
    showWelcomeMessage();
} else {
    switch (strlen($date)) {
        case 4:
            $year = substr($date, 0, 4);
            $display_dir = $year;
            $table_title = $year;
            showBrowsePage($display_dir, $table_title);
            break;
        case 6:
            $year = substr($date, 0, 4);
            $month = substr($date, 4, 2);
            $display_dir = $year . "/" . $month;
            $table_title = date("F", mktime(0, 0, 0, (int)$month, 1, (int)$year)) . " - " . $year;
            showBrowsePage($display_dir, $table_title);
            break;
        case 8:
            $year = substr($date, 0, 4);
            $month = substr($date, 4, 2);
            $day = substr($date, 6, 2);
            $display_dir = $year . "/" . $month . "/" . $day;
            $table_title = date("d", mktime(0, 0, 0, (int)$month, (int)$day, (int)$year)) . " - " . date("F", mktime(0, 0, 0, (int)$month, 1, (int)$year)) . " - " . $year;
            listFiles($display_dir, $table_title);
            break;
        default:
            showError();
    }
}

function showBrowsePage($display_dir, $title) {
    echo "<div id='browseContainer'>\n";
    listDirectories($display_dir, $title);
    showBigDatePicker();
    echo "</div>\n";
}

function showWelcomeMessage() {
    echo "<div id='welcomeMessage'>\n";
    echo "<p>";
    echo "Welcome to the archive of IKARUS, PHOENIX, PHOENIX-2, PHOENIX-3, PHOENIX-4, AOS, Argos and e-Callisto (>2002).";
    echo "</p>";
    echo "<p>";
    echo "Use the folder-style navigation on the left to browse through the files or the calendar on the right to directly choose a day.";
    echo "</p>";
    echo "<p>";
    echo "Data access is free for everybody but we would appreciate credit to FHNW Brugg/Windisch and IRSOL Locarno, Switzerland.";
    echo "</p>";
    echo "</div>";
}

function listDirectories($display_dir, $tableTitle) {
    global $base_dir;
    $path = $base_dir . $display_dir;
    $dir = @opendir($path);
    if ($dir) {
        $directories = array();
        while ($entry = readdir($dir)) {
            if ($entry != "." && $entry != ".." && is_dir($path . "/" . $entry) && preg_match('/^\d{2,4}$/', $entry)) {
                array_push($directories, $entry);
            }
        }
        rsort($directories);
        echo "<table id='daysTable'>";
        echo "<caption>" . h($tableTitle) . "</caption>";
        foreach ($directories as $directory) {
            $next = str_replace("/", "", $display_dir . $directory);
            echo "<tr>";
            echo "<td><a href='.?date=" . h($next) . "'>" . h($directory) . "</a></td>\n";
            echo "</tr>";
        }
        echo "</table>";
        echo "<div id='borderDiv'></div>";
        closedir($dir);
    } else {
        showError();
    }
}

function listFiles($display_dir, $tableTitle) {
    global $base_dir;
    global $quicklooks_dir;
    global $quicklooks_dir_local;
    global $fits_dir;
    $path = $base_dir . $display_dir;
    $dir = @opendir($path);
    if ($dir) {
        $files = array();
        while ($entry = readdir($dir)) {
            if (preg_match('/\.fits$|\.fit\.gz$/', $entry)) {
                array_push($files, $entry);
            }
        }
        sort($files);
        echo "<table id='filesTable'>";
        echo "<caption>" . h($tableTitle) . "</caption>";
        for ($i = 0; $i < count($files); $i++) {
            $entry = $files[$i];
            $row_id = "tr" . str_replace("_", "", str_replace(".", "", $entry));
            echo "<tr id='" . h($row_id) . "' class='fitsEntry'>\n";
            echo "<td>" . h($entry) . "</td>\n";
            $fits_href = $fits_dir . $display_dir . "/" . $entry;
            echo "<td><a href='" . h($fits_href) . "'>Fits</a></td>";
            $local_img_path = $quicklooks_dir_local . $display_dir . "/" . $entry . ".png";
            if (file_exists($local_img_path)) {
                $web_img_path = $quicklooks_dir . $display_dir . "/" . $entry . ".png";
                echo "<td onmouseover=\"showSmall(" . js_attr($web_img_path) . ", " . js_attr($entry) . ")\"><a href='" . h($web_img_path) . "'>Image</a></td>\n";
            } else {
                echo "<td></td>";
            }
            echo "</tr>";
        }
        echo "</table>";
        closedir($dir);
        echo "<div id='smallImage'></div>";
    } else {
        showError();
    }
}

function showBigDatePicker() {
    echo "<script type='text/javascript'>$('calendarContainer').ready(loadCalendar)</script>";
    echo "<div id='calendarContainer'></div>";
}

function showError() {
    echo "<span class='error'>You either entered an invalid parameter or there is no data for this day.</span>";
}
?>
