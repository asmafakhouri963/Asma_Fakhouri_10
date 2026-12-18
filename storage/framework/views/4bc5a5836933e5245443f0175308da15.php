
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['community']));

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

foreach (array_filter((['community']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<article <?php echo e($attributes->merge(['class' => 'card'])); ?>>
    <h3><a href="<?php echo e(route('communities.show', $community)); ?>"><?php echo e($community->name); ?></a></h3>
    <div class="muted">📍 <?php echo e($community->city); ?> · <?php echo e($community->members_count ?? 0); ?> عضو</div>
    <?php if($community->description): ?>
        <p><?php echo e(\Illuminate\Support\Str::limit($community->description, 120)); ?></p>
    <?php endif; ?>
    <?php echo e($slot); ?>

</article>
<?php /**PATH /home/claude/lamma/Modules/Communities/Resources/views/components/card.blade.php ENDPATH**/ ?>