 <table border="1" width="100%">
        <thead>
            <tr>
                <th>Receipt No</th>
                <th>Branch Code</th>
                <th>Branch Name</th>
                <th>Warehouse Name</th>
                <th>Item Quantity</th>
                <th>Item Code</th>
				<th>Item Desc</th>
            </tr>
        </thead>
		
		<?php 	
		
		foreach($report as $data)
	     {
		     echo'<tr>
                    <td>'.$data['stock_receipt_no'].'</td>
                    <td>'.$data['branch_code'].'</td>
                    <td>'.$data['branch_name'].'</td>
                    <td>'.$data['warehouse_name'].'</td>
                    <td>'.$data['item_qty'].'</td>
                    <td>'.$data['item_code'].'</td>
					<td>'.$data['item_desc'].'</td>
                </tr>';
	    }	
		
		$filename = 'Data-'.Date('YmdGis').'-Mahasiswa.xls';
        header("Response.ContentType = application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Content-Disposition: attachment; filename=".$filename);
		
		?>
		
		</table>
		