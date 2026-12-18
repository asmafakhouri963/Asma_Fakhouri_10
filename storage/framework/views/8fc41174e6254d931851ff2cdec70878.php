
<section class="card">
    <h2>الفعاليات القادمة</h2>
    <?php if($events->isEmpty()): ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::empty-state','data' => ['icon' => '📅']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => '📅']); ?>لا توجد فعاليات قادمة لهذا المجتمع. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
    <?php else: ?>
        <div class="grid">
            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</section>
<?php /**PATH /home/claude/lamma/Modules/Events/Resources/views/partials/community-events.blade.php ENDPATH**/ ?>