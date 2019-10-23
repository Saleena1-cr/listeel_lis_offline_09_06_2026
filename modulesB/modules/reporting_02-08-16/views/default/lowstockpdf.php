
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>LI STEEL - LOW STOCK REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th width="25%" height="25">Item Desc</th>
 <th width="25%">Warehouse</th>
 <th width="25%">Branch</th>
 <th width="25%">Item Quantity</th>
 <th width="25%">Item UOM</th>  
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['warehouse_name'];?></td>
	 <td><?php echo $data['branch_name'];?></td>
	 <td><?php echo $data['quantity'];?></td>
	 <td><?php echo $data['uom_code'];?></td>	 
	 </tr>
	 
  <?php } ?>
 
 
 </table>