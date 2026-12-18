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
     <?php $__env->slot('title', null, []); ?> تعديل: <?php echo e($event->title); ?> <?php $__env->endSlot(); ?>
     <?php $__env->slot('community', null, []); ?> <?php echo e($community->name); ?> <?php $__env->endSlot(); ?>

    <?php if($event->cover): ?>
        <img class="detail-hero" src="<?php echo e($event->cover->url()); ?>" alt="<?php echo e($event->title); ?>">
    <?php endif; ?>

    <?php if (isset($component)) { $__componentOriginalf77c07c7ae0aa677a41bf31c12aaeb44 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf77c07c7ae0aa677a41bf31c12aaeb44 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'events::components.form','data' => ['action' => route('organizer.events.update', $event->id),'method' => 'PUT','event' => $event,'categories' => $categories,'types' => $types,'submit' => 'حفظ التعديلات']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('events::form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('organizer.events.update', $event->id)),'method' => 'PUT','event' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event),'categories' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($categories),'types' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($types),'submit' => 'حفظ التعديلات']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf77c07c7ae0aa677a41bf31c12aaeb44)): ?>
<?php $attributes = $__attributesOriginalf77c07c7ae0aa677a41bf31c12aaeb44; ?>
<?php unset($__attributesOriginalf77c07c7ae0aa677a41bf31c12aaeb44); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf77c07c7ae0aa677a41bf31c12aaeb44)): ?>
<?php $component = $__componentOriginalf77c07c7ae0aa677a41bf31c12aaeb44; ?>
<?php unset($__componentOriginalf77c07c7ae0aa677a41bf31c12aaeb44); ?>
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
<?php /**PATH /home/claude/lamma/Modules/Events/Resources/views/organizer/edit.blade.php ENDPATH**/ ?>