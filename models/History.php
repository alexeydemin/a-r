<?php

namespace app\models;

use app\models\traits\ObjectNameTrait;
use app\widgets\HistoryList\enums\HistoryEventType;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "{{%history}}".
 *
 * @property integer $id
 * @property string $ins_ts
 * @property integer $customer_id
 * @property string $event
 * @property string $object
 * @property integer $object_id
 * @property string $message
 * @property string $detail
 * @property integer $user_id
 *
 * @property string $eventText
 *
 * @property Customer $customer
 * @property User $user
 *
 * @property Task $task
 * @property Sms $sms
 * @property Call $call
 */
class History extends ActiveRecord
{
    use ObjectNameTrait;

    /**
     * @deprecated Use HistoryEventType::TASK_CREATED instead
     */
    const EVENT_CREATED_TASK = HistoryEventType::TASK_CREATED;
    /**
     * @deprecated Use HistoryEventType::TASK_UPDATED instead
     */
    const EVENT_UPDATED_TASK = HistoryEventType::TASK_UPDATED;
    /**
     * @deprecated Use HistoryEventType::TASK_COMPLETED instead
     */
    const EVENT_COMPLETED_TASK = HistoryEventType::TASK_COMPLETED;

    /**
     * @deprecated Use HistoryEventType::SMS_INCOMING instead
     */
    const EVENT_INCOMING_SMS = HistoryEventType::SMS_INCOMING;
    /**
     * @deprecated Use HistoryEventType::SMS_OUTGOING instead
     */
    const EVENT_OUTGOING_SMS = HistoryEventType::SMS_OUTGOING;

    /**
     * @deprecated Use HistoryEventType::CALL_INCOMING instead
     */
    const EVENT_INCOMING_CALL = HistoryEventType::CALL_INCOMING;
    /**
     * @deprecated Use HistoryEventType::CALL_OUTGOING instead
     */
    const EVENT_OUTGOING_CALL = HistoryEventType::CALL_OUTGOING;

    /**
     * @deprecated Use HistoryEventType::FAX_INCOMING instead
     */
    const EVENT_INCOMING_FAX = HistoryEventType::FAX_INCOMING;
    /**
     * @deprecated Use HistoryEventType::FAX_OUTGOING instead
     */
    const EVENT_OUTGOING_FAX = HistoryEventType::FAX_OUTGOING;

    /**
     * @deprecated Use HistoryEventType::CUSTOMER_TYPE_CHANGE instead
     */
    const EVENT_CUSTOMER_CHANGE_TYPE = HistoryEventType::CUSTOMER_TYPE_CHANGE;
    /**
     * @deprecated Use HistoryEventType::CUSTOMER_QUALITY_CHANGE instead
     */
    const EVENT_CUSTOMER_CHANGE_QUALITY = HistoryEventType::CUSTOMER_QUALITY_CHANGE;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%history}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['ins_ts'], 'safe'],
            [['customer_id', 'object_id', 'user_id'], 'integer'],
            [['event'], 'required'],
            [['message', 'detail'], 'string'],
            [['event', 'object'], 'string', 'max' => 255],
            [['customer_id'], 'exist', 'skipOnError' => true, 'targetClass' => Customer::class, 'targetAttribute' => ['customer_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'ins_ts' => Yii::t('app', 'Ins Ts'),
            'customer_id' => Yii::t('app', 'Customer ID'),
            'event' => Yii::t('app', 'Event'),
            'object' => Yii::t('app', 'Object'),
            'object_id' => Yii::t('app', 'Object ID'),
            'message' => Yii::t('app', 'Message'),
            'detail' => Yii::t('app', 'Detail'),
            'user_id' => Yii::t('app', 'User ID'),
        ];
    }

    /**
     * @return ActiveQuery
     */
    public function getCustomer()
    {
        return $this->hasOne(Customer::class, ['id' => 'customer_id']);
    }

    /**
     * @return ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Get related Task.
     *
     * @return ActiveQuery
     */
    public function getTask()
    {
        return $this->hasOne(Task::class, ['id' => 'object_id']);
    }

    /**
     * Get related SMS.
     *
     * @return ActiveQuery
     */
    public function getSms()
    {
        return $this->hasOne(Sms::class, ['id' => 'object_id']);
    }

    /**
     * Get related Call.
     *
     * @return ActiveQuery
     */
    public function getCall()
    {
        return $this->hasOne(Call::class, ['id' => 'object_id']);
    }

    /**
     * Get related Fax.
     *
     * @return ActiveQuery
     */
    public function getFax()
    {
        return $this->hasOne(Fax::class, ['id' => 'object_id']);
    }

    /**
     * @return array
     * @deprecated Use HistoryEventType::labels() instead
     */
    public static function getEventTexts()
    {
        return HistoryEventType::labels();
    }

    /**
     * @param $event
     * @return mixed
     * @deprecated Use HistoryEventType::label($event) instead
     */
    public static function getEventTextByEvent($event)
    {
        return HistoryEventType::label($event);
    }

    /**
     * @return mixed|string
     */
    public function getEventText()
    {
        return static::getEventTextByEvent($this->event);
    }


    /**
     * @param $attribute
     * @return null
     */
    public function getDetailChangedAttribute($attribute)
    {
        $detail = json_decode($this->detail);
        return isset($detail->changedAttributes->{$attribute}) ? $detail->changedAttributes->{$attribute} : null;
    }

    /**
     * @param $attribute
     * @return null
     */
    public function getDetailOldValue($attribute)
    {
        $detail = $this->getDetailChangedAttribute($attribute);
        return isset($detail->old) ? $detail->old : null;
    }

    /**
     * @param $attribute
     * @return null
     */
    public function getDetailNewValue($attribute)
    {
        $detail = $this->getDetailChangedAttribute($attribute);
        return isset($detail->new) ? $detail->new : null;
    }

    /**
     * @param $attribute
     * @return null
     */
    public function getDetailData($attribute)
    {
        $detail = json_decode($this->detail);
        return isset($detail->data->{$attribute}) ? $detail->data->{$attribute} : null;
    }
}
