<?php

use yii\helpers\Html;


?>
<div class="mistry-view-orders-view panel-body">
    <div class="row">
        <div class="col-md-6">
            <div><span style="font-weight: bold;" class="text-muted">Order No :</span> <?= $order['sales_order_no'] ?></div>
        </div>
        <div class="col-md-6">
            <div><span style="font-weight: bold;" class="text-muted">Date :</span> <?= $order['created_date']?></div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div> <span style="font-weight: bold;" class="text-muted">Customer Name : </span> <?= $order['customer_name']?> </div>
        </div>
        <div class="col-md-6">
            <div> <span style="font-weight: bold;" class="text-muted">Address : </span> <?= $order['customer_address']?></div>
        </div>
    </div>
    <div class="h4 text-muted">Item Lists</div>
    <?php $total = 0; 
    foreach ($orderItems as $key => $orderItem) { ?>
        <div class="row">
            <div class="col-md-6">
                <div><span style="font-weight: bold;" class="text-muted">Item Name : </span><?= $orderItem['item_code']?></div>
            </div>
            <div class="col-md-3">
                <div><span style="font-weight: bold;" class="text-muted">Quantity : </span> <?= (int)$orderItem['sales_item_qty'] .' '. $orderItem['uom_code'] ?></div>
            </div>
            <div class="col-md-3">
                <div><span style="font-weight: bold;" class="text-muted">Amount : </span>Rs <?= (int)$orderItem['sales_item_price_with_tax']?></div>
            </div>
        </div>
    <?php 
        $total = $total + $orderItem['sales_item_price_with_tax'];
    } ?>
    <div class="row">
        <div class="col-md-offset-9 col-md-6">
            <div class="h4">Total : <?= $total ?></div>
        </div>
    </div>

    

</div>
