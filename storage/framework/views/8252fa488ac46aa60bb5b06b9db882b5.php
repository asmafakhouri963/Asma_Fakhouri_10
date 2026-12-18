
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['notification']));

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

foreach (array_filter((['notification']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<article <?php echo e($attributes->class(['comment', 'muted' => $notification->read_at !== null])); ?>>
    <div class="comment-meta">
        <strong><?php echo e($notification->data['title'] ?? ''); ?></strong>
        <span class="muted"><?php echo e(\Modules\Core\Support\DateFormatter::format($notification->created_at)); ?></span>
    </div>
    <?php if(! empty($notification->data['check_in_code'])): ?>
        <p>رمز الدخول: <code class="code"><?php echo e($notification->data['check_in_code']); ?></code></p>
    <?php endif; ?>
</article>
<?php /**PATH /home/claude/lamma/Modules/Notifications/Resources/views/components/item.blade.php ENDPATH**/ ?>