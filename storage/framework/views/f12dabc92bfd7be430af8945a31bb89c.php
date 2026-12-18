<?php if (isset($component)) { $__componentOriginald479e8c40624f6ff2d5ae4812cffd5c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald479e8c40624f6ff2d5ae4812cffd5c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::layouts.organizer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.organizer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> مجتمعاتي <?php $__env->endSlot(); ?>

    <?php if($communities->isEmpty()): ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::empty-state','data' => ['icon' => '🗂️']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => '🗂️']); ?>أنت لست منظماً في أي مجتمع حالياً. <?php echo $__env->renderComponent(); ?>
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
            <?php $__currentLoopData = $communities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $community): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if (isset($component)) { $__componentOriginal4d24283e40b131017106de1d6e92f84d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4d24283e40b131017106de1d6e92f84d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'communities::components.card','data' => ['community' => $community]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('communities::card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['community' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($community)]); ?>
                    <?php if (isset($component)) { $__componentOriginal8e85b3457b662ef852eb5a7225f2d603 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8e85b3457b662ef852eb5a7225f2d603 = $attributes; } ?>
<?php $component = Modules\Core\View\Components\ExtensionSlot::resolve(['name' => 'community.organizer-actions','context' => ['communityId' => $community->id]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('extension-slot'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Modules\Core\View\Components\ExtensionSlot::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8e85b3457b662ef852eb5a7225f2d603)): ?>
<?php $attributes = $__attributesOriginal8e85b3457b662ef852eb5a7225f2d603; ?>
<?php unset($__attributesOriginal8e85b3457b662ef852eb5a7225f2d603); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e85b3457b662ef852eb5a7225f2d603)): ?>
<?php $component = $__componentOriginal8e85b3457b662ef852eb5a7225f2d603; ?>
<?php unset($__componentOriginal8e85b3457b662ef852eb5a7225f2d603); ?>
<?php endif; ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4d24283e40b131017106de1d6e92f84d)): ?>
<?php $attributes = $__attributesOriginal4d24283e40b131017106de1d6e92f84d; ?>
<?php unset($__attributesOriginal4d24283e40b131017106de1d6e92f84d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4d24283e40b131017106de1d6e92f84d)): ?>
<?php $component = $__componentOriginal4d24283e40b131017106de1d6e92f84d; ?>
<?php unset($__componentOriginal4d24283e40b131017106de1d6e92f84d); ?>
<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald479e8c40624f6ff2d5ae4812cffd5c1)): ?>
<?php $attributes = $__attributesOriginald479e8c40624f6ff2d5ae4812cffd5c1; ?>
<?php unset($__attributesOriginald479e8c40624f6ff2d5ae4812cffd5c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald479e8c40624f6ff2d5ae4812cffd5c1)): ?>
<?php $component = $__componentOriginald479e8c40624f6ff2d5ae4812cffd5c1; ?>
<?php unset($__componentOriginald479e8c40624f6ff2d5ae4812cffd5c1); ?>
<?php endif; ?>
<?php /**PATH /home/claude/lamma/Modules/Communities/Resources/views/organizer/home.blade.php ENDPATH**/ ?>