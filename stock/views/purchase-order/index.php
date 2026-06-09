
<div ng-app="App" ng-controller="AppCtrl">
 <button ng-click="chiliSpicy()">Chili</button>
 <button ng-click="jalapenoSpicy()">Jalapeño</button>
 <p>The food is {{spice}} spicy! {{2+4}}</p>
</div>

<?php
    
    echo $this->registerJsFile("/listeel/web/js/angular.min.js");
    echo $this->registerJsFile("/listeel/web/js/app.js");
?>