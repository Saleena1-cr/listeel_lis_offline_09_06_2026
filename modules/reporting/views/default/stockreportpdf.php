<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>Stock Receipt and Delivery Reports</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th width="10%">RECEIPT/SALES ORDER NO</th>
 <th width="10%">DATE</th>
 <th width="10%" height="25">ITEM</th> 
 <th width="10%">DEBIT</th>
 <th width="10%">CREDIT</th>
 <th width="10%">BALANCE</th> 
 </tr>
 <?php 
 
  $Obalance=0; $O_opbalance=0; $financial_opbalance=0;
		/* For Opening balance start */
		
	foreach($financial_opening as $data) // very first opening balance
	   { 	    
		if($data['action']=="+")
		{
		  $financial_opbalance=$financial_opbalance+$data['quantity'];	
          //if($data['status']=="CAN"){ $financial_opbalance=$financial_opbalance-$data['quantity']; }		  
		}
		if($data['action']=="-")
		{
		  $financial_opbalance=$financial_opbalance-$data['quantity'];	
          //if($data['status']=="CAN"){ $financial_opbalance=$financial_opbalance+$data['quantity']; }		  
		}	
	  }		
		
	 foreach($first_opening_balance as $data) // very first opening balance
	   { 	    
		if($data['action']=="+")
		{
		  $f_opbalance=$f_opbalance+$data['quantity'];	
          if($data['status']=="CAN"){ $f_opbalance=$f_opbalance-$data['quantity']; }		  
		}
		if($data['action']=="-")
		{
		  $f_opbalance=$f_opbalance-$data['quantity'];	
          if($data['status']=="CAN"){ $f_opbalance=$f_opbalance+$data['quantity']; }		  
		}	
	  }			
		
	   foreach($report as $data)
	    {  	
			if($data['action']=="+")
			{
			  $Obalance=$Obalance+$data['quantity'];
              if($data['status']=="CAN"){ $Obalance=$Obalance-$data['quantity']; }			  
			}
			if($data['action']=="-")
			{
			  $Obalance=$Obalance-$data['quantity'];
			  if($data['status']=="CAN"){ $Obalance=$Obalance+$data['quantity']; }		  
			} break;
	    }
	  foreach($opening_balance as $data)
	   { 
	    
		if($data['action']=="+")
		{
		  $O_opbalance=$O_opbalance+$data['quantity'];			
		}
		if($data['action']=="-")
		{
		  $O_opbalance=$O_opbalance-$data['quantity'];			
		}	
	  }
    /* For Opening balance end */	 
 ?> 
 
  <tr data-key="1" style="background-color:#BEEABE">
	  <td align="center">Opening Balance</td>
	  <td align="center"></td>
	  <td align="center"></td>
	  <td align="center"></td>
	  <td align="center"></td>
	  <td><?php  //if($O_opbalance==0){echo $f_opbalance; }else{ echo $O_opbalance;} 
	  
	  if(isset($_GET['page']) && $_GET['page']==1)
	  { 
          echo $f_opbalance+$financial_opbalance;
		  $final_balance=($balance+$f_opbalance+$financial_opbalance);
		  $closing_balance=$cbalance+$f_opbalance+$financial_opbalance;
		 		  	   
	  }elseif($_GET['page']>1){
		  
		  echo $O_opbalance=$O_opbalance+$f_opbalance+$financial_opbalance;		  
		
		  $final_balance=($balance+$O_opbalance); 
		  $closing_balance=$cbalance+$O_opbalance;	 		  
	  }else{
		  echo $f_opbalance+$financial_opbalance;
		  $final_balance=($balance+$f_opbalance+$financial_opbalance);
		  $closing_balance=$cbalance+$f_opbalance+$financial_opbalance;		  
	  }    
	  ?></td>
  </tr>  
 
 <?php 
	 
	 foreach($report as $data) // Getting balance here
	  { 	  
	    if($data['action']=="+")
		{
		  $balance=$balance+$data['quantity'];	
          if($data['status']=="CAN"){ $balance=$balance-$data['quantity']; }			  
		}
		if($data['action']=="-")
		{
		  $balance=$balance-$data['quantity'];	
          if($data['status']=="CAN"){ $balance=$balance+$data['quantity']; }		  
		}  
	  ?> 
	  
	  <?php if($data['action']=="-" && $data['status']!="CAN"){?>
	 <tr data-key="1">
	 <td><?php echo $data['number'];?></td>
	 <td><?php echo date('d-M,Y',strtotime($data['date']));?></td>	
	 <td height="25"><?php echo $data['item_desc'];?></td>		
	 <td> <?php echo $data['quantity'];?></td>	
     <td></td>	 
	 <td><?php echo $bal=($balance+$f_opbalance+$financial_opbalance);?></td>	  
	 </tr>
    <?php }?>
	<?php if($data['action']=="+" && $data['status']!="CAN"){ ?>
	 <tr data-key="1">
	 <td><?php echo $data['number'];?></td>
	 <td><?php echo date('d-M,Y',strtotime($data['date']));?></td>	
	 <td height="25"><?php echo $data['item_desc'];?></td>		
	 <td></td>	
     <td><?php echo $data['quantity']; ?></td>	 
	 <td><?php echo $bal=($balance+$f_opbalance+$financial_opbalance);?></td>	  
	 </tr>	
	<?php } 
	
	 if ($data['status']=="CAN") {
		  if($data['action']=="-" ){ ?> 
		  
		  <tr data-key="1">
	 <td><?php echo $data['number'];?></td>
	 <td><?php echo date('d-M,Y',strtotime($data['date']));?></td>	
	 <td height="25"><?php echo $data['item_desc'];?></td>		
	 <td><?php echo $data['quantity']; ?></td>	
     <td></td>	 
	 <td><?php echo $bal=($balance+$f_opbalance-$data['quantity']);?></td>	  
	 </tr>	
	 <tr data-key="1">
	 <td><?php echo $data['number'];?></td>
	 <td><?php echo date('d-M,Y',strtotime($data['date']));?></td>	
	 <td height="25"><?php echo $data['item_desc'];?></td>		
	 <td></td>	
     <td ><?php echo $data['quantity']; ?></td>	 
	 <td><?php echo $bal+$data['quantity'];?></td>	  
	 </tr>
		  
	 <?php } 
	 
	 if($data['action']=="+" ){ ?> 
		  
		  <tr data-key="1">
	 <td><?php echo $data['number'];?></td>
	 <td><?php echo date('d-M,Y',strtotime($data['date']));?></td>	
	 <td height="25"><?php echo $data['item_desc'];?></td>		
	 <td></td>	
     <td><?php echo $data['quantity']; ?></td>	 
	 <td><?php echo $bal=($balance+$f_opbalance+$data['quantity']+$financial_opbalance);?></td>	  
	 </tr>	
	 <tr data-key="1">
	 <td><?php echo $data['number'];?></td>
	 <td><?php echo date('d-M,Y',strtotime($data['date']));?></td>	
	 <td height="25"><?php echo $data['item_desc'];?></td>		
	 <td><?php echo $data['quantity']; ?></td>	
     <td></td>	 
	 <td><?php echo $bal-$data['quantity'];?></td>	  
	 </tr>		  
	 <?php } 
	  	  }	
        } 
  
    foreach($report as $data) // For closing balance
	  {   
	    if($data['action']=="+")
		{
		  $cbalance=$cbalance+$data['quantity'];
          if($data['status']=="CAN"){ $cbalance=$cbalance-$data['quantity']; }		  
		}
		if($data['action']=="-")
		{
		  $cbalance=$cbalance-$data['quantity'];
          if($data['status']=="CAN"){ $cbalance=$cbalance+$data['quantity']; }		  
		}	
	  } 
  
  ?> 
  <tr data-key="1" style="background-color:#FFE0E0">
	  <td align="center">Closing Balance</td>
	  <td align="center"></td>
	  <td align="center"></td>
	  <td align="center"></td>
	  <td align="center"></td>
	  <td><?php echo $closing_bal=($cbalance+$f_opbalance+$financial_opbalance);?></td>
  </tr>  
 
 </table>