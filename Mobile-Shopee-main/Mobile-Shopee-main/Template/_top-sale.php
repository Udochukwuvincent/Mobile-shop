         <!-- Top Sale -->

         <?php

    shuffle($product_shuffle); 

         //Request method post
         if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if (isset($_POST['top_sale_submit'])) {
                            // Call methods add to cart
            $Cart->addToCart($_POST['user_id'] , $_POST['item_id'] );
            }
         }
         ?>

         <section id="top-sale">
                <div class="container py-5">
                    <h4 class="font-rubik font-size-20">Top Sale</h4>
                    <hr>
                    <!-- owl Carousel  -->
                     <div class="owl-carousel owl-theme">
                        <?php
                        foreach ($product_shuffle as $item){
                        ?>
                        <div class="item py-2">
                            <div class="product font-rale">
                                <a href="<?php printf('%s?item_id=%s' , 'product.php' , $item['item_id'] ) ?>"><img src="<?php echo $item['item_image'] ?? "./assets/products/1.jpg"; ?>" alt="product1" class="img-fluid"></a>
                                <div class="text-center">
                                    <h6><?= $item["item_name"] ?? "Unknown"; ?></h6>
                                    <div class="rating text-warning font-size-12">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                    <div class="price py-2">
                                        <span>$<?= $item['item_price'] ?? 0; ?></span>
                                    </div>
                                    <form method="post">
                                        <input type="hidden" name="item_id" value="<?= $item['item_id'] ?? "1"; ?>">
                                        <input type="hidden" name="user_id" value="<?= 1; ?>">
                                        <?php 
                                        if (in_array($item['item_id'] , $Cart->getCartId($product->getData('cart')) ?? [])) {
                                            echo '<button type="submit" disabled   class="btn btn-warning font-size-12">in the Cart</button>';
                                        }else {
                                            echo '<button type="submit" name="top_sale_submit" class="btn btn-success  font-size-12">Add to cart</button>';
                                        }
                                        ?> 
                                    
                                    </form>
                                </div>
                            </div>
                        </div>
                            <?php } //Closing foreach?>
                            <div class="product font-rale">
                                <a href="#"><img src="./assets/products/5.jpg" alt="product5" class="img-fluid"></a>
                                <div class="text-center">
                                    <h6>Google Pixel Pixel 9 Pro XL 5G, 16GB RAM/512GB ROM, 6.8" Screen, Google Tensor G4, Obsidian</h6>
                                    <div class="rating text-warning font-size-12">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                    <div class="price py-2">
                                        <span>$1,078</span>
                                    </div>
                                    <button type="submit" class="btn btn-warning font-size-12">Add to cart</button>
                                </div>
                            </div>
                        </div>

                     </div>
                    <!-- !owl Carousel  -->
                </div>
            </section>
         <!-- !Top Sale -->