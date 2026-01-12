<?php
    ob_start();
    //include header php file
    include("header.php");
?>

<?php

        /* include Cart items if it's not empty */
        count($product->getData('cart'))? include("Template/_cart-template.php") : include("Template/notFound/_cart_notFound.php");
        
         /* include Cart items if it's not empty */


                 /* include wishlist items if it's not empty */
        count($product->getData('wishlist'))?  include("Template/_wishilist_template.php") : include("Template/notFound/_wishlist_notFound.php");
        
        /* include wishlist items if it's not empty */



        /* include New phones */
        include("Template/_new-phones.php");
         /* !include New phones */


        ?>

<?php

//include footer php file
include("footer.php");

?>