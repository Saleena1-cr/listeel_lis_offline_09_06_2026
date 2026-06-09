<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "reserve".
 *
 * @property integer $id
 * @property integer $branch_id
 * @property string $reserve_status
 * @property string $reserve_date
 * @property string $reserve_till_date
 * @property string $reserve_by
 * @property string $reserve_remarks
 * @property Branch $branch
 * @property ReservedItem[] $reservedItems
 */
class Reserve extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'reserve';
    }
	public $total;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['branch_id','reserve_till_date'], 'required'],
            [['id', 'branch_id'], 'integer'],
            [['reserve_date', 'reserve_till_date'], 'safe'],
            [['reserve_status'], 'string', 'max' => 3],
            [['reserve_by'], 'string', 'max' => 10],
            [['reserve_remarks'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'branch_id' => 'Branch ID',
            'reserve_status' => 'Reserve Status',
            'reserve_date' => 'Reserve Date',
            'reserve_till_date' => 'Reserve Till Date',
            'reserve_by' => 'Reserve By',
            'reserve_remarks' => 'Reserve Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'branch_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReservedItems()
    {
        return $this->hasMany(ReservedItem::className(), ['reserved_id' => 'id']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {

            if (!empty($this->reserve_till_date)) {
                $this->reserve_till_date = date(
                    'Y-m-d',
                    strtotime($this->reserve_till_date)
                );
            }

            return true;
        }

        return false;
    }
}
