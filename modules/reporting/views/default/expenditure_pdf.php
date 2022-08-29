
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>EXPENDITURE DETAIL REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th width="10%" height="25">EXPENDITURE NO.</th>
 <th width="10%">AMOUNT</th> 
 <th width="10%">REMARK</th>
 <th width="10%">UPDATED ON</th>
 <th width="10%">UPDATED BY</th> 
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['expenditure_no'];?></td>
	 <td><?php echo $data['amount'];?></td>	 
	 <td align="left"><?php echo $data['remark'];?></td>
	 <td><?php echo $data['updated_on'];?></td>
	 <td><?php echo $data['updated_by'];?></td>		 
	 </tr>
	 
  <?php } ?>
 
 
 </table>