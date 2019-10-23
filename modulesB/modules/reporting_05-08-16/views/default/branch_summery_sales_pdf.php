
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
 <th>BALANCE</th>
 </tr>
 
 <?php 
	 $balance=0;
	 foreach($report as $data)
	  {		  
		
		if($_GET['startdate']){
        $sdate=date('M d, Y',strtotime($_GET['startdate']));
		$ndate=date('M d, Y',strtotime($_GET['enddate'])); }else{
		$sdate=date('M d, Y');
		$ndate=date('M d, Y');	
		} ?>	 
	  <tr data-key="1">
	  <td height="25"><?php if($_GET['startdate']!=$old_date){echo $sdate." TO ".$ndate;}else{ echo $sdate." TO ".$ndate; }?></td>
	  <td><?php echo $data['branch_name'];?></td>
	  <td><?php //echo $data['total_payment'];?></td>	   
      <?php if($data['total_sale']!=""){ ?><td><?php echo number_format($data['total_sale'],2);?></td><?php } else{ ?> <td style="color:red">No Sales</td> <?php }?>
	 <td><?php $balance=$balance+$data['total_sale']; echo number_format($balance,2);?></td>   	 
	 </tr>	 
  <?php  } ?>   
 
 </table>