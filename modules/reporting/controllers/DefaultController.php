<?php

namespace app\modules\reporting\controllers;

use yii\web\Controller;

use Yii;
use app\modules\sales\models\Salespayment; 
use app\modules\sales\models\Salesorder;
use app\modules\sales\models\Salesitem;
use app\modules\sales\models\Itemtax;
use app\modules\sales\models\Item;
use app\modules\sales\models\Uom;
use app\modules\setup\models\Tax;
use yii\helpers\ArrayHelper;
use yii\data\Pagination;
use kartik\mpdf\Pdf;
use app\modules\sales\models\SalesClosingDenomination;
use app\modules\sales\models\SalesClosingItemsDenomination;

error_reporting(0);

use mPDF;   

class DefaultController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionGst($s='',$e='',$col='', $showsp='', $excel=0, $pdf=0) {
    	if(!$col)
	    	$col = 'real_sales_price';
    	if(!$s || !$e)
    		$s = $e = date('Y-m-d');
    	else {
    		$s = date('Y-m-d', strtotime($s));
    		$e = date('Y-m-d', strtotime($e));
    	}

    	$tax_codes = ArrayHelper::map(Tax::find()->all(), 'id', 'tax_code');
    	$item_taxes = Itemtax::find()->asArray()->select('item_type_id, item_tax_id, item_tax_value')->all();
    	$item_type_tax = [];
    	foreach ($item_taxes as $item_tax) {
    		$item_type_tax[$item_tax['item_type_id']][$item_tax['item_tax_id']] = $item_tax['item_tax_value'];
    	}

    	$item_types = ArrayHelper::map(Item::find()->asArray()->select('id, item_type_id')->all(), 'id', 'item_type_id');
    	$uoms = ArrayHelper::map(Uom::find()->all(), 'id', 'uom_code');
    	$items = ArrayHelper::map(Item::find()->all(), 'id', 'item_code');

    	$sales = Salesorder::find()->asArray()->select('sales_order_no, created_date, item_id, sales_item_uom, sales_item_qty, real_sales_price, sales_item_discount_price, sales_item_cost_price, sales_item_discount_price_with_tax')
    		->leftJoin('sales_item', 'sales_order.id=sales_order_id')
    		->where(['BETWEEN', 'created_date', $s, $e])->andWhere(['sales_order_status'=>'FDL'])->orderBy('sales_order.id ASC')->all();

    	$data = [];
    	$sales_item = [];
		$tax_rows = [];
    	foreach ($sales as $i => $sale) {
    		if(!isset($items[$sale['item_id']])) {
    			echo '<h3>Item id not found - item_id: '.$sale['item_id'].' ('.$sale['sales_order_no'].')</h3>';
    			die;
    		}

    		$sales_item['item'] = $items[$sale['item_id']];
    		$sales_item['uom'] = isset($uoms[$sale['sales_item_uom']]) ? $uoms[$sale['sales_item_uom']] : '';
    		$sales_item['sales_item_qty'] = round($sale['sales_item_qty'],2);
    		$sales_item['real_sales_price'] = $sale[$col];
    		$sales_item['tax'] = [];		// need reset

    		if(!isset($item_types[$sale['item_id']])) {
    			echo '<h3>Item type missing for item id: '.$items[$sale['item_id']].' ('.$sale['sales_order_no'].')</h3>';
    			die;
    		}
    		$item_type = $item_types[$sale['item_id']];
    		foreach ($item_type_tax[$item_type] as $tax_id => $tax_value) {
    			$sales_item['tax'][$tax_codes[$tax_id].' ('.$tax_value.'%)'] = round(($sales_item['real_sales_price'] * $sale['sales_item_qty'] * $tax_value) / 100, 2);

    			// tax types counter for each sales order
				$tax_rows[$sale['sales_order_no']] = isset($tax_rows[$sale['sales_order_no']]) ? $tax_rows[$sale['sales_order_no']]+1 : 1;
    		}

    		$sales_item['sp'] = $sale['sales_item_discount_price_with_tax'];

    		$created_date = date('d-M-Y', strtotime($sale['created_date']));
    		$data[$sale['sales_order_no']]['created_date'] = date('d-M-Y', strtotime($sale['created_date']));
    		$data[$sale['sales_order_no']]['tax_rows'] = $tax_rows[$sale['sales_order_no']];
    		$data[$sale['sales_order_no']]['items'][] = $sales_item;
    	}

    	if($excel)
    		$this->export_to_excel($data, $s, $e);
    	else if($pdf)
	    	return $this->renderAjax('gst', [
	    		'data' => $data,
	    		's' => $s,
	    		'e' => $e,
	    		'showsp' => $showsp,
	    		'col' => $col,
	    		'pdf' => $pdf
	    	]);
	    else
	    	return $this->render('gst', [
	    		'data' => $data,
	    		's' => $s,
	    		'e' => $e,
	    		'showsp' => $showsp,
	    		'col' => $col,
	    		'pdf' => $pdf
	    	]);
    }

    protected function export_to_excel($data, $s, $e) {
    	$objPHPExcel = new \PHPExcel();
    	$sheet=0;
        $objPHPExcel->setActiveSheetIndex($sheet);
        $objPHPExcel->getActiveSheet()->setTitle('header')
        ->setCellValue('A3', 'Sl No.')
        ->setCellValue('B3', 'Sales Order No.')
        ->setCellValue('C3', 'Sales Items')
		->setCellValue('D3', 'Qty')
        ->setCellValue('E3', 'UOM')
		->setCellValue('F3', 'Real Sales Price')
		->setCellValue('G3', 'Total Real S.P')
		->setCellValue('H3', 'Tax Applicable')
		->setCellValue('I3', 'Tax Total');

		$objPHPExcel->getActiveSheet()->setCellValue('B1', 'GST Report');
		$objPHPExcel->getActiveSheet()->setCellValue('C1', date('d-M-Y', strtotime($s)));
		$objPHPExcel->getActiveSheet()->setCellValue('D1', 'to');
		$objPHPExcel->getActiveSheet()->setCellValue('E1', date('d-M-Y', strtotime($e)));

    	$sl = 1;
		$gt_sp = $gt_price = 0;
		$gt_tax = [];

		$row=4;
		foreach($data as $sales_order_no => $sales) {
			$st_sp = $st_price = 0;
			$st_tax = [];

            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row, $sl++);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row, $sales_order_no);

            foreach($sales['items'] as $i => $item) {
            	$st_sp+= $item['sp']*$item['sales_item_qty'];
				$st_price+= $item['real_sales_price']*$item['sales_item_qty'];
				if($i>0)
					$row++;
	            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row, $item['item']);
	            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row, $item['sales_item_qty']);
	            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row, $item['uom']);
	            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row, $item['real_sales_price']);
	            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row, $item['real_sales_price']*$item['sales_item_qty']);
	            $j = 0;
	            foreach($item['tax'] as $tax => $amt) {
	            	$st_tax[$tax] = isset($st_tax[$tax]) ? $st_tax[$tax] + $amt : $amt;
	            	if($j++>0)
	            		$row++;
	            	$objPHPExcel->getActiveSheet()->setCellValue('H'.$row, $tax);
	            	$objPHPExcel->getActiveSheet()->setCellValue('I'.$row, $amt);
            	}	            
	        }
	        $row++;
	        $tax_types_count = count($st_tax)+1;
	        $objPHPExcel->getActiveSheet()->setCellValue('F'.$row, 'SUB-TOTAL');
	        $k = 0;
	        $objPHPExcel->getActiveSheet()->setCellValue('G'.$row, $st_price);
	        foreach($st_tax as $tax => $s_t) {
	        	if($k++>0)
	        		$row++;
	        	$objPHPExcel->getActiveSheet()->setCellValue('H'.$row, $tax);
	        	$objPHPExcel->getActiveSheet()->setCellValue('I'.$row, $s_t);
	        }
	        $row++;
	        $objPHPExcel->getActiveSheet()->setCellValue('H'.$row, 'TOTAL TAX');
	        $objPHPExcel->getActiveSheet()->setCellValue('I'.$row, array_sum($st_tax));

	        $gt_sp+= $st_sp;
			$gt_price+= $st_price;
			foreach($st_tax as $tax => $s_t) {
				$gt_tax[$tax] = isset($gt_tax[$tax]) ? $gt_tax[$tax] + $s_t : $s_t;
			}
	        $row++;
        }

        $tax_types_count = count($gt_tax)+1;
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$row, 'GRAND TOTAL');
        $k = 0;
        $objPHPExcel->getActiveSheet()->setCellValue('G'.$row, $gt_price);
        foreach($gt_tax as $tax => $g_t) {
        	if($k++>0)
        		$row++;
        	$objPHPExcel->getActiveSheet()->setCellValue('H'.$row, $tax);
        	$objPHPExcel->getActiveSheet()->setCellValue('I'.$row, $g_t);
        }
        $row++;
        $objPHPExcel->getActiveSheet()->setCellValue('H'.$row, 'TOTAL TAX');
        $objPHPExcel->getActiveSheet()->setCellValue('I'.$row, array_sum($gt_tax));

        header('Content-Type: application/vnd.ms-excel');
        $filename = "G.S.T-Report-".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');
    }

	public function actionStockreceipt()
    {
	    //print_r($_GET); exit();
	    if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$itemid=$_GET['itemid'];
            $branchcode=$_GET['branchcode'];
            $warecode=$_GET['warecode'];
		} 	
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sr.stock_receipt_no,sr.stock_receipt_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
		->from('branch as b')
		->join('JOIN','stock_receipt as sr','`b`.`id` = `sr`.`branch_id`')
		->join('JOIN','warehouse as w','`b`.`id` = `w`.`branch_id`')
		->join('JOIN','received_item as ri','`sr`.`id` = `ri`.`stock_receipt_id`')
		->join('JOIN','item as i','`i`.`id` = `ri`.`item_id`')
		->where(['between', '`sr`.`stock_receipt_updated_on`', $stdate.' 00:00:00', $endate.' 23:59:59'])
		->andwhere('`i`.`id` ='.$itemid)
	    ->andwhere('`b`.`branch_code` ="'.$branchcode.'"')
	    ->andwhere('`w`.`warehouse_code` ="'.$warecode.'"');
		//->limit(10);
		}else{
		$query->select('sr.stock_receipt_no,sr.stock_receipt_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
		->from('branch as b')
		->join('JOIN','stock_receipt as sr','`b`.`id` = `sr`.`branch_id`')
		->join('JOIN','warehouse as w','`b`.`id` = `w`.`branch_id`')
		->join('JOIN','received_item as ri','`sr`.`id` = `ri`.`stock_receipt_id`')
		->join('JOIN','item as i','`i`.`id` = `ri`.`item_id`');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 10,
		'totalCount' => $query->count(),
		]);
		
		$reports = $query->orderBy('stock_receipt_updated_on asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();

        // Query for getting Item list
		$query_item = new \yii\db\Query();		
		$item_list=$query_item->select("id,item_code")
		->FROM('`item`')->where(['item_active_status' => 'y'])
		->orderby('id asc')
		->all();
		// Query for getting Branch code
		$query_branch = new \yii\db\Query();		
		$branch_list=$query_branch->select("id,branch_code,branch_name")
		->FROM('`branch`')
		->orderby('branch_name asc')
		->all();
		// Query for getting Warehouse code
		$query_ware = new \yii\db\Query();		
		$ware_list=$query_ware->select("id,warehouse_code,warehouse_name")
		->FROM('`warehouse`')
		->orderby('warehouse_name asc')
		->all();
   		
						
		    return $this->render('reports', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
			'itemlist' => $item_list,
			'branchlist' => $branch_list,
			'warelist' => $ware_list,
			
        ]);		
	}
	
	/*------------------------ Stock Receipt PDF Report Generator -------------------*/
		
	public function actionStockreceiptpdf()
    {
		 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$itemid=$_GET['itemid'];
            $branchcode=$_GET['branchcode'];
            $warecode=$_GET['warecode'];
		} 	
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sr.stock_receipt_no,sr.stock_receipt_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
		->from('branch as b')
		->join('JOIN','stock_receipt as sr','`b`.`id` = `sr`.`branch_id`')
		->join('JOIN','warehouse as w','`b`.`id` = `w`.`branch_id`')
		->join('JOIN','received_item as ri','`sr`.`id` = `ri`.`stock_receipt_id`')
		->join('JOIN','item as i','`i`.`id` = `ri`.`item_id`')
		->where(['between', '`sr`.`stock_receipt_updated_on`', $stdate.' 00:00:00', $endate.' 23:59:59'])
		->andwhere('`i`.`id` ='.$itemid)
	    ->andwhere('`b`.`branch_code` ="'.$branchcode.'"')
	    ->andwhere('`w`.`warehouse_code` ="'.$warecode.'"');
		//->limit(10);
		}else{
		$query->select('sr.stock_receipt_no,sr.stock_receipt_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
		->from('branch as b')
		->join('JOIN','stock_receipt as sr','`b`.`id` = `sr`.`branch_id`')
		->join('JOIN','warehouse as w','`b`.`id` = `w`.`branch_id`')
		->join('JOIN','received_item as ri','`sr`.`id` = `ri`.`stock_receipt_id`')
		->join('JOIN','item as i','`i`.`id` = `ri`.`item_id`');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('pdfreport',[          
			'report' => $reports,		
        ]));
		
        $mpdf->Output('PDFStockReceipt.pdf', 'D');
        exit;		    
    }
	
 /*------------------------- Stock Receipt Excel Reporting -------------------------*/
 
    public function actionStockreceiptexcel()
    {		
		 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$itemid=$_GET['itemid'];
            $branchcode=$_GET['branchcode'];
            $warecode=$_GET['warecode'];
		} 	
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sr.stock_receipt_no,sr.stock_receipt_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
		->from('branch as b')
		->join('JOIN','stock_receipt as sr','`b`.`id` = `sr`.`branch_id`')
		->join('JOIN','warehouse as w','`b`.`id` = `w`.`branch_id`')
		->join('JOIN','received_item as ri','`sr`.`id` = `ri`.`stock_receipt_id`')
		->join('JOIN','item as i','`i`.`id` = `ri`.`item_id`')
		->where(['between', '`sr`.`stock_receipt_updated_on`', $stdate.' 00:00:00', $endate.' 23:59:59'])
		->andwhere('`i`.`id` ='.$itemid)
	    ->andwhere('`b`.`branch_code` ="'.$branchcode.'"')
	    ->andwhere('`w`.`warehouse_code` ="'.$warecode.'"');
		//->limit(10);
		}else{
		$query->select('sr.stock_receipt_no,sr.stock_receipt_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
		->from('branch as b')
		->join('JOIN','stock_receipt as sr','`b`.`id` = `sr`.`branch_id`')
		->join('JOIN','warehouse as w','`b`.`id` = `w`.`branch_id`')
		->join('JOIN','received_item as ri','`sr`.`id` = `ri`.`stock_receipt_id`')
		->join('JOIN','item as i','`i`.`id` = `ri`.`item_id`');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
		
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);
               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Stock Receipt No')
             ->setCellValue('B1', 'Receipt updated on')
			 ->setCellValue('C1', 'Item Desc')
			 ->setCellValue('D1', 'Item Def Qty')
			 ->setCellValue('E1', 'Branch Name')
			 ->setCellValue('F1', 'Warehouse Name');
			 //->setCellValue('G1', '');
                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['stock_receipt_no']); 
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['stock_receipt_updated_on']);
				$objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['item_desc']);
				$objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['def_item_qty']);
				$objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['branch_name']);
				$objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['warehouse_name']);
				//$objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['received_item_updated_on']);
                    $row++ ;
                }
                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "ExcelStockReceipt_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 			   	
	}
	
  /*-------------------------------  Stock Delivery Report  ----------------------------*/
  
	public function actionStockdelivery()
    {	
	    //print_r($_GET); exit();	
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$itemid=$_GET['itemid'];
            $branchcode=$_GET['branchcode'];
            $warecode=$_GET['warecode'];
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_price_with_tax`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`,so.`sales_order_no`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`')		
		->where('`sd`.`stock_delivery_status` <>"CAN"')
		->andwhere(['between', '`sd`.`stock_delivery_updated_on`', $stdate.' 00:00:00', $endate.' 23:59:59'])
		->andwhere('`i`.`id` ='.$itemid)
	    ->andwhere('`b`.`branch_code` ="'.$branchcode.'"')
	    ->andwhere('`w`.`warehouse_code` ="'.$warecode.'"');
		//->limit(10);
		}else{
			$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_price_with_tax`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`,so.`sales_order_no`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`')
		->where('`sd`.`stock_delivery_status` <>"CAN"');			
		}
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 20,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderBy('stock_delivery_updated_on asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();	

        // Query for getting Item list
		$query_item = new \yii\db\Query();		
		$item_list=$query_item->select("id,item_code")
		->FROM('`item`')->where(['item_active_status' => 'y'])
		->orderby('id asc')
		->all();
		// Query for getting Branch code
		$query_branch = new \yii\db\Query();		
		$branch_list=$query_branch->select("id,branch_code,branch_name")
		->FROM('`branch`')
		->orderby('branch_name asc')
		->all();
		// Query for getting Warehouse code
		$query_ware = new \yii\db\Query();		
		$ware_list=$query_ware->select("id,warehouse_code,warehouse_name")
		->FROM('`warehouse`')
		->orderby('warehouse_name asc')
		->all();
								
		    return $this->render('stockdelivery', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
			'itemlist' => $item_list,
			'branchlist' => $branch_list,
			'warelist' => $ware_list,
			
        ]);		    
	}

/*------------------------- Stock Delivery Excel Reporting -------------------------*/
 
    public function actionStockdeliveryexcel()
    {		
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$itemid=$_GET['itemid'];
            $branchcode=$_GET['branchcode'];
            $warecode=$_GET['warecode'];
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_price_with_tax`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`,so.`sales_order_no`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`')		
		->where('`sd`.`stock_delivery_status` <>"CAN"')
		->andwhere(['between', '`sd`.`stock_delivery_updated_on`', $stdate.' 00:00:00', $endate.' 23:59:59'])
		->andwhere('`i`.`id` ='.$itemid)
	    ->andwhere('`b`.`branch_code` ="'.$branchcode.'"')
	    ->andwhere('`w`.`warehouse_code` ="'.$warecode.'"');
		//->limit(10);
		}else{
			$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_price_with_tax`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`,so.`sales_order_no`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`')
		->where('`sd`.`stock_delivery_status` <>"CAN"');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
		
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);
               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'sales_order_no')
             ->setCellValue('B1', 'stock_delivery_updated_on')
			 ->setCellValue('C1', 'Item Name')
			 ->setCellValue('D1', 'Item Quantity')
			 ->setCellValue('E1', 'Item Cost')
			 ->setCellValue('F1', 'Customer Name')
			 ->setCellValue('G1', 'Truck No.')
			 ->setCellValue('H1', 'Branch')
			 ->setCellValue('I1', 'Warehouse');
                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
			    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['sales_order_no']); 
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['stock_delivery_updated_on']); 
                $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['item_desc']);
				$objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['sales_item_qty']);
				$objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['sales_item_price_with_tax']);
				$objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['customer_name']);				
				$objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['delivery_truck_no']);
				$objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$data['branch_name']);
				$objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$data['warehouse_name']);
                    $row++ ;
                }
                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "ExcelStockDelivery_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 			   	
	}

/*------------------------ Stock Delivery PDF Report Generator -------------------*/
		
	public function actionStockdeliverypdf()
    {
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$itemid=$_GET['itemid'];
            $branchcode=$_GET['branchcode'];
            $warecode=$_GET['warecode'];
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_price_with_tax`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`,so.`sales_order_no`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`')		
		->where('`sd`.`stock_delivery_status` <>"CAN"')
		->andwhere(['between', '`sd`.`stock_delivery_updated_on`', $stdate.' 00:00:00', $endate.' 23:59:59'])
		->andwhere('`i`.`id` ='.$itemid)
	    ->andwhere('`b`.`branch_code` ="'.$branchcode.'"')
	    ->andwhere('`w`.`warehouse_code` ="'.$warecode.'"');
		//->limit(10);
		}else{
			$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_price_with_tax`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`,so.`sales_order_no`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`')
		->where('`sd`.`stock_delivery_status` <>"CAN"');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('stockdeliverypdf',[          
			'report' => $reports,		
        ]));
		
        $mpdf->Output('PDFStockDelivery.pdf', 'D');
        exit;		    
    }	
	
	/*----------------------- Purchasable Item Report ------------------*/
	
	public function actionPurchaseitem()
    {	
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$supplier=$_GET['supplier'];
			$itemid=$_GET['itemid'];
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('po.purchase_order_no,po.purchase_order_amount,po.purchase_order_date,po.purchase_order_updated_on,poi.purchase_order_item_qty,i.item_desc,i.item_code,s.supplier_name, s.supplier_code')
		->from('purchase_order as po')
		->join('JOIN','supplier as s','`po`.`supplier_id` = `s`.`id`')		
		->join('JOIN','purchase_order_item as poi','`poi`.`purchase_order_id` = `po`.`id`')
		->join('JOIN','item as i','`i`.`id` = `poi`.`item_id`')
		->where(['between', '`po`.`purchase_order_updated_on`', $stdate.' 00:00:00', $endate.' 23:59:59'])
		->andwhere('`i`.`id` ='.$itemid)
		->andwhere('`s`.`supplier_code` ="'.$supplier.'"');		
		}else{
			$query->select('po.purchase_order_no,po.purchase_order_amount,po.purchase_order_date,po.purchase_order_updated_on,poi.purchase_order_item_qty,i.item_desc,i.item_code,s.supplier_name, s.supplier_code')
		->from('purchase_order as po')
		->join('JOIN','supplier as s','`po`.`supplier_id` = `s`.`id`')		
		->join('JOIN','purchase_order_item as poi','`poi`.`purchase_order_id` = `po`.`id`')
		->join('JOIN','item as i','`i`.`id` = `poi`.`item_id`');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 5,
		'totalCount' => $query->count(),
		]);
		$purchase = $query->orderBy('`po`.`purchase_order_updated_on` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();	
		
		// Query for getting Item list
		$query_item = new \yii\db\Query();		
		$item_list=$query_item->select("id,item_code")
		->FROM('`item`')->where(['item_active_status' => 'y'])
		->orderby('id asc')
		->all();
		
		// Query for getting Supplier code
		$query_supplier = new \yii\db\Query();		
		$supplier_list=$query_supplier->select("id,supplier_code,supplier_name")
		->FROM('`supplier`')
		->orderby('supplier_name asc')
		->all();
		
					
		    return $this->render('purchaseitem', [
           	'purchase' => $purchase,
			'pagination' => $pagination,
			'total' => $total,
			'supplier' => $supplier_list,
			'itemlist' => $item_list,
			
        ]);		
	}
	
	/*------------------------- Excel Reporting -------------------------*/
 
    public function actionPurchaseexcel()
    {		
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$supplier=$_GET['supplier'];
			$itemid=$_GET['itemid'];
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('po.purchase_order_no,po.purchase_order_amount,po.purchase_order_date,po.purchase_order_updated_on,poi.purchase_order_item_qty,i.item_desc,i.item_code,s.supplier_name, s.supplier_code')
		->from('purchase_order as po')
		->join('JOIN','supplier as s','`po`.`supplier_id` = `s`.`id`')		
		->join('JOIN','purchase_order_item as poi','`poi`.`purchase_order_id` = `po`.`id`')
		->join('JOIN','item as i','`i`.`id` = `poi`.`item_id`')
		->where(['between', '`po`.`purchase_order_updated_on`', $stdate.' 00:00:00', $endate.' 23:59:59'])
		->andwhere('`i`.`id` ='.$itemid)
		->andwhere('`s`.`supplier_code` ="'.$supplier.'"');		
		}else{
			$query->select('po.purchase_order_no,po.purchase_order_amount,po.purchase_order_date,po.purchase_order_updated_on,poi.purchase_order_item_qty,i.item_desc,i.item_code,s.supplier_name, s.supplier_code')
		->from('purchase_order as po')
		->join('JOIN','supplier as s','`po`.`supplier_id` = `s`.`id`')		
		->join('JOIN','purchase_order_item as poi','`poi`.`purchase_order_id` = `po`.`id`')
		->join('JOIN','item as i','`i`.`id` = `poi`.`item_id`');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
		
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Order No')            
			 ->setCellValue('B1', 'Item Desc')
			  ->setCellValue('C1', 'Quantity')
			 ->setCellValue('D1', 'Amount')
			 //->setCellValue('E1', 'Item Code')
			 ->setCellValue('E1', 'Supplier')
			 ->setCellValue('F1', 'Purchase Date')
			 ->setCellValue('G1', 'Order updated on');
                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
                $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['purchase_order_no']);                
				$objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['item_desc']);
				 $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['purchase_order_item_qty']);
				$objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['purchase_order_amount']);
				//$objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['item_code']);
				$objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['supplier_name']);
				$objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['purchase_order_date']);
				$objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['purchase_order_updated_on']);
                    $row++ ;
                }
                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "ExcelPurchaseItem_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');    
			   	
	}
	
	/*------------------------ PDF Purchase Report Generator -------------------*/
		
	public function actionPurchasepdf()
    {
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$supplier=$_GET['supplier'];
			$itemid=$_GET['itemid'];
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('po.purchase_order_no,po.purchase_order_amount,po.purchase_order_date,po.purchase_order_updated_on,poi.purchase_order_item_qty,i.item_desc,i.item_code,s.supplier_name, s.supplier_code')
		->from('purchase_order as po')
		->join('JOIN','supplier as s','`po`.`supplier_id` = `s`.`id`')		
		->join('JOIN','purchase_order_item as poi','`poi`.`purchase_order_id` = `po`.`id`')
		->join('JOIN','item as i','`i`.`id` = `poi`.`item_id`')
		->where(['between', '`po`.`purchase_order_updated_on`', $stdate.' 00:00:00', $endate.' 23:59:59'])
		->andwhere('`i`.`id` ='.$itemid)
		->andwhere('`s`.`supplier_code` ="'.$supplier.'"');		
		}else{
			$query->select('po.purchase_order_no,po.purchase_order_amount,po.purchase_order_date,po.purchase_order_updated_on,poi.purchase_order_item_qty,i.item_desc,i.item_code,s.supplier_name, s.supplier_code')
		->from('purchase_order as po')
		->join('JOIN','supplier as s','`po`.`supplier_id` = `s`.`id`')		
		->join('JOIN','purchase_order_item as poi','`poi`.`purchase_order_id` = `po`.`id`')
		->join('JOIN','item as i','`i`.`id` = `poi`.`item_id`');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('pdfpurchase',[          
			'report' => $reports,		
        ]));
		
        $mpdf->Output('PDFPurchaseitem.pdf', 'D');
        exit;		    
    }
	
	
 /* ------------------ Sales Order block ----------------- */

	
	public function actionSalesorder()
    {
       /*---------- Query for retrieving Branch names ---------- */     
        $query5 = new \yii\db\Query();
		
		$branch_list=$query5->select("id,branch_name")
		->FROM('`branch`')
		->orderby('branch_name asc')
		->all();     

	    if(isset($_GET['action']))
		{
			$cust_name = isset($_GET['cust_name']) ? $_GET['cust_name'] : null;
			$updated_by = isset($_GET['updated_by']) ? $_GET['updated_by'] : null;

			if($updated_by && strlen($updated_by)>0) {
				$sales_order_ids = \yii\helpers\ArrayHelper::map(Yii::$app->db->createCommand("SELECT id FROM sales_order WHERE sales_order_updated_by='".$updated_by."'")->queryAll(), 'id', 'id');
				if(!$sales_order_ids)		// to disable showing all records when above query is null
					$sales_order_ids = '-1';
			} else {
				$sales_order_ids = null;
			}
			 if($_GET['action']=="fix")
			 {
				$range=$_GET['range']; 
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="1" : $bwhere="`branch_id` ='".$branchid."'";
				$branchid=="all" ? $btwhere="1" : $btwhere=$branchid;	
				
               	$stdate=date('Y-m-d');			

			    switch($range){				
				case 1:$where="`sales_item_updated_on` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`sales_item_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			      }
				  
				switch($range){ // Condition for expenditure
				case 1:$exp_where="updated_on between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $exp_where="`updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$exp_where="";
				break;				
			      }
				  
				switch($range){ // Condition for Recovery
				case 1:$rec_where="updated_on between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $rec_where="`updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$rec_where="";
				break;				
			      }

			      switch($range){				
				case 1:$dep_where="`created_date` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $dep_where="`created_date` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$dep_where="";
				break;				
			      }

			      switch($range){				
				case 1:$trsfer_where="`received_date` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $trsfer_where="`received_date` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$trsfer_where="";
				break;				
			      }

            $total_query = new \yii\db\Query();
			$total_report=$total_query->select('*')
            ->from('daily_sales_report_detail')			
			->where($where)            
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')
			->andFilterWhere(['customer_name'=>$cust_name])
			->andFilterWhere(['sales_order_id'=>$sales_order_ids])
			->all();			
				  
			$query = new \yii\db\Query(); // Query to get detail Sales
			$query->select('*')
            ->from('daily_sales_report_detail')			
			->where($where)            
           // ->andwhere($iwhere)			
			->andwhere($bwhere)
			->andFilterWhere(['customer_name'=>$cust_name])
			->andFilterWhere(['sales_order_id'=>$sales_order_ids])
			->andwhere('`sales_order_status` <> "CAN"');		

            $sum_query = new \yii\db\Query(); // Query to get total Sales
			$total_sale=$sum_query->select('SUM(sales_item_qty*sales_item_discount_price_with_tax) as total_sale')
            ->from('daily_sales_report_detail')
			->where($where)            
            ->andFilterWhere(['customer_name'=>$cust_name])
            ->andFilterWhere(['sales_order_id'=>$sales_order_ids])
           // ->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')		
            ->all();

			 $sum_query = new \yii\db\Query(); // Query to get total Expenditure
			 $total_exp=$sum_query->select('SUM(amount) as total_expenditure')
            ->from('expenditure')			
			->where($exp_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')
			//->andwhere('`sales_order_status` <> "CAN"')		
            ->all();
			
			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_rec=$sum_query->select('SUM(amount) as total_recovery')
			->from('recovery')			
			->where($rec_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_cash_rec=$sum_query->select('SUM(amount) as total_cash_recovery')
			->from('recovery')			
			->where($rec_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode` = "CASH"')	
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_bank_rec=$sum_query->select('SUM(amount) as total_bank_recovery')
			->from('recovery')			
			->where($rec_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode`!= "CASH"')	
			->all(); 


			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_depo=$sum_query->select('SUM(amount) as total_deposite')
			->from('deposit')			
			->where($dep_where)          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $cash_depo=$sum_query->select('SUM(amount) as cash_deposite')
			->from('deposit')			
			->where($dep_where)          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`= " " || `cheque_no`IS NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $bank_depo=$sum_query->select('SUM(amount) as bank_deposite')
			->from('deposit')			
			->where($dep_where)          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`!= " " && `cheque_no`IS NOT NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $branch_cash_transfer=$sum_query->select('SUM(amount) as branch_cash_transfer')
			->from('branch_cash_transfer')			
			->where($trsfer_where)          	
			->andwhere('`status` = "REC" && source_branch = '.$btwhere.'')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $branch_cash_receive=$sum_query->select('SUM(amount) as branch_cash_receive')
			->from('branch_cash_transfer')			
			->where($trsfer_where)          	
			->andwhere('`status` = "REC" && target_branch = '.$btwhere.'')
			->all();
			//print_r($branch_cash_transfer);die();
			
			}
		  if($_GET['action']=="custom")
			 {
				$stdate=$_GET['startdate'];
				$endate=$_GET['enddate'];
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="1" : $bwhere="`branch_id` ='".$branchid."'"; 
				$branchid=="all" ? $btwhere="1" : $btwhere=$branchid;
				
				$total_query = new \yii\db\Query();
			    $total_report=$total_query->select('*')
                ->from('daily_sales_report_detail')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				->andFilterWhere(['customer_name'=>$cust_name])
				->andFilterWhere(['sales_order_id'=>$sales_order_ids])
				//->andwhere($iwhere)			
				->andwhere($bwhere)
				->all();
				
				$query = new \yii\db\Query();
			    $query->select('*')
                ->from('daily_sales_report_detail')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				->andFilterWhere(['customer_name'=>$cust_name])
				->andFilterWhere(['sales_order_id'=>$sales_order_ids])
				//->andwhere($iwhere)			
				->andwhere($bwhere);

             $sum_query = new \yii\db\Query();
			 $total_sale=$sum_query->select('SUM(sales_item_qty*sales_item_discount_price_with_tax) as total_sale')
            ->from('daily_sales_report_detail')			
			->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])       
			->andFilterWhere(['customer_name'=>$cust_name])
			->andFilterWhere(['sales_order_id'=>$sales_order_ids])
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')		
            ->all();	

             $sum_query = new \yii\db\Query(); // Query to get total Expenditure
			 $total_exp=$sum_query->select('SUM(amount) as total_expenditure')
            ->from('expenditure')	
            ->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59']) 			          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')
			->all();
			
			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_rec=$sum_query->select('SUM(amount) as total_recovery')
			->from('recovery')			
			->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_cash_rec=$sum_query->select('SUM(amount) as total_cash_recovery')
			->from('recovery')			
			->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode` ="CASH"')	
			->all();

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_bank_rec=$sum_query->select('SUM(amount) as total_bank_recovery')
			->from('recovery')			
			->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode`!= "CASH"')	
			->all();


			

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $cash_depo=$sum_query->select('SUM(amount) as cash_deposite')
			->from('deposit')			
			->where(['between', '`created_date`',$stdate.' 00:00:00',$endate.' 23:59:59'])       	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`= " " || `cheque_no`IS NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $bank_depo=$sum_query->select('SUM(amount) as bank_deposite')
			->from('deposit')			
			->where(['between', '`created_date`',$stdate.' 00:00:00',$endate.' 23:59:59'])          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`!= " " && `cheque_no`IS NOT NULL')
			->all();
			
			$sum_query = new \yii\db\Query(); 
			 $branch_cash_transfer=$sum_query->select('SUM(amount) as branch_cash_transfer')
			->from('branch_cash_transfer')			
			->where(['between', '`received_date`',$stdate.' 00:00:00',$endate.' 23:59:59']) 
			->andwhere('`status` = "REC" && source_branch = '.$btwhere.'')
			->all();
			$sum_query = new \yii\db\Query(); 
			 $branch_cash_receive=$sum_query->select('SUM(amount) as branch_cash_receive')
			->from('branch_cash_transfer')			
			->where(['between', '`received_date`',$stdate.' 00:00:00',$endate.' 23:59:59']) 
			->andwhere('`status` = "REC" && target_branch = '.$btwhere.'')
			->all();  
			
			 }			
		}else{
						
            $query = new \yii\db\Query();
			$query->select('*')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"');

            $query = new \yii\db\Query();
			$total_report=$query->select('*')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"')
			->all();
			

            $sum_query = new \yii\db\Query();
			$total_sale=$sum_query->select('SUM(sales_item_qty*sales_item_discount_price_with_tax) as total_sale')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"')			
            ->all();
		   //---------------------------------------		   
			 $sum_query = new \yii\db\Query(); // Query to get total Expenditure
			 $total_exp=$sum_query->select('SUM(amount) as total_expenditure')
			->from('expenditure')
            ->where('`status` <> "CAN"')			
			->all();  
			
			 $sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_rec=$sum_query->select('SUM(amount) as total_recovery')
			->from('recovery')				
			->where('`status` <> "CAN"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_cash_rec=$sum_query->select('SUM(amount) as total_cash_recovery')
			->from('recovery')				
			->where('`status` <> "CAN"')
			->andwhere('`payment_mode`="CASH"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_bank_rec=$sum_query->select('SUM(amount) as total_bank_recovery')
			->from('recovery')				
			->where('`status` <> "CAN"')
			->andwhere('`payment_mode`!="CASH"')		
			->all(); 


			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_depo=$sum_query->select('SUM(amount) as total_deposite')
			->from('deposit')
			->andwhere('`status` = "app"')
			->all(); 



			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $cash_depo=$sum_query->select('SUM(amount) as cash_deposite')
			->from('deposit')			
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`= " " || `cheque_no`IS NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $bank_depo=$sum_query->select('SUM(amount) as bank_deposite')
			->from('deposit')	
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`!= " " && `cheque_no`IS NOT NULL')
			->all();

			$sum_query = new \yii\db\Query(); 
			 $branch_cash_transfer=$sum_query->select('SUM(amount) as branch_cash_transfer')
			->from('branch_cash_transfer')			
			->andwhere('`status` = "REC"')
			->all(); 

			$sum_query = new \yii\db\Query(); 
			 $branch_cash_receive=$sum_query->select('SUM(amount) as branch_cash_receive')
			->from('branch_cash_transfer')			
			->andwhere('`status` = "REC"')
			->all();

		  }	
		  

		//------------------------------------------		
				
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderby('`sales_item_updated_on` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();
		// Get Sales order invoice IDs
		
		$invoice_id=array();
		
		//echo "<pre>";
		//print_r($total_report);
		
		foreach($total_report as $data){
			
			$invoice_id[]=$data['sales_invoice_id'];
		}	
        !empty($invoice_id)?$invoice_ids=implode(",",$invoice_id):$invoice_ids='0';
		
		//echo $invoice_ids; exit();
		
		
		// Get Sales order IDs
		$sales_id=array();
		foreach($total_report as $data){
			
			$sales_id[]=$data['sales_order_id'];
		}
		
		//print_r($reports); exit();
		 !empty($sales_id)?$sales_order_ids=implode(",",$sales_id):$sales_order_ids='0';	
		//$sales_order_ids=implode(",",$sales_id);
		
		/* --------  Query for total cash sales ---------*/
			
		$where="`sales_payment_mode` ='CASH'"; 
		
		$cash_qry = new \yii\db\Query();		
		
		$total_cash_sale=$cash_qry->select("sum(`sales_payment_amt`) as total_cash_sale")
		->FROM('`sales_payment`')			
		->where('`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sales_payment_mode="CASH"')
		->andwhere('recovery_id= 0')       		
		->all(); 		
				
		/* --------  Query for total Bank sales ---------*/
		
		$bank_qry = new \yii\db\Query();		

         $total_bank_sale=$cash_qry->select("sum(`sales_payment_amt`) as total_bank_sale")
		->FROM('`sales_payment`')			
		->where('`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sales_payment_mode!="CASH"') 
		->andwhere('recovery_id= 0')       		
		->all(); 		
		
		/* --------  Query for total payment ---------*/

		$sales_amount=$cash_qry->select("*")
		->FROM('`sales_order_invoice`')			
		->where('`id` IN('.$invoice_ids.')')
		//->andwhere('sales_payment_mode="CASH"')       		
		->all(); 

		$due=0;
		$advance=0;
		foreach($sales_amount as $amount)
		{ 

			$payment_amount= Salespayment::find()->where(['sales_order_invoice_id'=>($amount['id']) ])->sum('sales_payment_amt');
			if($payment_amount)
			{
				if($amount['sales_order_invoice_amount']<$payment_amount)
				{
					$advance=$advance+($payment_amount - $amount['sales_order_invoice_amount']);
				}
				elseif($amount['sales_order_invoice_amount']>$payment_amount)
				{
					$due=$due+($amount['sales_order_invoice_amount']-$payment_amount);

				}
			}
			else
			{
				$due=$due+$amount['sales_order_invoice_amount'];
			}
			

			
			
			//$totalpayment=$cash_data['total_cash_sale'];
		}
		
			/*echo "<pre>";
					
			print_r($total_bank_rec);
			die();*/
		/* --------  Query for total Discount ---------*/
		
		$discount_qry = new \yii\db\Query();
		
		$total_discount=$discount_qry->select("sum(`sales_order_discount_amt`) as total_discount")
		->FROM('`sales_order`')
		->where('`id` IN('.$sales_order_ids.')')
		//->andwhere($where)		
		->all();

		//transport
		$transport = new \yii\db\Query();
		
		$total_transport=$transport->select("sum(`sales_order_transport_charge`) as total_transport")
		->FROM('`sales_order`')
		->where('`id` IN('.$sales_order_ids.')')
		//->andwhere($where)		
		->all();	
		
		/*---------- Query for retrieving Item list ---------*/
        $query4 = new \yii\db\Query();
		
		$item_list=$query4->select("id,item_code")
		->FROM('`item`')->where(['item_active_status' => 'y'])
		->orderby('item_desc asc')
		->all();	
		
		    return $this->render('salesorder', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
            'total_sale' => $total_sale,
            'total_cash_sale' => $total_cash_sale,
            'total_bank_sale' => $total_bank_sale,
			'total_discounts' => $total_discount,
			'total_expenditure' => $total_exp,
			'total_recovery' => $total_rec,
			'total_bank_recovery' => $total_bank_rec,	
			'total_cash_recovery' => $total_cash_rec,
		    'itemlist' => $item_list,			
			'branchlist' => $branch_list,
			'salesorder_ids' => $sales_order_ids,
			'due' => $due,
			'advance' => $advance,
			'cash_depo' => $cash_depo,
			'bank_depo' => $bank_depo,
			'total_transport' => $total_transport,
			'branch_cash_transfer' => $branch_cash_transfer,
			'branch_cash_receive' => $branch_cash_receive,

        ]);	
    }
	
 /*------------------------- Sales Order Excel Reporting -------------------------*/
 
    public function actionSalesorderexcel()
    {	
	   $query5 = new \yii\db\Query();
		
		$branch_list=$query5->select("id,branch_name")
		->FROM('`branch`')
		->orderby('branch_name asc')
		->all();     
		
		


	    if(isset($_GET['action']))
		{
			 if($_GET['action']=="fix")
			 {
				$range=$_GET['range']; 
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="1" : $bwhere="`branch_id` ='".$branchid."'";
				$branchid=="all" ? $btwhere="1" : $btwhere=$branchid;	
				
               	$stdate=date('Y-m-d');			

			    switch($range){				
				case 1:$where="`sales_item_updated_on` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`sales_item_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			      }
				  
				switch($range){ // Condition for expenditure
				case 1:$exp_where="updated_on between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $exp_where="`updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$exp_where="";
				break;				
			      }
				  
				switch($range){ // Condition for Recovery
				case 1:$rec_where="updated_on between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $rec_where="`updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$rec_where="";
				break;				
			      }

			      switch($range){				
				case 1:$dep_where="`created_date` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $dep_where="`created_date` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$dep_where="";
				break;				
			      }

			      switch($range){				
				case 1:$trsfer_where="`received_date` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $trsfer_where="`received_date` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$trsfer_where="";
				break;				
			      }
			
            $total_query = new \yii\db\Query();
			$total_report=$total_query->select('*')
            ->from('daily_sales_report_detail')			
			->where($where)            
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')
			->all();			
				  
			$query = new \yii\db\Query(); // Query to get detail Sales
			$query->select('*')
            ->from('daily_sales_report_detail')			
			->where($where)            
           // ->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"');		

            $sum_query = new \yii\db\Query(); // Query to get total Sales
			$total_sale=$sum_query->select('SUM(sales_item_qty*sales_item_discount_price_with_tax) as total_sale')
            ->from('daily_sales_report_detail')			
			->where($where)            
           // ->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')		
            ->all();

			 $sum_query = new \yii\db\Query(); // Query to get total Expenditure
			 $total_exp=$sum_query->select('SUM(amount) as total_expenditure')
            ->from('expenditure')			
			->where($exp_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')
			//->andwhere('`sales_order_status` <> "CAN"')		
            ->all();
			
			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_rec=$sum_query->select('SUM(amount) as total_recovery')
			->from('recovery')			
			->where($rec_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_cash_rec=$sum_query->select('SUM(amount) as total_cash_recovery')
			->from('recovery')			
			->where($rec_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode` = "CASH"')	
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_bank_rec=$sum_query->select('SUM(amount) as total_bank_recovery')
			->from('recovery')			
			->where($rec_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode`!= "CASH"')	
			->all(); 


			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_depo=$sum_query->select('SUM(amount) as total_deposite')
			->from('deposit')			
			->where($dep_where)          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $cash_depo=$sum_query->select('SUM(amount) as cash_deposite')
			->from('deposit')			
			->where($dep_where)          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`= " " || `cheque_no`IS NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $bank_depo=$sum_query->select('SUM(amount) as bank_deposite')
			->from('deposit')			
			->where($dep_where)          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`!= " " && `cheque_no`IS NOT NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $branch_cash_transfer=$sum_query->select('SUM(amount) as branch_cash_transfer')
			->from('branch_cash_transfer')			
			->where($trsfer_where)          	
			->andwhere('`status` = "REC" && source_branch = '.$btwhere.'')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $branch_cash_receive=$sum_query->select('SUM(amount) as branch_cash_receive')
			->from('branch_cash_transfer')			
			->where($trsfer_where)          	
			->andwhere('`status` = "REC" && target_branch = '.$btwhere.'')
			->all();
			//print_r($branch_cash_transfer);die();
			
			}
		  if($_GET['action']=="custom")
			 {
				$stdate=$_GET['startdate'];
				$endate=$_GET['enddate'];
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="1" : $bwhere="`branch_id` ='".$branchid."'"; 
				$branchid=="all" ? $btwhere="1" : $btwhere=$branchid;
				
				$total_query = new \yii\db\Query();
			    $total_report=$total_query->select('*')
                ->from('daily_sales_report_detail')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere)
				->all();
				
				$query = new \yii\db\Query();
			    $query->select('*')
                ->from('daily_sales_report_detail')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere);

             $sum_query = new \yii\db\Query();
			 $total_sale=$sum_query->select('SUM(sales_item_qty*sales_item_discount_price_with_tax) as total_sale')
            ->from('daily_sales_report_detail')			
			->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])       
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')		
            ->all();	

             $sum_query = new \yii\db\Query(); // Query to get total Expenditure
			 $total_exp=$sum_query->select('SUM(amount) as total_expenditure')
            ->from('expenditure')	
            ->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59']) 			          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')
			->all();
			
			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_rec=$sum_query->select('SUM(amount) as total_recovery')
			->from('recovery')			
			->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_cash_rec=$sum_query->select('SUM(amount) as total_cash_recovery')
			->from('recovery')			
			->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode` ="CASH"')	
			->all();

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_bank_rec=$sum_query->select('SUM(amount) as total_bank_recovery')
			->from('recovery')			
			->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode`!= "CASH"')	
			->all();


			

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $cash_depo=$sum_query->select('SUM(amount) as cash_deposite')
			->from('deposit')			
			->where(['between', '`created_date`',$stdate.' 00:00:00',$endate.' 23:59:59'])       	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`= " " || `cheque_no`IS NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $bank_depo=$sum_query->select('SUM(amount) as bank_deposite')
			->from('deposit')			
			->where(['between', '`created_date`',$stdate.' 00:00:00',$endate.' 23:59:59'])          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`!= " " && `cheque_no`IS NOT NULL')
			->all();
			
			$sum_query = new \yii\db\Query(); 
			 $branch_cash_transfer=$sum_query->select('SUM(amount) as branch_cash_transfer')
			->from('branch_cash_transfer')			
			->where(['between', '`received_date`',$stdate.' 00:00:00',$endate.' 23:59:59']) 
			->andwhere('`status` = "REC" && source_branch = '.$btwhere.'')
			->all();
			$sum_query = new \yii\db\Query(); 
			 $branch_cash_receive=$sum_query->select('SUM(amount) as branch_cash_receive')
			->from('branch_cash_transfer')			
			->where(['between', '`received_date`',$stdate.' 00:00:00',$endate.' 23:59:59']) 
			->andwhere('`status` = "REC" && target_branch = '.$btwhere.'')
			->all();  
			
			 }			
		}else{
						
            $query = new \yii\db\Query();
			$query->select('*')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"');

            $query = new \yii\db\Query();
			$total_report=$query->select('*')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"')
			->all();
			

            $sum_query = new \yii\db\Query();
			$total_sale=$sum_query->select('SUM(sales_item_qty*sales_item_discount_price_with_tax) as total_sale')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"')			
            ->all();
		   //---------------------------------------		   
			 $sum_query = new \yii\db\Query(); // Query to get total Expenditure
			 $total_exp=$sum_query->select('SUM(amount) as total_expenditure')
			->from('expenditure')
            ->where('`status` <> "CAN"')			
			->all();  
			
			 $sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_rec=$sum_query->select('SUM(amount) as total_recovery')
			->from('recovery')				
			->where('`status` <> "CAN"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_cash_rec=$sum_query->select('SUM(amount) as total_cash_recovery')
			->from('recovery')				
			->where('`status` <> "CAN"')
			->andwhere('`payment_mode`="CASH"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_bank_rec=$sum_query->select('SUM(amount) as total_bank_recovery')
			->from('recovery')				
			->where('`status` <> "CAN"')
			->andwhere('`payment_mode`!="CASH"')		
			->all(); 


			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_depo=$sum_query->select('SUM(amount) as total_deposite')
			->from('deposit')
			->andwhere('`status` = "app"')
			->all(); 



			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $cash_depo=$sum_query->select('SUM(amount) as cash_deposite')
			->from('deposit')			
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`= " " || `cheque_no`IS NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $bank_depo=$sum_query->select('SUM(amount) as bank_deposite')
			->from('deposit')	
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`!= " " && `cheque_no`IS NOT NULL')
			->all();

			$sum_query = new \yii\db\Query(); 
			 $branch_cash_transfer=$sum_query->select('SUM(amount) as branch_cash_transfer')
			->from('branch_cash_transfer')			
			->andwhere('`status` = "REC"')
			->all(); 

			$sum_query = new \yii\db\Query(); 
			 $branch_cash_receive=$sum_query->select('SUM(amount) as branch_cash_receive')
			->from('branch_cash_transfer')			
			->andwhere('`status` = "REC"')
			->all();

		  }	
		 

		//------------------------------------------		
				
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		/*$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $query->count(),
		]);*/
		$reports = $query->orderby('`sales_item_updated_on` asc')
		//->offset($pagination->offset)
		//->limit($pagination->limit)
		->all();
		// Get Sales order invoice IDs
		
		$invoice_id=array();
		
		//echo "<pre>";
		//print_r($total_report);
		
		foreach($total_report as $data){
			
			$invoice_id[]=$data['sales_invoice_id'];
		}	
        !empty($invoice_id)?$invoice_ids=implode(",",$invoice_id):$invoice_ids='0';
		
		//echo $invoice_ids; exit();
		
		
		// Get Sales order IDs
		$sales_id=array();
		foreach($total_report as $data){
			
			$sales_id[]=$data['sales_order_id'];
		}
		
		//print_r($reports); exit();
		 !empty($sales_id)?$sales_order_ids=implode(",",$sales_id):$sales_order_ids='0';	
		//$sales_order_ids=implode(",",$sales_id);
		
		/* --------  Query for total cash sales ---------*/
			
		$where="`sales_payment_mode` ='CASH'"; 
		
		$cash_qry = new \yii\db\Query();		
		
		$total_cash_sale=$cash_qry->select("sum(`sales_payment_amt`) as total_cash_sale")
		->FROM('`sales_payment`')			
		->where('`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sales_payment_mode="CASH"')
		->andwhere('recovery_id= 0')       		
		->all(); 		
				
		/* --------  Query for total Bank sales ---------*/
		
		$bank_qry = new \yii\db\Query();		

         $total_bank_sale=$cash_qry->select("sum(`sales_payment_amt`) as total_bank_sale")
		->FROM('`sales_payment`')			
		->where('`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sales_payment_mode!="CASH"') 
		->andwhere('recovery_id= 0')       		
		->all(); 		
		
		/* --------  Query for total payment ---------*/

		$sales_amount=$cash_qry->select("*")
		->FROM('`sales_order_invoice`')			
		->where('`id` IN('.$invoice_ids.')')
		//->andwhere('sales_payment_mode="CASH"')       		
		->all(); 

		$due=0;
		$advance=0;
		foreach($sales_amount as $amount)
		{ 

			$payment_amount= Salespayment::find()->where(['sales_order_invoice_id'=>($amount['id']) ])->sum('sales_payment_amt');
			if($payment_amount)
			{
				if($amount['sales_order_invoice_amount']<$payment_amount)
				{
					$advance=$advance+($payment_amount - $amount['sales_order_invoice_amount']);
				}
				elseif($amount['sales_order_invoice_amount']>$payment_amount)
				{
					$due=$due+($amount['sales_order_invoice_amount']-$payment_amount);

				}
			}
			else
			{
				$due=$due+$amount['sales_order_invoice_amount'];
			}
			

			
			
			//$totalpayment=$cash_data['total_cash_sale'];
		}
		
			/*echo "<pre>";
					
			print_r($total_bank_rec);
			die();*/
		/* --------  Query for total Discount ---------*/
		
		$discount_qry = new \yii\db\Query();
		
		$total_discount=$discount_qry->select("sum(`sales_order_discount_amt`) as total_discount")
		->FROM('`sales_order`')
		->where('`id` IN('.$sales_order_ids.')')
		//->andwhere($where)		
		->all();

		//transport
		$transport = new \yii\db\Query();
		
		$total_transport=$transport->select("sum(`sales_order_transport_charge`) as total_transport")
		->FROM('`sales_order`')
		->where('`id` IN('.$sales_order_ids.')')
		//->andwhere($where)		
		->all();	
		
		/*---------- Query for retrieving Item list ---------*/
        $query4 = new \yii\db\Query();
		
		$item_list=$query4->select("id,item_code")
		->FROM('`item`')->where(['item_active_status' => 'y'])
		->orderby('item_desc asc')
		->all();

		 $total_cashpayment=0;

	
	foreach($total_sale as $sale){ $total_sale=$sale['total_sale']; }
	foreach($total_cash_sale as $cash_data){ $total_cashpayment=$cash_data['total_cash_sale'];} 
	foreach($total_bank_sale as $bank_data){ $total_bankpayment=$bank_data['total_bank_sale']; }
	foreach($total_discount as $disc_data){ $total_discount=$disc_data['total_discount'];}
	foreach($total_exp as $exp_data){ $total_expenditure=$exp_data['total_expenditure'];}
	foreach($total_rec as $rec_data){ $total_recovery=$rec_data['total_recovery'];}

	foreach($total_cash_rec as $rec_data){ $total_cash_recovery=$rec_data['total_cash_recovery'];}

	foreach($total_bank_rec as $rec_data){ $total_bank_recovery=$rec_data['total_bank_recovery'];}

	foreach($total_depo as $deposite_data){ $total_deposite=$deposite_data['total_deposite'];}

	foreach($total_transport as $transport){ $total_transport=$transport['total_transport'];}

	foreach($cash_depo as $deposite_data){ $total_cash_deposite=$deposite_data['cash_deposite'];}
	foreach($bank_depo as $deposite_data){ $total_bank_deposite=$deposite_data['bank_deposite'];}
	foreach($branch_cash_transfer as $transfer_data){ $total_transfer=$transfer_data['branch_cash_transfer'];}
	foreach($branch_cash_receive as $receive_data){ $total_receive=$receive_data['branch_cash_receive'];}
	
	

	$total_cash_sales=($total_bankpayment+$total_cashpayment);



         /*$total_cashpayment=0;
	
		foreach($total_sale as $sale){ $total_sale=$sale['total_sale']; }
		foreach($total_cash_sale as $cash_data){ $total_cashpayment=$cash_data['total_cash_sale'];} 
		foreach($total_bank_sale as $bank_data){ $total_bankpayment=$bank_data['total_bank_sale']; }
		foreach($total_discount as $disc_data){ $total_discount=$disc_data['total_discount'];}
		foreach($total_exp as $exp_data){ $total_expenditure=$exp_data['total_expenditure'];}
		foreach($total_rec as $rec_data){ $total_recovery=$rec_data['total_recovery'];}
		
		$due=$total_sale-($total_cashpayment+$total_bankpayment);
		if($due>$total_discount){
			$total_dues=$due-$total_discount;		
		}else{ $total_dues=$due+$total_discount; }
			
		$total_cash_sales=($total_recovery+$total_cashpayment)-$total_expenditure;
		*/	
		
		$total_amount_sales = $total_cash_sales-$total_deposite;
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);
               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'CHALLAN')
             ->setCellValue('B1', 'DATE')
			 ->setCellValue('C1', 'TO')
			 ->setCellValue('D1', 'PARTICULARS')
			 ->setCellValue('E1', 'QUANTITY')
			 ->setCellValue('F1', 'RATE')
			 ->setCellValue('G1', 'AMOUNT')			
			 ->setCellValue('H1', 'BRANCH');			
			              
                 $row=2;
                                
                foreach ($reports as $data) 
                {  
				                        
					  $date=date('d-M,Y',strtotime($data['sales_item_updated_on']));
					  $amount=$data['sales_item_qty']*$data['sales_item_discount_price_with_tax'];
					  //$due=$data['sales_order_net_total']-$spayment['sales_payment_amt'];		 
					  
		              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['sales_order_no']); 
					  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$date);
					  $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['customer_name']);
		              $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['item_desc']);
					  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['sales_item_qty']);
					  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['sales_item_discount_price_with_tax']);		  	  
					  $objPHPExcel->getActiveSheet()->setCellValue('G'.$row, $amount);			  
					  $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$data['branch_name']);			 
						
		              $summery=$row++ ;
                }  


               $summery+=2;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,'SALES AMOUNT'); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,$total_sale+$total_transport);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'CASH SALES');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,$total_cashpayment);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');

			  $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,'DISCOUNT AMOUNT'); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,$total_discount);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'BANK SALES');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,$total_bankpayment);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');

              $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,''); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,'');
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'DUE AMOUNT');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,$due);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');

              $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,'TOTAL ADVANCE'); 
			   $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,$advance);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,'');
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');

			  $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,'TOTAL RECOVERY AMOUNT'); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,$total_recovery);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'CASH RECOVERY AMOUNT');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,$total_cash_recovery);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');


              $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,''); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,'');
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'BANK RECOVERY AMOUNT');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,$total_bank_recovery);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');

              


              $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,'EXPENDITURE AMOUNT'); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,$total_expenditure);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,'');
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');

              

			  $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,'TOTAL DEPOSITE AMOUNT'); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,$total_deposite);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'CASH DEPOSITE AMOUNT');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,$total_cash_deposite);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');

			  $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,''); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,'');
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'BANK DEPOSITE AMOUNT');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,$total_bank_deposite);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');

			  $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,'BRANCH CASH TRANSFER'); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,$total_transfer);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'BRANCH CASH RECEIVE');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,$total_receive);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');

			  $summery+=1;
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$summery,'TOTAL BANK BALANCE'); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$summery,$total_bank_recovery+$total_bankpayment-$total_bank_deposite);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$summery,'');
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$summery,'TOTAL CASH BALANCE');
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$summery,$total_cash_recovery+$total_cashpayment-$total_cash_deposite-$total_expenditure-$total_transfer+$total_receive);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$summery,'');		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$summery, '');			
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$summery,'');			  

		// cash closing denominations report only when report is generated for one day
		if ($stdate == $endate && $branchid) {
			$cash_closing = SalesClosingDenomination::find()->asArray()->select('sales_closing_denomination.id as sales_closing_denomination_id, branch_name, amount, closed_by, remark, accepted_by')->leftJoin('branch', 'branch.id=branch_id')->where(['branch_id' => $branchid, 'record_status' => '1', 'closing_date' => $stdate, 'status' => '1'])->one();
			if ($cash_closing) {
				$cash_closing_denominations = SalesClosingItemsDenomination::find()->asArray()->select('sales_closing_type_denomination.name as denomination, amount as qty')->leftJoin('sales_closing_type_denomination', 'sales_closing_type_denomination.id=sales_closing_type_denomination_id')->where(['sales_closing_denomination_id' => $cash_closing['sales_closing_denomination_id']])->all();
				if ($cash_closing_denominations) {
					$summery+=2;
					$objPHPExcel->getActiveSheet()->setCellValue('A'.$summery, 'Cash Closing for ' . date('d/m/Y', strtotime($stdate)));
					$summery+=1;
					$objPHPExcel->getActiveSheet()->setCellValue('A'.$summery, 'Branch');
					$objPHPExcel->getActiveSheet()->setCellValue('B'.$summery, 'Closed by');
					$objPHPExcel->getActiveSheet()->setCellValue('C'.$summery, 'Accepted by');
					$summery+=1;
					$objPHPExcel->getActiveSheet()->setCellValue('A'.$summery, $cash_closing['branch_name']);
					$objPHPExcel->getActiveSheet()->setCellValue('B'.$summery, $cash_closing['closed_by']);
					$objPHPExcel->getActiveSheet()->setCellValue('C'.$summery, $cash_closing['accepted_by']);
					$summery+=2;
					$objPHPExcel->getActiveSheet()->setCellValue('A'.$summery, 'Denomination');
					$objPHPExcel->getActiveSheet()->setCellValue('B'.$summery, 'Qty');
					$objPHPExcel->getActiveSheet()->setCellValue('C'.$summery, 'Total');
					foreach ($cash_closing_denominations as $denomination) {
						$summery+=1;
						$objPHPExcel->getActiveSheet()->setCellValue('A'.$summery, $denomination['denomination']);
						$objPHPExcel->getActiveSheet()->setCellValue('B'.$summery, $denomination['qty']);
						$denomination_number = (int) filter_var($denomination['denomination'], FILTER_SANITIZE_NUMBER_INT);	// extract number from alphanumeric
						$objPHPExcel->getActiveSheet()->setCellValue('C'.$summery, $denomination_number * $denomination['qty']);
					}
					$summery+=1;
					$objPHPExcel->getActiveSheet()->setCellValue('B'.$summery, 'Grand total');
					$objPHPExcel->getActiveSheet()->setCellValue('C'.$summery, (int)$cash_closing['amount']);
					if ($cash_closing['remark']) {
						$summery+=2;
						$objPHPExcel->getActiveSheet()->setCellValue('A'.$summery, 'Remark: ' . $cash_closing['remark']);
					}
				}
			}
		}


        header('Content-Type: application/vnd.ms-excel');
        $filename = "ExcelSalesOrder_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');   			   	
	}
	
	/*------------------------ PDF Sales Order Report Generator -------------------*/
		
	public function actionSalesorderpdf()
    {
	   /*---------- Query for retrieving Branch names ---------- */     
        $query5 = new \yii\db\Query();
		
		$branch_list=$query5->select("id,branch_name")
		->FROM('`branch`')
		->orderby('branch_name asc')
		->all();     
		
		


	    if(isset($_GET['action']))
		{
			 if($_GET['action']=="fix")
			 {
				$range=$_GET['range']; 
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="1" : $bwhere="`branch_id` ='".$branchid."'";
				$branchid=="all" ? $btwhere="1" : $btwhere=$branchid;	
				
               	$stdate=date('Y-m-d');			

			    switch($range){				
				case 1:$where="`sales_item_updated_on` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`sales_item_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			      }
				  
				switch($range){ // Condition for expenditure
				case 1:$exp_where="updated_on between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$exp_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $exp_where="`updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$exp_where="";
				break;				
			      }
				  
				switch($range){ // Condition for Recovery
				case 1:$rec_where="updated_on between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$rec_where="`updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $rec_where="`updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$rec_where="";
				break;				
			      }

			      switch($range){				
				case 1:$dep_where="`created_date` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$dep_where="`created_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $dep_where="`created_date` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$dep_where="";
				break;				
			      }

			      switch($range){				
				case 1:$trsfer_where="`received_date` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$trsfer_where="`received_date` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $trsfer_where="`received_date` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$trsfer_where="";
				break;				
			      }
			
            $total_query = new \yii\db\Query();
			$total_report=$total_query->select('*')
            ->from('daily_sales_report_detail')			
			->where($where)            
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')
			->all();			
				  
			$query = new \yii\db\Query(); // Query to get detail Sales
			$query->select('*')
            ->from('daily_sales_report_detail')			
			->where($where)            
           // ->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"');		

            $sum_query = new \yii\db\Query(); // Query to get total Sales
			$total_sale=$sum_query->select('SUM(sales_item_qty*sales_item_discount_price_with_tax) as total_sale')
            ->from('daily_sales_report_detail')			
			->where($where)            
           // ->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')		
            ->all();

			 $sum_query = new \yii\db\Query(); // Query to get total Expenditure
			 $total_exp=$sum_query->select('SUM(amount) as total_expenditure')
            ->from('expenditure')			
			->where($exp_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')
			//->andwhere('`sales_order_status` <> "CAN"')		
            ->all();
			
			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_rec=$sum_query->select('SUM(amount) as total_recovery')
			->from('recovery')			
			->where($rec_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_cash_rec=$sum_query->select('SUM(amount) as total_cash_recovery')
			->from('recovery')			
			->where($rec_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode` = "CASH"')	
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_bank_rec=$sum_query->select('SUM(amount) as total_bank_recovery')
			->from('recovery')			
			->where($rec_where)          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode`!= "CASH"')	
			->all(); 


			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_depo=$sum_query->select('SUM(amount) as total_deposite')
			->from('deposit')			
			->where($dep_where)          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $cash_depo=$sum_query->select('SUM(amount) as cash_deposite')
			->from('deposit')			
			->where($dep_where)          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`= " " || `cheque_no`IS NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $bank_depo=$sum_query->select('SUM(amount) as bank_deposite')
			->from('deposit')			
			->where($dep_where)          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`!= " " && `cheque_no`IS NOT NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $branch_cash_transfer=$sum_query->select('SUM(amount) as branch_cash_transfer')
			->from('branch_cash_transfer')			
			->where($trsfer_where)          	
			->andwhere('`status` = "REC" && source_branch = '.$btwhere.'')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $branch_cash_receive=$sum_query->select('SUM(amount) as branch_cash_receive')
			->from('branch_cash_transfer')			
			->where($trsfer_where)          	
			->andwhere('`status` = "REC" && target_branch = '.$btwhere.'')
			->all();
			//print_r($branch_cash_transfer);die();
			
			}
		  if($_GET['action']=="custom")
			 {
				$stdate=$_GET['startdate'];
				$endate=$_GET['enddate'];
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="1" : $bwhere="`branch_id` ='".$branchid."'"; 
				$branchid=="all" ? $btwhere="1" : $btwhere=$branchid;
				
				$total_query = new \yii\db\Query();
			    $total_report=$total_query->select('*')
                ->from('daily_sales_report_detail')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere)
				->all();
				
				$query = new \yii\db\Query();
			    $query->select('*')
                ->from('daily_sales_report_detail')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere);

             $sum_query = new \yii\db\Query();
			 $total_sale=$sum_query->select('SUM(sales_item_qty*sales_item_discount_price_with_tax) as total_sale')
            ->from('daily_sales_report_detail')			
			->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])       
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')		
            ->all();	

             $sum_query = new \yii\db\Query(); // Query to get total Expenditure
			 $total_exp=$sum_query->select('SUM(amount) as total_expenditure')
            ->from('expenditure')	
            ->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59']) 			          	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')
			->all();
			
			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_rec=$sum_query->select('SUM(amount) as total_recovery')
			->from('recovery')			
			->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_cash_rec=$sum_query->select('SUM(amount) as total_cash_recovery')
			->from('recovery')			
			->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode` ="CASH"')	
			->all();

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_bank_rec=$sum_query->select('SUM(amount) as total_bank_recovery')
			->from('recovery')			
			->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
			->andwhere($bwhere)
			->andwhere('`status` <> "CAN"')	
			->andwhere('`payment_mode`!= "CASH"')	
			->all();


			

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $cash_depo=$sum_query->select('SUM(amount) as cash_deposite')
			->from('deposit')			
			->where(['between', '`created_date`',$stdate.' 00:00:00',$endate.' 23:59:59'])       	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`= " " || `cheque_no`IS NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $bank_depo=$sum_query->select('SUM(amount) as bank_deposite')
			->from('deposit')			
			->where(['between', '`created_date`',$stdate.' 00:00:00',$endate.' 23:59:59'])          	
			->andwhere('created_by IN (select user_id from user_branch where '.$bwhere.')')
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`!= " " && `cheque_no`IS NOT NULL')
			->all();
			
			$sum_query = new \yii\db\Query(); 
			 $branch_cash_transfer=$sum_query->select('SUM(amount) as branch_cash_transfer')
			->from('branch_cash_transfer')			
			->where(['between', '`received_date`',$stdate.' 00:00:00',$endate.' 23:59:59']) 
			->andwhere('`status` = "REC" && source_branch = '.$btwhere.'')
			->all();
			$sum_query = new \yii\db\Query(); 
			 $branch_cash_receive=$sum_query->select('SUM(amount) as branch_cash_receive')
			->from('branch_cash_transfer')			
			->where(['between', '`received_date`',$stdate.' 00:00:00',$endate.' 23:59:59']) 
			->andwhere('`status` = "REC" && target_branch = '.$btwhere.'')
			->all();  
			
			 }			
		}else{
						
            $query = new \yii\db\Query();
			$query->select('*')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"');

            $query = new \yii\db\Query();
			$total_report=$query->select('*')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"')
			->all();
			

            $sum_query = new \yii\db\Query();
			$total_sale=$sum_query->select('SUM(sales_item_qty*sales_item_discount_price_with_tax) as total_sale')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"')			
            ->all();
		   //---------------------------------------		   
			 $sum_query = new \yii\db\Query(); // Query to get total Expenditure
			 $total_exp=$sum_query->select('SUM(amount) as total_expenditure')
			->from('expenditure')
            ->where('`status` <> "CAN"')			
			->all();  
			
			 $sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_rec=$sum_query->select('SUM(amount) as total_recovery')
			->from('recovery')				
			->where('`status` <> "CAN"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_cash_rec=$sum_query->select('SUM(amount) as total_cash_recovery')
			->from('recovery')				
			->where('`status` <> "CAN"')
			->andwhere('`payment_mode`="CASH"')		
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_bank_rec=$sum_query->select('SUM(amount) as total_bank_recovery')
			->from('recovery')				
			->where('`status` <> "CAN"')
			->andwhere('`payment_mode`!="CASH"')		
			->all(); 


			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $total_depo=$sum_query->select('SUM(amount) as total_deposite')
			->from('deposit')
			->andwhere('`status` = "app"')
			->all(); 



			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $cash_depo=$sum_query->select('SUM(amount) as cash_deposite')
			->from('deposit')			
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`= " " || `cheque_no`IS NULL')
			->all(); 

			$sum_query = new \yii\db\Query(); // Query to get total Recovery
			 $bank_depo=$sum_query->select('SUM(amount) as bank_deposite')
			->from('deposit')	
			->andwhere('`status` = "app"')
			->andwhere('`cheque_no`!= " " && `cheque_no`IS NOT NULL')
			->all();

			$sum_query = new \yii\db\Query(); 
			 $branch_cash_transfer=$sum_query->select('SUM(amount) as branch_cash_transfer')
			->from('branch_cash_transfer')			
			->andwhere('`status` = "REC"')
			->all(); 

			$sum_query = new \yii\db\Query(); 
			 $branch_cash_receive=$sum_query->select('SUM(amount) as branch_cash_receive')
			->from('branch_cash_transfer')			
			->andwhere('`status` = "REC"')
			->all();

		  }	
			
		  

		//------------------------------------------		
				
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		/*$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $query->count(),
		]);*/
		$reports = $query->orderby('`sales_item_updated_on` asc')
		//->offset($pagination->offset)
		//->limit($pagination->limit)
		->all();
		// Get Sales order invoice IDs
		
		$invoice_id=array();
		
		//echo "<pre>";
		//print_r($total_report);
		
		foreach($total_report as $data){
			
			$invoice_id[]=$data['sales_invoice_id'];
		}	
        !empty($invoice_id)?$invoice_ids=implode(",",$invoice_id):$invoice_ids='0';
		
		//echo $invoice_ids; exit();
		
		
		// Get Sales order IDs
		$sales_id=array();
		foreach($total_report as $data){
			
			$sales_id[]=$data['sales_order_id'];
		}
		
		//print_r($reports); exit();
		 !empty($sales_id)?$sales_order_ids=implode(",",$sales_id):$sales_order_ids='0';	
		//$sales_order_ids=implode(",",$sales_id);
		
		/* --------  Query for total cash sales ---------*/
			
		$where="`sales_payment_mode` ='CASH'"; 
		
		$cash_qry = new \yii\db\Query();		
		
		$total_cash_sale=$cash_qry->select("sum(`sales_payment_amt`) as total_cash_sale")
		->FROM('`sales_payment`')			
		->where('`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sales_payment_mode="CASH"')
		->andwhere('recovery_id= 0')       		
		->all(); 		
				
		/* --------  Query for total Bank sales ---------*/
		
		$bank_qry = new \yii\db\Query();		

         $total_bank_sale=$cash_qry->select("sum(`sales_payment_amt`) as total_bank_sale")
		->FROM('`sales_payment`')			
		->where('`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sales_payment_mode!="CASH"') 
		->andwhere('recovery_id= 0')       		
		->all(); 		
		
		/* --------  Query for total payment ---------*/

		$sales_amount=$cash_qry->select("*")
		->FROM('`sales_order_invoice`')			
		->where('`id` IN('.$invoice_ids.')')
		//->andwhere('sales_payment_mode="CASH"')       		
		->all(); 

		$due=0;
		$advance=0;
		foreach($sales_amount as $amount)
		{ 

			$payment_amount= Salespayment::find()->where(['sales_order_invoice_id'=>($amount['id']) ])->sum('sales_payment_amt');
			if($payment_amount)
			{
				if($amount['sales_order_invoice_amount']<$payment_amount)
				{
					$advance=$advance+($payment_amount - $amount['sales_order_invoice_amount']);
				}
				elseif($amount['sales_order_invoice_amount']>$payment_amount)
				{
					$due=$due+($amount['sales_order_invoice_amount']-$payment_amount);

				}
			}
			else
			{
				$due=$due+$amount['sales_order_invoice_amount'];
			}
			

			
			
			//$totalpayment=$cash_data['total_cash_sale'];
		}
		
			/*echo "<pre>";
					
			print_r($total_bank_rec);
			die();*/
		/* --------  Query for total Discount ---------*/
		
		$discount_qry = new \yii\db\Query();
		
		$total_discount=$discount_qry->select("sum(`sales_order_discount_amt`) as total_discount")
		->FROM('`sales_order`')
		->where('`id` IN('.$sales_order_ids.')')
		//->andwhere($where)		
		->all();

		//transport
		$transport = new \yii\db\Query();
		
		$total_transport=$transport->select("sum(`sales_order_transport_charge`) as total_transport")
		->FROM('`sales_order`')
		->where('`id` IN('.$sales_order_ids.')')
		//->andwhere($where)		
		->all();	
		
		/*---------- Query for retrieving Item list ---------*/
        $query4 = new \yii\db\Query();
		
		$item_list=$query4->select("id,item_code")
		->FROM('`item`')->where(['item_active_status' => 'y'])
		->orderby('item_desc asc')
		->all();	
		
		// cash closing denominations report only when report is generated for one day
		$cash_closing = $cash_closing_denominations = null;
		if ($stdate == $endate && $branchid) {
			$cash_closing = SalesClosingDenomination::find()->asArray()->select('sales_closing_denomination.id as sales_closing_denomination_id, branch_name, amount, closed_by, remark, accepted_by')->leftJoin('branch', 'branch.id=branch_id')->where(['branch_id' => $branchid, 'record_status' => '1', 'closing_date' => $stdate, 'status' => '1'])->one();
			if ($cash_closing) {
				$cash_closing_denominations = SalesClosingItemsDenomination::find()->asArray()->select('sales_closing_type_denomination.name as denomination, amount as qty')->leftJoin('sales_closing_type_denomination', 'sales_closing_type_denomination.id=sales_closing_type_denomination_id')->where(['sales_closing_denomination_id' => $cash_closing['sales_closing_denomination_id']])->all();
			}
		}
		    
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('salesorderpdf',[          
		    'report' => $reports,
			//'pagination' => $pagination,
			'total' => $total,
            'total_sale' => $total_sale,
            'total_cash_sale' => $total_cash_sale,
            'total_bank_sale' => $total_bank_sale,
			'total_discounts' => $total_discount,
			'total_expenditure' => $total_exp,
			'total_recovery' => $total_rec,
			'total_bank_recovery' => $total_bank_rec,	
			'total_cash_recovery' => $total_cash_rec,
		    'itemlist' => $item_list,			
			'branchlist' => $branch_list,
			'salesorder_ids' => $sales_order_ids,
			'due' => $due,
			'advance' => $advance,
			'cash_depo' => $cash_depo,
			'bank_depo' => $bank_depo,
			'total_transport' => $total_transport,
			'branch_cash_transfer' => $branch_cash_transfer,
			'branch_cash_receive' => $branch_cash_receive,		   
			'cash_closing' => $cash_closing,
			'cash_closing_denominations' => $cash_closing_denominations,
			'stdate' => $stdate
        ]));
		
        $mpdf->Output('PDFsalesorder.pdf','D');
        exit;		    
    }
	
  /*---- function for sales order summery ----------*/
  public function actionSordersummery()
  {
	  /*---------- Query for retrieving Branch names ---------- */     
        $query5 = new \yii\db\Query();
		
		$branch_list=$query5->select("id,branch_name")
		->FROM('`branch`')
		->orderby('branch_name asc')
		->all(); 
		
		if(isset($_GET['action']))
		{
             if($_GET['action']=="fix")
			 {
				$range=$_GET['range']; 
				$branchid=$_GET['branch'];		
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'";			
			
			    $today_date=date('Y-m-d');
			  
			    switch($range){
				case 1:$where="`sales_item_updated_on` BETWEEN '".$today_date." 00:00:00' AND '".$today_date." 23:59:59'";
				break;
				case 7:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`sales_item_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			      }
				  
				$query = new \yii\db\Query();
			    $query->select('sales_order_no,total_amount,sales_item_updated_on,branch_name,branch_id,customer_name')
                ->from('detail_due_amount')
				->where($where)
				->andwhere('`sales_order_status` <> "CAN"')
				->andwhere($bwhere)
				->groupBy('`sales_order_no`');
				
				// Query for other file format
				$other_query = new \yii\db\Query();
			    $other_reports=$other_query->select('sales_order_no,total_amount,sales_item_updated_on,branch_name,branch_id,customer_name')
                ->from('detail_due_amount')
				->where($where)
				->andwhere('`sales_order_status` <> "CAN"')
				->andwhere($bwhere)
				->groupBy('`sales_order_no`')
				->orderBy('`sales_item_updated_on`,`branch_name` asc')
				->all();
		     }	
          if($_GET['action']=="custom")
			 {
				$stdate=$_GET['startdate'];
				$endate=$_GET['enddate'];
				$branchid=$_GET['branch'];		
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'"; 
				
				$query = new \yii\db\Query();
			    $query->select('sales_order_no,total_amount,sales_item_updated_on,branch_name,branch_id,customer_name')
                ->from('detail_due_amount')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				->andwhere($bwhere)
				->groupBy('`sales_order_no`');
				
				// Query for other file format
				$other_query = new \yii\db\Query();
			    $other_reports=$other_query->select('sales_order_no,total_amount,sales_item_updated_on,branch_name,branch_id,customer_name')
                ->from('detail_due_amount')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				->andwhere($bwhere)
				->groupBy('`sales_order_no`')
				->orderBy('`sales_item_updated_on`,`branch_name` asc')
				->all();
				
			 }			
		}else{        

                $query = new \yii\db\Query();
			    $query->select('sales_order_no,total_amount,sales_item_updated_on,branch_name,branch_id,customer_name')
                ->from('detail_due_amount')
				->where('`sales_order_status` <> "CAN"');
				
                // Query for other file format
			    $other_query = new \yii\db\Query();
			    $other_reports=$other_query->select('sales_order_no,total_amount,sales_item_updated_on,branch_name,branch_id,customer_name')
                ->from('detail_due_amount')				
				->where('`sales_order_status` <> "CAN"')				
				->groupBy('`sales_order_no`')
				->orderBy('`sales_item_updated_on`,`branch_name` asc')
				->all();				
		  }	

        $command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderby('`sales_item_updated_on`,`branch_name` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();
		
		 // PDF file format
        if($_GET['type']=="pdf"){	
				  
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('sales_summery_pdf',[          
			'report' => $other_reports,		
        ]));		
        $mpdf->Output('sales_summery.pdf', 'D');
        exit;				
		}
        // Excel file format
        if($_GET['type']=="excel"){
			
			$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Sales Order No')
			 ->setCellValue('B1', 'Date')
			 ->setCellValue('C1', 'Debit')
			 ->setCellValue('D1', 'Credit')
			 ->setCellValue('E1', 'Branch Name');			
									                 
                 $row=2;
                             
           foreach ($other_reports as $data) {                	   
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['sales_order_no']);
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['sales_item_updated_on']); 
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,"");
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['total_amount']);
              $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['branch_name']);
             				  
			  $row++ ;
		    }                       
        header('Content-Type: application/vnd.ms-excel');
        $filename = "sales_summery_excel_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 
			
		}		  
		
		return $this->render('salesorder_summery', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total, 
            'total_amount' => $other_reports,			
			'branchlist' => $branch_list,
        ]);	
	    
  }  
	
	
	/* ------------------ Low Stock block ----------------- */
	
	public function actionLowstock()
    {
		$query = new \yii\db\Query();
		$query->select('st.quantity,w.warehouse_name,i.item_desc,u.uom_code,b.branch_name')
		->from('stock as st')
		->join('JOIN','warehouse as w','`w`.`id` = `st`.`warehouse_id`')
		->join('JOIN','item as i','`st`.`item_id` =  `i`.`id`')
		->join('JOIN','uom as u','`st`.`uom_id` = `u`.`id`')
		->join('JOIN','branch as b','`w`.`branch_id` = `b`.`id`')
		->where('`st`.`quantity` <10');
						
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 5,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderBy('st.quantity asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();		
						
		    return $this->render('lowstock', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
			
        ]);	
		
	}
	
	/*------------------------- Low Stock Excel Reporting -------------------------*/
 
    public function actionLowstockexcel()
    {		
		$query = new \yii\db\Query();
		$query->select('st.quantity,w.warehouse_name,i.item_desc,u.uom_code,b.branch_name')
		->from('stock as st')
		->join('JOIN','warehouse as w','`w`.`id` = `st`.`warehouse_id`')
		->join('JOIN','item as i','`st`.`item_id` =  `i`.`id`')
		->join('JOIN','uom as u','`st`.`uom_id` = `u`.`id`')
		->join('JOIN','branch as b','`w`.`branch_id` = `b`.`id`')
		->where('`st`.`quantity` <10');
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
		
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Item Desc')
             ->setCellValue('B1', 'Warehouse')
			 ->setCellValue('C1', 'Branch')
			 ->setCellValue('D1', 'Item Quantity')
			 ->setCellValue('E1', 'Item UOM');
			                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['item_desc']); 
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['warehouse_name']);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['branch_name']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['quantity']);
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['uom_code']);
				
                    $row++ ;
                }
                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "ExcelLowStock_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');    
			   	
	}
	/*------------------------ PDF Low Stock Report Generator -------------------*/
		
	public function actionLowstockpdf()
    {
		$query = new \yii\db\Query();
		$query->select('st.quantity,w.warehouse_name,i.item_desc,u.uom_code,b.branch_name')
		->from('stock as st')
		->join('JOIN','warehouse as w','`w`.`id` = `st`.`warehouse_id`')
		->join('JOIN','item as i','`st`.`item_id` =  `i`.`id`')
		->join('JOIN','uom as u','`st`.`uom_id` = `u`.`id`')
		->join('JOIN','branch as b','`w`.`branch_id` = `b`.`id`')
		->where('`st`.`quantity` <10');
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('lowstockpdf',[          
			'report' => $reports,		
        ]));
		
        $mpdf->Output('PDFlowstock.pdf', 'D');
        exit;		    
    }
	
	/* ------------------ Low Stock block ----------------- */
	
	public function actionReservedsales()
    {
		 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 		
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('r.`reserve_date`,r.`reserve_till_date`,ri.`quantity`,ri.`reserved_item_updated_on`, 
i.`item_desc`,u.`uom_desc`,b.`branch_name`,w.`warehouse_name`')
		->from('reserve as r')
		->join('JOIN','branch as b','r.`branch_id`=b.`id`')
		->join('JOIN','reserved_item as ri','r.`id`=ri.`reserved_id`')
		->join('JOIN','item as i','ri.`item_id`=i.`id`')
		->join('JOIN','uom as u','ri.`uom_id`=u.`id`')
		->join('JOIN','warehouse as w','r.`branch_id`=w.`branch_id`')
		->where(['between', '`ri`.`reserved_item_updated_on`', $stdate, $endate]);
		}else{
		$query->select('r.`reserve_date`,r.`reserve_till_date`,ri.`quantity`,ri.`reserved_item_updated_on`, 
i.`item_desc`,u.`uom_desc`,b.`branch_name`,w.`warehouse_name`')
		->from('reserve as r')
		->join('JOIN','branch as b','r.`branch_id`=b.`id`')
		->join('JOIN','reserved_item as ri','r.`id`=ri.`reserved_id`')
		->join('JOIN','item as i','ri.`item_id`=i.`id`')
		->join('JOIN','uom as u','ri.`uom_id`=u.`id`')
		->join('JOIN','warehouse as w','r.`branch_id`=w.`branch_id`');			
		}

		
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 5,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderBy('ri.`reserved_item_updated_on` desc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();		
						
		    return $this->render('reservedsales', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,			
        ]);			
	}
	/*------------------------- Reserved Sales Excel Reporting -------------------------*/
 
    public function actionReservedsalesexcel()
    {		
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 		
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('r.`reserve_date`,r.`reserve_till_date`,ri.`quantity`,ri.`reserved_item_updated_on`, 
i.`item_desc`,u.`uom_desc`,b.`branch_name`,w.`warehouse_name`')
		->from('reserve as r')
		->join('JOIN','branch as b','r.`branch_id`=b.`id`')
		->join('JOIN','reserved_item as ri','r.`id`=ri.`reserved_id`')
		->join('JOIN','item as i','ri.`item_id`=i.`id`')
		->join('JOIN','uom as u','ri.`uom_id`=u.`id`')
		->join('JOIN','warehouse as w','r.`branch_id`=w.`branch_id`')
		->where(['between', '`ri`.`reserved_item_updated_on`', $stdate, $endate]);
		}else{
		$query->select('r.`reserve_date`,r.`reserve_till_date`,ri.`quantity`,ri.`reserved_item_updated_on`, 
i.`item_desc`,u.`uom_desc`,b.`branch_name`,w.`warehouse_name`')
		->from('reserve as r')
		->join('JOIN','branch as b','r.`branch_id`=b.`id`')
		->join('JOIN','reserved_item as ri','r.`id`=ri.`reserved_id`')
		->join('JOIN','item as i','ri.`item_id`=i.`id`')
		->join('JOIN','uom as u','ri.`uom_id`=u.`id`')
		->join('JOIN','warehouse as w','r.`branch_id`=w.`branch_id`');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
		
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Reserved Date')
             ->setCellValue('B1', 'Reserved Till Date')
			 ->setCellValue('C1', 'Item Name')
			 ->setCellValue('D1', 'Item Quantity')
			 ->setCellValue('E1', 'Item UOM')
			 ->setCellValue('F1', 'Branch')
			 ->setCellValue('G1', 'Warehouse')
			 ->setCellValue('H1', 'Reserved Item updated on');
			                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['reserve_date']); 
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['reserve_till_date']);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['item_desc']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['quantity']);
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['uom_desc']);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['branch_name']);
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['warehouse_name']);
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$data['reserved_item_updated_on']);
				
                    $row++ ;
                }
                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "ExcelReservedsales_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');    
			   	
	}
	/*------------------------ PDF Low Stock Report Generator -------------------*/
		
	public function actionReservedsalespdf()
    {
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 		
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('r.`reserve_date`,r.`reserve_till_date`,ri.`quantity`,ri.`reserved_item_updated_on`, 
i.`item_desc`,u.`uom_desc`,b.`branch_name`,w.`warehouse_name`')
		->from('reserve as r')
		->join('JOIN','branch as b','r.`branch_id`=b.`id`')
		->join('JOIN','reserved_item as ri','r.`id`=ri.`reserved_id`')
		->join('JOIN','item as i','ri.`item_id`=i.`id`')
		->join('JOIN','uom as u','ri.`uom_id`=u.`id`')
		->join('JOIN','warehouse as w','r.`branch_id`=w.`branch_id`')
		->where(['between', '`ri`.`reserved_item_updated_on`', $stdate, $endate]);
		}else{
		$query->select('r.`reserve_date`,r.`reserve_till_date`,ri.`quantity`,ri.`reserved_item_updated_on`, 
i.`item_desc`,u.`uom_desc`,b.`branch_name`,w.`warehouse_name`')
		->from('reserve as r')
		->join('JOIN','branch as b','r.`branch_id`=b.`id`')
		->join('JOIN','reserved_item as ri','r.`id`=ri.`reserved_id`')
		->join('JOIN','item as i','ri.`item_id`=i.`id`')
		->join('JOIN','uom as u','ri.`uom_id`=u.`id`')
		->join('JOIN','warehouse as w','r.`branch_id`=w.`branch_id`');			
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('reservedsalespdf',[          
			'report' => $reports,		
        ]));
		
        $mpdf->Output('PDFreservedsales.pdf', 'D');
        exit;		    
    }
	
	/* ------------------ Item List block ----------------- */
	
	public function actionItemlist()
    {		
		$query = new \yii\db\Query();
		
		$query->select('distinct `si`.`item_id`, i.`item_desc`,i.`item_manufacturer`,i.`item_brand`,s.`supplier_name`,st.`supplier_type`,
si.`sales_item_cost_price`,si.`sales_item_price_with_tax`')
		->from('item as i')
		->join('JOIN','supplier as s','i.`supplier_id`=s.`id`')
		->join('JOIN','sales_item as si','i.`id`=si.`item_id`')
		->join('JOIN','supplier_type as st','s.`supplier_type_id`=st.`id`');
				
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 10,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderBy('s.`supplier_name` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();		
						
		    return $this->render('itemlist', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,			
        ]);			
	}
	/*------------------------- Item List Excel Reporting -------------------------*/
 
    public function actionItemlistexcel()
    {			
		$query = new \yii\db\Query();
		
		$query->select('distinct `si`.`item_id`, i.`item_desc`,i.`item_manufacturer`,i.`item_brand`,s.`supplier_name`,st.`supplier_type`,
si.`sales_item_cost_price`,si.`sales_item_price_with_tax`')
		->from('item as i')
		->join('JOIN','supplier as s','i.`supplier_id`=s.`id`')
		->join('JOIN','sales_item as si','i.`id`=si.`item_id`')
		->join('JOIN','supplier_type as st','s.`supplier_type_id`=st.`id`')
		->orderBy('s.`supplier_name` asc');
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
		
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Item Name')
             ->setCellValue('B1', 'Cost Price')
			 ->setCellValue('C1', 'Price with Tax')
			 ->setCellValue('D1', 'Supplier')
			 ->setCellValue('E1', 'Supplier Type')
			 ->setCellValue('F1', 'Manufacturer')
			 ->setCellValue('G1', 'Brand');
						                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['item_desc']); 
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['sales_item_cost_price']);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['sales_item_price_with_tax']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['supplier_name']);
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['supplier_type']);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['item_manufacturer']);
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['item_brand']);
			  				
                    $row++ ;
                }
                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "ExcelItemlist_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 			   	
	}
	/*------------------------ PDF Item List Report Generator -------------------*/
		
	public function actionItemlistpdf()
    {
		$query = new \yii\db\Query();
		$query->select('distinct `si`.`item_id`, i.`item_desc`,i.`item_manufacturer`,i.`item_brand`,s.`supplier_name`,st.`supplier_type`,
si.`sales_item_cost_price`,si.`sales_item_price_with_tax`')
		->from('item as i')
		->join('JOIN','supplier as s','i.`supplier_id`=s.`id`')
		->join('JOIN','sales_item as si','i.`id`=si.`item_id`')
		->join('JOIN','supplier_type as st','s.`supplier_type_id`=st.`id`')
		->orderBy('s.`supplier_name` asc');
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('itemlistpdf',[          
			'report' => $reports,		
        ]));
		
        $mpdf->Output('PDFitemlist.pdf', 'D');
        exit;		    
    }
	/* ------------------ Discount on Items block ----------------- */
	
	public function actionItemdiscount()
    {	
        if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 		
		$query = new \yii\db\Query();
		
		if(!empty($stdate))
		{
		$query->select('`si`.`item_id`, `i`.`item_desc`, `si`.`sales_item_cost_price`, `si`.`sales_item_discount_price`, `si`.`sales_item_discount_price_with_tax`, max(`si`.`sales_item_updated_on`) as till_date, `si`.`sales_item_qty`,SUM(`si`.`sales_item_discount_price`) AS total_discount,count(`si`.`item_id`) as total_item')
		->from('sales_item as si')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->groupBy('`i`.`item_desc`','asc')
		->where(['between', '`si`.`sales_item_updated_on`', $stdate, $endate]);
		}else{
		$query->select('`si`.`item_id`, `i`.`item_desc`, `si`.`sales_item_cost_price`, `si`.`sales_item_discount_price`, `si`.`sales_item_discount_price_with_tax`, max(`si`.`sales_item_updated_on`) as till_date, `si`.`sales_item_qty`,SUM(`si`.`sales_item_discount_price`) AS total_discount,count(`si`.`item_id`) as total_item')
		->from('sales_item as si')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->groupBy('`i`.`item_desc`','asc');				
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 10,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderBy('si.`sales_item_updated_on` desc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();		
						
		    return $this->render('itemdiscount', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,			
        ]);			
	}
 /*------------------------ Discount on Items PDF Report Generator -------------------*/
		
	public function actionItemdiscountpdf()
    {
		 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 		
		$query = new \yii\db\Query();
		
		if(!empty($stdate))
		{
		$query->select('`si`.`item_id`, `i`.`item_desc`, `si`.`sales_item_cost_price`, `si`.`sales_item_discount_price`, `si`.`sales_item_discount_price_with_tax`, max(`si`.`sales_item_updated_on`) as till_date, `si`.`sales_item_qty`,SUM(`si`.`sales_item_discount_price`) AS total_discount,count(`si`.`item_id`) as total_item')
		->from('sales_item as si')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->groupBy('`i`.`item_desc`','asc')
		->where(['between', '`si`.`sales_item_updated_on`', $stdate, $endate]);
		}else{
		$query->select('`si`.`item_id`, `i`.`item_desc`, `si`.`sales_item_cost_price`, `si`.`sales_item_discount_price`, `si`.`sales_item_discount_price_with_tax`, max(`si`.`sales_item_updated_on`) as till_date, `si`.`sales_item_qty`,SUM(`si`.`sales_item_discount_price`) AS total_discount,count(`si`.`item_id`) as total_item')
		->from('sales_item as si')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->groupBy('`i`.`item_desc`','asc');				
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('itemdiscountpdf',[          
			'report' => $reports,		
        ]));
		
        $mpdf->Output('PDFitemdiscount.pdf', 'D');
        exit;		    
    }
	/*------------------------- Item Discount List Excel Reporting -------------------------*/
 
    public function actionItemdiscountexcel()
    {			
		 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 		
		$query = new \yii\db\Query();
		
		if(!empty($stdate))
		{
		$query->select('`si`.`item_id`, `i`.`item_desc`, `si`.`sales_item_cost_price`, `si`.`sales_item_discount_price`, `si`.`sales_item_discount_price_with_tax`, max(`si`.`sales_item_updated_on`) as till_date, `si`.`sales_item_qty`,SUM(`si`.`sales_item_discount_price`) AS total_discount,count(`si`.`item_id`) as total_item')
		->from('sales_item as si')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->groupBy('`i`.`item_desc`','asc')
		->where(['between', '`si`.`sales_item_updated_on`', $stdate, $endate]);
		}else{
		$query->select('`si`.`item_id`, `i`.`item_desc`, `si`.`sales_item_cost_price`, `si`.`sales_item_discount_price`, `si`.`sales_item_discount_price_with_tax`, max(`si`.`sales_item_updated_on`) as till_date, `si`.`sales_item_qty`,SUM(`si`.`sales_item_discount_price`) AS total_discount,count(`si`.`item_id`) as total_item')
		->from('sales_item as si')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->groupBy('`i`.`item_desc`','asc');				
		}
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
		
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Item Name')
             ->setCellValue('B1', 'Total Item')
			 ->setCellValue('C1', 'Total Discount')
			 ->setCellValue('D1', 'Till Date');		 
									                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
						$date=date('dS M, Y h:i:s a',strtotime($data['till_date']));
						
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['item_desc']); 
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['total_item']);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['total_discount']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$date);
			  
			    $row++ ;
                }
                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "ExcelItemdiscount_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 			   	
	}
	
  /*------------------ Total Purchase, total Sales and Current balance Report -------------------*/
		
	public function actionStockbalance()
    {
		// Total Purchase	
		$query = new \yii\db\Query();
		$query->select('SUM(`purchase_order_item_qty`) as ptotal')
		->from('purchase_order_item as poi')
		->join('JOIN','purchase_order as po','poi.`purchase_order_id`=po.`id`')		
		->where('po.`purchase_order_updated_on` < now()');
						
		$command = $query->createCommand();
		$sql = $command->sql;
		$totalpurchase = $command->queryAll(); 
		
		// Total Sales
		
		$query2 = new \yii\db\Query();
		$query2->select('SUM(`sales_item_qty`) AS stotal')
		->from('sales_item as')
		->where('`sales_item_updated_on` < now()');
						
		$command2 = $query2->createCommand();
		$sql2 = $command2->sql;
		$totalsales = $command2->queryAll(); 
		
		return $this->render('stockbalance', [
           	'totalpurchase' => $totalpurchase,
			'totalsales' => $totalsales,
			//'balance' => $balance,			
        ]);			    
    }
		
 /*------------------ Daily Stock Receipt and Delivery Balance Report -------------------*/
		
	public function actionStockreport()
    {
	   $openbal_query=0;
		 
	   if(isset($_GET['action']))
		{
		  if($_GET['action']=="fix")
		   {
			  $range=$_GET['range'];
              $itemid=$_GET['itemid'];
              $branchcode=$_GET['branchcode'];
              $warecode=$_GET['warecode'];			  
			   
			  $view = new \yii\db\Query(); 
			  
			  $query=$view->select("*")
			  ->FROM('`stock_report`')			  
			  ->where('`date` > NOW() - INTERVAL '.$range.' DAY')		
			  ->andwhere('`id` ='.$itemid)
			  ->andwhere('`status` !="FOP"')
			  ->andwhere('`branch_code` ="'.$branchcode.'"')
			  ->andwhere('`warehouse_id` ="'.$warecode.'"')
			  ->orderby('`date` asc');
			  			 
			   // Query for getting start date of date range
				$post = Yii::$app->db->createCommand('SELECT `date` FROM `stock_report` where `date` > NOW() - INTERVAL '.$range.' DAY and `id` ='.$itemid.' and `branch_code` ="'.$branchcode.'" and `warehouse_id` ="'.$warecode.'" order by date asc Limit 0,1')
				->queryOne();	
				$fdate=$post['date'];
				
				// Query for getting balance before selected date range
				$opening = new \yii\db\Query();
				$first_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				->where(['<', '`date`', $fdate.' 00:00:00'])
				//->where('`date` < NOW() - INTERVAL '.$range.' DAY')
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
				->andwhere('`warehouse_id` ="'.$warecode.'"')
				->orderby('`date` asc')
				->all();				
				
                //if(count($first_opening_balance)==0)
				//{				
					$opening = new \yii\db\Query();
					$financial_opening_balance=$opening->select("*")
					->FROM('`stock_report`')			  
					//->where(['<', '`date`', $stdate.' 00:00:00'])
					->where('`status` ="FOP"')
					->andwhere('`id` ='.$itemid)
					->andwhere('`branch_code` ="'.$branchcode.'"')
					->andwhere('`warehouse_id` ="'.$warecode.'"')					
					->all(); 
				//}
			
                // query for opening balance
				$pagination = new Pagination(['defaultPageSize' => 50,'totalCount' => $query->count(),]);
								 		 
			  if($_GET['page']==1)
				{
					$lvalue=0;
				}		        
				elseif($_GET['page']>1){
					 $limit=$pagination->offset;
				     $lvalue=$limit;
				}else{
					
					$lvalue=0;
				}			
				
				$opening = new \yii\db\Query();
				$openbal_query=$opening->select("*")
				->FROM('`stock_report`')	
                ->where('`date` > NOW() - INTERVAL '.$range.' DAY')				
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
			    ->andwhere('`warehouse_id` ="'.$warecode.'"')	
                ->limit($lvalue)			
				->orderBy('`date`','asc')
				->all();
				
		  }
		if($_GET['action']=="custom")
		   { 
	          if(isset($_GET['startdate']) && isset($_GET['enddate']) && isset($_GET['itemid']))
				{
					$stdate=$_GET['startdate']; 
					$endate=$_GET['enddate'];
					$itemid=$_GET['itemid'];
					$branchcode=$_GET['branchcode'];
					$warecode=$_GET['warecode'];
				} 		
	
		if(!empty($stdate))
				{
					
				$view = new \yii\db\Query();
				
				$query=$view->select("*")
				->FROM('`stock_report`')			  
				->where(['between', '`date`', $stdate.' 00:00:00', $endate.' 23:59:59'])
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
			    ->andwhere('`warehouse_id` ="'.$warecode.'"')
				->orderby('`date` asc');
				//->orderby('number asc');
			  			 
			    // query for opening balance
				
				$opening = new \yii\db\Query();
				$first_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				->where(['<', '`date`', $stdate.' 00:00:00'])
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
			    ->andwhere('`warehouse_id` ="'.$warecode.'"')
				->orderby('`date` asc')
				->all(); 			 
              				
				//if(count($first_opening_balance)==0)
				//{
				
				$opening = new \yii\db\Query();
				$financial_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				//->where(['<', '`date`', $stdate.' 00:00:00'])
				->where('`status` ="FOP"')
				->andwhere('`id` ='.$itemid)
				->andwhere('`branch_code` ="'.$branchcode.'"')
			    ->andwhere('`warehouse_id` ="'.$warecode.'"')
				->orderby('`date` asc')
				->all(); 
				//}				

                // query for opening balance
				$pagination = new Pagination(['defaultPageSize' => 50,'totalCount' => $query->count(),]);
				
				 //print_r($pagination);			 
			  if($_GET['page']==1)
				{
					$lvalue=0;
				}		        
				elseif($_GET['page']>1){
					 $limit=$pagination->offset;
				     $lvalue=$limit;
				}else{
					
					$lvalue=0;
				}							
				$opening = new \yii\db\Query();
				$openbal_query=$opening->select("*")
				->FROM('`stock_report`')			  
				->where(['between', '`date`', $stdate.' 00:00:00', $endate.' 23:59:59'])
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
			    ->andwhere('`warehouse_id` ="'.$warecode.'"')	
                ->limit($lvalue)			
				->orderBy('`date`','asc')
				->all();				
				}
	        }
			
		 }else{			   
	        
			 // Query for getting Item ID
		$post = Yii::$app->db->createCommand('SELECT `id` FROM item order by id asc Limit 0,1')
           ->queryOne();	
		$item_id=$post['id'];
		// Query for getting Branch ID
		$branch_q = Yii::$app->db->createCommand('SELECT `branch_code` FROM branch order by branch_name asc Limit 0,1')
           ->queryOne();	
		$branch_code=$branch_q['branch_code'];
		// Query for getting Warehouse ID
		$warehouse_q = Yii::$app->db->createCommand('SELECT `warehouse_code` FROM warehouse order by warehouse_name asc Limit 0,1')
           ->queryOne();	
		$ware_code=$warehouse_q['warehouse_code'];
		
		$query = new \yii\db\Query();
		
		$query=$query->select("*")
			  ->FROM('`stock_report`')			  
			  //->where('`date` <= NOW()')	
              ->where('`date` > NOW() - INTERVAL 1 DAY')				  
			  ->andwhere('`id` ='.$item_id)
			  ->andwhere('`status` !="FOP"')
			  ->andwhere('`branch_code` ="'.$branch_code.'"')
			  ->andwhere('`warehouse_id` ="'.$ware_code.'"')
			  ->andwhere('`status` !="FOP"')
			  ->orderby('`date` asc');	
			  //->orderby('number*1 asc');
			  
			  // query for opening balance
				
				$opening = new \yii\db\Query();
				$openbal_query=$opening->select("*")
				->FROM('`stock_report`')			  
				->where(['<', '`date`', ' NOW()'])
				->andwhere('`id` ='.$item_id)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branch_code.'"')
			    ->andwhere('`warehouse_id` ="'.$ware_code.'"')
				->andwhere('`status` <> "CAN"')
				->all();	
							
				
	}		 
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll();  
		
		$total = count($rows);  
		
		$pagination = new Pagination(['defaultPageSize' => 50,'totalCount' => $query->count(),]);				
						
		$reports = $query//->groupBy('`number`')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();		
		
		// Query for getting Item list
		$query_item = new \yii\db\Query();		
		$item_list=$query_item->select("id,item_code")
		->FROM('`item`')->where(['item_active_status' => 'y'])
		->orderby('id asc')
		->all();
		// Query for getting Branch code
		$query_branch = new \yii\db\Query();		
		$branch_list=$query_branch->select("id,branch_code,branch_name")
		->FROM('`branch`')
		->orderby('branch_name asc')
		->all();
		// Query for getting Warehouse code
		$query_ware = new \yii\db\Query();		
		$ware_list=$query_ware->select("id,warehouse_code,warehouse_name")
		->FROM('`warehouse`')
		->orderby('warehouse_name asc')
		->all();						
						 
		    return $this->render('stockreport', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
            'itemlist' => $item_list,
			'branchlist' => $branch_list,
			'warelist' => $ware_list,
            'opening_balance' =>$openbal_query,
            'first_opening_balance' => $first_opening_balance,
            'financial_opening' => $financial_opening_balance,			
        ]);			
	}
	
   /*------------------ Daily Stock Receipt and Delivery Balance Report -------------------*/
		
	public function actionStockreportexcel()
    {		
		//$openbal_query=0;
		 
	   if(isset($_GET['action']))
		{
		  if($_GET['action']=="fix")
		   {			
			  $range=$_GET['range'];
              $itemid=$_GET['itemid'];
              $branchcode=$_GET['branchcode'];
              $warecode=$_GET['warecode'];			  
			   
			  $view = new \yii\db\Query(); 
			  
			  $query=$view->select("*")
			  ->FROM('`stock_report`')			  
			  ->where('`date` > NOW() - INTERVAL '.$range.' DAY')		
			  ->andwhere('`id` ='.$itemid)
			  ->andwhere('`status` !="FOP"')
			  ->andwhere('`branch_code` ="'.$branchcode.'"')
			  ->andwhere('`warehouse_id` ="'.$warecode.'"')
			  //->andwhere('`status` <> "CAN"')
			  ->orderby('`date` asc');		
			  
			    // Query for getting start date of date range
				$post = Yii::$app->db->createCommand('SELECT `date` FROM `stock_report` where `date` > NOW() - INTERVAL '.$range.' DAY and `id` ='.$itemid.' and `branch_code` ="'.$branchcode.'" and `warehouse_id` ="'.$warecode.'" order by date asc Limit 0,1')
				->queryOne();	
				$fdate=$post['date'];
				
				// Query for getting balance before selected date range
				$opening = new \yii\db\Query();
				$first_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				->where(['<', '`date`', $fdate.' 00:00:00'])
				//->where('`date` < NOW() - INTERVAL '.$range.' DAY')
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
				->andwhere('`warehouse_id` ="'.$warecode.'"')
				//->orderBy('`date`','asc')
				->all();
				// Query for financial opening
				$opening = new \yii\db\Query();
				$financial_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				//->where(['<', '`date`', $stdate.' 00:00:00'])
				->where('`status` ="FOP"')
				->andwhere('`id` ='.$itemid)
				->andwhere('`branch_code` ="'.$branchcode.'"')
				->andwhere('`warehouse_id` ="'.$warecode.'"')
				->all(); 			
		   }
		if($_GET['action']=="custom")
		   { 
	          if(isset($_GET['startdate']) && isset($_GET['enddate']) && isset($_GET['itemid']))
				{
					$stdate=$_GET['startdate']; 
					$endate=$_GET['enddate'];
					$itemid=$_GET['itemid'];
					$branchcode=$_GET['branchcode'];
                    $warecode=$_GET['warecode'];
				} 		
	
		if(!empty($stdate))
				{
				
                 $view = new \yii\db\Query();				
				 $query=$view->select("*")
				->FROM('`stock_report`')			  
				//->where(['between', '`date`', $stdate, $endate])
				->where(['between', '`date`', $stdate.' 00:00:00', $endate.' 23:59:59'])
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
			    ->andwhere('`warehouse_id` ="'.$warecode.'"')
				->orderby('`date` asc');				
       
	            // query for opening balance
				
				$opening = new \yii\db\Query();
				$first_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				->where(['<', '`date`', $stdate.' 00:00:00'])
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
			    ->andwhere('`warehouse_id` ="'.$warecode.'"')
				->orderBy('`date`','asc')
				->all(); 
				
                // Query for financial opening
				$opening = new \yii\db\Query();
				$financial_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				//->where(['<', '`date`', $stdate.' 00:00:00'])
				->where('`status` ="FOP"')
				->andwhere('`id` ='.$itemid)
				->andwhere('`branch_code` ="'.$branchcode.'"')
				->andwhere('`warehouse_id` ="'.$warecode.'"')
				->all(); 
					
                // query for opening balance
				$pagination = new Pagination(['defaultPageSize' => 50,'totalCount' => $query->count(),]);
				
				 //print_r($pagination);			 
			  if($_GET['page']==1)
				{
					$lvalue=0;
				}		        
				elseif($_GET['page']>1){
					 $limit=$pagination->offset;
				     $lvalue=$limit;
				}else{
					
					$lvalue=0;
				}
				
				}
			}			
		 }else{		

         // Query for getting Item ID
		$post = Yii::$app->db->createCommand('SELECT `id` FROM item order by id asc Limit 0,1')
           ->queryOne();	
		$item_id=$post['id'];
		// Query for getting Branch ID
		$branch_q = Yii::$app->db->createCommand('SELECT `branch_code` FROM branch order by branch_name asc Limit 0,1')
           ->queryOne();	
		$branch_code=$branch_q['branch_code'];
		// Query for getting Warehouse ID
		$warehouse_q = Yii::$app->db->createCommand('SELECT `warehouse_code` FROM warehouse order by warehouse_name asc Limit 0,1')
           ->queryOne();	
		$ware_code=$warehouse_q['warehouse_code'];
		
		$query = new \yii\db\Query();
		
		$query=$query->select("*")
			  ->FROM('`stockreport`')			  
			  //->where('`date` = NOW()')	
              ->where('`date` > NOW() - INTERVAL 1 DAY')				  
			  ->andwhere('`id` ='.$item_id)
			  ->andwhere('`branch_code` ="'.$branch_code.'"')
			  ->andwhere('`warehouse_code` ="'.$ware_code.'"')
			  //->andwhere('`status` <> "CAN"')
			  ->orderby('`date` asc');	
			  
			  // query for opening balance
				
				$opening = new \yii\db\Query();
				$openbal_query=$opening->select("*")
				->FROM('`stockreport`')			  
				->where(['<', '`date`', ' NOW()'])
				->andwhere('`id` ='.$item_id)
				->andwhere('`branch_code` ="'.$branch_code.'"')
			    ->andwhere('`warehouse_code` ="'.$ware_code.'"')
				//->andwhere('`status` <> "CAN"')
				->all(); 
				if(count($openbal_query)==0)
				{				
					$opening = new \yii\db\Query();
					$openbal_query=$opening->select("*")
					->FROM('`stockreport`')			  
					//->where(['<', '`date`', $stdate.' 00:00:00'])
					->where('`status` ="FOP"')
					->andwhere('`id` ='.$item_id)
					->andwhere('`branch_code` ="'.$branch_code.'"')
					->andwhere('`warehouse_code` ="'.$ware_code.'"')
					->all(); 
				}		
	}		
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll();  
		
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Receipt/Sales Order No')
             ->setCellValue('B1', 'Date')
			 ->setCellValue('C1', 'Item Name')
			 ->setCellValue('D1', 'Debit')
			 ->setCellValue('E1', 'Credit')
			 ->setCellValue('F1', 'Balance');
			 									                 
                 $row=3;
		/* For Opening balance start */
		$Obalance=0;
	   foreach($reports as $data)
	    {  	
			if($data['action']=="+")
			{
			  $Obalance=$Obalance+$data['quantity'];	   		
			}
			if($data['action']=="-")
			{
			  $Obalance=$Obalance-$data['quantity'];
			  if($data['status']=="CAN"){ $Obalance=$Obalance+$data['quantity']; }		  
			} break;
	    }
		$O_opbalance=0;
	  foreach($first_opening_balance as $data)
	   { 
	    
		if($data['action']=="+")
		{
		  $O_opbalance=$O_opbalance+$data['quantity'];	
          if($data['status']=="CAN"){ $O_opbalance=$O_opbalance-$data['quantity']; }		  
		}
		if($data['action']=="-")
		{
		  $O_opbalance=$O_opbalance-$data['quantity'];	
          if($data['status']=="CAN"){ $O_opbalance=$O_opbalance+$data['quantity']; }		  
		}	
	  }
	  
	// For Financial opening   
	  $financial_opening=0;
	  foreach($financial_opening_balance as $data)
	   { 
	    
		if($data['action']=="+")
		{
		  $financial_opening=$financial_opening+$data['quantity'];	
          if($data['status']=="CAN"){ $financial_opening=$financial_opening-$data['quantity']; }		  
		}
		if($data['action']=="-")
		{
		  $financial_opening=$financial_opening-$data['quantity'];	
          if($data['status']=="CAN"){ $financial_opening=$financial_opening+$data['quantity']; }		  
		}	
	  }	  
	  
	  $O_opbalance=$O_opbalance+$financial_opening;
	  
    /* For Opening balance end */	 			 
				 
			$opbalance=0;
			 foreach($openbal_query as $data) // Getting Opening balance here
			  { 				
				if($data['action']=="+")
				{
				  $opbalance=$opbalance+$data['quantity'];			
				}
				if($data['action']=="-")
				{
				  $opbalance=$opbalance-$data['quantity'];			
				}	
			  }	  		 
				 
           $balance=0;    

            $objPHPExcel->getActiveSheet()->setCellValue('A'."2","Opening balance"); 
              $objPHPExcel->getActiveSheet()->setCellValue('B'."2","");
			  $objPHPExcel->getActiveSheet()->setCellValue('C'."2","");
			  if($data['action']=="-" || $data['status']=="CAN"){ $objPHPExcel->getActiveSheet()->setCellValue('D'."2",""); }
			  if($data['action']=="+" || $data['status']=="CAN"){ $objPHPExcel->getActiveSheet()->setCellValue('E'."2",""); }
			 if($O_opbalance==0){
		    $objPHPExcel->getActiveSheet()->setCellValue('F'."2",$Obalance); }else{
			$objPHPExcel->getActiveSheet()->setCellValue('F'."2",$O_opbalance);   
		   }
           
           foreach ($reports as $data) { // getting balance here
		 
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
			
			 $date=date('d M,Y h:i',strtotime($data['date']));
			 
			  $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['number']); 
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$date);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['item_desc']);
			  
			  //condition 1st
			  
			  if($data['action']=="-"){ 
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['quantity']); 
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,"");
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$bal=($balance+$O_opbalance));
			  }
			  // condition 2nd
			  if($data['action']=="+"){ 
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,"");			  			  
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['quantity']);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$bal=($balance+$O_opbalance));
			  }					  
			  // condition 3rd
			  
 			  if($data['action']=="-" && $data['status']!="CAN"){

			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['quantity']);
              $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,""); 			  
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$bal=($balance+$O_opbalance));
			  }
			  
			  //condition 4th
			  
			  if($data['action']=="+" && $data['status']!="CAN"){ 
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,"");
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['quantity']); 
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$bal=($balance+$O_opbalance));
			  
			  }	

              // condition 5th
			  
			   if($data['status']=="CAN"){

                 if($data['action']=="-"){		
				 
				  $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['number']); 
                  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$date);
			      $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['item_desc']);
				 
				  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['quantity']);
			      $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,""); 
			      $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$bal=($balance+$O_opbalance-$data['quantity']));				 
				 }
				  if($data['action']=="-"){
                  $row+=1;
                  $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['number']); 
                  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$date);
			      $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['item_desc']);				  
				 
				  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,"");
			      $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['quantity']); 
			      $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$bal+$data['quantity']);
				  }
				  
				  if($data['action']=="+"){	
                  
                  $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['number']); 
                  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$date);
			      $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['item_desc']);
				  
				  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,"");
			      $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['quantity']); 
			      $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$bal=($balance+$O_opbalance+$data['quantity']));		  
				 }
				 if($data['action']=="+"){	
				 
				  $row+=1;
                  $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['number']); 
                  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$date);
			      $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['item_desc']);
				  
				  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['quantity']);
			      $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,""); 
			      $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$bal-$data['quantity']);
				 }				 
			  }				  
			  $row++;
           }		  
                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "StockExcelReport_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 	
		
	}
	
	public function actionStockreportpdf()
	{
	   $openbal_query=0;
		 
	   if(isset($_GET['action']))
		{
		  if($_GET['action']=="fix")
		   {			
			  $range=$_GET['range'];
              $itemid=$_GET['itemid'];
              $branchcode=$_GET['branchcode'];
              $warecode=$_GET['warecode'];			  
			   
			  $view = new \yii\db\Query(); 
			  
			  $query=$view->select("*")
			  ->FROM('`stock_report`')			  
			  ->where('`date` > NOW() - INTERVAL '.$range.' DAY')		
			  ->andwhere('`id` ='.$itemid)
			  ->andwhere('`status` !="FOP"')
			  ->andwhere('`branch_code` ="'.$branchcode.'"')
			  ->andwhere('`warehouse_id` ="'.$warecode.'"')
			  //->andwhere('`status` <> "CAN"')
			  ->orderby('`date` asc');		
			  
			    // Query for getting start date of date range
				$post = Yii::$app->db->createCommand('SELECT `date` FROM `stock_report` where `date` > NOW() - INTERVAL '.$range.' DAY and `id` ='.$itemid.' and `branch_code` ="'.$branchcode.'" and `warehouse_id` ="'.$warecode.'" order by date asc Limit 0,1')
				->queryOne();	
				$fdate=$post['date'];
				
				// Query for getting balance before selected date range
				$opening = new \yii\db\Query();
				$first_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				->where(['<', '`date`', $fdate.' 00:00:00'])
				//->where('`date` < NOW() - INTERVAL '.$range.' DAY')
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
				->andwhere('`warehouse_id` ="'.$warecode.'"')
				//->orderBy('`date`','asc')
				->all();
				
				// Query for financial opening
				$opening = new \yii\db\Query();
				$financial_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				//->where(['<', '`date`', $stdate.' 00:00:00'])
				->where('`status` ="FOP"')
				->andwhere('`id` ='.$itemid)
				->andwhere('`branch_code` ="'.$branchcode.'"')
				->andwhere('`warehouse_id` ="'.$warecode.'"')
				->all(); 			
		   }
		if($_GET['action']=="custom")
		   { 
	          if(isset($_GET['startdate']) && isset($_GET['enddate']) && isset($_GET['itemid']))
				{
					$stdate=$_GET['startdate']; 
					$endate=$_GET['enddate'];
					$itemid=$_GET['itemid'];
					$branchcode=$_GET['branchcode'];
                    $warecode=$_GET['warecode'];
				} 		
	
		if(!empty($stdate))
				{
				
                 $view = new \yii\db\Query();				
				 $query=$view->select("*")
				->FROM('`stock_report`')			  
				//->where(['between', '`date`', $stdate, $endate])
				->where(['between', '`date`', $stdate.' 00:00:00', $endate.' 23:59:59'])
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
			    ->andwhere('`warehouse_id` ="'.$warecode.'"')
				->orderby('`date` asc');				
       
	            // query for opening balance
				
				$opening = new \yii\db\Query();
				$first_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				->where(['<', '`date`', $stdate.' 00:00:00'])
				->andwhere('`id` ='.$itemid)
				->andwhere('`status` !="FOP"')
				->andwhere('`branch_code` ="'.$branchcode.'"')
			    ->andwhere('`warehouse_id` ="'.$warecode.'"')
				->orderBy('`date`','asc')
				->all(); 
				
                // Query for financial opening
				$opening = new \yii\db\Query();
				$financial_opening_balance=$opening->select("*")
				->FROM('`stock_report`')			  
				//->where(['<', '`date`', $stdate.' 00:00:00'])
				->where('`status` ="FOP"')
				->andwhere('`id` ='.$itemid)
				->andwhere('`branch_code` ="'.$branchcode.'"')
				->andwhere('`warehouse_id` ="'.$warecode.'"')
				->all(); 
					
                // query for opening balance
				$pagination = new Pagination(['defaultPageSize' => 50,'totalCount' => $query->count(),]);
				
				 //print_r($pagination);			 
			  if($_GET['page']==1)
				{
					$lvalue=0;
				}		        
				elseif($_GET['page']>1){
					 $limit=$pagination->offset;
				     $lvalue=$limit;
				}else{
					
					$lvalue=0;
				}
				
				}
			}
			
		 }else{		

           // Query for getting Item ID
		$post = Yii::$app->db->createCommand('SELECT `id` FROM item order by id asc Limit 0,1')
           ->queryOne();	
		$item_id=$post['id'];
		// Query for getting Branch ID
		$branch_q = Yii::$app->db->createCommand('SELECT `branch_code` FROM branch order by branch_name asc Limit 0,1')
           ->queryOne();	
		$branch_code=$branch_q['branch_code'];
		// Query for getting Warehouse ID
		$warehouse_q = Yii::$app->db->createCommand('SELECT `warehouse_code` FROM warehouse order by warehouse_name asc Limit 0,1')
           ->queryOne();	
		$ware_code=$warehouse_q['warehouse_code'];
		
		$query = new \yii\db\Query();
		
		$query=$query->select("*")
			  ->FROM('`stockreport`')			  
			  //->where('`date` = NOW()')	
              ->where('`date` > NOW() - INTERVAL 1 DAY')				  
			  ->andwhere('`id` ='.$item_id)
			  ->andwhere('`branch_code` ="'.$branch_code.'"')
			  ->andwhere('`warehouse_code` ="'.$ware_code.'"')
			  //->andwhere('`status` <> "CAN"')
			  ->orderby('`date` asc');	
			  
			  // query for opening balance				
				$opening = new \yii\db\Query();
				$openbal_query=$opening->select("*")
				->FROM('`stockreport`')			  
				->where(['<', '`date`', ' NOW()'])
				->andwhere('`id` ='.$item_id)
				->andwhere('`branch_code` ="'.$branch_code.'"')
			    ->andwhere('`warehouse_code` ="'.$ware_code.'"')
				->andwhere('`status` <> "CAN"')
				->all(); 
                if(count($openbal_query)==0)
				{				
					$opening = new \yii\db\Query();
					$openbal_query=$opening->select("*")
					->FROM('`stockreport`')			  
					//->where(['<', '`date`', $stdate.' 00:00:00'])
					->where('`status` ="FOP"')
					->andwhere('`id` ='.$item_id)
					->andwhere('`branch_code` ="'.$branch_code.'"')
					->andwhere('`warehouse_code` ="'.$ware_code.'"')
					->all(); 
				}						
			
	}		 
		
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll();  
										
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('stockreportpdf',[          
			'report' => $reports,
            'opening_balance' =>$openbal_query,
            'first_opening_balance' => $first_opening_balance,
			'financial_opening' => $financial_opening_balance,			
        ]));		
		
        $mpdf->Output('Stockreportpdf.pdf', 'I');
        exit;	
	}
 /*------------------ Sales Tax Report -----------------------  */
	public function actionSaletax()
    {
		if(isset($_GET['action']))
		{
			$range=$_GET['range'];	
			
		$query = new \yii\db\Query();
		
        $query->select("`sit`.`tax_amount`,`i`.`item_desc`,`t`.`tax_desc`,`so`.`sales_order_no`,
	`so`.`sales_order_updated_on`,`b`.`branch_name`")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
		->andwhere('`so`.`sales_order_status`!="CAN"');
		
		/* Query for total tax Amount */
		$query1 = new \yii\db\Query();
		
        $total_tax_amt=$query1->select("SUM(`sit`.`tax_amount`) as total_tax")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
		->andwhere('`so`.`sales_order_status`!="CAN"')
		->all();
		
        }else{
			$query = new \yii\db\Query();
			
		 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		   {
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		   } 		
		 if(!empty($stdate))
			{
		  $query->select("`sit`.`tax_amount`,`i`.`item_desc`,`t`.`tax_desc`,`so`.`sales_order_no`,
	`so`.`sales_order_updated_on`,`b`.`branch_name`")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where(['between', '`so`.`sales_order_updated_on`', $stdate, $endate])
		->andwhere('`so`.`sales_order_status`!="CAN"');
		
		/* Query for total sum of Tax */
		$query1 = new \yii\db\Query();
		$total_tax_amt=$query1->select("SUM(`sit`.`tax_amount`) AS total_tax") 		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where(['between', '`so`.`sales_order_updated_on`', $stdate, $endate])
		->andwhere('`so`.`sales_order_status`!="CAN"')
        ->all();
		
			}else{
		$query->select("`sit`.`tax_amount`,`i`.`item_desc`,`t`.`tax_desc`,`so`.`sales_order_no`,
	`so`.`sales_order_updated_on`,`b`.`branch_name`")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where('`so`.`sales_order_status`!="CAN"');
  
        /* Query for total sum of Tax */
		$query1 = new \yii\db\Query();		
		$total_tax_amt=$query1->select("SUM(`sit`.`tax_amount`) AS total_tax")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where('`so`.`sales_order_status`!="CAN"')
		->all();
		
			}
		
		}     		
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
		
		$pagination = new Pagination([
		'defaultPageSize' => 20,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderBy('`so`.`sales_order_updated_on` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();		
						
		    return $this->render('salestax', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
            'total_tax'=>$total_tax_amt,			
        ]);	
		
	}
	/*------------------ Sales Tax Excel Report -----------------------  */
	public function actionSaletaxexcel()
    {
		if(isset($_GET['action']))
		{
			$range=$_GET['range'];	
			
		$query = new \yii\db\Query();
		
        $query->select("`sit`.`tax_amount`,`i`.`item_desc`,`t`.`tax_desc`,`so`.`sales_order_no`,
	`so`.`sales_order_updated_on`,`b`.`branch_name`")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
		->andwhere('`so`.`sales_order_status`!="CAN"');
		
        }else{
			$query = new \yii\db\Query();
			
		 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		   {
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		   } 		
		 if(!empty($stdate))
			{
		  $query->select("`sit`.`tax_amount`,`i`.`item_desc`,`t`.`tax_desc`,`so`.`sales_order_no`,
	`so`.`sales_order_updated_on`,`b`.`branch_name`")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where(['between', '`so`.`sales_order_updated_on`', $stdate, $endate])
		->andwhere('`so`.`sales_order_status`!="CAN"');				
			}else{
				
			$query->select("`sit`.`tax_amount`,`i`.`item_desc`,`t`.`tax_desc`,`so`.`sales_order_no`,
	`so`.`sales_order_updated_on`,`b`.`branch_name`")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
        ->andwhere('`so`.`sales_order_status`!="CAN"');		
			}		
		}     		
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
		
		$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Sales Order No')
			 ->setCellValue('B1', 'Item Name')
             ->setCellValue('C1', 'Tax Desc')
			 ->setCellValue('D1', 'Tax Amount')			 
			 ->setCellValue('E1', 'Branch')
			 ->setCellValue('F1', 'Sales On');
									                 
                 $row=2;
                 $balance=0;               
           foreach ($reports as $data) { 		   			
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['sales_order_no']);
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['item_desc']); 
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['tax_desc']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['tax_amount']);			 
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['branch_name']);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['sales_order_updated_on']);
			  $row++ ;
                }                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "Saletaxexcel_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 		
	}
	
	/*------------------ Sales Tax PDF Report -----------------------  */
	public function actionSaletaxpdf()
    {
		if(isset($_GET['action']))
		{
			$range=$_GET['range'];	
			
		$query = new \yii\db\Query();
		
        $query->select("`sit`.`tax_amount`,`i`.`item_desc`,`t`.`tax_desc`,`so`.`sales_order_no`,
	`so`.`sales_order_updated_on`,`b`.`branch_name`")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
		->andwhere('`so`.`sales_order_status`!="CAN"');
		
        }else{
			$query = new \yii\db\Query();
			
		 if(isset($_GET['startdate']) && isset($_GET['enddate']))
		   {
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		   } 		
		 if(!empty($stdate))
			{
		  $query->select("`sit`.`tax_amount`,`i`.`item_desc`,`t`.`tax_desc`,`so`.`sales_order_no`,
	`so`.`sales_order_updated_on`,`b`.`branch_name`")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
		->where(['between', '`so`.`sales_order_updated_on`', $stdate, $endate])
        ->andwhere('`so`.`sales_order_status`!="CAN"');		
			}else{
				
			$query->select("`sit`.`tax_amount`,`i`.`item_desc`,`t`.`tax_desc`,`so`.`sales_order_no`,
	`so`.`sales_order_updated_on`,`b`.`branch_name`")		
		->FROM('`sales_item_tax` as `sit`')
		->JOIN('JOIN','`sales_item` as `si`','`sit`.`sales_item_id`=`si`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`tax` as `t`','`sit`.`tax_id`=`t`.`id`')		
		->JOIN('JOIN','`sales_order` as `so`','`sit`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
        ->andwhere('`so`.`sales_order_status`!="CAN"');		
			}		
		}     		
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
		
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('Salestaxpdf',[          
			'report' => $reports,		
        ]));
		
        $mpdf->Output('Saletaxpdf.pdf', 'D');
        exit;	
	}
	
	/*------------------ Recovery Detail -----------------------  */
	public function actionRecovery()
    {		
		$stdate=$_GET['startdate'];
		$endate=$_GET['enddate'];
        $branchid=$_GET['branch'];					
	    $branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'"; 	
        
		if(!empty($stdate)){
		$query = new \yii\db\Query(); // Query to get Recovery
		 $query->select('receipt_no,amount,payment_mode,selected_sales_order,updated_on,updated_by')
		->from('recovery')			
		->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
		->andwhere($bwhere)
		->andwhere('`status` <> "CAN"')		
		->all(); 
		// Report for other format
		 $other = new \yii\db\Query(); // Query to get Recovery
		 $other->select('receipt_no,amount,payment_mode,selected_sales_order,updated_on,updated_by')
		->from('recovery')			
		->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
		->andwhere($bwhere)
		->andwhere('`status` <> "CAN"')		
		->all(); 
		
		}else{
		 $query = new \yii\db\Query(); // Query to get Recovery
		 $query->select('receipt_no,amount,payment_mode,selected_sales_order,updated_on,updated_by')
		->from('recovery')			
		//->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
		//->andwhere($bwhere)
		->andwhere('`status` <> "CAN"')		
		->all();
		// Report for other format
        $other = new \yii\db\Query(); // Query to get Recovery
		 $other->select('receipt_no,amount,payment_mode,selected_sales_order,updated_on,updated_by')
		->from('recovery')			
		//->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
		//->andwhere($bwhere)
		->andwhere('`status` <> "CAN"')		
		->all(); 
    		
		}
			
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $query->count(),
		]);
			
		$reports = $query->orderby('`updated_on` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();	
		
		
		if($_GET['type']=="pdf"){
		$pdf_reports = $other->orderby('`updated_on` asc')
		->all();
		
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('recovery_pdf',[          
			'report' => $pdf_reports,		
        ]));
		
        $mpdf->Output('recovery.pdf', 'D');
        exit;
		}
		
		if($_GET['type']=="excel"){
			
			$excel_reports = $other->orderby('`updated_on` asc')
		   ->all();
			
			$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Receipt No')
			 ->setCellValue('B1', 'Amount')
             ->setCellValue('C1', 'Payment Mode')
			 ->setCellValue('D1', 'selected sales order')			 
			 ->setCellValue('E1', 'Updated On')
			 ->setCellValue('F1', 'Updated By');
									                 
                 $row=2;
                 $balance=0;               
           foreach($excel_reports as $data) { 		   			
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['receipt_no']);
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['amount']); 
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['payment_mode']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['selected_sales_order']);			 
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['updated_on']);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['updated_by']);
			  $row++ ;
                }                        
				header('Content-Type: application/vnd.ms-excel');
				$filename = "recoveryexcel_".date("d-m-Y-His").".xls";
				header('Content-Disposition: attachment;filename='.$filename .' ');
				header('Cache-Control: max-age=0');
				$objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
				$objWriter->save('php://output'); 			
		   }
				
		return $this->render('recovery', [
           	'report' => $reports,
			'pagination' => $pagination,
            'total' => $total,			
        ]);		
	}
	
 /*------------------ Expenditure Detail -----------------------  */
	
	public function actionExpenditure()
    {		
		$stdate=$_GET['startdate'];
		$endate=$_GET['enddate'];
        $branchid=$_GET['branch'];					
	    $branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'"; 	
        
		 if(!empty($stdate)){
		 $query = new \yii\db\Query(); // Query to get Recovery
		 $query->select('expenditure_no,amount,remark,updated_on,updated_by')
		->from('expenditure')			
		->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
		->andwhere($bwhere)
		->andwhere('`status` <> "CAN"')		
		->all(); 
		
		// for other report format
		
		 $other = new \yii\db\Query(); // Query to get Recovery
		 $other->select('expenditure_no,amount,remark,updated_on,updated_by')
		->from('expenditure')			
		->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
		->andwhere($bwhere)
		->andwhere('`status` <> "CAN"')		
		->all();
		
		 }else{
			 
		 $query = new \yii\db\Query(); // Query to get Recovery
		 $query->select('expenditure_no,amount,remark,updated_on,updated_by')
		->from('expenditure')			
		//->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
		//->andwhere($bwhere)
		->andwhere('`status` <> "CAN"')		
		->all();
		
        // for other report format		
		 $other = new \yii\db\Query(); // Query to get Recovery
		 $other->select('expenditure_no,amount,remark,updated_on,updated_by')
		->from('expenditure')			
		//->where(['between', '`updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])         	
		//->andwhere($bwhere)
		->andwhere('`status` <> "CAN"')		
		->all();				 
		 }	
			
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $query->count(),
		]);
			
		$reports = $query->orderby('`updated_on` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();
		
		
		if($_GET['type']=="pdf"){
		$pdf_reports = $other->orderby('`updated_on` asc')
		->all();
		
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('expenditure_pdf',[          
			'report' => $pdf_reports,		
        ]));
		
        $mpdf->Output('expenditure.pdf', 'D');
        exit;
		}
		
		if($_GET['type']=="excel"){
			
			$excel_reports = $other->orderby('`updated_on` asc')
		   ->all();
			
			$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Expenditure No')
			 ->setCellValue('B1', 'Amount')
             ->setCellValue('C1', 'Remark')
			 ->setCellValue('D1', 'Updated On')
			 ->setCellValue('E1', 'Updated By');
									                 
                 $row=2;
                 $balance=0;               
           foreach($excel_reports as $data) { 		   			
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['expenditure_no']);
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['amount']); 
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['remark']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['updated_on']);
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['updated_by']);
			  $row++ ;
                }                        
				header('Content-Type: application/vnd.ms-excel');
				$filename = "expenditure_excel_".date("d-m-Y-His").".xls";
				header('Content-Disposition: attachment;filename='.$filename .' ');
				header('Cache-Control: max-age=0');
				$objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
				$objWriter->save('php://output'); 			
		   }
				
		return $this->render('expenditure', [
           	'report' => $reports,
			'pagination' => $pagination,
            'total' => $total,			
        ]);			
	}
 
    public function actionDiscount()
    {
		
	 if(isset($_GET['action']))
		{		
		    if($_GET['action']=="fix")
			 {
				$range=$_GET['range']; 
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'";	

               	$stdate=date('Y-m-d');			

			    switch($range){				
				case 1:$where="`sales_item_updated_on` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`sales_item_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			      }	

              $total_query = new \yii\db\Query();
			  $total_report=$total_query->select('*')
            ->from('daily_sales_report_detail')			
			->where($where)            
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')
			->all();	
				  
			}
          if($_GET['action']=="custom")
			 {
				$stdate=$_GET['startdate'];
				$endate=$_GET['enddate'];
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'"; 
				
				$total_query = new \yii\db\Query();
			    $total_report=$total_query->select('*')
                ->from('daily_sales_report_detail')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere)
				->all();
			
			 }			
		}else{        

            $query = new \yii\db\Query();
			$total_report=$query->select('*')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"')
			->all();			          
		  }	
		
		// Get Sales order IDs
		$sales_id=array();
		foreach($total_report as $data){
			
			$sales_id[]=$data['sales_order_id'];
		}
		
		//print_r($reports); exit();
		 !empty($sales_id)?$sales_order_ids=implode(",",$sales_id):$sales_order_ids='0';	
		
		$discount_qry = new \yii\db\Query();		
		$other_reports=$discount_qry->select('sales_order_no,sales_order_discount_amt,sales_order_updated_on,sales_order_updated_by')
		->FROM('`sales_order`')
		->where('`id` IN('.$sales_order_ids.')')
		//->andwhere($where)		
		->all();    			
				
		$command = $discount_qry->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $discount_qry->count(),
		]);	
		
		$reports = $discount_qry->orderby('`sales_order_updated_on` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();  

       if($_GET['type']=="pdf"){	
				  
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('discount_pdf',[          
			'report' => $other_reports,		
        ]));		
        $mpdf->Output('discount_pdf.pdf', 'D');
        exit;				
		}	
		
		if($_GET['type']=="excel"){
			$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Sales Order No')
			 ->setCellValue('B1', 'Discount Amount')
             ->setCellValue('C1', 'Sales Order Updated on')
			 ->setCellValue('D1', 'Sales Order Updated By');
									                 
                 $row=2;
                             
           foreach ($other_reports as $data) { 		   			
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['sales_order_no']);
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['sales_order_discount_amt']); 
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['sales_order_updated_on']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['sales_order_updated_by']);			  
			  $row++ ;
                }                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "Discountexcel_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 
			
		}

        return $this->render('discount', [
           	'report' => $reports,			
			'total' => $total,
			'pagination' => $pagination,
		]);					
	}
	public function actionCashsales()
    {
		
	 if(isset($_GET['action']))
		{		
		    if($_GET['action']=="fix")
			 {
				$range=$_GET['range']; 
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'";	

               	$stdate=date('Y-m-d');			

			    switch($range){				
				case 1:$where="`sales_item_updated_on` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`sales_item_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			      }	

              $total_query = new \yii\db\Query();
			  $total_report=$total_query->select('*')
            ->from('daily_sales_report_detail')			
			->where($where)            
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')
			->all();	
				  
			}
          if($_GET['action']=="custom")
			 {
				$stdate=$_GET['startdate'];
				$endate=$_GET['enddate'];
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'"; 
				
				$total_query = new \yii\db\Query();
			    $total_report=$total_query->select('*')
                ->from('daily_sales_report_detail')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere)
				->all();
			
			 }			
		}else{        

            $query = new \yii\db\Query();
			$total_report=$query->select('*')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"')
			->all();			          
		  }	
		
		// Get Sales order invoice IDs
		foreach($total_report as $data){
			
			$invoice_id[]=$data['sales_invoice_id'];
		}	
        !empty($invoice_id)?$invoice_ids=implode(",",$invoice_id):$invoice_ids='0';	
		
		$cash_qry = new \yii\db\Query();		
		
		$cash_qry->select("sp.sales_payment_amt,sp.sales_payment_updated_on,sp.sales_payment_updated_by,soi.sales_order_id as salesOrderId, (SELECT so.sales_order_no from sales_order as so where salesOrderId=so.id) as SoNo")
		->FROM('`sales_payment` as sp')
        ->join('JOIN','sales_order_invoice as soi','`sp`.`sales_order_invoice_id` = `soi`.`id`')		
		->where('sp.`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sp.sales_payment_mode="CASH"')       		
		->all();   

        // Query for other report format 
        $other_qry = new \yii\db\Query();		
		
		$other_reports=$other_qry->select("sp.sales_payment_amt,sp.sales_payment_updated_on,sp.sales_payment_updated_by,soi.sales_order_id as salesOrderId, (SELECT so.sales_order_no from sales_order as so where salesOrderId=so.id) as SoNo")
		->FROM('`sales_payment` as sp')
        ->join('JOIN','sales_order_invoice as soi','`sp`.`sales_order_invoice_id` = `soi`.`id`')		
		->where('sp.`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sp.sales_payment_mode="CASH"')
        ->orderby('sp.`sales_payment_updated_on` asc')		
		->all();  
						
		$command = $cash_qry->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $cash_qry->count(),
		]);	
		
		$reports = $cash_qry->orderby('`sales_payment_updated_on` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();  

       if($_GET['type']=="pdf"){	
				  
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('cashsales_pdf',[          
			'report' => $other_reports,		
        ]));		
        $mpdf->Output('Cashsalespdf.pdf', 'D');
        exit;				
		}	
		
		if($_GET['type']=="excel"){
			$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Sales Order No')
			 ->setCellValue('B1', 'Sales Payment Amount')
             ->setCellValue('C1', 'Sales Payment Updated on')
			 ->setCellValue('D1', 'Sales Payment Updated By');
									                 
                 $row=2;
                             
           foreach ($other_reports as $data) { 		   			
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['SoNo']);
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['sales_payment_amt']); 
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['sales_payment_updated_on']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['sales_payment_updated_by']);			  
			  $row++ ;
                }                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "Cashsalesexcel_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 
			
		}

        return $this->render('cashsales', [
           	'report' => $reports,			
			'total' => $total,
			'pagination' => $pagination,
		]);					
	}
 public function actionBanksales()
    {
		
	 if(isset($_GET['action']))
		{		
		    if($_GET['action']=="fix")
			 {
				$range=$_GET['range']; 
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'";	

               	$stdate=date('Y-m-d');			

			    switch($range){				
				case 1:$where="`sales_item_updated_on` between '".$stdate." 00:00:00' and '".$stdate." 23:59:59'";
				break;
				case 7:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`sales_item_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			      }	

              $total_query = new \yii\db\Query();
			  $total_report=$total_query->select('*')
            ->from('daily_sales_report_detail')			
			->where($where)            
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')
			->all();	
				  
			}
          if($_GET['action']=="custom")
			 {
				$stdate=$_GET['startdate'];
				$endate=$_GET['enddate'];
				$itemid=$_GET['itemid'];
				$branchid=$_GET['branch'];		
				$itemid=="all" ? $iwhere="" : $iwhere="`item_id` ='".$itemid."'";
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'"; 
				
				$total_query = new \yii\db\Query();
			    $total_report=$total_query->select('*')
                ->from('daily_sales_report_detail')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere)
				->all();
			
			 }			
		}else{        

            $query = new \yii\db\Query();
			$total_report=$query->select('*')
            ->from('daily_sales_report_detail')			
			->where('`sales_order_status` <> "CAN"')
			->all();			          
		  }	
		
		// Get Sales order invoice IDs
		foreach($total_report as $data){
			
			$invoice_id[]=$data['sales_invoice_id'];
		}	
        !empty($invoice_id)?$invoice_ids=implode(",",$invoice_id):$invoice_ids='0';	
		
		$bank_qry = new \yii\db\Query();		
		
		$bank_qry->select("sp.sales_payment_amt,sp.sales_payment_updated_on,sp.sales_payment_updated_by,soi.sales_order_id as salesOrderId, (SELECT so.sales_order_no from sales_order as so where salesOrderId=so.id) as SoNo")
		->FROM('`sales_payment` as sp')
        ->join('JOIN','sales_order_invoice as soi','`sp`.`sales_order_invoice_id` = `soi`.`id`')		
		->where('sp.`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sp.sales_payment_mode!="CASH"')       		
		->all();   

        // Query for other report format 
        $other_qry = new \yii\db\Query();		
		
		$other_reports=$other_qry->select("sp.sales_payment_amt,sp.sales_payment_updated_on,sp.sales_payment_updated_by,soi.sales_order_id as salesOrderId, (SELECT so.sales_order_no from sales_order as so where salesOrderId=so.id) as SoNo")
		->FROM('`sales_payment` as sp')
        ->join('JOIN','sales_order_invoice as soi','`sp`.`sales_order_invoice_id` = `soi`.`id`')		
		->where('sp.`sales_order_invoice_id` IN('.$invoice_ids.')')
		->andwhere('sp.sales_payment_mode!="CASH"')
        ->orderby('sp.`sales_payment_updated_on` asc')		
		->all();        		
				
		$command = $bank_qry->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $bank_qry->count(),
		]);	
		
		$reports = $bank_qry->orderby('`sales_payment_updated_on` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();  

       if($_GET['type']=="pdf"){	
				  
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('banksales_pdf',[          
			'report' => $other_reports,		
        ]));		
        $mpdf->Output('Banksalespdf.pdf', 'D');
        exit;				
		}	
		
		if($_GET['type']=="excel"){
			$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Sales Order No')
			 ->setCellValue('B1', 'Sales Payment Amount')
             ->setCellValue('C1', 'Sales Payment Updated on')
			 ->setCellValue('D1', 'Sales Payment Updated By');
									                 
                 $row=2;
                             
           foreach ($other_reports as $data) { 		   			
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,"");
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['sales_payment_amt']); 
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['sales_payment_updated_on']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['sales_payment_updated_by']);			  
			  $row++ ;
                }                        
        header('Content-Type: application/vnd.ms-excel');
        $filename = "Banksalesexcel_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 
			
		}

        return $this->render('banksales', [
           	'report' => $reports,			
			'total' => $total,
			'pagination' => $pagination,
		]);					
	}
	
	public function actionDuedetails()
	{		
		if(isset($_GET['action']))
		{		
		    if($_GET['action']=="fix")
			 {
				$range=$_GET['range']; 				
				$branchid=$_GET['branch'];						
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'";	

               	$today_date=date('Y-m-d');			

			    switch($range){				
				case 1:$where="`sales_item_updated_on` BETWEEN '".$today_date." 00:00:00' AND '".$today_date." 23:59:59'";
				break;
				case 7:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`sales_item_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			      }	

              $due_query = new \yii\db\Query();
			  $due_report=$due_query->select('*')
            ->from('detail_due_amount')			
			->where($where)            
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')
			->groupBy('`sales_order_no`')
			->all();

            //Query for other file format
				$other_query = new \yii\db\Query();
			    $other_reports=$other_query->select('*')
                ->from('detail_due_amount')
				->where($where)
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere)
				->groupBy('`sales_order_no`')
				->orderBy('`sales_item_updated_on`')
				->all();			
				  
			}
          if($_GET['action']=="custom")
			 {
				$stdate=$_GET['startdate'];
				$endate=$_GET['enddate'];
				$branchid=$_GET['branch'];		
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'"; 
				
				$due_query = new \yii\db\Query();
			    $due_report=$due_query->select('*')
                ->from('detail_due_amount')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				->andwhere($bwhere)
				->groupBy('`sales_order_no`')
				->all();
				
				//Query for other file format
				$other_query = new \yii\db\Query();
			    $other_reports=$other_query->select('*')
                ->from('detail_due_amount')
				->where(['between', '`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere)
				->groupBy('`sales_order_no`')
				->orderBy('`sales_item_updated_on`')
				->all();
			
			 }			
		}else{        

            $due_query = new \yii\db\Query();
			$due_report=$due_query->select('*')
            ->from('detail_due_amount')			
			->where('`sales_order_status` <> "CAN"')
			->all();

            $other_query = new \yii\db\Query();
			$other_reports=$other_query->select('*')
            ->from('detail_due_amount')			
			->where('`sales_order_status` <> "CAN"')
			->all();			
		  }	
		
		$command = $due_query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $due_query->count(),
		]);	
		
		$reports = $due_query->orderby('`sales_item_updated_on` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all(); 
        // PDF file format
        if($_GET['type']=="pdf"){	
				  
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('duedetails_pdf',[          
			'report' => $other_reports,		
        ]));		
        $mpdf->Output('duedetailspdf.pdf', 'D');
        exit;				
		}
        // Excel file format
        if($_GET['type']=="excel"){
			$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Sales Order No')
			 ->setCellValue('B1', 'Total Payable Amount')
			 ->setCellValue('C1', 'Total Paid Amount')
			  ->setCellValue('D1', 'Due Amount')
			 ->setCellValue('E1', 'Discount Amount')
			 ->setCellValue('F1', 'Customer Name')
			 ->setCellValue('G1', 'Branch Name')
             ->setCellValue('H1', 'Sales Updated on');			
									                 
                 $row=2;
                             
           foreach ($other_reports as $data) { 

                    // if($data['total_amount']>$data['total_payment']){	
                     $due_amount=$data['total_amount']-$data['total_payment'];					
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['sales_order_no']);
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['total_amount']); 
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['total_payment']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$due_amount);
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['sales_order_discount_amt']);
              $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['customer_name']);
              $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['branch_name']);
              $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$data['sales_item_updated_on']);				  
			  $row++ ;
		   } //}                       
        header('Content-Type: application/vnd.ms-excel');
        $filename = "duedetailsexcel_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 
			
		}		
		
		 return $this->render('duedetails', [
           	'report' => $reports,			
			'total' => $total,
			'pagination' => $pagination,
		]);	
	}
	
	public function actionBranchsummerysales()
	{		
		/*---------- Query for retrieving Branch names ---------- */     
        $query5 = new \yii\db\Query();
		
		$branch_list=$query5->select("id,branch_name")
		->FROM('`branch`')
		->orderby('branch_name asc')
		->all();  
		
		if(isset($_GET['action']))
		{		
		    /* if($_GET['action']=="fix")
			 {
				$range=$_GET['range']; 				
				$branchid=$_GET['branch'];						
				$branchid=="all" ? $bwhere="" : $bwhere="`branch_id` ='".$branchid."'";	

               	$today_date=date('Y-m-d');			

			    switch($range){				
				case 1:$where="`sales_item_updated_on` BETWEEN '".$today_date." 00:00:00' AND '".$today_date." 23:59:59'";
				break;
				case 7:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`sales_item_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`sales_item_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			      }	

              $query = new \yii\db\Query();
			  $all_report=$query->select('*')
            ->from('branch_summery_sails')			
			->where($where)            
            //->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`sales_order_status` <> "CAN"')
			->groupBy('`total_sales`')
			->all();

            //Query for other file format
				$other_query = new \yii\db\Query();
			    $other_reports=$other_query->select('*')
                ->from('detail_due_amount')
				->where($where)
				->andwhere('`sales_order_status` <> "CAN"')
				//->andwhere($iwhere)			
				->andwhere($bwhere)
				->groupBy('`total_sales`')
				->orderBy('`sales_item_updated_on`')
				->all();			
				  
			} */
          if($_GET['action']=="custom")
			 {
				$stdate=$_GET['startdate'];
				$endate=$_GET['enddate'];
				$branchid=$_GET['branch'];		
				$branchid=="all" ? $bwhere="" : $bwhere="`b`.`id` ='".$branchid."'"; 
				
				$query = new \yii\db\Query();
			    $all_report=$query->select('DATE(`si`.`sales_item_updated_on`) AS sales_date,b.branch_name as branch,b.id,so.sales_order_status as status, sum(si.sales_item_qty*si.sales_item_discount_price_with_tax) AS total_sales')
                ->from('sales_order AS so')
				->join('join','`branch` as `b` ON `so`.`branch_id`=`b`.`id`')
				->join('join','`sales_item` as `si` ON `so`.`id`=`si`.`sales_order_id`')
				->where(['between', '`si`.`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere($bwhere)
				->andwhere('`so`.`sales_order_status` <>"CAN"')
				->groupBy('`sales_date`,`branch`')
				->all();
               // Query for another file format
			    $other_query = new \yii\db\Query();
			    $other_report=$other_query->select('DATE(`si`.`sales_item_updated_on`) AS sales_date,b.branch_name as branch,b.id,so.sales_order_status as status, sum(si.sales_item_qty*si.sales_item_discount_price_with_tax) AS total_sales')
                ->from('sales_order AS so')
				->join('join','`branch` as `b` ON `so`.`branch_id`=`b`.`id`')
				->join('join','`sales_item` as `si` ON `so`.`id`=`si`.`sales_order_id`')
				->where(['between', '`si`.`sales_item_updated_on`',$stdate.' 00:00:00',$endate.' 23:59:59'])
				->andwhere($bwhere)
				->andwhere('`so`.`sales_order_status` <>"CAN"')
				->groupBy('`sales_date`,`branch`')
				->all();
				
			 }			
		}else{        
            
		    $date = date('Y-m-d');
            $query = new \yii\db\Query();
			$all_report=$query->select('DATE(`si`.`sales_item_updated_on`) AS sales_date,b.branch_name as branch,b.id,so.sales_order_status as status, sum(si.sales_item_qty*si.sales_item_discount_price_with_tax) AS total_sales')
                ->from('sales_order AS so')
				->join('join','`branch` as `b` ON `so`.`branch_id`=`b`.`id`')
				->join('join','`sales_item` as `si` ON `so`.`id`=`si`.`sales_order_id`')
				->where(['between', '`si`.`sales_item_updated_on`',$date.' 00:00:00',$date.' 23:59:59'])
				->andwhere('`so`.`sales_order_status` <>"CAN"')
				->groupBy('`sales_date`,`branch`')
				->all();
            // Query for other file format			
			$other_query = new \yii\db\Query();
			$other_report=$other_query->select('DATE(`si`.`sales_item_updated_on`) AS sales_date,b.branch_name as branch,b.id,so.sales_order_status as status, sum(si.sales_item_qty*si.sales_item_discount_price_with_tax) AS total_sales')
                ->from('sales_order AS so')
				->join('join','`branch` as `b` ON `so`.`branch_id`=`b`.`id`')
				->join('join','`sales_item` as `si` ON `so`.`id`=`si`.`sales_order_id`')
				->where(['between', '`si`.`sales_item_updated_on`',$date.' 00:00:00',$date.' 23:59:59'])
				->andwhere('`so`.`sales_order_status` <>"CAN"')
				->groupBy('`sales_date`,`branch`')
				->all();				
		  }	
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $query->count(),
		]);	
		
		$reports = $query->orderby('`sales_date` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all(); 
				
        // PDF file format
        if($_GET['type']=="pdf"){	
				  
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('branch_summery_sales_pdf',[          
			'report' => $other_report,		
        ]));		
        $mpdf->Output('branch_summery_sales.pdf', 'D');
        exit;				
		}
        // Excel file format
        if($_GET['type']=="excel"){		
			
			$objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'DATE')
			 ->setCellValue('B1', 'BRANCH')
			 ->setCellValue('C1', 'DEBIT')
			 ->setCellValue('D1', 'CREDIT');
			 //->setCellValue('E1', 'BALANCE');			
									                 
                 $row=2;
                             
           foreach ($other_report as $data) { 
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,date('M d, Y',strtotime($data['sales_date'])));
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['branch']); 
              $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,"");
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['total_sales']);
			  //$objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$balance=$balance+$data['total_sales']);
			  $row++ ;
		   } //}                       
        header('Content-Type: application/vnd.ms-excel');
        $filename = "branch_summery_sales_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output'); 
			
		}		
		
		 return $this->render('branch_summery_sales', [
           	'report' => $reports,			
			'total' => $total,
			'pagination' => $pagination,
			'branchlist'=>$branch_list,
		]);		
		
		
	}
	
}
