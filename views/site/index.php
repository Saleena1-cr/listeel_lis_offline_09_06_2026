<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\modules\stock\models\Stock;
use app\modules\setup\models\Itemuom;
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
<script type="text/javascript">

    function print_bills()
    {
        document.getElementById("only_show").style.display = 'none';
        window.print();
        document.getElementById("only_show").style.display = 'block';
    }
</script>
<?php
function ordinal($number) 
    {
        $ends = array('th','st','nd','rd','th','th','th','th','th','th');
        if ((($number % 100) >= 11) && (($number%100) <= 13))
            return $number. 'th';
        else
            return $number. $ends[$number % 10];
    }
//$sales_y = Salesorder::find()->all();
//$purchase_y = PurchaseOrder::find()->all(); 
 //$model = new Salesorder();



//$year=2018;
$monthly_graph_data='';
$cur_mon = date('m');
if($cur_mon < 4) {
  $y = date('Y') - 1;
} else {
  $y = date('Y');
}
$start_month = $y."-04";
for($i = 1; $i <= 12; $i++)
{
         
        //$month =$y."-".$i;
        
        $mon=date('M',strtotime($start_month));
        $month=date('Y-m',strtotime($start_month));
        $sales_y[$mon] = Salesorder::find()->where(['like','created_date',$month])->andwhere(['!=','sales_order_status','CAN'])->andwhere(['NOT',['LIKE', 'sales_order_no','OPEN']])->sum('sales_order_net_total');

        $purchase_y[$mon] = PurchaseOrder::find()->where(['like','purchase_order_date',$month])->andwhere(['!=','purchase_order_status','CAN'])->sum('purchase_order_amount');

        $sales_y[$mon]=$sales_y[$mon]?$sales_y[$mon]:0;
        $purchase_y[$mon]=$purchase_y[$mon]?$purchase_y[$mon]:0;

        $monthly_graph_data.='["'.$mon.'",'.$sales_y[$mon].','.$purchase_y[$mon].'],';
        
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
                 $items  = Itemuom::find()->all();
                 $stockReceipt = StockReceipt::find()->all();
                 $sales_check = Salesorder::find()->all();

                 if( $stocks != null && ($stockReceipt == null || $sales_check == null)){
                    if($stockReceipt == null){
                      echo  Html::a('press here for Stok to stock receipt', ['stock/stock/stock-to-open'], ['class' => 'btn btn-success'])."</p>";
                    }
                    if($sales_check == null){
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
    
          <div class="row" id="only_show">
            <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
            <div class="col-lg-2">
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

          <div class="col-lg-1" style="margin-top: 10px;">

            <?= Html::submitButton('Search', ['class' => 'btn btn-success','id'=>'submitbutton','name'=>'search1','value'=>'search1']) ?>
        <!--?= Html::a('Create Payrolldetails', ['new'], ['class' => 'btn btn-success']) ?-->

            </div>     
           <?php ActiveForm::end(); ?>
   
       </div>
       <div class="row" id="print_area1">
        
            <div id="only_show" class=""style="text-align: right; padding-bottom: 5px;" >
                <input id="print1" class = "btn btn-success" name="Button1" type="button" value="Print">
            </div>

       
            <div class="col-lg-6">
        
                   <div id="barchart_material2" style="width: 100%; height: 500px;margin-top: 5px"></div>
                 

            </div> 
            <div class="col-lg-2"></div>
            <div class="col-lg-4" style="margin-top: 90px;">

                <table border="1" width="80%" height="300px" style="text-align:center;font-size:18px;font-weight:bold;">
                    <tr>
                      <td>
                        WEEKS
                      </td>
                      <td style="color:blue;">
                        SALES
                      </td>
                      <td style="color:red;">
                        PURCHASE
                      </td>
                      
                    </tr>
                    
                    
                    <?php for ($i = 1; $i <= 5; $i++) { 
                      echo "<tr>";
                      echo "<td>" . ordinal($i) ."</td>";
                      echo "<td style="."color:blue;".">" . (int)$sales_s1[$i] . "</td>";
                      echo "<td style="."color:red;".">" . (int)$purchase_s1[$i] . "</td>";
                      echo "</tr>";
                          
                      } 
                    ?>
                  
                </table>
            </div>
        </div>
      </div>

    <div class="row" style="margin-top: 50px;">
    
    <?php if (Yii::$app->user->can('admin')) {?>
          <div class="row" id="only_show">
            <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
            <div class="col-lg-2">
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

            <div class="col-lg-2">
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
     
        <div class="row" id="print_area2">
        
            <div id="only_show" class=""style="text-align: right; padding-bottom: 5px;" >
                <input id="print2" class = "btn btn-success" name="Button1" type="button" value="Print">
            </div>

       
            <div class="col-lg-6">
        
                   <div id="barchart_sales" style="width: 100%; height: 500px;margin-top: 5px"></div>
                 

            </div> 
            <div class="col-lg-2"></div>
            <div class="col-lg-4" style="margin-top: 90px;">

                <table border="1" width="80%" height="300px" style="text-align:center;font-size:18px;font-weight:bold;">
                    <tr>
                      <td>
                        WEEKS
                      </td>
                      <td style="color:blue;">
                        SALES
                      </td>
                     
                      
                    </tr>
                    
                    
                    <?php for ($i = 1; $i <= 5; $i++) { 
                      echo "<tr>";
                      echo "<td>" . ordinal($i) ."</td>";
                      echo "<td style="."color:blue;".">" . (int)$sales[$i] . "</td>";
                      
                      echo "</tr>";
                          
                      } 
                    ?>
                  
                </table>
            </div>
        </div>
             
           <?php } else { ?>
           
            <div class="row" id="only_show">
              <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>
              <div class="col-lg-2">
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

             
            <div class="col-lg-1" style="margin-top: 10px;">

              <?= Html::submitButton('Search', ['class' => 'btn btn-success','id'=>'submitbutton','name'=>'search','value'=>'search']) ?>
          <!--?= Html::a('Create Payrolldetails', ['new'], ['class' => 'btn btn-success']) ?-->

              </div>     
             <?php ActiveForm::end(); ?>
   
          </div>
           <div class="row" id="print_area2">
        
            <div id="only_show" class=""style="text-align: right; padding-bottom: 5px;" >
                <input id="print2" class = "btn btn-success" name="Button1" type="button" value="Print">
            </div>

       
            <div class="col-lg-6">
             <div id="barchart_branch_sales" style="width: 100%; height: 500px;margin-top: 5px"></div>
             </div> 
            <div class="col-lg-2"></div>
            <div class="col-lg-4" style="margin-top: 90px;">

                <table border="1" width="80%" height="300px" style="text-align:center;font-size:18px;font-weight:bold;">
                    <tr>
                      <td>
                        WEEKS
                      </td>
                      <td style="color:blue;">
                        SALES
                      </td>
                      
                      
                    </tr>
                    
                    
                    <?php for ($i = 1; $i <= 5; $i++) { 
                      echo "<tr>";
                      echo "<td>" . ordinal($i) ."</td>";
                      echo "<td style="."color:blue;".">" . (int)$branch_sales[$i] . "</td>";
                      
                      echo "</tr>";
                          
                      } 
                    ?>
                  
                </table>
            </div>
        </div>
          
            <?php } ?>
    </div> 

    <div class="col-lg-6">
    </div>
  </div>
  
            
  
  <div id="only_show" class=""style="text-align: right; padding-bottom: 5px;" >
                <input id="print3" class = "btn btn-success" name="Button1" type="button" value="Print">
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

<?php
$this->registerJs('
 
$("#print1").click(function(){
  //print_bills();
       var print_area1 = document.getElementById("print_area1").innerHTML;
    var original = document.body.innerHTML;
    //document.getElementById("print1").style.display.block;
    document.body.innerHTML = print_area1;
    window.print();
    document.body.innerHTML = original; 
     window.location.reload();
});  

$("#print2").click(function(){
       var print_area2 = document.getElementById("print_area2").innerHTML;
    var original = document.body.innerHTML;
    //document.getElementById("only_show").style.display.none;
    document.body.innerHTML = print_area2;
    window.print();
    document.body.innerHTML = original; 
     window.location.reload();
});  

$("#print3").click(function(){
       var print_area3 = document.getElementById("barchart_material1").innerHTML;
    var original = document.body.innerHTML;
    //document.getElementById("only_show").style.display.none;
    document.body.innerHTML = print_area3;
    window.print();
    document.body.innerHTML = original; 
     window.location.reload();
});    
');



?>