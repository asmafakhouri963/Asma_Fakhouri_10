
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['members']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['members']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<ul <?php echo e($attributes->merge(['class' => 'menu'])); ?>>
    <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <li>
            <?php echo e($member->name); ?>

            <?php if (isset($component)) { $__componentOriginal441afb93b095f5103edce084289ee9f4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal441afb93b095f5103edce084289ee9f4 = $attributes; } ?>
<?php $component = Modules\Core\View\Components\StatusBadge::resolve(['status' => $member->pivot->role] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Modules\Core\View\Components\StatusBadge::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal441afb93b095f5103edce084289ee9f4)): ?>
<?php $attributes = $__attributesOriginal441afb93b095f5103edce084289ee9f4; ?>
<?php unset($__attributesOriginal441afb93b095f5103edce084289ee9f4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal441afb93b095f5103edce084289ee9f4)): ?>
<?php $component = $__componentOriginal441afb93b095f5103edce084289ee9f4; ?>
<?php unset($__componentOriginal441afb93b095f5103edce084289ee9f4); ?>
<?php endif; ?>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <li class="muted">لا يوجد أعضاء بعد.</li>
    <?php endif; ?>
</ul>
<?php /**PATH /home/claude/lamma/Modules/Communities/Resources/views/components/member-list.blade.php ENDPATH**/ ?>