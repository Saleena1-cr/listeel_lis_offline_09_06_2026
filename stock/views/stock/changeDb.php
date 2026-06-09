<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \app\models\LoginForm */

$this->title = 'Change Database';
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="background-image:url('../web/image/lamb.jpg'); background-repeat: no-repeat;width: 1150px;height: 768px;">
<?php $form = ActiveForm::begin(['method' => 'post']); ?>

      <div class="changedb_box">
      <h3 style="text-align: center;">You are about to change the Fiscal Year <?= $count ?></h3>
      <?php 
        if($count == 0)
        {
          echo "<p style='text-align: center;'>Enter <em><strong>Database Name </strong></em> to be created <input type='text' name='dbname' placeholder='e.g lis2007'></p>"; 
          echo "<p style='text-align: center;'>". 
                Html::submitButton('Submit', ['class' =>  'btn btn-primary', 'name' => 'submit', 'onclick' => 'val =  confirm("are you sure");
                        if(val == true)
                        {
                          var count = counter();
                          if(parseInt(count) == 2 )
                          {
                           $("#proc").show();
                           $(".changedb_box").hide();
                          }
                          return true;

                        }else{
                          return false;
                        }
                      '])."click it twice"."</p>";
          echo $message;
        }else if($count == 1)
        {
           echo "<p style='text-align: center; color: red'><h3>Do not refresh or delet the page</h3></p>";
          echo '<p style="text-align: center;"><img src="../web/image/andro.gif"></p>';
          echo "<p style='text-align: center;'> <em><strong>Database Name </strong></em> <input type='text' readonly='true' value= $database ></p>";
          echo "<p style='text-align: center;'>". 
                Html::a('Flush database', ['changedb', 'flush' => "yes", 'dbname' => $database], ['class' => 'btn btn-success',
                  'onclick' => '
                           $("#proc").show();
                           $(".changedb_box").hide();
                          
                      '])."</p>";
            //echo "<p style='text-align: center; color: '><h3>".$message."</h3></p>";
        }else if($count == 3)
        {
           echo "<p style='text-align: center; color: red'><h3>Do not refresh or delet the page</h3></p>";
          echo '<p style="text-align: center;"><img src="../web/image/andro.gif"></p>';
          echo "<p style='text-align: center;'> <em><strong>Give this Database Name </strong></em> <input type='text' readonly='true' value= $database > to the account and create a new one link-> <a href='http://localhost/accounting/settings/cf' target='_blank'>http://localhost/accounting/settings/cf</a></p>";
          echo "<p style='text-align: center; color: red'> **DO NOT CUT THIS TAB <br /> LOGIN THE ACCOUNTING IN ANOTHER TAB AND COPY PASTE THE ABOVE LINK</p>";
            echo "<p style='text-align: center; color: '><h3>".$message."</h3></p>";

             /*echo "<p style='text-align: center;'>". 
                Html::a('press here after creating the accounting database', ['checktable'], ['class' => 'btn btn-success'])."</p>";*/
        }else{
            echo '<p style="text-align: center;"><img src="../web/image/andro.gif"></p>';
            echo "<p style='text-align: center; color: red'><h3>".$message."</h3></p>";
            echo "<p style='text-align: center;'>". 
                Html::a('press here to drop databse if eixt', ['index'], ['class' => 'btn btn-success'])."</p>";
            echo "<p style='text-align: center; color: '><h3>".$message."</h3></p>";
        }
      ?>

      </div>

      <div class = "pros" >
        <p align="center"> 
        <img src="../web/image/pro.gif" style="display: none;" id="proc"/>
        </p>
      </div>

<?php ActiveForm::end(); ?>
</div>

<script type="text/javascript">
  $count = 0;

  function counter(){
    $count = $count + 1;
    return $count;
  }


</script>