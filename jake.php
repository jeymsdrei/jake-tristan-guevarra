<?php

$data = file_get_contents("dataset.json");
$data = json_decode($data);

foreach ($data as $person) {
    if ($person->spouse != null && empty($person->children)) {
        
        echo $person->id . " - " .
             $person->first_name . " " .
             $person->last_name .
             " (Spouse: " . $person->spouse->name . ")";
        echo "<\n>";
    }
}
?>