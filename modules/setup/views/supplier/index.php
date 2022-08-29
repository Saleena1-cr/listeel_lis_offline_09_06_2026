<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\SupplierSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Suppliers';
$this->params['breadcrumbs'][] = $this->title;
?>

<a href="/listeel/web/index.php?r=setup/suppliertype/index">Setup Supplier Type</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/supplieritem/index">Setup Supplier Item</a>


<div class="supplier-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php //echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Supplier', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'supplier_active_status',
            'supplier_code',
            'supplier_name',
            'supplierType.supplier_type',
             'supplier_address',
             'supplier_contact',
            // 'supplier_updated_by',
            // 'supplier_updated_on',
            // 'supplier_update_ops',
            // 'supplier_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
