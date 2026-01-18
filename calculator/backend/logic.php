    <?php
    if(isset($_POST['submit'])){
$first_Value = $_POST['first'];
$second_Value = $_POST['second'];
$third_Value = $_POST['third'];
$answer;

if($third_Value == "-" || $third_Value == "+" || $third_Value == "*" || $third_Value == "/"  ){

    if($third_Value == "+"){
        $answer = $first_Value + $second_Value;
        
    }
   elseif($third_Value == "-"){
        $answer = $first_Value - $second_Value;
        
    }
    elseif($third_Value == "*"){
        $answer = $first_Value * $second_Value;
        
    }
    elseif($third_Value == "/"){
        $answer = $first_Value / $second_Value;
      
    } ?>
       <div class="div00" style="text-align: center; margin-top: 20px; font-size: 24px; color: #333; background: #f9f9f9; padding: 15px; border-radius: 8px; box-shadow: 4px 4px 8px 0px #ccc;">
    <?php 
    
    echo "The answer is : " .  $answer;
}
else{
    echo "Please enter a valid operator";
}}
?>    </div><br>