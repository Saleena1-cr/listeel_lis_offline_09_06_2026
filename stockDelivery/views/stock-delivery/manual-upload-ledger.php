<?php

use yii\helpers\Html;
use yii\helpers\Url;

$upload_ledger_url = Url::to(['/stockDelivery/stock-delivery/upload-ledger', 'sales_order_id' => '']);

?>
<br>
<div style="padding: 2rem;">
  <?php if ($sales_order['include_ledger'] == '0') { ?>
    <small><p class="bg-warning" style="padding: 1rem;"><b class="text-warning">Warning: Client's "INCLUDE LEDGER" setting is set to "NO". Ledger can still be uploaded manually using the <span class="text-primary">Upload Ledger</span> button below.</b></p></small>
    <br>
  <?php } ?>

  <?php if ($credit_uploaded) { ?>
    <p>
      <b class="text-success">Credit ledger uploaded.</b>
    </p>
  <?php } else { ?>
    <p>
      <b class="text-info">Note: Credit ledger is not yet uploaded. It will be automatically uploaded at the time of stock deivery or while manually uploading debit ledger below.</b>
    </p>
  <?php } ?>
  <br>
  <p><b>Delivered Items</b></p>
  <br>
  <?= $stock_delivery_data ? '' : 'Items not yet delivered.' ?>
  <?php foreach ($stock_delivery_data as $stock_delivery_id => $stock_delivery) { ?>

    <div class="row">
      <div class="col-md-6">
        <p>Stock delivery <b>#<?= $stock_delivery_id ?></b></p>
      </div>
      <div class="col-md-6 text-right">
        <?= $stock_delivery['debit_uploaded'] ? '<b class="text-success">Ledger uploaded</b>' : Html::button('Upload Ledger', ['class' => 'btn btn-xs btn-primary upload-ledger', 'sales_order_id' => $sales_order['id'], 'stock_delivery_id' => $stock_delivery_id]) ?>
      </div>
    </div>
    
    <table class="table table-striped">
      <tr>
        <th>Sl</th><th>Item</th><th>Qty</th>
      </tr>
      <?php foreach ($stock_delivery['items'] as $sl => $item) { ?>
        <tr>
          <td><?= $sl + 1 ?></td>
          <td><?= $item['item_code'] . ' ' . $item['uom_code'] ?></td>
          <td><?= $item['item_qty'] ?></td>
        </tr>
      <?php } ?>
    </table>
    <br>
  <?php } ?>

  <div class="text-center">
    <button id="close-btn" class="btn btn-sm btn-default">Close</button>
  </div>

</div>

<?php
$this->registerJs(<<<JS
$(".upload-ledger").click(function() {
  let btn = $(this);
  btn.prop("disabled", true);
  btn.text("Uploading...");

  const sales_order_id = btn.attr("sales_order_id");
  const stock_delivery_id = btn.attr("stock_delivery_id");

  $.post("$upload_ledger_url" + sales_order_id + "&stock_delivery_id=" + stock_delivery_id, function(data) {
    if (data) {
      btn.replaceWith('<b class="text-success">Ledger uploaded</b>');
    } else {
      btn.prop("disabled", false);
      btn.prop("Upload ledger");
    }
  });
});

$("#close-btn").click(function() {
  $("#ledger-modal").modal("hide");
});
JS
);
