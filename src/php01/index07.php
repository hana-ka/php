<?php
function addNumber($score1, $score2,$score3)
{
  $add=$score1+$score2+$score3;
  if($add>210){
    echo    "合計点は".$add."なので合格です";
    }else{
    echo    "合計点は".$add."なので不合格です";}
}
addNumber(150, 50,20);
