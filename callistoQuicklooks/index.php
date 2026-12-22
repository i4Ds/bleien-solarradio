<!--    Main page of the callisto quicklooks homepage.
It prepares the $date string and includes a header and a content part.

The webpage uses two javascript libraries jQuery and the yahoo calendar.

Author: michael@haspra.ch
Created: May 2011
Hardened: André Csillaghy, December 2026
-->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset=utf-8>
        <meta http-equiv="X-UA-Compatible" content="IE=8" />
        <title>e-Callisto Observations 2002-20yy</title>
        <link rel="stylesheet" type="text/css" href="css/main.css">
        <script type="text/javascript" src="js/jquery-1.6.min.js"></script>
        <script type="text/javascript" src="yui/build/yahoo/yahoo-min.js"></script>
        <script type="text/javascript" src="yui/build/event/event-min.js" ></script>
        <script type="text/javascript" src="yui/build/dom/dom-min.js" ></script>
        <script type="text/javascript" src="yui/build/calendar/calendar-min.js"></script>
        <link type="text/css" rel="stylesheet" href="yui/build/calendar/assets/skins/sam/calendar.css">
        <script type="text/javascript" src="js/main.js"></script><!-- Own JS code -->
    </head>
    <body class="yui-skin-sam">
        <?php
        define('CALLISTO_QUICKLOOKS', true);

        /* Accept only a missing date, or a digit date of length 4, 6, or 8. */
        $date = '';
        if (isset($_GET['date'])) {
            if (is_string($_GET['date'])) {
                $date = $_GET['date'];
            } else {
                $date = null;
            }
        }
        if ($date !== null && $date !== '' && !preg_match('/^\d{4}(\d{2}(\d{2})?)?$/', $date)) {
            $date = null;
        }
        ?>
        <div id="header">
            <?php include 'header.php'?>
        </div>
        <div id="content">
            <?php include 'content.php'?>
        </div>
    </body>
</html>
