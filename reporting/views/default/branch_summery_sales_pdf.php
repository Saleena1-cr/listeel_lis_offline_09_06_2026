
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>BRANCH SALES SUMMARY REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th>DATE</th>
 <th>BRANCH</th>
 <th>DEBIT</th>
 <th>CREDIT</th>
 <!--<th>BALANCE</th>-->
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  {	?>	 
	  <tr data-key="1">
	  <td height="25"><?php  echo date('M d, Y',strtotime($data['sales_date'])); ?></td>
	  <td><?php echo $data['branch'];?></td>
	  <td><?php //echo $data['total_payment'];?></td>	   
      <?php if($data['total_sales']!=""){ ?><td><?php echo number_format($data['total_sales'],2);?></td><?php } else{ ?> <td style="color:red">No Sales</td> <?php }?>
	 <!--<td><?php $balance=$balance+$data['total_sales']; echo number_format($balance,2);?></td> -->  	 
	 </tr>	 
  <?php  } ?>   
 
 </table>