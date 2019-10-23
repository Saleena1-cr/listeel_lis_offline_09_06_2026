<p>
     <?= Html::a('Go Back', ['back', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
</p>


<p>
<?php
   if($type == "submit"){
	   echo " it is already submitted.";
   }
  ?>
</p>