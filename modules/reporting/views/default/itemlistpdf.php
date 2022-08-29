
<style>

  td, th{
	  border-bottom:1px solid #000;
      border-right:1px solid #000;
    }

</style>

<table style="width:100%;text-align:center"><tr><td style="border-bottom:0px solid #000;
      border-right:0px solid #000;"><h3>LI STEEL - ITEM LIST REPORT</h3></td></tr></table>

 <table  style="border-left:1px solid #000; border-top:1px solid #000; width:100%;text-align:center" cellspacing="0px;" cellpadding="0px;">

 <tr>
 <th width="25%" height="25">Item Name</th>
 <th width="25%">Cost Price</th>
 <th width="25%">Price with Tax</th>
 <th width="25%">Supplier</th>
 <th width="25%">Supplier Type</th>
 <th width="25%">Manufacturer</th> 
 <th width="25%">Brand</th>
 </tr>
 
 <?php 
	 
	 foreach($report as $data)
	  { ?>
	 
	 <tr data-key="1">
	 <td height="25" ><?php echo $data['item_desc'];?></td>
	 <td><?php echo $data['sales_item_cost_price'];?></td>
	 <td><?php echo $data['sales_item_price_with_tax'];?></td>
	 <td><?php echo $data['supplier_name'];?></td>
	 <td><?php echo $data['supplier_type'];?></td>
     <td><?php echo $data['item_manufacturer'];?></td>
     <td><?php echo $data['item_brand'];?></td>	 
	 </tr>
	 
  <?php } ?>
 
 
 </table>