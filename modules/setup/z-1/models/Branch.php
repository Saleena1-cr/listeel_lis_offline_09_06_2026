<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "branch".
 *
 * @property integer $id
 * @property string $branch_code
 * @property string $branch_active_status
 * @property string $branch_name
 * @property string $branch_address
 * @property string $branch_contact
 * @property string $branch_updated_by
 * @property string $branch_updated_on
 * @property string $branch_update_ops
 * @property string $branch_remarks
 *
 * @property Reserve[] $reserves
 * @property SalesOrder[] $salesOrders
 * @property StockDelivery[] $stockDeliveries
 * @property Warehouse[] $warehouses
 */
class Branch extends \yii\db\ActiveRecord
{
    
	public function behaviors()
    {
        return [
            'AuditTrailBehavior' => [
                'class' => 'bedezign\yii2\audit\AuditTrailBehavior',
                // Array with fields to save. You don't need to configure both `allowed` and `ignored`
                // 'allowed' => ['some_field'],
                // Array with fields to ignore. You don't need to configure both `allowed` and `ignored`
                //'ignored' => ['another_field'],
                // Array with classes to ignore
                // 'ignoredClasses' => ['common\models\Model'],
                // Is the behavior is active or not
                'active' => true,
                // Date format to use in stamp - set to "Y-m-d H:i:s" for datetime or "U" for timestamp
                'dateFormat' => 'Y-m-d H:i:s',
            ]
        ];
    }
	
	
	/**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'branch';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['branch_updated_on'], 'safe'],
            [['branch_code', 'branch_updated_by'], 'string', 'max' => 10],
            [['branch_active_status'], 'string', 'max' => 1],
            [['branch_name'], 'string', 'max' => 20],
            [['branch_address', 'branch_contact'], 'string', 'max' => 45],
            [['branch_update_ops'], 'string', 'max' => 3],
            [['branch_remarks'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'branch_code' => 'Branch Code',
            'branch_active_status' => 'Branch Active Status',
            'branch_name' => 'Branch Name',
            'branch_address' => 'Branch Address',
            'branch_contact' => 'Branch Contact',
            'branch_updated_by' => 'Branch Updated By',
            'branch_updated_on' => 'Branch Updated On',
            'branch_update_ops' => 'Branch Update Ops',
            'branch_remarks' => 'Branch Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReserves()
    {
        return $this->hasMany(Reserve::className(), ['branch_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrders()
    {
        return $this->hasMany(SalesOrder::className(), ['branch_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockDeliveries()
    {
        return $this->hasMany(StockDelivery::className(), ['branch_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getWarehouses()
    {
        return $this->hasMany(Warehouse::className(), ['branch_id' => 'id']);
    }
}
