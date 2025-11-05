<?php //include 'index.php'?>
<?php include 'config.php' ?>













<!--


<div class="prod">
<div class="input-group mt-3">    
    <form acttion="view.php" method="POST">
    <button class="input-group-text decrement-btn " ><h1>-</h1></button>
    <input type="text" size="15" value="1" class=" text-center input-qty" name="qty"   >
    <button class="input-group-text increment-btn"  ><h1>+</h1></button>

    
    </form>
</div>
</div>


<?php
?>



<script>
$(document).ready(function(){ 

$('.increment-btn').click(function(e){

    e.preventDefault();
    var qty=$(this).closest('.prod').find('.input-qty').val();
    var value =parseInt(qty,10);
    value =isNaN(value) ? 0:value;
   
        value++;
        $(this).closest('.prod').find('.input-qty').val(value);
       // $('.input-qty').val(value);
      //  $(this).clostest()

    
}); 




$('.decrement-btn').click(function(e){

e.preventDefault();
var qty=$('.input-qty').val();
var value =qty;
//value =isNaN(value) ? 0:value;
if(value>0)
{
    value--;
   // $(this).closest('.prod').find('.input-qty').val(value);
    $('.input-qty').val(value);
  //  $(this).clostest()

}
}); 

})


</script> 
-->
