<?php

use yii\helpers\Html;

$stock_closing_items = $model->stockClosingItems;

$close_status = ['0'=>'New', '1'=>'Closed', '2'=>'Escalated to Accounts'];

$isAccounts = Yii::$app->user->can('Accounts');

?>

<div class="row">
    <div class="col-md-3">Closing Date:</div>
    <div class="col-md-3"><b><?= date('d-m-Y', strtotime($model->closing_date)) ?></b></div>
    <div class="col-md-3">Closed by:</div>
    <div class="col-md-3"><b><?= $model->closed_by ?></b></div>
</div>
<div class="row">
    <div class="col-md-3">Status:</div>
    <div class="col-md-3"><b><?= $close_status[$model->status] ?></b></div>
    <div class="col-md-3">Entry Time:</div>
    <div class="col-md-3"><b><?= date('h:i a, d-m-Y', strtotime($model->created_date)) ?></b></div>
</div>
<?php if($model->remark) { ?>
    <div class="row">
        <div class="col-md-3">Remark:</div>
        <div class="col-md-9"><b><?= $model->remark ?></b></div>
    </div>
<?php } ?>
<hr>
<table class="table table-condensed table-bordered">
    <tr>
        <th>Sl</th><th>Warehouse</th><th>Item</th><th>Uom</th><th>Qty</th>
    </tr>
    <?php foreach($stock_closing_items as $sl => $item) { ?>
        <tr>
            <td><?= $sl+1 ?></td>
            <td><?= $item->warehouse->warehouse_name ?></td>
            <td><?= $item->item->item_code ?></td>
            <td><?= $item->uom->uom_code ?></td>
            <td><?= $item->qty ?></td>
        </tr>
    <?php } ?>
</table>

<?php if($model->status=='0' && $model->handover_to==Yii::$app->user->identity->username) { ?>
    <div class="text-center">
        <?= Html::a('Accept', ['accept', 'id'=>$model->id], ['class'=>'btn btn-success', 'data-method'=>'POST', 'data-confirm'=>'Accept this Stock Closing?']) ?>
        <?= Html::a('Escalate to Accounts', ['escalate', 'id'=>$model->id], ['class'=>'btn btn-warning pull-right', 'data-method'=>'POST', 'data-confirm'=>'Escalate this Stock Closing to Acounts?']) ?>
    </div>
<?php } else if($model->status=='2' && $isAccounts) { ?>
    <div class="text-center">
        <?= Html::a('Accept', ['accept-by-accounts', 'id'=>$model->id], ['class'=>'btn btn-success', 'data-method'=>'POST', 'data-confirm'=>'Accept this Stock Closing?']) ?>
    </div>
<?php } else if($model->status=='1') { ?>
        <?php if($model->accounts_approved_by) { ?>
            <h4 class="text-center"><b><span class="text-success">Closed </span>
                <div><small>(Handed over to: <?= $model->handover_to ?>)</small></div>
                <div><small>(Accepted by: <?= $model->accepted_by ?>)</small></div>
                <div><small>(Accepted from accounts by: <?= $model->accounts_approved_by ?>)</small></div>
            </b></h4>
        <?php } else { ?>
            <h4 class="text-center"><b><span class="text-success">Closed </span>
                <div><small>(Handed over to: <?= $model->handover_to ?>)</small></div>
                <div><small>(Accepted by: <?= $model->accepted_by ?>)</small></div>
            </b></h4>
    <?php } ?>
<?php } else { ?>
    <h4 class="text-center text-primary">
        <?php if($model->status=='0') {
            echo '<h4 class="text-center text-warning">Pending Approval from:</h4>';
            echo '<h4 class="text-center text-primary">'.$model->handover_to.'</h4>';
        } else if($model->status=='2') {
            echo '<h4 class="text-center text-warning">Escalated to Accounts. Pending Approval.</h4>';
        } ?>
    </h4>
<?php } ?>
