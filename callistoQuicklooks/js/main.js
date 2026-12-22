/*
 * Java script file for the callisto quicklooks application.
 * Author: michael@haspra.ch
 * Created: May 2011
 * Hardened: André Csillaghy, December 2026
 */

//Shows the requested picture in the smallImage placeholder.
//Also highlites the entry of the showed picture in the list of pictures.
function showSmall(imageSource, imageName) {
    var holder = document.getElementById('smallImage');
    while (holder.firstChild) {
        holder.removeChild(holder.firstChild);
    }
    var img = document.createElement('img');
    img.src = imageSource;
    holder.appendChild(img);

    var id = imageName.replace(/_/g, "");
    id = id.replace(/\./g, "");
    var trId = "#tr" + id;
    $('.fitsEntry').each( function() {
        $(this).css('background-color', '#FFFFFF');
    });
    $(trId).css('background-color','#FFFF99');
}

/*
 * Event handler for the calendar.
 * When someone clicks on a date, this function prepares the date argument string
 * and redirects the page accordingly.
 *
 * The clicked date comes with the parameter args in the form [yyyy,mm,dd] and we need a string
 * of the form yyyymmdd.
 */
function dateSelectionHandler(type, args, obj) {
    var dateComponents = args[0][0];

    var dateString = dateComponents[0].toString();

    var month = dateComponents[1].toString();
    if(month.length == 1)
        month = "0" + month;
    dateString += month;

    var day = dateComponents[2].toString();
    if(day.length == 1)
        day = "0" + day;
    dateString += day;

    window.location.href =  "./?date=" + dateString;
}

/*
 * Load and initialize the calendar widget.
 */
function loadCalendar() {
    YAHOO.namespace("callistoQuicklooks.calendar");
    YAHOO.callistoQuicklooks.cal1 = new YAHOO.widget.Calendar("cal1", "calendarContainer", {
        navigator:true
    });
    YAHOO.callistoQuicklooks.cal1.selectEvent.subscribe(dateSelectionHandler, YAHOO.callistoQuicklooks.cal1, true);
    YAHOO.callistoQuicklooks.cal1.render();
}
