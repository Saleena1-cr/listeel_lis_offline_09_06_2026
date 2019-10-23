<?php

namespace app\modules\reporting\controllers;

use yii\web\Controller;

use Yii;
//use app\models\StockReceipt;
//use app\models\Branch;
//use app\models\ReceivedItem;
//use app\models\PurchaseOrder;
use yii\data\Pagination;
use kartik\mpdf\Pdf;

use mPDF;

class DefaultController extends Controller
{
    public function actionIndex()
    {
        return $this->render('index');
    }
	
	public function actionStockreceipt()
    {	
	    //print_r($_GET); exit();
	    if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
		} 	
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sr.stock_receipt_no,ri.received_item_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
		->from('branch as b')
		->join('JOIN','stock_receipt as sr','`b`.`id` = `sr`.`branch_id`')
		->join('JOIN','warehouse as w','`b`.`id` = `w`.`branch_id`')
		->join('JOIN','received_item as ri','`sr`.`id` = `ri`.`stock_receipt_id`')
		->join('JOIN','item as i','`i`.`id` = `ri`.`item_id`')
		->where(['between', '`ri`.`received_item_updated_on`', $stdate, $endate]);
		//->limit(10);
		}else{
		$query->select('sr.stock_receipt_no,ri.received_item_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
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
		$reports = $query->orderBy('received_item_updated_on DESC')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();		
						
		    return $this->render('reports', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
			
        ]);		
	}
	
	/*------------------------ Stock Receipt PDF Report Generator -------------------*/
		
	public function actionStockreceiptpdf()
    {
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
		} 	
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sr.stock_receipt_no,ri.received_item_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
		->from('branch as b')
		->join('JOIN','stock_receipt as sr','`b`.`id` = `sr`.`branch_id`')
		->join('JOIN','warehouse as w','`b`.`id` = `w`.`branch_id`')
		->join('JOIN','received_item as ri','`sr`.`id` = `ri`.`stock_receipt_id`')
		->join('JOIN','item as i','`i`.`id` = `ri`.`item_id`')
		->where(['between', '`ri`.`received_item_updated_on`', $stdate, $endate]);
		//->limit(10);
		}else{
		$query->select('sr.stock_receipt_no,ri.received_item_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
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
		} 	
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sr.stock_receipt_no,ri.received_item_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
		->from('branch as b')
		->join('JOIN','stock_receipt as sr','`b`.`id` = `sr`.`branch_id`')
		->join('JOIN','warehouse as w','`b`.`id` = `w`.`branch_id`')
		->join('JOIN','received_item as ri','`sr`.`id` = `ri`.`stock_receipt_id`')
		->join('JOIN','item as i','`i`.`id` = `ri`.`item_id`')
		->where(['between', '`ri`.`received_item_updated_on`', $stdate, $endate]);
		//->limit(10);
		}else{
		$query->select('sr.stock_receipt_no,ri.received_item_updated_on,b.branch_code, b.branch_name,w.warehouse_name,ri.def_item_qty,i.item_desc,i.item_code')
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
             ->setCellValue('B1', 'Branch Code')
			 ->setCellValue('C1', 'Branch Name')
			 ->setCellValue('D1', 'Warehouse Name')
			 ->setCellValue('E1', 'Item Def Qty')
			 ->setCellValue('F1', 'Item Desc')
			 ->setCellValue('G1', 'Receipt updated on');
                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['stock_receipt_no']); 
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['branch_code']);
				$objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['branch_name']);
				$objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['warehouse_name']);
				$objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['def_item_qty']);
				$objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['item_desc']);
				$objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['received_item_updated_on']);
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
		->andwhere(['between', '`sd`.`stock_delivery_updated_on`', $stdate, $endate]);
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
		'defaultPageSize' => 10,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderBy('stock_delivery_updated_on DESC')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();		
						
		    return $this->render('stockdelivery', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
			
        ]);		
	}

/*------------------------- Stock Delivery Excel Reporting -------------------------*/
 
    public function actionStockdeliveryexcel()
    {		
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_cost_price`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`')
		->where(['between', '`sd`.`stock_delivery_updated_on`', $stdate, $endate]);
		//->limit(10);
		}else{
			$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_cost_price`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`');			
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
             ->setCellValue('A1', 'Customer Name')
             ->setCellValue('B1', 'Truck No.')
			 ->setCellValue('C1', 'Item Name')
			 ->setCellValue('D1', 'Item Quantity')
			 ->setCellValue('E1', 'Item UOM')
			 ->setCellValue('F1', 'Item Cost')
			 ->setCellValue('G1', 'Branch')
			 ->setCellValue('H1', 'Warehouse')
			 ->setCellValue('I1', 'Delivery Date');
                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['customer_name']); 
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['delivery_truck_no']);
				$objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['item_desc']);
				$objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['sales_item_qty']);
				$objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['uom_code']);
				$objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['sales_item_cost_price']);
				$objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['branch_name']);
				$objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$data['warehouse_name']);
				$objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$data['stock_delivery_updated_on']);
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
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_cost_price`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`')
		->where(['between', '`sd`.`stock_delivery_updated_on`', $stdate, $endate]);
		//->limit(10);
		}else{
			$query->select('sd.`delivery_truck_no`,sd.`stock_delivery_updated_by`,sd.`stock_delivery_updated_on`,si.`sales_item_qty`,si.`sales_item_cost_price`,u.`uom_code`,i.`item_desc`,b.`branch_name`,c.`customer_name`,w.`warehouse_name`')
		->from('stock_delivery as sd')
		->join('JOIN','sales_item as si','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->join('JOIN','item as i','i.`id`=si.`item_id`')
		->join('JOIN','branch as b','sd.`branch_id`=b.`id`')
		->join('JOIN','sales_order as so','so.`id`=sd.`sales_order_id`')		
		->join('JOIN','customer as c','so.`customer_id`=c.`id`')
		->join('JOIN','uom as u','si.`sales_item_uom`=u.`id`')
		->join('JOIN','warehouse as w','sd.`branch_id`=w.`branch_id`');			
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
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('po.purchase_order_no,po.purchase_order_amount,po.purchase_order_date,po.purchase_order_updated_on,poi.purchase_order_item_qty,i.item_desc,i.item_code,s.supplier_name, s.supplier_code')
		->from('purchase_order as po')
		->join('JOIN','supplier as s','`po`.`supplier_id` = `s`.`id`')		
		->join('JOIN','purchase_order_item as poi','`poi`.`purchase_order_id` = `po`.`id`')
		->join('JOIN','item as i','`i`.`id` = `poi`.`item_id`')
		->where(['between', '`po`.`purchase_order_updated_on`', $stdate, $endate]);		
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
		$purchase = $query->orderBy('`po`.`purchase_order_updated_on` desc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();	
					
		    return $this->render('purchaseitem', [
           	'purchase' => $purchase,
			'pagination' => $pagination,
			'total' => $total,
			
        ]);		
	}
	
	/*------------------------- Excel Reporting -------------------------*/
 
    public function actionPurchaseexcel()
    {		
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('po.purchase_order_no,po.purchase_order_amount,po.purchase_order_date,po.purchase_order_updated_on,poi.purchase_order_item_qty,i.item_desc,i.item_code,s.supplier_name, s.supplier_code')
		->from('purchase_order as po')
		->join('JOIN','supplier as s','`po`.`supplier_id` = `s`.`id`')		
		->join('JOIN','purchase_order_item as poi','`poi`.`purchase_order_id` = `po`.`id`')
		->join('JOIN','item as i','`i`.`id` = `poi`.`item_id`')
		->where(['between', '`po`.`purchase_order_updated_on`', $stdate, $endate]);		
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
             ->setCellValue('B1', 'Quantity')
			 ->setCellValue('C1', 'Amount')
			 ->setCellValue('D1', 'Item Desc')
			 ->setCellValue('E1', 'Item Code')
			 ->setCellValue('F1', 'Supplier')
			 ->setCellValue('G1', 'Purchase Date')
			 ->setCellValue('H1', 'Order updated on');
                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['purchase_order_no']); 
                $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['purchase_order_item_qty']);
				$objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['purchase_order_amount']);
				$objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['item_desc']);
				$objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['item_code']);
				$objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['supplier_name']);
				$objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['purchase_order_date']);
				$objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$data['purchase_order_updated_on']);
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
		} 
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		$query->select('po.purchase_order_no,po.purchase_order_amount,po.purchase_order_date,po.purchase_order_updated_on,poi.purchase_order_item_qty,i.item_desc,i.item_code,s.supplier_name, s.supplier_code')
		->from('purchase_order as po')
		->join('JOIN','supplier as s','`po`.`supplier_id` = `s`.`id`')		
		->join('JOIN','purchase_order_item as poi','`poi`.`purchase_order_id` = `po`.`id`')
		->join('JOIN','item as i','`i`.`id` = `poi`.`item_id`')
		->where(['between', '`po`.`purchase_order_updated_on`', $stdate, $endate]);		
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
	    if($_GET['action']=="fix")
		{
			$range=$_GET['range']; 
            $itemid=$_GET['itemid'];
            $branchid=$_GET['branch'];		
		    $itemid=="all" ? $iwhere="" : $iwhere="`i`.`id` ='".$itemid."'";
		    $branchid=="all" ? $bwhere="" : $bwhere="`b`.`id` ='".$branchid."'";			
			
			switch($range){
				case 1:$where="`so`.`sales_order_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 7:$where="`so`.`sales_order_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 14:$where="`so`.`sales_order_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 30:$where="`so`.`sales_order_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case 60:$where="`so`.`sales_order_updated_on` > NOW() - INTERVAL '".$range."' DAY";
				break;
				case "cy": $where="`so`.`sales_order_updated_on` > MAKEDATE(YEAR(CURDATE()),1)";
				break;
				case "all":$where="";
				break;				
			}			
			/* switch($itemid){
				case $itemid: $itemid=="all" ? $iwhere="" : $iwhere="`i`.`id` ='".$itemid."'";
				break;
				/* case "all":$iwhere="";
				break;	 			
			} */
			/* switch($branchid){
				case $branchid: $branchid=="all" ? $bwhere="" : $bwhere="`b`.`id` ='".$branchid."'";
				break; */
				/* case "all":$bwhere="";
				break;		 	
			}*/	
												
			$query = new \yii\db\Query();
			$query->select('`so`.`sales_order_no`, `so`.`sales_order_net_total`, `so`.`sales_order_advance`,`so`.`sales_order_due`,`so`.`sales_order_discount_amt`, `so`.`sales_order_updated_by`, `so`.`sales_order_updated_on`, `si`.`sales_item_qty`, `si`.`sales_item_uom`, `si`.`sales_item_price_with_tax`, `i`.`item_desc`, `c`.`customer_name`, `u`.`uom_code`, `b`.`branch_name`,`soi`.`id` as sales_inid')
			->from('sales_order as so')
			->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
			->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
			->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
			->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
			->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
			->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')
			->where($where)
            //->andwhere('i.`id` ='.$itemid)
            ->andwhere($iwhere)			
			->andwhere($bwhere)
			->andwhere('`so`.`sales_order_status` <> "CAN"');			
			//->orderby('`sp`.`id` desc')
            //->limit(1,0);			
			
		   /* ------ sum of some fields ------- */
			/* $query1 = new \yii\db\Query();
			
			$sum_summery1=$query1->select('SUM(sales_order_net_total) AS total_sale, SUM(sales_order_discount_amt) AS total_discount,SUM(`sales_order_advance`) AS total_advance')
			->from('sales_order as so')
			->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
			->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
			->join('JOIN','`branch` as `b`','`so`.`branch_id`=`b`.`id`')
			->where($where)
			->andwhere($bwhere)
			->andwhere('`i`.`id` ='.$itemid)
			->all(); */
			
			/*-------- TOTAL CASE SALES  -------------*/
			/* $query2 = new \yii\db\Query();
		   $mode="'CASH'";
		   $sum_summery2=$query2->select('sum(`si`.`sales_item_price_with_tax`) as total_cash_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id`')
		   ->where($where)
		   ->andwhere('`sp`.`sales_payment_mode`='.$mode)
		   ->andwhere($bwhere)
		   ->andwhere('i.`id` ='.$itemid)
		   ->all();	 */
		  
		  /*-------- TOTAL BANK SALES  -------------*/
		  /*  $query3 = new \yii\db\Query();
		   $mode="'BANK'";
		   $sum_summery3=$query3->select('sum(`si`.`sales_item_price_with_tax`) as total_bank_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id`')
		    ->where($where)
           ->andwhere('`sp`.`sales_payment_mode`='.$mode)
		   ->andwhere('`i`.`id` ='.$itemid)
		   ->all();	 */		
			
		}else{
	
	    if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate'];
            $endate=$_GET['enddate'];
			$itemid=$_GET['itemid'];
            $branchid=$_GET['branch'];		
		    $itemid=="all" ? $iwhere="" : $iwhere="`i`.`id` ='".$itemid."'";
		    $branchid=="all" ? $bwhere="" : $bwhere="`b`.`id` ='".$branchid."'";
		} 
	
		$query = new \yii\db\Query();
		
		if(!empty($stdate))
		{
		$query->select('`so`.`sales_order_no`, `so`.`sales_order_net_total`, `so`.`sales_order_advance`,`so`.`sales_order_due`,`so`.`sales_order_discount_amt`, `so`.`sales_order_updated_by`, `so`.`sales_order_updated_on`, `si`.`sales_item_qty`, `si`.`sales_item_uom`, `si`.`sales_item_price_with_tax`, `i`.`item_desc`, `c`.`customer_name`, `u`.`uom_code`, `b`.`branch_name`,`soi`.`id` as sales_inid,`sp`.`sales_payment_mode`,`sp`.`sales_payment_amt`')
		->from('sales_order as so')
		->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
		->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
		->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
		->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
		->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
		->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')
		->join('JOIN','`sales_payment` as `sp`','`soi`.id=`sp`.`sales_order_invoice_id`')
		->where(['between', '`so`.`sales_order_updated_on`', $stdate, $endate])
        ->andwhere('`so`.`sales_order_status` <> "CAN"')
		->andwhere($iwhere)			
		->andwhere($bwhere);		
		
		/* ------ sum of some fields ------- */
			/* $query1 = new \yii\db\Query();
			
			$sum_summery1=$query1->select('SUM(sales_order_net_total) AS total_sale, SUM(sales_order_due) AS total_due, SUM(sales_order_discount_amt) AS total_discount,SUM(`sales_order_advance`) AS total_advance FROM sales_order')
			//->where('`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
			->where(['between', '`sales_order_updated_on`', $stdate, $endate])
			->all();
			 */
			/*-------- TOTAL CASE SALES  -------------*/
			/* $query2 = new \yii\db\Query();
		   $mode="'CASH'";
		   $sum_summery2=$query2->select('sum(`si`.`sales_item_price_with_tax`) as total_cash_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id`')
		   ->where(['between', '`sales_order_updated_on`', $stdate, $endate])
		   ->andwhere('`sp`.`sales_payment_mode`='.$mode)
		   ->all();	 */
		  
		  /*-------- TOTAL BANK SALES  -------------*/
		   /* $query3 = new \yii\db\Query();
		   $mode="'BANK'";
		   $sum_summery3=$query3->select('sum(`si`.`sales_item_price_with_tax`) as total_bank_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id`')
		   ->where(['between', '`sales_order_updated_on`', $stdate, $endate])
		   ->andwhere('`sp`.`sales_payment_mode`='.$mode)
		   ->all();	 */	
		
		}else{
			$query->select('`so`.`sales_order_no`, `so`.`sales_order_net_total`, `so`.`sales_order_advance`,`so`.`sales_order_due`,`so`.`sales_order_discount_amt`, `so`.`sales_order_updated_by`, `so`.`sales_order_updated_on`, `si`.`sales_item_qty`, `si`.`sales_item_uom`, `si`.`sales_item_price_with_tax`, `i`.`item_desc`, `c`.`customer_name`, `u`.`uom_code`, `b`.`branch_name`,`soi`.`id` as sales_inid,`sp`.`sales_payment_mode`,`sp`.`sales_payment_amt`')
			->from('sales_order as so')
			->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
			->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
			->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
			->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
			->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
			->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')
			->join('JOIN','`sales_payment` as `sp`','`soi`.id=`sp`.`sales_order_invoice_id`')
			->where('`so`.`sales_order_status` <> "CAN"');
			//->andwhere($iwhere)			
			//->andwhere($bwhere);
			
			/* ------ sum of some fields ------- */
			/* $query1 = new \yii\db\Query();
			
			$sum_summery1=$query1->select('SUM(sales_order_net_total) AS total_sale, SUM(sales_order_due) AS total_due, SUM(sales_order_discount_amt) AS total_discount,SUM(`sales_order_advance`) AS total_advance FROM sales_order')
			//->where('`sales_order_updated_on` > NOW() - INTERVAL 1 DAY')
			->all(); */
			
			/*-------- TOTAL CASE SALES  -------------*/
			/* $query2 = new \yii\db\Query();
		   $mode="'CASH'";
		   $sum_summery2=$query2->select('sum(`si`.`sales_item_price_with_tax`) as total_cash_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY')
		  ->all();	 */
		  
		  /*-------- TOTAL BANK SALES  -------------*/
		   /* $query3 = new \yii\db\Query();
		   $mode="'BANK'";
		   $sum_summery3=$query3->select('sum(`si`.`sales_item_price_with_tax`) as total_bank_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY')
		  ->all(); */
			
			
		 }		
		}
				
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
				
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderBy('`i`.`item_desc` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();

		/*---------- Query for retrieving Item list ---------- */
        $query4 = new \yii\db\Query();
		
		$item_list=$query4->select("id,item_desc")
		->FROM('`item`')
		->orderby('item_desc asc')
		->all();

        /*---------- Query for retrieving Branch names ---------- */
        $query5 = new \yii\db\Query();
		
		$branch_list=$query5->select("id,branch_name")
		->FROM('`branch`')
		->orderby('branch_name asc')
		->all();		
								
		    return $this->render('salesorder', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
			//'sum_summery1' => $sum_summery1,
			//'sum_summery2' =>$sum_summery2,
			//'sum_summery3' =>$sum_summery3,
			'itemlist' => $item_list,			
			'branchlist' => $branch_list,
        ]);		
	}
	
 /*------------------------- Sales Order Excel Reporting -------------------------*/
 
    public function actionSalesorderexcel()
    {	
	   if(isset($_GET['action']))
		{
			$range=$_GET['range'];	
			
			$query = new \yii\db\Query();
			$query->select('`so`.`sales_order_no`, `so`.`sales_order_net_total`, `so`.`sales_order_advance`,`so`.`sales_order_due`,`so`.`sales_order_discount_amt`, `so`.`sales_order_updated_by`, `so`.`sales_order_updated_on`, `si`.`sales_item_qty`, `si`.`sales_item_uom`, `si`.`sales_item_cost_price`, `i`.`item_desc`, `c`.`customer_name`, `u`.`uom_code`, `b`.`branch_name`,`soi`.`id` as sales_inid,`sp`.`sales_payment_mode`')
			->from('sales_order as so')
			->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
			->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
			->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
			->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
			->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
			->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')
			->join('JOIN','`sales_payment` as `sp`','`soi`.id=`sp`.`sales_order_invoice_id`')
			->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY');	
			
			/* ------ sum of some fields ------- */
			$query1 = new \yii\db\Query();
			
			$sum_summery1=$query1->select('SUM(sales_order_net_total) AS total_sale, SUM(sales_order_due) AS total_due, SUM(sales_order_discount_amt) AS total_discount,SUM(`sales_order_advance`) AS total_advance FROM sales_order')
			->where('`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
			->all();
			
			/*-------- TOTAL CASE SALES  -------------*/
			$query2 = new \yii\db\Query();
		   $mode="'CASH'";
		   $sum_summery2=$query2->select('sum(`si`.`sales_item_cost_price`) as total_cash_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY AND `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
		  ->all();	
		  
		  /*-------- TOTAL BANK SALES  -------------*/
		   $query3 = new \yii\db\Query();
		   $mode="'BANK'";
		   $sum_summery3=$query3->select('sum(`si`.`sales_item_cost_price`) as total_bank_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY AND `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
		  ->all();
	  
		}else{
	 
       if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 	
		$query = new \yii\db\Query();
		if(!empty($stdate))
		{
		
		$query->select('`so`.`sales_order_no`, `so`.`sales_order_net_total`, `so`.`sales_order_advance`,`so`.`sales_order_due`,`so`.`sales_order_discount_amt`, `so`.`sales_order_updated_by`, `so`.`sales_order_updated_on`, `si`.`sales_item_qty`, `si`.`sales_item_uom`, `si`.`sales_item_cost_price`, `i`.`item_desc`, `c`.`customer_name`, `u`.`uom_code`, `b`.`branch_name`,`soi`.`id` as sales_inid,`sp`.`sales_payment_mode`')
		->from('sales_order as so')
		->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
		->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
		->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
		->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
		->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
		->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')
		->join('JOIN','`sales_payment` as `sp`','`soi`.id=`sp`.`sales_order_invoice_id`')
		->where(['between', '`so`.`sales_order_updated_on`', $stdate, $endate])
        ->OrderBy('`so`.`sales_order_updated_on` DESC');		
		
		/* ------ sum of some fields ------- */
			$query1 = new \yii\db\Query();
			
			$sum_summery1=$query1->select('SUM(sales_order_net_total) AS total_sale, SUM(sales_order_due) AS total_due, SUM(sales_order_discount_amt) AS total_discount,SUM(`sales_order_advance`) AS total_advance FROM sales_order')
			//->where('`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
			->where(['between', '`sales_order_updated_on`', $stdate, $endate])
			->all();
			
			/*-------- TOTAL CASE SALES  -------------*/
			$query2 = new \yii\db\Query();
		   $mode="'CASH'";
		   $sum_summery2=$query2->select('sum(`si`.`sales_item_cost_price`) as total_cash_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id`')
		   ->where(['between', '`sales_order_updated_on`', $stdate, $endate])
		   ->andwhere('`sp`.`sales_payment_mode`='.$mode)
		   ->all();	
		  
		  /*-------- TOTAL BANK SALES  -------------*/
		   $query3 = new \yii\db\Query();
		   $mode="'BANK'";
		   $sum_summery3=$query3->select('sum(`si`.`sales_item_cost_price`) as total_bank_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id`')
		   ->where(['between', '`sales_order_updated_on`', $stdate, $endate])
		   ->andwhere('`sp`.`sales_payment_mode`='.$mode)
		   ->all();	
		
		}else{
		       
	     $query->select('`so`.`sales_order_no`, `so`.`sales_order_net_total`, `so`.`sales_order_advance`,`so`.`sales_order_due`,`so`.`sales_order_discount_amt`, `so`.`sales_order_updated_by`, `so`.`sales_order_updated_on`, `si`.`sales_item_qty`, `si`.`sales_item_uom`, `si`.`sales_item_cost_price`, `i`.`item_desc`, `c`.`customer_name`, `u`.`uom_code`, `b`.`branch_name`,`soi`.`id` as sales_inid,`sp`.`sales_payment_mode`')
			->from('sales_order as so')
			->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
			->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
			->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
			->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
			->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
			->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')
			->join('JOIN','`sales_payment` as `sp`','`soi`.id=`sp`.`sales_order_invoice_id`')
			->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY');
			
			/* ------ sum of some fields ------- */
			$query1 = new \yii\db\Query();
			
			$sum_summery1=$query1->select('SUM(sales_order_net_total) AS total_sale, SUM(sales_order_due) AS total_due, SUM(sales_order_discount_amt) AS total_discount,SUM(`sales_order_advance`) AS total_advance FROM sales_order')
			->where('`sales_order_updated_on` > NOW() - INTERVAL 1 DAY')
			->all();
			
			/*-------- TOTAL CASE SALES  -------------*/
			$query2 = new \yii\db\Query();
		   $mode="'CASH'";
		   $sum_summery2=$query2->select('sum(`si`.`sales_item_cost_price`) as total_cash_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY AND `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY')
		  ->all();	
		  
		  /*-------- TOTAL BANK SALES  -------------*/
		   $query3 = new \yii\db\Query();
		   $mode="'BANK'";
		   $sum_summery3=$query3->select('sum(`si`.`sales_item_cost_price`) as total_bank_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY AND `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY')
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
             ->setCellValue('A1', 'CHALLAN')
             ->setCellValue('B1', 'DATE')
			 ->setCellValue('C1', 'TO')
			 ->setCellValue('D1', 'PARTICULARS')
			 ->setCellValue('E1', 'QUANTITY')
			 ->setCellValue('F1', 'RATE')
			 ->setCellValue('G1', 'AMOUNT')
			 ->setCellValue('H1', 'DISCOUNT')
			 ->setCellValue('I1', 'PAYMENT MODE')
			 ->setCellValue('J1', 'ADVANCE')
			 ->setCellValue('K1', 'DUE')
			 ->setCellValue('L1', 'TOTAL DUE')
			 ->setCellValue('M1', 'TOTAL SALES')
			 ->setCellValue('N1', 'TOTAL DISCOUNT')
			 ->setCellValue('O1', 'TOTAL ADVANCE')
			 ->setCellValue('P1', 'TOTAL CASH')
			 ->setCellValue('Q1', 'TOTAL BANK');
			 
                 
                 $row=2;
                                
                foreach ($reports as $data) {  
                        
			  $date=date('d-M,Y',strtotime($data['sales_order_updated_on']));
			  
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['sales_order_no']); 
			  $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$date);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['customer_name']);
              $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['item_desc']);
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['sales_item_qty']);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$data['sales_item_cost_price']);		  	  
			  $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$data['sales_order_net_total']);
			  $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$data['sales_order_discount_amt']);
			  $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$data['sales_payment_mode']);		
			  $objPHPExcel->getActiveSheet()->setCellValue('J'.$row,$data['sales_order_advance']);
			  $objPHPExcel->getActiveSheet()->setCellValue('K'.$row,$data['sales_order_due']);
				
                    $row++ ;
                }
			   foreach ($sum_summery1 as $data1) {  							
				$objPHPExcel->getActiveSheet()->setCellValue('L'.$row,$data1['total_due']);
				$objPHPExcel->getActiveSheet()->setCellValue('M'.$row,$data1['total_sale']);
				$objPHPExcel->getActiveSheet()->setCellValue('N'.$row,$data1['total_discount']);
				$objPHPExcel->getActiveSheet()->setCellValue('O'.$row,$data1['total_advance']);
				}
			   foreach ($sum_summery2 as $data2) {  							
				$objPHPExcel->getActiveSheet()->setCellValue('P'.$row,$data2['total_cash_sale']);
				 }
			   foreach ($sum_summery3 as $data3) {  							
				$objPHPExcel->getActiveSheet()->setCellValue('Q'.$row,$data3['total_bank_sale']);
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
	   if(isset($_GET['action']))
		{
			$range=$_GET['range'];	
			
			$query = new \yii\db\Query();
			$query->select('`so`.`sales_order_no`, `so`.`sales_order_net_total`, `so`.`sales_order_advance`,`so`.`sales_order_due`,`so`.`sales_order_discount_amt`, `so`.`sales_order_updated_by`, `so`.`sales_order_updated_on`, `si`.`sales_item_qty`, `si`.`sales_item_uom`, `si`.`sales_item_cost_price`, `i`.`item_desc`, `c`.`customer_name`, `u`.`uom_code`, `b`.`branch_name`,`soi`.`id` as sales_inid,`sp`.`sales_payment_mode`')
			->from('sales_order as so')
			->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
			->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
			->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
			->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
			->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
			->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')
			->join('JOIN','`sales_payment` as `sp`','`soi`.id=`sp`.`sales_order_invoice_id`')
			->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY');			
			
		   /* ------ sum of some fields ------- */
			$query1 = new \yii\db\Query();
			
			$sum_summery1=$query1->select('SUM(sales_order_net_total) AS total_sale, SUM(sales_order_due) AS total_due, SUM(sales_order_discount_amt) AS total_discount,SUM(`sales_order_advance`) AS total_advance FROM sales_order')
			->where('`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
			->all();
			
			/*-------- TOTAL CASE SALES  -------------*/
			$query2 = new \yii\db\Query();
		   $mode="'CASH'";
		   $sum_summery2=$query2->select('sum(`si`.`sales_item_cost_price`) as total_cash_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY AND `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
		  ->all();	
		  
		  /*-------- TOTAL BANK SALES  -------------*/
		   $query3 = new \yii\db\Query();
		   $mode="'BANK'";
		   $sum_summery3=$query3->select('sum(`si`.`sales_item_cost_price`) as total_bank_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY AND `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
		  ->all();			
			
		}else{	   
	   
	   if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 
		
		$query = new \yii\db\Query();
		
		if(!empty($stdate))
		{		
		 $query->select('`so`.`sales_order_no`, `so`.`sales_order_net_total`, `so`.`sales_order_advance`,`so`.`sales_order_due`,`so`.`sales_order_discount_amt`, `so`.`sales_order_updated_by`, `so`.`sales_order_updated_on`, `si`.`sales_item_qty`, `si`.`sales_item_uom`, `si`.`sales_item_cost_price`, `i`.`item_desc`, `c`.`customer_name`, `u`.`uom_code`, `b`.`branch_name`,`soi`.`id` as sales_inid,`sp`.`sales_payment_mode`')
		->from('sales_order as so')
		->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
		->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
		->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
		->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
		->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
		->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')
		->join('JOIN','`sales_payment` as `sp`','`soi`.id=`sp`.`sales_order_invoice_id`')
		->where(['between', '`so`.`sales_order_updated_on`', $stdate, $endate])
		->OrderBy('`so`.`sales_order_updated_on` DESC');	
		
		/* ------ sum of some fields ------- */
			$query1 = new \yii\db\Query();
			
			$sum_summery1=$query1->select('SUM(sales_order_net_total) AS total_sale, SUM(sales_order_due) AS total_due, SUM(sales_order_discount_amt) AS total_discount,SUM(`sales_order_advance`) AS total_advance FROM sales_order')
			//->where('`sales_order_updated_on` > NOW() - INTERVAL '.$range.' DAY')
			->where(['between', '`sales_order_updated_on`', $stdate, $endate])
			->all();
			
			/*-------- TOTAL CASE SALES  -------------*/
			$query2 = new \yii\db\Query();
		   $mode="'CASH'";
		   $sum_summery2=$query2->select('sum(`si`.`sales_item_cost_price`) as total_cash_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id`')
		   ->where(['between', '`sales_order_updated_on`', $stdate, $endate])
		   ->andwhere('`sp`.`sales_payment_mode`='.$mode)
		   ->all();	
		  
		  /*-------- TOTAL BANK SALES  -------------*/
		   $query3 = new \yii\db\Query();
		   $mode="'BANK'";
		   $sum_summery3=$query3->select('sum(`si`.`sales_item_cost_price`) as total_bank_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id`')
		   ->where(['between', '`sales_order_updated_on`', $stdate, $endate])
		   ->andwhere('`sp`.`sales_payment_mode`='.$mode)
		   ->all();	
		
		}else{
					
		$query->select('`so`.`sales_order_no`, `so`.`sales_order_net_total`, `so`.`sales_order_advance`,`so`.`sales_order_due`,`so`.`sales_order_discount_amt`, `so`.`sales_order_updated_by`, `so`.`sales_order_updated_on`, `si`.`sales_item_qty`, `si`.`sales_item_uom`, `si`.`sales_item_cost_price`, `i`.`item_desc`, `c`.`customer_name`, `u`.`uom_code`, `b`.`branch_name`,`soi`.`id` as sales_inid,`sp`.`sales_payment_mode`')
			->from('sales_order as so')
			->join('JOIN','sales_item as si','`so`.`id` = `si`.`sales_order_id`')
			->join('JOIN','customer as c','`c`.`id` = `so`.`customer_id`')
			->join('JOIN','item as i','`i`.`id` = `si`.`item_id`')
			->join('JOIN','uom as u','`u`.`id` = `si`.`sales_item_uom`')
			->join('JOIN','`branch` as `b`','`b`.`id` = `so`.`branch_id`')
			->join('JOIN','`sales_order_invoice` as `soi`','`so`.`id`=`soi`.`sales_order_id`')
			->join('JOIN','`sales_payment` as `sp`','`soi`.id=`sp`.`sales_order_invoice_id`')
			->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY');
			
			/* ------ sum of some fields ------- */
			$query1 = new \yii\db\Query();
			
			$sum_summery1=$query1->select('SUM(sales_order_net_total) AS total_sale, SUM(sales_order_due) AS total_due, SUM(sales_order_discount_amt) AS total_discount,SUM(`sales_order_advance`) AS total_advance FROM sales_order')
			->where('`sales_order_updated_on` > NOW() - INTERVAL 1 DAY')
			->all();
			
			/*-------- TOTAL CASE SALES  -------------*/
			$query2 = new \yii\db\Query();
		   $mode="'CASH'";
		   $sum_summery2=$query2->select('sum(`si`.`sales_item_cost_price`) as total_cash_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY AND `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY')
		  ->all();	
		  
		  /*-------- TOTAL BANK SALES  -------------*/
		   $query3 = new \yii\db\Query();
		   $mode="'BANK'";
		   $sum_summery3=$query3->select('sum(`si`.`sales_item_cost_price`) as total_bank_sale, `sp`.`sales_payment_mode` FROM `sales_order` `so` JOIN `sales_item` `si` ON `so`.`id` = `si`.`sales_order_id` JOIN `customer` `c` ON `c`.`id` = `so`.`customer_id` JOIN `item` `i` ON `i`.`id` = `si`.`item_id` JOIN `uom` `u` ON `u`.`id` = `si`.`sales_item_uom` JOIN `branch` `b` ON `b`.`id` = `so`.`branch_id`  JOIN `sales_order_invoice` `soi` ON `so`.`id`=`soi`.`sales_order_id` JOIN `sales_payment` `sp` ON `soi`.id=`sp`.`sales_order_invoice_id` WHERE `so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY AND `sp`.`sales_payment_mode`='.$mode)
		  //->where('`so`.`sales_order_updated_on` > NOW() - INTERVAL 1 DAY')
		  ->all();
		
		  }
		}
		
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('salesorderpdf',[          
			'report' => $reports,
   		    'sum_summery1' => $sum_summery1,
			'sum_summery2' =>$sum_summery2,
			'sum_summery3' =>$sum_summery3,
			
        ]));
		
        $mpdf->Output('PDFsalesorder.pdf', 'D');
        exit;		    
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
			$range=$_GET['range'];
            $itemid=$_GET['itemid'];			
			
			$query1 = new \yii\db\Query();
		
		$query1->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`')
		->where('`ri`.`received_item_updated_on` > NOW() - INTERVAL '.$range.' DAY')		
		->andwhere('i.`id` ='.$itemid);
		
		$query2 = new \yii\db\Query();
		
		$query2->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->where('`sd`.`stock_delivery_updated_on` > NOW() - INTERVAL '.$range.' DAY')	
		->andwhere('i.`id` ='.$itemid);
			
		}else{		
		
		if(isset($_GET['startdate']) && isset($_GET['enddate']) && isset($_GET['itemid']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
			$itemid=$_GET['itemid'];
		} 		
	
		if(!empty($stdate))
		{
		
		$query1 = new \yii\db\Query();
		
		$query1->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`')
		->where(['between', '`ri`.`received_item_updated_on`', $stdate, $endate])
		->andwhere('i.`id` ='.$itemid);
		
		$query2 = new \yii\db\Query();
		
		$query2->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->where(['between', '`sd`.`stock_delivery_updated_on`', $stdate, $endate])
		->andwhere('i.`id` ='.$itemid);
		
		/* ------------ Query for opening balance ------------*/
		$query3 = new \yii\db\Query();
		
		$query3->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`')
		->where(['<', '`ri`.`received_item_updated_on`', $stdate])
		->andwhere('`i`.`id` ='.$itemid);
		
		$query4 = new \yii\db\Query();
		
		$query4->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->where(['<', '`sd`.`stock_delivery_updated_on`', $stdate])
		->andwhere('`i`.`id` ='.$itemid);
		
		$openbal_query=$query3->union($query4,true)->all();//false is UNION, true is UNION ALL
		
		
		}else{	
		$query1 = new \yii\db\Query();
		
		$query1->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`');
		//->where('`ri`.`received_item_updated_on` > NOW() - INTERVAL 1 DAY');
		//->where('i.`id` =1');
		
		$query2 = new \yii\db\Query();
		
		$query2->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`');
		//->where('`sd`.`stock_delivery_updated_on` > NOW() - INTERVAL 1 DAY');
		//->where('si.`item_id` =1');			
		  }
	   }	
		$query=$query1->union($query2,true);//false is UNION, true is UNION ALL
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$rows = $command->queryAll(); 
		
		$total = count($rows); 
		
		$pagination = new Pagination([
		'defaultPageSize' => 50,
		'totalCount' => $query->count(),
		]);
		$reports = $query->orderBy('`date` asc')
		->offset($pagination->offset)
		->limit($pagination->limit)
		->all();		
		
		$query4 = new \yii\db\Query();
		
		$item_list=$query4->select("id,item_desc")
		->FROM('`item`')
		->orderby('item_desc asc')
		->all();
						
		    return $this->render('stockreport', [
           	'report' => $reports,
			'pagination' => $pagination,
			'total' => $total,
            'itemlist' => $item_list,
            'opening_balance' =>$openbal_query,			
        ]);			
	}
	
   /*------------------ Daily Stock Receipt and Delivery Balance Report -------------------*/
		
	public function actionStockreportexcel()
    {		
		if(isset($_GET['action']))
		{
			$range=$_GET['range'];	
			
			$query1 = new \yii\db\Query();
		
		$query1->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`')
		->where('`ri`.`received_item_updated_on` > NOW() - INTERVAL '.$range.' DAY');	
		//->where(['between', '`ri`.`received_item_updated_on`', $stdate, $endate]);
		//->where('i.`id` =1');
		
		$query2 = new \yii\db\Query();
		
		$query2->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->where('`sd`.`stock_delivery_updated_on` > NOW() - INTERVAL '.$range.' DAY');
		//->where(['between', '`sd`.`stock_delivery_updated_on`', $stdate, $endate]);
		//->where('si.`item_id` =1');
			
		}else{		
		
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 		
	
		if(!empty($stdate))
		{
		
		$query1 = new \yii\db\Query();
		
		$query1->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`')
		->where(['between', '`ri`.`received_item_updated_on`', $stdate, $endate]);
		//->where('i.`id` =1');
		
		$query2 = new \yii\db\Query();
		
		$query2->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->where(['between', '`sd`.`stock_delivery_updated_on`', $stdate, $endate]);
		//->where('si.`item_id` =1');
		}else{	
		$query1 = new \yii\db\Query();
		
		$query1->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`');
		//->where('`ri`.`received_item_updated_on` > NOW() - INTERVAL 1 DAY');
		//->where('i.`id` =1');
		
		$query2 = new \yii\db\Query();
		
		$query2->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`');
		//->where('`sd`.`stock_delivery_updated_on` > NOW() - INTERVAL 1 DAY');
		//->where('si.`item_id` =1');			
		  }
	   }	
		$query=$query1->union($query2,true);//false is UNION, true is UNION ALL
		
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
             ->setCellValue('B1', 'Quantity')
			 ->setCellValue('C1', 'Action')
			 ->setCellValue('D1', 'Receipt/Sales Order No')
			 ->setCellValue('E1', 'Date')
			 ->setCellValue('F1', 'Balance');
									                 
                 $row=2;
                 $balance=0;               
           foreach ($reports as $data) { 
		 
 		   if($data['Action']=="+")
			{
			  $balance=$balance+$data['quantity'];			
			}
			if($data['Action']=="-")
			{
			  $balance=$balance-$data['quantity'];			
			}				
                        
              $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$data['item_desc']); 
              $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$data['quantity']);
			  $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$data['Action']);
			  $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$data['number']);
			  $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$data['date']);
			  $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$balance);
			   $row++ ;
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
		if(isset($_GET['action']))
		{
			$range=$_GET['range'];	
			
			$query1 = new \yii\db\Query();
		
		$query1->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`')
		->where('`ri`.`received_item_updated_on` > NOW() - INTERVAL '.$range.' DAY');	
		//->where(['between', '`ri`.`received_item_updated_on`', $stdate, $endate]);
		//->where('i.`id` =1');
		
		$query2 = new \yii\db\Query();
		
		$query2->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->where('`sd`.`stock_delivery_updated_on` > NOW() - INTERVAL '.$range.' DAY');
		//->where(['between', '`sd`.`stock_delivery_updated_on`', $stdate, $endate]);
		//->where('si.`item_id` =1');
			
		}else{		
		
		if(isset($_GET['startdate']) && isset($_GET['enddate']))
		{
			$stdate=$_GET['startdate']; 
            $endate=$_GET['enddate'];
		} 		
	
		if(!empty($stdate))
		{
		
		$query1 = new \yii\db\Query();
		
		$query1->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`')
		->where(['between', '`ri`.`received_item_updated_on`', $stdate, $endate]);
		//->where('i.`id` =1');
		
		$query2 = new \yii\db\Query();
		
		$query2->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`')
		->where(['between', '`sd`.`stock_delivery_updated_on`', $stdate, $endate]);
		//->where('si.`item_id` =1');
		}else{	
		$query1 = new \yii\db\Query();
		
		$query1->select("`i`.`item_desc`,`ri`.`def_item_qty` as quantity,'+' as `Action`,`ri`.`received_item_updated_on` as `date`,`sr`.`stock_receipt_no` as number")
		->FROM('`received_item` as `ri`')
		->JOIN('JOIN','`item` as `i`','`ri`.`item_id`=`i`.`id`')
		->JOIN('JOIN','`stock_receipt` as `sr`','`ri`.`stock_receipt_id`=`sr`.`id`');
		//->where('`ri`.`received_item_updated_on` > NOW() - INTERVAL 1 DAY');
		//->where('i.`id` =1');
		
		$query2 = new \yii\db\Query();
		
		$query2->select("`i`.`item_desc`,`si`.`sales_item_qty` as quantity,'-' as `Action`,`sd`.`stock_delivery_updated_on` as `date`,`so`.`sales_order_no` as number")
		->FROM('`stock_delivery` as sd')
		->JOIN('JOIN','`sales_item` as `si`','`sd`.`sales_order_id`=`si`.`sales_order_id`')
		->JOIN('JOIN','`sales_order` as `so`','`si`.`sales_order_id`=`so`.`id`')
		->JOIN('JOIN','`item` as `i`','`si`.`item_id`=`i`.`id`');
		//->where('`sd`.`stock_delivery_updated_on` > NOW() - INTERVAL 1 DAY');
		//->where('si.`item_id` =1');			
		  }
	   }	
		$query=$query1->union($query2,true);//false is UNION, true is UNION ALL
		
		$command = $query->createCommand();
		$sql = $command->sql;
		$reports = $command->queryAll(); 
						
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('Stockreportpdf',[          
			'report' => $reports,		
        ]));
		
        $mpdf->Output('Stockreportpdf.pdf', 'D');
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
	
}
