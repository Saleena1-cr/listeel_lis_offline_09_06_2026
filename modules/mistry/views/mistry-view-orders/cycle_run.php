<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use yii\helpers\ArrayHelper;

?>
<link href='https://fonts.googleapis.com/css?family=Libre Barcode 39' rel='stylesheet'>
<style type="text/css">

 .heading { font-family: montserrat; font-size: 15px; color:#4c4c4c; padding:0px 30px;}
.ticket-info { font-family: poppins; font-size: 18px; padding:0px 30px;}
.ticket-info-bigger { font-family: poppins; font-size: 26px; padding:0px 30px;}
.note{ font-family: montserrat; font-size: 14px; color: red; padding:0px 30px;}

   
.barcode {
    font-family: 'Libre Barcode 39';font-size: 22px;
padding: 1.5mm;
margin: 0;
vertical-align: top;
color: #000000;
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jsbarcode/3.11.5/JsBarcode.all.min.js" integrity="sha512-QEAheCz+x/VkKtxeGoDq6nsGyzTx/0LMINTgQjqZ0h3+NjP+bCsPYz3hn0HnBkGmkIFSr7QcEZT+KyEM7lbLPQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<div class="mistry-view-orders-index">
<h1>Sangai run ticket</h1>
   <table align="right" style="width:100%; border:1px solid #ccc;">
    <tr>
        
        <td width="20%" style="text-align:left"><img src="../images/sangai_logo.png" /></td>
    
        

            
       <td width="60%" style="text-align:center;">

           <table style="border:0px solid;">
               <tr>
                    <td colspan="2">
                        <h2>
                            Sangai Cycle Rally
                        </h2>
                        <h3 >
                            Participate
                        </h3>
                    </td>
               </tr>
               <tr>
                    <td width="60%" style="">
                        <p style="font-size: 26px; font-weight: bold; margin:0px; padding: 0px; ">
                            One Time
                        </p>
                        <p  style="font-size: 16px; font-weight: bold; margin:0px; padding: 0px; ">Entry</p>
                        <p  style="font-size: 26px; font-weight: bold; margin:0px; padding: 0px;">One Person</p>
                    </td>
                    <td width="40%" style="text-align: center;">
                        <div style="width:250px;height:90px">
                            <canvas id="barcode1" style="background-color: red;width:100%;height:100%">
                            </canvas>
                        </div>
                    </td>
               </tr>
           </table>
           
       </td>

       <td width="20%" style="border-left:3px solid grey">
           <table width="100%">
               <tr>
                   <td style="text-align:center;">
                    <p style="font-size: 26px; font-weight: bold; margin:0px; padding: 0px; text-align: center;">
                       Valid for <br>One Location
                   </p>
                   </td>
               </tr>
               <tr>
                   <td style="width:33px; text-align: center;">
                       
                        <div style="height:90px">
                            <canvas id="barcode1" style="background-color: red;width:100%;height:100%">
                            </canvas>
                        </div>

                       
                   </td>
               </tr>
           </table>
       </td>

    </tr>


   </table>
   <br>
   <table align="right" style="width:100%; border:1px solid #ccc;">
    <tr>
        
        <td width="20%" style="text-align:left"><img src="../images/sangai_logo.png" /></td>
    
        

            
       <td width="60%" style="text-align:center;">

           <table style="border:0px solid;">
               <tr>
                    <td colspan="2">
                        <h2>
                            Sangai Cycle Rally
                        </h2>
                        <h3 >
                            Participate
                        </h3>
                    </td>
               </tr>
               <tr>
                    <td width="60%" style="">
                        <p style="font-size: 26px; font-weight: bold; margin:0px; padding: 0px; ">
                            One Time
                        </p>
                        <p  style="font-size: 16px; font-weight: bold; margin:0px; padding: 0px; ">Entry</p>
                        <p  style="font-size: 26px; font-weight: bold; margin:0px; padding: 0px;">One Person</p>
                    </td>
                    <td width="40%" style="text-align: center;">
                        <div style="width:250px;height:90px">
                            <canvas id="barcode2" style="background-color: red;width:100%;height:100%">
                            </canvas>
                        </div>
                    </td>
               </tr>
           </table>
           
       </td>

       <td width="20%" style="border-left:3px solid grey">
           <table width="100%">
               <tr>
                   <td style="text-align:center;">
                    <p style="font-size: 26px; font-weight: bold; margin:0px; padding: 0px; text-align: center;">
                       Valid for <br>One Location
                   </p>
                   </td>
               </tr>
               <tr>
                   <td style="width:33px; text-align: center;">
                       
                        <div style="height:90px">
                            <canvas id="barcode2" style="background-color: red;width:100%;height:100%">
                            </canvas>
                        </div>

                       
                   </td>
               </tr>
           </table>
       </td>

    </tr>


   </table>

</div>

<?php ob_start(); ?>
<script>
    JsBarcode("#barcode1", "358853358");
    JsBarcode("#barcode2", "123456789");
    

</script>
<?php $this->registerJs(str_replace(['<script>', '</script>'], '', ob_get_clean()), \yii\web\View::POS_END); ?>