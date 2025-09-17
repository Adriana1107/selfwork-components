   <div class="col-12 col-md-6 vh-100 card-custom">
           <div class="card" style="width: 15rem;">
             <img src="<?php echo e($article['img']); ?>" class="card-img-top img-fluid" alt="...">
             <div class="card-body">
               <h5 class="card-title"><?php echo e($name); ?></h5>
               <p class="card-text"><?php echo e($cost); ?></p>
               <p class="card-text"><?php echo e($genre); ?></p>
               <a href="<?php echo e(route('articlesDetail', ['name'=>$article['name']])); ?>" class="btn btn-primary">vai al dettaglio</a>
               
             </div>
           </div>

       </div>
<?php /**PATH C:\Users\adria\Desktop\laravel_04_Adriana_Ambruosi\resources\views/components/card.blade.php ENDPATH**/ ?>