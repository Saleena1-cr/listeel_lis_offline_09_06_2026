<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\models\StockreceiptSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Sales Order Reports';
$this->params['breadcrumbs'][] = $this->title;

$request = Yii::$app->request; 

 $host=$request->hostInfo;
 $root=$request->scriptUrl; 
//echo $url=$request->queryString;
//echo $url=$request->url;
//$absoluteUrl=$host.$url;

?>

 <h1><?= Html::encode($this->title) ?></h1>
 
 
<div class="stock-receipt-index">

<?php $form = ActiveForm::begin([
    'action' => 'index.php?r=reporting/default/salesorder','method' =>'POST'
]); ?>

<div class="row">
<div class="col-sm-2">
<div class="radio">
    <label>     
	 <input type="radio" id="frange" name="range" value="frange" checked> Fixed Range      
    </label>
  </div>
</div>


 <div class="col-sm-2">
 <select id="fix" name="fix" class="form-control">
 <option value="daily">Daily</option>
 <option value="thisweek">This Week</option>
 <option value="lastweek">Last Week</option>
 </select>
 </div>
 
 <div class="col-sm-2">
<div class="radio">
    <label>     
	 <input type="radio" id="crange" name="range" value="crange"> Custom Range      
    </label>
  </div>
</div>
 
 </div>
<div class="row col-sm-12" style="height:15px;"> 
</div> 

<?php 
 $curMonth=date('F');
 $curDate=date('d');
 $curYear=date('Y');
 $month=array("01"=>"January","02"=>"February","03"=>"March","04"=>"April","05"=>"May","06"=>"June","07"=>"July","08"=>"August","09"=>"September","10"=>"October","11"=>"November","12"=>"December");?>
 
 <div class="row"> 
 <div class="col-sm-1">
<select id="startDate" name="startDate" class="form-control">
  <?php for($i=1;$i<=31;$i++){?>
  <option value="<?php echo $i;?>" <?php if($curDate==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select>
</div>
<div class="col-sm-2">
<select id="startMonth" name="startMonth" class="form-control">
 <?php foreach($month as $key=>$value){?>
 <option value="<?php echo $key;?>" <?php if($curMonth==$value){ echo "selected";}?>><?php echo $value;?></option>
 <?php }?>
 </select>
</div>
<div class="col-sm-2">
<select id="startYear" name="startYear" class="form-control">
  <?php for($i=2006;$i<=$curYear;$i++){?>
  <option value="<?php echo $i;?>" <?php if($curYear==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select>
</div>
<div class="col-sm-1" style="text-align:center">To</div>
<div class="col-sm-1"> 
  <select id="endDate" name="endDate" class="form-control">
  <?php for($i=1;$i<=31;$i++){?>
  <option value="<?php echo $i;?>" <?php if($curDate==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select>
  </div> 
 <div class="col-sm-2"> 
 <select id="endMonth" name="endMonth" class="form-control">
 <?php foreach($month as $key=>$value){?>
 <option value="<?php echo $key;?>" <?php if($curMonth==$value){ echo "selected";}?>><?php echo $value;?></option>
 <?php }?>
 </select>
 </div> 
 <div class="col-sm-2">  
  <select id="endYear" name="endYear" class="form-control">
  <?php for($i=2006;$i<=$curYear;$i++){?>
  <option value="<?php echo $i;?>" <?php if($curYear==$i){ echo "selected";}?>><?php echo $i;?></option>
  <?php }?>
  </select> 
  </div>
 <div class="col-sm-1">  
 <input class="btn btn-success" type="submit" id="submit" name="submit" value="Submit">
 </div>
  </div> 
 </div>
 <?php ActiveForm::end(); ?>
 
<div class="row"> 
<div class="row col-sm-6" style="height:15px;"> 
</div> 
 </div>  
 </div>
