<?php

use yii\helpers\Html;
$this->title = 'Setup';
?>

<div class="setup-default-index">
<div class = "row">
    <div class = "col-sm-6">
    <h1> Customer </h1>
    <p>
         <?= Html::a('Add New Customer', ['/setup/customer/index'], ['class' => 'btn btn-info']) ?>
         <?= Html::a('Add New Customer Type', ['/setup/customertype/index'], ['class' => 'btn btn-info']) ?>
    </p>
    </div>
    <div class = "col-sm-4">
    <h1> Branch </h1>
    <p>
         <?= Html::a('Add New Branch', ['/setup/branch/index'], ['class' => 'btn btn-success']) ?>
         <?= Html::a('Add New Warehouse', ['/setup/warehouse/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>
	
	<div class = "col-sm-1">
		
	</div>
</div>

<div class = "row">
    <div class = "col-sm-6">
    <h1> Item </h1>
    <p>
         <?= Html::a('Setup Item ', ['/setup/item/index'], ['class' => 'btn btn-success']) ?>
         <?= Html::a('Setup Item Type', ['/setup/itemtype/index'], ['class' => 'btn btn-success']) ?>
         <?= Html::a('Setup Item Uom', ['/setup/itemuom/index'], ['class' => 'btn btn-success']) ?>
         <?= Html::a('Setup Item Tax', ['/setup/itemtax/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>
    <div class = "col-sm-5">
    <h1> Financial Year </h1>
    <p>
         <?= Html::a('Manipulate Financial ', ['/setup/financialyear/index'], ['class' => 'btn btn-info']) ?>
    </p>
    </div>
</div>


<div class= "row">
    <div class= "col-sm-6">
    <h1> Supplier </h1>
    <p>
         <?= Html::a('Setup Supplier ', ['/setup/supplier/index'], ['class' => 'btn btn-info']) ?>
         <?= Html::a('Setup Supplier Type', ['/setup/suppliertype/index'], ['class' => 'btn btn-info']) ?>
         <?= Html::a('Setup Supplier Items', ['/setup/supplieritem/index'], ['class' => 'btn btn-info']) ?>
    </p>
    </div>
    <div class = "col-sm-2">
    <h1> Status </h1>
    <p>
         <?= Html::a('Setup Status ', ['/setup/status/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>
	<div class = "col-sm-3">
    <h1> Online Status </h1>
    <p>
         <?= Html::a('Setup Online Status ', ['/setup/online-status/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>


<div class= "row">
    <div class= "col-sm-6">
    <h1> Taxes </h1>
    <p>
         <?= Html::a('Setup Taxes ', ['/setup/tax/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>
    <div class= "col-sm-6">
    <h1> Unit of Measurment </h1>
    <p>
         <?= Html::a('Setup Taxes ', ['/setup/uom/index'], ['class' => 'btn btn-info']) ?>
    </p>
    </div>
</div>

<div class="row">
	<div class='col-sm-2'>
		<h2>Truck Type</h2>
		<?= Html::a('Add Truck Type', ['/setup/truck-type/index'], ['class' => 'btn btn-success']) ?>
	</div>

	<div class='col-sm-2'>
		<h2>Truck</h2>
		<?= Html::a('Add New Truck', ['/setup/truck/index'], ['class' => 'btn btn-success']) ?>
	</div>
	
	<div class='col-sm-2'>
		<h2>Driver</h2>
		<?= Html::a('Add New Driver', ['/setup/driver/index'], ['class' => 'btn btn-success']) ?>
	</div>
	
	<div class='col-sm-3'>
		<h2>Truck Assign</h2>
		<?= Html::a('Assign Truck', ['/setup/truck-assign/index'], ['class' => 'btn btn-success']) ?>
	</div>
</div>
<div class="row">
    <div class="col-sm-4">
        <h2>Sales Closing Heads</h2>
        <?= Html::a('Sales Closing Head Types', ['/sales/sales-closing-type'], ['class'=>'btn btn-success']) ?>
    </div>
</div>

</div>
