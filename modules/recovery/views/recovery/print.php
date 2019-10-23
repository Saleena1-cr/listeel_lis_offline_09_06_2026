<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

use kartik\select2\Select2;
use app\modules\setup\models\Customer;
use app\modules\sales\models\SalesOrder;
use app\modules\sales\models\SalesOrderInvoice;
use app\modules\purchase\models\PaymentOption;
/* @var $this yii\web\View */
/* @var $model app\modules\recovery\models\Recovery */
/* @var $form yii\widgets\ActiveForm */
?>

<script type="text/javascript">

    function print_bills()
    {
        document.getElementById("only_show").style.display = 'none';
        window.print();
        document.getElementById("only_show").style.display = 'block';
    }
</script>


 <?php
 //////////////////////////////////////////////
	   define("MAJOR", 'rupees');

	    class toWords {

	        var $pounds;
	        var $pence;
	        var $major;
	        var $minor;
	        var $words = '';
	        var $number;
	        var $magind;
	        var $units = array('', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine');
	        var $teens = array('ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen');
	        var $tens = array('', 'ten', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety');
	        var $mag = array('', 'thousand', 'million', 'billion', 'trillion');

	        function toWords($amount, $major = MAJOR) {
	            $this->major = $major;
	            // $this->minor = $minor;
	            $this->number = number_format($amount, 1);
	            list($this->pounds, $this->pence) = explode('.', $this->number);
	            $this->words = " $this->major only";
	            if ($this->pounds == 0)
	                $this->words = "Zero $this->words";
	            else {
	                $groups = explode(',', $this->pounds);
	                $groups = array_reverse($groups);
	                for ($this->magind = 0; $this->magind < count($groups); $this->magind++) {
	                    if (($this->magind == 1) && (strpos($this->words, 'hundred') === false) && ($groups[0] != '000'))
	                        $this->words = ' and ' . $this->words;
	                    $this->words = $this->_build($groups[$this->magind]) . $this->words;
	                }
	            }
	        }

	        function _build($n) {
	            $res = '';
	            $na = str_pad("$n", 3, "0", STR_PAD_LEFT);
	            if ($na == '000')
	                return '';
	            if ($na{0} != 0)
	                $res = ' ' . $this->units[$na{0}] . ' hundred';
	            if (($na{1} == '0') && ($na{2} == '0'))
	                return $res . ' ' . $this->mag[$this->magind];
	            $res .= $res == '' ? '' : ' and';
	            $t = (int) $na{1};
	            $u = (int) $na{2};
	            switch ($t) {
	                case 0: $res .= ' ' . $this->units[$u];
	                    break;
	                case 1: $res .= ' ' . $this->teens[$u];
	                    break;
	                default:$res .= ' ' . $this->tens[$t] . ' ' . $this->units[$u];
	                    break;
	            }
	            $res .= ' ' . $this->mag[$this->magind];
	            return $res;
		    }

		}

			$obj = new toWords($model->amount);
		
		// gives Twelve thousand three hundred forty five pounds 67p
		// echo $obj->number;     // gives 12,345.67
		// gives 12,345.67
	//////////////////////////////////////////
 ?>

<div id="only_show">
<input name="Button1" type="button" value="Print" onclick="print_bills()" />
</div>

<div id="only_print">
		<table>
			<tr>
				<td><b>GSTIN/UIN.</b> 14DKAPS1680D1ZE<br/> <b></b> </td>
				<td colspan="1" width="700px" align="center" style="font-weight:bold;font-size:19px">
					<img src="../images/li-logo.jpg" height="32px"> <br/> BILL
				</td>
				<td>
					<b>Reciept No. :</b> <?php echo $model->receipt_no;?><br/>
					<b>Date Of Order :</b> <?php echo date('d-m-Y',strtotime($model->updated_on));?><br/>
					<b>Seller Name :</b> <?php echo Yii::$app->user->identity->username;?>
				</td>
			</tr>
			<tr>
				<td></td>
				<td align="center"><span style="font-size:27px;font-weight:bold">L.I. & SONS ENTERPRISES</span><br/><?php echo $model->branch->branch_address ?></td>
				<td></td>
			</tr>
		</table>

	<div id="bill_div" style="display:block; border: 2px solid grey;">
		<p>
			<span style="font-size:15px;font-weight:bold"> 
				Receive with thaks from Mr/Miss/Mrs 
					<span style="color:GREEN">	<?php 
								$customer = Customer::findOne(['id' => $model->cr_id]); 
								echo $customer->customer_name;
								echo "  "; 
							?> 
					</span>
				a sum of Rs 
					<span style="color:GREEN">
						<?php 
						echo $model->amount; 
						echo " ";
						echo "Rupees ".$obj->words;
						?>
					</span>
				on account of  <input type = "text" border-style = "none" />
				through <?php echo $model->payment_mode; ?>.
			</span>
		</p>
	</div>
</div>


<p></p>
<div style="font-size:15px;font-weight:bold">
	<span style="padding-left:5em">Signature</span>
	<span style="padding-left:40em">Authorised representative</span>
</div>

<div  align="center">
 <span style="font-style: italic"> Thanks for your Trust. </span><br />
 <span> Please keep this for your record. </span>
</div>
