<?php {
    function render_breadcrumb($image,$title,$name,$subtitle="",$display_btn=false){?>
    <section class="pt-0">
        <div class="container">
            <!-- Background image -->
            <div class="rounded-3 p-3 p-sm-5" style="background-image: url(
            <?php 
            if(!empty($image)){
                echo IMAGE_URL.$image;
            }
            ?>); background-position: center center; background-repeat: no-repeat; background-size: cover;">
                <!-- Banner title -->
                <div class="row my-2 my-xl-5"> 
                    <div class="col-md-8 mx-auto text-center"> 
                        <h1 class="text-center <?= empty($image) ? 'text-dark' : 'text-white';?>"><?=$title;?>
                        </h1>
                        <p class="text-light text-center"><?= $subtitle ?></p>
                        <?php 
                        if($display_btn){?>
                        <a class="btn btn-primary" href="#form">Partner With Us Today</a>
                        <?php

                        }
                        ?>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center bg-transparent p-0 m-0">
                                <li class="breadcrumb-item"><a href="<?=SITE_URL?>" class="<?= empty($image) ? 'text-dark' : 'text-white';?> text-decoration-underline mx-1">Home</a></li> 
                                <li> / </li>
                                <li class="breadcrumb-item active <?= empty($image) ? 'text-dark' : 'text-white';?> mx-1" aria-current="page"><?=$name;?></li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <?php
    }
} ?>
