<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap\Modal;

use app\modules\sales\models\SalesClosing;
use app\modules\sales\models\SalesClosingDenomination;
use app\modules\stock\models\Salesorder;
use app\modules\stock\models\StockReceipt;
use app\modules\stock\models\Stock;
use app\modules\distribution\models\StockDistribution;
use app\modules\deposit\models\Deposit;
use app\modules\deposit\models\BranchCashTransfer;
use app\models\ExtraTimeRequest;

$menu_visible = true;
$now = date('H:i:s');

$closing_time = Yii::$app->db->createCommand("SELECT closing_time FROM settings")->queryOne();
$closing_time = $closing_time['closing_time'];

$is_admin = Yii::$app->user->can('admin');
if(!Yii::$app->user->isGuest && !$is_admin){
	$menu_visible = $now < $closing_time;
	if (!$menu_visible) {
		$extra_time = Yii::$app->db->createCommand("SELECT SUM(extra_time) AS extra_time FROM extra_time_request WHERE user_id = " . Yii::$app->user->id . " AND status = '1' AND DATE(created_on) = '" . date('Y-m-d') . "'")->queryOne();

		if ($extra_time) {
			$closing_time = date('H:i:s', strtotime($closing_time . '+' . $extra_time['extra_time'] . 'hour'));
			$menu_visible = $now < $closing_time;
		}
	}
}

$overtime_count = ExtraTimeRequest::find()->where(['status' => '0'])->count();
// $overtime_count = ExtraTimeRequest::find()->where(['status' => '0'])->andWhere(['=','date(created_on)',date('Y-m-d')])->count();

AppAsset::register($this);

$stock_dis= StockDistribution::find()->where('status NOT IN ("CAN","NEW","REJ")')->all();
$count_stock_dis=count($stock_dis);

$deposite= Deposit::find()->where(['status'=>"req"])->all();
$count_deposite=count($deposite);
$cash_transfer= BranchCashTransfer::find()->where(['status' =>"TRF"])->all();
$count_cash_transfer=count($cash_transfer);

$transection = $count_deposite+$count_cash_transfer;

$exp_request_count = Yii::$app->db3->createCommand("SELECT COUNT(expense_request_id) AS c FROM expense_request WHERE record_status='1'")->queryOne();
$exp_request_count = $exp_request_count['c'];

$sales_sub = Salesorder::find()->where(['sales_order_status' => 'SUB'])->count();

//checking internet connection to liandsons.com
$connected = @fsockopen("liandsons.com", 80); 
if ($connected){
	$fuel_request_count = Yii::$app->db2->createCommand("SELECT COUNT(id) AS c FROM fuel_request WHERE status='Pending (Cash Request)'")->queryOne();
	$fuel_request_count = $fuel_request_count['c'];
} else $fuel_request_count = 0;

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
	
	<style type="text/css">      
	.navbar > .container .navbar-brand, .navbar > .container-fluid .navbar-brand {
		    margin-left: -90px;
				}
	.menu-custom-padding > div > div > ul > li > a {
		padding: 10px 10px !important;
		font-size: 14px !important;
	}			
    </style>
	
</head>
<body>
	<?php
        Modal::begin([
                'header' => '<h3>Header</h3>',
                'id'    => 'modal_custom',
                'size'  => '',
                'options' => [
                    //'id' => 'kartik-modal',
                    'tabindex' => false // important for Select2 to work properly
                ],
            ]);

        echo "<div id ='modalContent'></div>";

        Modal::end();
    ?>
    <?php $this->beginBody() ?>
    <div class="wrap" style="position: relative;">

		<?php if ($is_admin) {
			echo Html::a('<span id="countdown-timer">&emsp;&emsp;&emsp;&emsp;</span>', '#!', ['url' => Url::to(['/setup/settings']), 'class' => 'openModal', 'header' => 'Update Closing Time', 'size' => 'modal-sm']);
		} else {
			echo '<span id="countdown-timer">&emsp;&emsp;&emsp;&emsp;</span>';
		} ?>

		<?php if($menu_visible){ ?>
	        <?php
	            NavBar::begin([
	                'brandLabel' => 'LI STEEL',
	                'brandUrl' => Yii::$app->homeUrl,
	                'options' => [
	                    'class' => 'navbar-inverse navbar-fixd-top menu-custom-padding',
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
	                				    'label' => 'Admin',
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
	                							  '<li class="divider"></li>'],
	                							 //['label' => 'Audit Module', 'url' => 'index.php?r=audit'],
	                               ];
	                               $menuItems [] = ['label' => 'DBBKP', 'url' => ['/purchase/purchase-order/backup']];
	                    }else{
						$menuItems []= ['label' => 'Change Password', 'url' => 'index.php?r=user/change_password'];
	                    }

	                $can_mistry_settings = Yii::$app->user->can('Mistry Settings');
	                $can_mistry_module =  Yii::$app->user->can('Mistry Module');

	                if($is_admin ||$can_mistry_module || $can_mistry_settings){
					    $menuItems []= [
						    'label' => 'Mistry', 'items' => [
						    	['label' => 'Scheme', 'url' => 'index.php?r=scheme/mistry-scheme/index', 'visible' => $is_admin || $can_mistry_settings],
						    	['label' => 'Lottery', 'url' => 'index.php?r=lottery/mistry-lottery/index', 'visible' => $is_admin || $can_mistry_settings],
						    	['label' => 'Mistry List', 'url' => 'index.php?r=mistry/mistry/index', 'visible' => $is_admin || $can_mistry_module],
						    	['label' => 'Customer Projects', 'url' => 'index.php?r=mistry/mistry/projects', 'visible' => $is_admin || $can_mistry_module],
						    	['label' => 'Item Point Settings', 'url' => 'index.php?r=mistry/mistry/item-points', 'visible' => $is_admin || $can_mistry_settings],
						    	['label' => 'Grade Point Settings', 'url' => 'index.php?r=mistry/mistry-grade-setting/index', 'visible' => $is_admin || $can_mistry_settings],
						    	['label' => 'Mistry Grades', 'url' => 'index.php?r=mistry/mistry-grade/index', 'visible' => $is_admin || $can_mistry_settings],
						    	['label' => 'Mistry Types', 'url' => 'index.php?r=mistry/mistry-type/index', 'visible' => $is_admin || $can_mistry_settings],
						    	['label' => 'View Order Requests', 'url' => 'index.php?r=mistry/mistry-view-orders/index', 'visible' => $is_admin || $can_mistry_settings],
						    ]
						];
					}

					if (Yii::$app->user->can('setup'))
						$menuItems []= ['label' => 'SetUp', 'url' => 'index.php?r=setup'];
	                     
					if(Yii::$app->user->can('admin') || Yii::$app->user->can('Sales')){
					 $menuItems []= [
					    'label' => 'Sales '.Html::tag('span', $sales_sub, ['class' => 'badge']),
						 'items' => [
								 ['label' => 'Sales Home '.Html::tag('span', $sales_sub, ['class' => 'badge']), 'url' => 'index.php?r=sales/salesorder'],
								 '<li class="divider"></li>',
								 ['label' => 'Online Sales Home', 'url' => 'index.php?r=sales/sales-order-online'],
								 '<li class="divider"></li>',
								 /* ['label' => 'Sales Delivery', 'url' => 'index.php?r=sales/online-sales-complete'],
								 '<li class="divider"></li>', */
								 //'<li class="dropdown-header">Dropdown Header</li>',
								 ['label' => 'New Sales', 'url' => 'index.php?r=sales/salesorder/create'],
								 '<li class="divider"></li>',
								 ['label' => 'Return Sales', 'url' => 'index.php?r=sales/salesreturn/returnid'],
								 '<li class="divider"></li>',
								['label' => 'Sales Responsible Report', 'url' => ['/sales/salesorder/salesreport']],
								'<li class="divider"></li>',
								['label' => 'Sales Report Detail', 'url' => ['/reporting/default/salesorder']],
							],
	               ];
					}

					 /*$menuItems []= [
					    'label' => 'Reserve',
						 'items' => [
								 ['label' => 'Reserve Home', 'url' => 'index.php?r=sales/reserve'],
								 '<li class="divider"></li>',
								 //'<li class="dropdown-header">Dropdown Header</li>',
								 ['label' => 'New Reserve', 'url' => 'index.php?r=sales/reserve/create'],
								     ],
	               ];*/

	               if($count_stock_dis<0)
	               {
	               	$menuItems[] = [
					//'label' => 'Stock',
					'label' => 'Stock' .'  '. Html::tag('span' , $count_stock_dis?$count_stock_dis:'', ['class' => 'badge']), 
								 	 

								 
						 'items' => [
						 ['label' => 'Stock view', 'url' => ['/stock/stock']],
						 '<li class="divider"></li>',
						 ['label' => 'Stock Receipt', 'url' => ['/stock/stock-receipt']],
						 '<li class="divider"></li>',
						 ['label' => 'Manual Receipt', 'url' => ['/stockManual/stock-receipt/create']],
						 '<li class="divider"></li>',
						 ['label' => 'Distribution', 'url' => ['/distribution/stock-distribution']],
						 '<li class="divider"></li>',
						 ['label' => 'Delivery', 'url' => ['/stockDelivery/stock-delivery']],
						 '<li class="divider"></li>',
						 ['label' => 'Stock Adjustment', 'url' => ['/stockadjust/stock-receipt']],
						 '<li class="divider"></li>',					
						 ['label' => 'Reserve Home', 'url' => 'index.php?r=sales/reserve'],
						 '<li class="divider"></li>',
						 //'<li class="dropdown-header">Dropdown Header</li>',
						 ['label' => 'New Reserve', 'url' => 'index.php?r=sales/reserve/create'],
						 
						 
								     
						

						 ],
				   ];
	               }
	               else
	               {
	               			$menuItems[] = [
							//'label' => 'Stock',
							'label' => 'Stock' .'  '. Html::tag('span' , $count_stock_dis?$count_stock_dis:'', ['class' => 'badge']), 
								 	 

								 
								 'items' => [
								 ['label' => 'Stock view', 'url' => ['/stock/stock']],
								 '<li class="divider"></li>',
								 ['label' => 'Stock Receipt', 'url' => ['/stock/stock-receipt']],
								 '<li class="divider"></li>',
								 ['label' => 'Manual Receipt', 'url' => ['/stockManual/stock-receipt/create']],
								 '<li class="divider"></li>',
								 ['label' => 'Distribution' .'  '. Html::tag('span' , $count_stock_dis?$count_stock_dis:'', ['class' => 'badge']), 'url' => ['/distribution/stock-distribution'], 
								 	 

								 ],
						 				
								 '<li class="divider"></li>',
								 ['label' => 'Delivery', 'url' => ['/stockDelivery/stock-delivery']],
								 '<li class="divider"></li>',
								 ['label' => 'Stock Adjustment', 'url' => ['/stockadjust/stock-receipt']],
								 
								 '<li class="divider"></li>',					
								 ['label' => 'Reserve Home', 'url' => 'index.php?r=sales/reserve'],
								 '<li class="divider"></li>',
								 //'<li class="dropdown-header">Dropdown Header</li>',
								 ['label' => 'New Reserve', 'url' => 'index.php?r=sales/reserve/create'],
								
								
								'<li class="divider"></li>',
						 //'<li class="dropdown-header">Dropdown Header</li>',
								['label' => 'Stock Account', 
								'url' => ['/stockDelivery/stock-delivery/stockaccount'],
								'visible'=>Yii::$app->user->can('admin'),],
								 '<li class="divider"></li>',
								 ['label' => 'Stock Mismatch', 'url' => 'index.php?r=site/test'],
								 '<li class="divider"></li>',
								 ['label' => 'Stock Transactions', 'url' => 'index.php?r=site/check'],
								 '<li class="divider"></li>',
								 ['label' => 'Stock Mismatch 2', 'url' => 'index.php?r=site/test2'],
								 ],
						   ];

	               }
					

			        if(Yii::$app->user->can('admin') || Yii::$app->user->can('purchase')){
					$menuItems[]=['label' => 'Purchase', 'url' => ['/purchase/purchase-order']
				   ];
					}

					if(Yii::$app->user->can('admin') || Yii::$app->user->can('Report')){
										$menuItems[]= [
										   'label' => 'Reports',
											 'items' => [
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
												 ['label' => 'Branch Sales Summary', 'url' => ['/reporting/default/branchsummerysales']],

												 '<li class="divider"></li>',
												['label' => 'Sales Status Report', 'url' => ['/sales/sales-order-stats']],

												'<li class="divider"></li>',
												['label' => 'Sales Report Summary', 'url' => ['/reporting/default/sordersummery'], 'visible' => Yii::$app->user->can('admin') || Yii::$app->user->can('Report')],

												 '<li class="divider"></li>',
												 ['label' => 'Stock Delivery', 'url' => ['/reporting/default/stockdelivery']],

													 '<li class="divider"></li>',
												 ['label' => 'Stock Receipt', 'url' => ['/reporting/default/stockreceipt']],

												  '<li class="divider"></li>',
												 ['label' => 'Stock Report', 'url' => ['/reporting/default/stockreport']],

												 '<li class="divider"></li>',
												 ['label' => 'Tax Report', 'url' => ['/reporting/default/saletax']],

												 '<li class="divider"></li>',
												 ['label' => 'GST Report', 'url' => ['/reporting/default/gst']],
											],
									  ];
					    $username = Yii::$app->user->identity->username;
					    $isAccounts = Yii::$app->user->can('Accounts');
						if($isAccounts) {
							$sales_closing_escalated = SalesClosing::find()->where(['status'=>'2', 'record_status'=>'1'])->exists();
							$sales_closing_escalated_denomination = SalesClosing::find()->where(['status'=>'2', 'record_status'=>'1'])->exists();
						} else {
							$sales_closing_escalated = 0;
							$sales_closing_escalated_denomination = 0;
						}
						$sales_closing_prompt = SalesClosing::find()->where(['status'=>'0', 'handover_to'=>$username, 'record_status'=>'1'])->exists();
						$cash_closing_prompt_denomination = SalesClosingDenomination::find()->where(['status'=>'0', 'handover_to'=>$username, 'record_status'=>'1'])->exists();
						$menuItems[] = [
							'label' => ($sales_closing_prompt || $cash_closing_prompt_denomination ||$sales_closing_escalated || $sales_closing_escalated_denomination) ? 'Closing'.Html::tag('span', '!', ['class'=>'badge']) : 'Closing',
							'items' => [
								['label'=>'Accounts Closing', 'url' => ['/sales/account-closing/index'], 'visible'=>$isAccounts],
								'<li class="divider"></li>',
								['label'=>$sales_closing_prompt || ($isAccounts && $sales_closing_escalated) ? 'Stock Closing '.Html::tag('span', '!', ['class'=>'badge']) : 'Stock Closing', 'url' => ['/sales/sales-closing/index']],
								'<li class="divider"></li>',
								// ['label'=>'Stock Closing', 'url' => ['/stock/stock-closing/index']],
								['label'=>$cash_closing_prompt_denomination || ($isAccounts && $sales_closing_escalated_denomination) ? 'Cash Closing '.Html::tag('span', '!', ['class'=>'badge']) : 'Cash Closing', 'url' => ['/sales/sales-closing-denomination/index']],
								'<li class="divider"></li>',
								['label'=>'Cash Closing Penalties', 'url' => ['/sales/sales-closing-denomination/penalties']],
							]
						];

						if ($cash_closing_prompt_denomination && Yii::$app->user->id != 1) {
							if (Yii::$app->controller->id != 'sales-closing-denomination') {
								Yii::$app->session->setFlash('warning', 'Please Accept/Escalate below Cash Closing statement to continue');
								header('Location: index.php?r=sales/sales-closing-denomination/index');
								die;
							}
						}
					}

					$menuItems[]=['label' => $exp_request_count ? 'Expenditures '.Html::tag('span', $exp_request_count, ['class' => 'badge']) : 'Expenditures', 'items' => [
							['label' => 'Expenditures', 'url' => ['/expenditure/expenditure']],
							'<li class="divider"></li>',
							['label' => 'Pending Expenditure (Labour Charge) '.Html::tag('span', $exp_request_count, ['class' => 'badge']), 'url' => ['/expenditure/expenditure/labour-charge-requests']],
							'<li class="divider"></li>',
							['label' => 'Pending Expenditure (Fuel Charge) '.Html::tag('span', $fuel_request_count, ['class' => 'badge']), 'url' => ['/expenditure/expenditure/fuel-charge-requests']]
						]
					];
					$menuItems[]=['label' => 'Recovery', 'url' => ['/recovery/recovery']];
					
					if(Yii::$app->user->can('admin') || Yii::$app->user->can('Deposite')){
					$menuItems[]=
					[
						//'label' => 'Transaction',
						'label' => 'Transaction' .'  '. Html::tag('span' , $transection?$transection:'', ['class' => 'badge']),
						'items' => [
									 ['label' => 'Deposit'.'  '. Html::tag('span' , $count_deposite?$count_deposite:'', ['class' => 'badge']), 'url' => ['/deposit/deposit']],
									 '<li class="divider"></li>',
									 ['label' => 'Branch Cash Transfer'.'  '. Html::tag('span' , $count_cash_transfer?$count_cash_transfer:'', ['class' => 'badge']), 'url' => ['/deposit/branch-cash-transfer']],
									 
									 //'url' => ['/deposit/deposit']
									 ],
				   ];
					}
					
					if(Yii::$app->user->can('admin')){
						if($overtime_count > 0){
							$menuItems []= ['label' => 'Overtime '.Html::tag('span', $overtime_count, ['class' => 'badge']) ,'url' => 'index.php?r=extra-time-request'];
						}else{
							$menuItems []= ['label' => 'Overtime ','url' => 'index.php?r=extra-time-request'];
						}
		            	
		            }else{
		            	$menuItems []= ['label' => 'Request Overtime','url' => 'index.php?r=extra-time-request/user-request'];
		            }

				    $menuItems[] = [
	                    'label' => 'Logout<div><small><small>(' . Yii::$app->user->identity->username . ')</small></small></div>',
	                    'url' => ['/site/logout'],
	                    'linkOptions' => ['data-method' => 'post']
	               	];

				    }

	            echo Nav::widget([
	                'options' => ['class' => 'navbar-nav navbar-right'],
	                'items' => $menuItems,
	                'encodeLabels' => false,
	            ]);
	            NavBar::end();
	        ?>

        <?php }else{ ?>
        	<?php
	            NavBar::begin([
	                'brandLabel' => 'LI STEEL',
	                'brandUrl' => Yii::$app->homeUrl,
	                'options' => [
	                    'class' => 'navbar-inverse navbar-fixed-top',
	                ],
	            ]);

	            	$menuItems []= ['label' => 'Request Overtime','url' => 'index.php?r=extra-time-request/user-request'];
				    $menuItems[] = [
	                    'label' => 'Logout<div><small><small>(' . Yii::$app->user->identity->username . ')</small></small></div>',
	                    'url' => ['/site/logout'],
	                    'linkOptions' => ['data-method' => 'post']
	               	];

	            echo Nav::widget([
	                'options' => ['class' => 'navbar-nav navbar-right'],
	                'items' => $menuItems,
	                'encodeLabels' => false,
	            ]);
	            NavBar::end();
	        ?>
        <?php } ?>	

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
    <style type="text/css">
    	.badge{
    		font-size: 14px;
    		background-color: #686464;
    	}
		#countdown-timer {
			position: absolute;
			top: 0;
			right: 0;
			z-index: 999999;
			color: #fff;
			background-color: #3c6cbe;
			padding: 2px 6px;
			border-radius: 6px;
		}
    </style>
	<script>
		function countdownTimeStart(){
			var countDownDate = new Date("<?= date('Y-m-d') . ' ' . $closing_time ?>").getTime();

			// Update the count down every 1 second
			var x = setInterval(function() {
				// Get todays date and time
				var now = new Date().getTime();

				// Find the distance between now an the count down date
				var distance = countDownDate - now;

				// Time calculations for days, hours, minutes and seconds
				var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
				var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
				var seconds = Math.floor((distance % (1000 * 60)) / 1000);

				// Output the result in an element with id="demo"
				document.getElementById("countdown-timer").innerHTML = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

				// If the count down is over, write some text 
				if (distance < 0) {
					clearInterval(x);
					document.getElementById("countdown-timer").innerHTML = '00:00:00';
				}
			}, 1000);
		}

		window.onload = function () {
			countdownTimeStart();
		};
	</script>
    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
