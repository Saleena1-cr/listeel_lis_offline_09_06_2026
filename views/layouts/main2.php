<?php
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;
use app\widgets\Alert;


use app\modules\stock\models\Salesorder;
use app\modules\stock\models\StockReceipt;
use app\modules\stock\models\Stock;

/* @var $this \yii\web\View */
/* @var $content string */

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
	<script src="js/mfs100.js"></script>
	<script language="javascript" type="text/javascript" src="js/js.js"></script>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
    <?php $this->beginBody() ?>
    <div class="wrap">
        <?php
            NavBar::begin([
                'brandLabel' => 'LI STEEL',
                'brandUrl' => Yii::$app->homeUrl,
                'options' => [
                    'class' => 'navbar-inverse navbar-fixed-top',
                ],
            ]);

                /*$menuItems = [
                   ['label' => 'Home', 'url' => ['/site/index']],

               ];*/

               //to check wheather new fiscal year change or not
               $stock = Stock::find()->all();
               $stockReceipt = StockReceipt::find()->all();
               $sales = Salesorder::find()->all();

			   if (Yii::$app->user->isGuest)
			   {
			    $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
                }else if( $stock != null && ($stockReceipt == null || $sales == null)){
              		$menuItems[] = " ";
                }
				else
				{
				   if(Yii::$app->user->can('admin')){
                                   $menuItems []= [
                				    'label' => 'Users',
                					 'items' => [
											 ['label' => 'Opening Stock', 'url' => 'index.php?r=openingStock/stock-receipt'],
                							 '<li class="divider"></li>',
                							 ['label' => 'Sign Up', 'url' => 'index.php?r=site/signup'],
                							 '<li class="divider"></li>',
                							  ['label' => 'Users', 'url' => 'index.php?r=user/index'],
                							// '<li class="divider"></li>',
                                           //   ['label' => 'Change Password', 'url' => 'index.php?r=user/change_password'],
                                            '<li class="divider"></li>',
                							 ['label' => 'Admin Module', 'url' => 'index.php?r=admin'],
                							  '<li class="divider"></li>',
                							 //['label' => 'Audit Module', 'url' => 'index.php?r=audit'],
                							    ],
                               ];
                               $menuItems []= ['label' => 'Data BackUp', 'url' => ['/purchase/purchase-order/backup']];
                    }else{
					$menuItems []= ['label' => 'Change Password', 'url' => 'index.php?r=user/change_password'];
                    }

			    $menuItems []= ['label' => 'Set Up', 'url' => 'index.php?r=setup'];
                        /*$menuItems []= [
					'label' => 'Setup',
					'items' => [
						 ['label' => 'Setup Branch', 'url' => 'index.php?r=setup/branch/index'],
						     '<li class="divider"></li>',
						 ['label' => 'Setup Customer', 'url' => 'index.php?r=setup/customer/index'],
						     '<li class="divider"></li>',
			             ['label' => 'Setup Financial Year', 'url' => 'index.php?r=setup/financialyear/index'],
			                 '<li class="divider"></li>',
						 ['label' => 'Setup Item', 'url' => 'index.php?r=setup/item/index'],
						     '<li class="divider"></li>',
						 ['label' => 'Setup Status', 'url' => 'index.php?r=setup/status/index'],
						     '<li class="divider"></li>',
						 ['label' => 'Setup Supplier', 'url' => 'index.php?r=setup/supplier/index'],
						     '<li class="divider"></li>',
			             ['label' => 'Setup Tax', 'url' => 'index.php?r=setup/tax/index'],
			                 '<li class="divider"></li>',
						 ['label' => 'Setup UOM', 'url' => 'index.php?r=setup/uom/index'],
		     					],
                       ];*/
				if(Yii::$app->user->can('admin') || Yii::$app->user->can('Sales')){
				 $menuItems []= [
				    'label' => 'Sales',
					 'items' => [
							 ['label' => 'Sales Home', 'url' => 'index.php?r=sales/salesorder'],
							 '<li class="divider"></li>',
							 //'<li class="dropdown-header">Dropdown Header</li>',
							 ['label' => 'New Sales', 'url' => 'index.php?r=sales/salesorder/create'],
							 '<li class="divider"></li>',
							 ['label' => 'Return Sales', 'url' => 'index.php?r=sales/salesreturn/returnid'],
							     ],
               ];
				}

				 $menuItems []= [
				    'label' => 'Reserve',
					 'items' => [
							 ['label' => 'Reserve Home', 'url' => 'index.php?r=sales/reserve'],
							 '<li class="divider"></li>',
							 //'<li class="dropdown-header">Dropdown Header</li>',
							 ['label' => 'New Reserve', 'url' => 'index.php?r=sales/reserve/create'],
							     ],
               ];

				$menuItems[] = [
				'label' => 'Stock',
					 'items' => [
					 ['label' => 'Stock view', 'url' => ['/stock/stock']],
					 ['label' => 'Stock Receipt', 'url' => ['/stock/stock-receipt']],
					 ['label' => 'Manual Receipt', 'url' => ['/stockManual/stock-receipt/create']],
					 ['label' => 'Distribution', 'url' => ['/distribution/stock-distribution']],
					 ['label' => 'Delivery', 'url' => ['/stockDelivery/stock-delivery']],
					 ['label' => 'Stock Adjustment', 'url' => ['/stockadjust/stock-receipt']],
					 ],
			   ];

		        if(Yii::$app->user->can('admin') || Yii::$app->user->can('purchase')){
				$menuItems[]=['label' => 'Purchase', 'url' => ['/purchase/purchase-order']
			   ];
				}

				if(Yii::$app->user->can('admin') || Yii::$app->user->can('Report')){
									$menuItems[]= [
									   'label' => 'Reporting',
										 'items' => [

											 '<li class="divider"></li>',
											 ['label' => 'Item List', 'url' => ['/reporting/default/itemlist']],

											 '<li class="divider"></li>',
											 ['label' => 'Item Discount', 'url' => ['/reporting/default/itemdiscount']],

											  '<li class="divider"></li>',
											 ['label' => 'Low Stock', 'url' => ['/reporting/default/lowstock']],

											 '<li class="divider"></li>',
											 ['label' => 'Purchase Report', 'url' => ['/reporting/default/purchaseitem']],

											  '<li class="divider"></li>',
											 ['label' => 'Reserved Sales', 'url' => ['/reporting/default/reservedsales']],

											 '<li class="divider"></li>',
											 ['label' => 'Sales Report Detail', 'url' => ['/reporting/default/salesorder']],

											 '<li class="divider"></li>',
											 ['label' => 'Sales Report Summary', 'url' => ['/reporting/default/sordersummery']],
											 
											 '<li class="divider"></li>',
											 ['label' => 'Branch Sales Summary', 'url' => ['/reporting/default/branchsummerysales']],

											 '<li class="divider"></li>',
											 ['label' => 'Stock Delivery', 'url' => ['/reporting/default/stockdelivery']],

												 '<li class="divider"></li>',
											 ['label' => 'Stock Receipt', 'url' => ['/reporting/default/stockreceipt']],

											  '<li class="divider"></li>',
											 ['label' => 'Stock Report', 'url' => ['/reporting/default/stockreport']],

											 '<li class="divider"></li>',
											 ['label' => 'Tax Report', 'url' => ['/reporting/default/saletax']],
										],
								  ];
				}

				$menuItems[]=['label' => 'Expenditure', 'url' => ['/expenditure/expenditure']];
				$menuItems[]=['label' => 'Recovery', 'url' => ['/recovery/recovery']];

			    $menuItems[] = [
                    'label' => 'Logout (' . Yii::$app->user->identity->username . ')',
                    'url' => ['/site/logout'],
                    'linkOptions' => ['data-method' => 'post']
               ];

			     }

            echo Nav::widget([
                'options' => ['class' => 'navbar-nav navbar-right'],
                'items' => $menuItems,
            ]);
            NavBar::end();
        ?>

        <div class="container">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= Alert::widget() ?>
        <?= $content ?>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
        <p class="pull-left">&copy; LI Steel <?= date('Y') ?></p>
        <p class="pull-right"> Powered By: <a href="http://globizs.com" target="_blank">Globizs Web Solutions Pvt.Ltd.</a> <? //= Yii::powered() ?></p>
        </div>
    </footer>

    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
