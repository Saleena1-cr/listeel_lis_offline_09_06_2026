<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

use kartik\select2\Select2;
use app\modules\setup\models\Customer;
use app\modules\sales\models\SalesOrder;
use app\modules\sales\models\SalesOrderInvoice;
use app\modules\sales\models\Salespayment;
use app\modules\purchase\models\PaymentOption;
use app\modules\distribution\models\Branch;
/* @var $this yii\web\View */
/* @var $model app\modules\recovery\models\Recovery */
/* @var $form yii\widgets\ActiveForm */
?>

<?php 
$branches = Branch::find()->all();
$sum = 0;

echo '<h1>Today\'s Detail</h1>';
echo '<div class="row">';
	foreach ($branches as $branch) {
		
		echo '<div class="col-lg-3 col-md-6">';
		echo '<h3>'.$branch->branch_name.'</h3>';
		echo '<table class="table table-bordered">';
			foreach($sales as $sale)
			{
				
				$advance = 0;
				$due = 0;

				if($sale['branch_id'] == $branch->id )
				{
					//finding due and advance of the day
		            	$salesorder = Salesorder::find()->where('DATE(`sales_order_updated_on`) = CURDATE()')->andWhere(['branch_id' => $branch->id])->all();

		            	$salesorderCount = Salesorder::find()->where('DATE(`sales_order_updated_on`) = CURDATE()')->andWhere(['branch_id' => $branch->id])->count();
		            	if($salesorderCount > 0)
		            	{
		            		foreach ($salesorder as $salesOne)
		            		{
			                	if($invoice = Salesorderinvoice::findOne(['sales_order_id' => $salesOne->id]))
			                	{
			                    	$paid = Salespayment::find()->where(['sales_order_invoice_id' => $invoice->id])->sum('sales_payment_amt');

				                    $amount = $salesOne->sales_order_net_total - $paid;

				                    if($amount > 0)
				                    {
			                        	$due = $due + $amount;
			                    	}

			                    	if($amount < 0)
			                    	{
			                        	$advance = $advance + ($amount * (-1));
			                    	}
			                	}
			            	}
		            	}
	            	//-------
					echo '<tr class = "danger">';
					echo '<td colspan="2">';
					echo "SALES";
					echo '</td>';
					echo '</tr>';
					echo '<tr class = "success">';
					echo '<td>';
					echo " Sales Total ";
					echo '</td>';
					echo '<td>';
					echo $sale['today_sales'];
					echo '</td>';
					echo '</tr>';
					if($due > 0){
						echo '<tr><td>';
						echo "Sundary";
						echo '</td>';
						echo '<td>';
						echo $due;
						echo '</td>';
						echo '</tr>';						
					}
					if($advance > 0){
						echo '<tr><td>';
						echo "Advance";
						echo '</td>';
						echo '<td>';
						echo $advance;
						echo '</td>';	
						echo '</tr>';					
					}
					
				}
			}

			foreach($querySalesPayment as $payment)
			{
				if($payment['pBranch'] == $branch->id )
				{
					echo '<tr class = "success">';
					echo '<td>';
					echo "Cash sales";
					echo '</td>';
					echo '<td>';
					echo $payment['Total_payment'];
					echo '</td>';
					echo '</tr>';
				}
			}
					
			foreach($expenditure as $expen)
			{
				if($expen['eBranch'] == $branch->id){
					echo '<tr class = "danger">';
					echo '<td>';
					echo " Expenditure Total ";
					echo '</td>';
					echo '<td>';
					echo $expen['expenses'];
					echo '</td>';
					echo '</tr>';
				}				
			}
			
			foreach($recovery as $rec)
			{
				if($rec['rBranch'] == $branch->id){
					echo '<tr class = "danger">';
					echo '<td>';
					echo " Recovery Total ";
					echo '</td>';
					echo '<td>';
					echo $rec['recover'];
					echo '</td>';
					echo '</tr>';
				}
			}


			
		echo '</table>';
		echo '</div>';	
	}
echo '</div>';
?>



