<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\mistry\models\Mistry;
use app\modules\lottery\models\MistryLotteryEnrollment;

$lottery_phase = MistryLotteryEnrollment::find()->select('max(phase) as phase')->asArray()->where(['mistry_lottery_id' => $model_lottery->id,'status' => 1])->one();

$subquery = MistryLotteryEnrollment::find()->asArray()->select('mistry_id')->where(['mistry_lottery_id' => $model_lottery->id,'status' => 1, 'win' => 0]);

$lottery_members = ArrayHelper::map(Mistry::find()->where(['status' => 1])->andWhere(['in', 'id', $subquery])->all(), 'id', 'name');
// var_dump($lottery_members); die;

?>

<div class="mistry-lottery-enrollment-form">
    <h3 class="text-danger">LOTTERY PHASE - <?= is_null($lottery_phase['phase']) ? 1 : $lottery_phase['phase'] + 1 ?></h3>
    <div class="row">
        <div class="col-md-6">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'spin_member_count')->textInput() ?>

            <?= $form->field($model, 'reward_amount')->textInput() ?>

            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Submit' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
    

</div>

<style type="text/css">
    text{
        font-family:Helvetica, Arial, sans-serif;
        font-size:11px;
        pointer-events:none;
    }
    #chart{
        position:absolute;
        width:500px;
        height:500px;
        top:8vh;
        right:10%;
    }
    #question{
        position: absolute;
        width:400px;
        height:500px;
        top:0;
        left:520px;
    }
    #question h1{
        font-size: 40px;
        font-weight: bold;
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        position: absolute;
        padding: 0;
        margin: 0;
        top:50%;
        -webkit-transform:translate(0,-50%);
                transform:translate(0,-50%);
    }
</style>
<div id="chart"></div>
    <div id="question" class="text-danger"><h1></h1></div>
    
    <script src="https://d3js.org/d3.v3.min.js" charset="utf-8"></script>
<script type="text/javascript">
    var padding = {top:20, right:40, bottom:0, left:0},
            w = 500 - padding.left - padding.right,
            h = 500 - padding.top  - padding.bottom,
            r = Math.min(w, h)/2,
            rotation = 0,
            oldrotation = 0,
            picked = 100000,
            oldpick = [],
            color = d3.scale.category20();//category20c()
            //randomNumbers = getRandomNumbers();

        var data = [
                    {"label":"Roshan Oinam",  "value":1,  "question":"Congratulation Roshan Oinam !!!"}, 
                    {"label":"Kaiku Rajkumar",  "value":2,  "question":"Congratulation Kaiku Rajkumar !!!"}, 
                    {"label":"Ranbir Thouna",  "value":3,  "question":"Congratulation Ranbir Thouna !!!"}, 
                    {"label":"Sadananda Thiyam",  "value":4,  "question":"Congratulation Sadananda Thiyam !!!"}, 
                    {"label":"Gokul Rajkumar",  "value":5,  "question":"Congratulation Gokul Rajkumar !!!"}, 
                    {"label":"Dinesh Tongbram",  "value":6,  "question":"Congratulation Dinesh Tongbram !!!"}, 
                    {"label":"Roshan Oinam",  "value":1,  "question":"Congratulation Roshan Oinam !!!"}, 
                    {"label":"Kaiku Rajkumar",  "value":2,  "question":"Congratulation Kaiku Rajkumar !!!"}, 
                    {"label":"Ranbir Thouna",  "value":3,  "question":"Congratulation Ranbir Thouna !!!"}, 
                    {"label":"Sadananda Thiyam",  "value":4,  "question":"Congratulation Sadananda Thiyam !!!"}, 
                    {"label":"Gokul Rajkumar",  "value":5,  "question":"Congratulation Gokul Rajkumar !!!"}, 
                    {"label":"Dinesh Tongbram",  "value":6,  "question":"Congratulation Dinesh Tongbram !!!"}, 
                    {"label":"Roshan Oinam",  "value":1,  "question":"Congratulation Roshan Oinam !!!"}, 
                    {"label":"Kaiku Rajkumar",  "value":2,  "question":"Congratulation Kaiku Rajkumar !!!"}, 
                    {"label":"Ranbir Thouna",  "value":3,  "question":"Congratulation Ranbir Thouna !!!"}, 
                    {"label":"Sadananda Thiyam",  "value":4,  "question":"Congratulation Sadananda Thiyam !!!"}, 
                    {"label":"Gokul Rajkumar",  "value":5,  "question":"Congratulation Gokul Rajkumar !!!"}, 
                    {"label":"Dinesh Tongbram",  "value":6,  "question":"Congratulation Dinesh Tongbram !!!"}, 
                    {"label":"Roshan Oinam",  "value":1,  "question":"Congratulation Roshan Oinam !!!"}, 
                    {"label":"Kaiku Rajkumar",  "value":2,  "question":"Congratulation Kaiku Rajkumar !!!"}, 
                    {"label":"Ranbir Thouna",  "value":3,  "question":"Congratulation Ranbir Thouna !!!"}, 
                    {"label":"Sadananda Thiyam",  "value":4,  "question":"Congratulation Sadananda Thiyam !!!"}, 
                    {"label":"Gokul Rajkumar",  "value":5,  "question":"Congratulation Gokul Rajkumar !!!"}, 
                    {"label":"Dinesh Tongbram",  "value":6,  "question":"Congratulation Dinesh Tongbram !!!"}, 
                    {"label":"Roshan Oinam",  "value":1,  "question":"Congratulation Roshan Oinam !!!"}, 
                    {"label":"Kaiku Rajkumar",  "value":2,  "question":"Congratulation Kaiku Rajkumar !!!"}, 
                    {"label":"Ranbir Thouna",  "value":3,  "question":"Congratulation Ranbir Thouna !!!"}, 
                    {"label":"Sadananda Thiyam",  "value":4,  "question":"Congratulation Sadananda Thiyam !!!"}, 
                    {"label":"Gokul Rajkumar",  "value":5,  "question":"Congratulation Gokul Rajkumar !!!"}, 
                    {"label":"Dinesh Tongbram",  "value":6,  "question":"Congratulation Dinesh Tongbram !!!"}, 
                    {"label":"Roshan Oinam",  "value":1,  "question":"Congratulation Roshan Oinam !!!"}, 
                    {"label":"Kaiku Rajkumar",  "value":2,  "question":"Congratulation Kaiku Rajkumar !!!"}, 
                    {"label":"Ranbir Thouna",  "value":3,  "question":"Congratulation Ranbir Thouna !!!"}, 
                    {"label":"Sadananda Thiyam",  "value":4,  "question":"Congratulation Sadananda Thiyam !!!"}, 
                    {"label":"Gokul Rajkumar",  "value":5,  "question":"Congratulation Gokul Rajkumar !!!"}, 
                    {"label":"Dinesh Tongbram",  "value":6,  "question":"Congratulation Dinesh Tongbram !!!"}, 
                    {"label":"Roshan Oinam",  "value":1,  "question":"Congratulation Roshan Oinam !!!"}, 
                    {"label":"Kaiku Rajkumar",  "value":2,  "question":"Congratulation Kaiku Rajkumar !!!"}, 
                    {"label":"Ranbir Thouna",  "value":3,  "question":"Congratulation Ranbir Thouna !!!"}, 
                    {"label":"Sadananda Thiyam",  "value":4,  "question":"Congratulation Sadananda Thiyam !!!"}, 
                    {"label":"Gokul Rajkumar",  "value":5,  "question":"Congratulation Gokul Rajkumar !!!"}, 
                    {"label":"Dinesh Tongbram",  "value":6,  "question":"Congratulation Dinesh Tongbram !!!"}, 
                    {"label":"Roshan Oinam",  "value":1,  "question":"Congratulation Roshan Oinam !!!"}, 
                    {"label":"Kaiku Rajkumar",  "value":2,  "question":"Congratulation Kaiku Rajkumar !!!"}, 
                    {"label":"Ranbir Thouna",  "value":3,  "question":"Congratulation Ranbir Thouna !!!"}, 
                    {"label":"Sadananda Thiyam",  "value":4,  "question":"Congratulation Sadananda Thiyam !!!"}, 
                    {"label":"Gokul Rajkumar",  "value":5,  "question":"Congratulation Gokul Rajkumar !!!"}, 
                    {"label":"Dinesh Tongbram",  "value":6,  "question":"Congratulation Dinesh Tongbram !!!"}, 
                    
        ];
        var svg = d3.select('#chart')
            .append("svg")
            .data([data])
            .attr("width",  w + padding.left + padding.right)
            .attr("height", h + padding.top + padding.bottom);
        var container = svg.append("g")
            .attr("class", "chartholder")
            .attr("transform", "translate(" + (w/2 + padding.left) + "," + (h/2 + padding.top) + ")");
        var vis = container
            .append("g");
            
        var pie = d3.layout.pie().sort(null).value(function(d){return 1;});
        // declare an arc generator function
        var arc = d3.svg.arc().outerRadius(r);
        // select paths, use arc generator to draw
        var arcs = vis.selectAll("g.slice")
            .data(pie)
            .enter()
            .append("g")
            .attr("class", "slice");
            
        arcs.append("path")
            .attr("fill", function(d, i){ return color(i); })
            .attr("d", function (d) { return arc(d); });
        // add the text
        arcs.append("text").attr("transform", function(d){
                d.innerRadius = 0;
                d.outerRadius = r;
                d.angle = (d.startAngle + d.endAngle)/2;
                return "rotate(" + (d.angle * 180 / Math.PI - 90) + ")translate(" + (d.outerRadius -10) +")";
            })
            .attr("text-anchor", "end")
            .text( function(d, i) {
                return data[i].label;
            });
        container.on("click", spin);
        function spin(d){
            
            container.on("click", null);
            //all slices have been seen, all done
            console.log("OldPick: " + oldpick.length, "Data length: " + data.length);
            if(oldpick.length == data.length){
                console.log("done");
                container.on("click", null);
                return;
            }
            var  ps       = 360/data.length,
                 pieslice = Math.round(1440/data.length),
                 rng      = Math.floor((Math.random() * 1440) + 360);
                
            rotation = (Math.round(rng / ps) * ps);
            
            picked = Math.round(data.length - (rotation % 360)/ps);
            picked = picked >= data.length ? (picked % data.length) : picked;
            if(oldpick.indexOf(picked) !== -1){
                d3.select(this).call(spin);
                return;
            } else {
                oldpick.push(picked);
            }
            rotation += 90 - Math.round(ps/2);
            vis.transition()
                .duration(3000)
                .attrTween("transform", rotTween)
                .each("end", function(){
                    //mark question as seen
                    d3.select(".slice:nth-child(" + (picked + 1) + ") path")
                        .attr("fill", "#111");
                    //populate question
                    d3.select("#question h1")
                        .text(data[picked].question);
                    oldrotation = rotation;
              
                    /* Get the result value from object "data" */
                    console.log(data[picked].value)
              
                    /* Comment the below line for restrict spin to sngle time */
                    container.on("click", spin);
                });
        }
        //make arrow
        svg.append("g")
            .attr("transform", "translate(" + (w + padding.left + padding.right) + "," + ((h/2)+padding.top) + ")")
            .append("path")
            .attr("d", "M-" + (r*.15) + ",0L0," + (r*.05) + "L0,-" + (r*.05) + "Z")
            .style({"fill":"black"});
        //draw spin circle
        container.append("circle")
            .attr("cx", 0)
            .attr("cy", 0)
            .attr("r", 60)
            .style({"fill":"white","cursor":"pointer"});
        //spin text
        container.append("text")
            .attr("x", 0)
            .attr("y", 15)
            .attr("text-anchor", "middle")
            .text("SPIN")
            .style({"font-weight":"bold", "font-size":"30px"});
        
        
        function rotTween(to) {
          var i = d3.interpolate(oldrotation % 360, rotation);
          return function(t) {
            return "rotate(" + i(t) + ")";
          };
        }
        
        function getRandomNumbers(){   
            var array = new Uint16Array(1000);
            var scale = d3.scale.linear().range([360, 1440]).domain([0, 100000]);
            if(window.hasOwnProperty("crypto") && typeof window.crypto.getRandomValues === "function"){
                window.crypto.getRandomValues(array);
                console.log("works");   
            } else {
                //no support for crypto, get crappy random numbers
                for(var i=0; i < 1000; i++){
                    array[i] = Math.floor(Math.random() * 100000) + 1;
                }
            }
            return array;
        }
</script>