<?php
/* Header file of the page. It parses the $date variable and displays the path to the selected day
 * as well as the small version of the datepicker calendar.
 *
 * author: michael@haspra.ch, 2012-05-08
 * updated: Chr. Monstein, 2022-02-18
*/
//Check the $date parameter and display the according header. That means parse the string and prepare the path menu.
switch (strlen($date)) {
case 0:
printHeader("");
break;
case 4:
$year=substr($date,0,4);
printHeader("<a href='.'>Home</a> > "."<a href='.?date=$year'>".$year."</a>");
break;
case 6:
$year=substr($date,0,4);
$month=substr($date,4,2);
printHeader("<a href='.'>Home</a> > "."<a href='.?date=$year'>".$year."</a> > "."<a href='.?date=$year$month'>".$month."</a>");
break;
case 8:
$year=substr($date,0,4);
$month=substr($date,4,2);
$day=substr($date,6,2);
printHeader("<a href='.'>Home</a> > "."<a href='.?date=$year'>".$year."</a> > "."<a href='.?date=$year$month'>".$month."</a> > "."<a href='.?date=$year$month$day'>".$day."</a>");
break;
}
function printHeader($path) {
echo "<div id='headerPathField'>".$path."</div>";
echo "<div id='headerTitleField'>Observations of: IKARUS, PHOENIX, PHOENIX-2, PHOENIX-3, AOS, Argos and e-Callisto</div>";
echo "<div id='headerCalendarField'></div>";
//The headerCalendarField was intended to hold a small calendar widged. Although I decided to not include the small calendar, I still leave it here to center the title.
}
?>