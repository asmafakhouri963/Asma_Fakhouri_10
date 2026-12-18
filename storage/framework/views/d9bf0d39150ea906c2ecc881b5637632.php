
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['registration', 'event' => null]));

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

foreach (array_filter((['registration', 'event' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<tr <?php echo e($attributes); ?>>
    <td>
        <?php if($event): ?>
            <a href="<?php echo e(route('events.show', $event->slug)); ?>"><?php echo e($event->title); ?></a>
        <?php else: ?>
            <span class="muted">فعالية محذوفة</span>
        <?php endif; ?>
    </td>
    <td><?php if($event): ?> <?php echo e(\Modules\Core\Support\DateFormatter::format($event->startsAt)); ?> <?php endif; ?></td>
    <td><?php if (isset($component)) { $__componentOriginal441afb93b095f5103edce084289ee9f4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal441afb93b095f5103edce084289ee9f4 = $attributes; } ?>
<?php $component = Modules\Core\View\Components\StatusBadge::resolve(['status' => $registration->status] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
<?php endif; ?></td>
    <td>
        <?php if($registration->check_in_code): ?>
            <code class="code"><?php echo e($registration->check_in_code); ?></code>
        <?php elseif($registration->waitlist_position): ?>
            <span class="muted">انتظار #<?php echo e($registration->waitlist_position); ?></span>
        <?php endif; ?>
    </td>
</tr>
<?php /**PATH /home/claude/lamma/Modules/Registrations/Resources/views/components/row.blade.php ENDPATH**/ ?>