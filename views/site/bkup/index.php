<?php
use yii\helpers\Html;
use app\modules\stock\models\Stock;
use app\modules\setup\models\ItemUom;
use app\modules\stock\models\Salesorder;
use app\modules\stock\models\StockReceipt;
/* @var $this yii\web\View */

$this->title = 'My Yii Application';
?>
<div class="site-index" >

    <div class="jumbotron" style="background-color:Aqua ;">
        <h1>LI STEEL</h1>

       <h2> <p class="lead">Have A Nice Day!</p> </h2>

    </div>

    <div class="body-content">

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

    </div> 
</div>
