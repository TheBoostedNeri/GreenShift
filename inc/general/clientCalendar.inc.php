<?php
function build_calendar($month, $year){
    $daysOfWeek = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');

    $firstDayOfMonth = mktime(0,0,0,$month,1,$year);

    $numberDays = date('t', $firstDayOfMonth);

    $dateComponents = getdate($firstDayOfMonth);

    $monthName = $dateComponents['month'];

    $dayOfWeek = $dateComponents['wday'];

    $dateToday = date(d.m.y);

    $calendar = "<table class='calendarTable'>";
    $calendar.="<center><h2>$monthName, $year</h2></center>";

    $calendar.="<tr>";

    foreach($daysOfWeek as $day ) {
        $calendar.="<th class='header'>$day</th>";
    }

    $calendar = "</tr><tr>";

    if($dayOfWeek > 0){
        for($k=0;$k<$dayOfWeek;$k++){
            $calendar.="<td></td>";
        }
    }

    $currentDay = 1;

    $month = str_pad($month, 2, "0", STR_PAD_LEFT);

    while($currentDay <= $numberDays) {

        
        $currentDayRel = str_pad($currentDay, 2, "0", STR_PAD_LEFT);
        $date = "$currentDayRel-$month-$year";
        
        $calendar.="<td><h4>$currentDay</h4>";
        $calendar.="</td>";

        $currentDay++;
        $dayOfWeek++;
    }

    if($dayOfWeek != 7){
        $remainingDays = 7-$dayOfWeek;
        for($i=0;$i<$remainingDays;$i++){
            $calendar.="<td></td>";
        }
    }
    $calendar.="</tr>";
    $calendar.="</table>";

    echo $calendar;
}

?>

<?php 
    $dateComponents = getdate();
    $month = $dateComponents['mon'];
    $year = $dateComponents['year'];
    echo build_calendar($month, $year);
?>