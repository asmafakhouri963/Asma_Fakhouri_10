<?php if (isset($component)) { $__componentOriginaldaa0bc6c247f2ec6f055ce9a9c3c681b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldaa0bc6c247f2ec6f055ce9a9c3c681b = $attributes; } ?>
<?php $component = Modules\Events\View\Components\Card::resolve(['event' => $event] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('events::card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Modules\Events\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldaa0bc6c247f2ec6f055ce9a9c3c681b)): ?>
<?php $attributes = $__attributesOriginaldaa0bc6c247f2ec6f055ce9a9c3c681b; ?>
<?php unset($__attributesOriginaldaa0bc6c247f2ec6f055ce9a9c3c681b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldaa0bc6c247f2ec6f055ce9a9c3c681b)): ?>
<?php $component = $__componentOriginaldaa0bc6c247f2ec6f055ce9a9c3c681b; ?>
<?php unset($__componentOriginaldaa0bc6c247f2ec6f055ce9a9c3c681b); ?>
<?php endif; ?><?php /**PATH /tmp/laravel-bladelOKMBB.blade.php ENDPATH**/ ?>