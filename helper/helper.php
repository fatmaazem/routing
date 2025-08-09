<?php


function showtMessage($sessionKey){
    $class = $sessionKey == "success" ? "success" : "danger";

    if(isset($_SESSION[$sessionKey])){
        $message = $_SESSION[$sessionKey];

if (is_array($message)) {
    $message = implode('<br>', $message); 
}

echo "<div class='alert alert-$class'>$message</div>";

        unset($_SESSION[$sessionKey]);
    }
}
function getPriortyColor($priorty){
  switch ($priorty){
    case "high":
      return "danger";
      break;
     
       case "medium" :
        return "warning";
        break;
         case "low" :
        return "success";
        break;
  }

} 
