<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\modules\stock\models\Stock;
use app\modules\setup\models\ItemUom;
use app\modules\sales\models\Salesorder;
use app\modules\stock\models\StockReceipt;

use app\modules\purchase\models\PurchaseOrder;

use yii\widgets\ActiveForm;
use dosamigos\datepicker\DatePicker;
use kartik\select2\Select2;
use app\modules\sales\models\Branch;
/* @var $this yii\web\View */

$this->title = 'My Yii Application';
?>

<?php
$sales = Salesorder::find()->all();
$purchase = PurchaseOrder::find()->all(); 
 //$model = new Salesorder();



//$year=2018;
$monthly_graph_data='';
$y = date('Y');
$start_month = $y."-04";
for($i = 1; $i <= 12; $i++)
{
         
        //$month =$y."-".$i;
        
        $mon=date('M',strtotime($start_month));
        $month=date('Y-m',strtotime($start_month));
        $sales[$mon] = Salesorder::find()->where(['like','created_date',$month])->andwhere(['!=','sales_order_status','CAN'])->sum('sales_order_net_total');

        $purchase[$mon] = PurchaseOrder::find()->where(['like','purchase_order_date',$month])->andwhere(['!=','purchase_order_status','CAN'])->sum('purchase_order_amount');

        $sales[$mon]=$sales[$mon]?$sales[$mon]:0;
        $purchase[$mon]=$purchase[$mon]?$purchase[$mon]:0;

        $monthly_graph_data.='["'.$mon.'",'.$sales[$mon].','.$purchase[$mon].'],';
        
        //$date = date('Y-m-d', strtotime('+1 month', strtotime('2015-01-01')));
        
        $month=date('Y-m',strtotime('+1 month',strtotime($start_month)));
        $start_month= $month;
        
       

} 

    $y = date('Y');
    $m = date('m');
    $d=cal_days_in_month(CAL_GREGORIAN,$m,$y);

    

    
?>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['bar']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {

        var data = google.visualization.arrayToDataTable([
          ['Month', 'Sales', 'Purchases'],
          <?= $monthly_graph_data ?>
        ]);
        var options = {
          chart: {
            title: 'Monthly Purchase and Sales Report',
            //subtitle: 'Purchase,Sales, Expenses, and Profit: 2014-2017',
          },
          bars: 'verical', // Required for Material Bar Charts.
          vAxis: {format: ''},
        };
        var chart = new google.charts.Bar(document.getElementById('barchart_material1'));
        chart.draw(data, google.charts.Bar.convertOptions(options));



        var data1 = google.visualization.arrayToDataTable([
          ['<?= date('F',strtotime($model->month))?>', 'Sales', 'Purchases'], 
          <?= $weekly_graph_data ?>       
         
        ]);
        var options1 = {
          chart: {
            title: 'Weekly Purchase and Sales Report',
            subtitle: '6 days reports',
          },
          bars: 'verical', // Required for Material Bar Charts.
          //bars: 'vertical',
          vAxis: {format: ''},
        };
        var chart = new google.charts.Bar(document.getElementById('barchart_material2'));
        chart.draw(data1, google.charts.Bar.convertOptions(options1));


        <?php if (Yii::$app->user->can('admin')) {?>
        var sales = google.visualization.arrayToDataTable([
          ['<?= date('F',strtotime($model->month1))?>', 'Sales'], 
          <?= $weekly_sales_data ?>
        ]);
        var optionsales = {
          chart: {
            title: 'Weekly Sales Report',
            subtitle: '6 days reports',
          },
          bars: 'verical', // Required for Material Bar Charts.
          //bars: 'vertical',
          vAxis: {format: ''},
        };
        var chart = new google.charts.Bar(document.getElementById('barchart_sales'));
        chart.draw(sales, google.charts.Bar.convertOptions(optionsales));

        <?php } else {?>
         var branch_sales = google.visualization.arrayToDataTable([
          ['<?= date('F',strtotime($model->month1))?>', 'Sales'], 
          <?= $weekly_branch_sales_data ?>
        ]);
        var optionbranch_sales = {
          chart: {
            title: 'Weekly Branch Sales Report',
            subtitle: '6 days reports',
          },
          bars: 'verical', // Required for Material Bar Charts.
          //bars: 'vertical',
          vAxis: {format: ''},
        };
        var chart = new google.charts.Bar(document.getElementById('barchart_branch_sales'));
        chart.draw(branch_sales, google.charts.Bar.convertOptions(optionbranch_sales));
        <?php }?>
       
      }
    </script>


<div class="site-index" >

    <!--div class="jumbotron" style="background-color:Aqua ;"-->
  
  <div style="background-color:Aqua ;">
        <center><h1>LI STEEL</h1>

       <h2> <p class="lead">Have A Nice Day!</p> </h2>
     </center>

    </div>

    <div class="body-content">
  
    


    </div>
  

  

  
       <!-- <div class="row">
            <div class="col-lg-4">
                <h2>Heading</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-default" href="http://www.yiiframework.com/doc/">Yii Documentation &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Heading</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-default" href="http://www.yiiframework.com/forum/">Yii Forum &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Heading</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-default" href="http://www.yiiframework.com/extensions/">Yii Extensions &raquo;</a></p>
            </div>
        </div>-->
    
    <?php
                 $stocks = Stock::find()->all();
                 $items  = ItemUom::find()->all();
                 $stockReceipt = StockReceipt::find()->all();
                 $sales = Salesorder::find()->all();

                 if( $stocks != null && ($stockReceipt == null || $sales == null)){
                    if($stockReceipt == null){
                      echo  Html::a('press here for Stok to stock receipt', ['stock/stock/stock-to-open'], ['class' => 'btn btn-success'])."</p>";
                    }
                    if($sales == null){
                      echo  Html::a('press here for sales to customer', ['stock/stock/customersales'], ['class' => 'btn btn-primary'])."</p>";
                    }
                    
                }else
                {
                    foreach($stocks as $stock){
                    foreach($items as $item){
                        if(($item->item_id == $stock->item_id) && ($item->uom_id == $stock->uom_id) && ($item->item_reorder_qty <= $stock->quantity)){
                            Yii::$app->getSession()->setFlash('error',"low Stock ".Html::a("click me", ["/lowstock/lowstock"]));

                        }
                    }
                 }
                }

                 
            ?>

    <div class="row" style="margin-top: 50px;">
    <div class="col-lg-6">
          <div class="row">
            <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
            <div class="col-lg-5">
                <p><!--strong>Please select a month </strong--> 
         
                       <?= $form->field($model, 'month')->label(false)->widget(DatePicker::classname(), [
                         'options' => ['placeholder' => 'Select Month', 'required'=>true],
                         'clientOptions' => [
                          'autoclose' => true,
                          'startView'=>'year',
                          'minViewMode'=>'months',
                          'format' => 'yyyy-mm',
                          
                          ],
                          
                  ]) ?>

                </p>
            </div>

          <div class="col-lg-2" style="margin-top: 10px;">

            <?= Html::submitButton('Search', ['class' => 'btn btn-success','id'=>'submitbutton','name'=>'search1','value'=>'search1']) ?>
        <!--?= Html::a('Create Payrolldetails', ['new'], ['class' => 'btn btn-success']) ?-->

            </div>     
           <?php ActiveForm::end(); ?>
   
       </div>
  
             <div id="barchart_material2" style="width: 100%; height: 500px;margin-top: 5px"></div>
           

    </div> 

    <div class="col-lg-6">
      <?php if (Yii::$app->user->can('admin')) {?>

          <div class="row">
            <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
            <div class="col-lg-5">
                <p><!--strong>Please select a month </strong--> 
         
                       <?= $form->field($model, 'month1')->label(false)->widget(DatePicker::classname(), [
                         'options' => ['placeholder' => 'Select a month', 'required'=>true],
                         'clientOptions' => [
                          'autoclose' => true,
                          'startView'=>'year',
                          'minViewMode'=>'months',
                          'format' => 'yyyy-mm',
                          
                          ],
                          
                  ]) ?>

                </p>
            </div>

            <div class="col-lg-5">
              <p><!--strong>Select Branch</strong--> 
       
                <?= $form->field($model, 'branch_n')->widget(Select2::classname(), [
                'data' => ArrayHelper::map(Branch::find()->all(),'id','branch_name'),
                'language' => 'en',
                'options' => ['placeholder' => 'Branch'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
                ])->label(false) ?>

              </p>
             </div>
          <div class="col-lg-2" style="margin-top: 10px;">

            <?= Html::submitButton('Search', ['class' => 'btn btn-success','id'=>'submitbutton','name'=>'search','value'=>'search']) ?>
        <!--?= Html::a('Create Payrolldetails', ['new'], ['class' => 'btn btn-success']) ?-->

            </div>     
           <?php ActiveForm::end(); ?>
   
       </div>
  
             <div id="barchart_sales" style="width: 100%; height: 500px;margin-top: 5px"></div>
           <?php } else { ?>
            <div class="row">
            <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
            <div class="col-lg-5">
                <p><!--strong>Please select a month </strong--> 
         
                       <?= $form->field($model, 'month1')->label(false)->widget(DatePicker::classname(), [
                         'options' => ['placeholder' => 'Select a month', 'required'=>true],
                         'clientOptions' => [
                          'autoclose' => true,
                          'startView'=>'year',
                          'minViewMode'=>'months',
                          'format' => 'yyyy-mm',
                          
                          ],
                          
                  ]) ?>

                </p>
            </div>

           
          <div class="col-lg-2" style="margin-top: 10px;">

            <?= Html::submitButton('Search', ['class' => 'btn btn-success','id'=>'submitbutton','name'=>'search','value'=>'search']) ?>
        <!--?= Html::a('Create Payrolldetails', ['new'], ['class' => 'btn btn-success']) ?-->

            </div>     
           <?php ActiveForm::end(); ?>
   
       </div>
  
             <div id="barchart_branch_sales" style="width: 100%; height: 500px;margin-top: 5px"></div>
          
            <?php } ?>
    </div> 
  </div>
  
            
  
  
      <div id="barchart_material1" style="width: 100%; height: 500px;margin-top: 100px"></div>

</div>
<?php
$script = <<< JS
    $('#graph_value').change(function()
    {
       
        //alert("hi");
        var value = $('#graph_value').val();

        if(value=="year")
            $("#barchart_material2").hide();
        else
            $("#barchart_material2").show();

        if(value=="month")
            $("#barchart_material1").hide();
        else
            $("#barchart_material1").show();
        //alert(value);
        /*$.post("index.php??r=reporting%2Fdefault%2Fgraph&id="+id+"&temp="+sales,function(data)  
                         {   
                         
                           var data = $.parseJSON(data);
                       });*/
    });


JS;
$this->registerJs($script);
?>