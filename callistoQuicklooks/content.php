<?php
/* Content file of the page.
 * Depending on the path it either displays a list of folders or a list of files.
 * If something goes wrong (e.g. an invalid parameter is provided), it shows an error message.
 *
 * author: michael@haspra.ch, 2012-05-08
 * updated: Chr. Monstein, 2022-02-18
 */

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

//Choose what page to show
if(is_numeric($date)) {
    switch (strlen($date)) {
        case 4 ://The $date has the form yyyy, so another browse page is showed.
            $year = substr($date, 0, 4);
            $display_dir = $year;
            $table_title = $year;
            showBrowsePage($display_dir, $table_title);
            break;
        case 6 ://The $date has the form yyyymm, so another browse page is showed.
            $year = substr($date, 0, 4);
            $month = substr($date, 4, 2);
            $display_dir = $year . "/" . $month;
            $table_title = date("F", mktime(0, 0, 0, $month)) . " - " . $year;
            showBrowsePage($display_dir, $table_title);
            break;
        case 8 ://The $date has the form yyyymmdd, so the files page is showed.
            $year = substr($date, 0, 4);
            $month = substr($date, 4, 2);
            $day = substr($date, 6, 2);
            $display_dir = $year . "/" . $month . "/" . $day;
            $table_title =  date("d", mktime(0, 0, 0, $month, $day)) . " - " . date("F", mktime(0, 0, 0, ($month))) . " - " . $year;
            listFiles($display_dir, $table_title);
            break;
        default ://Some invalide $date parameter.
            showError();
    }
} else {
    if(strlen($date) == 0) {//if no $date parameter was provided show the start page.
        showBrowsePage("", "Observation Years");
        showWelcomeMessage();
    } else {
        showError();
    }
}

/*
 * Shows a page that allows browsing through the files.
 * That means a table with years, months or days and the calendar widget.
 */
function showBrowsePage($display_dir, $title) {
    echo "<div id='browseContainer'>\n";
    listDirectories($display_dir, $title);
    showBigDatePicker();
    echo "</div>\n";
}

/*
 * Shows the welcome message.
 */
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

/*
 * Lists the subdirectories in an html table of a given directory or displays an error if the directoriy is not accessible.
 */
function listDirectories($display_dir, $tableTitle) {
    global $base_dir;
    $dir = opendir($base_dir . $display_dir);
    if($dir) {
        $directories = array();
        while($entry = readdir($dir)) {
            if($entry != "." && $entry != ".." and is_dir($base_dir . $display_dir . "/" . $entry))
                array_push($directories, $entry);
        }
        rsort($directories);
        /* changes from sort() 2022-02-18, C. Monstein */
        echo "<table id='daysTable'>";
        echo "<caption>" . $tableTitle . "</caption>";
        foreach($directories as $directory) {
            echo "<tr>";
            echo "<td><a href='.?date=" . str_replace("/", "", $display_dir . $directory) . "'>" . $directory . "</a></td>\n";
            echo "</tr>";
        }
        echo "</table>";
        echo "<div id='borderDiv'></div>";
        closedir($dir);
    } else {
        showError();
    }

}

/*
 * Lists the fits and g-zipped fits files that are contained in $base_dir/$display_dir.
 * If the directory is not accessible (for example because it does not exsists), an
 * error is showed.
 */
function listFiles($display_dir, $tableTitle) {
    global $base_dir;
    global $quicklooks_dir;
    global $quicklooks_dir_local;
    global $fits_dir;
    $dir = opendir($base_dir . $display_dir);
    if($dir) {
        $files = array();
        while($entry = readdir($dir)) {
            if(preg_match('/.fits$|\.fit\.gz$/', $entry))
                array_push($files, $entry);
        }
        sort($files);
        echo "<table id='filesTable'>";
        echo "<caption>" . $tableTitle . "</caption>";
        for ($i = 0; $i < count($files); $i++) {
            $entry = $files[$i];
            //$file = $dir_name . "/" . $entry;
            echo "<tr id='tr" . str_replace("_", "", str_replace(".", "", $entry)) . "' class='fitsEntry'>\n";
            echo "<td>" . $entry . "</td>\n";
            echo "<td><a href='" . $fits_dir . $display_dir . "/" . $entry . "'>Fits</a></td>";
            $local_img_path = $quicklooks_dir_local . $display_dir . "/" . $entry . ".png";
            if(file_exists($local_img_path)) {
                $web_img_path = $quicklooks_dir . $display_dir . "/" . $entry . ".png";
                echo "<td onmouseover='showSmall(\"" . $web_img_path . "\", \"" . $entry . "\")'><a href='" . $web_img_path . "'>Image</a></td>\n";
            } else {
                echo "<td></td>";
            }
            echo "</tr>";
        }
        echo "</table>";
        closedir($dir);
        echo "<div id='smallImage'></div>";//The js code will put a preview of the fits file in here.
    } else {
        showError();
    }
}

/*
 *  Shows the yahoo date picker in the content area of the page.
 */
function showBigDatePicker() {
    echo "<script type='text/javascript'>$('calendarContainer').ready(loadCalendar)</script>";
    echo "<div id='calendarContainer'></div>";
}

/*
 * Shows an error span.
 */
function showError() {
    echo "<span class='error'>You either entered an invalid parameter or there is no data for this day.</span>";
}
?>

