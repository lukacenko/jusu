<?php
mysql_connect("46.229.230.86","zn006300","kjimitaq","zn006302db");
$database_name = 'zn006302db';
mysql_select_db($database_name);
parse_str($_POST['pages'], $pageOrder);

foreach ($pageOrder['page'] as $key => $value) {
    $sql = "UPDATE gallery_photos SET `pozicia` = '$key' WHERE `id` = '$value'";

    mysql_query($sql);
    
   if(mysql_query($sql)) {
        echo "YES"; 
    }
    else {
        echo "NO";  
    }

}