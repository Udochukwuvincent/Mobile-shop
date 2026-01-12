
<?php
    ob_start(); 
    //include header php file
    include("header.php");
?>


    <?php
        /*include banner area */
        include("Template/_banner-area.php");
        /*!include banner area */




        /* include Top sale */
        include("Template/_top-sale.php");
         /* !include Top sale */



         /* include Top sale */
         include("Template/_special-price.php");
         /* !include Top sale */



        /* Banner ads */
        include("Template/_banner-ads.php");
        /* !Banner ads */

        /* New phones */
        include("Template/_new-phones.php");
        /* !New phones */


        /* Blogs*/
        include("Template/_blogs.php");
        /* !Blogs*/

        ?>


 <?php

//include footer php file
include("footer.php");

?>