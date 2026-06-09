<?php

namespace app\modules\sales\controllers;

use Yii;
use app\modules\sales\models\SalesOrderStats;
use app\modules\sales\models\SalesOrderStatsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use mPDF; 
use yii\data\ActiveDataProvider;


/**
 * SalesOrderStatsController implements the CRUD actions for SalesOrderStats model.
 */
class SalesOrderStatsController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all SalesOrderStats models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SalesOrderStatsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    
    protected function findModel($id)
    {
        if (($model = SalesOrderStats::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
	
	public function actionPdf()
	{
        //$list=explode(",",$list);\
         //$data = $_POST[''];
         $list = Yii::$app->request->post('list', null);
         //print_r($data);die();
        $list=array_unique(explode(",",$list));
		//$searchModel = new SalesOrderStatsSearch();
        //$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $query= SalesOrderStats::find()->where(['order_id' =>$list])->orderBy('order_id DESC');
        $dataProvider = new ActiveDataProvider([
                'query' => $query,
            ]);

        $dataProvider->pagination = false; 
		$mpdf=new mPDF();
		$mpdf->WriteHTML($this->renderPartial('index_pdf',[          
		    'dataProvider' => $dataProvider,	   
        ]));
		
        $mpdf->Output('PDFsalesorder.pdf','D');
	}

    public function actionExcel()
    {
        $list = Yii::$app->request->post('list', null);
        $list=array_unique(explode(",",$list));
        //$searchModel = new SalesOrderStatsSearch();
        //$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $models= SalesOrderStats::find()->where(['order_id' =>$list])->orderBy('order_id DESC')->all();
        $objPHPExcel = new \PHPExcel();
                 
                $sheet=0;
                  
                $objPHPExcel->setActiveSheetIndex($sheet);
               
                 
            $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                
            $objPHPExcel->getActiveSheet()->setTitle('header')                     
             ->setCellValue('A1', 'Order Id')
             ->setCellValue('B1', 'Old Status')
             ->setCellValue('C1', 'Old Updated Time')
             ->setCellValue('D1', 'New Status')
             ->setCellValue('E1', 'New Updated Time')
             ->setCellValue('F1', 'updated_by');
                       
                          
                 $row=2;
                                
                foreach ($models as $model) 
                {  
                                        
                      
                      
                      $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$model->order_id); 
                      $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$model->old_status);
                      $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$model->old_updated_time);
                      $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$model->status);
                      $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$model->updated_time);
                      $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$model->updated_by);             
                               
                        
                      $summery=$row++ ;
                } 


        header('Content-Type: application/vnd.ms-excel');
        $filename = "ExcelSalesOrder_".date("d-m-Y-His").".xls";
        header('Content-Disposition: attachment;filename='.$filename .' ');
        header('Cache-Control: max-age=0');
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');        
    }

   
}
