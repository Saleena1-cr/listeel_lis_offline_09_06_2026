<?php

use yii\helpers\Html;
$this->title = 'Setup';
?>
<style type="text/css">
.card {
  word-wrap: break-word;
  background-color:#9d96962b;
   min-width: 220px;
   border-radius: 5px;
}     

.card-header {
  padding: 1rem;
}     

.shadow-sm {
  box-shadow: 0 0.5rem .3rem rgba(0, 0, 0, 0.17) !important;
}
.p-2{
     padding: 0px 20px 20px 20px;
}
.m-4 {
     margin-bottom: 30px;
}


</style>
<div class="setup-default-index">

     <div class="row ">
          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Customer</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Add New Customer', ['/setup/customer/index'], ['class' => 'btn btn-success btn-block ']) ?>
                         <?= Html::a('Add New Customer Type', ['/setup/customertype/index'], ['class' => 'btn btn-success btn-block ']) ?>
                    </div>
               </div>             
          </div>

          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Branch</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Add New Branch', ['/setup/branch/index'], ['class' => 'btn btn-success btn-block ']) ?>
                         <?= Html::a('Add New Warehouse', ['/setup/warehouse/index'], ['class' => 'btn btn-success btn-block ']) ?>
                    </div>
               </div>             
          </div>

          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Taxes</h3>
                    </div>
                    <div class="card-body p-2">
                        <?= Html::a('Setup Taxes ', ['/setup/tax/index'], ['class' => 'btn btn-success btn-block']) ?>
                    </div>
               </div>             
          </div>

          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Financial Year</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Manipulate Financial ', ['/setup/financialyear/index'], ['class' => 'btn btn-success btn-block']) ?>
                    </div>
               </div>             
          </div>
          
     </div>
     <div class="row ">     
          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Status</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Setup Status ', ['/setup/status/index'], ['class' => 'btn btn-success btn-block']) ?>
                    </div>
               </div>             
          </div>

          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Taxes</h3>
                    </div>
                    <div class="card-body p-2">
                        <?= Html::a('Setup Taxes ', ['/setup/tax/index'], ['class' => 'btn btn-success btn-block']) ?>
                    </div>
               </div>             
          </div>

          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Sales Closing Heads</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Sales Closing Head Types', ['/sales/sales-closing-type'], ['class'=>'btn btn-success btn-block']) ?>
                    </div>
               </div>             
          </div>

          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Driver</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Add New Driver', ['/setup/driver/index'], ['class' => 'btn btn-success btn-block']) ?>
                    </div>
               </div>             
          </div>
     </div>     
     <div class="row ">     
          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Truck</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Add Truck Type', ['/setup/truck-type/index'], ['class' => 'btn btn-success btn-block']) ?>
                         <?= Html::a('Add New Truck', ['/setup/truck/index'], ['class' => 'btn btn-success btn-block']) ?>
                         <?= Html::a('Assign Truck', ['/setup/truck-assign/index'], ['class' => 'btn btn-success btn-block']) ?>
                    </div>
               </div>             
          </div>
          
          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Mistry</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Add Mistry Type', ['/mistry/mistry-type/index'], ['class'=>'btn btn-success btn-block']) ?>
                         <?= Html::a('Add Mistry Grade', ['/mistry/mistry-grade/index'], ['class'=>'btn btn-success btn-block']) ?>
                         <?= Html::a('Add New Mistry', ['/mistry/mistry/index'], ['class'=>'btn btn-success btn-block']) ?>
                         <?= Html::a('Mistry Order View Request', ['/mistry/mistry-view-orders/index'], ['class'=>'btn btn-success btn-block']) ?>
                         <?= Html::a('Mistry Grade Setting', ['/mistry/mistry-grade-setting/index'], ['class'=>'btn btn-success btn-block']) ?>
                         <?= Html::a('Scheme', ['/scheme/mistry-scheme/index'], ['class'=>'btn btn-success btn-block']) ?>
                         <?= Html::a('Lottery', ['/lottery/mistry-lottery/index'], ['class'=>'btn btn-success btn-block']) ?>
                    </div>
               </div>             
          </div>

          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Item</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Setup Item ', ['/setup/item/index'], ['class' => 'btn btn-success btn-block']) ?>
                         <?= Html::a('Setup Item Type', ['/setup/itemtype/index'], ['class' => 'btn btn-success btn-block']) ?>
                         <?= Html::a('Setup Item Uom', ['/setup/itemuom/index'], ['class' => 'btn btn-success btn-block']) ?>
                         <?= Html::a('Setup Item Tax', ['/setup/itemtax/index'], ['class' => 'btn btn-success btn-block']) ?>
                    </div>
               </div>             
          </div>

          <div class="col-sm-3">
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Supplier</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Setup Supplier ', ['/setup/supplier/index'], ['class' => 'btn btn-success btn-block']) ?>
                         <?= Html::a('Setup Supplier Type', ['/setup/suppliertype/index'], ['class' => 'btn btn-success btn-block']) ?>
                         <?= Html::a('Setup Supplier Items', ['/setup/supplieritem/index'], ['class' => 'btn btn-success btn-block']) ?>
                    </div>
               </div>
          </div>

     </div>
     <div class="row ">     
          <div class="col-sm-3">  
               <div class="card shadow-sm m-4">
                    <div class="card-header">
                      <h3 class="text-dark text-center">Settings</h3>
                    </div>
                    <div class="card-body p-2">
                         <?= Html::a('Company Settings', ['/setup/settings'], ['class' => 'btn btn-success btn-block']) ?>
                    </div>
               </div>
          </div>
     </div>


      
<!-- 

<div class = "row">
    <div class = "col-sm-6">
    <h1> Customer </h1>
    <p>
         <?//= Html::a('Add New Customer', ['/setup/customer/index'], ['class' => 'btn btn-info']) ?>
         <?//= Html::a('Add New Customer Type', ['/setup/customertype/index'], ['class' => 'btn btn-info']) ?>
    </p>
    </div>
    <div class = "col-sm-4">
    <h1> Branch </h1>
    <p>
         <?//= Html::a('Add New Branch', ['/setup/branch/index'], ['class' => 'btn btn-success']) ?>
         <?//= Html::a('Add New Warehouse', ['/setup/warehouse/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>
	
	<div class = "col-sm-1">
		
	</div>
</div>

<div class = "row">
    <div class = "col-sm-6">
    <h1> Item </h1>
    <p>
         <?//= Html::a('Setup Item ', ['/setup/item/index'], ['class' => 'btn btn-success']) ?>
         <?//= Html::a('Setup Item Type', ['/setup/itemtype/index'], ['class' => 'btn btn-success']) ?>
         <?//= Html::a('Setup Item Uom', ['/setup/itemuom/index'], ['class' => 'btn btn-success']) ?>
         <?//= Html::a('Setup Item Tax', ['/setup/itemtax/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>
    <div class = "col-sm-5">
    <h1> Financial Year </h1>
    <p>
         <?//= Html::a('Manipulate Financial ', ['/setup/financialyear/index'], ['class' => 'btn btn-info']) ?>
    </p>
    </div>
</div>


<div class= "row">
    <div class= "col-sm-6">
    <h1> Supplier </h1>
    <p>
         <?//= Html::a('Setup Supplier ', ['/setup/supplier/index'], ['class' => 'btn btn-info']) ?>
         <?//= Html::a('Setup Supplier Type', ['/setup/suppliertype/index'], ['class' => 'btn btn-info']) ?>
         <?//= Html::a('Setup Supplier Items', ['/setup/supplieritem/index'], ['class' => 'btn btn-info']) ?>
    </p>
    </div>
    <div class = "col-sm-2">
    <h1> Status </h1>
    <p>
         <?//= Html::a('Setup Status ', ['/setup/status/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>
	<div class = "col-sm-3">
    <h1> Online Status </h1>
    <p>
         <?//= Html::a('Setup Online Status ', ['/setup/online-status/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>


<div class= "row">
    <div class= "col-sm-6">
    <h1> Taxes </h1>
    <p>
         <?//= Html::a('Setup Taxes ', ['/setup/tax/index'], ['class' => 'btn btn-success']) ?>
    </p>
    </div>
    <div class= "col-sm-6">
    <h1> Unit of Measurment </h1>
    <p>
         <?//= Html::a('Setup Taxes ', ['/setup/uom/index'], ['class' => 'btn btn-info']) ?>
    </p>
    </div>
</div>

<div class="row">
	<div class='col-sm-2'>
		<h2>Truck Type</h2>
		<?//= Html::a('Add Truck Type', ['/setup/truck-type/index'], ['class' => 'btn btn-success']) ?>
	</div>

	<div class='col-sm-2'>
		<h2>Truck</h2>
		<?//= Html::a('Add New Truck', ['/setup/truck/index'], ['class' => 'btn btn-success']) ?>
	</div>
	
	<div class='col-sm-2'>
		<h2>Driver</h2>
		<?//= Html::a('Add New Driver', ['/setup/driver/index'], ['class' => 'btn btn-success']) ?>
	</div>
	
	<div class='col-sm-3'>
		<h2>Truck Assign</h2>
		<?//= Html::a('Assign Truck', ['/setup/truck-assign/index'], ['class' => 'btn btn-success']) ?>
	</div>
</div>
<div class="row">
    <div class="col-sm-4">
        <h2>Sales Closing Heads</h2>
        <?//= Html::a('Sales Closing Head Types', ['/sales/sales-closing-type'], ['class'=>'btn btn-success']) ?>
    </div>
</div>

<div class="row">
    <div class="col-sm-4">
        <h2>Mistry Type</h2>
        <?//= Html::a('Add Mistry Type', ['/mistry/mistry-type/index'], ['class'=>'btn btn-success']) ?>
    </div>
</div>

</div>
 -->