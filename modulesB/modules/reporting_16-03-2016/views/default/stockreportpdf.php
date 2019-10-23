
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>Stock Receipt and Delivery Reports</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">
<?php
  //Opening balance
	 $opbalance=0;
	 foreach($opening_balance as $data)
	  { 
	    
		if($data['Action']=="+")
		{
		  $opbalance=$opbalance+$data['quantity'];			
		}
		if($data['Action']=="-")
		{
		  $opbalance=$opbalance-$data['quantity'];			
		}	
	  }
    ?>
 <tr>
 <th width="10%" height="25">Opening Balance</th>
 <td width="10%" colspan="5"><?php echo $opbalance; ?></td> 
 </tr>
 
 <tr>
 <th width="10%" height="25">ITEM</th>
 <th width="10%">QUANTITY</th>
 <th width="10%">ACTION</th>
 <th width="10%">RECEIPT/SALES ORDER NO</th>
 <th width="10%">DATE</th>
 <th width="10%">BALANCE</th> 
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { 	  
	    if($data['Action']=="+")
		{
		  $balance=$balance+$data['quantity'];			
		}
		if($data['Action']=="-")
		{
		  $balance=$balance-$data['quantity'];			
		}
	  
	  ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['item_desc'];?></td>	
	 <td><?php echo $data['quantity'];?></td>
	 <td><?php echo $data['Action'];?></td>
	 <td><?php echo $data['number'];?></td>
	 <td><?php echo date('d-M,Y',strtotime($data['date']));?></td>	
	 <td><?php echo $balance;?></td>	  
	 </tr>	 
  <?php } ?>
 
 
 </table>