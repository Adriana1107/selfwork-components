<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> 
<div class="container-fluid">
  <div class="row justify-content-center align-items-center">
    <div class="row">
      <h2 class="display-5 text-center"><?php echo e($article['name']); ?></h2>
    </div>
    <div class="col-12 col-md-6 d-flex flex-column justify-content-center align-items-center">
      <h5><?php echo e($article['name']); ?></h5>
      <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ullam voluptatem excepturi unde placeat natus explicabo obcaecati deserunt, maiores earum tempora, officia ex illum quibusdam! Cumque quis tempora odio dolorem provident.</p>
    </div>
    <div class="col-12 col-md-6 mt-3">
      <img class="bg-custom" src="<?php echo e($article['img']); ?>" alt="immagine di <?php echo e($article['name']); ?>">
      </div>


  </div>
</div>

     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?><?php /**PATH C:\Users\adria\Desktop\laravel_04_Adriana_Ambruosi\resources\views/articlesdetail.blade.php ENDPATH**/ ?>