
    <?php 
    ob_start();
                 //Request method post
                 if($_SERVER['REQUEST_METHOD'] == 'POST'){
                    if (isset($_POST['product_submit'])) {
                                    // Call methods add to cart
                    $Cart->addToCart($_POST['user_id'] , $_POST['item_id'] );

                    // Redirect to the same product page with GET method
                    // header("Location: " . $_SERVER['PHP_SELF'] . "?item_id=" . $_POST['item_id']);
                    echo "<script type='text/javascript'>window.location.href = window.location.href.split('?')[0] + '?item_id=" . $_POST['item_id'] . "';</script>";
                    exit(); // important to stop further execution
                    }

                 }
            $item_id = $_GET['item_id'] ?? 1;
            foreach ($product->getData() as $item) : 
                if($item['item_id'] == $item_id) :
        ?>

        <section id="product" class="py-3">
            <div class="container">
                <div class="row">
                    <div class="col-sm-6">
                        <img src="<?php echo $item['item_image'] ?? "./assets/products/1.jpg" ?>" alt="product" class="img-fluid">
                        <div class="form-row pt-4 font-size-16 font-baloo">
                            <div class="d-flex gap-2 pt-4 font-size-16 font-baloo">
                                <button type="submit" class="btn btn-danger " style="width: 200px;">Order Now</button>
                                <div class="col">
                                    <form  method="post">
                                    <input type="hidden" name="item_id" value="<?= $item['item_id'] ?? "1"; ?>">
                                    <input type="hidden" name="user_id" value="<?= 1; ?>">

                                    <?php 
                                        if (in_array($item['item_id'] , $Cart->getCartId($product->getData('cart')) ?? [])) {
                                            echo '<button type="submit" disabled   class="btn btn-warning font-size-16 flex-grow-1" style="width: 200px;">in the Cart</button>';
                                        }else {
                                            echo '<button type="submit" name="product_submit" class="btn btn-success  font-size-16 flex-grow-1 " style="width: 200px;">Add to cart</button>';
                                        }
                                        ?> 
                                    </form>
                                
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 py-5">
                        <h5 class="font-baloo font-size-20"><?php echo $item['item_name'] ?? "Unknown"; ?></h5>
                        <small><?php echo $item['item_brand'] ?? "Brand"; ?></small>
                        <div class="d-flex">
                            <div class="rating text-warning font-size-12">
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="fas fa-star"></i></span>
                                <span><i class="far fa-star"></i></span>
                              </div>
                              <a href="#" class="px-2 font-rale font-size-14">20,534 ratings | 1000+ answered questions</a>
                        </div>
                        <hr class="m-0">
                        <!-- Product Price -->
                            <table class="my-3">
                                <tr class="font-rale font-size-14">
                                    <td>M.R.P</td>
                                    <td><strike>$1900</strike></td>
                                </tr>
                                <tr class="font-rale font-size-14">
                                    <td>Deal Price</td>
                                    <td class="font-size-20 text-danger">$ <span><?php echo $item['item_price'] ?? "0"; ?></span><small class="text-dark font-size-12">&nbsp;&nbsp;inclusive of all taxes</small></td>
                                </tr>
                                <tr class="font-rale font-size-14">
                                    <td>You save:</td>
                                    <td class="font-size-20 text-danger"><span class="font-size-16 text-danger">$300</span></td>
                                </tr>
                            </table>
                        <!-- !Product Price -->

                        <!-- Policy -->
                            <div id="policy">
                                <div class="d-flex justify-content-around gap-3">
                                    <div class="return text-center ">
                                        <div class="font-size-20 my-2 color-second">
                                            <span class="fa fa-retweet border p-3 rounded-pill" style="cursor: pointer;"></span>
                                        </div>
                                        <a href="#" class="font-rale font-size-12">10Days <br> Replacement</a>
                                    </div>

                                    <div class="return text-center mr-5">
                                        <div class="font-size-20 my-2 color-second">
                                            <span class="fa fa-truck border p-3 rounded-pill" style="cursor: pointer;"></span>
                                        </div>
                                        <a href="#" class="font-rale font-size-12">Daily Tution <br>Delivered</a>
                                    </div>

                                    <div class="return text-center mr-5">
                                        <div class="font-size-20 my-2 color-second">
                                            <span class="fa fa-check-double border p-3 rounded-pill" style="cursor: pointer;"></span>
                                        </div>
                                        <a href="#" class="font-rale font-size-12">1 year <br> Warranty</a>
                                    </div>
                                </div>
                            </div>
                        <!-- !Policy -->
                         <hr>

                         <!-- Order Details -->
                          <div id="order-details" class="font-rale d-flex flex-column text-dark">
                            <small>Delivery by: May 29 - June 1</small>
                            <small>Sold by <a href="#">Daily Electronics</a>
                            (4.5 out of 5 | 18,198 ratings)</small>
                            <small><i class="fa fa-map-marker-alt color-primary"></i>&nbsp;&nbsp; Deliver to customer - 42420</small>
                          </div>
                         <!-- !Order Details -->


                          <div class="row">
                            <div class="col-6">
                                <!-- Color -->
                                 <div class="color my-3">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="font-baloo">Color:</h6>
                                        <div class="p-2 color-yellow-bg rounded-circle">
                                            <button class="btn font-size-14"></button>
                                        </div>
                                        <div class="p-2 color-primary-bg rounded-circle">
                                            <button class="btn font-size-14"></button>
                                        </div>
                                        <div class="p-2 color-second-bg rounded-circle">
                                            <button class="btn font-size-14"></button>
                                        </div>
                                    </div>
                                 </div>
                                <!-- !Color -->
                            </div>
                            <div class="col-6">
                                <div class="qty d-flex">
                                    <!-- <h6 class="font-baloo">Qty:</h6> -->
                                    <!-- <div class="px-4 d-flex font-rale">
                                        <button class="qty-up border bg-light" data-id="pro1"><i class="fas fa-angle-up"></i></button>
                                        <input type="text" data-id="pro1" name="" id="" class="qty_input border px-2 w-50" disabled value="1" placeholder="1">
                                        <button class="qty-down border bg-light" data-id="pro1"><i class="fas fa-angle-down"></i></button>
                                    </div> -->
                                </div>
                            </div>
                          </div>

                          <!-- Size -->
                           <div class="size my-3">
                            <h6 class="font-baloo">Size :</h6>
                            <div class="d-flex justify-content-between w-75">
                                <div class="font-rubik border p-2">
                                    <button class="btn p-0 font-size-14">8GB RAM</button>
                                </div>
                                <div class="font-rubik border p-2">
                                    <button class="btn p-0 font-size-14">1TB ROM</button>
                                </div>
                                <div class="font-rubik border p-2">
                                    <button class="btn p-0 font-size-14">8GB RAM</button>
                                </div>
                            </div>
                           </div>
                          <!-- !Size -->
                    </div>
                    <div class="col-12">
                        <h6 class="font-rubik">Product Description</h6>
                        <hr>
                        <p class="font-rale font-size-12">Lorem ipsum dolor sit amet consectetur adipisicing elit. Vel odio nesciunt doloremque natus? Assumenda, reprehenderit soluta hic quae nihil atque veniam repellat exercitationem at laborum neque nulla. Voluptatibus, vitae distinctio.</p>
                        <p class="font-rale font-size-12">Lorem ipsum dolor sit amet consectetur adipisicing elit. Vel odio nesciunt doloremque natus? Assumenda, reprehenderit soluta hic quae nihil atque veniam repellat exercitationem at laborum neque nulla. Voluptatibus, vitae distinctio.</p>
                    </div>
                </div>   
                </section> 
        <!-- !product -->

        <?php
        endif;
            endforeach;
        ?>